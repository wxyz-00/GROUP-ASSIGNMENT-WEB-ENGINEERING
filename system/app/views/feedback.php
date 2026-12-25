<?php defined('MYINTERN') || exit; ?>
<div class="columns">
    <section class="stack" aria-label="Feedback from your supervisor">
        <?php if (!$feedback): ?>
            <section class="panel pad empty">
                <h2>No feedback yet</h2>
                <p>Your academic supervisor's comments on your eligibility, placement, documents and logbooks will appear here.</p>
            </section>
        <?php endif; ?>
        <?php foreach ($feedback as $note): ?>
            <article class="panel pad note">
                <div class="row">
                    <span class="tag"><?= h($note['topic']) ?></span>
                    <small><?= date('d M Y, g:i A', strtotime($note['created_at'])) ?></small>
                </div>
                <p><?= h($note['comment']) ?></p>
                <small>— <?= h($note['supervisor']) ?></small>
            </article>
        <?php endforeach; ?>
    </section>

    <aside class="stack side">
        <section class="panel pad stack">
            <h2>Your supervisor</h2>
            <?php if ($supervisor): ?>
                <div class="row">
                    <span class="monogram"><?= h(initials($supervisor['full_name'])) ?></span>
                    <div class="grow">
                        <strong><?= h($supervisor['full_name']) ?></strong>
                        <p><?= h($supervisor['department']) ?></p>
                    </div>
                </div>
                <a href="mailto:<?= h($supervisor['email']) ?>"><?= h($supervisor['email']) ?></a>
            <?php else: ?>
                <p class="hint">No supervisor is assigned yet. One is assigned when you next sign in.</p>
            <?php endif; ?>
            <ul class="checks">
                <li><?= icon($summary['verified'] === $summary['required'] ? 'check' : 'clock') ?>
                    <span><?= $summary['verified'] ?> of <?= $summary['required'] ?> required documents verified</span></li>
                <?php if ($summary['rejected']): ?>
                    <li><?= icon('info') ?><a href="?page=documents"><?= $summary['rejected'] ?> rejected. See the reason and upload again</a></li>
                <?php endif; ?>
            </ul>
        </section>
    </aside>
</div>
