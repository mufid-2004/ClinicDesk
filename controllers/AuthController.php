<?php
/*
 AuthController - handles login and logout
Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/UserModel.php';

class AuthController {

    // user model to search for users in database
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // show the login form (GET request)
    public function login() {
        // if already logged in go to dashboard
        if (Auth::check()) {
            redirect(BASE_URL . '/index.php?page=dashboard');
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    // handle login form submission (POST request)
    public function login_post() {
        // step 1: check CSRF token first
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request. Please try again.');
            redirect(BASE_URL . '/index.php?page=auth&action=login');
        }

        // step 2: get and clean the email
        $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        // step 3: look for the user in database
        $user = $this->userModel->findByEmail($email);

        // always show same error so attacker cannot tell which field is wrong
        if (!$user) {
            flashMessage('danger', 'Invalid credentials.');
            redirect(BASE_URL . '/index.php?page=auth&action=login');
        }

        // step 4: check if account is active
        if ((int)$user['is_active'] !== 1) {
            flashMessage('warning', 'Account suspended. Contact admin.');
            redirect(BASE_URL . '/index.php?page=auth&action=login');
        }

        // step 5: check the password using bcrypt
        if (!password_verify($password, $user['password'])) {
            flashMessage('danger', 'Invalid credentials.');
            redirect(BASE_URL . '/index.php?page=auth&action=login');
        }

        // step 6: everything is ok, log the user in
        // also store first_login flag in session
        Auth::login($user);

        // if first login, force password change
        if ((int)$user['first_login'] === 1) {
            redirect(BASE_URL . '/index.php?page=auth&action=change_password');
        }

        redirect(BASE_URL . '/index.php?page=dashboard');
    }

    // handle logout (POST request)
    // logout must be POST not GET to prevent CSRF attacks
    public function logout() {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            redirect(BASE_URL . '/index.php?page=dashboard');
        }
        Auth::logout();
    }
    // show change password form
    public function change_password() {
        // must be logged in
        if (!Auth::check()) {
            redirect(BASE_URL . '/index.php?page=auth&action=login');
        }
        $pageTitle = 'Change Password';
        require_once __DIR__ . '/../views/auth/change_password.php';
    }

    // handle change password form submission
    public function change_password_post() {
        // must be logged in
        if (!Auth::check()) {
            redirect(BASE_URL . '/index.php?page=auth&action=login');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=auth&action=change_password');
        }

        $user           = Auth::currentUser();
        $currentPass    = $_POST['current_password']  ?? '';
        $newPass        = $_POST['new_password']       ?? '';
        $confirmPass    = $_POST['confirm_password']   ?? '';

        // get full user from database to check current password
        $userModel  = new UserModel();
        $fullUser   = $userModel->findById($user['id']);

        // verify current password is correct
        if (!password_verify($currentPass, $fullUser['password'])) {
            flashMessage('danger', 'Current password is incorrect.');
            redirect(BASE_URL . '/index.php?page=auth&action=change_password');
        }

        // validate new password
        $v = new Validator();
        $v->required('New password', $newPass);
        $v->minLength('New password', $newPass, 8);

        if (!$v->passes()) {
            flashMessage('danger', $v->firstError());
            redirect(BASE_URL . '/index.php?page=auth&action=change_password');
        }

        // check new password has at least one number and one letter
        if (!preg_match('/[0-9]/', $newPass) || !preg_match('/[a-zA-Z]/', $newPass)) {
            flashMessage('danger', 'New password must contain letters and numbers.');
            redirect(BASE_URL . '/index.php?page=auth&action=change_password');
        }

        // check passwords match
        if ($newPass !== $confirmPass) {
            flashMessage('danger', 'New passwords do not match.');
            redirect(BASE_URL . '/index.php?page=auth&action=change_password');
        }

        // hash and save new password
        $hash = password_hash($newPass, PASSWORD_BCRYPT);
        $userModel->updatePassword($user['id'], $hash);

        // set first_login to 0 so they are not asked again
        $userModel->setFirstLoginDone($user['id']);

        // update session
        $_SESSION['user']['first_login'] = 0;

        flashMessage('success', 'Password changed successfully. Welcome!');
        redirect(BASE_URL . '/index.php?page=dashboard');
    }
}