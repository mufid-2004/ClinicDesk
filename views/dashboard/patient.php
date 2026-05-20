<?php
/*
  Patient dashboard view
Mufid Shehada  120220424
 */
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Patient Dashboard</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <!-- active appointments count -->
            <div class="row">
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= count($activeAppointments) ?></h3>
                            <p>Active Appointments</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=appointments"
                           class="small-box-footer">
                            View All <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>
                                <i class="fas fa-calendar-plus fa-2x"></i>
                            </h3>
                            <p>Book New Appointment</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=appointments&action=book"
                           class="small-box-footer">
                            Book Now <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>
                                <i class="fas fa-file-medical fa-2x"></i>
                            </h3>
                            <p>My Prescriptions</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-prescription-bottle"></i>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=prescriptions"
                           class="small-box-footer">
                            View <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- list of active appointments -->
            <?php if (!empty($activeAppointments)): ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">My Pending Appointments</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($activeAppointments as $appt): ?>
                            <tr>
                                <td><?= sanitize($appt['doctor_name']) ?></td>
                                <td><?= formatDate($appt['appt_date']) ?></td>
                                <td><?= formatTime($appt['appt_time']) ?></td>
                                <td>
                                    <span class="badge badge-warning">
                                        <?= sanitize($appt['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>