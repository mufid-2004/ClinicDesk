<?php
/*
  Edit doctor form - admin only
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
            <h1 class="m-0">Edit Doctor</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        Editing: <?= sanitize($doctor['name']) ?>
                    </h3>
                </div>

                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?page=doctors&action=edit">
                    <input type="hidden" name="csrf_token"
                           value="<?= CSRF::generateToken() ?>">
                    <input type="hidden" name="id" value="<?= $doctor['id'] ?>">

                    <div class="card-body">

                        <div class="form-group">
                            <label>Specialization</label>
                            <select name="specialization_id"
                                    class="form-control" required>
                                <?php foreach ($specializations as $spec): ?>
                                <option value="<?= $spec['id'] ?>"
                                    <?php if ($spec['id'] == $doctor['specialization_id']) echo 'selected'; ?>>
                                    <?= sanitize($spec['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Consultation Fee ($)</label>
                            <input type="number" name="consultation_fee"
                                   class="form-control"
                                   step="0.01" min="0"
                                   value="<?= sanitize($doctor['consultation_fee']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio"
                                      class="form-control"
                                      rows="3"><?= sanitize($doctor['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Available Days</label><br>
                            <?php
                            $allDays     = array('Sun','Mon','Tue','Wed','Thu','Fri','Sat');
                            $currentDays = explode(',', $doctor['available_days']);
                            $currentDays = array_map('trim', $currentDays);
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
                        <button type="submit" class="btn btn-warning">
                            Save Changes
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