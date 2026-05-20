<?php
/*
  UserModel - handles all database operations for the users table
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/BaseModel.php';

class UserModel extends BaseModel {

    // find a user by their ID
    public function findById($id) {
        $result = $this->execute(
            'SELECT * FROM users WHERE id = ?',
            'i',
            array($id)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }

    // find a user by their email address
    // used during login
    public function findByEmail($email) {
        $result = $this->execute(
            'SELECT * FROM users WHERE email = ?',
            's',
            array($email)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }

    // insert a new user into the database
    // password must already be hashed before calling this
    public function create($data) {
        $this->execute(
            'INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)',
            'sssss',
            array(
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'],
                $data['phone'] ?? null
            )
        );
        // return the new user ID
        return $this->db->lastInsertId();
    }

    // update user name, phone, and avatar
    public function update($id, $data) {
        return $this->execute(
            'UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?',
            'sssi',
            array(
                $data['name'],
                $data['phone'] ?? null,
                $data['avatar'] ?? null,
                $id
            )
        );
    }

    // update user password
    public function updatePassword($id, $newHash) {
        return $this->execute(
            'UPDATE users SET password = ? WHERE id = ?',
            'si',
            array($newHash, $id)
        );
    }

    // get all users with pagination, filter by role if given
    public function getAllPaginated($offset, $role = '') {
        if ($role) {
            $result = $this->execute(
                'SELECT * FROM users WHERE role = ? ORDER BY created_at DESC LIMIT ? OFFSET ?',
                'sii',
                array($role, ITEMS_PER_PAGE, $offset)
            );
        } else {
            $result = $this->execute(
                'SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?',
                'ii',
                array(ITEMS_PER_PAGE, $offset)
            );
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // count total users, filter by role if given
    public function countAll($role = '') {
        if ($role) {
            $result = $this->execute(
                'SELECT COUNT(*) as total FROM users WHERE role = ?',
                's',
                array($role)
            );
        } else {
            $result = $this->execute('SELECT COUNT(*) as total FROM users');
        }
        $row = $result->fetch_assoc();
        return (int) $row['total'];
    }

    // flip is_active between 0 and 1
    public function toggleActive($id) {
        return $this->execute(
            'UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?',
            'i',
            array($id)
        );
    }
    // mark that user has completed their first login password change
    public function setFirstLoginDone($id) {
        return $this->execute(
            'UPDATE users SET first_login = 0 WHERE id = ?',
            'i',
            array($id)
        );
    }
    // find a user by their API token
    public function findByToken($token) {
        $result = $this->execute(
            'SELECT * FROM users WHERE api_token = ? AND is_active = 1',
            's',
            array($token)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }
    // delete a user from the database
    // only works if user has no appointments
    public function delete($id) {
        return $this->execute(
            'DELETE FROM users WHERE id = ?',
            'i',
            array($id)
        );
    }

    // check if user has any appointments before deleting
    public function hasAppointments($id) {
        $result = $this->execute(
            'SELECT COUNT(*) as total FROM appointments
             WHERE patient_id = ? OR doctor_id IN
             (SELECT id FROM doctors WHERE user_id = ?)',
            'ii',
            array($id, $id)
        );
        $row = $result->fetch_assoc();
        return (int)$row['total'] > 0;
    }
}