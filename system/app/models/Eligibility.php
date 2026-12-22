<?php
declare(strict_types=1);

final class Eligibility
{
    public function __construct(private Database $db, private Document $files) {}

    public function review(int $student): array
    {
        $courses = $this->db->run(
            'SELECT c.*, (x.student_id IS NOT NULL) AS done FROM courses c
             LEFT JOIN completions x ON x.course_id = c.id AND x.student_id = ?
             ORDER BY c.id', [$student]
        )->fetchAll();
        $transcript = $this->files->info($student, 'transcript');
        $completed = array_filter($courses, fn($course) => $course['done']);
        $earned = array_sum(array_column($completed, 'credits'));
        $target = array_sum(array_column($courses, 'credits'));
        $ready = $target > 0 && count($completed) === count($courses) && $transcript;
        return compact('courses', 'transcript', 'earned', 'target', 'ready');
    }

    public function save(int $student, array $selected, ?array $pdf): void
    {
        $this->db->edit($student, function () use ($student, $selected, $pdf) {
            $courseIds = array_column($this->review($student)['courses'], 'id');
            if (array_diff($selected, $courseIds)) {
                throw new DomainException('The course list changed. Reload the page and review your choices.');
            }
            $this->db->run('DELETE FROM completions WHERE student_id = ?', [$student]);
            foreach ($selected as $course) {
                $this->db->run('INSERT INTO completions (student_id, course_id) VALUES (?, ?)',
                    [$student, $course]);
            }
            if ($pdf) {
                $this->files->replace($student, 'transcript', $pdf);
            }
            if (!$this->review($student)['ready']) {
                $this->db->run(
                    "UPDATE placements SET status = 'Draft' WHERE student_id = ? AND status = 'Confirmed'",
                    [$student]
                );
            }
        });
    }
}
