<?php
/*
  UserController - admin manages users here
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/UserModel.php';

class UserController {

    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // show list of all users with pagination and role filter
    public function index() {
        Auth::requireRole('admin');

        $page = (int)($_GET['p'] ?? 1);
        $role = $_GET['role'] ?? '';

        // count total users for pagination
        $totalUsers = $this->userModel->countAll($role);
        $paginator  = new Paginator($totalUsers, ITEMS_PER_PAGE, $page);

        // get users for current page
        $users     = $this->userModel->getAllPaginated($paginator->offset(), $role);
        $pageTitle = 'Manage Users';
        require_once __DIR__ . '/../views/users/index.php';
    }

    // show create user form
    public function create() {
        Auth::requireRole('admin');
        $pageTitle = 'Create User';
        require_once __DIR__ . '/../views/users/create.php';
    }

    // handle create user form submission
    public function create_post() {
        Auth::requireRole('admin');

        // check CSRF token
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=users&action=create');
        }

        // get form values
        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';
        $role     = $_POST['role']          ?? 'patient';
        $phone    = trim($_POST['phone']    ?? '');

        // validate all fields
        $v = new Validator();
        $v->required('Name', $name);
        $v->maxLength('Name', $name, 120);
        $v->required('Email', $email);
        $v->email('Email', $email);
        $v->required('Password', $password);
        $v->minLength('Password', $password, 6);
        $v->validRole('Role', $role);

        if ($phone) {
            $v->maxLength('Phone', $phone, 20);
        }

        if (!$v->passes()) {
            flashMessage('danger', $v->firstError());
            redirect(BASE_URL . '/index.php?page=users&action=create');
        }

        // check email is not already registered
        $existing = $this->userModel->findByEmail($email);
        if ($existing) {
            flashMessage('danger', 'This email is already registered.');
            redirect(BASE_URL . '/index.php?page=users&action=create');
        }

        // hash the password before saving
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $userId = $this->userModel->create(array(
            'name'     => $name,
            'email'    => $email,
            'password' => $hash,
            'role'     => $role,
            'phone'    => $phone,
        ));

        // if role is doctor redirect to create doctor profile
        if ($role === 'doctor' && $userId) {
            redirect(BASE_URL . '/index.php?page=doctors&action=create&user_id=' . $userId);
        }

        flashMessage('success', 'User created successfully.');
        redirect(BASE_URL . '/index.php?page=users');
    }

    // show edit user form
    public function edit() {
        Auth::requireRole('admin');

        $id   = (int)($_GET['id'] ?? 0);
        $user = $this->userModel->findById($id);

        if (!$user) {
            flashMessage('danger', 'User not found.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        $pageTitle = 'Edit User';
        require_once __DIR__ . '/../views/users/edit.php';
    }

    // handle edit user form submission
    public function edit_post() {
        Auth::requireRole('admin');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        $id   = (int)($_POST['id'] ?? 0);
        $user = $this->userModel->findById($id);

        if (!$user) {
            flashMessage('danger', 'User not found.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        // validate name
        $name  = trim($_POST['name']  ?? '');
        $phone = trim($_POST['phone'] ?? '');

        $v = new Validator();
        $v->required('Name', $name);
        $v->maxLength('Name', $name, 120);

        if (!$v->passes()) {
            flashMessage('danger', $v->firstError());
            redirect(BASE_URL . '/index.php?page=users&action=edit&id=' . $id);
        }

        $this->userModel->update($id, array(
            'name'   => $name,
            'phone'  => $phone,
            'avatar' => $user['avatar'],
        ));

        flashMessage('success', 'User updated successfully.');
        redirect(BASE_URL . '/index.php?page=users');
    }

    // toggle user active or inactive status
    public function toggle_active_post() {
        Auth::requireRole('admin');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        $id          = (int)($_POST['id'] ?? 0);
        $currentUser = Auth::currentUser();

        // admin cannot deactivate their own account
        if ($id === (int)$currentUser['id']) {
            flashMessage('danger', 'You cannot deactivate your own account.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        $this->userModel->toggleActive($id);
        flashMessage('success', 'User status updated.');
        redirect(BASE_URL . '/index.php?page=users');
    }
    // handle delete user
    public function delete_post() {
        Auth::requireRole('admin');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        $id          = (int)($_POST['id'] ?? 0);
        $currentUser = Auth::currentUser();

        // admin cannot delete their own account
        if ($id === (int)$currentUser['id']) {
            flashMessage('danger', 'You cannot delete your own account.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        // check if user has appointments
        if ($this->userModel->hasAppointments($id)) {
            flashMessage('danger', 'Cannot delete user with existing appointments.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        $user = $this->userModel->findById($id);
        if (!$user) {
            flashMessage('danger', 'User not found.');
            redirect(BASE_URL . '/index.php?page=users');
        }

        $this->userModel->delete($id);
        flashMessage('success', 'User deleted successfully.');
        redirect(BASE_URL . '/index.php?page=users');
    }
}