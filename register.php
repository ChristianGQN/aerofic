<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$rutaControlador = __DIR__ . '/src/Controladores/AuthController.php';

if (!file_exists($rutaControlador)) {
    die("<h1>ERROR CRÍTICO:</h1> <p>No encuentro el archivo en: <strong>$rutaControlador</strong></p><p>Verifica que la carpeta 'src' y 'Controladores' existan y estén escritas exactamente así (respetando mayúsculas).</p>");
}

require_once $rutaControlador;

// registrando
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!class_exists('AuthController')) {
        die("<h1>ERROR:</h1> <p>El archivo se cargó, pero no encuentro la clase 'AuthController'. Revisa que en AuthController.php diga: <code>class AuthController {</code></p>");
    }

    $auth = new AuthController();
    $result = $auth->register($_POST);

    if ($result['success']) {
        header("Location: auth.php?status=registered");
        exit;
    } else {
        // Fallo al mandar de vuelta al registro con el error
        $error = urlencode($result['message']);
        header("Location: auth.php?panel=register&error_register=$error");
        exit;
    }
}

// Si alguien entra directo a este archivo sin POST, lo sacamos
header("Location: auth.php");
exit;
?>