<?php
/**
 * ============================================================
 * DATABASE CONFIGURATION
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * This file handles the database connection using PDO
 * with prepared statements for SQL injection protection.
 * ============================================================
 */

// Prevent direct access
if (!defined('FOODIE_ACCESS')) {
    http_response_code(403);
    exit('Direct access not permitted.');
}

/**
 * Database Configuration Class
 * Manages PDO connection with singleton pattern
 */
class Database {
    
    // Database credentials
    private $host     = 'localhost';
    private $port     = '3306';
    private $dbname   = 'food_ordering';
    private $username = 'root';
    private $password = '';
    private $charset  = 'utf8mb4';
    
    // PDO instance (singleton)
    private $connection = null;
    
    // Singleton instance
    private static $instance = null;
    
    /**
     * Private constructor - Singleton pattern
     */
    private function __construct() {
        // Connection will be established on first use
    }
    
    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}
    
    /**
     * Prevent unserializing of the instance
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
    
    /**
     * Get the singleton instance
     * 
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Get PDO connection
     * Creates connection on first call, reuses afterwards
     * 
     * @return PDO
     */
    public function getConnection() {
        if ($this->connection === null) {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset={$this->charset}";
            
            $options = [
                // Throw exceptions on errors
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Return associative arrays by default
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Don't emulate prepared statements (use native)
                PDO::ATTR_EMULATE_PREPARES   => false,
                // Stringify fetches for type safety
                PDO::ATTR_STRINGIFY_FETCHES  => false,
                // Set connection timeout
                PDO::ATTR_TIMEOUT            => 5,
            ];
            
            try {
                $this->connection = new PDO($dsn, $this->username, $this->password, $options);
                
                // Set timezone for MySQL session
                $this->connection->exec("SET time_zone = '+05:00'"); // Pakistan Standard Time
                
            } catch (PDOException $e) {
                // Log error but don't expose details to user
                error_log("Database Connection Error: " . $e->getMessage());
                
                if (defined('DEBUG_MODE') && DEBUG_MODE) {
                    die("Database Connection Failed: " . $e->getMessage());
                } else {
                    die("A database error occurred. Please try again later.");
                }
            }
        }
        
        return $this->connection;
    }
    
    /**
     * Close the database connection
     */
    public function closeConnection() {
        $this->connection = null;
    }
    
    /**
     * Begin a database transaction
     * 
     * @return bool
     */
    public function beginTransaction() {
        return $this->getConnection()->beginTransaction();
    }
    
    /**
     * Commit the current transaction
     * 
     * @return bool
     */
    public function commit() {
        return $this->getConnection()->commit();
    }
    
    /**
     * Rollback the current transaction
     * 
     * @return bool
     */
    public function rollback() {
        return $this->getConnection()->rollBack();
    }
    
    /**
     * Get the last inserted ID
     * 
     * @return string
     */
    public function lastInsertId() {
        return $this->getConnection()->lastInsertId();
    }
}

/**
 * Convenience function to get database connection
 * 
 * @return PDO
 */
function getDB() {
    return Database::getInstance()->getConnection();
}
