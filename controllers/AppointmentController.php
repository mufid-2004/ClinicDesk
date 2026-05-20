<?php
/*
 AppointmentController - all roles interact with appointments here
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';
require_once __DIR__ . '/../models/AppointmentLogModel.php';
class AppointmentController {

    private $appointmentModel;
    private $doctorModel;

    public function __construct() {
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel      = new DoctorModel();
    }

    // show appointments list based on who is logged in
    public function index() {
        Auth::requireRole('admin', 'doctor', 'patient');

        $role = Auth::role();
        $user = Auth::currentUser();
        $page = (int)($_GET['p'] ?? 1);

        // collect filter values from URL
        $filters = array(
            'status'     => $_GET['status']     ?? '',
            'doctor_id'  => $_GET['doctor_id']  ?? '',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date'   => $_GET['end_date']   ?? '',
        );

        if ($role === 'patient') {
            $total        = $this->appointmentModel->countFiltered('patient', $user['id'], $filters);
            $paginator    = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appointments = $this->appointmentModel->getByPatient(
                $user['id'], $paginator->offset(), $filters
            );
        } elseif ($role === 'doctor') {
            $doctor = $this->doctorModel->findByUserId($user['id']);
            if (!$doctor) {
                flashMessage('danger', 'Doctor profile not found.');
                redirect(BASE_URL . '/index.php?page=dashboard');
            }
            $total        = $this->appointmentModel->countFiltered('doctor', $doctor['id'], $filters);
            $paginator    = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appointments = $this->appointmentModel->getByDoctor(
                $doctor['id'], $paginator->offset(), $filters
            );
        } else {
            // admin sees all appointments
            $total        = $this->appointmentModel->countFiltered('all', 0, $filters);
            $paginator    = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appointments = $this->appointmentModel->getAll($paginator->offset(), $filters);
        }

        $doctors   = $this->doctorModel->getAll();
        $pageTitle = 'Appointments';
        require_once __DIR__ . '/../views/appointments/index.php';
    }

    // show book appointment form (patient only)
    public function book() {
        Auth::requireRole('patient');

        $doctors   = $this->doctorModel->getAll();
        $pageTitle = 'Book Appointment';
        require_once __DIR__ . '/../views/appointments/book.php';
    }

    // handle book appointment form submission
    public function book_post() {
        Auth::requireRole('patient');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=appointments&action=book');
        }

        $user     = Auth::currentUser();
        $doctorId = (int)($_POST['doctor_id'] ?? 0);
        $apptDate = trim($_POST['appt_date']  ?? '');
        $apptTime = trim($_POST['appt_time']  ?? '');
        $reason   = trim($_POST['reason']     ?? '');

        // validate all required fields
        $v = new Validator();
        $v->required('Doctor', (string)$doctorId);
        $v->required('Date', $apptDate);
        $v->validDate('Date', $apptDate);
        $v->notPastDate('Date', $apptDate);
        $v->required('Time', $apptTime);
        $v->validTimeSlot('Time', $apptTime);

        if ($reason) {
            $v->maxLength('Reason', $reason, 255);
        }

        if (!$v->passes()) {
            flashMessage('danger', $v->firstError());
            redirect(BASE_URL . '/index.php?page=appointments&action=book');
        }

        // check that selected day is available for the doctor
        $availableDays = array_map('trim', $this->doctorModel->getAvailableDays($doctorId));
        $dayOfWeek     = date('D', strtotime($apptDate));

        if (!empty($availableDays) && !in_array($dayOfWeek, $availableDays)) {
            flashMessage('danger', 'Doctor is not available on '
                . $dayOfWeek . '. Available days: '
                . implode(', ', $availableDays));
            redirect(BASE_URL . '/index.php?page=appointments&action=book');
        }

        // check that this time slot is not already taken
        if ($this->appointmentModel->hasConflict($doctorId, $apptDate, $apptTime)) {
            flashMessage('danger', 'This slot is already booked. Please choose another time.');
            redirect(BASE_URL . '/index.php?page=appointments&action=book');
        }

        // save the appointment
        $result = $this->appointmentModel->book(array(
            'patient_id' => $user['id'],
            'doctor_id'  => $doctorId,
            'appt_date'  => $apptDate,
            'appt_time'  => $apptTime,
            'reason'     => $reason,
        ));

        if ($result) {
            flashMessage('success', 'Appointment booked successfully!');
            redirect(BASE_URL . '/index.php?page=appointments');
        } else {
            flashMessage('danger', 'Booking failed. Please try again.');
            redirect(BASE_URL . '/index.php?page=appointments&action=book');
        }
    }

    // show appointment detail page
    public function detail() {
        Auth::requireRole('admin', 'doctor', 'patient');

        $id          = (int)($_GET['id'] ?? 0);
        $appointment = $this->appointmentModel->findById($id);
        $user        = Auth::currentUser();
        $role        = Auth::role();

        if (!$appointment) {
            flashMessage('danger', 'Appointment not found.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        // patient can only see their own appointments
        if ($role === 'patient' && $appointment['patient_id'] != $user['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        // doctor can only see their own appointments
        if ($role === 'doctor') {
            $doctor = $this->doctorModel->findByUserId($user['id']);
            if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                require_once __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }

        // get prescription if exists
        $prescriptionModel = new PrescriptionModel();
        $prescription      = $prescriptionModel->findByAppointmentId($id);

        $pageTitle = 'Appointment Detail';
        require_once __DIR__ . '/../views/appointments/detail.php';
    }

    public function update_status_post() {
        Auth::requireRole('admin', 'doctor');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $notes  = trim($_POST['doctor_notes'] ?? '');
        $user   = Auth::currentUser();

        // only these statuses are allowed
        $allowed = array('confirmed', 'completed', 'cancelled');
        if (!in_array($status, $allowed)) {
            flashMessage('danger', 'Invalid status.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        // get current appointment to know old status
        $appointment = $this->appointmentModel->findById($id);
        if (!$appointment) {
            flashMessage('danger', 'Appointment not found.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        $oldStatus = $appointment['status'];

        // update the status
        $this->appointmentModel->updateStatus($id, $status, $notes);

        // write a log entry for this status change
        $logModel = new AppointmentLogModel();
        $logModel->addLog(
            $id,
            $user['id'],
            $oldStatus,
            $status,
            $notes
        );

        flashMessage('success', 'Appointment status updated.');
        redirect(BASE_URL . '/index.php?page=appointments&action=detail&id=' . $id);
    }

    // patient cancels their own appointment
    public function cancel_post() {
        Auth::requireRole('patient');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flashMessage('danger', 'Invalid request.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        $id          = (int)($_POST['id'] ?? 0);
        $appointment = $this->appointmentModel->findById($id);
        $user        = Auth::currentUser();

        // verify ownership
        if (!$appointment || $appointment['patient_id'] != $user['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        // only pending appointments can be cancelled
        if ($appointment['status'] !== 'pending') {
            flashMessage('danger', 'Only pending appointments can be cancelled.');
            redirect(BASE_URL . '/index.php?page=appointments');
        }

        // save old status before cancelling
        $oldStatus = $appointment['status'];

        $this->appointmentModel->updateStatus($id, 'cancelled');

        // log the cancellation
        $logModel = new AppointmentLogModel();
        $logModel->addLog(
            $id,
            $user['id'],
            $oldStatus,
            'cancelled',
            'Cancelled by patient'
        );

        flashMessage('success', 'Appointment cancelled.');
        redirect(BASE_URL . '/index.php?page=appointments');
    }
}