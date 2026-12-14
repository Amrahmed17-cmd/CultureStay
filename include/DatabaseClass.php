<?php
// Simple Database class that uses the PDO connection from db.php.
require_once __DIR__ . '/db.php';

class Database
{
    private $pdo;
    private static $connection = null;
    private $lastAffectedRows = 0;

    public function __construct()
    {
        if (self::$connection == null) {
            self::$connection = $pdo;
        }
        $this->pdo = self::$connection;
    }

    public function fetchOne($sql, $types = '', $values = array())
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function fetchAll($sql, $types = '', $values = array())
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function execute($sql, $types = '', $values = array())
    {
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute($values);
        $this->lastAffectedRows = $stmt->rowCount();
        return $result;
    }

    public function affectedRows()
    {
        return $this->lastAffectedRows;
    }

    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }

    public function begin()
    {
        return $this->pdo->beginTransaction();
    }

    public function commit()
    {
        return $this->pdo->commit();
    }

    public function rollback()
    {
        if ($this->pdo->inTransaction()) {
            return $this->pdo->rollBack();
        }
        return false;
    }
}
?>
