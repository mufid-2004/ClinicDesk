<?php
/*
 ClinicDesk - Application Configuration
Mufid Shehada  120220424
 */

// turn off error display for users
ini_set('display_errors', 0);
error_reporting(E_ALL);

// application name shown in the browser title
define('APP_NAME', 'ClinicDesk');

// base URL - change this if your folder name is different
define('BASE_URL', 'http://localhost/clinicdesk');

// how many rows to show per page in tables
define('ITEMS_PER_PAGE', 10);

// max upload size for avatar images = 1MB
define('MAX_AVATAR_SIZE', 1048576);

// max upload size for prescription PDFs = 3MB
define('MAX_PRESCRIPTION_SIZE', 3145728);