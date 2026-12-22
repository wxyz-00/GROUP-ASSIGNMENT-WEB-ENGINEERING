<?php
declare(strict_types=1);

final class PlacementController
{
    public function __construct(
        private Placement $placements, private Company $companies,
        private Eligibility $eligibility, private Document $files
    ) {}

    public function edit(int $student): void
    {
        $existing = $this->placements->find($student);
        $values = $existing ?: [];
        $error = '';
        if (post()) {
            try {
                $action = field('action');
                if ($action === 'delete' && field('agree') === 'yes') {
                    $this->placements->delete($student);
                    redirect('placement', 'Placement and acceptance letter removed.');
                }
                if (!in_array($action, ['draft', 'confirm'], true)) {
                    throw new DomainException('Choose a valid action.');
                }
                foreach (['company_id', 'position', 'start_date', 'end_date'] as $key) {
                    $values[$key] = field($key);
                }
                $this->validate($values);
                $confirm = $action === 'confirm';
                $this->placements->save($student, $values, $confirm, PdfController::upload('letter'));
                redirect('placement', $confirm ? 'Placement confirmed. Your acceptance letter is on file.' : 'Placement draft saved.');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        } elseif ($id = field('opportunity', $_GET)) {
            $offer = ctype_digit($id) ? $this->companies->opportunity((int) $id) : false;
            if (!$offer) {
                problem(404, 'This opportunity is unavailable. Choose another company.');
            }
            $values = ['company_id' => $offer['company_id'], 'position' => $offer['title']];
        }
        $companies = $this->companies->all();
        $ready = $this->eligibility->review($student)['ready'];
        $letter = $this->files->info($student, 'letter');
        view('placement', 'My placement', compact('existing', 'values', 'error', 'companies', 'ready', 'letter'));
    }

    private function validate(array $input): void
    {
        if (!ctype_digit($input['company_id']) || (int) $input['company_id'] < 1) {
            throw new DomainException('Choose a company.');
        }
        if (mb_strlen($input['position']) < 2 || mb_strlen($input['position']) > 100) {
            throw new DomainException('Enter the position on your offer in 2 to 100 characters.');
        }
        foreach (['start_date', 'end_date'] as $key) {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $input[$key]);
            if (!$date || $date->format('Y-m-d') !== $input[$key] || (int) $date->format('Y') < 1000) {
                throw new DomainException('Choose valid start and end dates.');
            }
        }
        if ($input['start_date'] >= $input['end_date']) {
            throw new DomainException('The end date must be after the start date.');
        }
    }
}
