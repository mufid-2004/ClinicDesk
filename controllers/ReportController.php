<?php
/*
  ReportController - admin generates and exports reports
Mufid Shehada  120220424
 */

require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class ReportController {

    private $appointmentModel;
    private $doctorModel;

    public function __construct() {
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel      = new DoctorModel();
    }

    // show report page and generate results if filters are set
    public function index() {
        Auth::requireRole('admin');

        $doctors = $this->doctorModel->getAll();
        $results = array();
        $summary = array();
        $filters = array();

        // only generate report if dates are provided
        if (isset($_GET['start_date']) && isset($_GET['end_date'])) {

            $startDate = $_GET['start_date'] ?? '';
            $endDate   = $_GET['end_date']   ?? '';

            // validate dates are not empty
            if (!$startDate || !$endDate) {
                flashMessage('danger', 'Both start and end dates are required.');
                redirect(BASE_URL . '/index.php?page=reports');
            }

            // start date must be before end date
            if ($startDate > $endDate) {
                flashMessage('danger', 'Start date must be before end date.');
                redirect(BASE_URL . '/index.php?page=reports');
            }

            $filters = array(
                'start_date' => $startDate,
                'end_date'   => $endDate,
                'doctor_id'  => $_GET['doctor_id'] ?? '',
                'status'     => $_GET['status']    ?? '',
            );

            // get all results without pagination limit
            $results = $this->appointmentModel->getAll(0, $filters, true);

            // build summary counts per status
            foreach ($results as $row) {
                $status = $row['status'];
                if (isset($summary[$status])) {
                    $summary[$status]++;
                } else {
                    $summary[$status] = 1;
                }
            }

            // if export button was clicked, download as CSV
            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportCsv($results);
            }
        }

        $pageTitle = 'Reports';
        require_once __DIR__ . '/../views/reports/index.php';
    }

    // export report data as CSV file
    private function exportCsv($results) {
        // set headers to force download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="report_' . date('Y-m-d') . '.csv"');

        // write to output directly
        $output = fopen('php://output', 'w');

        // write the header row
        fputcsv($output, array(
            'ID',
            'Patient Name',
            'Doctor Name',
            'Specialization',
            'Date',
            'Time',
            'Status',
            'Reason',
        ));

        // write each appointment as a row
        foreach ($results as $row) {
            fputcsv($output, array(
                $row['id'],
                $row['patient_name'],
                $row['doctor_name'],
                $row['specialization_name'],
                $row['appt_date'],
                $row['appt_time'],
                $row['status'],
                $row['reason'] ?? '',
            ));
        }

        fclose($output);
        exit;
    }
}