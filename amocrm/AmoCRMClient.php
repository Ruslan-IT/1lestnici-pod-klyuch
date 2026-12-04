<?php

require_once __DIR__ . '/Logger.php';
require_once __DIR__ . '/LeadBuilder.php';

class AmoCRMClient
{
    private $config;
    private $apiUrl;

    public function __construct($config, $requireToken = true)
    {
        $this->config = $config;
        if ($requireToken) {
            $this->useFreshToken();
        }
        $domain = $this->config['base_domain'] ?? '';
        $this->apiUrl = 'https://' . $domain . '/api/v4';
        Logger::write('AmoCRMClient: инициализация', ['apiUrl' => $this->apiUrl]);
    }

    public function findContactByPhone($phone)
    {
        $phone = LeadBuilder::normalizePhone($phone);
        $response = $this->makeRequest('GET', $this->apiUrl . '/contacts', [
            'query' => $phone,
            'limit' => 5,
        ]);

        foreach (($response['_embedded']['contacts'] ?? []) as $contact) {
            if ($this->contactHasPhone($contact, $phone)) {
                return $contact;
            }
        }

        return null;
    }

    public function createOrUpdateContact($data)
    {
        $phone = LeadBuilder::normalizePhone($data['phone'] ?? '');
        $existing = $this->findContactByPhone($phone);
        if ($existing) {
            Logger::write('AmoCRMClient: найден существующий контакт', [
                'contact_id' => $existing['id'] ?? null,
            ]);

            return $existing;
        }

        return $this->createContact($data);
    }

    public function createLead($contactId, $data, $siteName)
    {
        if (empty($contactId)) {
            throw new RuntimeException('Нельзя создать сделку без контакта');
        }

        $leadData = [
            'name' => $data['lead_name'] ?: 'Заявка с сайта',
            'status_id' => (int) $data['status_id'],
            'pipeline_id' => (int) $data['pipeline_id'],
            '_embedded' => [
                'contacts' => [['id' => (int) $contactId]],
            ],
            'custom_fields_values' => LeadBuilder::leadCustomFields($data, $this->config, $siteName),
        ];
        if ($leadData['custom_fields_values'] === []) {
            unset($leadData['custom_fields_values']);
        }

        if (!empty($data['responsible_user_id'])) {
            $leadData['responsible_user_id'] = (int) $data['responsible_user_id'];
        }

        $response = $this->makeRequest('POST', $this->apiUrl . '/leads', [$leadData]);
        $lead = $response['_embedded']['leads'][0] ?? null;
        if (empty($lead['id'])) {
            throw new RuntimeException('amoCRM не вернул идентификатор сделки');
        }

        return $lead;
    }

    public function addNoteToLead($leadId, $text)
    {
        $noteData = [
            'note_type' => 'common',
            'params' => ['text' => $text],
        ];

        $response = $this->makeRequest('POST', $this->apiUrl . '/leads/' . (int) $leadId . '/notes', [$noteData]);

        return $response['_embedded']['notes'][0] ?? null;
    }

    public function exchangeAuthorizationCode($code)
    {
        $token = $this->readTokenFile();
        $response = $this->requestToken([
            'client_id' => $token['client_id'] ?? '',
            'client_secret' => $token['client_secret'] ?? '',
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $token['redirect_uri'] ?? ($this->config['redirect_uri'] ?? ''),
        ], $token);

        return !empty($response['access_token']);
    }

    private function createContact($data)
    {
        $contactData = [
            'name' => LeadBuilder::clip($data['name'] ?? '', 255) ?: 'Не указано',
            'custom_fields_values' => LeadBuilder::contactCustomFields($data, $this->config),
        ];
        if ($contactData['custom_fields_values'] === []) {
            unset($contactData['custom_fields_values']);
        }
        if (!empty($data['responsible_user_id'])) {
            $contactData['responsible_user_id'] = (int) $data['responsible_user_id'];
        }

        $response = $this->makeRequest('POST', $this->apiUrl . '/contacts', [$contactData]);
        $contact = $response['_embedded']['contacts'][0] ?? null;
        if (empty($contact['id'])) {
            throw new RuntimeException('amoCRM не вернул идентификатор контакта');
        }

        return $contact;
    }

    private function contactHasPhone($contact, $phone)
    {
        foreach (($contact['custom_fields_values'] ?? []) as $field) {
            foreach (($field['values'] ?? []) as $value) {
                if (LeadBuilder::normalizePhone($value['value'] ?? '') === $phone) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function summarizeApiError(array $result)
    {
        $parts = [];
        $groups = $result['validation-errors'] ?? [];
        if (is_array($groups)) {
            foreach ($groups as $group) {
                if (!is_array($group)) {
                    continue;
                }
                foreach ($group['errors'] ?? [] as $error) {
                    if (!is_array($error)) {
                        continue;
                    }
                    $path = isset($error['path']) && is_scalar($error['path']) ? (string) $error['path'] : '?';
                    $code = isset($error['code']) && is_scalar($error['code']) ? (string) $error['code'] : 'error';
                    $parts[] = $path . ':' . $code;
                }
            }
        }

        if ($parts === []) {
            foreach (['detail', 'title', 'hint'] as $key) {
                if (isset($result[$key]) && is_scalar($result[$key]) && (string) $result[$key] !== '') {
                    $parts[] = (string) $result[$key];
                    break;
                }
            }
        }

        $summary = implode('; ', array_slice($parts, 0, 8));
        if (strlen($summary) > 500) {
            $summary = substr($summary, 0, 500);
        }

        return $summary;
    }

    private function useFreshToken()
    {
        $token = $this->fillTokenFromConfig($this->readTokenFile());
        $expiresAt = (int) ($token['next_refresh_token_time'] ?? $this->jwtExpiry($token['access_token'] ?? ''));
        if ($expiresAt !== 0 && $expiresAt <= time() + 60) {
            if (empty($token['refresh_token'])) {
                throw new RuntimeException('Срок access token истёк, а refresh token не задан. Нужна повторная авторизация на /amo_install');
            }
            $token = $this->refreshToken($token);
        }

        if (empty($token['access_token'])) {
            throw new RuntimeException('В хранилище amoCRM нет access token');
        }

        $this->config['access_token'] = $token['access_token'];
        if (!empty($token['amo_subdomain'])) {
            $this->config['base_domain'] = $token['amo_subdomain'] . '.amocrm.ru';
        }
    }

    private function refreshToken(array $token, $force = false)
    {
        if (empty($token['refresh_token']) || empty($token['client_id']) || empty($token['client_secret'])) {
            throw new RuntimeException('Нельзя обновить access token: в хранилище нет refresh token');
        }

        return $this->requestToken([
            'client_id' => $token['client_id'],
            'client_secret' => $token['client_secret'],
            'grant_type' => 'refresh_token',
            'refresh_token' => $token['refresh_token'],
            'redirect_uri' => $token['redirect_uri'] ?? ($this->config['redirect_uri'] ?? ''),
        ], $token, $force);
    }

    private function requestToken(array $payload, array $current, $force = false)
    {
        $path = $this->tokenPath();
        $handle = fopen($path, 'c+');
        if ($handle === false) {
            throw new RuntimeException('Не удалось открыть хранилище токена amoCRM');
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException('Не удалось заблокировать хранилище токена amoCRM');
            }

            $latest = $this->decodeToken(stream_get_contents($handle));
            $expiresAt = (int) ($latest['next_refresh_token_time'] ?? 0);
            if (!$force && ($payload['grant_type'] ?? '') === 'refresh_token' && $expiresAt > time() + 60 && !empty($latest['access_token'])) {
                return $latest;
            }

            $domain = $this->config['base_domain'] ?? '';
            if (!empty($latest['amo_subdomain'])) {
                $domain = $latest['amo_subdomain'] . '.amocrm.ru';
            }

            $response = $this->rawRequest(
                'POST',
                'https://' . $domain . '/oauth2/access_token',
                $payload,
                false
            );

            if (empty($response['access_token']) || empty($response['refresh_token'])) {
                throw new RuntimeException('amoCRM не выдал новую пару токенов');
            }

            $latest['client_id'] = $current['client_id'] ?? ($latest['client_id'] ?? $payload['client_id']);
            $latest['client_secret'] = $current['client_secret'] ?? ($latest['client_secret'] ?? $payload['client_secret']);
            $latest['redirect_uri'] = $current['redirect_uri'] ?? ($latest['redirect_uri'] ?? $payload['redirect_uri']);
            $domainParts = explode('.', $domain);
            $latest['amo_subdomain'] = $current['amo_subdomain'] ?? ($latest['amo_subdomain'] ?? ($domainParts[0] ?? ''));
            $latest['access_token'] = $response['access_token'];
            $latest['refresh_token'] = $response['refresh_token'];
            $latest['next_refresh_token_time'] = time() + (int) ($response['expires_in'] ?? 86400);

            $encoded = json_encode($latest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($encoded === false) {
                throw new RuntimeException('Не удалось сохранить токен amoCRM');
            }

            rewind($handle);
            ftruncate($handle, 0);
            if (fwrite($handle, $encoded) === false) {
                throw new RuntimeException('Не удалось сохранить токен amoCRM');
            }
            fflush($handle);

            return $latest;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function readTokenFile()
    {
        $path = $this->tokenPath();
        if (!is_file($path) || filesize($path) === 0) {
            $this->writeInitialToken($path);
        }

        return $this->decodeToken((string) file_get_contents($path));
    }

    private function decodeToken($json)
    {
        $token = json_decode((string) $json, true);
        if (!is_array($token)) {
            throw new RuntimeException('Файл токена amoCRM повреждён');
        }

        return $token;
    }

    private function tokenPath()
    {
        if (empty($this->config['token_file'])) {
            throw new RuntimeException('Не задан путь к токену amoCRM');
        }

        $directory = dirname($this->config['token_file']);
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        return $this->config['token_file'];
    }

    private function writeInitialToken($path)
    {
        $domain = (string) ($this->config['base_domain'] ?? '');
        $domainParts = explode('.', $domain);
        $token = [
            'client_id' => (string) ($this->config['client_id'] ?? ''),
            'client_secret' => (string) ($this->config['client_secret'] ?? ''),
            'redirect_uri' => (string) ($this->config['redirect_uri'] ?? ''),
            'amo_subdomain' => $domainParts[0] ?? '',
            'access_token' => (string) ($this->config['access_token'] ?? ''),
            'refresh_token' => (string) ($this->config['refresh_token'] ?? ''),
            'next_refresh_token_time' => $this->jwtExpiry($this->config['access_token'] ?? ''),
        ];

        if ($token['client_id'] === '' || $token['access_token'] === '') {
            throw new RuntimeException('Не заданы AMOCRM_CLIENT_ID и AMOCRM_ACCESS_TOKEN');
        }

        $encoded = json_encode($token, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($encoded === false || file_put_contents($path, $encoded, LOCK_EX) === false) {
            throw new RuntimeException('Не удалось записать хранилище токена amoCRM');
        }
    }

    private function fillTokenFromConfig(array $token)
    {
        $map = [
            'access_token' => 'access_token',
            'refresh_token' => 'refresh_token',
            'client_id' => 'client_id',
            'client_secret' => 'client_secret',
            'redirect_uri' => 'redirect_uri',
        ];
        $filled = false;
        foreach ($map as $fileKey => $configKey) {
            if (empty($token[$fileKey]) && !empty($this->config[$configKey])) {
                $token[$fileKey] = (string) $this->config[$configKey];
                $filled = true;
            }
        }

        if (!$filled) {
            return $token;
        }

        if (empty($token['next_refresh_token_time'])) {
            $token['next_refresh_token_time'] = $this->jwtExpiry($token['access_token'] ?? '');
        }

        $encoded = json_encode($token, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($encoded === false || file_put_contents($this->tokenPath(), $encoded, LOCK_EX) === false) {
            Logger::write('Хранилище токена amoCRM не обновлено из конфигурации');
        }

        return $token;
    }

    private function jwtExpiry($jwt)
    {
        $parts = explode('.', (string) $jwt);
        if (count($parts) < 2) {
            return 0;
        }
        $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);

        return (int) ($payload['exp'] ?? 0);
    }

    private function makeRequest($method, $url, $data = [], $allowRetry = true)
    {
        try {
            return $this->rawRequest($method, $url, $data, true);
        } catch (RuntimeException $exception) {
            if (!$allowRetry || !str_contains($exception->getMessage(), 'HTTP 401')) {
                throw $exception;
            }

            $currentToken = $this->fillTokenFromConfig($this->readTokenFile());
            if (empty($currentToken['refresh_token'])) {
                throw new RuntimeException('Access token отклонён, а refresh token не задан. Нужна повторная авторизация на /amo_install');
            }
            Logger::write('AmoCRMClient: access token отклонён, выполняется обновление');
            $updated = $this->refreshToken($currentToken, true);
            $this->config['access_token'] = $updated['access_token'];

            return $this->rawRequest($method, $url, $data, true);
        }
    }

    private function rawRequest($method, $url, $data, $authorized)
    {
        $headers = ['Content-Type: application/json'];
        if ($authorized) {
            $headers[] = 'Authorization: Bearer ' . $this->config['access_token'];
        }

        if ($method === 'GET' && $data) {
            $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($data);
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
        } elseif ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
        }

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        Logger::write('AmoCRMClient: ответ HTTP', [
            'method' => $method,
            'http_code' => $httpCode,
            'curl_error' => $curlError,
        ]);

        if ($response === false || $curlError !== '') {
            $safeError = trim((string) preg_replace('/\s+/', ' ', (string) $curlError));
            throw new RuntimeException('Ошибка соединения с amoCRM: ' . ($safeError !== '' ? $safeError : 'нет ответа'));
        }

        if ($httpCode === 204 || $response === '') {
            return ['no_content' => true];
        }

        $result = json_decode($response, true);
        if (!is_array($result)) {
            throw new RuntimeException('amoCRM вернул некорректный JSON, HTTP ' . $httpCode);
        }

        if ($httpCode === 401) {
            $summary = self::summarizeApiError($result);
            throw new RuntimeException($summary === '' ? 'HTTP 401' : 'HTTP 401 (' . $summary . ')');
        }

        if ($httpCode >= 400) {
            $summary = self::summarizeApiError($result);
            Logger::write('AmoCRMClient: ошибка API', [
                'http_code' => $httpCode,
                'summary' => $summary,
            ]);
            $message = 'Ошибка amoCRM, HTTP ' . $httpCode;
            if ($summary !== '') {
                $message .= ' (' . $summary . ')';
            }
            throw new RuntimeException($message);
        }

        return $result;
    }
}
