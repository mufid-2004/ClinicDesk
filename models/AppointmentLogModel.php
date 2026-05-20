<?php
/*
  AppointmentLogModel - saves a log every time appointment status changes
Mufid Shehada  120220424
 */

require_once __DIR__ . '/BaseModel.php';

class AppointmentLogModel extends BaseModel {

    // save a new log entry when status changes
    public function addLog($appointmentId, $userId, $oldStatus, $newStatus, $note = '') {
        return $this->execute(
            'INSERT INTO appointment_logs
             (appointment_id, changed_by_user_id, old_status, new_status, note)
             VALUES (?, ?, ?, ?, ?)',
            'iisss',
            array(
                $appointmentId,
                $userId,
                $oldStatus,
                $newStatus,
                $note
            )
        );
    }

    // get all logs for a specific appointment
    public function getByAppointment($appointmentId) {
        $result = $this->execute(
            'SELECT al.*, u.name AS changed_by_name
             FROM appointment_logs al
             JOIN users u ON u.id = al.changed_by_user_id
             WHERE al.appointment_id = ?
             ORDER BY al.changed_at ASC',
            'i',
            array($appointmentId)
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // get all logs for admin view
    public function getAll() {
        $result = $this->execute(
            'SELECT al.*, u.name AS changed_by_name,
                    a.appt_date, a.appt_time
             FROM appointment_logs al
             JOIN users u ON u.id = al.changed_by_user_id
             JOIN appointments a ON a.id = al.appointment_id
             ORDER BY al.changed_at DESC
             LIMIT 100'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}