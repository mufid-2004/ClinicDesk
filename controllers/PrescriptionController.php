<?php
/*
 PrescriptionController - doctor adds prescriptions, patient downloads them
Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/PrescriptionModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class PrescriptionController {

    private $prescriptionModel;
    private $appointmentModel;
    private $doctorModel;

    public function __construct() {
        $this->prescriptionModel = new PrescriptionModel();
        $this->appointmentModel  = new AppointmentModel();
        $this->doctorModel       = new DoctorModel();
    }

    // show add prescription form (doctor only)
    public function add() {
        Auth::requireRole('doctor');

        $user          = Auth::currentUser();
        $doctor        = $this->doctorModel->findByUserId($user['id']);
        $appointmentId = (int)($_GET['appointment_id'] ?? 0);
        $appointment   = $this->appointmentModel->findById($appointmentId);

        if (!$appointment) {
            flashMessage('danger', 'Appointment not found.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        // doctor can only add prescription for their own appointments
        if ($appointment['doctor_id'] != $doctor['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        // appointment must be completed first
        if ($appointment['status'] !== 'completed') {
            flashMessage('danger', 'Prescription can only be added to completed appointments.');
            redirect(BASE_URL . '/index.php?page=appointments&action=detail&id=' . $appointmentId);
        }

        // check if prescription already exists
        $existing = $this->prescriptionModel->findByAppointmentId($appointmentId);
        if ($existing) {
            flashMessage('warning', 'Prescription already exists for this appointment.');
            redirect(BASE_URL . '/index.php?page=appointments&action=detail&id=' . $appointmentId);
        }

        $pageTitle = 'Add Prescription';
        require_once __DIR__ . '/../views/prescriptions/add.php';
    }

    // handle add prescription form submission
    public function add_post() {
        Auth::requireRole('doctor');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        $user          = Auth::currentUser();
        $doctor        = $this->doctorModel->findByUserId($user['id']);
        $appointmentId = (int)($_POST['appointment_id'] ?? 0);
        $appointment   = $this->appointmentModel->findById($appointmentId);

        // verify ownership
        if (!$appointment || $appointment['doctor_id'] != $doctor['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        $diagnosis   = trim($_POST['diagnosis']   ?? '');
        $medications = trim($_POST['medications'] ?? '');
        $notes       = trim($_POST['notes']       ?? '');

        // validate required fields
        $v = new Validator();
        $v->required('Diagnosis', $diagnosis);
        $v->maxLength('Diagnosis', $diagnosis, 1000);
        $v->required('Medications', $medications);
        $v->maxLength('Medications', $medications, 1000);

        if ($notes) {
            $v->maxLength('Notes', $notes, 1000);
        }

        if (!$v->passes()) {
            flashMessage('danger', $v->firstError());
            redirect(BASE_URL . '/index.php?page=prescriptions&action=add&appointment_id=' . $appointmentId);
        }

        $filePath = null;

        // handle optional PDF file upload
        if (!empty($_FILES['prescription_file']['name'])) {
            $file      = $_FILES['prescription_file'];
            $uploadDir = __DIR__ . '/../public/uploads/prescriptions/';

            // validate file size and type
            $v2 = new Validator();
            $v2->fileSize('PDF file', $file['size'], MAX_PRESCRIPTION_SIZE);
            $v2->validPdf('PDF file', $file['tmp_name']);

            if (!$v2->passes()) {
                flashMessage('danger', $v2->firstError());
                redirect(BASE_URL . '/index.php?page=prescriptions&action=add&appointment_id=' . $appointmentId);
            }

            // use random filename to prevent guessing
            $filename = 'presc_' . $appointmentId . '_' . bin2hex(random_bytes(8)) . '.pdf';
            move_uploaded_file($file['tmp_name'], $uploadDir . $filename);
            $filePath = $filename;
        }

        // save prescription to database
        $this->prescriptionModel->create(array(
            'appointment_id' => $appointmentId,
            'diagnosis'      => $diagnosis,
            'medications'    => $medications,
            'notes'          => $notes,
            'file_path'      => $filePath,
        ));

        flashMessage('success', 'Prescription added successfully.');
        redirect(BASE_URL . '/index.php?page=appointments&action=detail&id=' . $appointmentId);
    }

    // list prescriptions based on role
    public function index() {
        Auth::requireRole('patient', 'doctor');

        $user = Auth::currentUser();
        $role = Auth::role();

        if ($role === 'patient') {
            // patient sees their own prescriptions
            $prescriptions = $this->prescriptionModel->getByPatient($user['id']);
            $pageTitle     = 'My Prescriptions';
            require_once __DIR__ . '/../views/prescriptions/index.php';
        } else {
            // doctor sees prescriptions they issued
            $doctor = $this->doctorModel->findByUserId($user['id']);
            if (!$doctor) {
                flashMessage('danger', 'Doctor profile not found.');
                redirect(BASE_URL . '/index.php?page=dashboard');
            }
            $prescriptions = $this->prescriptionModel->getByDoctor($doctor['id']);
            $pageTitle     = 'Prescriptions I Issued';
            require_once __DIR__ . '/../views/prescriptions/doctor_list.php';
        }
    }

    // securely download a prescription PDF file
    public function download() {
        Auth::requireRole('admin', 'doctor', 'patient');

        $appointmentId = (int)($_GET['id'] ?? 0);
        $appointment   = $this->appointmentModel->findById($appointmentId);
        $user          = Auth::currentUser();
        $role          = Auth::role();

        if (!$appointment) {
            flashMessage('danger', 'Appointment not found.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        // patient can only download their own prescription
        if ($role === 'patient' && $appointment['patient_id'] != $user['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        // doctor can only download from their own appointments
        if ($role === 'doctor') {
            $doctor = $this->doctorModel->findByUserId($user['id']);
            if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                require_once __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }

        $prescription = $this->prescriptionModel->findByAppointmentId($appointmentId);

        if (!$prescription || !$prescription['file_path']) {
            flashMessage('danger', 'No file available for this prescription.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        $filePath = __DIR__ . '/../public/uploads/prescriptions/' . $prescription['file_path'];

        if (!file_exists($filePath)) {
            flashMessage('danger', 'File not found on server.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        // send the file to the browser
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription.pdf"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}