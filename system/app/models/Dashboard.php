<?php
declare(strict_types=1);

/** Module 8 combines the other modules' saved records without writing new progress data. */
final class Dashboard
{
    public function __construct(
        private Eligibility $eligibility, private Placement $placements, private Document $files,
        private Logbook $logbook, private Staff $staff, private Feedback $feedback
    ) {}

    public function summary(int $student, DateTimeImmutable $today): array
    {
        $review = $this->eligibility->review($student);
        $placement = $this->placements->find($student);
        $documents = $this->files->all($student);
        $counts = $this->files->summary($student, $documents);
        $supervisor = $this->staff->supervisorOf($student);
        $entries = $this->logbook->progressForStudent($student);
        $messages = $this->feedback->forStudent($student, true);

        $training = $this->period($placement, $today);
        $logs = $this->weeks($entries, $training, $today);
        $completed = count(array_filter($review['courses'], fn($item) => $item['done']));
        $remaining = count($review['courses']) - $completed;
        $eligibilityState = match (true) {
            ($documents['transcript']['file']['status'] ?? '') === 'Rejected' => 'Replace rejected transcript',
            $review['ready'] => 'Ready for review',
            !$remaining && $review['target'] > 0 => 'Transcript needed',
            default => 'In progress',
        };
        $tasks = $this->actions($documents, $placement, $review['ready'], $remaining, $logs['rows']);
        $notes = $this->recentNotes($messages, $entries, $documents);
        return compact('review', 'placement', 'training', 'documents', 'counts', 'supervisor',
            'logs', 'completed', 'eligibilityState', 'tasks', 'notes');
    }

    /** Each confirmed training week begins seven days after the previous one. */
    private function period(array|false $placement, DateTimeImmutable $today): ?array
    {
        if (!$placement || $placement['status'] !== 'Confirmed') {
            return null;
        }
        $start = new DateTimeImmutable($placement['start_date']);
        $end = new DateTimeImmutable($placement['end_date']);
        $days = (int) $start->diff($end)->format('%r%a') + 1;
        if ($days < 1) {
            return null;
        }
        $elapsed = max(0, min($days, (int) $start->diff($today)->format('%r%a')));
        $weeks = (int) ceil($days / 7);
        $started = $today < $start ? 0 : min($weeks, intdiv($elapsed, 7) + 1);
        $label = match (true) {
            $today < $start => 'Starts ' . $start->format('j M Y'),
            $today > $end => 'Training period ended',
            default => "Week $started of $weeks",
        };
        return compact('days', 'elapsed', 'started', 'label', 'start', 'end');
    }

    private function weeks(array $entries, ?array $training, DateTimeImmutable $today): array
    {
        // Module 6 accepts week 1 to 52. Keep one record per week (newest id first).
        $rows = [];
        foreach ($entries as $entry) {
            $n = (int) $entry['week_number'];
            $rows[$n] ??= $entry;
        }
        // Include gaps in the period so that recording only week 3 cannot produce 3/3.
        for ($n = 1; $n <= min($training['started'] ?? 0, 52); $n++) {
            $rows[$n] ??= ['week_number' => $n, 'status' => 'Missing'];
        }
        foreach ($rows as $n => $row) {
            $rows[$n]['reminder'] = $this->reminder($n, $row['status'], $training, $today);
        }
        ksort($rows);
        $counts = array_count_values(array_column($rows, 'status'));
        $drafts = $counts['Draft'] ?? 0;
        $missing = $counts['Missing'] ?? 0;
        $approved = $counts['Approved'] ?? 0;
        $submitted = ($counts['Submitted'] ?? 0) + ($counts['Reviewed'] ?? 0) + $approved;
        return compact('rows', 'drafts', 'missing', 'approved', 'submitted');
    }

    /** Estimated only. Do not change a saved status or infer any document deadlines. */
    private function reminder(int $week, string $status, ?array $training, DateTimeImmutable $today): ?array
    {
        if (!$training || !in_array($status, ['Missing', 'Draft'], true)) {
            return null;
        }
        $offset = 7 * ($week - 1);
        if ($offset < 0 || $offset >= $training['days']) {
            return null;
        }
        $weekEnd = $training['start']->modify('+' . ($offset + 6) . ' days');
        $date = min($weekEnd, $training['end']);
        $days = (int) $today->diff($date)->format('%r%a');
        $text = match (true) {
            $days < 0 => 'Past estimated deadline',
            $days === 0 => 'Estimated due today',
            $days === 1 => 'Estimated due tomorrow',
            default => 'Estimated due date',
        };
        return ['date' => $date->format('j M Y'), 'text' => $text, 'days' => $days];
    }

    private function actions(array $documents, array|false $placement, bool $ready, int $remaining, array $weeks): array
    {
        $tasks = [];
        $add = static function (string $title, string $detail, string $url, string $symbol,
                                bool $rejected = false, ?array $reminder = null)
            use (&$tasks): void {
            $tasks[] = compact('title', 'detail', 'url', 'symbol', 'rejected', 'reminder');
        };

        // Only the owning module can replace a rejected file.
        foreach ($documents as $kind => $doc) {
            if ($doc['required'] && ($doc['file']['status'] ?? '') === 'Rejected') {
                $add('Replace ' . strtolower($doc['label']), $doc['file']['remark'] ?: 'Upload a corrected PDF',
                    $this->fileLink($kind, $doc), 'documents', true);
            }
        }
        if ($remaining) {
            $add('Complete your course checklist', "$remaining remaining", '?page=eligibility', 'eligibility');
        }
        if (!$documents['transcript']['file']) {
            $add('Upload your transcript', 'Eligibility', '?page=eligibility#evidence', 'eligibility');
        }
        if (!$placement) {
            $add('Choose a training company', 'Explore available roles', '?page=companies', 'companies');
        } elseif (!$documents['letter']['file']) {
            $add('Attach your acceptance letter', 'Placement', '?page=placement', 'placement');
        } elseif ($placement['status'] === 'Draft' && $ready
            && $documents['letter']['file']['status'] !== 'Rejected'
            && $documents['transcript']['file']['status'] !== 'Rejected') {
            $add('Confirm your placement', $placement['name'], '?page=placement', 'placement');
        }
        foreach ($weeks as $n => $entry) {
            if ($entry['status'] === 'Missing') {
                $add("Add week $n log", 'Missing', '?page=logbook&week=' . $n, 'logbook', false, $entry['reminder']);
            } elseif ($entry['status'] === 'Draft') {
                $add("Finish week $n log", 'Draft', '?page=logbook&entry=' . (int) $entry['id'], 'logbook', false, $entry['reminder']);
            }
        }
        foreach (['form', 'report'] as $kind) {
            $doc = $documents[$kind];
            if (!$doc['file']) {
                $add('Upload ' . strtolower($doc['label']), 'Required document', $this->fileLink($kind, $doc), 'documents');
            }
        }
        // Surface past and imminent weekly reminders, then rejections and other actions.
        $order = static fn($task) => $task['rejected'] ? 2 : ($task['reminder']['days'] ?? PHP_INT_MAX);
        usort($tasks, static fn($a, $b) => $order($a) <=> $order($b));
        return $tasks;
    }

    private function fileLink(string $kind, array $doc): string
    {
        return match ($doc['owner']) {
            'eligibility' => '?page=eligibility#evidence',
            'placement' => '?page=placement',
            default => '?page=documents#doc-' . $kind,
        };
    }

    /** Log reviews and document remarks are stored separately from the feedback inbox. */
    private function recentNotes(array $messages, array $entries, array $documents): array
    {
        $notes = [];
        foreach ($messages as $note) {
            $notes[] = ['topic' => $note['topic'], 'author' => $note['supervisor'], 'body' => $note['comment'],
                'date' => $note['created_at'], 'url' => '?page=feedback'];
        }
        foreach ($entries as $row) {
            if ($row['supervisor_comment'] && $row['reviewed_at']) {
                $notes[] = ['topic' => 'Week ' . $row['week_number'] . ' · ' . $row['status'],
                    'author' => 'Logbook review', 'body' => $row['supervisor_comment'],
                    'date' => $row['reviewed_at'], 'url' => '?page=logbook#log-' . (int) $row['id']];
            }
        }
        foreach ($documents as $kind => $doc) {
            $file = $doc['file'];
            if ($file && $file['remark'] && $file['reviewed_at']) {
                $notes[] = ['topic' => $doc['label'] . ' · ' . $file['status'],
                    'author' => 'Document review', 'body' => $file['remark'],
                    'date' => $file['reviewed_at'], 'url' => '?page=documents#doc-' . $kind];
            }
        }
        usort($notes, fn($a, $b) => $b['date'] <=> $a['date']);
        return array_slice($notes, 0, 3);
    }
}
