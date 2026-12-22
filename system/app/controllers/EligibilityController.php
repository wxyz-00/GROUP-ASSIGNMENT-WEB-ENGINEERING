<?php
declare(strict_types=1);

final class EligibilityController
{
    public function __construct(private Eligibility $eligibility, private Placement $placements) {}

    public function edit(int $student): void
    {
        $review = $this->eligibility->review($student);
        $confirmed = ($this->placements->find($student)['status'] ?? '') === 'Confirmed';
        $error = '';
        $selected = array_column(array_filter($review['courses'], fn($c) => $c['done']), 'id');
        if (post()) {
            try {
                $input = $_POST['courses'] ?? [];
                if (!is_array($input)) {
                    throw new DomainException('Select courses from the checklist.');
                }
                $selected = [];
                foreach ($input as $id) {
                    if (!is_string($id) || !ctype_digit($id)) {
                        throw new DomainException('Invalid course selection.');
                    }
                    $selected[] = (int) $id;
                }
                $selected = array_unique($selected);
                $this->eligibility->save($student, $selected, PdfController::upload('transcript'));
                $ready = $this->eligibility->review($student)['ready'];
                $message = $ready ? 'Checklist saved. You are ready to review companies.' : 'Progress saved.';
                if (!$ready && $confirmed) {
                    $message .= ' Your placement has returned to draft.';
                }
                redirect('eligibility', $message);
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }
        view('eligibility', 'Training eligibility', compact('review', 'selected', 'confirmed', 'error'));
    }
}
