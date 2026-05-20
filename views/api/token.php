<?php
/*
 API Token page - shows user their API token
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
            <h1 class="m-0">My API Token</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Your API Access Token</h3>
                </div>
                <div class="card-body">

                    <p class="text-muted">
                        Use this token to access the API.
                        Send it in the Authorization header as:
                        <code>Bearer YOUR_TOKEN</code>
                    </p>

                    <div class="form-group">
                        <label>Your Token</label>
                        <input type="text"
                               class="form-control"
                               value="<?= sanitize($fullUser['api_token']) ?>"
                               readonly>
                    </div>

                    <hr>

                    <h5>How to use the API</h5>
                    <p>Get your appointments:</p>
                    <code>
                        GET <?= BASE_URL ?>/index.php?page=api&action=appointments
                        <br>
                        Authorization: Bearer <?= sanitize($fullUser['api_token']) ?>
                    </code>

                    <p class="mt-3">Filter by status:</p>
                    <code>
                        GET <?= BASE_URL ?>/index.php?page=api&action=appointments&status=pending
                    </code>

                    <p class="mt-3">Filter by date:</p>
                    <code>
                        GET <?= BASE_URL ?>/index.php?page=api&action=appointments&date=2026-05-16
                    </code>

                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>