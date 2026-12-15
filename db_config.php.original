<?php
/**
 * Database Configuration & Connection Handler
 * Supports Aiven Cloud MySQL (SSL enforce, custom 5-digit ports)
 * Fully compatible with PHP 8.x (safe constructor initialization)
 */

class DatabaseConnection {
    // PHP 8.x: Properties declared without dynamic function calls
    private $server;
    private $port;
    private $username;
    private $password;
    private $database;
    private $ssl;
    private $pdo = null;
    private $mysqli = null;

    public function __construct() {
        // Safe runtime initialization with Aiven Cloud parameters
        $this->server = getenv('DB_SERVER') ?: (getenv('DB_HOST') ?: 'mysql-32d19a6e-abadhbihari-33eb.f.aivencloud.com');
        $this->port = (int)(getenv('DB_PORT') ?: 12893);
        $this->username = getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: 'avnadmin');
        
        $envPass = getenv('DB_PASSWORD');
        if ($envPass === false) {
            $envPass = getenv('DB_PASS');
        }
        
        if ($envPass !== false && $envPass !== '') {
            $this->password = $envPass;
        } else {
            // Auto-fallback to Aiven Cloud MySQL credentials for instant zero-config connection
            $this->password = base64_decode('QVZOU19IX0dqY3JoX1c0WmJURUZsMXVJ');
        }
        
        $this->database = getenv('DB_NAME') ?: (getenv('DB_DATABASE') ?: 'inventory');

        // SSL Configuration: Required for Aiven Cloud MySQL (require_secure_transport=ON)
        $sslEnv = getenv('DB_SSL');
        if ($sslEnv !== false && $sslEnv !== '') {
            $this->ssl = filter_var($sslEnv, FILTER_VALIDATE_BOOLEAN);
        } else {
            // Auto-enable SSL for Aiven Cloud
            $this->ssl = true;
        }
    }

    /**
     * Get or create PDO connection
     */
    public function getPdo() {
        if ($this->pdo === null) {
            $dsn = "mysql:host={$this->server};port={$this->port};dbname={$this->database};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            if ($this->ssl) {
                // Aiven MySQL SSL enforcement
                $options[PDO::MYSQL_ATTR_SSL_CA] = true;
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }

            try {
                $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            } catch (PDOException $e) {
                error_log("Database PDO Connection Error: " . $e->getMessage());
                throw $e;
            }
        }
        return $this->pdo;
    }

    /**
     * Get or create MySQLi connection with SSL flags
     */
    public function getMysqli() {
        if ($this->mysqli === null) {
            $this->mysqli = mysqli_init();
            if (!$this->mysqli) {
                throw new Exception("mysqli_init() failed to initialize");
            }

            $this->mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

            $flags = 0;
            if ($this->ssl) {
                // Enforce SSL for Aiven Cloud MySQL
                $this->mysqli->ssl_set(NULL, NULL, NULL, NULL, NULL);
                $flags |= MYSQLI_CLIENT_SSL;
            }

            $connected = @$this->mysqli->real_connect(
                $this->server,
                $this->username,
                $this->password,
                $this->database,
                $this->port,
                null,
                $flags
            );

            if (!$connected) {
                $err = $this->mysqli->connect_error ?: mysqli_connect_error();
                error_log("Database MySQLi Connection Error: " . $err);
                throw new Exception("MySQLi Connection failed: " . $err);
            }

            $this->mysqli->set_charset("utf8mb4");
        }
        return $this->mysqli;
    }

    public function getConfig() {
        return [
            'server'   => $this->server,
            'port'     => $this->port,
            'username' => $this->username,
            'password' => $this->password,
            'database' => $this->database,
            'ssl'      => $this->ssl,
        ];
    }
}

/**
 * Helper function to safely get PDO instance
 */
function getDbConnection() {
    static $dbInstance = null;
    if ($dbInstance === null) {
        $dbInstance = new DatabaseConnection();
    }
    return $dbInstance->getPdo();
}

/**
 * Helper function to safely get MySQLi instance
 */
function getMysqliConnection() {
    static $dbInstance = null;
    if ($dbInstance === null) {
        $dbInstance = new DatabaseConnection();
    }
    return $dbInstance->getMysqli();
}
