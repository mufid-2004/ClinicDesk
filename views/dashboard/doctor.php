<?php
/*
 Doctor dashboard view
 Mufid Shehada  120220424
 */
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Doctor Dashboard</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <!-- today appointments card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-day mr-2"></i>
                        Today's Appointments
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($todayAppointments)): ?>
                            <tr>
                                <td colspan="5" class="text-center">
                                    No appointments today.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($todayAppointments as $appt): ?>
                            <tr>
                                <td><?= sanitize($appt['patient_name']) ?></td>
                                <td><?= formatTime($appt['appt_time']) ?></td>
                                <td><?= sanitize($appt['reason'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    if ($appt['status'] === 'pending') {
                                        $color = 'warning';
                                    } elseif ($appt['status'] === 'confirmed') {
                                        $color = 'info';
                                    } elseif ($appt['status'] === 'completed') {
                                        $color = 'success';
                                    } else {
                                        $color = 'danger';
                                    }
                                    ?>
                                    <span class="badge badge-<?= $color ?>">
                                        <?= sanitize($appt['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/index.php?page=appointments&action=detail&id=<?= $appt['id'] ?>"
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>