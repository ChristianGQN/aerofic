<?php
// Configuración inicial y validación de sesión
require_once 'src/config.php';
require_once 'src/Vistas/header.php';

if (!isset($_SESSION['busqueda_actual'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$busqueda = $_SESSION['busqueda_actual'];
$criterios = $busqueda['criterios'];
$numPasajeros = intval($criterios['pasajeros']);

// Gestión de la persistencia (Datos temporales de la reserva)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['precio_final'])) {
    $_SESSION['reserva_temp'] = [
        'tarifa_tipo' => $_POST['tarifa_seleccionada'],
        'precio_acumulado' => floatval($_POST['precio_final']),
        'asientos_ida' => [],
        'asientos_vuelta' => [],
        'datos_pasajeros' => []
    ];
    $fase = 'ida';
} elseif (isset($_SESSION['reserva_temp'])) {
    $fase = $_GET['tramo'] ?? 'ida';
} else {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$idxSeleccionado = $_SESSION['indice_vuelo_seleccionado'] ?? 0;

// Determinación del vuelo actual (Ida o Regreso)
if ($fase === 'vuelta') {
    if (isset($busqueda['resultados_vuelta']) && !empty($busqueda['resultados_vuelta'])) {
        $vueloActual = $busqueda['resultados_vuelta'][0];
    } else {
        $vueloIda = $busqueda['resultados_ida'][$idxSeleccionado];
        $fechaRegresoYMD = !empty($criterios['fecha_regreso']) 
            ? $criterios['fecha_regreso'] 
            : date('Y-m-d', strtotime($vueloIda['hora_llegada'] . ' +3 days'));

        require_once 'src/Helpers/FlightGenerator.php';
        $vuelosGenerados = FlightGenerator::generarVuelos(
            $vueloIda['aeropuerto_destino_id'], 
            $vueloIda['aeropuerto_origen_id'], 
            $fechaRegresoYMD,
            $criterios['clase'] ?? 'Turista', 
            $pdo
        );
        
        $vueloActual = !empty($vuelosGenerados) ? $vuelosGenerados[0] : $vueloIda;
        if (empty($vuelosGenerados)) $vueloActual['numero_vuelo'] = 'AFCO9999';
    }
    
    $tituloTramo = "Vuelo de Regreso";
} else {
    $vueloActual = $busqueda['resultados_ida'][$idxSeleccionado];
    $tituloTramo = "Vuelo de Ida";
    $fase = 'ida';
}

$origen = $vueloActual['origen_iata'];
$destino = $vueloActual['destino_iata'];

// Consulta de disponibilidad de asientos en tiempo real
$ocupadosDB = [];
try {
    $sql = "SELECT ar.numero_asiento 
            FROM asientos_reservados ar
            JOIN vuelos v ON ar.id_vuelo = v.id
            WHERE v.numero_vuelo = ? AND v.hora_salida = ?";
    
    $stmt = $pdo->prepare($sql);
    $fechaSalidaSQL = date('Y-m-d H:i:s', strtotime($vueloActual['hora_salida']));
    $stmt->execute([$vueloActual['numero_vuelo'], $fechaSalidaSQL]);
    $ocupadosDB = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    error_log("Error buscando asientos: " . $e->getMessage());
}

// Configuración visual del mapa de asientos
$configAvion = [
    'modelo' => $vueloActual['avion_modelo'] ?? 'Aeronave asignada', 
    'filas' => 20,
    'distribucion' => '3-3',
    'ocupados' => $ocupadosDB 
];
$grupos = explode('-', $configAvion['distribucion']);
$letras = range('A', 'Z');
?>

<div class="container my-4">
    <div class="text-center mb-5">
        <h2 class="section-title mb-3">Elige tus asientos</h2>
        <div class="flight-route-header">
            <span class="tramo-badge"><?php echo $tituloTramo; ?></span>
            <span class="route-codes">
                <?php echo $origen; ?> <i class="fa-solid fa-arrow-right mx-2 text-accent"></i> <?php echo $destino; ?>
            </span>
            <span class="plane-info text-muted">
                • <i class="fa-solid fa-plane me-1"></i> <?php echo $configAvion['modelo']; ?>
            </span>
        </div>
    </div>

    <form id="form-asientos" action="procesar_tramo.php" method="POST">
        <input type="hidden" name="fase_actual" value="<?php echo $fase; ?>">
        <input type="hidden" name="tipo_viaje" value="<?php echo $criterios['tipo_vuelo']; ?>">
        
        <div class="seat-selection-layout">
            <div class="passenger-panel">
                <div class="card p-3 sticky-panel">
                    <h4 class="mb-3">Pasajeros</h4>
                    <div class="alert alert-info text-xs mb-3">
                        <i class="fa-solid fa-circle-info"></i> Usa nombres oficiales para evitar problemas en el abordaje.
                    </div>

                    <div class="passenger-list">
                        <?php for ($i = 1; $i <= $numPasajeros; $i++): 
                            $nombrePrevio = $_SESSION['reserva_temp']['datos_pasajeros'][$i]['nombre'] ?? '';
                            $apellidoPrevio = $_SESSION['reserva_temp']['datos_pasajeros'][$i]['apellido'] ?? '';
                            $readonly = ($fase === 'vuelta') ? 'readonly' : ''; 
                        ?>
                            <div class="pax-card <?php echo $i === 1 ? 'active' : ''; ?>" 
                                 data-id="pax_<?php echo $i; ?>" id="card_pax_<?php echo $i; ?>">
                                
                                <div class="pax-card-header">
                                    <div class="pax-identity">
                                        <div class="pax-icon"><i class="fa-solid fa-user"></i></div>
                                        <span class="pax-label">Pasajero <?php echo $i; ?></span>
                                    </div>
                                    <span class="pax-seat-display">Sin asignar</span>
                                </div>

                                <div class="pax-inputs-container mt-3">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="text" name="nombres[<?php echo $i; ?>]" class="form-control-modern" placeholder="Nombre" value="<?php echo $nombrePrevio; ?>" <?php echo $readonly; ?> required>
                                        </div>
                                        <div class="col-6">
                                            <input type="text" name="apellidos[<?php echo $i; ?>]" class="form-control-modern" placeholder="Apellidos" value="<?php echo $apellidoPrevio; ?>" <?php echo $readonly; ?> required>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="asientos_seleccionados[<?php echo $i; ?>]" id="input_pax_<?php echo $i; ?>" required>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <div class="price-summary mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary w-100 mt-2 btn-lg shadow-sm">
                            <?php if ($fase === 'ida' && $criterios['tipo_vuelo'] === 'redondo'): ?>
                                Siguiente Vuelo <i class="fa-solid fa-plane-arrival ms-2"></i>
                            <?php else: ?>
                                Finalizar y Pagar <i class="fa-solid fa-check ms-2"></i>
                            <?php endif; ?>
                        </button>
                    </div>
                </div>
            </div>

            <div class="plane-panel">
                <div class="seat-map-container">
                    <div class="cockpit-nose"></div>
                    <div class="map-legend">
                        <div class="legend-item"><span class="box available"></span> Disponible</div>
                        <div class="legend-item"><span class="box selected"></span> Tu Selección</div>
                        <div class="legend-item"><span class="box occupied"></span> Ocupado</div>
                    </div>

                    <div class="seat-grid-fuselage">
                        <?php for ($f = 1; $f <= $configAvion['filas']; $f++): $idxLetra = 0; ?>
                            <div class="plane-row">
                                <div class="row-number"><?php echo $f; ?></div>
                                <?php foreach ($grupos as $gIndex => $cantidad): ?>
                                    <div class="seat-group">
                                        <?php for ($s = 0; $s < $cantidad; $s++):
                                            $letra = $letras[$idxLetra++];
                                            $asientoId = $f . $letra;
                                            $isOccupied = in_array($asientoId, $configAvion['ocupados']);
                                        ?>
                                            <div class="seat <?php echo $isOccupied ? 'occupied' : ''; ?>" data-seat="<?php echo $asientoId; ?>">
                                                <?php echo $letra; ?>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                    <?php if ($gIndex < count($grupos) - 1): ?><div class="aisle"></div><?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <div class="plane-tail"></div>
                </div>
            </div>
        </div>
    </form>
</div>

<div id="seat-config" data-first-pax="pax_1"></div>

<?php require_once 'src/Vistas/footer.php'; ?>