<?php defined('MYINTERN') || exit; ?>
<form class="stack" method="post" action="?page=register">
    <?= csrf() ?>
    <div class="fields">
        <?php require __DIR__ . '/fields.php'; ?>
        <label>Password
            <input name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <small>At least 8 characters</small>
        </label>
        <label>Confirm password
            <input name="repeat_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
        </label>
    </div>
    <button type="submit">Create account <?= icon('arrow') ?></button>
</form>
<p class="switch">Already registered? <a href="?page=login">Sign in</a></p>
