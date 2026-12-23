<?php defined('MYINTERN') || exit; ?>
<div class="columns">
    <form class="panel pad stack" method="post" enctype="multipart/form-data" action="?page=placement" id="offer">
        <?= csrf() ?>
        <div>
            <div class="row"><h2>Offer details</h2><a href="?page=companies">Browse companies</a></div>
            <p class="hint">Enter the details from your company offer. You can save a draft before confirming.</p>
        </div>
        <label>Training company
            <select name="company_id" required>
                <option value="">Select a company</option>
                <?php foreach ($companies as $company): ?>
                    <option value="<?= (int) $company['id'] ?>" <?= ($values['company_id'] ?? '') == $company['id'] ? 'selected' : '' ?>>
                        <?= h($company['name'] . ' · ' . $company['city']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Position
            <input name="position" value="<?= h($values['position'] ?? '') ?>" required minlength="2" maxlength="100">
        </label>
        <div class="fields">
            <label>Start date<input type="date" name="start_date" value="<?= h($values['start_date'] ?? '') ?>" required></label>
            <label>End date<input type="date" name="end_date" value="<?= h($values['end_date'] ?? '') ?>" aria-describedby="date-help" required></label>
        </div>
        <small id="date-help">The end date must be after the start date.</small>
        <?php fileControl('letter', $letter); ?>
        <?php if ($letter): ?>
            <p class="hint" data-employer="<?= (int) $existing['company_id'] ?>">Your saved letter is for <?= h($existing['name']) ?>. Switching companies replaces this record and discards the old letter when saved.</p>
        <?php endif; ?>
        <div class="actions">
            <button type="submit" name="action" value="draft" class="light"><?= ($existing['status'] ?? '') === 'Confirmed' ? 'Return to draft' : 'Save draft' ?></button>
            <button type="submit" name="action" value="confirm"><?= icon('check') ?> Confirm placement</button>
        </div>
    </form>
    <aside class="stack side">
        <section class="panel summary">
            <div class="landscape"></div>
            <div class="pad stack">
                <div class="row"><h2>Saved placement</h2>
                    <span class="tag <?= ($existing['status'] ?? '') === 'Confirmed' ? 'green' : '' ?>"><?= h($existing['status'] ?? 'Not started') ?></span>
                </div>
                <?php if ($existing): ?>
                    <div>
                        <strong><?= h($existing['position']) ?></strong>
                        <p><?= h($existing['name']) ?> · <?= h($existing['city']) ?></p>
                    </div>
                    <p class="inline"><?= icon('clock') ?><span><?= date('d M Y', strtotime($existing['start_date'])) ?> – <?= date('d M Y', strtotime($existing['end_date'])) ?></span></p>
                <?php else: ?>
                    <p>Save your offer as a draft while you gather the documents.</p>
                <?php endif; ?>
                <ul class="checks">
                    <li><?= icon($ready ? 'check' : 'info') ?><?= $ready ? 'Eligibility check complete' : '<a href="?page=eligibility">Complete eligibility check</a>' ?></li>
                    <li><?= icon($letter ? 'check' : 'info') ?><?= $letter ? 'Acceptance letter saved' : 'Acceptance letter required' ?></li>
                </ul>
                <small>Confirmation records your choice. Faculty approval is separate.</small>
            </div>
        </section>
        <?php if ($existing): ?>
            <details class="remove">
                <summary>Remove placement</summary>
                <form method="post" action="?page=placement" class="stack" data-confirm="Delete your saved placement and its acceptance letter? This cannot be undone.">
                    <?= csrf() ?>
                    <label><input type="checkbox" name="agree" value="yes" required> Delete my saved placement and its letter. This cannot be undone.</label>
                    <button name="action" value="delete">Delete placement</button>
                </form>
            </details>
        <?php endif; ?>
    </aside>
</div>
