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
        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt;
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
