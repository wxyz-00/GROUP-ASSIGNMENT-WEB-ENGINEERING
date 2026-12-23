<?php
declare(strict_types=1);
define('MYINTERN', true);

// Main page routing.
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Kuala_Lumpur');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; object-src 'none'; frame-ancestors 'none'; form-action 'self'");

require __DIR__ . '/app/http.php';
require __DIR__ . '/app/views/helpers.php';
foreach (['models', 'controllers'] as $folder) {
    foreach (glob(__DIR__ . "/app/$folder/*.php") as $file) {
        require_once $file;
    }
}

try {
    startSession();
    $page = field('page', $_GET) ?: (isset($_SESSION['id']) ? 'profile' : 'login');
    $methods = [
        'login' => ['GET', 'POST'], 'register' => ['GET', 'POST'], 'logout' => ['POST'],
        'profile' => ['GET', 'POST'], 'eligibility' => ['GET', 'POST'],
        'companies' => ['GET'], 'search' => ['GET'], 'placement' => ['GET', 'POST'],
        'download' => ['GET'], 'documents' => ['GET', 'POST'],
    ];
    if (!isset($methods[$page])) {
        problem(404, 'This page does not exist.');
    }
    if (!in_array($_SERVER['REQUEST_METHOD'], $methods[$page], true)) {
        header('Allow: ' . implode(', ', $methods[$page]));
        problem(405, 'This page does not accept that request method.');
    }

    $db = new Database();
    $students = new Student($db);
    $profile = new ProfileController($students);
    $id = $_SESSION['id'] ?? null;
    $public = in_array($page, ['login', 'register'], true);
    if ($id !== null) {
        $_SESSION['profile'] = $students->profile($id);
        if (!$_SESSION['profile']) {
            $profile->logout();
        }
        if ($public) {
            redirect('profile');
        }
    } elseif (!$public) {
        if (in_array($page, ['search', 'download'], true)) {
            problem(401, 'Sign in to continue.');
        }
        redirect('login', 'Sign in to access your training record.');
    }

    $files = new Document($db);
    $companies = new Company($db);
    $eligibility = new Eligibility($db, $files);
    $placements = new Placement($db, $files, $eligibility);
    match ($page) {
        'register', 'profile' => $profile->edit($id),
        'login' => $profile->login(),
        'logout' => $profile->logout(),
        'eligibility' => (new EligibilityController($eligibility, $placements))->edit($id),
        'companies', 'search' => (new CompanyController($companies))->directory($page === 'search'),
        'placement' => (new PlacementController($placements, $companies, $eligibility, $files))->edit($id),
        'download' => PdfController::download($files, $id),
        'documents' => (new DocumentController($files))->edit($id),
    };
} catch (Throwable $e) {
    error_log('MyIntern ' . get_class($e) . ' ' . $e->getCode() . ' in ' . basename($e->getFile()) . ':' . $e->getLine());
    problem(500, 'The portal could not complete the request. Check that MySQL is running and the lab database is imported.');
}
