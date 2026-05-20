<?php
/*
 403 error page - shown when user does not have permission
 Mufid Shehada  120220424
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>403 Forbidden | <?= APP_NAME ?></title>
</head>
<body style="text-align:center; padding:80px; font-family:sans-serif;">
    <h1 style="color:#e74c3c;">403 — Access Denied</h1>
    <p>You do not have permission to view this page.</p>
    <a href="<?= BASE_URL ?>/index.php">Go Home</a>
</body>
</html>