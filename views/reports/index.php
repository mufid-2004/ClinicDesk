<?php
/*
 Reports page - admin only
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
            <h1 class="m-0">Appointment Reports</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <!-- filter form -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Filter Report</h3>
                </div>
                <form method="GET" action="<?= BASE_URL ?>/index.php">
                    <input type="hidden" name="page" value="reports">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Start Date <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date"
                                           class="form-control"
                                           value="<?= sanitize($_GET['start_date'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>End Date <span class="text-danger">*</span></label>
                                    <input type="date" name="end_date"
                                           class="form-control"
                                           value="<?= sanitize($_GET['end_date'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Doctor</label>
                                    <select name="doctor_id" class="form-control">
                                        <option value="">All Doctors</option>
                                        <?php foreach ($doctors as $doc): ?>
                                        <option value="<?= $doc['id'] ?>"
                                            <?php if (($_GET['doctor_id'] ?? '') == $doc['id']) echo 'selected'; ?>>
                                            <?= sanitize($doc['name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <?php
                                        $statuses = array(
                                            'pending','confirmed',
                                            'completed','cancelled'
                                        );
                                        foreach ($statuses as $s):
                                        ?>
                                        <option value="<?= $s ?>"
                                            <?php if (($_GET['status'] ?? '') === $s) echo 'selected'; ?>>
                                            <?= ucfirst($s) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Generate Report
                        </button>

                        <!-- export button only shown when results exist -->
                        <?php if (!empty($results)): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=reports&start_date=<?= sanitize($_GET['start_date'] ?? '') ?>&end_date=<?= sanitize($_GET['end_date'] ?? '') ?>&doctor_id=<?= sanitize($_GET['doctor_id'] ?? '') ?>&status=<?= sanitize($_GET['status'] ?? '') ?>&export=csv"
                           class="btn btn-success ml-2">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- results table -->
            <?php if (!empty($results)): ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Results — <?= count($results) ?> appointment(s) found
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($results as $row): ?>
                            <?php
                            if ($row['status'] === 'pending') {
                                $badgeColor = 'warning';
                            } elseif ($row['status'] === 'confirmed') {
                                $badgeColor = 'info';
                            } elseif ($row['status'] === 'completed') {
                                $badgeColor = 'success';
                            } else {
                                $badgeColor = 'danger';
                            }
                            ?>
                            <tr>
                                <td><?= sanitize($row['id']) ?></td>
                                <td><?= sanitize($row['patient_name']) ?></td>
                                <td><?= sanitize($row['doctor_name']) ?></td>
                                <td><?= sanitize($row['specialization_name']) ?></td>
                                <td><?= formatDate($row['appt_date']) ?></td>
                                <td><?= formatTime($row['appt_time']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $badgeColor ?>">
                                        <?= ucfirst(sanitize($row['status'])) ?>
                                    </span>
                                </td>
                                <td><?= sanitize($row['reason'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- summary footer -->
                <div class="card-footer">
                    <strong>Summary:</strong>
                    <?php foreach ($summary as $status => $count): ?>
                        <?php
                        if ($status === 'pending') {
                            $bc = 'warning';
                        } elseif ($status === 'confirmed') {
                            $bc = 'info';
                        } elseif ($status === 'completed') {
                            $bc = 'success';
                        } else {
                            $bc = 'danger';
                        }
                        ?>
                        <span class="badge badge-<?= $bc ?> ml-2">
                            <?= ucfirst(sanitize($status)) ?>: <?= $count ?>
                        </span>
                    <?php endforeach; ?>
                    <span class="ml-3">
                        <strong>Total: <?= count($results) ?></strong>
                    </span>
                </div>
            </div>

            <?php elseif (isset($_GET['start_date'])): ?>
            <div class="alert alert-info">
                No appointments found for the selected filters.
            </div>
            <?php endif; ?>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>