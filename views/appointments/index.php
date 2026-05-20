<?php
/*
  Appointments list - all roles see this page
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
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Appointments</h1>
                </div>
                <?php if (Auth::role() === 'patient'): ?>
                <div class="col-sm-6 text-right">
                    <a href="<?= BASE_URL ?>/index.php?page=appointments&action=book"
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i> Book Appointment
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <!-- filter bar -->
            <div class="card">
                <div class="card-header">
                    <form method="GET"
                          action="<?= BASE_URL ?>/index.php"
                          class="form-inline flex-wrap">
                        <input type="hidden" name="page" value="appointments">

                        <select name="status" class="form-control mr-2 mb-2">
                            <option value="">All Statuses</option>
                            <?php
                            $statuses = array('pending','confirmed','completed','cancelled');
                            foreach ($statuses as $s):
                            ?>
                            <option value="<?= $s ?>"
                                <?php if (($_GET['status'] ?? '') === $s) echo 'selected'; ?>>
                                <?= ucfirst($s) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>

                        <?php if (Auth::role() === 'admin'): ?>
                        <select name="doctor_id" class="form-control mr-2 mb-2">
                            <option value="">All Doctors</option>
                            <?php foreach ($doctors as $doc): ?>
                            <option value="<?= $doc['id'] ?>"
                                <?php if (($_GET['doctor_id'] ?? '') == $doc['id']) echo 'selected'; ?>>
                                <?= sanitize($doc['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php endif; ?>

                        <input type="date" name="start_date"
                               class="form-control mr-2 mb-2"
                               value="<?= sanitize($_GET['start_date'] ?? '') ?>">

                        <input type="date" name="end_date"
                               class="form-control mr-2 mb-2"
                               value="<?= sanitize($_GET['end_date'] ?? '') ?>">

                        <button type="submit" class="btn btn-default mb-2">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="<?= BASE_URL ?>/index.php?page=appointments"
                           class="btn btn-secondary mb-2 ml-2">
                            Clear
                        </a>
                    </form>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <?php if (Auth::role() !== 'doctor'): ?>
                                <th>Doctor</th>
                                <?php endif; ?>
                                <?php if (Auth::role() !== 'patient'): ?>
                                <th>Patient</th>
                                <?php endif; ?>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($appointments)): ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    No appointments found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($appointments as $appt): ?>
                            <?php
                            if ($appt['status'] === 'pending') {
                                $badgeColor = 'warning';
                            } elseif ($appt['status'] === 'confirmed') {
                                $badgeColor = 'info';
                            } elseif ($appt['status'] === 'completed') {
                                $badgeColor = 'success';
                            } else {
                                $badgeColor = 'danger';
                            }
                            ?>
                            <tr>
                                <td><?= sanitize($appt['id']) ?></td>
                                <?php if (Auth::role() !== 'doctor'): ?>
                                <td><?= sanitize($appt['doctor_name'] ?? '-') ?></td>
                                <?php endif; ?>
                                <?php if (Auth::role() !== 'patient'): ?>
                                <td><?= sanitize($appt['patient_name'] ?? '-') ?></td>
                                <?php endif; ?>
                                <td><?= formatDate($appt['appt_date']) ?></td>
                                <td><?= formatTime($appt['appt_time']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $badgeColor ?>">
                                        <?= ucfirst(sanitize($appt['status'])) ?>
                                    </span>
                                </td>
                                <td><?= sanitize($appt['reason'] ?? '-') ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/index.php?page=appointments&action=detail&id=<?= $appt['id'] ?>"
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <?php if (Auth::role() === 'patient' && $appt['status'] === 'pending'): ?>
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/index.php?page=appointments&action=cancel"
                                          style="display:inline;">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= CSRF::generateToken() ?>">
                                        <input type="hidden" name="id"
                                               value="<?= $appt['id'] ?>">
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Cancel this appointment?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- pagination -->
                <?php if ($paginator->totalPages() > 1): ?>
                <div class="card-footer">
                    <ul class="pagination pagination-sm m-0 float-right">
                        <?php if ($paginator->hasPrev()): ?>
                        <li class="page-item">
                            <a class="page-link"
                               href="?page=appointments&p=<?= $paginator->currentPage() - 1 ?>">
                                &laquo;
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
                        <li class="page-item <?= $i === $paginator->currentPage() ? 'active' : '' ?>">
                            <a class="page-link" href="?page=appointments&p=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                        <?php endfor; ?>

                        <?php if ($paginator->hasNext()): ?>
                        <li class="page-item">
                            <a class="page-link"
                               href="?page=appointments&p=<?= $paginator->currentPage() + 1 ?>">
                                &raquo;
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>