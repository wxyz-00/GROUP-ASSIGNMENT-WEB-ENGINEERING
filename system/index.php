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
    $page = field('page', $_GET)
        ?: (isset($_SESSION['id']) ? 'dashboard' : (isset($_SESSION['staff']) ? 'supervisor' : 'login'));
    $methods = [
        'dashboard' => ['GET'], 'dashboard-live' => ['GET'],
        'login' => ['GET', 'POST'], 'register' => ['GET', 'POST'], 'logout' => ['POST'],
        'profile' => ['GET', 'POST'], 'eligibility' => ['GET', 'POST'],
        'companies' => ['GET'], 'search' => ['GET'], 'placement' => ['GET', 'POST'],
        'download' => ['GET'], 'documents' => ['GET', 'POST'],
        'feedback' => ['GET'], 'logbook' => ['GET', 'POST'],
        'supervisor' => ['GET'], 'review' => ['GET', 'POST'], 'review-file' => ['GET'],
    ];
    // Module 7: pages only staff may open. Every other signed-in page is for students only.
    $staffPages = ['supervisor', 'review', 'review-file'];
    if (!isset($methods[$page])) {
        problem(404, 'This page does not exist.');
    }
    if (!in_array($_SERVER['REQUEST_METHOD'], $methods[$page], true)) {
        header('Allow: ' . implode(', ', $methods[$page]));
        problem(405, 'This page does not accept that request method.');
    }

    $db = new Database();
    $students = new Student($db);
    $staff = new Staff($db);
    $profile = new ProfileController($students, $staff);
    $id = $_SESSION['id'] ?? null;
    $staffId = $_SESSION['staff'] ?? null;
    $public = in_array($page, ['login', 'register'], true);
    if ($id !== null) {
        $_SESSION['profile'] = $students->profile($id);
        if (!$_SESSION['profile']) {
            $profile->logout();
        }
        if ($public) {
            redirect('dashboard');
        }
        if (in_array($page, $staffPages, true)) {
            problem(403, 'This page is only for academic supervisors.');
        }
    } elseif ($staffId !== null) {
        $_SESSION['staff_profile'] = $staff->profile($staffId);
        if (!$_SESSION['staff_profile']) {
            $profile->logout();
        }
        if ($public) {
            redirect('supervisor');
        }
        if (!in_array($page, [...$staffPages, 'logout'], true)) {
            problem(403, 'This page is only for students. Supervisors can use My students.');
        }
    } elseif (!$public) {
        if (in_array($page, ['search', 'download', 'review-file', 'dashboard-live'], true)) {
            problem(401, 'Sign in to continue.');
        }
        redirect('login', 'Sign in to access your training record.');
    }

    $files = new Document($db);
    $companies = new Company($db);
    $eligibility = new Eligibility($db, $files);
    $placements = new Placement($db, $files, $eligibility);
    $feedback = new Feedback($db);
    $logbook = new Logbook($db);
    $supervisor = new SupervisorController($staff, $feedback, $eligibility, $placements, $files, $logbook);
    match ($page) {
        'dashboard', 'dashboard-live' => (new DashboardController(
            new Dashboard($eligibility, $placements, $files, $logbook, $staff, $feedback)
        ))->show($id, $page === 'dashboard-live'),
        'register', 'profile' => $profile->edit($id),
        'login' => $profile->login(),
        'logout' => $profile->logout(),
        'eligibility' => (new EligibilityController($eligibility, $placements))->edit($id),
        'companies', 'search' => (new CompanyController($companies))->directory($page === 'search'),
        'placement' => (new PlacementController($placements, $companies, $eligibility, $files))->edit($id),
        'download' => PdfController::download($files, $id),
        'documents' => (new DocumentController($files))->edit($id),
        'feedback' => (new FeedbackController($staff, $feedback, $files))->inbox($id),
        'logbook' => (new LogbookController($logbook))->edit($id),
        'supervisor' => $supervisor->home($staffId),
        'review' => $supervisor->review($staffId),
        'review-file' => $supervisor->file($staffId),
    };
} catch (Throwable $e) {
    error_log('MyIntern ' . get_class($e) . ' ' . $e->getCode() . ' in ' . basename($e->getFile()) . ':' . $e->getLine());
    problem(500, 'The portal could not complete the request. Check that MySQL is running and the lab database is imported.');
}
