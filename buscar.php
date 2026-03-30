<?php

// Importar el controlador de vuelos e iniciar la sesión del usuario
require_once 'src/Controladores/FlightController.php';
session_start();

// Verificar la autenticación del usuario antes de permitir la búsqueda
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?error_login=" . urlencode("Debes iniciar sesión para buscar vuelos."));
    exit;
}

// Validar que la petición se haya realizado mediante el método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Validar el token CSRF para prevenir ataques de falsificación de peticiones
if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Error de seguridad: Token inválido.");
}

// Recolectar y sanitizar los datos básicos de la búsqueda
$origenId = $_POST['origen_id'];
$destinoId = $_POST['destino_id'];
$fechaSalida = $_POST['fecha_salida'];
$fechaRegreso = !empty($_POST['fecha_regreso']) ? $_POST['fecha_regreso'] : null;
$pasajerosTotal = (int)$_POST['pasajeros'];
$clase = $_POST['clase'];

$adultos = isset($_POST['adultos']) ? (int)$_POST['adultos'] : 1;
$ninos   = isset($_POST['ninos'])   ? (int)$_POST['ninos']   : 0;
$bebes   = isset($_POST['bebes'])   ? (int)$_POST['bebes']   : 0;

// Buscar los vuelos disponibles para el trayecto de ida
$controller = new FlightController();
$vuelosIda = $controller->findFlights($origenId, $destinoId, $fechaSalida, $pasajerosTotal);

// Buscar los vuelos disponibles para el trayecto de vuelta si es un viaje redondo
$vuelosVuelta = [];
if ($fechaRegreso) {
    $vuelosVuelta = $controller->findFlights($destinoId, $origenId, $fechaRegreso, $pasajerosTotal);
}

// Almacenar los criterios y resultados en la sesión para su uso posterior
$_SESSION['busqueda_actual'] = [
    'criterios' => [
        'origen_id' => $origenId,
        'destino_id' => $destinoId,
        'fecha_salida' => $fechaSalida,
        'fecha_regreso' => $fechaRegreso,
        'pasajeros' => $pasajerosTotal,
        'adultos' => $adultos,
        'ninos' => $ninos,
        'bebes' => $bebes,
        'clase' => $clase,
        'tipo_vuelo' => $fechaRegreso ? 'redondo' : 'sencillo'
    ],
    'resultados_ida' => $vuelosIda,
    'resultados_vuelta' => $vuelosVuelta 
];

// Redirigir al usuario a la página de visualización de resultados
header("Location: resultados.php");
exit;

?>