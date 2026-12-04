<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../amocrm/LeadBuilder.php';
require_once __DIR__ . '/../../amocrm/helpers.php';

class AmoCrmLeadBuilderTest extends TestCase
{
    public function test_normalizes_and_rejects_invalid_phones(): void
    {
        $this->assertSame('+79991234567', \LeadBuilder::normalizePhone('8 (999) 123-45-67'));
        $this->assertSame('+79991234567', \LeadBuilder::normalizePhone('+7 999 123 45 67'));
        $this->assertTrue(\LeadBuilder::isValidRussianPhone('9991234567'));
        $this->assertFalse(\LeadBuilder::isValidRussianPhone('12345'));
        $this->assertFalse(\LeadBuilder::isValidRussianPhone('89055555555555555555'));
    }

    public function test_lead_fields_follow_the_amocrm_client_mapping(): void
    {
        $fields = \LeadBuilder::leadCustomFields([
            'city' => 'Казань',
            'utm' => ['utm_source' => 'yandex', 'utm_medium' => ''],
        ], [
            'site_field_id' => 1211625,
            'site_enum_id' => 0,
            'city_field_id' => 1236803,
            'utm_field_ids' => [
                'utm_source' => 1105731,
                'utm_medium' => 1105727,
            ],
        ], 'lestnici-pod-klyuch.ru');

        $this->assertCount(3, $fields);
        $this->assertSame(1211625, $fields[0]['field_id']);
        $this->assertSame('lestnici-pod-klyuch.ru', $fields[0]['values'][0]['value']);
        $this->assertSame('Казань', $fields[1]['values'][0]['value']);
        $this->assertSame(1105731, $fields[2]['field_id']);
        $this->assertSame('yandex', $fields[2]['values'][0]['value']);
    }

    public function test_explicit_site_enum_is_used_when_configured(): void
    {
        $fields = \LeadBuilder::leadCustomFields([
            'city' => '   ',
            'utm' => [],
        ], [
            'site_field_id' => 1211625,
            'site_enum_id' => 1294757,
            'city_field_id' => 1236803,
            'utm_field_ids' => [],
        ], 'lestnici-pod-klyuch.ru');

        $this->assertCount(1, $fields);
        $this->assertSame(1294757, $fields[0]['values'][0]['enum_id']);
    }

    public function test_phone_uses_work_enum_until_a_list_id_is_configured(): void
    {
        $contactFields = \LeadBuilder::contactCustomFields([
            'phone' => '8 (999) 123-45-67',
            'email' => 'client@example.com',
        ], [
            'phone_field_id' => 1105717,
            'phone_enum_id' => 0,
            'email_field_id' => 0,
        ]);

        $this->assertCount(1, $contactFields);
        $this->assertSame('+79991234567', $contactFields[0]['values'][0]['value']);
        $this->assertSame('WORK', $contactFields[0]['values'][0]['enum_code']);
    }

    public function test_comment_includes_form_page_and_only_filled_utm(): void
    {
        $text = \LeadBuilder::buildComment([
            'site' => 'lestnici-pod-klyuch.ru',
            'name' => 'Иван',
            'phone' => '+79991234567',
            'city' => 'Казань',
            'form_name' => 'Бесплатная консультация',
            'page' => '/wood',
            'utm' => [
                'utm_source' => 'yandex',
                'utm_medium' => '',
            ],
        ]);

        $this->assertStringContainsString('lestnici-pod-klyuch.ru', $text);
        $this->assertStringContainsString('Форма: Бесплатная консультация', $text);
        $this->assertStringContainsString('Страница: /wood', $text);
        $this->assertStringContainsString('utm_source: yandex', $text);
        $this->assertStringNotContainsString('utm_medium', $text);
    }

    public function test_api_error_summary_keeps_field_path_without_values(): void
    {
        require_once __DIR__ . '/../../amocrm/AmoCRMClient.php';

        $summary = \AmoCRMClient::summarizeApiError([
            'detail' => 'Request validation failed',
            'validation-errors' => [[
                'errors' => [[
                    'code' => 'NotSupportedChoice',
                    'path' => 'custom_fields_values.0.values.0.value',
                    'detail' => 'value +79991234567 rejected',
                ]],
            ]],
        ]);

        $this->assertSame(
            'custom_fields_values.0.values.0.value:NotSupportedChoice',
            $summary
        );
        $this->assertStringNotContainsString('79991234567', $summary);
    }

    public function test_logger_does_not_write_tokens(): void
    {
        require_once __DIR__ . '/../../amocrm/Logger.php';

        $logFile = dirname(__DIR__, 2) . '/storage/logs/amocrm.log';
        $marker = 'redaction-check-' . bin2hex(random_bytes(4));
        \Logger::write($marker, [
            'access_token' => 'secret-value',
            'refresh_token' => 'another-secret',
            'client_secret' => 'hidden-secret',
        ]);

        $log = (string) file_get_contents($logFile);
        $this->assertStringContainsString($marker, $log);
        $this->assertStringContainsString('[redacted]', $log);
        $this->assertStringNotContainsString('secret-value', $log);
        $this->assertStringNotContainsString('another-secret', $log);
        $this->assertStringNotContainsString('hidden-secret', $log);
    }

    public function test_local_host_is_mapped_to_the_public_site(): void
    {
        $this->assertSame('lestnici-pod-klyuch.ru', getReadableSiteName('1lestnici-pod-klyuch.local'));
        $this->assertSame('lestnici-pod-klyuch.ru', getReadableSiteName('www.lestnici-pod-klyuch.ru'));
        $this->assertSame('лестницымт.рф', getReadableSiteName('xn--e1aghgdxhd8a2c.xn--p1ai'));
    }

    public function test_runtime_code_does_not_depend_on_the_removed_connector(): void
    {
        $root = dirname(__DIR__, 2);
        $files = [
            $root . '/config/amocrm.php',
            $root . '/amocrm/config.php',
            $root . '/amocrm/AmoCRMClient.php',
            $root . '/app/Services/AmoCrm/AmoCrmService.php',
            $root . '/app/Http/Controllers/HomeController.php',
            $root . '/routes/web.php',
        ];

        foreach ($files as $file) {
            $source = (string) file_get_contents($file);
            $this->assertStringNotContainsString('microservices', $source, $file);
            $this->assertStringNotContainsString('amo_connector', $source, $file);
        }
    }
}
