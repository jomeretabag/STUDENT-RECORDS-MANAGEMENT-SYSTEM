<section class="page-heading">
    <div>
        <div class="eyebrow">RECORDS</div>
        <h1>Student directory</h1>
        <p class="page-subtitle">Search and manage student information in one place.</p>
    </div>
    <a class="btn btn-primary app-primary-button" href="<?= htmlspecialchars(url('students/create'), ENT_QUOTES, 'UTF-8') ?>">
        <i class="bi bi-person-plus-fill me-2" aria-hidden="true"></i>Add student
    </a>
</section>

<section class="content-card directory-card">
    <div class="directory-toolbar">
        <div>
            <h2>All students</h2>
            <p><?= number_format(count($students)) ?> <?= count($students) === 1 ? 'record' : 'records' ?> shown</p>
        </div>
        <form class="filter-form" method="get" action="<?= htmlspecialchars(url('students'), ENT_QUOTES, 'UTF-8') ?>">
            <label class="visually-hidden" for="student-search">Search students</label>
            <div class="search-field">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input id="student-search" name="q" type="search" maxlength="100" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search by student name">
            </div>
            <label class="visually-hidden" for="sex-filter">Filter by sex</label>
            <select class="form-select sex-filter" id="sex-filter" name="sex">
                <option value="">All sexes</option>
                <option value="Male" <?= $sexFilter === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $sexFilter === 'Female' ? 'selected' : '' ?>>Female</option>
            </select>
            <button class="btn btn-outline-primary filter-button" type="submit"><i class="bi bi-funnel me-1" aria-hidden="true"></i>Filter</button>
            <?php if ($search !== '' || $sexFilter !== ''): ?>
                <a class="clear-filters" href="<?= htmlspecialchars(url('students'), ENT_QUOTES, 'UTF-8') ?>">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    <?php if ($filterError !== ''): ?>
        <div class="alert alert-warning mx-4" role="alert"><?= htmlspecialchars($filterError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($students === []): ?>
        <div class="empty-state directory-empty">
            <div class="empty-state-icon"><i class="bi bi-search" aria-hidden="true"></i></div>
            <?php if ($search !== '' || $sexFilter !== ''): ?>
                <h3>No matching students</h3>
                <p>Try changing your search or removing the selected filter.</p>
                <a class="btn btn-outline-primary" href="<?= htmlspecialchars(url('students'), ENT_QUOTES, 'UTF-8') ?>">Clear filters</a>
            <?php else: ?>
                <h3>No student records yet</h3>
                <p>Add your first student record to get started.</p>
                <a class="btn btn-primary app-primary-button" href="<?= htmlspecialchars(url('students/create'), ENT_QUOTES, 'UTF-8') ?>">Add first student</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table app-table align-middle mb-0">
                <thead>
                <tr><th scope="col">STUDENT</th><th scope="col">SEX</th><th scope="col">BIRTHDAY</th><th scope="col">DATE ADDED</th><th scope="col" class="text-end">ACTIONS</th></tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <?php $fullName = studentFullName($student); ?>
                    <tr>
                        <td>
                            <a class="student-cell student-cell-link" href="<?= htmlspecialchars(url('students/' . $student['id']), ENT_QUOTES, 'UTF-8') ?>">
                                <span class="student-avatar"><?= htmlspecialchars(studentInitials($student), ENT_QUOTES, 'UTF-8') ?></span>
                                <span><span class="student-name"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></span><span class="student-id">ID #<?= htmlspecialchars((string) $student['id'], ENT_QUOTES, 'UTF-8') ?></span></span>
                            </a>
                        </td>
                        <td><span class="sex-badge <?= $student['sex'] === 'Female' ? 'sex-female' : 'sex-male' ?>"><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= htmlspecialchars(date('M j, Y', strtotime($student['birth_day'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(date('M j, Y', strtotime($student['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-end">
                            <div class="table-actions">
                                <a class="icon-link-button" href="<?= htmlspecialchars(url('students/' . $student['id']), ENT_QUOTES, 'UTF-8') ?>" aria-label="View <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <a class="icon-link-button" href="<?= htmlspecialchars(url('students/' . $student['id'] . '/edit'), ENT_QUOTES, 'UTF-8') ?>" aria-label="Edit <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form method="post" action="<?= htmlspecialchars(url('students/' . $student['id'] . '/delete'), ENT_QUOTES, 'UTF-8') ?>" data-confirm-delete data-student-name="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <button class="icon-link-button icon-danger" type="submit" aria-label="Delete <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
