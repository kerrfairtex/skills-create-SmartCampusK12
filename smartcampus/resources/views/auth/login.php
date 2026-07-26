<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – SmartCampus K-12</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<div class="sc-login-wrapper">
    <div class="sc-login-card">
        <!-- Logo / School identity -->
        <div class="sc-login-logo">
            <i class="bi bi-mortarboard-fill text-primary" style="font-size:3rem;"></i>
            <div class="school-name">Batu-Batu National Integrated High School</div>
            <div class="system-name">SmartCampus K-12 Portal</div>
        </div>

        <!-- Flash / reason messages -->
        <?php if (isset($reason) && $reason === 'unauthenticated'): ?>
            <div class="alert alert-warning small py-2">
                <i class="bi bi-lock-fill me-1"></i>Please sign in to continue.
            </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger small py-2">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                <?= htmlspecialchars($_SESSION['flash_error']) ?>
                <?php unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <!-- Login form -->
        <form method="POST" action="/login" novalidate>
            <input type="hidden" name="_token"
                   value="<?= htmlspecialchars(\App\Helpers\SessionManager::csrfToken()) ?>">

            <div class="mb-3">
                <label for="school_id" class="form-label fw-semibold">School ID</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person-badge"></i>
                    </span>
                    <input type="text"
                           id="school_id"
                           name="school_id"
                           class="form-control"
                           placeholder="e.g. 2024-0001"
                           required
                           autofocus
                           autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Your password"
                           required
                           autocomplete="current-password">
                    <button class="btn btn-outline-secondary" type="button"
                            onclick="togglePassword()" title="Show/Hide password">
                        <i class="bi bi-eye" id="eye-icon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn w-100"
                    style="background-color:var(--sc-primary);color:#fff;font-weight:600;">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <p class="text-center text-muted small mt-3 mb-0">
            Use your <strong>school-issued ID</strong> and password to log in.
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmzSCghIPqE7feRgZHRXRkFvRpIH"
        crossorigin="anonymous"></script>
<script>
function togglePassword() {
    var p = document.getElementById('password');
    var i = document.getElementById('eye-icon');
    if (p.type === 'password') {
        p.type = 'text';
        i.className = 'bi bi-eye-slash';
    } else {
        p.type = 'password';
        i.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
