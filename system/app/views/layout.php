<?php
defined('MYINTERN') || exit;
// Module 7: the same layout serves students and supervisors, with a menu for each role.
$member = $student ?: $staffMember;
$isStaff = !$student && $staffMember;
$portal = $isStaff ? 'Supervisor portal' : 'Student portal';
$primaryLinks = ['dashboard'=>'Dashboard', 'companies'=>'Companies', 'placement'=>'Placement', 'profile'=>'Profile'];
$secondaryLinks = ['eligibility'=>'Eligibility', 'documents'=>'Documents', 'logbook'=>'Logbook', 'feedback'=>'Feedback'];
$links = $isStaff
    ? ['supervisor' => 'My students']
    : $primaryLinks + $secondaryLinks;
$current = $page === 'review' ? 'supervisor' : $page; // a student's review page belongs to My students
$moreActive = !$isStaff && array_key_exists($current, $secondaryLinks);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> · MyIntern</title>
    <link rel="icon" href="assets/myintern-logo.png" type="image/png">
    <link rel="stylesheet" href="assets/portal.css">
    <script defer src="assets/portal.js"></script>
    <?php if ($page === 'dashboard'): ?>
        <link rel="stylesheet" href="assets/dashboard.css">
        <script defer src="assets/dashboard.js"></script>
    <?php endif; ?>
</head>
<body class="<?= $member ? 'member' : 'guest' ?>">
<a class="skip" href="#content">Skip to content</a>
<?php if ($member): ?>
<header class="top">
    <div class="wrap bar">
        <a class="brand" href="?page=<?= $isStaff ? 'supervisor' : 'dashboard' ?>"><img alt="" src="assets/myintern-logo.png"><span>MyIntern<small><?= $portal ?></small></span></a>
        <nav class="<?= $isStaff ? 'staff-nav' : 'student-nav' ?>" aria-label="<?= $portal ?>">
            <?php foreach ($links as $key => $text): ?>
                <a href="?page=<?= $key ?>" <?= isset($secondaryLinks[$key]) ? 'class="student-secondary-link"' : '' ?> <?= $current === $key ? 'aria-current="page"' : '' ?>><?= icon($key) ?><?= $text ?></a>
            <?php endforeach; ?>
            <?php if (!$isStaff): ?>
                <button class="student-more-trigger<?= $moreActive ? ' is-active' : '' ?>" type="button" aria-controls="student-more-menu" aria-expanded="false">
                    <?= icon('more') ?><span>More</span>
                </button>
            <?php endif; ?>
        </nav>
        <?php if (!$isStaff): ?>
            <dialog class="student-more-menu" id="student-more-menu" aria-labelledby="student-more-title">
                <div class="student-more-heading">
                    <h2 id="student-more-title">More</h2>
                    <button class="student-more-close" type="button">Close</button>
                </div>
                <nav class="student-more-links" aria-label="More student pages">
                    <?php foreach ($secondaryLinks as $key => $text): ?>
                        <a href="?page=<?= $key ?>" <?= $current === $key ? 'aria-current="page"' : '' ?>><?= icon($key) ?><span><?= $text ?></span></a>
                    <?php endforeach; ?>
                </nav>
            </dialog>
        <?php endif; ?>
        <div class="session">
            <span class="avatar" title="<?= h($member['full_name']) ?>"><?= h(initials($member['full_name'])) ?></span>
            <form method="post" action="?page=logout">
                <?= csrf() ?><button class="quiet" type="submit"><?= icon('logout') ?> Sign out</button>
            </form>
        </div>
    </div>
</header>
<?php endif; ?>
<main id="content" class="<?= $member ? 'wrap workspace' : 'auth' ?>">
    <?php if (!$member): ?>
        <div class="poster">
            <a class="brand" href="?page=login"><img src="assets/myintern-logo.png" alt=""><span>MyIntern<small>Student portal</small></span></a>
            <p>Industrial Training<br>Portal</p>
            <span>Faculty of Computing and Informatics<br>Universiti Malaysia Sabah</span>
        </div>
        <div class="account <?= $page === 'register' ? 'signup' : '' ?>">
    <?php endif; ?>
    <?php if ($page !== 'dashboard'): ?>
    <div class="heading">
        <span class="eyebrow"><?= $member ? $portal : 'Welcome to MyIntern' ?></span>
        <h1><?= h($title) ?></h1>
        <?php if ($page === 'profile'): ?><p>Keep your contact and programme details up to date.</p>
        <?php elseif ($page === 'eligibility'): ?><p>Mark passed courses and attach your latest academic transcript.</p>
        <?php elseif ($page === 'companies'): ?><p>Find a training provider by location, role or area of study. These are sample listings.</p>
        <?php elseif ($page === 'placement'): ?><p>Use the position and training dates in your company’s offer.</p>
        <?php elseif ($page === 'documents'): ?><p>Keep all your industrial training PDFs in one place and track their status.</p>
        <?php elseif ($page === 'logbook'): ?><p>Record your weekly activities, learning outcomes, challenges and training progress.</p>
        <?php elseif ($page === 'feedback'): ?><p>Comments from your academic supervisor on your industrial training.</p>
        <?php elseif ($page === 'supervisor'): ?><p>Students assigned to you for industrial training supervision.</p>
        <?php elseif ($page === 'review'): ?><p>Review this student's placement, eligibility, documents and weekly logbook, and leave feedback.</p>
        <?php elseif ($page === 'register'): ?><p>Register as a student to start your training record.</p>
        <?php elseif ($page === 'login'): ?><p>Students and academic supervisors sign in here.</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if ($notice): ?><p class="notice" role="status"><?= icon('info') ?><?= h($notice) ?></p><?php endif; ?>
    <?php if (!empty($error)): ?><p class="notice error" role="alert"><?= icon('info') ?><?= h($error) ?></p><?php endif; ?>
    <?php require __DIR__ . '/' . $page . '.php'; ?>
    <?php if (!$member): ?></div><?php endif; ?>
</main>
<?php if ($member): ?>
<footer class="wrap footer">
    <span>MyIntern · Industrial Training Portal</span>
    <a href="https://www.ums.edu.my/fki/index.php/info/download-centre/2-academic-form/3-undergraduate" target="_blank" rel="noopener noreferrer">FKI training forms <?= icon('external') ?></a>
</footer>
<?php endif; ?>
</body>
</html>
