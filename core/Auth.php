<?php
/*
  Auth class - handles login, logout, and role checking
Mufid Shehada  120220424
 */

class Auth {

    // save user info in session after successful login
    // also stores first_login flag to check if password change is needed
    public static function login($user) {
        // regenerate session ID to prevent session fixation attacks
        session_regenerate_id(true);

        // store user info in session
        $_SESSION['user'] = array(
            'id'          => $user['id'],
            'name'        => $user['name'],
            'role'        => $user['role'],
            'first_login' => isset($user['first_login']) ? $user['first_login'] : 0,
        );
    }

    // destroy session and redirect to login page
    public static function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?page=auth&action=login');
        exit;
    }

    // check if user is logged in
    public static function check() {
        return isset($_SESSION['user']);
    }

    // get the current logged in user array
    public static function currentUser() {
        if (isset($_SESSION['user'])) {
            return $_SESSION['user'];
        }
        return null;
    }

    // get the role of the current user
    public static function role() {
        if (isset($_SESSION['user']['role'])) {
            return $_SESSION['user']['role'];
        }
        return '';
    }

    // make sure user is logged in and has the right role
    // redirect to login or 403 page if not allowed
    public static function requireRole() {
        // get all roles passed as arguments
        $roles = func_get_args();

        // if not logged in go to login page
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/index.php?page=auth&action=login');
            exit;
        }

        // if role not allowed show 403 page
        if (!in_array(self::role(), $roles)) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }

    // check if user needs to change password on first login
    public static function checkFirstLogin() {
        $user = self::currentUser();
        if ($user && isset($user['first_login']) && $user['first_login'] == 1) {
            header('Location: ' . BASE_URL . '/index.php?page=auth&action=change_password');
            exit;
        }
    }
}