<?php
/*
  ApiController - read only JSON API for appointments
  Authentication uses Bearer token in Authorization header
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';

class ApiController {

    // main endpoint - returns appointments as JSON
    public function appointments() {
        // set response type to JSON
        header('Content-Type: application/json');

        // get the Authorization header
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        // check Bearer token format
        if (!$authHeader || strpos($authHeader, 'Bearer ') !== 0) {
            http_response_code(401);
            echo json_encode(array(
                'error' => 'Authorization token required.'
            ));
            exit;
        }

        // extract the token from "Bearer TOKEN"
        $token = trim(str_replace('Bearer ', '', $authHeader));

        if (empty($token)) {
            http_response_code(401);
            echo json_encode(array('error' => 'Invalid token.'));
            exit;
        }

        // find user by token
        $userModel = new UserModel();
        $user      = $userModel->findByToken($token);

        if (!$user) {
            http_response_code(401);
            echo json_encode(array('error' => 'Invalid or expired token.'));
            exit;
        }

        // get optional filters from URL
        $filters = array();

        if (!empty($_GET['status'])) {
            $filters['status'] = $_GET['status'];
        }

        if (!empty($_GET['date'])) {
            $filters['start_date'] = $_GET['date'];
            $filters['end_date']   = $_GET['date'];
        }

        // get appointments based on role
        $appointmentModel = new AppointmentModel();
        $appointments     = array();

        if ($user['role'] === 'admin') {
            // admin sees all appointments
            $appointments = $appointmentModel->getAll(0, $filters, true);
        } elseif ($user['role'] === 'doctor') {
            // doctor sees their own appointments
            require_once __DIR__ . '/../models/DoctorModel.php';
            $doctorModel = new DoctorModel();
            $doctor      = $doctorModel->findByUserId($user['id']);
            if ($doctor) {
                $appointments = $appointmentModel->getByDoctor(
                    $doctor['id'], 0, $filters
                );
            }
        } else {
            // patient sees their own appointments
            $appointments = $appointmentModel->getByPatient(
                $user['id'], 0, $filters
            );
        }

        // build clean response array
        $response = array();
        foreach ($appointments as $appt) {
            $response[] = array(
                'id'         => $appt['id'],
                'date'       => $appt['appt_date'],
                'time'       => $appt['appt_time'],
                'status'     => $appt['status'],
                'reason'     => $appt['reason'] ?? '',
                'doctor'     => $appt['doctor_name'] ?? '',
                'patient'    => $appt['patient_name'] ?? '',
            );
        }

        // return the JSON response
        echo json_encode(array(
            'success' => true,
            'count'   => count($response),
            'data'    => $response,
        ));
        exit;
    }

    // show user their API token
    public function token() {
        Auth::requireRole('admin', 'doctor', 'patient');

        $user      = Auth::currentUser();
        $userModel = new UserModel();
        $fullUser  = $userModel->findById($user['id']);

        $pageTitle = 'My API Token';
        require_once __DIR__ . '/../views/api/token.php';
    }
}