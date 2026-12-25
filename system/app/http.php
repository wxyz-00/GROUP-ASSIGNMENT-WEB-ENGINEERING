<?php
declare(strict_types=1);

function field(string $key, ?array $source = null): string
{
    $value = ($source ?? $_POST)[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function redirect(string $page, string $message = '', array $query = []): never
{
    if ($message !== '') {
        $_SESSION['notice'] = $message;
    }
    // $query adds extra parameters, for example ['student' => 5] on the supervisor review page.
    header('Location: index.php?' . http_build_query(['page' => $page] + $query), true, 303);
    exit;
}

function view(string $page, string $title, array $data = []): void
{
    $student = $_SESSION['profile'] ?? null;
    $staffMember = $_SESSION['staff_profile'] ?? null; // Module 7: signed-in supervisor
    $notice = $_SESSION['notice'] ?? '';
    unset($_SESSION['notice']);
    extract($data, EXTR_SKIP);
    require __DIR__ . '/views/layout.php';
}

function problem(int $code, string $message): never
{
    http_response_code($code);
    if (in_array(field('page', $_GET), ['search', 'dashboard-live'], true)) {
        header('Content-Type: application/json');
        echo json_encode(['error' => $message]);
    } else {
        view('problem', 'Request interrupted', ['message' => $message]);
    }
    exit;
}

function startSession(): void
{
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', '1800');
    session_name('myintern_student');
    session_set_cookie_params([
        'httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax', 'path' => str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])) ?: '/'
    ]);
    session_start();
    if (isset($_SESSION['active']) && time() - $_SESSION['active'] >= 1800) {
        $_SESSION = ['notice' => 'Your session expired. Sign in again.'];
        session_regenerate_id(true);
    }
    // An automatic dashboard refresh does not count as student activity.
    if (field('page', $_GET) !== 'dashboard-live') {
        $_SESSION['active'] = time();
    }
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    if (post()) {
        if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            problem(413, 'The request was too large. Try a smaller PDF.');
        }
        if (!hash_equals($_SESSION['csrf'], field('csrf'))) {
            problem(403, 'This form has expired. Return to the portal and try again.');
        }
    }
}
