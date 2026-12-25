<?php
declare(strict_types=1);

final class DashboardController
{
    public function __construct(private Dashboard $dashboard) {}

    public function show(int $studentId, bool $live): void
    {
        // index.php has already loaded the profile for the signed-in student.
        if (($_SESSION['profile']['role'] ?? '') !== 'student') {
            problem(403, 'This dashboard is for students.');
        }
        $now = new DateTimeImmutable();
        $updated = $now->format('g:i:s a');
        $summary = $this->dashboard->summary($studentId, $now->setTime(0, 0));
        if (!$live) {
            view('dashboard', 'Training dashboard', compact('summary', 'updated', 'studentId'));
            return;
        }

        // Both requests use the same escaped template, so counts and links stay in sync.
        ob_start();
        require __DIR__ . '/../views/dashboard-content.php';
        $html = ob_get_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(compact('html', 'updated', 'studentId'), JSON_THROW_ON_ERROR);
    }
}
