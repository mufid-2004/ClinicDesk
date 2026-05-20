<?php
/*
 DashboardController - shows the dashboard for each role
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';

class DashboardController {

    // main entry point - redirect to the correct dashboard based on role
    public function index() {
        Auth::requireRole('admin', 'doctor', 'patient');

        $role = Auth::role();

        if ($role === 'admin') {
            $this->adminDashboard();
        } elseif ($role === 'doctor') {
            $this->doctorDashboard();
        } else {
            $this->patientDashboard();
        }
    }

    // admin dashboard - shows user counts and chart
    private function adminDashboard() {
        $userModel        = new UserModel();
        $appointmentModel = new AppointmentModel();

        // count each type of user
        $totalAdmins   = $userModel->countAll('admin');
        $totalDoctors  = $userModel->countAll('doctor');
        $totalPatients = $userModel->countAll('patient');

        // get data for the chart (last 14 days)
        $chartRaw    = $appointmentModel->getLast14DaysStats();
        $chartLabels = array();
        $chartData   = array();

        foreach ($chartRaw as $row) {
            $chartLabels[] = $row['appt_date'];
            $chartData[]   = (int)$row['total'];
        }

        // encode as JSON to pass to JavaScript chart
        $chartLabelsJson = json_encode($chartLabels);
        $chartDataJson   = json_encode($chartData);

        $pageTitle = 'Admin Dashboard';
        require_once __DIR__ . '/../views/dashboard/admin.php';
    }

    // doctor dashboard - shows today appointments
    private function doctorDashboard() {
        $appointmentModel = new AppointmentModel();
        $user = Auth::currentUser();

        require_once __DIR__ . '/../models/DoctorModel.php';
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId($user['id']);

        // doctor must have a profile in the doctors table
        if (!$doctor) {
            flashMessage('danger', 'Doctor profile not found.');
            redirect(BASE_URL . '/index.php?page=auth&action=login');
        }

        // get today appointments for this doctor
        $todayAppointments = $appointmentModel->getTodayByDoctor($doctor['id']);

        $pageTitle = 'Doctor Dashboard';
        require_once __DIR__ . '/../views/dashboard/doctor.php';
    }

    // patient dashboard - shows active appointments
    private function patientDashboard() {
        $appointmentModel = new AppointmentModel();
        $user = Auth::currentUser();

        // get only pending appointments for this patient
        $activeAppointments = $appointmentModel->getByPatient(
            $user['id'],
            0,
            array('status' => 'pending')
        );

        $pageTitle = 'Patient Dashboard';
        require_once __DIR__ . '/../views/dashboard/patient.php';
    }
}