<?php defined('MYINTERN') || exit; ?>
<form class="filters" method="get" id="directory" role="search">
    <input type="hidden" name="page" value="companies">
    <label class="query"><span class="sr">Search companies</span>
        <?= icon('search') ?>
        <input name="q" type="search" maxlength="100" placeholder="Company, city or role" value="<?= h($term) ?>">
    </label>
    <label><span class="sr">State</span>
        <select name="state">
            <option value="">All states</option>
            <?php foreach ($states as $item): ?>
                <option <?= $item === $state ? 'selected' : '' ?>><?= h($item) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label><span class="sr">Training area</span>
        <select name="area">
            <option value="">All training areas</option>
            <?php foreach ($areas as $item): ?>
                <option <?= $item === $area ? 'selected' : '' ?>><?= h($item) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Search</button>
</form>
<div class="result-head row">
    <strong id="count" role="status"><?= $count ?> <?= $count === 1 ? 'opportunity' : 'opportunities' ?></strong>
    <a href="?page=companies">Clear filters</a>
</div>
<div class="results" id="results"><?= $html ?></div>
