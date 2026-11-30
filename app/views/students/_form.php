<?php if ($errors !== []): ?>
    <div class="alert alert-danger form-errors" role="alert">
        <div class="fw-semibold mb-1">Please review the following:</div>
        <ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<?php $formAction = isset($student) ? 'students/' . $student['id'] . '/update' : 'students/create'; ?>
<form class="student-form" method="post" action="<?= htmlspecialchars(url($formAction), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="row g-3">
        <?php foreach (['first_name' => 'First name', 'middle_name' => 'Middle name', 'last_name' => 'Last name', 'suffix' => 'Suffix'] as $field => $label): ?>
            <?php $required = in_array($field, ['first_name', 'last_name'], true); ?>
            <div class="col-md-6">
                <label class="form-label" for="<?= $field ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?><?= $required ? ' <span class="required-mark">*</span>' : '' ?></label>
                <input class="form-control" id="<?= $field ?>" name="<?= $field ?>" maxlength="<?= $field === 'suffix' ? '20' : '100' ?>" value="<?= htmlspecialchars((string) ($values[$field] ?? ''), ENT_QUOTES, 'UTF-8') ?>" <?= $required ? 'required' : '' ?> autocomplete="<?= $field === 'first_name' ? 'given-name' : ($field === 'last_name' ? 'family-name' : 'off') ?>">
            </div>
        <?php endforeach; ?>
        <div class="col-md-6">
            <label class="form-label" for="sex">Sex <span class="required-mark">*</span></label>
            <select class="form-select" id="sex" name="sex" required>
                <option value="">Select sex</option>
                <?php foreach (['Male', 'Female'] as $sex): ?>
                    <option value="<?= $sex ?>" <?= ($values['sex'] ?? '') === $sex ? 'selected' : '' ?>><?= $sex ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="birth_day">Birthday <span class="required-mark">*</span></label>
            <input class="form-control" type="date" id="birth_day" name="birth_day" value="<?= htmlspecialchars((string) ($values['birth_day'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
    </div>
    <div class="form-actions">
        <a class="btn btn-light" href="<?= htmlspecialchars(url('students'), ENT_QUOTES, 'UTF-8') ?>">Cancel</a>
        <button class="btn btn-primary app-primary-button" type="submit"><i class="bi bi-check2 me-1" aria-hidden="true"></i><?= isset($student) ? 'Save changes' : 'Save student' ?></button>
    </div>
</form>
