<?php
/**
 * EXAMPLE configuration.
 *
 * 1. Copy this file to `config.php`
 * 2. Fill in your own values below
 * 3. Never commit the real `config.php` (it is git-ignored)
 *
 * The app auto-detects whether it is running locally or on your
 * production host, and builds URLs / cookies accordingly.
 */

$host = strtolower((string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
$host = preg_replace('/:\d+$/', '', $host);

// Hostnames that should use the "server" (production) settings.
$server_hosts = [
    'your-domain.example',
    'www.your-domain.example',
];

$local = [
    'env' => 'local',
    'base_path' => '/tambola_json_server',   // sub-folder under the web root
    'https' => false,
    'pretty_urls' => true,                    // Apache .htaccess maps /login -> login.php
    'password' => 'change-me-admin-password', // admin login password
    // Google AI Studio key (optional, only for AI ticket scanning): https://aistudio.google.com/apikey
    'gemini_api_key' => '',
    // Fast lite model for reading ticket photos
    'gemini_model' => 'gemini-3.5-flash-lite',
];

$server = [
    'env' => 'server',
    'url' => 'https://your-domain.example/tambola/board',
    'base_path' => '/tambola/board',
    'https' => true,
    // nginx ignores .htaccess - keep .php in URLs until try_files is added on server.
    'pretty_urls' => false,
    'password' => 'change-me-admin-password',
    'gemini_api_key' => '',
    'gemini_model' => 'gemini-3.5-flash-lite',
];

$settings = in_array($host, $server_hosts, true) ? $server : $local;

if (empty($settings['url'])) {
    $scheme = !empty($settings['https']) ? 'https' : 'http';
    $http_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $settings['url'] = $scheme . '://' . $http_host . $settings['base_path'];
}

define('TAMBOLA_ENV', $settings['env']);
define('APP_URL', rtrim($settings['url'], '/'));
define('APP_BASE_PATH', $settings['base_path'] === '' ? '/' : $settings['base_path']);
define('APP_HTTPS', !empty($settings['https']));
define('APP_PRETTY_URLS', !empty($settings['pretty_urls']));
define('ADMIN_PASSWORD', $settings['password']);
define('GEMINI_API_KEY', (string)($settings['gemini_api_key'] ?? ''));
define('GEMINI_MODEL', (string)($settings['gemini_model'] ?? 'gemini-3.5-flash-lite'));

function tambola_start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => APP_BASE_PATH,
        'secure' => APP_HTTPS,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function tambola_url(string $path = ''): string {
    $path = ltrim($path, '/');
    if ($path === '') {
        $path = 'admin';
    }

    $query = '';
    if (str_contains($path, '?')) {
        [$path, $q] = explode('?', $path, 2);
        $query = '?' . $q;
    }

    $path = preg_replace('/\.php$/i', '', $path);
    if ($path !== '' && !APP_PRETTY_URLS) {
        $path .= '.php';
    }

    return APP_URL . ($path !== '' ? '/' . $path : '') . $query;
}

function tambola_redirect(string $path = ''): void {
    header('Location: ' . tambola_url($path));
    exit;
}

function tambola_js_config(): array {
    return [
        'env' => TAMBOLA_ENV,
        'appUrl' => APP_URL,
        'basePath' => APP_BASE_PATH,
        'api' => tambola_url('api'),
        'login' => tambola_url('login'),
        'admin' => tambola_url('admin'),
        'play' => tambola_url('play'),
        'board' => tambola_url('board'),
    ];
}
