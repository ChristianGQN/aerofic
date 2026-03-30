<?php
session_start();
require_once 'src/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['edicion_reserva'])) {
    header('Location: index.php');
    exit;
}

$fase = $_POST['fase_actual'];
$nuevosAsientos = $_POST['asientos_seleccionados']; // Array [1=>'1A', 2=>'1B']
$datosEdicion = $_SESSION['edicion_reserva'];

// Actualizamos memoria
if ($fase === 'ida') {
    $_SESSION['edicion_reserva']['asientos_ida_new'] = $nuevosAsientos;
    
    // Si es redondo, vamos a la vuelta
    if ($datosEdicion['tipo_vuelo'] === 'redondo') {
        header('Location: cambiar_asientos.php?tramo=vuelta');
        exit;
    }
} else {
    // Estamos en la vuelta
    $_SESSION['edicion_reserva']['asientos_vuelta_new'] = $nuevosAsientos;
}

// Ahora si actualizamos la bd
try {
    $pdo->beginTransaction();
    
    $asientosIdaFinal = $_SESSION['edicion_reserva']['asientos_ida_new'];
    $asientosVueltaFinal = $_SESSION['edicion_reserva']['asientos_vuelta_new'] ?? [];
    
    $idReserva = $datosEdicion['id_reserva'];
    $idVueloIda = $datosEdicion['vuelo_ida']['id'];
    $idVueloVuelta = $datosEdicion['vuelo_vuelta']['id'] ?? null;

    foreach ($datosEdicion['datos_pasajeros'] as $i => $pax) {
        $idPaxDB = $pax['id_db'];
        
        // Actualizar Ida
        $asientoIda = $asientosIdaFinal[$i];

        // Opción UPDATE Directo:
        $sql = "UPDATE asientos_reservados SET numero_asiento = ?
                WHERE id_reserva = ? AND id_pasajero = ? AND id_vuelo = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$asientoIda, $idReserva, $idPaxDB, $idVueloIda]);

        // Si rowCount es 0, es porque solo mo lo cambio. Intentamos INSERT por si acaso.
        if ($stmt->rowCount() == 0) {
            // Verificar si ya existía pero era el mismo asiento (rowCount da 0 si no cambia)
            // Omitimos lógica compleja, asumimos que ya tenía asiento por la lógica de compra.
        }

        // Actualizar Vuelta (Si aplica)
        if ($idVueloVuelta && isset($asientosVueltaFinal[$i])) {
            $asientoVuelta = $asientosVueltaFinal[$i];
            $stmt->execute([$asientoVuelta, $idReserva, $idPaxDB, $idVueloVuelta]);
        }
    }

    $pdo->commit();
    unset($_SESSION['edicion_reserva']);

    // Redirigir limpiamente pasando el parámetro de éxito
    header("Location: checkIn.php?code=" . $datosEdicion['codigo'] . "&status=seats_updated");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error actualizando asientos: " . $e->getMessage();
}
?>