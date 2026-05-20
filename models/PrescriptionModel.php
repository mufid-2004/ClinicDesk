<?php
/*
  PrescriptionModel - handles the prescriptions table
Mufid Shehada  120220424
 */

require_once __DIR__ . '/BaseModel.php';

class PrescriptionModel extends BaseModel {

    // find prescription by appointment ID
    public function findByAppointmentId($apptId) {
        $result = $this->execute(
            'SELECT * FROM prescriptions WHERE appointment_id = ?',
            'i',
            array($apptId)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }

    // insert a new prescription
    public function create($data) {
        $this->execute(
            'INSERT INTO prescriptions
             (appointment_id, diagnosis, medications, notes, file_path)
             VALUES (?, ?, ?, ?, ?)',
            'issss',
            array(
                $data['appointment_id'],
                $data['diagnosis'],
                $data['medications'],
                $data['notes']     ?? null,
                $data['file_path'] ?? null
            )
        );
        return $this->db->lastInsertId();
    }

    // update an existing prescription
    public function update($id, $data) {
        return $this->execute(
            'UPDATE prescriptions
             SET diagnosis = ?, medications = ?, notes = ?, file_path = ?
             WHERE id = ?',
            'ssssi',
            array(
                $data['diagnosis'],
                $data['medications'],
                $data['notes']     ?? null,
                $data['file_path'] ?? null,
                $id
            )
        );
    }

    // get all prescriptions for a patient (JOIN with appointments and doctors)
    public function getByPatient($patientId) {
        $result = $this->execute(
            'SELECT p.*, a.appt_date, a.appt_time,
                    u_d.name AS doctor_name,
                    s.name AS specialization_name
             FROM prescriptions p
             JOIN appointments a ON a.id = p.appointment_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u_d ON u_d.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.patient_id = ?
             ORDER BY a.appt_date DESC',
            'i',
            array($patientId)
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // get all prescriptions issued by a doctor
    public function getByDoctor($doctorId) {
        $result = $this->execute(
            'SELECT p.*, a.appt_date, a.appt_time,
                    u_p.name AS patient_name
             FROM prescriptions p
             JOIN appointments a ON a.id = p.appointment_id
             JOIN users u_p ON u_p.id = a.patient_id
             WHERE a.doctor_id = ?
             ORDER BY a.appt_date DESC',
            'i',
            array($doctorId)
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}