<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Helpers/FlightGenerator.php'; 

class FlightController {
    
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    //Aeropuertos para el menu despelegable
    public function getAllAirports() {
        try {
            $stmt = $this->pdo->query("SELECT id, codigo_iata, nombre, ciudad FROM aeropuertos ORDER BY ciudad ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error obteniendo aeropuertos: " . $e->getMessage());
            return [];
        }
    }

    //La web y movil deben mostrar lo mismo
    public function findFlights($originId, $destId, $dateStr, $passengers) {
        if ($originId == $destId) return [];
        return FlightGenerator::generarVuelos($originId, $destId, $dateStr, 'Turista', $this->pdo);
    }

    public function getOrCreateFlight($flightData) {
        // Verificamossi ya existe (por número y fecha)
        $stmt = $this->pdo->prepare("SELECT id FROM vuelos WHERE numero_vuelo = ? AND hora_salida = ?");
        $stmt->execute([$flightData['numero_vuelo'], $flightData['hora_salida']]);
        $existingId = $stmt->fetchColumn();

        if ($existingId) {
            return $existingId;
        }

        // Insertar si es nuevo
        $stmtInsert = $this->pdo->prepare("
            INSERT INTO vuelos 
            (numero_vuelo, aeropuerto_origen_id, aeropuerto_destino_id, hora_salida, hora_llegada, id_avion, precio_base)
            VALUES (:num, :orig, :dest, :salida, :llegada, :avion, :precio)
        ");
        
        $stmtInsert->execute([
            'num'     => $flightData['numero_vuelo'],
            'orig'    => $flightData['aeropuerto_origen_id'],
            'dest'    => $flightData['aeropuerto_destino_id'],
            'salida'  => $flightData['hora_salida'],
            'llegada' => $flightData['hora_llegada'],
            'avion'   => $flightData['id_avion'],
            'precio'  => $flightData['precio_base']
        ]);

        return $this->pdo->lastInsertId();
    }
}
?>