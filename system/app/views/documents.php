<?php
defined('MYINTERN') || exit;
$pages = ['eligibility' => 'Eligibility', 'placement' => 'Placement'];
?>
<div class="columns">
    <section class="stack" aria-label="Documents">
        <?php foreach ($documents as $kind => $doc): ?>
            <?php
            $file = $doc['file'];
            $status = $file ? $file['status'] : 'Missing';
            ?>
            <article class="panel pad doc" id="doc-<?= h($kind) ?>">
                <div class="row">
                    <h2><?= icon('file') ?> <?= h($doc['label']) ?></h2>
                    <span class="tag status-<?= strtolower($status) ?>"><?= h($status) ?></span>
                </div>
                <p class="hint"><?= h($doc['hint']) ?></p>

                <?php if ($file): ?>
                    <a class="saved-file" href="?page=download&amp;kind=<?= h($kind) ?>">
                        <?= icon('file') ?>
                        <span><?= h($file['filename']) ?>
                            <small><?= ceil($file['byte_count'] / 1024) ?> KB · Uploaded <?= date('d M Y, g:i A', strtotime($file['uploaded_at'])) ?></small>
                        </span>
                        <?= icon('download') ?>
                    </a>
                    <?php if ($file['status'] === 'Rejected'): ?>
                        <p class="attention"><?= icon('info') ?> Rejected<?= $file['remark'] ? ': ' . h($file['remark']) : '' ?>. Upload a corrected PDF.</p>
                    <?php elseif ($file['status'] === 'Verified'): ?>
                        <p class="inline verified"><?= icon('check') ?><span>Verified on <?= date('d M Y', strtotime($file['reviewed_at'])) ?><?= $file['remark'] ? ' · ' . h($file['remark']) : '' ?></span></p>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($doc['owner'] === 'documents'): ?>
                    <form class="doc-upload" method="post" enctype="multipart/form-data" action="?page=documents">
                        <?= csrf() ?>
                        <input type="hidden" name="kind" value="<?= h($kind) ?>">
                        <label class="picker">
                            <?= icon('upload') ?>
                            <span data-filename><?= $file ? 'Replace PDF' : 'Choose PDF' ?></span>
                            <input type="file" name="<?= h($kind) ?>" accept=".pdf,application/pdf" required aria-label="<?= h($doc['label']) ?>">
                        </label>
                        <button type="submit" name="action" value="upload"><?= icon('upload') ?> Upload</button>
                    </form>
                    <p class="hint">PDF only, up to 5 MB. A new upload replaces the saved copy and resets its status.</p>
                    <small class="file-feedback" role="status" aria-live="polite"></small>
                    <?php if ($file): ?>
                        <details class="remove">
                            <summary>Delete this document</summary>
                            <form method="post" action="?page=documents" class="stack" data-confirm="Delete this saved document? This cannot be undone.">
                                <?= csrf() ?>
                                <input type="hidden" name="kind" value="<?= h($kind) ?>">
                                <label><input type="checkbox" name="agree" value="yes" required> Delete my saved <?= h(strtolower($doc['label'])) ?>. This cannot be undone.</label>
                                <button name="action" value="delete">Delete document</button>
                            </form>
                        </details>
                    <?php endif; ?>
                <?php else: ?>
                    <a class="next manage" href="?page=<?= h($doc['owner']) ?>">
                        <?= $file ? 'Replace' : 'Upload' ?> on the <?= h($pages[$doc['owner']]) ?> page <?= icon('arrow') ?>
                    </a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>

    <aside class="stack side">
        <section class="panel pad stack">
            <div class="row">
                <h2>Document progress</h2>
                <span class="tag <?= $summary['uploaded'] === $summary['required'] ? 'green' : '' ?>">
                    <?= $summary['uploaded'] === $summary['required'] ? 'Complete' : 'In progress' ?>
                </span>
            </div>
            <div>
                <p class="number"><strong><?= $summary['uploaded'] ?></strong> / <?= $summary['required'] ?></p>
                <progress aria-label="Required documents uploaded" value="<?= $summary['uploaded'] ?>" max="<?= $summary['required'] ?>"></progress>
                <small>Required documents uploaded · <?= $summary['verified'] ?> verified<?= $summary['rejected'] ? ' · ' . $summary['rejected'] . ' rejected' : '' ?></small>
            </div>
            <ul class="checks">
                <?php foreach ($documents as $kind => $doc): ?>
                    <?php if (!$doc['required']) continue; ?>
                    <?php $ok = $doc['file'] && $doc['file']['status'] !== 'Rejected'; ?>
                    <li><?= icon($ok ? 'check' : 'info') ?><a href="#doc-<?= h($kind) ?>"><?= h($doc['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <small>Status guide: <strong>Uploaded</strong> = waiting for review, <strong>Verified</strong> = accepted by your supervisor, <strong>Rejected</strong> = upload a new copy.</small>
        </section>
        <p class="reference">Blank forms are in the <a href="https://www.ums.edu.my/fki/index.php/info/download-centre/2-academic-form/3-undergraduate" target="_blank" rel="noopener noreferrer">FKI download centre</a>. Never upload real sensitive documents to a class demo.</p>
    </aside>
</div>
