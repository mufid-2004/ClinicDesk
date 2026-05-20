<?php
/*
  CSRF Protection class
 Generates and validates tokens to protect forms from cross-site attacks
Mufid Shehada  120220424
 */

class CSRF {

    // generate a random token and save it in the session
    // if token already exists, return the existing one
    public static function generateToken() {
        if (empty($_SESSION['csrf_token'])) {
            // create a random 64 character hex string
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // check if the token from the form matches the one in session
    public static function validateToken($token) {
        // if no token in session, return false
        if (empty($_SESSION['csrf_token'])) {
            return false;
        }

        // use hash_equals to prevent timing attacks
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}