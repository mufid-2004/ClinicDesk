<?php
/*
  SpecializationModel - handles the specializations table
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/BaseModel.php';

class SpecializationModel extends BaseModel {

    // get all specializations ordered by name
    public function getAll() {
        $result = $this->execute('SELECT * FROM specializations ORDER BY name ASC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // find a specialization by ID
    public function findById($id) {
        $result = $this->execute(
            'SELECT * FROM specializations WHERE id = ?',
            'i',
            array($id)
        );
        $row = $result->fetch_assoc();
        if ($row) {
            return $row;
        }
        return null;
    }

    // add a new specialization
    public function create($name) {
        $this->execute(
            'INSERT INTO specializations (name) VALUES (?)',
            's',
            array($name)
        );
        return $this->db->lastInsertId();
    }

    // delete a specialization by ID
    public function delete($id) {
        return $this->execute(
            'DELETE FROM specializations WHERE id = ?',
            'i',
            array($id)
        );
    }

    // check if it is safe to delete this specialization
    // returns true if no doctors are using it
    public function isSafeToDelete($id) {
        $result = $this->execute(
            'SELECT COUNT(*) as total FROM doctors WHERE specialization_id = ?',
            'i',
            array($id)
        );
        $row = $result->fetch_assoc();
        return (int) $row['total'] === 0;
    }
}