<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fase = $_POST['fase_actual'];
$tipoViaje = $_POST['tipo_viaje'];
$asientos = $_POST['asientos_seleccionados'];
$nombres = $_POST['nombres'] ?? [];
$apellidos = $_POST['apellidos'] ?? [];

// Guardamos los datos oslo IDA
if ($fase === 'ida') {
    foreach ($nombres as $i => $nombre) {
        $_SESSION['reserva_temp']['datos_pasajeros'][$i] = [
            'nombre' => $nombre,
            'apellido' => $apellidos[$i]
        ];
    }
    $_SESSION['reserva_temp']['asientos_ida'] = $asientos;
} else {
    // Si es con VUELta
    $_SESSION['reserva_temp']['asientos_vuelta'] = $asientos;
}

if ($fase === 'ida' && $tipoViaje === 'redondo') {
    //redirigimos para seleccionar asiento vuelta
    header('Location: pasajeros.php?tramo=vuelta');
    exit;
} else {
    //Si es sencillo o terminamos la vuelta, NExt
    header('Location: pago.php');
    exit;
}
?>