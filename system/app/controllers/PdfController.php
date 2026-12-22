<?php
declare(strict_types=1);

final class PdfController
{
    /** Keep the current file if no new PDF is uploaded. */
    public static function upload(string $kind): ?array
    {
        $file = $_FILES[$kind] ?? null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new DomainException('Upload failed. Choose a PDF of up to 5 MB and try again.');
        }
        $path = $file['tmp_name'];
        $bytes = filesize($path);
        if (!$bytes || $bytes > 5 * 1024 * 1024) {
            throw new DomainException('Choose a non-empty PDF no larger than 5 MB.');
        }
        $name = basename($file['name']);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        $data = file_get_contents($path);
        if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'pdf'
            || $mime !== 'application/pdf' || !$data
            || !preg_match('/^%PDF-(1\.[0-7]|2\.0)\b/', $data)
            || !preg_match('/startxref\s+\d+\s+%%EOF\s*\z/', substr($data, -4096))) {
            throw new DomainException('Choose a valid PDF. Check the file type and make sure the document is complete.');
        }
        $stem = preg_replace('/[^\pL\pN ._()-]/u', '_', pathinfo($name, PATHINFO_FILENAME));
        $safeName = mb_substr(trim($stem ?: $kind), 0, 140) . '.pdf';
        return ['name' => $safeName, 'data' => $data];
    }

    public static function download(Document $files, int $student): never
    {
        $kind = field('kind', $_GET);
        if (!in_array($kind, ['transcript', 'letter'], true)) {
            problem(404, 'Unknown document type.');
        }
        $data = $files->read($student, $kind);
        if ($data === null) {
            problem(404, 'You have no saved PDF of this type.');
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $kind . '.pdf"');
        header('Content-Length: ' . strlen($data));
        echo $data;
        exit;
    }
}
