<?php
/*
 BaseModel - parent class for all models
All models extend this class to get the database connection
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/../core/Database.php';

abstract class BaseModel {

    // database instance shared by all models
    protected $db;

    // constructor gets the database singleton
    public function __construct() {
        $this->db = Database::getInstance();
    }

    // all models use this method to run queries
    // this way error handling is in one place
    protected function execute($sql, $types = '', $params = array()) {
        return $this->db->query($sql, $types, $params);
    }
}