<?php
// Simple Database class that uses the MySQLi connection from DatabaseConnectionSingleton.
require_once __DIR__ . '/DatabaseConnectionSingleton.php';

class Database
{
    private $conn;
    private $lastAffectedRows = 0;

    public function __construct()
    {
        $this->conn = DatabaseConnectionSingleton::getInstance();
    }

    private function run($sql, $types, $params)
    {
        try {
            $stmt = $this->conn->prepare($sql);
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt;
        } catch (mysqli_sql_exception $e) {
            // log the real error for developers, show a friendly message to visitors
            error_log('CultureStay DB error: ' . $e->getMessage());
            http_response_code(500);
            exit('<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Something went wrong</title></head>'
                . '<body style="font-family:sans-serif;text-align:center;padding:4rem 1rem;color:#1f4e5f">'
                . '<h1>Something went wrong</h1><p>Please go back and try again.</p>'
                . '<p><a href="' . BASE_URL . '">Back to CultureStay</a></p></body></html>');
        }
    }

    public function fetchOne($sql, $types = '', $params = array())
    {
        return $this->run($sql, $types, $params)->get_result()->fetch_assoc();
    }

    public function fetchAll($sql, $types = '', $params = array())
    {
        return $this->run($sql, $types, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function execute($sql, $types = '', $params = array())
    {
        $stmt = $this->run($sql, $types, $params);
        $this->lastAffectedRows = $stmt->affected_rows;
        return true;
    }

    public function affectedRows()
    {
        return $this->lastAffectedRows;
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    public function begin()
    {
        return $this->conn->begin_transaction();
    }

    public function commit()
    {
        return $this->conn->commit();
    }

    public function rollback()
    {
        return $this->conn->rollback();
    }
}
?>
