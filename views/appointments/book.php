<?php
/*
 Book appointment form - patient only
 Mufid Shehada  120220424
 */
Auth::requireRole('patient');
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Book Appointment</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">New Appointment</h3>
                </div>

                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?page=appointments&action=book">
                    <input type="hidden" name="csrf_token"
                           value="<?= CSRF::generateToken() ?>">

                    <div class="card-body">

                        <div class="form-group">
                            <label>Select Doctor</label>
                            <select name="doctor_id"
                                    id="doctorSelect"
                                    class="form-control" required>
                                <option value="">-- Choose a Doctor --</option>
                                <?php foreach ($doctors as $doc): ?>
                                <option value="<?= $doc['id'] ?>"
                                        data-days="<?= sanitize($doc['available_days']) ?>">
                                    <?= sanitize($doc['name']) ?>
                                    (<?= sanitize($doc['specialization_name']) ?>)
                                    - $<?= number_format($doc['consultation_fee'], 2) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <!-- shows available days when doctor is selected -->
                            <small id="availableDays" class="text-info mt-1 d-block"></small>
                        </div>

                        <div class="form-group">
                            <label>Preferred Date</label>
                            <input type="date" name="appt_date"
                                   class="form-control"
                                   min="<?= date('Y-m-d') ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Time Slot</label>
                            <select name="appt_time" class="form-control" required>
                                <option value="">-- Choose Time --</option>
                                <?php
                                // generate time slots from 9am to 4pm every 30 minutes
                                $start = strtotime('09:00');
                                $end   = strtotime('16:00');
                                for ($t = $start; $t <= $end; $t += 1800):
                                    $val   = date('H:i:s', $t);
                                    $label = date('h:i A', $t);
                                ?>
                                <option value="<?= $val ?>">
                                    <?= $label ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Reason for Visit</label>
                            <input type="text" name="reason"
                                   class="form-control"
                                   maxlength="255"
                                   placeholder="Brief description of your concern">
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Book Appointment
                        </button>
                        <a href="<?= BASE_URL ?>/index.php?page=appointments"
                           class="btn btn-default ml-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>

<!-- show available days when doctor is selected -->
<script>
document.getElementById('doctorSelect').addEventListener('change', function() {
    var selected = this.options[this.selectedIndex];
    var days     = selected.getAttribute('data-days');
    var info     = document.getElementById('availableDays');
    if (days) {
        info.textContent = 'Available days: ' + days;
    } else {
        info.textContent = '';
    }
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>