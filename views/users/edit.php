<?php
/*
  Edit user form - admin only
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
            <h1 class="m-0">Edit User</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        Editing: <?= sanitize($user['name']) ?>
                    </h3>
                </div>

                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?page=users&action=edit">
                    <input type="hidden" name="csrf_token"
                           value="<?= CSRF::generateToken() ?>">
                    <input type="hidden" name="id" value="<?= $user['id'] ?>">

                    <div class="card-body">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   value="<?= sanitize($user['name']) ?>"
                                   maxlength="120"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email"
                                   class="form-control"
                                   value="<?= sanitize($user['email']) ?>"
                                   disabled>
                            <small class="text-muted">
                                Email cannot be changed.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone"
                                   class="form-control"
                                   value="<?= sanitize($user['phone'] ?? '') ?>"
                                   maxlength="20">
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?= sanitize($user['role']) ?>"
                                   disabled>
                            <small class="text-muted">
                                Role cannot be changed here.
                            </small>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            Save Changes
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