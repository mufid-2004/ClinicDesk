<?php
/*
  Create doctor profile form - admin only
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
            <h1 class="m-0">Create Doctor Profile</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        Doctor Profile for: <?= sanitize($user['name']) ?>
                    </h3>
                </div>

                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?page=doctors&action=create">
                    <input type="hidden" name="csrf_token"
                           value="<?= CSRF::generateToken() ?>">
                    <input type="hidden" name="user_id"
                           value="<?= $user['id'] ?>">

                    <div class="card-body">

                        <div class="form-group">
                            <label>Specialization</label>
                            <select name="specialization_id"
                                    class="form-control" required>
                                <option value="">-- Select Specialization --</option>
                                <?php foreach ($specializations as $spec): ?>
                                <option value="<?= $spec['id'] ?>">
                                    <?= sanitize($spec['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Consultation Fee ($)</label>
                            <input type="number" name="consultation_fee"
                                   class="form-control"
                                   step="0.01" min="0" value="0">
                        </div>

                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio"
                                      class="form-control"
                                      rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Available Days</label><br>
                            <?php
                            $allDays     = array('Sun','Mon','Tue','Wed','Thu','Fri','Sat');
                            $defaultDays = array('Sun','Mon','Tue','Wed','Thu');
                            ?>
                            <?php foreach ($allDays as $day): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="available_days[]"
                                       value="<?= $day ?>"
                                       <?php if (in_array($day, $defaultDays)) echo 'checked'; ?>>
                                <label class="form-check-label"><?= $day ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Save Doctor Profile
                        </button>
                        <a href="<?= BASE_URL ?>/index.php?page=doctors"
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