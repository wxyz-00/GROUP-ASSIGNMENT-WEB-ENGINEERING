<?php defined('MYINTERN') || exit; ?>
<?php if (!$results): ?>
    <section class="panel pad empty">
        <h2>No opportunities found</h2>
        <p>Try a different company, city or training area.</p>
        <a href="?page=companies">View all opportunities</a>
    </section>
<?php endif; ?>
<?php
$groups = [];
foreach ($results as $opportunity) {
    $groups[$opportunity['company_id']][] = $opportunity;
}
foreach ($groups as $roles):
    $row = $roles[0];
?>
    <article class="panel company">
        <header>
            <span class="monogram tone<?= $row['company_id'] % 5 ?>"><?= h(initials($row['name'])) ?></span>
            <div>
                <h2><?= h($row['name']) ?></h2>
                <p class="location"><?= icon('pin') ?><?= h($row['city'] === $row['state'] ? $row['city'] : $row['city'] . ', ' . $row['state']) ?></p>
            </div>
        </header>
        <p><?= h($row['description']) ?></p>
        <?php foreach ($roles as $role): ?>
        <div class="job">
            <div>
                <strong><?= h($role['title']) ?></strong>
                <small><?= (int) $role['openings'] ?> <?= $role['openings'] == 1 ? 'opening' : 'openings' ?></small>
                <div class="tags"><span><?= h($role['area']) ?></span><span><?= h($role['work_mode']) ?></span></div>
            </div>
            <a class="btn light" href="?page=placement&amp;opportunity=<?= (int) $role['id'] ?>" aria-label="Select <?= h($role['title']) ?> at <?= h($row['name']) ?>">Select role <?= icon('arrow') ?></a>
        </div>
        <?php endforeach; ?>
    </article>
<?php endforeach; ?>
