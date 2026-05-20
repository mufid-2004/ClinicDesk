<?php
/*
  Database class - Singleton pattern
  Only one connection is created and reused everywhere
 Mufid Shehada  120220424
 */

require_once __DIR__ . '/../config/database.php';

class Database {

    // holds the single instance of this class
    private static $instance = null;

    // holds the mysqli connection
    private $conn;

    // private constructor so nobody can call new Database() directly
    private function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // check if connection failed
        if ($this->conn->connect_error) {
            throw new RuntimeException('Database connection failed.');
        }

        // set charset to support Arabic and special characters
        $this->conn->set_charset('utf8mb4');
    }

    // this is the only way to get the database instance
    // if it doesnt exist yet, create it
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // run any SQL query using prepared statements
    // types: i=integer, s=string, d=double
    public function query($sql, $types = '', $params = array()) {
        try {
            // prepare the statement
            $stmt = $this->conn->prepare($sql);

            if (!$stmt) {
                throw new RuntimeException('Query preparation failed.');
            }

            // bind parameters if any were passed
            if ($types && $params) {
                $stmt->bind_param($types, ...$params);
            }

            // run the query
            $stmt->execute();

            // get the result
            $result = $stmt->get_result();

            // for SELECT queries return the result object
            if ($result instanceof mysqli_result) {
                return $result;
            }

            // for INSERT/UPDATE/DELETE return true or false
            return $stmt->affected_rows >= 0;

        } catch (mysqli_sql_exception $e) {
            // handle duplicate entry error (error code 1062)
            if ($e->getCode() === 1062) {
                return false;
            }
            throw new RuntimeException('A database error occurred.');
        }
    }

    // get the ID of the last inserted row
    public function lastInsertId() {
        return $this->conn->insert_id;
    }
}