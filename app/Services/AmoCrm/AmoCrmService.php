<?php

namespace App\Services\AmoCrm;

use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class AmoCrmService
{
    public function __construct()
    {
        require_once base_path('amocrm/Logger.php');
        require_once base_path('amocrm/helpers.php');
        require_once base_path('amocrm/LeadBuilder.php');
        require_once base_path('amocrm/AmoCRMClient.php');
    }

    public function buildPayload(array $input)
    {
        $config = config('amocrm');
        $site = getReadableSiteName($input['site'] ?? ($config['site_name'] ?? 'lestnici-pod-klyuch.ru'));
        if ($site === '' || str_ends_with($site, '.local')) {
            $site = $config['site_name'] ?? 'lestnici-pod-klyuch.ru';
        }

        $phone = \LeadBuilder::normalizePhone($input['phone'] ?? '');
        $name = \LeadBuilder::clip($input['name'] ?? '', 255);
        $email = \LeadBuilder::clip($input['email'] ?? '', 255);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email = '';
        }
        $city = \LeadBuilder::clip($input['city'] ?? '', 255);
        $formName = \LeadBuilder::clip($input['form_name'] ?? 'Заказ консультации', 255);
        $page = \LeadBuilder::clip($input['page'] ?? '', 500);
        $utm = [];
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $key) {
            $value = \LeadBuilder::clip($input['utm'][$key] ?? '', 255);
            if ($value !== '') {
                $utm[$key] = $value;
            }
        }

        $responsibleId = !empty($input['responsible_user_id'])
            ? (int) $input['responsible_user_id']
            : (int) ($config['default_responsible_user_id'] ?? 0);

        return [
            'valid_phone' => \LeadBuilder::isValidRussianPhone($phone),
            'site' => $site,
            'phone' => $phone,
            'name' => $name,
            'email' => $email,
            'city' => $city,
            'form_name' => $formName,
            'page' => $page,
            'utm' => $utm,
            'responsible_user_id' => $responsibleId,
            'lead_name' => \LeadBuilder::clip(
                'Заявка с сайта ' . $site . ($name !== '' ? ' от ' . $name : ''),
                255
            ),
            'comment' => \LeadBuilder::buildComment([
                'site' => $site,
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'city' => $city,
                'form_name' => $formName,
                'page' => $page,
                'utm' => $utm,
            ]),
            'config' => $config,
        ];
    }

    public function submit(array $input)
    {
        $payload = $this->buildPayload($input);
        if (!$payload['valid_phone']) {
            \Logger::write('Заявка не отправлена в amoCRM: телефон не прошёл проверку', [
                'phone' => \Logger::maskPhone($input['phone'] ?? ''),
            ]);

            return ['status' => 'skipped', 'reason' => 'invalid_phone'];
        }

        $config = $payload['config'];
        $client = new \AmoCRMClient($config);
        $contact = $client->createOrUpdateContact([
            'name' => $payload['name'],
            'phone' => $payload['phone'],
            'email' => $payload['email'],
            'responsible_user_id' => $payload['responsible_user_id'],
        ]);

        if (empty($contact['id'])) {
            throw new RuntimeException('amoCRM не вернул контакт');
        }

        $responsibleId = (int) ($contact['responsible_user_id'] ?? $payload['responsible_user_id']);
        $lead = $client->createLead($contact['id'], [
            'lead_name' => $payload['lead_name'],
            'status_id' => $config['status_id'],
            'pipeline_id' => $config['pipeline_id'],
            'city' => $payload['city'],
            'utm' => $payload['utm'],
            'responsible_user_id' => $responsibleId,
        ], $payload['site']);

        try {
            $client->addNoteToLead($lead['id'], $payload['comment']);
        } catch (Throwable $exception) {
            \Logger::write('Комментарий к сделке не добавлен', [
                'lead_id' => $lead['id'],
                'error' => $exception->getMessage(),
            ]);
            Log::error('Комментарий к сделке amoCRM не добавлен', [
                'lead_id' => $lead['id'],
                'error' => $exception->getMessage(),
            ]);
        }

        \Logger::write('Заявка передана в amoCRM', [
            'contact_id' => $contact['id'],
            'lead_id' => $lead['id'],
            'phone' => \Logger::maskPhone($payload['phone']),
        ]);

        return [
            'status' => 'sent',
            'contact_id' => $contact['id'],
            'lead_id' => $lead['id'],
        ];
    }

    public function exchangeAuthorizationCode($code)
    {
        $code = trim((string) $code);
        if ($code === '') {
            throw new RuntimeException('Код авторизации пуст');
        }

        $client = new \AmoCRMClient(config('amocrm'), false);

        return $client->exchangeAuthorizationCode($code);
    }
}
