<?php defined('MYINTERN') || exit; ?>
<div class="columns profile">
    <aside class="panel student-card">
        <div class="landscape"></div>
        <div class="identity">
            <span class="avatar"><?= h(initials($student['full_name'])) ?></span>
            <span class="eyebrow">Student record</span>
            <h2><?= h($student['full_name']) ?></h2>
            <p><?= h($student['matric']) ?> · <?= h(ucfirst($student['role'])) ?></p>
            <div class="rule"></div>
            <strong><?= h($student['programme']) ?></strong>
            <p>Semester <?= (int) $student['semester'] ?></p>
        </div>
    </aside>
    <section class="panel pad stack">
        <div>
            <h2>Edit student details</h2>
            <p class="hint">Update your information below, then save your changes.</p>
        </div>
        <form method="post" action="?page=profile" class="stack">
            <?= csrf() ?>
            <?php require __DIR__ . '/fields.php'; ?>
            <div class="actions">
                <button type="submit"><?= icon('check') ?> Save changes</button>
                <a href="?page=eligibility">Check eligibility <?= icon('arrow') ?></a>
            </div>
        </form>
    </section>
</div>
