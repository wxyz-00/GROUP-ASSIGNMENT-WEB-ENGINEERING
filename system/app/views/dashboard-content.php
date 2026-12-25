<?php
defined('MYINTERN') || exit;
extract($summary, EXTR_SKIP);
$formatDate = static fn(string $date) => (new DateTimeImmutable($date))->format('j M Y');
$waiting = $counts['uploaded'] - $counts['verified'] - $counts['rejected'];
$metrics = [
    'eligibility' => ['Eligibility', $review['earned'], $review['target'], 'credits'],
    'documents' => ['Required documents', $counts['uploaded'], $counts['required'], 'uploaded'],
    'logbook' => ['Weekly logbook', $logs['submitted'], count($logs['rows']), 'submitted'],
];
?>
<section class="dash-placement" aria-label="Training placement">
    <div class="dash-label">
        <?= icon('placement') ?> Placement
        <span><?= h($placement['status'] ?? 'Not started') ?></span>
    </div>
    <?php if ($placement): ?>
        <h2><?= h($placement['name']) ?></h2>
        <p><?= h($placement['position']) ?> · <?= h($placement['city']) ?></p>
        <p class="dash-dates"><?= icon('calendar') ?> <?= h($formatDate($placement['start_date'])) ?> – <?= h($formatDate($placement['end_date'])) ?></p>
    <?php else: ?>
        <h2>Find your placement</h2>
        <p>Choose a role in the company directory to start a draft.</p>
    <?php endif; ?>
    <?php if ($training): ?>
        <div class="dash-time">
            <div class="row">
                <strong><?= h($training['label']) ?></strong>
                <span><?= (int) $training['elapsed'] ?> of <?= (int) $training['days'] ?> days elapsed</span>
            </div>
            <progress aria-label="Training days elapsed" max="<?= (int) $training['days'] ?>" value="<?= (int) $training['elapsed'] ?>"></progress>
        </div>
    <?php endif; ?>
    <a class="dash-open" href="<?= $placement ? '?page=placement' : '?page=companies' ?>">
        <?= $placement ? 'View placement' : 'Explore companies' ?> <?= icon('arrow') ?>
    </a>
</section>
<section class="dash-card dash-actions" aria-labelledby="pending-heading">
    <div class="row">
        <h2 id="pending-heading">Pending actions</h2>
        <strong class="dash-count"><?= count($tasks) ?></strong>
    </div>
    <?php if (!$tasks): ?>
        <p class="dash-note"><?= icon('check') ?> No pending actions. Check your progress below for items awaiting review.</p>
    <?php else: ?>
        <ul class="dash-tasks">
            <?php foreach ($tasks as $index => $task):
                $reminder = $task['reminder'];
                $urgent = $task['rejected'] || ($reminder && $reminder['days'] < 0);
            ?>
                <?php if ($index === 4): ?>
                    </ul>
                    <details id="dash-more-tasks">
                        <summary>More pending actions (<?= count($tasks) - 4 ?>)</summary>
                        <ul class="dash-tasks">
                <?php endif; ?>
                <li>
                    <a href="<?= h($task['url']) ?>">
                        <span class="dash-task-icon <?= $urgent ? 'needs-fix' : '' ?>"><?= icon($task['symbol']) ?></span>
                        <span class="dash-task-text">
                            <strong><?= h($task['title']) ?></strong>
                            <?php if ($reminder): ?>
                                <small class="<?= $urgent ? 'rejected' : ($reminder['days'] <= 1 ? 'soon' : '') ?>">
                                    <?= h($reminder['text']) ?> · <?= h($reminder['date']) ?>
                                </small>
                            <?php else: ?>
                                <small><?php if ($task['rejected']): ?><b class="rejected">Rejected · </b><?php endif; ?><?= h($task['detail']) ?></small>
                            <?php endif; ?>
                        </span>
                        <?= icon('arrow') ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if (count($tasks) > 4): ?></details><?php endif; ?>
    <?php endif; ?>
</section>
<section class="dash-card dash-metrics" aria-labelledby="progress-heading">
    <h2 id="progress-heading">My progress</h2>
    <?php foreach ($metrics as $key => [$label, $value, $max, $unit]): ?>
        <details id="dash-<?= $key ?>" class="dash-metric">
            <summary>
                <span class="dash-symbol"><?= icon($key) ?></span>
                <span class="dash-stat">
                    <span class="dash-pair">
                        <strong><?= h($label) ?></strong>
                        <span><?= $max ? "$value / $max $unit" : 'No entries yet' ?></span>
                    </span>
                    <?php if ($max): ?>
                        <progress aria-label="<?= h($label . ' ' . $unit) ?>" value="<?= (int) $value ?>" max="<?= (int) $max ?>"></progress>
                    <?php endif; ?>
                    <small>
                        <?php if ($key === 'eligibility'): ?>
                            <?= h($eligibilityState) ?>
                        <?php elseif ($key === 'documents'): ?>
                            <?= $counts['verified'] ?> verified · <?= $waiting ?> awaiting review
                            <?php if ($counts['rejected']): ?> · <em><?= $counts['rejected'] ?> rejected</em><?php endif; ?>
                            <?php if ($value < $max): ?> · <?= $max - $value ?> missing<?php endif; ?>
                        <?php elseif ($max): ?>
                            <?= $logs['approved'] ?> approved · <?= $logs['drafts'] ?> <?= $logs['drafts'] === 1 ? 'draft' : 'drafts' ?> · <?= $logs['missing'] ?> missing
                        <?php else: ?>
                            <?= $training ? 'No training weeks have started yet.' : 'Confirm a placement to track missing weeks.' ?>
                        <?php endif; ?>
                    </small>
                </span>
                <?= icon('chevron') ?>
            </summary>
            <div class="dash-detail">
                <?php if ($key === 'eligibility'): ?>
                    <p><?= $completed ?> of <?= count($review['courses']) ?> checklist entries complete. Transcript status is <?= h(strtolower($documents['transcript']['file']['status'] ?? 'Missing')) ?>.</p>
                <?php elseif ($key === 'documents'): ?>
                    <p>Uploads include rejected files. Only verified PDFs have been accepted.</p>
                    <ul class="dash-items">
                        <?php foreach ($documents as $kind => $doc):
                            $file = $doc['file'];
                            $status = $file['status'] ?? 'Missing';
                        ?>
                            <li>
                                <div>
                                    <?php if ($file): ?>
                                        <a class="dash-file" href="?page=download&amp;kind=<?= h($kind) ?>"><?= h($doc['label']) ?> <?= icon('download') ?></a>
                                    <?php else: ?>
                                        <a href="?page=documents#doc-<?= h($kind) ?>"><?= h($doc['label']) ?></a>
                                    <?php endif; ?>
                                    <?php if (!$doc['required']): ?><small class="optional">Optional · excluded from totals</small><?php endif; ?>
                                    <?php if ($file && $file['remark']): ?><small><?= h($file['remark']) ?></small><?php endif; ?>
                                </div>
                                <strong class="<?= h(strtolower($status)) ?>"><?= h($status) ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>Submitted totals include reviewed and approved logs. Missing weeks are counted from the confirmed start date.</p>
                    <?php if ($training): ?><p>Estimated deadlines use the last day of each seven-day training week, capped at the placement end date. Confirm dates with your supervisor.</p><?php endif; ?>
                    <ul class="dash-items">
                        <?php foreach ($logs['rows'] as $n => $entry):
                            $url = match ($entry['status']) {
                                'Missing' => '?page=logbook&week=' . $n,
                                'Draft' => '?page=logbook&entry=' . (int) $entry['id'],
                                default => '?page=logbook#log-' . (int) $entry['id'],
                            };
                        ?>
                            <li>
                                <div>
                                    <a href="<?= h($url) ?>">Week <?= (int) $n ?></a>
                                    <?php if ($entry['reminder']): ?><small><?= h($entry['reminder']['text']) ?> · <?= h($entry['reminder']['date']) ?></small><?php endif; ?>
                                </div>
                                <strong class="<?= h(strtolower($entry['status'])) ?>"><?= h($entry['status']) ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <a class="dash-link" href="?page=<?= $key ?>">Open <?= $key === 'documents' ? 'my documents' : h(strtolower($label)) ?> <?= icon('arrow') ?></a>
            </div>
        </details>
    <?php endforeach; ?>
</section>
<section class="dash-card dash-feedback" aria-labelledby="feedback-heading">
    <div class="row"><h2 id="feedback-heading">Supervisor feedback</h2><?= icon('feedback') ?></div>
    <p class="dash-person"><?= h($supervisor['full_name'] ?? 'No supervisor assigned yet') ?></p>
    <?php if (!$notes): ?>
        <p class="dash-note">No comments yet. Your supervisor’s reviews will appear here.</p>
    <?php else: ?>
        <?php foreach ($notes as $index => $note): ?>
            <?php if ($index === 1): ?><details id="dash-older"><summary>Earlier updates (<?= count($notes) - 1 ?>)</summary><?php endif; ?>
            <article>
                <a href="<?= h($note['url']) ?>"><?= h($note['topic']) ?> <?= icon('arrow') ?></a>
                <p><?= h($note['body']) ?></p>
                <small><?= h($note['author']) ?> · <?= h($formatDate($note['date'])) ?></small>
            </article>
        <?php endforeach; ?>
        <?php if (count($notes) > 1): ?></details><?php endif; ?>
    <?php endif; ?>
    <a class="dash-link" href="?page=feedback">Open feedback inbox <?= icon('arrow') ?></a>
</section>
