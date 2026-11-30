<section class="page-heading">
    <div>
        <div class="eyebrow">OVERVIEW</div>
        <h1>Dashboard</h1>
        <p class="page-subtitle">A clear view of your student records and enrollment profile.</p>
    </div>
    <a class="btn btn-primary app-primary-button" href="<?= htmlspecialchars(url('students/create'), ENT_QUOTES, 'UTF-8') ?>">
        <i class="bi bi-person-plus-fill me-2" aria-hidden="true"></i>Add student
    </a>
</section>

<section class="stats-grid" aria-label="Student statistics">
    <article class="stat-card stat-card-total">
        <div class="stat-card-top">
            <div class="stat-icon"><i class="bi bi-people-fill" aria-hidden="true"></i></div>
            <span class="stat-label">ALL RECORDS</span>
        </div>
        <div class="stat-value"><?= number_format($statistics['total']) ?></div>
        <div class="stat-caption">Registered students</div>
    </article>
    <article class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon stat-icon-blue"><i class="bi bi-person-standing" aria-hidden="true"></i></div>
            <span class="stat-label">MALE STUDENTS</span>
        </div>
        <div class="stat-value"><?= number_format($statistics['male']) ?></div>
        <div class="stat-caption">Records marked Male</div>
    </article>
    <article class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon stat-icon-violet"><i class="bi bi-person-standing-dress" aria-hidden="true"></i></div>
            <span class="stat-label">FEMALE STUDENTS</span>
        </div>
        <div class="stat-value"><?= number_format($statistics['female']) ?></div>
        <div class="stat-caption">Records marked Female</div>
    </article>
</section>

<section class="content-card recent-card">
    <div class="card-heading">
        <div>
            <div class="eyebrow">LATEST ACTIVITY</div>
            <h2>Recently added students</h2>
        </div>
        <a class="text-link" href="<?= htmlspecialchars(url('students'), ENT_QUOTES, 'UTF-8') ?>">View all <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>
    <?php if ($recentStudents === []): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-person-lines-fill" aria-hidden="true"></i></div>
            <h3>No student records yet</h3>
            <p>Add the first student to begin building your records.</p>
            <a class="btn btn-primary app-primary-button" href="<?= htmlspecialchars(url('students/create'), ENT_QUOTES, 'UTF-8') ?>">Add first student</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table app-table align-middle mb-0">
                <thead>
                <tr><th scope="col">STUDENT</th><th scope="col">SEX</th><th scope="col">DATE ADDED</th><th scope="col" class="text-end">PROFILE</th></tr>
                </thead>
                <tbody>
                <?php foreach ($recentStudents as $student): ?>
                    <?php $fullName = studentFullName($student); ?>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <span class="student-avatar"><?= htmlspecialchars(studentInitials($student), ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="student-name"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </td>
                        <td><span class="sex-badge <?= $student['sex'] === 'Female' ? 'sex-female' : 'sex-male' ?>"><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= htmlspecialchars(date('M j, Y', strtotime($student['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-end"><a class="icon-link-button" href="<?= htmlspecialchars(url('students/' . $student['id']), ENT_QUOTES, 'UTF-8') ?>" aria-label="View <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
