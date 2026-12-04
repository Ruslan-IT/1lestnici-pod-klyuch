<?php
// amocrm/helpers.php

/**
 * Преобразование Punycode домена в читаемый вид
 * 
 * @param string $host Домен из $_SERVER['HTTP_HOST']
 * @return string Читаемый домен
 */
function getReadableSiteName($host)
{
    // Прямой маппинг известных доменов (быстро и надежно)
    $domainMapping = [
        'xn--e1aghgdxhd8a2c.xn--p1ai'      => 'лестницымт.рф',
        'www.xn--e1aghgdxhd8a2c.xn--p1ai'  => 'лестницымт.рф',
        'xn--80abkpvdj7k.xn--p1ai'         => 'стройбаза.рф',
        'www.xn--80abkpvdj7k.xn--p1ai'     => 'стройбаза.рф',
        'lestnici-pod-klyuch.ru'           => 'lestnici-pod-klyuch.ru',
        'www.lestnici-pod-klyuch.ru'       => 'lestnici-pod-klyuch.ru',
        '1lestnici-pod-klyuch.local'       => 'lestnici-pod-klyuch.ru',
        'www.1lestnici-pod-klyuch.local'   => 'lestnici-pod-klyuch.ru',
    ];

    // Проверяем маппинг
    if (isset($domainMapping[$host])) {
        return $domainMapping[$host];
    }

    // Пробуем через функцию idn_to_utf8 для остальных доменов
    if (function_exists('idn_to_utf8')) {
        $converted = idn_to_utf8($host, IDN_DEFAULT, INTL_IDNA_VARIANT_UTS46);
        if ($converted !== false && $converted !== '') {
            $host = $converted;
        }
    }

    // Убираем www. в начале
    $host = preg_replace('/^www\./i', '', $host);

    return $host;
}

/**
 * Нормализация телефона (дублируем из AmoCRMClient для удобства)
 */
function normalizePhone($phone)
{
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone) === 11 && substr($phone, 0, 1) === '8') {
        $phone = '7' . substr($phone, 1);
    }
    if (strlen($phone) === 10) {
        $phone = '7' . $phone;
    }
    return '+' . $phone;
}
