<?php
/*
  Admin dashboard view
 Mufid Shehada  120220424
 */
Auth::requireRole('admin');
require_once __DIR__ . '/../../core/Auth.php';
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Admin Dashboard</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <!-- stats boxes -->
            <div class="row">

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= $totalDoctors ?></h3>
                            <p>Total Doctors</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=doctors"
                           class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= $totalPatients ?></h3>
                            <p>Total Patients</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=users"
                           class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= $totalAdmins ?></h3>
                            <p>Total Admins</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=users"
                           class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- chart for last 14 days -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar mr-2"></i>
                                Appointments - Last 14 Days
                            </h3>
                        </div>
                        <div class="card-body">
                            <canvas id="appointmentsChart" height="80"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- chart.js from adminlte plugins -->
<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/chart.js/Chart.min.js"></script>
<script>
// build the chart using data from PHP
var ctx = document.getElementById('appointmentsChart').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $chartLabelsJson ?>,
        datasets: [{
            label: 'Appointments',
            data: <?= $chartDataJson ?>,
            backgroundColor: 'rgba(60,141,188,0.8)',
            borderColor: 'rgba(60,141,188,1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: { beginAtZero: true }
            }]
        }
    }
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>