<?php
declare(strict_types=1);

final class LogbookController
{
    public function __construct(private Logbook $logbook) {}

    public function edit(int $student): void
    {
        $error = '';
        $values = [
            'entry' => '', 'week_number' => '', 'log_date' => '', 'task_description' => '',
            'learning_outcomes' => '', 'challenges' => '', 'progress' => '',
        ];

        if (post()) {
            foreach (array_keys($values) as $field) {
                $values[$field] = field($field);
            }
            try {
                $this->logbook->save($student, $values, field('action'));
                redirect('logbook', field('action') === 'submit'
                    ? 'Logbook entry submitted to your academic supervisor.'
                    : 'Logbook draft saved.');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        } else {
            $entry = field('entry', $_GET);
            if ($entry !== '') {
                $record = ctype_digit($entry) ? $this->logbook->findForStudent($student, (int) $entry) : false;
                if (!$record) {
                    problem(404, 'This logbook entry does not exist.');
                }
                if ($record['status'] !== 'Draft') {
                    problem(403, 'Only draft entries can be edited.');
                }
                foreach (array_keys($values) as $field) {
                    $values[$field] = (string) ($record[$field] ?? '');
                }
            }
        }

        $entries = $this->logbook->forStudent($student);
        view('logbook', 'Weekly logbook', compact('entries', 'values', 'error'));
    }
}
