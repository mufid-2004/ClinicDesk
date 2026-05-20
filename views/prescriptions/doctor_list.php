<?php
/*
  Doctor prescriptions list - prescriptions the doctor has issued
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
            <h1 class="m-0">Prescriptions I Issued</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Date</th>
                                <th>Diagnosis</th>
                                <th>Medications</th>
                                <th>File</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($prescriptions)): ?>
                            <tr>
                                <td colspan="6" class="text-center">
                                    No prescriptions found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($prescriptions as $p): ?>
                            <tr>
                                <td><?= sanitize($p['id']) ?></td>
                                <td><?= sanitize($p['patient_name']) ?></td>
                                <td><?= formatDate($p['appt_date']) ?></td>
                                <td>
                                    <?php
                                    $diag = $p['diagnosis'];
                                    if (strlen($diag) > 40) {
                                        $diag = substr($diag, 0, 40) . '...';
                                    }
                                    echo sanitize($diag);
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $meds = $p['medications'];
                                    if (strlen($meds) > 40) {
                                        $meds = substr($meds, 0, 40) . '...';
                                    }
                                    echo sanitize($meds);
                                    ?>
                                </td>
                                <td>
                                    <?php if ($p['file_path']): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted">No file</span>
                                    <?php endif; ?>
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