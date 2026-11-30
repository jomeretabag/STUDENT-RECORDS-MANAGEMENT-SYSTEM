<section class="content-card error-card">
    <div class="error-icon"><i class="bi bi-shield-exclamation" aria-hidden="true"></i></div>
    <div class="eyebrow">SECURITY CHECK</div>
    <h1>This form has expired</h1>
    <p>For your protection, the form could not be verified. Return to the page and submit it again.</p>
    <a class="btn btn-primary app-primary-button" href="<?= htmlspecialchars(url($activeNav === 'add-student' ? 'students/create' : 'students'), ENT_QUOTES, 'UTF-8') ?>">Return to records</a>
</section>
