<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= htmlspecialchars($pageTitle ?? 'SmartCampus K-12') ?> – SmartCampus K-12</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom styles -->
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>

<!-- ── Top Navbar ─────────────────────────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg sc-navbar">
    <div class="container-fluid px-3">
        <a class="navbar-brand" href="/">
            <i class="bi bi-mortarboard-fill me-2"></i>Smart<span>Campus</span> K-12
        </a>
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMain">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if ($user = \App\Helpers\SessionManager::user()): ?>
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= htmlspecialchars($user['name']) ?>
                        <span class="badge bg-secondary ms-1"><?= htmlspecialchars($user['role']) ?></span>
                    </span>
                </li>
                <li class="nav-item">
                    <form method="POST" action="/logout" class="d-inline">
                        <input type="hidden" name="_token"
                               value="<?= htmlspecialchars(\App\Helpers\SessionManager::csrfToken()) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-light ms-2">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ── Body layout (sidebar + content) ───────────────────────────────────── -->
<div class="d-flex">
    <!-- Sidebar -->
    <nav class="sc-sidebar d-none d-md-flex flex-column">
        <ul class="nav flex-column">
        <?php
        $role = \App\Helpers\SessionManager::get('role');
        if ($role === 'admin'):
        ?>
            <li class="nav-item">
                <a class="nav-link" href="/admin/dashboard">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/admin/enrollments">
                    <i class="bi bi-person-check"></i>Enrollments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/admin/reports">
                    <i class="bi bi-bar-chart-line"></i>Reports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/admin/reports/audit">
                    <i class="bi bi-journal-text"></i>Audit Trail
                </a>
            </li>
        <?php elseif ($role === 'teacher'): ?>
            <li class="nav-item">
                <a class="nav-link" href="/teacher/dashboard">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/teacher/records">
                    <i class="bi bi-journal-bookmark"></i>Grade Entry
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/teacher/reports">
                    <i class="bi bi-bar-chart"></i>Reports
                </a>
            </li>
        <?php elseif ($role === 'student'): ?>
            <li class="nav-item">
                <a class="nav-link" href="/student/dashboard">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/student/enrollment">
                    <i class="bi bi-clipboard-check"></i>Enrollment
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/student/records">
                    <i class="bi bi-award"></i>My Grades
                </a>
            </li>
        <?php endif; ?>
        </ul>
    </nav>

    <!-- Main content -->
    <main class="sc-content">
        <!-- Flash messages -->
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success sc-flash d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['flash_success']) ?>
                <?php unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger sc-flash d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['flash_error']) ?>
                <?php unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmzSCghIPqE7feRgZHRXRkFvRpIH"
        crossorigin="anonymous"></script>
<script src="/js/app.js"></script>
</body>
</html>
