<?php
declare(strict_types=1);

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

function initials(string $name): string
{
    $words = preg_split('/\s+/u', trim($name));
    $last = count($words) > 1 ? mb_substr(end($words), 0, 1) : '';
    return mb_strtoupper(mb_substr($words[0], 0, 1) . $last);
}

function icon(string $symbol): string
{
    $paths = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'refresh' => '<path d="M21 11a9 9 0 1 0-2 7M21 4v7h-7"/>',
        'chevron' => '<path d="m6 9 6 6 6-6"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4"/>',
        'profile' => '<circle cx="12" cy="7" r="4"/><path d="M4 21v-2q0-5 8-5t8 5v2z"/>',
        'eligibility' => '<rect x="5" y="4" width="14" height="18" rx="2"/><rect x="9" y="2" width="6" height="4" rx="1" fill="white"/><path d="m8.5 13 2.5 2.5 5-5"/>',
        'companies' => '<path d="M2 21h20M4 21V4l10-2v19m0-12h6v12M8 7h2M8 11h2M8 15h2m7-2h.2M17 17h.2"/>',
        'placement' => '<rect x="2" y="7" width="20" height="14" rx="3"/><path d="M8 7V5q0-2 2-2h4q2 0 2 2v2M2 12q10 5 20 0M12 13v3"/>',
        'documents' => '<path d="M8 3h7l5 5v11H8z"/><path d="M15 3v5h5M4 7v14h11"/>',
        'logbook' => '<path d="M2 5q6-3 10 0 4-3 10 0v15q-6-3-10 0-4-3-10 0zM12 5v15"/>',
        'supervisor' => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20v-1q0-4.5 7-4.5t7 4.5v1zM15.5 4.6a3.5 3.5 0 0 1 0 6.8M18 14.8q4 .9 4 4.2v1h-3"/>',
        'feedback' => '<path d="M4 4h16v12H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
        'logout' => '<path d="M10 4H4v16h6m-1-8h12m-5-5 5 5-5 5"/>',
        'search' => '<circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>',
        'pin' => '<path d="M19.5 10q0 5-7.5 12Q4.5 15 4.5 10a7.5 7.5 0 1 1 15 0Z"/><circle cx="12" cy="10" r="2.4"/>',
        'check' => '<path d="m5 12 4 4 10-10"/>',
        'file' => '<path d="M5 2h9l5 5v15H5zM14 2v6h5m-10 5h6m-6 4h5"/>',
        'upload' => '<path d="M12 16V3m-5 5 5-5 5 5M3 15v5h18v-5"/>',
        'download' => '<path d="M12 3v13m-5-5 5 5 5-5M3 16v5h18v-5"/>',
        'arrow' => '<path d="M3 12h17m-7-7 7 7-7 7"/>',
        'book' => '<path d="M2 5q6-3 10 0 4-3 10 0v15q-6-3-10 0-4-3-10 0zM12 5v15"/>',
        'external' => '<path d="M9 5H4v15h15v-6M10 14 21 3m-8 0h8v8"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-10v.5"/>',
        'more' => '<path d="M5 12h.01M12 12h.01M19 12h.01" stroke-width="3"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">' . $paths[$symbol] . '</svg>';
}

function fileControl(string $kind, array|false $file): void
{
    $label = Document::KINDS[$kind]['label'] ?? 'Document';
    ?>
    <section class="upload">
        <h2><?= h($label) ?></h2>
        <p class="hint"><?= $file ? 'Choose a new PDF to replace the saved copy.' : 'Upload your latest copy.' ?> PDF only, up to 5 MB.</p>
        <?php if ($file): ?>
            <a class="saved-file" href="?page=download&amp;kind=<?= h($kind) ?>">
                <?= icon('file') ?>
                <span><?= h($file['filename']) ?><small><?= ceil($file['byte_count'] / 1024) ?> KB · Download PDF</small></span>
                <?= icon('download') ?>
            </a>
        <?php endif; ?>
        <label class="picker">
            <?= icon('upload') ?>
            <span data-filename><?= $file ? 'Replace PDF' : 'Choose PDF' ?></span>
            <input type="file" name="<?= h($kind) ?>" accept=".pdf,application/pdf" aria-label="<?= h($label) ?>">
        </label>
        <small class="file-feedback" role="status" aria-live="polite"></small>
    </section>
    <?php
}
