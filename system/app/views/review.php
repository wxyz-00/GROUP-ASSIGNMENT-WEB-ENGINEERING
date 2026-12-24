<?php
defined('MYINTERN') || exit;
// Module 7: a supervisor reviews one assigned student.
$sid = (int) $trainee['id'];
$status = $placement['status'] ?? 'No placement';
?>
<p class="back"><a href="?page=supervisor"><?= icon('arrow') ?> My students</a></p>
<div class="columns">
    <section class="stack" aria-label="Training record">
        <article class="panel pad stack" id="placement">
            <div class="row">
                <h2 class="titled"><?= icon('placement') ?> Placement</h2>
                <span class="tag <?= $status === 'Confirmed' ? 'green' : ($status === 'Draft' ? 'status-uploaded' : 'status-missing') ?>"><?= h($status) ?></span>
            </div>
            <?php if ($placement): ?>
                <div>
                    <strong><?= h($placement['position']) ?></strong>
                    <p><?= h($placement['name']) ?> · <?= h($placement['city']) ?>, <?= h($placement['state']) ?></p>
                </div>
                <p class="inline"><?= icon('clock') ?><span><?= date('d M Y', strtotime($placement['start_date'])) ?> – <?= date('d M Y', strtotime($placement['end_date'])) ?></span></p>
                <small>Last updated <?= date('d M Y, g:i A', strtotime($placement['updated_at'])) ?></small>
            <?php else: ?>
                <p class="hint">The student has not saved a placement yet.</p>
            <?php endif; ?>
        </article>

        <article class="panel pad stack" id="eligibility">
            <div class="row">
                <h2 class="titled"><?= icon('eligibility') ?> Eligibility</h2>
                <span class="tag <?= $eligibility['ready'] ? 'green' : '' ?>"><?= $eligibility['ready'] ? 'Ready' : 'Incomplete' ?></span>
            </div>
            <div>
                <p class="number"><strong><?= (int) $eligibility['earned'] ?></strong> / <?= (int) $eligibility['target'] ?> <span>credit hours</span></p>
                <progress aria-label="Credit hours completed" value="<?= (int) $eligibility['earned'] ?>" max="<?= max(1, (int) $eligibility['target']) ?>"></progress>
                <small><?= $eligibility['transcript'] ? 'Transcript uploaded' : 'No transcript uploaded' ?> · the student marks courses themselves</small>
            </div>
            <ul class="checks courses-done">
                <?php foreach ($eligibility['courses'] as $course): ?>
                    <li><?= icon($course['done'] ? 'check' : 'info') ?>
                        <span><?= h($course['title']) ?><?= $course['code'] ? ' <small>' . h($course['code']) . '</small>' : '' ?></span>
                        <span class="credit"><?= (int) $course['credits'] ?> cr<span class="sr"><?= $course['done'] ? ', passed' : ', not passed' ?></span></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </article>

        <section class="panel pad stack" id="documents">
            <div class="row">
                <h2 class="titled"><?= icon('documents') ?> Documents</h2>
                <span class="tag <?= $summary['verified'] === $summary['required'] ? 'green' : '' ?>"><?= $summary['verified'] ?> / <?= $summary['required'] ?> verified</span>
            </div>
            <p class="hint">Open each PDF before you verify it. A rejection needs a reason, which the student sees on their Documents page.</p>
            <?php foreach ($documents as $kind => $doc): ?>
                <?php $file = $doc['file']; $state = $file ? $file['status'] : 'Missing'; ?>
                <div class="review-doc">
                    <div class="row">
                        <strong><?= h($doc['label']) ?><?= $doc['required'] ? '' : ' <small>Optional</small>' ?></strong>
                        <span class="tag status-<?= strtolower($state) ?>"><?= h($state) ?></span>
                    </div>
                    <?php if ($file): ?>
                        <a class="saved-file" href="?page=review-file&amp;student=<?= $sid ?>&amp;kind=<?= h($kind) ?>">
                            <?= icon('file') ?>
                            <span><?= h($file['filename']) ?>
                                <small><?= ceil($file['byte_count'] / 1024) ?> KB · Uploaded <?= date('d M Y, g:i A', strtotime($file['uploaded_at'])) ?></small>
                            </span>
                            <?= icon('download') ?>
                        </a>
                        <?php if ($file['reviewed_at']): ?>
                            <small><?= h($file['status']) ?> on <?= date('d M Y', strtotime($file['reviewed_at'])) ?><?= $file['remark'] ? ' · ' . h($file['remark']) : '' ?></small>
                        <?php endif; ?>
                        <form method="post" action="?page=review&amp;student=<?= $sid ?>" class="review-form">
                            <?= csrf() ?>
                            <input type="hidden" name="kind" value="<?= h($kind) ?>">
                            <input type="hidden" name="document" value="<?= (int) $file['id'] ?>">
                            <label>Remark <small>Required when rejecting</small>
                                <input name="remark" maxlength="255" value="<?= h($file['remark'] ?? '') ?>">
                            </label>
                            <div class="actions">
                                <button type="submit" name="action" value="verify" class="light"><?= icon('check') ?> Verify</button>
                                <button type="submit" name="action" value="reject" class="danger">Reject</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <p class="hint">Not uploaded yet.</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="panel pad stack" id="logbook">
            <div class="row">
                <h2 class="titled"><?= icon('book') ?> Weekly logbook</h2>
                <span class="tag"><?= count($logbooks) ?> <?= count($logbooks) === 1 ? 'entry' : 'entries' ?></span>
            </div>
            <?php if (!$logbooks): ?>
                <p class="hint">The student has not submitted any weekly logbook entries.</p>
            <?php endif; ?>
            <?php foreach ($logbooks as $entry): ?>
                <?php $stateClass = $entry['status'] === 'Approved' ? 'green' : ($entry['status'] === 'Draft' ? 'status-missing' : 'status-uploaded'); ?>
                <article class="log-entry">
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
                            <strong>Supervisor comment</strong>
                            <p><?= nl2br(h($entry['supervisor_comment'])) ?></p>
                            <?php if ($entry['reviewed_at']): ?><small>Reviewed <?= date('d M Y, g:i A', strtotime($entry['reviewed_at'])) ?></small><?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($entry['status'] === 'Submitted'): ?>
                        <form method="post" action="?page=review&amp;student=<?= $sid ?>" class="review-form">
                            <?= csrf() ?>
                            <input type="hidden" name="entry" value="<?= (int) $entry['id'] ?>">
                            <label>Review comment
                                <textarea name="review_comment" rows="3" minlength="2" maxlength="1000" required></textarea>
                            </label>
                            <div class="actions">
                                <input type="hidden" name="action" value="review_logbook">
                                <button type="submit" name="status" value="Reviewed" class="light">
                                    <?= icon('check') ?> Mark reviewed
                                </button>
                                <button type="submit" name="status" value="Approved">
                                    Approve
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="panel pad stack" id="history" aria-label="Feedback history">
            <div class="row">
                <h2 class="titled"><?= icon('feedback') ?> Feedback history</h2>
                <span class="tag status-missing"><?= count($feedback) ?></span>
            </div>
            <?php if (!$feedback): ?>
                <p class="hint">No feedback yet. Your comments appear here and on the student's Feedback page.</p>
            <?php endif; ?>
            <?php foreach ($feedback as $note): ?>
                <article class="note">
                    <div class="row">
                        <span class="tag"><?= h($note['topic']) ?></span>
                        <small><?= date('d M Y, g:i A', strtotime($note['created_at'])) ?> · <?= h($note['supervisor']) ?></small>
                    </div>
                    <p><?= h($note['comment']) ?></p>
                </article>
            <?php endforeach; ?>
        </section>
    </section>

    <aside class="stack side">
        <section class="panel pad stack">
            <div class="row">
                <span class="monogram tone<?= $sid % 5 ?>"><?= h(initials($trainee['full_name'])) ?></span>
                <div class="grow">
                    <strong><?= h($trainee['matric']) ?></strong>
                    <p><?= h($trainee['programme']) ?> · Semester <?= (int) $trainee['semester'] ?></p>
                </div>
            </div>
            <ul class="checks">
                <li><?= icon('profile') ?><a href="mailto:<?= h($trainee['email']) ?>"><?= h($trainee['email']) ?></a></li>
                <li><?= icon('info') ?><span><?= h($trainee['phone']) ?></span></li>
                <li><?= icon('clock') ?><span>Assigned <?= date('d M Y', strtotime($trainee['assigned_at'])) ?></span></li>
            </ul>
        </section>
        <form class="panel pad stack" method="post" action="?page=review&amp;student=<?= $sid ?>" id="feedback">
            <?= csrf() ?>
            <div>
                <h2>Give feedback</h2>
                <p class="hint">The student sees this on their Feedback page.</p>
            </div>
            <label>About
                <select name="topic">
                    <?php foreach (Feedback::TOPICS as $topic): ?>
                        <option <?= $draft['topic'] === $topic ? 'selected' : '' ?>><?= h($topic) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Comment
                <textarea name="comment" rows="5" required minlength="2" maxlength="1000"><?= h($draft['comment']) ?></textarea>
            </label>
            <button type="submit" name="action" value="feedback"><?= icon('feedback') ?> Send feedback</button>
        </form>
    </aside>
</div>
