<section class="page-heading">
    <div>
        <div class="eyebrow">STUDENT RECORDS</div>
        <h1>Edit student</h1>
        <p class="page-subtitle">Update the information for this student record.</p>
    </div>
</section>
<section class="content-card form-card">
    <div class="form-section-heading">
        <div class="form-section-icon"><i class="bi bi-person-vcard" aria-hidden="true"></i></div>
        <div><h2>Student information</h2><p>Record #<?= htmlspecialchars((string) $student['id'], ENT_QUOTES, 'UTF-8') ?></p></div>
    </div>
    <?php require APP_PATH . '/views/students/_form.php'; ?>
</section>
