<?php
// Validar que el archivo no sea accedido directamente desde el navegador
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die('Acceso denegado.');
}

// Definimos y retornar el arreglo con las credenciales y ajustes
return [
    // Configurar la conexión a la db
    'DB_HOST'    => 'localhost',
    'DB_NAME'    => 'aerolinea_db',
    'DB_USER'    => 'root',
    'DB_PASS'    => '',
    'DB_CHARSET' => 'utf8mb4',
    
    //URL base de la aplicación
    'APP_URL'    => 'http://localhost/aerolinea',
    'SMTP_HOST'  => 'smtp.gmail.com',
    'SMTP_USER'  => 'tu_correo@gmail.com',
    'SMTP_PASS'  => 'tu_app_password',
    'SMTP_PORT'  => 587
];

?>