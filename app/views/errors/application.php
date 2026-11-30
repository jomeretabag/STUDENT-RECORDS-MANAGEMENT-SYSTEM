<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | CampusCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars(url('assets/css/style.css'), ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet">
</head>
<body>
<main class="container py-5">
    <section class="content-card error-card">
        <div class="eyebrow">REQUEST COULD NOT BE COMPLETED</div>
        <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="btn btn-primary app-primary-button" href="<?= htmlspecialchars(url(''), ENT_QUOTES, 'UTF-8') ?>">Return to dashboard</a>
    </section>
</main>
</body>
</html>
