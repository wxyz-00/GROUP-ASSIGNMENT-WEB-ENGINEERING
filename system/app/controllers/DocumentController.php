<?php
declare(strict_types=1);

/** Module 5 - the student's "My documents" page. */
final class DocumentController
{
    public function __construct(private Document $files) {}

    public function edit(int $student): void
    {
        $error = '';
        if (post()) {
            try {
                $kind = field('kind');
                $action = field('action');
                if (!Document::isKind($kind)) {
                    throw new DomainException('Choose a valid document type.');
                }
                $label = Document::KINDS[$kind]['label'];
                if ($action === 'upload') {
                    $pdf = PdfController::upload($kind);
                    if (!$pdf) {
                        throw new DomainException('Choose a PDF to upload.');
                    }
                    $this->files->store($student, $kind, $pdf);
                    redirect('documents', "$label uploaded.");
                }
                if ($action === 'delete' && field('agree') === 'yes') {
                    $this->files->delete($student, $kind);
                    redirect('documents', "$label deleted.");
                }
                throw new DomainException('Choose a valid action.');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }
        $documents = $this->files->all($student);
        $summary = $this->files->summary($student);
        view('documents', 'My documents', compact('documents', 'summary', 'error'));
    }
}
