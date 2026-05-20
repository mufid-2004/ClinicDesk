<?php
/*
 DoctorModel - handles the doctors table
Mufid Shehada  120220424
 */

require_once __DIR__ . '/BaseModel.php';

class DoctorModel extends BaseModel {

    // find a doctor by their user_id (JOIN with users and specializations)
    public function findByUserId($userId) {
        $result = $this->execute(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar, u.is_active,
                    s.name AS specialization_name
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE d.user_id = ?',
            'i',
            array($userId)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }

    // find a doctor by their doctor ID
    public function findById($doctorId) {
        $result = $this->execute(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar,
                    s.name AS specialization_name
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE d.id = ?',
            'i',
            array($doctorId)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }

    // get all doctors for dropdown lists
    public function getAll() {
        $result = $this->execute(
            'SELECT d.*, u.name, u.email, s.name AS specialization_name
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             ORDER BY u.name ASC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // get doctors with pagination for admin list
    public function getAllPaginated($offset) {
        $result = $this->execute(
            'SELECT d.*, u.name, u.email, u.is_active,
                    s.name AS specialization_name
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             ORDER BY u.name ASC
             LIMIT ? OFFSET ?',
            'ii',
            array(ITEMS_PER_PAGE, $offset)
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // count total number of doctors
    public function countAll() {
        $result = $this->execute('SELECT COUNT(*) as total FROM doctors');
        $row = $result->fetch_assoc();
        return (int) $row['total'];
    }

    // insert a new doctor record
    public function create($data) {
        $this->execute(
            'INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days)
             VALUES (?, ?, ?, ?, ?)',
            'iisds',
            array(
                $data['user_id'],
                $data['specialization_id'],
                $data['bio'] ?? null,
                $data['consultation_fee'] ?? 0.00,
                $data['available_days'] ?? 'Sun,Mon,Tue,Wed,Thu'
            )
        );
        return $this->db->lastInsertId();
    }

    // update doctor record
    public function update($doctorId, $data) {
        return $this->execute(
            'UPDATE doctors SET specialization_id = ?, bio = ?,
             consultation_fee = ?, available_days = ? WHERE id = ?',
            'issdi',
            array(
                $data['specialization_id'],
                $data['bio'] ?? null,
                $data['consultation_fee'],
                $data['available_days'],
                $doctorId
            )
        );
    }

    // get the available days for a doctor as an array
    public function getAvailableDays($doctorId) {
        $result = $this->execute(
            'SELECT available_days FROM doctors WHERE id = ?',
            'i',
            array($doctorId)
        );
        $row = $result->fetch_assoc();
        if (!$row || empty($row['available_days'])) {
            return array();
        }
        // split the comma separated string into array and trim spaces
        $days = explode(',', $row['available_days']);
        return array_map('trim', $days);
    }
}