<?php
declare(strict_types=1);

final class Logbook
{
    private const TEXT_LIMIT = 5000;

    public function __construct(private Database $db) {}

    /** Dashboard refreshes only need status and review data, not the full weekly write-up. */
    public function progressForStudent(int $student): array
    {
        return $this->db->run(
            'SELECT id, week_number, status, supervisor_comment, reviewed_at
             FROM logbook WHERE student_id = ? ORDER BY week_number DESC, id DESC',
            [$student]
        )->fetchAll();
    }

    public function forStudent(int $student): array
    {
        return $this->db->run(
            'SELECT id, week_number, log_date, task_description, learning_outcomes, challenges, progress,
                    status, supervisor_comment, submitted_at, reviewed_at, created_at, updated_at
             FROM logbook WHERE student_id = ? ORDER BY week_number DESC, id DESC',
            [$student]
        )->fetchAll();
    }

    public function findForStudent(int $student, int $entry): array|false
    {
        return $this->db->run(
            "SELECT id, week_number, log_date, task_description, learning_outcomes, challenges, progress, status
             FROM logbook WHERE student_id = ? AND id = ?",
            [$student, $entry]
        )->fetch();
    }

    public function save(int $student, array $fields, string $action): void
    {
        if (!in_array($action, ['draft', 'submit'], true)) {
            throw new DomainException('Choose whether to save this entry or submit it for review.');
        }

        $week = $fields['week_number'] ?? '';
        if (!is_string($week) || !ctype_digit($week) || (int) $week < 1 || (int) $week > 52) {
            throw new DomainException('Choose a week number from 1 to 52.');
        }
        $week = (int) $week;

        $date = trim((string) ($fields['log_date'] ?? ''));
        if ($date !== '') {
            $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if (!$parsed || $parsed->format('Y-m-d') !== $date) {
                throw new DomainException('Enter a valid activity date.');
            }
        }

        $text = [];
        foreach (['task_description', 'learning_outcomes', 'progress'] as $field) {
            $text[$field] = trim((string) ($fields[$field] ?? ''));
            if (mb_strlen($text[$field]) < 2 || mb_strlen($text[$field]) > self::TEXT_LIMIT) {
                throw new DomainException('Tasks, learning outcomes and progress must each be 2 to 5000 characters.');
            }
        }
        $text['challenges'] = trim((string) ($fields['challenges'] ?? ''));
        if (mb_strlen($text['challenges']) > self::TEXT_LIMIT) {
            throw new DomainException('Challenges must be no more than 5000 characters.');
        }

        $entry = trim((string) ($fields['entry'] ?? ''));
        if ($entry !== '' && !ctype_digit($entry)) {
            throw new DomainException('This logbook entry is invalid.');
        }
        $entryId = $entry === '' ? null : (int) $entry;

        $this->db->edit($student, function () use ($student, $week, $date, $text, $action, $entryId): void {
            if ($entryId !== null) {
                $existing = $this->db->run(
                    'SELECT id, status FROM logbook WHERE id = ? AND student_id = ? FOR UPDATE',
                    [$entryId, $student]
                )->fetch();
                if (!$existing || $existing['status'] !== 'Draft') {
                    throw new DomainException('Only your own draft entries can be changed.');
                }
                $duplicate = $this->db->run(
                    'SELECT id FROM logbook WHERE student_id = ? AND week_number = ? AND id <> ? LIMIT 1',
                    [$student, $week, $entryId]
                )->fetch();
                if ($duplicate) {
                    throw new DomainException('There is already another logbook entry for this week.');
                }
                $this->db->run(
                    "UPDATE logbook
                     SET week_number = ?, log_date = ?, task_description = ?, learning_outcomes = ?,
                         challenges = ?, progress = ?, status = ?,
                         submitted_at = IF(? = 'Submitted', CURRENT_TIMESTAMP, NULL)
                     WHERE id = ? AND student_id = ? AND status = 'Draft'",
                    [
                        $week, $date ?: null, $text['task_description'], $text['learning_outcomes'],
                        $text['challenges'] ?: null, $text['progress'],
                        $action === 'submit' ? 'Submitted' : 'Draft',
                        $action === 'submit' ? 'Submitted' : 'Draft', $entryId, $student,
                    ]
                );
                return;
            }

            $existing = $this->db->run(
                'SELECT status FROM logbook WHERE student_id = ? AND week_number = ? LIMIT 1',
                [$student, $week]
            )->fetch();
            if ($existing) {
                throw new DomainException('There is already an entry for this week. Open it from your logbook list.');
            }
            $status = $action === 'submit' ? 'Submitted' : 'Draft';
            $this->db->run(
                'INSERT INTO logbook
                 (student_id, week_number, log_date, task_description, learning_outcomes, challenges, progress,
                  status, submitted_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, IF(? = \'Submitted\', CURRENT_TIMESTAMP, NULL))',
                [
                    $student, $week, $date ?: null, $text['task_description'], $text['learning_outcomes'],
                    $text['challenges'] ?: null, $text['progress'], $status, $status,
                ]
            );
        });
    }

    public function review(int $student, int $entry, string $status, string $comment): void
    {
        if (!in_array($status, ['Reviewed', 'Approved'], true)) {
            throw new DomainException('Choose Reviewed or Approved.');
        }
        $comment = trim($comment);
        if (mb_strlen($comment) < 2 || mb_strlen($comment) > 1000) {
            throw new DomainException('Add a review comment between 2 and 1000 characters.');
        }
        $updated = $this->db->run(
            "UPDATE logbook SET status = ?, supervisor_comment = ?, reviewed_at = CURRENT_TIMESTAMP
             WHERE id = ? AND student_id = ? AND status = 'Submitted'",
            [$status, $comment, $entry, $student]
        );
        if ($updated->rowCount() !== 1) {
            throw new DomainException('This entry is no longer awaiting review. Refresh the page and try again.');
        }
    }
}
