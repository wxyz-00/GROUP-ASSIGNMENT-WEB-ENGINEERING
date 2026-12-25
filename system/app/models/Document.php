<?php
declare(strict_types=1);

/**
 * Module 5 - Document Management.
 * Stores each student's PDFs in the database (split into 256 KB parts)
 * and keeps a status for every document: Uploaded, Verified or Rejected.
 */
final class Document
{
    /**
     * Every document type in the portal.
     * owner   = the page where the student uploads it
     * required = counted in the student's document progress
     */
    public const KINDS = [
        'transcript' => ['label' => 'Academic transcript', 'owner' => 'eligibility', 'required' => true,
                         'hint' => 'Your latest transcript. Upload it on the Eligibility page.'],
        'letter'     => ['label' => 'Acceptance letter', 'owner' => 'placement', 'required' => true,
                         'hint' => 'The company\'s offer letter. Upload it on the Placement page.'],
        'form'       => ['label' => 'Industrial training form', 'owner' => 'documents', 'required' => true,
                         'hint' => 'The signed FKI training form (BLI form) for your placement.'],
        'report'     => ['label' => 'Final training report', 'owner' => 'documents', 'required' => true,
                         'hint' => 'Your industrial training report at the end of training.'],
        'other'      => ['label' => 'Other supporting document', 'owner' => 'documents', 'required' => false,
                         'hint' => 'Optional. For example a medical certificate or company letter.'],
    ];

    public const STATUSES = ['Uploaded', 'Verified', 'Rejected'];

    public function __construct(private Database $db) {}

    public static function isKind(string $kind): bool
    {
        return isset(self::KINDS[$kind]);
    }

    public function info(int $student, string $kind): array|false
    {
        return $this->db->run(
            'SELECT id, kind, filename, byte_count, uploaded_at, status, remark, reviewed_at
             FROM documents WHERE student_id = ? AND kind = ?', [$student, $kind]
        )->fetch();
    }

    /** All document types with the saved file (or false) for one student. */
    public function all(int $student): array
    {
        $saved = [];
        $rows = $this->db->run(
            'SELECT id, kind, filename, byte_count, uploaded_at, status, remark, reviewed_at
             FROM documents WHERE student_id = ?', [$student]
        )->fetchAll();
        foreach ($rows as $row) {
            $saved[$row['kind']] = $row;
        }
        $list = [];
        foreach (self::KINDS as $kind => $type) {
            $list[$kind] = $type + ['kind' => $kind, 'file' => $saved[$kind] ?? false];
        }
        return $list;
    }

    /** Counts for the progress bar (also useful for the Module 8 dashboard). */
    public function summary(int $student, ?array $documents = null): array
    {
        $required = $uploaded = $verified = $rejected = 0;
        // The dashboard can pass this student's already-loaded list for the same snapshot.
        foreach ($documents ?? $this->all($student) as $doc) {
            if (!$doc['required']) {
                continue;
            }
            $required++;
            if ($doc['file']) {
                $uploaded++;
                $verified += $doc['file']['status'] === 'Verified' ? 1 : 0;
                $rejected += $doc['file']['status'] === 'Rejected' ? 1 : 0;
            }
        }
        return compact('required', 'uploaded', 'verified', 'rejected');
    }

    public function remove(int $student, string $kind): void
    {
        $this->db->run('DELETE FROM documents WHERE student_id = ? AND kind = ?', [$student, $kind]);
    }

    /** Replace a document inside a database transaction. A new file always starts as "Uploaded". */
    public function replace(int $student, string $kind, array $file): void
    {
        $this->remove($student, $kind);
        $this->db->run(
            'INSERT INTO documents (student_id, kind, filename, byte_count) VALUES (?, ?, ?, ?)',
            [$student, $kind, $file['name'], strlen($file['data'])]
        );
        $id = $this->db->newId();
        // Split the file into smaller parts.
        foreach (str_split($file['data'], 256 * 1024) as $part => $content) {
            $this->db->run('INSERT INTO document_parts (document_id, part_no, content) VALUES (?, ?, ?)',
                [$id, $part, $content]);
        }
    }

    /** Upload from the Documents page (only the types this page owns). */
    public function store(int $student, string $kind, array $file): void
    {
        $this->checkOwnedHere($kind);
        $this->db->edit($student, fn() => $this->replace($student, $kind, $file));
    }

    /** Delete from the Documents page (only the types this page owns). */
    public function delete(int $student, string $kind): void
    {
        $this->checkOwnedHere($kind);
        $this->db->edit($student, fn() => $this->remove($student, $kind));
    }

    /**
     * Verify or reject a document with a remark.
     * Ready for the supervisor / coordinator pages (Module 7).
     */
    public function review(int $student, string $kind, string $status, string $remark = ''): void
    {
        if (!self::isKind($kind) || !in_array($status, ['Verified', 'Rejected'], true)) {
            throw new DomainException('Choose a valid document and review status.');
        }
        if ($status === 'Rejected' && trim($remark) === '') {
            throw new DomainException('Give a reason when rejecting a document.');
        }
        $this->db->run(
            'UPDATE documents SET status = ?, remark = ?, reviewed_at = NOW() WHERE student_id = ? AND kind = ?',
            [$status, mb_substr(trim($remark), 0, 255) ?: null, $student, $kind]
        );
    }

    public function read(int $student, string $kind): ?string
    {
        $parts = $this->db->run(
            'SELECT p.content FROM documents d JOIN document_parts p ON p.document_id = d.id
             WHERE d.student_id = ? AND d.kind = ? ORDER BY p.part_no', [$student, $kind]
        )->fetchAll(PDO::FETCH_COLUMN);
        return $parts ? implode('', $parts) : null;
    }

    /** Transcript and letter belong to Modules 2 and 4, so they are changed there. */
    private function checkOwnedHere(string $kind): void
    {
        if (!self::isKind($kind) || self::KINDS[$kind]['owner'] !== 'documents') {
            throw new DomainException('Manage this document on its own page.');
        }
    }
}
