<aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appSidebar" aria-labelledby="sidebarTitle">
    <div class="offcanvas-header sidebar-mobile-header">
        <h2 class="offcanvas-title h5" id="sidebarTitle">CampusCare</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Close menu"></button>
    </div>
    <div class="sidebar-brand">
        <div class="brand-mark"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i></div>
        <div>
            <div class="brand-name">CampusCare</div>
            <div class="brand-caption">Student administration</div>
        </div>
    </div>
    <div class="offcanvas-body sidebar-body">
        <div class="sidebar-section-label">WORKSPACE</div>
        <nav class="sidebar-nav" aria-label="Main navigation">
            <a class="sidebar-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= htmlspecialchars(url(''), ENT_QUOTES, 'UTF-8') ?>">
                <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i><span>Dashboard</span>
            </a>
            <a class="sidebar-link <?= ($activeNav ?? '') === 'students' ? 'active' : '' ?>" href="<?= htmlspecialchars(url('students'), ENT_QUOTES, 'UTF-8') ?>">
                <i class="bi bi-people-fill" aria-hidden="true"></i><span>Students</span>
            </a>
            <a class="sidebar-link <?= ($activeNav ?? '') === 'add-student' ? 'active' : '' ?>" href="<?= htmlspecialchars(url('students/create'), ENT_QUOTES, 'UTF-8') ?>">
                <i class="bi bi-person-plus-fill" aria-hidden="true"></i><span>Add Student</span>
            </a>
            <div class="sidebar-section-label sidebar-section-secondary">INFORMATION</div>
            <a class="sidebar-link <?= ($activeNav ?? '') === 'about' ? 'active' : '' ?>" href="<?= htmlspecialchars(url('about'), ENT_QUOTES, 'UTF-8') ?>">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i><span>About System</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-footer-icon"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
            <div>
                <div class="sidebar-footer-title">Records workspace</div>
                <div class="sidebar-footer-copy">Manage student information</div>
            </div>
        </div>
    </div>
</aside>
<div class="app-main">
    <header class="topbar">
        <button class="btn sidebar-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Open navigation">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
        <div class="topbar-heading">
            <div class="topbar-eyebrow">STUDENT INFORMATION SYSTEM</div>
            <div class="topbar-title"><?= htmlspecialchars($title ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="topbar-status"><span class="status-dot"></span><span>Administration</span></div>
    </header>
    <main class="content-area">
        <?php if (is_array($flash) && isset($flash['message'], $flash['type'])): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show app-alert" role="status">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
            </div>
        <?php endif; ?>
