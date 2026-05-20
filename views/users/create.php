<?php
/*
    Create user form - admin only
     Mufid Shehada  120220424
 */
Auth::requireRole('admin');
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Create User</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">New User Details</h3>
                </div>

                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?page=users&action=create">
                    <input type="hidden" name="csrf_token"
                           value="<?= CSRF::generateToken() ?>">

                    <div class="card-body">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   maxlength="120"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password"
                                   class="form-control"
                                   minlength="6"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="patient">Patient</option>
                                <option value="doctor">Doctor</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone"
                                   class="form-control"
                                   maxlength="20">
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Create User
                        </button>
                        <a href="<?= BASE_URL ?>/index.php?page=users"
                           class="btn btn-default ml-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>