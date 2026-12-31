<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

function loadPortfolioEnv(string $projectRoot): void
{
    static $loadedRoots = [];

    $normalizedRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $projectRoot), DIRECTORY_SEPARATOR);
    if (isset($loadedRoots[$normalizedRoot])) {
        return;
    }

    $envFile = $normalizedRoot . DIRECTORY_SEPARATOR . '.env';
    if (!is_file($envFile)) {
        $loadedRoots[$normalizedRoot] = true;
        return;
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        $loadedRoots[$normalizedRoot] = true;
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }

        if (str_starts_with($trimmed, 'export ')) {
            $trimmed = trim(substr($trimmed, 7));
        }

        $parts = explode('=', $trimmed, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        $value = trim($parts[1]);

        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $quote = $value[0];
            $value = substr($value, 1, -1);
            if ($quote === '"') {
                $value = str_replace(['\\n', '\\r', '\\t'], ["\n", "\r", "\t"], $value);
            }
        }

        if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }

    $loadedRoots[$normalizedRoot] = true;
}

function getPortfolioEnv(string $key, string $default = ''): string
{
    if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
        return (string) $_ENV[$key];
    }

    $envValue = getenv($key);
    if ($envValue !== false && $envValue !== '') {
        return (string) $envValue;
    }

    return $default;
}

/**
 * @param array{name?: string, email?: string, subject?: string, message?: string} $data
 */
function sendContactMail(string $projectRoot, array $data, array $perfil = []): bool
{
    $autoload = $projectRoot . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        error_log('PHPMailer autoload not found at: ' . $autoload);
        return false;
    }

    loadPortfolioEnv($projectRoot);
    require_once $autoload;

    $host = getPortfolioEnv('MAIL_HOST');
    $port = (int) getPortfolioEnv('MAIL_PORT', '587');
    $encryption = strtolower(getPortfolioEnv('MAIL_ENCRYPTION', 'tls'));
    $username = getPortfolioEnv('MAIL_USERNAME');
    $password = getPortfolioEnv('MAIL_PASSWORD');
    $fromEmail = getPortfolioEnv('MAIL_FROM_EMAIL', $username);
    $fromName = getPortfolioEnv('MAIL_FROM_NAME', (string) ($perfil['nombre'] ?? 'Portafolio'));
    $toEmail = getPortfolioEnv('MAIL_TO_EMAIL', $fromEmail);
    $toName = getPortfolioEnv('MAIL_TO_NAME', (string) ($perfil['nombre'] ?? $fromName));

    if ($host === '' || $username === '' || $password === '' || $fromEmail === '' || $toEmail === '') {
        error_log('Missing required MAIL_* variables in .env or server environment.');
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->Port = $port > 0 ? $port : 587;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->CharSet = 'UTF-8';

        if ($encryption === 'ssl' || $encryption === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($encryption === 'none' || $encryption === '') {
            $mail->SMTPSecure = false;
            $mail->SMTPAutoTLS = false;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($toEmail, $toName);

        $visitorEmail = trim((string) ($data['email'] ?? ''));
        $visitorName = trim((string) ($data['name'] ?? 'Visitante'));
        if ($visitorEmail !== '' && filter_var($visitorEmail, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($visitorEmail, $visitorName !== '' ? $visitorName : 'Visitante');
        }

        $subject = trim((string) ($data['subject'] ?? 'Nuevo mensaje desde el portafolio'));
        $message = trim((string) ($data['message'] ?? ''));

        $mail->Subject = '[Portafolio] ' . ($subject !== '' ? $subject : 'Nuevo mensaje desde el portafolio');
        $mail->isHTML(false);
        $mail->Body = "Nombre: " . ($visitorName !== '' ? $visitorName : 'No indicado') . "\n"
            . "Correo: " . ($visitorEmail !== '' ? $visitorEmail : 'No indicado') . "\n"
            . "Asunto: " . ($subject !== '' ? $subject : 'Sin asunto') . "\n\n"
            . "Mensaje:\n" . $message . "\n";

        return $mail->send();
    } catch (Exception $e) {
        error_log('PHPMailer SMTP error: ' . $mail->ErrorInfo . ' | ' . $e->getMessage());
        return false;
    }
}

function appendContactLog(string $projectRoot, string $entry): void
{
    $storageDir = $projectRoot . DIRECTORY_SEPARATOR . 'storage';
    if (!is_dir($storageDir)) {
        @mkdir($storageDir, 0775, true);
    }

    $logFile = $storageDir . DIRECTORY_SEPARATOR . 'contact_messages.log';
    @file_put_contents($logFile, $entry . PHP_EOL, FILE_APPEND | LOCK_EX);
}

function isContactRateLimited(int $maxAttempts = 3, int $windowSeconds = 60): bool
{
    $now = time();
    $timestamps = $_SESSION['contact_attempts'] ?? [];
    if (!is_array($timestamps)) {
        $timestamps = [];
    }

    $recent = array_values(array_filter(
        $timestamps,
        static fn($ts): bool => is_int($ts) && ($now - $ts) < $windowSeconds
    ));

    if (count($recent) >= $maxAttempts) {
        $_SESSION['contact_attempts'] = $recent;
        return true;
    }

    $recent[] = $now;
    $_SESSION['contact_attempts'] = $recent;
    return false;
}

function redirectAfterContactPost(string $fallbackUrl): never
{
    $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $path = parse_url($requestUri, PHP_URL_PATH);
    $query = parse_url($requestUri, PHP_URL_QUERY);

    $target = is_string($path) && str_starts_with($path, '/') ? $path : $fallbackUrl;
    if (is_string($query) && $query !== '') {
        $target .= '?' . $query;
    }

    header('Location: ' . $target, true, 303);
    exit;
}

/**
 * @param array<string, string> $perfil
 * @return array{error_keys: list<string>, success_key: ?string, form: array<string, string>}
 */
function handleContactForm(array $perfil): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $projectRoot = dirname(__DIR__);
    $emptyForm = ['nombre' => '', 'correo' => '', 'asunto' => '', 'mensaje' => ''];

    $resultado = [
        'error_keys'  => [],
        'success_key' => null,
        'form'        => $emptyForm,
    ];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        if (!empty($_SESSION['contact_flash']) && is_array($_SESSION['contact_flash'])) {
            $flash = $_SESSION['contact_flash'];
            unset($_SESSION['contact_flash']);

            $resultado['error_keys']  = is_array($flash['error_keys'] ?? null) ? array_values($flash['error_keys']) : [];
            $resultado['success_key'] = is_string($flash['success_key'] ?? null) ? $flash['success_key'] : null;
            $resultado['form']        = array_merge($emptyForm, is_array($flash['form'] ?? null) ? $flash['form'] : []);
        }
        return $resultado;
    }

    $form = [
        'nombre'  => trim((string) ($_POST['nombre'] ?? $_POST['name'] ?? '')),
        'correo'  => trim((string) ($_POST['correo'] ?? $_POST['email'] ?? '')),
        'asunto'  => trim((string) ($_POST['asunto'] ?? $_POST['subject'] ?? '')),
        'mensaje' => trim((string) ($_POST['mensaje'] ?? $_POST['message'] ?? '')),
    ];

    $fallbackRedirect = '/portafolio-web/views/contact.php';

    $honeypot = trim((string) ($_POST['website'] ?? $_POST['hp_field'] ?? ''));
    if ($honeypot !== '') {
        $_SESSION['contact_flash'] = [
            'error_keys'  => [],
            'success_key' => 'contact.success_body',
            'form'        => $emptyForm,
        ];
        redirectAfterContactPost($fallbackRedirect);
    }

    $sessionToken = (string) ($_SESSION['csrf_token'] ?? '');
    $postedToken = (string) ($_POST['csrf_token'] ?? '');
    if ($sessionToken === '' || $postedToken === '' || !hash_equals($sessionToken, $postedToken)) {
        $_SESSION['contact_flash'] = [
            'error_keys'  => ['contact.error.csrf'],
            'success_key' => null,
            'form'        => $form,
        ];
        redirectAfterContactPost($fallbackRedirect);
    }

    if (isContactRateLimited(3, 60)) {
        $_SESSION['contact_flash'] = [
            'error_keys'  => ['contact.error.rate_limit'],
            'success_key' => null,
            'form'        => $form,
        ];
        redirectAfterContactPost($fallbackRedirect);
    }

    $errorKeys = [];
    if ($form['nombre'] === '' || mb_strlen($form['nombre']) < 2 || mb_strlen($form['nombre']) > 100) {
        $errorKeys[] = 'contact.error.name';
    }
    if ($form['correo'] === '' || mb_strlen($form['correo']) > 160 || !filter_var($form['correo'], FILTER_VALIDATE_EMAIL)) {
        $errorKeys[] = 'contact.error.email';
    }
    if ($form['asunto'] === '' || mb_strlen($form['asunto']) < 3 || mb_strlen($form['asunto']) > 140) {
        $errorKeys[] = 'contact.error.subject';
    }
    if ($form['mensaje'] === '' || mb_strlen($form['mensaje']) < 10 || mb_strlen($form['mensaje']) > 2500) {
        $errorKeys[] = 'contact.error.message';
    }

    if ($errorKeys !== []) {
        $_SESSION['contact_flash'] = [
            'error_keys'  => $errorKeys,
            'success_key' => null,
            'form'        => $form,
        ];
        redirectAfterContactPost($fallbackRedirect);
    }

    $mailOk = sendContactMail($projectRoot, [
        'name'    => $form['nombre'],
        'email'   => $form['correo'],
        'subject' => $form['asunto'],
        'message' => $form['mensaje'],
    ], $perfil);

    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $timestamp = date('Y-m-d H:i:s');
    $safeSubject = str_replace(["\r", "\n"], ' ', $form['asunto']);
    appendContactLog(
        $projectRoot,
        "[{$timestamp}] ip={$ip} mail_ok=" . ($mailOk ? '1' : '0') . " from={$form['correo']} subject=\"{$safeSubject}\""
    );

    if ($mailOk) {
        $_SESSION['contact_flash'] = [
            'error_keys'  => [],
            'success_key' => 'contact.success_body',
            'form'        => $emptyForm,
        ];
    } else {
        $_SESSION['contact_flash'] = [
            'error_keys'  => ['contact.error.send'],
            'success_key' => null,
            'form'        => $form,
        ];
    }

    redirectAfterContactPost($fallbackRedirect);
}