<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!function_exists('csrfToken')) {
    function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('currentLang')) {
    function currentLang(string $projectRoot): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $supported = ['es', 'en'];
        $requested = strtolower((string) ($_GET['lang'] ?? ''));

        if (in_array($requested, $supported, true)) {
            $_SESSION['lang'] = $requested;
            setcookie('site_lang', $requested, [
                'expires'  => time() + 60 * 60 * 24 * 30,
                'path'     => '/',
                'samesite' => 'Lax',
            ]);
        }

        $lang = (string) ($_SESSION['lang'] ?? ($_COOKIE['site_lang'] ?? 'es'));
        return in_array($lang, $supported, true) ? $lang : 'es';
    }
}

if (!function_exists('loadTranslations')) {
    /**
     * @return array<string, string>
     */
    function loadTranslations(string $projectRoot, string $lang): array
    {
        static $cache = [];
        $lang = in_array($lang, ['es', 'en'], true) ? $lang : 'es';

        if (isset($cache[$lang])) {
            $GLOBALS['translations'] = $cache[$lang];
            return $cache[$lang];
        }

        $file = rtrim($projectRoot, '/\\') . DIRECTORY_SEPARATOR . 'lang' . DIRECTORY_SEPARATOR . $lang . '.php';
        $loaded = is_file($file) ? (require $file) : [];
        $cache[$lang] = is_array($loaded) ? $loaded : [];
        $GLOBALS['translations'] = $cache[$lang];

        return $cache[$lang];
    }
}

if (!function_exists('t')) {
    /**
     * @param array<string, string|int> $replacements
     */
    function t(string $key, array $replacements = []): string
    {
        $translations = $GLOBALS['translations'] ?? [];
        $text = (string) ($translations[$key] ?? $key);

        foreach ($replacements as $k => $v) {
            $text = str_replace('{' . $k . '}', (string) $v, $text);
        }

        return $text;
    }
}