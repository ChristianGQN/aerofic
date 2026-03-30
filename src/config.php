<?php

// Configurar el manejo y reporte de errores del sistema
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Carga de las variables de entorno desde el archivo externo
$env = require_once __DIR__ . '/env.php';

// Defini las constantes globales de la aplicación
define('APP_URL', $env['APP_URL']);
define('DATE_FORMAT_DB', 'Y-m-d H:i:s');
define('CURRENCY_SYMBOL', '$');

// Estructurar la clase Singleton para la gestión de la base de datos
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        global $env;
        
        $dsn = "mysql:host={$env['DB_HOST']};dbname={$env['DB_NAME']};charset={$env['DB_CHARSET']}";
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_PERSISTENT         => true
        ];

        try {
            $this->pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], $options);
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            die("Error interno: No se pudo conectar a la base de datos.");
        }
    }

    public static function connect() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
    
    private function __clone() {}
}

// iniciar el manejo de sesiones seguras
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

//instancia global de conexión a la base de datos
$pdo = Database::connect();

?>