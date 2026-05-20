<?php
/*
 Alerts partial - shows flash messages
 Mufid Shehada  120220424
 */

if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
?>
    <div class="alert alert-<?= sanitize($flash['type']) ?>
                alert-dismissible fade show" role="alert">
        <?= sanitize($flash['message']) ?>
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
<?php
}
?>