<?php
/*
 Helper functions used throughout the project
 Mufid Shehada  120220424
 */

// redirect the user to another page
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// clean output to prevent XSS attacks
// always use this when printing user data
function sanitize($value) {
    if ($value === null) {
        return '';
    }
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// format a date from Y-m-d to readable format like 01 Jan 2026
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

// format a time from H:i:s to readable format like 09:00 AM
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

// save a flash message to show on the next page
// type can be: success, danger, warning, info
function flashMessage($type, $message) {
    $_SESSION['flash'] = array(
        'type'    => $type,
        'message' => $message
    );
}