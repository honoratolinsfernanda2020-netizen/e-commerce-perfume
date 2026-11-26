<?php

declare(strict_types=1);

$envFile = dirname(__DIR__) . '/.env';
$settings = is_readable($envFile) ? (@parse_ini_file($envFile, false, INI_SCANNER_RAW) ?: []) : [];

$readSetting = static function (string $key, string $default = '') use ($settings): string {
    $value = getenv($key);
    if ($value !== false) {
        return $value;
    }

    return is_string($settings[$key] ?? null) ? $settings[$key] : $default;
};

return [
    'app_env' => $readSetting('APP_ENV') === 'local' ? 'local' : 'production',
    'database' => [
        'host' => $readSetting('DB_HOST', '127.0.0.1'),
        'port' => $readSetting('DB_PORT', '3306'),
        'name' => $readSetting('DB_NAME'),
        'user' => $readSetting('DB_USER'),
        'password' => $readSetting('DB_PASSWORD'),
    ],
];
