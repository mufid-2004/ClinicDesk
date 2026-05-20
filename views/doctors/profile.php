<?php
/*
  Doctor profile edit page - doctor only
Mufid Shehada  120220424
 */
Auth::requireRole('doctor');
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">My Profile</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Edit My Profile</h3>
                </div>

                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?page=doctors&action=profile">
                    <input type="hidden" name="csrf_token"
                           value="<?= CSRF::generateToken() ?>">

                    <div class="card-body">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   value="<?= sanitize($doctor['name']) ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                   class="form-control"
                                   value="<?= sanitize($doctor['email']) ?>"
                                   disabled>
                            <small class="text-muted">
                                Email cannot be changed.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone"
                                   class="form-control"
                                   value="<?= sanitize($doctor['phone'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>Specialization</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?= sanitize($doctor['specialization_name']) ?>"
                                   disabled>
                            <small class="text-muted">
                                Contact admin to change specialization.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio"
                                      class="form-control"
                                      rows="4"><?= sanitize($doctor['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Available Days</label><br>
                            <?php
                            $allDays     = array('Sun','Mon','Tue','Wed','Thu','Fri','Sat');
                            $currentDays = array_map('trim', explode(',', $doctor['available_days']));
                            ?>
                            <?php foreach ($allDays as $day): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="available_days[]"
                                       value="<?= $day ?>"
                                       <?php if (in_array($day, $currentDays)) echo 'checked'; ?>>
                                <label class="form-check-label"><?= $day ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>
                        <a href="<?= BASE_URL ?>/index.php?page=dashboard"
                           class="btn btn-default ml-2">
                            Back
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>