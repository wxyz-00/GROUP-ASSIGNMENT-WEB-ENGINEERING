<?php defined('MYINTERN') || exit; ?>
<form class="stack" method="post" action="?page=login">
    <?= csrf() ?>
    <label>Email address
        <input name="email" type="email" autocomplete="username" value="<?= h($email) ?>" maxlength="160" required>
    </label>
    <label>Password
        <input name="password" type="password" autocomplete="current-password" required>
    </label>
    <button type="submit">Sign in <?= icon('arrow') ?></button>
</form>
<p class="switch">New to MyIntern? <a href="?page=register">Create an account</a></p>
