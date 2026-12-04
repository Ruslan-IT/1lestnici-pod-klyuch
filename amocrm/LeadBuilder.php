<?php

/**
 * Сборка данных заявки без обращения к amoCRM.
 */
class LeadBuilder
{
    public static function normalizePhone($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === null || $digits === '') {
            return '';
        }

        if (strlen($digits) === 11 && ($digits[0] === '8' || $digits[0] === '7')) {
            $digits = '7' . substr($digits, 1);
        } elseif (strlen($digits) === 10) {
            $digits = '7' . $digits;
        }

        return '+' . $digits;
    }

    public static function isValidRussianPhone($phone)
    {
        return (bool) preg_match('/^\+7\d{10}$/', self::normalizePhone($phone));
    }

    public static function clip($value, $limit)
    {
        $value = trim(preg_replace('/\s+/u', ' ', (string) $value) ?? '');
        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, $limit);
        }

        return substr($value, 0, $limit);
    }

    public static function responsibleId($scheduleFile, $defaultId)
    {
        $defaultId = (int) $defaultId;
        if (!$scheduleFile || !is_file($scheduleFile)) {
            return $defaultId;
        }

        $schedule = json_decode((string) file_get_contents($scheduleFile), true);
        $today = date('d.m.Y');
        if (is_array($schedule) && !empty($schedule[$today])) {
            return (int) $schedule[$today];
        }

        return $defaultId;
    }

    public static function buildComment(array $data)
    {
        $lines = ['Заявка с сайта ' . ($data['site'] ?? '')];

        if (!empty($data['name'])) {
            $lines[] = 'Имя: ' . $data['name'];
        }
        if (!empty($data['phone'])) {
            $lines[] = 'Телефон: ' . $data['phone'];
        }
        if (!empty($data['email'])) {
            $lines[] = 'Email: ' . $data['email'];
        }
        if (!empty($data['city'])) {
            $lines[] = 'Город: ' . $data['city'];
        }
        if (!empty($data['form_name'])) {
            $lines[] = 'Форма: ' . $data['form_name'];
        }
        if (!empty($data['page'])) {
            $lines[] = 'Страница: ' . $data['page'];
        }

        $utmLines = [];
        foreach (($data['utm'] ?? []) as $key => $value) {
            $value = trim((string) $value);
            if ($value !== '') {
                $utmLines[] = $key . ': ' . $value;
            }
        }
        if ($utmLines) {
            $lines[] = 'Рекламные метки:';
            array_push($lines, ...$utmLines);
        }

        return implode("\n", $lines);
    }

    public static function contactCustomFields(array $data, array $config)
    {
        $fields = [];
        $phone = self::normalizePhone($data['phone'] ?? '');

        if ($phone !== '' && !empty($config['phone_field_id'])) {
            $value = ['value' => $phone];
            if (!empty($config['phone_enum_id'])) {
                $value['enum_id'] = (int) $config['phone_enum_id'];
            } else {
                $value['enum_code'] = 'WORK';
            }
            $fields[] = [
                'field_id' => (int) $config['phone_field_id'],
                'values' => [$value],
            ];
        }

        $email = strtolower(trim((string) ($data['email'] ?? '')));
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($config['email_field_id'])) {
            $value = ['value' => $email];
            if (!empty($config['email_enum_id'])) {
                $value['enum_id'] = (int) $config['email_enum_id'];
            } else {
                $value['enum_code'] = 'WORK';
            }
            $fields[] = [
                'field_id' => (int) $config['email_field_id'],
                'values' => [$value],
            ];
        }

        return $fields;
    }

    public static function leadCustomFields(array $data, array $config, $siteName)
    {
        $fields = [];

        if (!empty($config['site_field_id']) && !empty($config['site_enum_id'])) {
            $fields[] = [
                'field_id' => (int) $config['site_field_id'],
                'values' => [
                    ['enum_id' => (int) $config['site_enum_id']],
                ],
            ];
        } elseif (!empty($config['site_field_id']) && $siteName !== '') {
            $fields[] = [
                'field_id' => (int) $config['site_field_id'],
                'values' => [
                    ['value' => (string) $siteName],
                ],
            ];
        }

        $city = trim((string) ($data['city'] ?? ''));
        if ($city !== '' && !empty($config['city_field_id'])) {
            $fields[] = [
                'field_id' => (int) $config['city_field_id'],
                'values' => [
                    ['value' => self::clip($city, 255)],
                ],
            ];
        }

        $utmMap = $config['utm_field_ids'] ?? [];
        if (is_array($utmMap)) {
            foreach ($utmMap as $key => $fieldId) {
                $value = trim((string) ($data['utm'][$key] ?? ''));
                if ($value !== '' && (int) $fieldId > 0) {
                    $fields[] = [
                        'field_id' => (int) $fieldId,
                        'values' => [
                            ['value' => self::clip($value, 255)],
                        ],
                    ];
                }
            }
        }

        return $fields;
    }
}
