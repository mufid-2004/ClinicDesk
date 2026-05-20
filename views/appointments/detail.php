<?php
/*
 Appointment detail page - all roles
Mufid Shehada  120220424
 */
Auth::requireRole('admin', 'doctor', 'patient');
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Appointment Detail</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Appointment #<?= sanitize($appointment['id']) ?>
                    </h3>
                </div>
                <div class="card-body">

                    <dl class="row">
                        <dt class="col-sm-3">Patient</dt>
                        <dd class="col-sm-9">
                            <?= sanitize($appointment['patient_name']) ?>
                        </dd>

                        <dt class="col-sm-3">Doctor</dt>
                        <dd class="col-sm-9">
                            <?= sanitize($appointment['doctor_name']) ?>
                            (<?= sanitize($appointment['specialization_name']) ?>)
                        </dd>

                        <dt class="col-sm-3">Date</dt>
                        <dd class="col-sm-9">
                            <?= formatDate($appointment['appt_date']) ?>
                        </dd>

                        <dt class="col-sm-3">Time</dt>
                        <dd class="col-sm-9">
                            <?= formatTime($appointment['appt_time']) ?>
                        </dd>

                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <?php
                            if ($appointment['status'] === 'pending') {
                                $badgeColor = 'warning';
                            } elseif ($appointment['status'] === 'confirmed') {
                                $badgeColor = 'info';
                            } elseif ($appointment['status'] === 'completed') {
                                $badgeColor = 'success';
                            } else {
                                $badgeColor = 'danger';
                            }
                            ?>
                            <span class="badge badge-<?= $badgeColor ?>">
                                <?= ucfirst(sanitize($appointment['status'])) ?>
                            </span>
                        </dd>

                        <dt class="col-sm-3">Reason</dt>
                        <dd class="col-sm-9">
                            <?= sanitize($appointment['reason'] ?? '-') ?>
                        </dd>

                        <?php if ($appointment['doctor_notes']): ?>
                        <dt class="col-sm-3">Doctor Notes</dt>
                        <dd class="col-sm-9">
                            <?= sanitize($appointment['doctor_notes']) ?>
                        </dd>
                        <?php endif; ?>
                    </dl>

                    <!-- doctor or admin can update status -->
                    <?php if (in_array(Auth::role(), array('admin','doctor'))
                        && $appointment['status'] !== 'cancelled'
                        && $appointment['status'] !== 'completed'): ?>
                    <hr>
                    <h5>Update Status</h5>
                    <form method="POST"
                          action="<?= BASE_URL ?>/index.php?page=appointments&action=update_status">
                        <input type="hidden" name="csrf_token"
                               value="<?= CSRF::generateToken() ?>">
                        <input type="hidden" name="id"
                               value="<?= $appointment['id'] ?>">

                        <div class="form-group">
                            <select name="status" class="form-control w-auto">
                                <?php if ($appointment['status'] === 'pending'): ?>
                                <option value="confirmed">Confirm</option>
                                <option value="cancelled">Cancel</option>
                                <?php elseif ($appointment['status'] === 'confirmed'): ?>
                                <option value="completed">Complete</option>
                                <option value="cancelled">Cancel</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Doctor Notes (optional)</label>
                            <textarea name="doctor_notes"
                                      class="form-control"
                                      rows="2"></textarea>
                        </div>

                        <button type="submit" class="btn btn-warning">
                            Update Status
                        </button>
                    </form>
                    <?php endif; ?>

                    <!-- prescription section -->
                    <?php if ($appointment['status'] === 'completed'): ?>
                    <hr>
                    <?php if ($prescription): ?>
                        <h5>Prescription</h5>
                        <p>
                            <strong>Diagnosis:</strong>
                            <?= sanitize($prescription['diagnosis']) ?>
                        </p>
                        <p>
                            <strong>Medications:</strong>
                            <?= sanitize($prescription['medications']) ?>
                        </p>
                        <?php if ($prescription['notes']): ?>
                        <p>
                            <strong>Notes:</strong>
                            <?= sanitize($prescription['notes']) ?>
                        </p>
                        <?php endif; ?>

                        <?php if ($prescription['file_path']): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=prescriptions&action=download&id=<?= $appointment['id'] ?>"
                           class="btn btn-success">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                        <?php endif; ?>

                    <?php else: ?>
                        <?php if (Auth::role() === 'doctor'): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=prescriptions&action=add&appointment_id=<?= $appointment['id'] ?>"
                           class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Prescription
                        </a>
                        <?php else: ?>
                        <p class="text-muted">No prescription added yet.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php endif; ?>

                </div>
                <!-- audit log section - shows all status changes -->
                    <?php
                    require_once __DIR__ . '/../../models/AppointmentLogModel.php';
                    $logModel = new AppointmentLogModel();
                    $logs     = $logModel->getByAppointment($appointment['id']);
                    ?>
                    <?php if (!empty($logs)): ?>
                    <hr>
                    <h5><i class="fas fa-history mr-2"></i>Status History</h5>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Changed By</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Note</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= sanitize($log['changed_by_name']) ?></td>
                                <td>
                                    <span class="badge badge-secondary">
                                        <?= sanitize($log['old_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-primary">
                                        <?= sanitize($log['new_status']) ?>
                                    </span>
                                </td>
                                <td><?= sanitize($log['note'] ?? '-') ?></td>
                                <td><?= sanitize($log['changed_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                <div class="card-footer">
                    <a href="<?= BASE_URL ?>/index.php?page=appointments"
                       class="btn btn-default">
                        Back to List
                    </a>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>