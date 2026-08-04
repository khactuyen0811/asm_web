<?php
// config/database.php

class Database {
    private static $instance = null;
    private $conn;
    
    private $host = 'localhost';
    private $port = 3307;          
    private $dbname = 'shop_pett';   
    private $username = 'root';
    private $password = '';
    
    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new PDOException("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public static function getUserId() {
        return $_SESSION['account']['user_id'] ?? null;
    }
    
    public static function isLoggedIn() {
        return isset($_SESSION['account']) && $_SESSION['account']['is_login'] === true;
    }
}

function db() {
    return Database::getInstance()->getConnection();
}

// Session start nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}