<?php defined('MYINTERN') || exit; ?>
<div class="columns">
    <section class="panel pad stack" aria-label="Logbook entry form">
        <div>
            <h2><?= $values['entry'] !== '' ? 'Edit draft' : 'Add a weekly entry' ?></h2>
            <p class="hint">Record the work and learning from your industrial training. Each week has one entry.</p>
        </div>
        <form method="post" action="?page=logbook" class="stack">
            <?= csrf() ?>
            <input type="hidden" name="entry" value="<?= h($values['entry']) ?>">
            <div class="fields">
                <label>Training week
                    <input type="number" name="week_number" min="1" max="52" value="<?= h($values['week_number']) ?>" required>
                </label>
                <label>Activity date <small>Optional</small>
                    <input type="date" name="log_date" value="<?= h($values['log_date']) ?>">
                </label>
            </div>
            <label>Tasks and activities
                <textarea name="task_description" rows="4" maxlength="5000" required><?= h($values['task_description']) ?></textarea>
            </label>
            <label>Learning outcomes
                <textarea name="learning_outcomes" rows="4" maxlength="5000" required><?= h($values['learning_outcomes']) ?></textarea>
            </label>
            <label>Challenges <small>Optional</small>
                <textarea name="challenges" rows="3" maxlength="5000"><?= h($values['challenges']) ?></textarea>
            </label>
            <label>Progress and next steps
                <textarea name="progress" rows="4" maxlength="5000" required><?= h($values['progress']) ?></textarea>
            </label>
            <div class="actions">
                <button type="submit" name="action" value="draft" class="light">Save draft</button>
                <button type="submit" name="action" value="submit"><?= icon('check') ?> Submit for review</button>
            </div>
        </form>
    </section>

    <section class="stack" aria-label="Your logbook entries">
        <h2>Your entries <span class="tag"><?= count($entries) ?></span></h2>
        <?php if (!$entries): ?>
            <article class="panel pad empty">
                <h3>No logbook entries yet</h3>
                <p>Your weekly entries and supervisor reviews will appear here.</p>
            </article>
        <?php endif; ?>
        <?php foreach ($entries as $entry): ?>
            <?php $stateClass = $entry['status'] === 'Approved' ? 'green' : ($entry['status'] === 'Draft' ? 'status-missing' : 'status-uploaded'); ?>
            <article class="panel pad stack log-entry" id="log-<?= (int) $entry['id'] ?>">
                <div class="row">
                    <h3>Week <?= (int) $entry['week_number'] ?></h3>
                    <span class="tag <?= $stateClass ?>"><?= h($entry['status']) ?></span>
                </div>
                <?php if ($entry['log_date']): ?><small><?= date('d M Y', strtotime($entry['log_date'])) ?></small><?php endif; ?>
                <div><strong>Tasks and activities</strong><p><?= nl2br(h($entry['task_description'])) ?></p></div>
                <div><strong>Learning outcomes</strong><p><?= nl2br(h($entry['learning_outcomes'])) ?></p></div>
                <?php if ($entry['challenges']): ?><div><strong>Challenges</strong><p><?= nl2br(h($entry['challenges'])) ?></p></div><?php endif; ?>
                <div><strong>Progress and next steps</strong><p><?= nl2br(h($entry['progress'])) ?></p></div>
                <?php if ($entry['supervisor_comment']): ?>
                    <div class="logbook-comment">
                        <strong>Supervisor feedback</strong>
                        <p><?= nl2br(h($entry['supervisor_comment'])) ?></p>
                        <?php if ($entry['reviewed_at']): ?><small>Reviewed <?= date('d M Y, g:i A', strtotime($entry['reviewed_at'])) ?></small><?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($entry['status'] === 'Draft'): ?>
                    <a class="btn light logbook-edit" href="?page=logbook&amp;entry=<?= (int) $entry['id'] ?>">Edit draft</a>
                <?php elseif ($entry['status'] === 'Submitted'): ?>
                    <small class="waiting">Waiting for your academic supervisor to review.</small>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</div>
