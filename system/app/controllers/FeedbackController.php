<?php
declare(strict_types=1);

/** Module 7 - the student's read-only view of their supervisor and feedback. */
final class FeedbackController
{
    public function __construct(private Staff $staff, private Feedback $feedback, private Document $files) {}

    public function inbox(int $student): void
    {
        $supervisor = $this->staff->supervisorOf($student);
        $feedback = $this->feedback->forStudent($student);
        $summary = $this->files->summary($student);
        view('feedback', 'Supervisor feedback', compact('supervisor', 'feedback', 'summary'));
    }
}
