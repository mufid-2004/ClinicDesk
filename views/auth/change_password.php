<?php
/*
  Change password page - shown on first login
Mufid Shehada  120220424
 */

// must be logged in to see this page
if (!Auth::check()) {
    redirect(BASE_URL . '/index.php?page=auth&action=login');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password | <?= APP_NAME ?></title>
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/public/assets/adminlte/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">

<div class="login-box">
    <div class="login-logo">
        <strong><?= APP_NAME ?></strong>
    </div>

    <div class="card">
        <div class="card-body login-card-body">

            <p class="login-box-msg">
                <i class="fas fa-key mr-1"></i>
                You must change your password before continuing.
            </p>

            <?php if (isset($_SESSION['flash'])): ?>
                <?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
                <div class="alert alert-<?= sanitize($flash['type']) ?>">
                    <?= sanitize($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form method="POST"
                  action="<?= BASE_URL ?>/index.php?page=auth&action=change_password">

                <input type="hidden" name="csrf_token"
                       value="<?= CSRF::generateToken() ?>">

                <div class="input-group mb-3">
                    <input type="password"
                           name="current_password"
                           class="form-control"
                           placeholder="Current Password"
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password"
                           name="new_password"
                           class="form-control"
                           placeholder="New Password (min 8 chars)"
                           minlength="8"
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password"
                           name="confirm_password"
                           class="form-control"
                           placeholder="Confirm New Password"
                           minlength="8"
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <small class="text-muted d-block mb-3">
                    Password must be at least 8 characters and contain letters and numbers.
                </small>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            Change Password
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/public/assets/adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>