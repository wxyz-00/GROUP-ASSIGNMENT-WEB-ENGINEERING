<?php defined('MYINTERN') || exit; ?>
<div class="columns">
    <section class="stack" aria-label="Assigned students">
        <?php if (!$students): ?>
            <section class="panel pad empty">
                <h2>No students assigned yet</h2>
                <p>Students are assigned to you automatically when they register or sign in.</p>
            </section>
        <?php endif; ?>
        <?php foreach ($students as $row): ?>
            <?php $status = $row['placement'] ?? 'No placement'; ?>
            <article class="panel company supervisee">
                <header>
                    <span class="monogram tone<?= $row['id'] % 5 ?>"><?= h(initials($row['full_name'])) ?></span>
                    <div>
                        <h2><?= h($row['full_name']) ?></h2>
                        <p class="location"><?= h($row['matric']) ?> · <?= h($row['programme']) ?> · Semester <?= (int) $row['semester'] ?></p>
                    </div>
                    <span class="tag <?= $status === 'Confirmed' ? 'green' : ($status === 'Draft' ? 'status-uploaded' : 'status-missing') ?>"><?= h($status) ?></span>
                </header>
                <div class="job">
                    <div>
                        <?php if ($row['company']): ?>
                            <strong><?= h($row['position']) ?></strong>
                            <small><?= icon('companies') ?> <?= h($row['company']) ?></small>
                        <?php else: ?>
                            <strong>No company selected yet</strong>
                            <small>The student has not saved a placement.</small>
                        <?php endif; ?>
                        <?php if ($row['pending']): ?>
                            <small class="waiting"><?= icon('documents') ?> <?= (int) $row['pending'] ?> <?= $row['pending'] == 1 ? 'document' : 'documents' ?> waiting for review</small>
                        <?php endif; ?>
                        <?php if ($row['logbooks_pending']): ?>
                            <small class="waiting"><?= icon('book') ?> <?= (int) $row['logbooks_pending'] ?> <?= $row['logbooks_pending'] == 1 ? 'logbook' : 'logbooks' ?> awaiting review</small>
                        <?php endif; ?>
                    </div>
                    <a class="btn" href="?page=review&amp;student=<?= (int) $row['id'] ?>" aria-label="Review <?= h($row['full_name']) ?>">Review <?= icon('arrow') ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <aside class="stack side">
        <section class="panel pad stack">
            <div class="row">
                <h2>Supervision summary</h2>
                <span class="tag"><?= h($staffMember['department']) ?></span>
            </div>
            <div>
                <p class="number"><strong><?= $counts['Confirmed'] ?></strong> / <?= $counts['total'] ?></p>
                <progress aria-label="Placements confirmed" value="<?= $counts['Confirmed'] ?>" max="<?= max(1, $counts['total']) ?>"></progress>
                <small>Placements confirmed</small>
            </div>
            <ul class="checks">
                <li><?= icon('profile') ?><span><?= $counts['total'] ?> assigned <?= $counts['total'] === 1 ? 'student' : 'students' ?></span></li>
                <li><?= icon('clock') ?><span><?= $counts['Draft'] ?> placement <?= $counts['Draft'] === 1 ? 'draft' : 'drafts' ?></span></li>
                <li><?= icon('info') ?><span><?= $counts['none'] ?> without a placement</span></li>
                <li><?= icon('documents') ?><span><?= $counts['pending'] ?> <?= $counts['pending'] === 1 ? 'document' : 'documents' ?> waiting for review</span></li>
                <li><?= icon('book') ?><span><?= $counts['logbooks_pending'] ?> <?= $counts['logbooks_pending'] === 1 ? 'logbook' : 'logbooks' ?> awaiting review</span></li>
            </ul>
        </section>
        <p class="reference">Signed in as <?= h($staffMember['full_name']) ?> (<?= h($staffMember['staff_no']) ?>). Demo supervisor accounts are fictional.</p>
    </aside>
</div>
