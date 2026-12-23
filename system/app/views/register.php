<?php defined('MYINTERN') || exit; ?>
<form class="stack" method="post" action="?page=register">
    <?= csrf() ?>
    <?php require __DIR__ . '/fields.php'; ?>
    <fieldset class="field-group">
        <legend>Account security</legend>
        <div class="fields">
            <label>Password
                <input name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                <small>At least 8 characters</small>
            </label>
            <label>Confirm password
                <input name="repeat_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            </label>
        </div>
    </fieldset>
    <button type="submit">Create account <?= icon('arrow') ?></button>
</form>
<p class="switch">Already registered? <a href="?page=login">Sign in</a></p>
