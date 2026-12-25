<?php defined('MYINTERN') || exit; ?>
<div class="dash-top">
    <div>
        <span class="eyebrow">Student portal</span>
        <h1><?= h($title) ?></h1>
        <p><?= h($student['full_name']) ?> · <?= h($student['programme']) ?> · Semester <?= (int) $student['semester'] ?></p>
    </div>
    <div class="dash-tools">
        <small id="dash-status">Updated <?= h($updated) ?></small>
        <a id="dash-refresh" href="?page=dashboard"><?= icon('refresh') ?> Refresh</a>
        <span class="sr" id="dash-message" role="status"></span>
    </div>
</div>
<div id="dash-content" data-student="<?= (int) $studentId ?>">
    <?php require __DIR__ . '/dashboard-content.php'; ?>
</div>
