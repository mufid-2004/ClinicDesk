<?php
/*
  DoctorController - admin manages doctors, doctor edits own profile
Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';

class DoctorController {

    private $doctorModel;
    private $userModel;
    private $specModel;

    public function __construct() {
        $this->doctorModel = new DoctorModel();
        $this->userModel   = new UserModel();
        $this->specModel   = new SpecializationModel();
    }

    // show list of all doctors
    public function index() {
        Auth::requireRole('admin');

        $page      = (int)($_GET['p'] ?? 1);
        $total     = $this->doctorModel->countAll();
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
        $doctors   = $this->doctorModel->getAllPaginated($paginator->offset());
        $pageTitle = 'Manage Doctors';
        require_once __DIR__ . '/../views/doctors/index.php';
    }

    // show create doctor profile form
    public function create() {
        Auth::requireRole('admin');

        $userId = (int)($_GET['user_id'] ?? 0);
        $user   = $this->userModel->findById($userId);

        // make sure user exists and is a doctor
        if (!$user || $user['role'] !== 'doctor') {
            flashMessage('danger', 'Valid doctor user required.');
            redirect(BASE_URL . '/index.php?page=users&action=create');
        }

        $specializations = $this->specModel->getAll();
        $pageTitle       = 'Create Doctor Profile';
        require_once __DIR__ . '/../views/doctors/create.php';
    }

    // handle create doctor profile form submission
    public function create_post() {
        Auth::requireRole('admin');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=doctors');
        }

        $userId  = (int)($_POST['user_id'] ?? 0);
        $days    = $_POST['available_days'] ?? array();
        $daysStr = implode(',', array_filter($days));

        $this->doctorModel->create(array(
            'user_id'           => $userId,
            'specialization_id' => (int)$_POST['specialization_id'],
            'bio'               => trim($_POST['bio'] ?? ''),
            'consultation_fee'  => (float)($_POST['consultation_fee'] ?? 0),
            'available_days'    => $daysStr ? $daysStr : 'Sun,Mon,Tue,Wed,Thu',
        ));

        flashMessage('success', 'Doctor profile created successfully.');
        redirect(BASE_URL . '/index.php?page=doctors');
    }

    // show edit doctor form
    public function edit() {
        Auth::requireRole('admin');

        $id     = (int)($_GET['id'] ?? 0);
        $doctor = $this->doctorModel->findById($id);

        if (!$doctor) {
            flashMessage('danger', 'Doctor not found.');
            redirect(BASE_URL . '/index.php?page=doctors');
        }

        $specializations = $this->specModel->getAll();
        $pageTitle       = 'Edit Doctor';
        require_once __DIR__ . '/../views/doctors/edit.php';
    }

    // handle edit doctor form submission
    public function edit_post() {
        Auth::requireRole('admin');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=doctors');
        }

        $id      = (int)($_POST['id'] ?? 0);
        $days    = $_POST['available_days'] ?? array();
        $daysStr = implode(',', array_filter($days));

        $this->doctorModel->update($id, array(
            'specialization_id' => (int)$_POST['specialization_id'],
            'bio'               => trim($_POST['bio'] ?? ''),
            'consultation_fee'  => (float)($_POST['consultation_fee'] ?? 0),
            'available_days'    => $daysStr ? $daysStr : 'Sun,Mon,Tue,Wed,Thu',
        ));

        flashMessage('success', 'Doctor updated successfully.');
        redirect(BASE_URL . '/index.php?page=doctors');
    }

    // doctor views and edits their own profile
    public function profile() {
        Auth::requireRole('doctor');

        $user   = Auth::currentUser();
        $doctor = $this->doctorModel->findByUserId($user['id']);

        if (!$doctor) {
            flashMessage('danger', 'Doctor profile not found.');
            redirect(BASE_URL . '/index.php?page=dashboard');
        }

        $specializations = $this->specModel->getAll();
        $pageTitle       = 'My Profile';
        require_once __DIR__ . '/../views/doctors/profile.php';
    }

    // handle doctor profile update
    public function profile_post() {
        Auth::requireRole('doctor');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=doctors&action=profile');
        }

        $user   = Auth::currentUser();
        $doctor = $this->doctorModel->findByUserId($user['id']);

        if (!$doctor) {
            flashMessage('danger', 'Doctor profile not found.');
            redirect(BASE_URL . '/index.php?page=dashboard');
        }

        // update available days
        $days    = $_POST['available_days'] ?? array();
        $daysStr = implode(',', array_filter($days));

        // update the doctor record (keep same specialization and fee)
        $this->doctorModel->update($doctor['id'], array(
            'specialization_id' => $doctor['specialization_id'],
            'bio'               => trim($_POST['bio'] ?? ''),
            'consultation_fee'  => $doctor['consultation_fee'],
            'available_days'    => $daysStr ? $daysStr : 'Sun,Mon,Tue,Wed,Thu',
        ));

        // also update name and phone in users table
        $userModel = new UserModel();
        $userModel->update($user['id'], array(
            'name'   => trim($_POST['name'] ?? $user['name']),
            'phone'  => trim($_POST['phone'] ?? ''),
            'avatar' => $doctor['avatar'],
        ));

        flashMessage('success', 'Profile updated successfully.');
        redirect(BASE_URL . '/index.php?page=doctors&action=profile');
    }
}