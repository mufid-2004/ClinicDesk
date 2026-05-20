<?php
/*
  Navbar partial - top navigation bar
 Mufid Shehada  120220424
 */
?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= BASE_URL ?>/index.php?page=dashboard"
               class="nav-link">Home</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <span class="nav-link">
                <i class="fas fa-user mr-1"></i>
                <?= sanitize(Auth::currentUser()['name']) ?>
                <span class="badge badge-info ml-1">
                    <?= sanitize(Auth::role()) ?>
                </span>
            </span>
        </li>
        <li class="nav-item">
            <form method="POST"
                  action="<?= BASE_URL ?>/index.php?page=auth&action=logout">
                <input type="hidden" name="csrf_token"
                       value="<?= CSRF::generateToken() ?>">
                <button type="submit" class="nav-link btn btn-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</nav>