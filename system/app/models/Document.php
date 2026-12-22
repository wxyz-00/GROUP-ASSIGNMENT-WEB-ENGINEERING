<?php
declare(strict_types=1);

final class Document
{
    public function __construct(private Database $db) {}

    public function info(int $student, string $kind): array|false
    {
        return $this->db->run(
            'SELECT id, filename, byte_count, uploaded_at FROM documents
             WHERE student_id = ? AND kind = ?', [$student, $kind]
        )->fetch();
    }

    public function remove(int $student, string $kind): void
    {
        $this->db->run('DELETE FROM documents WHERE student_id = ? AND kind = ?', [$student, $kind]);
    }

    /** Replace a document inside a database transaction. */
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

    public function read(int $student, string $kind): ?string
    {
        $parts = $this->db->run(
            'SELECT p.content FROM documents d JOIN document_parts p ON p.document_id = d.id
             WHERE d.student_id = ? AND d.kind = ? ORDER BY p.part_no', [$student, $kind]
        )->fetchAll(PDO::FETCH_COLUMN);
        return $parts ? implode('', $parts) : null;
    }
}
