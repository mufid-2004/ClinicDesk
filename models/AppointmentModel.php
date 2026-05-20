<?php
/*
  AppointmentModel - handles the appointments table
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/BaseModel.php';

class AppointmentModel extends BaseModel {

    // insert a new appointment into the database
    public function book($data) {
        return $this->execute(
            'INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, reason)
             VALUES (?, ?, ?, ?, ?)',
            'iisss',
            array(
                $data['patient_id'],
                $data['doctor_id'],
                $data['appt_date'],
                $data['appt_time'],
                $data['reason'] ?? null
            )
        );
    }

    // check if a doctor already has an appointment at the same date and time
    public function hasConflict($doctorId, $date, $time) {
        $result = $this->execute(
            'SELECT COUNT(*) as total FROM appointments
             WHERE doctor_id = ? AND appt_date = ? AND appt_time = ?
             AND status != "cancelled"',
            'iss',
            array($doctorId, $date, $time)
        );
        $row = $result->fetch_assoc();
        return (int) $row['total'] > 0;
    }

    // find one appointment by ID with patient and doctor info
    public function findById($id) {
        $result = $this->execute(
            'SELECT a.*,
                    u_p.name AS patient_name,
                    u_d.name AS doctor_name,
                    s.name AS specialization_name
             FROM appointments a
             JOIN users u_p ON u_p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u_d ON u_d.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.id = ?',
            'i',
            array($id)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }

    // get appointments for a specific patient with filters and pagination
    public function getByPatient($patientId, $offset, $filters = array()) {
        // start with patient condition
        $conditions = array('a.patient_id = ?');
        $types = 'i';
        $params = array($patientId);

        // add any extra filters
        $this->applyFilters($conditions, $types, $params, $filters);

        $sql = 'SELECT a.*, u_d.name AS doctor_name, s.name AS specialization_name
                FROM appointments a
                JOIN doctors d ON d.id = a.doctor_id
                JOIN users u_d ON u_d.id = d.user_id
                JOIN specializations s ON s.id = d.specialization_id
                WHERE ' . implode(' AND ', $conditions) . '
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ? OFFSET ?';

        $types .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // get appointments for a specific doctor with filters and pagination
    public function getByDoctor($doctorId, $offset, $filters = array()) {
        $conditions = array('a.doctor_id = ?');
        $types = 'i';
        $params = array($doctorId);

        $this->applyFilters($conditions, $types, $params, $filters);

        $sql = 'SELECT a.*, u_p.name AS patient_name
                FROM appointments a
                JOIN users u_p ON u_p.id = a.patient_id
                WHERE ' . implode(' AND ', $conditions) . '
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ? OFFSET ?';

        $types .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // get all appointments (admin view) with optional filters
    // noLimit = true means no pagination, used for CSV export
    public function getAll($offset, $filters = array(), $noLimit = false) {
        $conditions = array('1=1');
        $types = '';
        $params = array();

        $this->applyFilters($conditions, $types, $params, $filters);

        $sql = 'SELECT a.*, u_p.name AS patient_name,
                       u_d.name AS doctor_name,
                       s.name AS specialization_name
                FROM appointments a
                JOIN users u_p ON u_p.id = a.patient_id
                JOIN doctors d ON d.id = a.doctor_id
                JOIN users u_d ON u_d.id = d.user_id
                JOIN specializations s ON s.id = d.specialization_id
                WHERE ' . implode(' AND ', $conditions) . '
                ORDER BY a.appt_date DESC, a.appt_time DESC';

        // only add LIMIT and OFFSET if we need pagination
        if (!$noLimit) {
            $sql .= ' LIMIT ? OFFSET ?';
            $types .= 'ii';
            $params[] = ITEMS_PER_PAGE;
            $params[] = $offset;
        }

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // count appointments for pagination
    // scope can be patient, doctor, or all
    public function countFiltered($scope, $scopeId, $filters = array()) {
        $conditions = array();
        $types = '';
        $params = array();

        if ($scope === 'patient') {
            $conditions[] = 'a.patient_id = ?';
            $types .= 'i';
            $params[] = $scopeId;
        } elseif ($scope === 'doctor') {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = $scopeId;
        } else {
            // admin sees all
            $conditions[] = '1=1';
        }

        $this->applyFilters($conditions, $types, $params, $filters);

        $sql = 'SELECT COUNT(*) as total FROM appointments a
                WHERE ' . implode(' AND ', $conditions);

        $result = $this->execute($sql, $types, $params);
        $row = $result->fetch_assoc();
        return (int) $row['total'];
    }

    // update the status of an appointment
    public function updateStatus($id, $status, $notes = '') {
        return $this->execute(
            'UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?',
            'ssi',
            array($status, $notes, $id)
        );
    }

    // get today appointments for a specific doctor
    public function getTodayByDoctor($doctorId) {
        $result = $this->execute(
            'SELECT a.*, u_p.name AS patient_name
             FROM appointments a
             JOIN users u_p ON u_p.id = a.patient_id
             WHERE a.doctor_id = ? AND a.appt_date = CURDATE()
             ORDER BY a.appt_time ASC',
            'i',
            array($doctorId)
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // get appointment counts per day for the last 14 days (used in chart)
    public function getLast14DaysStats() {
        $result = $this->execute(
            'SELECT appt_date, COUNT(*) as total
             FROM appointments
             WHERE appt_date >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
             GROUP BY appt_date
             ORDER BY appt_date ASC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // build WHERE filters dynamically from the filters array
    // this avoids building SQL strings manually which is dangerous
    private function applyFilters(&$conditions, &$types, &$params, $filters) {
        // filter by status
        if (!empty($filters['status'])) {
            $conditions[] = 'a.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }

        // filter by doctor
        if (!empty($filters['doctor_id'])) {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = (int) $filters['doctor_id'];
        }

        // filter by start date
        if (!empty($filters['start_date'])) {
            $conditions[] = 'a.appt_date >= ?';
            $types .= 's';
            $params[] = $filters['start_date'];
        }

        // filter by end date
        if (!empty($filters['end_date'])) {
            $conditions[] = 'a.appt_date <= ?';
            $types .= 's';
            $params[] = $filters['end_date'];
        }
    }
}