<?php
defined('MYINTERN') || exit;
$sections = [];
foreach ($review['courses'] as $course) {
    $sections[$course['category']][] = $course;
}
?>
<form class="columns" method="post" enctype="multipart/form-data" action="?page=eligibility" id="checklist">
    <?= csrf() ?>
    <section class="panel pad">
        <div class="row">
            <h2>Course checklist</h2>
            <span class="tag" id="checked"><?= count($selected) ?> of <?= count($review['courses']) ?> selected</span>
        </div>
        <p class="hint">Tick a grouped item only when you have passed all courses it covers.</p>
        <a class="jump" href="#evidence">Jump to credits and transcript</a>
        <?php foreach ($sections as $name => $items): ?>
            <fieldset class="course-group">
                <legend><?= h($name) ?></legend>
                <?php foreach ($items as $item): ?>
                    <label class="course">
                        <input type="checkbox" name="courses[]" value="<?= $item['id'] ?>"
                            data-credits="<?= $item['credits'] ?>" <?= in_array($item['id'], $selected) ? 'checked' : '' ?>>
                        <span><?php if ($item['code']): ?><small><?= h($item['code']) ?></small><?php endif; ?><?= h($item['title']) ?></span>
                        <span class="credit"><?= (int) $item['credits'] ?> credits</span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>
    </section>
    <div class="stack side" id="evidence">
        <section class="panel pad stack">
            <div class="score">
                <div class="row">
                    <h2>Credit hours</h2>
                    <span class="tag <?= $review['ready'] ? 'green' : '' ?>" id="readiness"><?= $review['ready'] ? 'Ready for review' : 'In progress' ?></span>
                </div>
                <p class="number"><strong id="credits"><?= $review['earned'] ?></strong> / <?= $review['target'] ?> <span>credits</span></p>
                <progress aria-label="Credit hours" value="<?= $review['earned'] ?>" max="<?= $review['target'] ?>"></progress>
                <small id="preview" role="status"><?= $review['ready'] ? 'Checklist and transcript saved.' : 'Complete the checklist and upload a PDF.' ?></small>
            </div>
            <?php fileControl('transcript', $review['transcript']); ?>
            <?php if ($confirmed): ?><p class="hint">Saving an incomplete checklist returns your confirmed placement to draft.</p><?php endif; ?>
            <button type="submit"><?= icon('check') ?> Save progress</button>
            <a class="next" href="?page=companies">Explore companies <?= icon('arrow') ?></a>
        </section>
        <p class="reference">This practice checklist uses the <a href="https://www.ums.edu.my/fki/media/attachments/2023/09/08/bli01---industrial-training-placement-choices.pdf#page=10" target="_blank" rel="noopener noreferrer">2022/23 BLI01</a> credit groups and sample Software Engineering courses. Check your cohort’s rules with your supervisor.</p>
    </div>
</form>
