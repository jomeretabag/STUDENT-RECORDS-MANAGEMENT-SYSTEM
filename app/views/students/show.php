<section class="page-heading profile-heading">
    <div>
        <div class="eyebrow">STUDENT PROFILE · #<?= htmlspecialchars((string) $student['id'], ENT_QUOTES, 'UTF-8') ?></div>
        <h1><?= htmlspecialchars(studentFullName($student), ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="page-subtitle">Student record details and audit timestamps.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline-primary" href="<?= htmlspecialchars(url('students'), ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Directory</a>
        <a class="btn btn-primary app-primary-button" href="<?= htmlspecialchars(url('students/' . $student['id'] . '/edit'), ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit record</a>
    </div>
</section>
<section class="content-card profile-card">
    <div class="profile-banner">
        <span class="profile-avatar"><?= htmlspecialchars(studentInitials($student), ENT_QUOTES, 'UTF-8') ?></span>
        <div><div class="profile-name"><?= htmlspecialchars(studentFullName($student), ENT_QUOTES, 'UTF-8') ?></div><div class="profile-meta">Student record #<?= htmlspecialchars((string) $student['id'], ENT_QUOTES, 'UTF-8') ?></div></div>
        <span class="sex-badge <?= $student['sex'] === 'Female' ? 'sex-female' : 'sex-male' ?> ms-auto"><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>
    <div class="profile-section-title">Personal information</div>
    <dl class="profile-grid">
        <div class="profile-field"><dt>First name</dt><dd><?= htmlspecialchars($student['first_name'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="profile-field"><dt>Middle name</dt><dd><?= htmlspecialchars((string) ($student['middle_name'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="profile-field"><dt>Last name</dt><dd><?= htmlspecialchars($student['last_name'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="profile-field"><dt>Suffix</dt><dd><?= htmlspecialchars((string) ($student['suffix'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="profile-field"><dt>Sex</dt><dd><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="profile-field"><dt>Birthday</dt><dd><?= htmlspecialchars(date('F j, Y', strtotime($student['birth_day'])), ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    <div class="profile-section-title audit-title">Record timestamps</div>
    <div class="audit-grid">
        <div><span><i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Created</span><strong><?= htmlspecialchars(date('M j, Y · g:i A', strtotime($student['created_at'])), ENT_QUOTES, 'UTF-8') ?></strong></div>
        <div><span><i class="bi bi-arrow-repeat me-2" aria-hidden="true"></i>Last updated</span><strong><?= htmlspecialchars(date('M j, Y · g:i A', strtotime($student['updated_at'])), ENT_QUOTES, 'UTF-8') ?></strong></div>
    </div>
</section>
