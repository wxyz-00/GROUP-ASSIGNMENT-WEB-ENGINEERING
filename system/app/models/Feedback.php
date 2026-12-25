<?php
declare(strict_types=1);

/**
 * Module 7 - comments an academic supervisor leaves for a student.
 * Logbook review comments are stored on their individual weekly entries.
 */
final class Feedback
{
    public const TOPICS = ['General', 'Eligibility', 'Placement', 'Documents', 'Logbook'];

    public function __construct(private Database $db) {}

    /** Newest first, with the supervisor's name. */
    public function forStudent(int $student, bool $preview = false): array
    {
        return $this->db->run(
            'SELECT f.id, f.topic, f.comment, f.created_at, s.full_name AS supervisor
             FROM feedback f JOIN staff s ON s.id = f.supervisor_id
             WHERE f.student_id = ?
             ORDER BY f.created_at DESC, f.id DESC' . ($preview ? ' LIMIT 3' : ''),
            [$student]
        )->fetchAll();
    }

    public function add(int $supervisor, int $student, string $topic, string $comment): void
    {
        if (!in_array($topic, self::TOPICS, true)) {
            throw new DomainException('Choose what your feedback is about.');
        }
        $comment = trim($comment);
        if (mb_strlen($comment) < 2 || mb_strlen($comment) > 1000) {
            throw new DomainException('Write your feedback in 2 to 1000 characters.');
        }
        $this->db->run(
            'INSERT INTO feedback (student_id, supervisor_id, topic, comment) VALUES (?, ?, ?, ?)',
            [$student, $supervisor, $topic, $comment]
        );
    }
}
