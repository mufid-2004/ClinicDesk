<?php
/*
  Add prescription form - doctor only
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
            <h1 class="m-0">Add Prescription</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        Prescription for: <?= sanitize($appointment['patient_name']) ?>
                        — <?= formatDate($appointment['appt_date']) ?>
                    </h3>
                </div>

                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?page=prescriptions&action=add"
                      enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token"
                           value="<?= CSRF::generateToken() ?>">
                    <input type="hidden" name="appointment_id"
                           value="<?= $appointment['id'] ?>">

                    <div class="card-body">

                        <div class="form-group">
                            <label>Diagnosis <span class="text-danger">*</span></label>
                            <textarea name="diagnosis"
                                      class="form-control"
                                      rows="3"
                                      maxlength="1000"
                                      required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Medications <span class="text-danger">*</span></label>
                            <textarea name="medications"
                                      class="form-control"
                                      rows="3"
                                      maxlength="1000"
                                      required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Additional Notes</label>
                            <textarea name="notes"
                                      class="form-control"
                                      rows="2"
                                      maxlength="1000"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Upload Prescription PDF (optional)</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file"
                                           class="custom-file-input"
                                           name="prescription_file"
                                           accept=".pdf">
                                    <label class="custom-file-label">
                                        Choose PDF file (max 3MB)
                                    </label>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Save Prescription
                        </button>
                        <a href="<?= BASE_URL ?>/index.php?page=appointments&action=detail&id=<?= $appointment['id'] ?>"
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