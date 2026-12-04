<?php

class Logger
{
    private static $secretKeys = [
        'access_token',
        'refresh_token',
        'client_secret',
        'client_id',
        'authorization',
        'token',
        'code',
    ];

    public static function write($message, $data = null)
    {
        self::checkLogSize();

        $logMessage = '[' . date('Y-m-d H:i:s') . '] ' . $message;
        if ($data !== null) {
            $logMessage .= "\n" . self::formatData(self::redact($data));
        }
        $logMessage .= "\n" . str_repeat('-', 80) . "\n";

        $directory = dirname(self::path());
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        if (@file_put_contents(self::path(), $logMessage, FILE_APPEND | LOCK_EX) === false) {
            error_log('amoCRM: не удалось записать storage/logs/amocrm.log');
        }
    }

    public static function maskPhone($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === null || strlen($digits) < 4) {
            return '***';
        }

        return str_repeat('*', strlen($digits) - 4) . substr($digits, -4);
    }

    private static function path()
    {
        return dirname(__DIR__) . '/storage/logs/amocrm.log';
    }

    private static function formatData($data)
    {
        return print_r($data, true);
    }

    private static function redact($data)
    {
        if (is_array($data)) {
            $clean = [];
            foreach ($data as $key => $value) {
                if (is_string($key) && in_array(strtolower($key), self::$secretKeys, true)) {
                    $clean[$key] = '[redacted]';
                    continue;
                }
                $clean[$key] = self::redact($value);
            }

            return $clean;
        }

        if (is_string($data)) {
            return preg_replace(
                '/(access_token|refresh_token|client_secret|client_id|Bearer)\s*[:=]\s*\S+/i',
                '$1=[redacted]',
                $data
            );
        }

        return $data;
    }

    public static function checkLogSize()
    {
        $logFile = self::path();
        if (!is_file($logFile) || filesize($logFile) <= 10 * 1024 * 1024) {
            return;
        }

        $lines = file($logFile);
        if ($lines === false) {
            return;
        }

        file_put_contents($logFile, implode('', array_slice($lines, -1000)));
    }
}
