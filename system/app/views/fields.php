<?php defined('MYINTERN') || exit; ?>
<fieldset class="field-group">
    <legend>Personal details</legend>
    <div class="fields">
        <label>Full name
            <input name="full_name" autocomplete="name" value="<?= h($values['full_name'] ?? '') ?>" minlength="2" maxlength="100" required>
        </label>
        <label>Matric number
            <input name="matric" autocomplete="off" value="<?= h($values['matric'] ?? '') ?>" minlength="4" maxlength="24" required>
        </label>
    </div>
</fieldset>
<fieldset class="field-group">
    <legend>Contact details</legend>
    <div class="fields">
        <label>Email address
            <input type="email" name="email" autocomplete="email" value="<?= h($values['email'] ?? '') ?>" maxlength="160" required>
        </label>
        <label>Mobile number
            <input type="tel" name="phone" autocomplete="tel" value="<?= h($values['phone'] ?? '') ?>" maxlength="24" required>
        </label>
    </div>
</fieldset>
<fieldset class="field-group">
    <legend>Academic details</legend>
    <div class="fields">
        <label>Programme
            <input name="programme" list="programmes" value="<?= h($values['programme'] ?? '') ?>" maxlength="100" required>
            <datalist id="programmes">
                <?php foreach (['Software Engineering','Network Engineering','Multimedia Technology','Business Computing','Data Science'] as $program): ?>
                    <option value="<?= h($program) ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </label>
        <label>Semester
            <input name="semester" type="number" value="<?= h($values['semester'] ?? '') ?>" min="1" max="16" required>
        </label>
    </div>
</fieldset>
