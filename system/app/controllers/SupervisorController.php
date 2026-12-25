<?php
declare(strict_types=1);

/** Module 7 - academic supervisor pages. index.php only routes signed-in staff here. */
final class SupervisorController
{
    public function __construct(
        private Staff $staff, private Feedback $feedback, private Eligibility $eligibility,
        private Placement $placements, private Document $files, private Logbook $logbook
    ) {}

    /** "My students": every assigned student with their placement. */
    public function home(int $supervisor): void
    {
        $students = $this->staff->students($supervisor);
        $counts = ['total' => count($students), 'Confirmed' => 0, 'Draft' => 0, 'none' => 0, 'pending' => 0, 'logbooks_pending' => 0];
        foreach ($students as $row) {
            $counts[$row['placement'] ?? 'none']++;
            $counts['pending'] += (int) $row['pending'];
            $counts['logbooks_pending'] += (int) $row['logbooks_pending'];
        }
        view('supervisor', 'My students', compact('students', 'counts'));
    }

    /** One student's record: eligibility, placement, documents and feedback. */
    public function review(int $supervisor): void
    {
        // Named $trainee because view() already uses $student for the signed-in student.
        $trainee = $this->assigned($supervisor);
        $id = (int) $trainee['id'];
        $error = '';
        $draft = ['topic' => 'General', 'comment' => ''];
        if (post()) {
            try {
                $action = field('action');
                if ($action === 'feedback') {
                    $draft = ['topic' => field('topic'), 'comment' => field('comment')];
                    $this->feedback->add($supervisor, $id, $draft['topic'], $draft['comment']);
                    redirect('review', 'Feedback sent to ' . $trainee['full_name'] . '.', ['student' => $id]);
                }
                if ($action === 'review_logbook') {
                    $this->logbook->review($id, (int) field('entry'), field('status'), field('review_comment'));
                    redirect('review', 'Logbook entry reviewed.', ['student' => $id]);
                }
                if ($action === 'verify' || $action === 'reject') {
                    $label = $this->reviewDocument($id, $action === 'verify' ? 'Verified' : 'Rejected');
                    redirect('review', "$label " . ($action === 'verify' ? 'verified.' : 'rejected. The student can see your reason.'),
                        ['student' => $id]);
                }
                throw new DomainException('Choose a valid action.');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }
        $eligibility = $this->eligibility->review($id);
        $placement = $this->placements->find($id);
        $documents = $this->files->all($id);
        $summary = $this->files->summary($id);
        $feedback = $this->feedback->forStudent($id);
        $logbooks = $this->logbook->forStudent($id);
        view('review', $trainee['full_name'],
            compact('trainee', 'eligibility', 'placement', 'documents', 'summary', 'feedback', 'logbooks', 'draft', 'error'));
    }

    /** Download a PDF of an assigned student. */
    public function file(int $supervisor): never
    {
        PdfController::download($this->files, (int) $this->assigned($supervisor)['id']);
    }

    private function reviewDocument(int $student, string $status): string
    {
        $kind = field('kind');
        $file = Document::isKind($kind) ? $this->files->info($student, $kind) : false;
        if (!$file) {
            throw new DomainException('The student has not uploaded this document.');
        }
        // Stop a review of a file the supervisor has not seen.
        if ((string) $file['id'] !== field('document')) {
            throw new DomainException('The student uploaded a new copy while you were reviewing. Open the new file before you verify or reject it.');
        }
        $this->files->review($student, $kind, $status, field('remark'));
        return Document::KINDS[$kind]['label'];
    }

    /** The student in ?student=, only if assigned to this supervisor. */
    private function assigned(int $supervisor): array
    {
        $id = field('student', $_GET);
        $trainee = ctype_digit($id) ? $this->staff->student($supervisor, (int) $id) : false;
        if (!$trainee) {
            problem(404, 'This student is not assigned to you.');
        }
        return $trainee;
    }
}
