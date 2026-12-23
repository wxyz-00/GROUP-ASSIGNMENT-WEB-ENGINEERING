<?php defined('MYINTERN') || exit; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> · MyIntern</title>
    <link rel="icon" href="assets/myintern-logo.png" type="image/png">
    <link rel="stylesheet" href="assets/portal.css">
    <script defer src="assets/portal.js"></script>
</head>
<body class="<?= $student ? 'member' : 'guest' ?>">
<a class="skip" href="#content">Skip to content</a>
<?php if ($student): ?>
<header class="top">
    <div class="wrap bar">
        <a class="brand" href="?page=profile"><img alt="" src="assets/myintern-logo.png"><span>MyIntern<small>Student portal</small></span></a>
        <nav aria-label="Student portal">
            <?php foreach (['profile'=>'Profile', 'eligibility'=>'Eligibility', 'companies'=>'Companies', 'placement'=>'Placement', 'documents'=>'Documents'] as $key => $text): ?>
                <a href="?page=<?= $key ?>" <?= $page === $key ? 'aria-current="page"' : '' ?>><?= icon($key) ?><?= $text ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="session">
            <span class="avatar" title="<?= h($student['full_name']) ?>"><?= h(initials($student['full_name'])) ?></span>
            <form method="post" action="?page=logout">
                <?= csrf() ?><button class="quiet" type="submit"><?= icon('logout') ?> Sign out</button>
            </form>
        </div>
    </div>
</header>
<?php endif; ?>
<main id="content" class="<?= $student ? 'wrap workspace' : 'auth' ?>">
    <?php if (!$student): ?>
        <div class="poster">
            <a class="brand" href="?page=login"><img src="assets/myintern-logo.png" alt=""><span>MyIntern<small>Student portal</small></span></a>
            <p>Industrial Training<br>Portal</p>
            <span>Faculty of Computing and Informatics<br>Universiti Malaysia Sabah</span>
        </div>
        <div class="account <?= $page === 'register' ? 'signup' : '' ?>">
    <?php endif; ?>
    <div class="heading">
        <span class="eyebrow"><?= $student ? 'Student portal' : 'Welcome to MyIntern' ?></span>
        <h1><?= h($title) ?></h1>
        <?php if ($page === 'profile'): ?><p>Keep your contact and programme details up to date.</p>
        <?php elseif ($page === 'eligibility'): ?><p>Mark passed courses and attach your latest academic transcript.</p>
        <?php elseif ($page === 'companies'): ?><p>Find a training provider by location, role or area of study. These are sample listings.</p>
        <?php elseif ($page === 'placement'): ?><p>Use the position and training dates in your company’s offer.</p>
        <?php elseif ($page === 'documents'): ?><p>Keep all your industrial training PDFs in one place and track their status.</p>
        <?php elseif ($page === 'register'): ?><p>Register as a student to start your training record.</p>
        <?php elseif ($page === 'login'): ?><p>Access your student training record.</p>
        <?php endif; ?>
    </div>
    <?php if ($notice): ?><p class="notice" role="status"><?= icon('info') ?><?= h($notice) ?></p><?php endif; ?>
    <?php if (!empty($error)): ?><p class="notice error" role="alert"><?= icon('info') ?><?= h($error) ?></p><?php endif; ?>
    <?php require __DIR__ . '/' . $page . '.php'; ?>
    <?php if (!$student): ?></div><?php endif; ?>
</main>
<?php if ($student): ?>
<footer class="wrap footer">
    <span>MyIntern · Industrial Training Portal</span>
    <a href="https://www.ums.edu.my/fki/index.php/info/download-centre/2-academic-form/3-undergraduate" target="_blank" rel="noopener noreferrer">FKI training forms <?= icon('external') ?></a>
</footer>
<?php endif; ?>
</body>
</html>
