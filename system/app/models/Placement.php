<?php
declare(strict_types=1);

final class Placement
{
    public function __construct(
        private Database $db, private Document $files, private Eligibility $eligibility
    ) {}

    public function find(int $student): array|false
    {
        return $this->db->run(
            'SELECT p.*, c.name, c.city, c.state FROM placements p
             JOIN companies c ON p.company_id = c.id WHERE p.student_id = ?', [$student]
        )->fetch();
    }

    public function save(int $student, array $input, bool $confirm, ?array $letter): void
    {
        $this->db->edit($student, function () use ($student, $input, $confirm, $letter) {
            $company = (int) $input['company_id'];
            if (!$this->db->run('SELECT id FROM companies WHERE id = ?', [$company])->fetch()) {
                throw new DomainException('Select a company in the directory.');
            }
            $old = $this->find($student);
            if ($old && (int) $old['company_id'] !== $company) {
                // Remove the old acceptance letter when the company changes.
                $this->files->remove($student, 'letter');
            }
            if ($letter) {
                $this->files->replace($student, 'letter', $letter);
            }
            if ($confirm && !$this->eligibility->review($student)['ready']) {
                throw new DomainException('Finish the checklist and upload a transcript before confirming. You can save a draft now.');
            }
            if ($confirm && !$this->files->info($student, 'letter')) {
                throw new DomainException('Attach the acceptance letter for this company before confirming.');
            }
            $this->db->run(
                'INSERT INTO placements (student_id, company_id, position, start_date, end_date, status)
                 VALUES (?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE company_id = VALUES(company_id), position = VALUES(position),
                 start_date = VALUES(start_date), end_date = VALUES(end_date), status = VALUES(status)',
                [$student, $company, $input['position'], $input['start_date'], $input['end_date'],
                 $confirm ? 'Confirmed' : 'Draft']
            );
        });
    }

    public function delete(int $student): void
    {
        $this->db->edit($student, function () use ($student) {
            $this->db->run('DELETE FROM placements WHERE student_id = ?', [$student]);
            $this->files->remove($student, 'letter');
        });
    }
}
