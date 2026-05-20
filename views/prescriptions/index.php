<?php
/*
Patient prescriptions list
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
            <h1 class="m-0">My Prescriptions</h1>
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
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Date</th>
                                <th>Diagnosis</th>
                                <th>Download</th>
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
                                <td><?= sanitize($p['doctor_name']) ?></td>
                                <td><?= sanitize($p['specialization_name']) ?></td>
                                <td><?= formatDate($p['appt_date']) ?></td>
                                <td>
                                    <?php
                                    // show only first 50 characters
                                    $diag = $p['diagnosis'];
                                    if (strlen($diag) > 50) {
                                        $diag = substr($diag, 0, 50) . '...';
                                    }
                                    echo sanitize($diag);
                                    ?>
                                </td>
                                <td>
                                    <?php if ($p['file_path']): ?>
                                    <a href="<?= BASE_URL ?>/index.php?page=prescriptions&action=download&id=<?= $p['appointment_id'] ?>"
                                       class="btn btn-sm btn-success">
                                        <i class="fas fa-download"></i> PDF
                                    </a>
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