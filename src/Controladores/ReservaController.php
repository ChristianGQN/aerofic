<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/FlightController.php';

// Clase para manejar la creación de reservas, persistencia de vuelos y asientos.
class ReservaController {
    
    private $pdo;
    private $flightController;

    public function __construct() {
        $this->pdo = Database::connect();
        $this->flightController = new FlightController();
    }

    // Para crear una reserva inicial en estado 'pendiente' y registrar pasajeros temporales.
    public function crearReservaInicial($userId, $flightData, $searchCriteria) {
        try {
            $this->pdo->beginTransaction();

            $realFlightId = $this->flightController->getOrCreateFlight($flightData);

            $totalPax = $searchCriteria['pasajeros'];
            $precioBase = floatval($flightData['precio_base']);
            $precioFinal = $precioBase * $totalPax;

            $stmtRes = $this->pdo->prepare("
                INSERT INTO reservas 
                (id_usuario, id_vuelo_ida, total_pasajeros, clase, adultos, precio_final, estado)
                VALUES (:uid, :fid, :total, :clase, :adultos, :precio, 'pendiente')
            ");
            
            $stmtRes->execute([
                'uid' => $userId,
                'fid' => $realFlightId,
                'total' => $totalPax,
                'clase' => $searchCriteria['clase'],
                'adultos' => $totalPax,
                'precio' => $precioFinal
            ]);
            
            $reservaId = $this->pdo->lastInsertId();

            $stmtPax = $this->pdo->prepare("INSERT INTO pasajeros (id_reserva, nombre, apellido) VALUES (?, ?, ?)");
            for ($i = 1; $i <= $totalPax; $i++) {
                $stmtPax->execute([$reservaId, "Pasajero", $i]);
            }

            $this->pdo->commit();
            return ['success' => true, 'reserva_id' => $reservaId];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error creando reserva: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error al procesar la solicitud.'];
        }
    }

    // Para obtener los pasajeros de una reserva para el mapa de asientos.
    public function getPasajeros($reservaId) {
        $stmt = $this->pdo->prepare("SELECT id, nombre, apellido FROM pasajeros WHERE id_reserva = ?");
        $stmt->execute([$reservaId]);
        return $stmt->fetchAll();
    }

    // Para obtener la lista de asientos ya ocupados en un vuelo específico.
    public function getAsientosOcupados($vueloId) {
        $stmt = $this->pdo->prepare("SELECT numero_asiento FROM asientos_reservados WHERE id_vuelo = ?");
        $stmt->execute([$vueloId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Para obtener la configuración técnica del avión (modelo y distribución).
    public function getConfiguracionAvion($vueloId) {
        $stmt = $this->pdo->prepare("
            SELECT a.modelo, a.distribucion_filas, a.capacidad_total 
            FROM vuelos v 
            JOIN aviones a ON v.id_avion = a.id 
            WHERE v.id = ?
        ");
        $stmt->execute([$vueloId]);
        return $stmt->fetch();
    }

    // validar y guardar la selección definitiva de asientos de los pasajeros.
    public function guardarSeleccionAsientos($reservaId, $vueloId, $asignaciones) {
        try {
            $this->pdo->beginTransaction();

            $stmtCheck = $this->pdo->prepare("SELECT estado FROM reservas WHERE id = ?");
            $stmtCheck->execute([$reservaId]);
            if ($stmtCheck->fetchColumn() !== 'pendiente') {
                throw new Exception("La reserva no está en estado válido.");
            }

            $stmtInsert = $this->pdo->prepare("
                INSERT INTO asientos_reservados (id_reserva, id_vuelo, id_pasajero, numero_asiento)
                VALUES (:rid, :vid, :pid, :seat)
            ");

            foreach ($asignaciones as $pasajeroId => $asiento) {
                if (empty($asiento)) throw new Exception("Todos los pasajeros deben tener asiento.");
                
                $stmtInsert->execute([
                    'rid' => $reservaId,
                    'vid' => $vueloId,
                    'pid' => $pasajeroId,
                    'seat' => $asiento
                ]);
            }

            $this->pdo->commit();
            return ['success' => true];

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            if ($e->getCode() == 23000) {
                return ['success' => false, 'message' => 'Uno de los asientos ya fue ocupado. Por favor elige otro.'];
            }
            return ['success' => false, 'message' => 'Error de base de datos.'];
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
?>