<?php
/*
 Validator class - validates form input on the server side
Mufid Shehada  120220424
 */

class Validator {

    // array to store error messages
    private $errors = array();

    // check that a field is not empty
    public function required($field, $value) {
        if (trim($value) === '') {
            $this->errors[] = $field . ' is required.';
        }
    }

    // check that a field does not exceed max length
    public function maxLength($field, $value, $max) {
        if (strlen(trim($value)) > $max) {
            $this->errors[] = $field . ' must not exceed ' . $max . ' characters.';
        }
    }

    // check that a field meets minimum length
    public function minLength($field, $value, $min) {
        if (strlen(trim($value)) < $min) {
            $this->errors[] = $field . ' must be at least ' . $min . ' characters.';
        }
    }

    // check that email is valid
    public function email($field, $value) {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = $field . ' must be a valid email address.';
        }
    }

    // check that date is not in the past
    public function notPastDate($field, $value) {
        if ($value < date('Y-m-d')) {
            $this->errors[] = $field . ' cannot be in the past.';
        }
    }

    // check that the date format is correct
    public function validDate($field, $value) {
        $d = DateTime::createFromFormat('Y-m-d', $value);
        if (!$d || $d->format('Y-m-d') !== $value) {
            $this->errors[] = $field . ' is not a valid date.';
        }
    }

    // check that time is between 9am and 4pm
    public function validTimeSlot($field, $value) {
        $start   = strtotime('09:00:00');
        $end     = strtotime('16:00:00');
        $entered = strtotime($value);
        if ($entered === false || $entered < $start || $entered > $end) {
            $this->errors[] = $field . ' must be between 09:00 AM and 04:00 PM.';
        }
    }

    // check that the role is one of the allowed values
    public function validRole($field, $value) {
        $allowed = array('admin', 'doctor', 'patient');
        if (!in_array($value, $allowed)) {
            $this->errors[] = $field . ' is not a valid role.';
        }
    }

    // check that the file size does not exceed the limit
    public function fileSize($field, $size, $maxBytes) {
        if ($size > $maxBytes) {
            $mb = round($maxBytes / 1048576, 1);
            $this->errors[] = $field . ' must not exceed ' . $mb . 'MB.';
        }
    }

    // check that uploaded file is a real image using getimagesize
    public function validImage($field, $tmpPath) {
        $info = @getimagesize($tmpPath);
        if ($info === false) {
            $this->errors[] = $field . ' must be a valid image (JPEG or PNG).';
            return;
        }
        $allowed = array(IMAGETYPE_JPEG, IMAGETYPE_PNG);
        if (!in_array($info[2], $allowed)) {
            $this->errors[] = $field . ' must be JPEG or PNG only.';
        }
    }

    // check that uploaded file is a real PDF using finfo
    public function validPdf($field, $tmpPath) {
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);
        if ($mimeType !== 'application/pdf') {
            $this->errors[] = $field . ' must be a PDF file.';
        }
    }

    // check that value is a number
    public function numeric($field, $value) {
        if (!is_numeric($value)) {
            $this->errors[] = $field . ' must be a number.';
        }
    }

    // returns true if there are no errors
    public function passes() {
        return empty($this->errors);
    }

    // returns the first error message
    public function firstError() {
        if (!empty($this->errors)) {
            return $this->errors[0];
        }
        return '';
    }

    // returns all error messages as array
    public function allErrors() {
        return $this->errors;
    }
}