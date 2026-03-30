<?php
require_once 'src/config.php';
require_once 'src/Controladores/FlightController.php';

$flightController = new FlightController();
$airports = $flightController->getAllAirports();
$isLoggedIn = isset($_SESSION['user_id']);

require_once 'src/Vistas/header.php';
?>

<div id="auth-status-provider" data-logged-in="<?php echo $isLoggedIn ? 'true' : 'false'; ?>"></div>

<div class="hero-section">
    <div class="hero-text-content">
        <p class="hero-subtitle-elegant">Descubra una experiencia superior en</p>
        <h1 class="hero-title-condensed">CLASE BUSINESS</h1>
        <p class="hero-subtitle-elegant">con mayor espacio, servicio exclusivo y prioridad en cada etapa de su viaje.</p>
        
        <button type="button" class="btn-hero-red">Más Información</button>
    </div>
    <div class="search-container emirates-style collapsed" id="main-search-container">
        
        <div class="search-summary-view" id="search-summary-trigger">
            <div class="summary-pill">
                <i class="fa-solid fa-plane-departure text-accent"></i> Buscar Vuelos
            </div>
            <div class="summary-pill">
                <i class="fa-solid fa-briefcase text-muted"></i> Mis Viajes
            </div>
            <div class="summary-action">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>

        <div class="search-expanded-content">
            
            <div class="tab-container">
                <button id="btnMostrarBuscar" class="tab-button active">
                    <i class="fa-solid fa-plane-departure"></i> Buscar Vuelos
                </button>
                <button id="btnMostrarGestionar" class="tab-button">
                    <i class="fa-solid fa-briefcase"></i> Mis Viajes
                </button>
            </div>

            <div id="seccionBuscar" class="tab-content">
                <h2 class="search-title">Reserva tu próximo viaje</h2>
                <form action="buscar.php" method="POST" class="flight-search-form" id="form-busqueda">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">

                    <div class="trip-type-selector">
                        <label class="trip-option">
                            <input type="radio" name="tipo_vuelo" value="redondo" checked id="radioRedondo">
                            <span>Viaje Redondo</span>
                        </label>
                        <label class="trip-option">
                            <input type="radio" name="tipo_vuelo" value="sencillo" id="radioSencillo">
                            <span>Viaje Sencillo</span>
                        </label>
                    </div>

                    <div class="form-row">
                        <div class="form-group airport-selector-group">
                            <label class="input-label">Aeropuerto de salida</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-plane-departure input-icon"></i>
                                <button type="button" class="input-like-button popover-trigger" data-target-popover="origen-popover">
                                    <span id="origen-display-text" class="placeholder-text">Selecciona origen</span>
                                </button>
                                <input type="hidden" name="origen_id" id="origen_id" required>
                            </div>
                            <div id="origen-popover" class="popover-panel airport-popover">
                                <div class="popover-search">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text" class="airport-search-input" data-list-id="origen-list" placeholder="Buscar ciudad..." autocomplete="off">
                                </div>
                                <ul id="origen-list" class="airport-list">
                                    <?php foreach ($airports as $a): ?>
                                        <li data-value="<?php echo $a['id']; ?>" 
                                            data-text="<?php echo htmlspecialchars($a['ciudad']) . " (" . $a['codigo_iata'] . ")"; ?>" 
                                            data-search="<?php echo strtolower($a['ciudad'] . ' ' . $a['codigo_iata'] . ' ' . $a['nombre']); ?>">
                                            <div class="airport-code"><?php echo $a['codigo_iata']; ?></div>
                                            <div class="airport-info">
                                                <strong><?php echo htmlspecialchars($a['ciudad']); ?></strong>
                                                <span><?php echo htmlspecialchars($a['nombre']); ?></span>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="form-group airport-selector-group">
                            <label class="input-label">Aeropuerto de llegada</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-plane-arrival input-icon"></i>
                                <button type="button" class="input-like-button popover-trigger" data-target-popover="destino-popover">
                                    <span id="destino-display-text" class="placeholder-text">Selecciona destino</span>
                                </button>
                                <input type="hidden" name="destino_id" id="destino_id" required>
                            </div>
                            <div id="destino-popover" class="popover-panel airport-popover">
                                <div class="popover-search">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text" class="airport-search-input" data-list-id="destino-list" placeholder="Buscar ciudad..." autocomplete="off">
                                </div>
                                <ul id="destino-list" class="airport-list">
                                    <?php foreach ($airports as $a): ?>
                                        <li data-value="<?php echo $a['id']; ?>" 
                                            data-text="<?php echo htmlspecialchars($a['ciudad']) . " (" . $a['codigo_iata'] . ")"; ?>" 
                                            data-search="<?php echo strtolower($a['ciudad'] . ' ' . $a['codigo_iata'] . ' ' . $a['nombre']); ?>">
                                            <div class="airport-code"><?php echo $a['codigo_iata']; ?></div>
                                            <div class="airport-info">
                                                <strong><?php echo htmlspecialchars($a['ciudad']); ?></strong>
                                                <span><?php echo htmlspecialchars($a['nombre']); ?></span>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="form-row second-row">
                        <div class="form-group date-group">
                            <label class="input-label">Fechas de viaje</label>
                            <div class="date-inputs-wrapper">
                                <div class="date-field">
                                    <i class="fa-regular fa-calendar input-icon"></i>
                                    <input type="text" id="fecha_salida" name="fecha_salida" class="input-transparent datepicker" placeholder="Ida" required autocomplete="off">
                                </div>
                                <div class="date-separator" id="separador_fecha"></div>
                                <div class="date-field" id="campo_fecha_regreso">
                                    <input type="text" id="fecha_regreso" name="fecha_regreso" class="input-transparent datepicker" placeholder="Vuelta" autocomplete="off">
                                </div>
                            </div>
                        </div>

                        <div class="form-group passenger-group">
                            <label class="input-label">Pasajeros y Clase</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-user-group input-icon"></i>
                                <button type="button" class="input-like-button popover-trigger" data-target-popover="passenger-popover">
                                    <span id="passenger-display-text">1 Adulto, Turista</span>
                                </button>
                                <input type="hidden" name="clase" id="input_clase" value="Turista">
                                <input type="hidden" name="adultos" id="input_adultos" value="1">
                                <input type="hidden" name="ninos" id="input_ninos" value="0">
                                <input type="hidden" name="bebes" id="input_bebes" value="0">
                                <input type="hidden" name="pasajeros" id="input_total_pasajeros" value="1">
                            </div>
                            <div id="passenger-popover" class="popover-panel passenger-popover">
                                <div class="popover-section-title">Clase de Cabina</div>
                                <div class="class-pills">
                                    <label class="class-option active" onclick="seleccionarClase(this, 'Turista')">Turista</label>
                                    <label class="class-option" onclick="seleccionarClase(this, 'Business')">Business</label>
                                    <label class="class-option" onclick="seleccionarClase(this, 'Primera')">Primera</label>
                                </div>
                                <hr class="popover-divider">
                                <div class="stepper-row">
                                    <div class="stepper-label"><strong>Adultos</strong><span>18+ años</span></div>
                                    <div class="stepper-controls">
                                        <button type="button" class="stepper-btn" onclick="updatePax('adultos', -1)">-</button>
                                        <span class="stepper-value" id="view_adultos">1</span>
                                        <button type="button" class="stepper-btn" onclick="updatePax('adultos', 1)">+</button>
                                    </div>
                                </div>
                                <div class="stepper-row">
                                    <div class="stepper-label"><strong>Niños</strong><span>2 - 17 años</span></div>
                                    <div class="stepper-controls">
                                        <button type="button" class="stepper-btn" onclick="updatePax('ninos', -1)">-</button>
                                        <span class="stepper-value" id="view_ninos">0</span>
                                        <button type="button" class="stepper-btn" onclick="updatePax('ninos', 1)">+</button>
                                    </div>
                                </div>
                                <div class="stepper-row">
                                    <div class="stepper-label"><strong>Bebés</strong><span>0 - 24 meses</span></div>
                                    <div class="stepper-controls">
                                        <button type="button" class="stepper-btn" onclick="updatePax('bebes', -1)">-</button>
                                        <span class="stepper-value" id="view_bebes">0</span>
                                        <button type="button" class="stepper-btn" onclick="updatePax('bebes', 1)">+</button>
                                    </div>
                                </div>
                                <p class="pax-warning" id="pax-warning-msg" style="display:none;"></p>
                                <div class="popover-footer mt-1">
                                    <button type="button" class="btn-popover-done" onclick="closeAllPopovers()">Listo</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-search-flights">
                            Buscar Vuelos <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div id="seccionGestionar" class="tab-content hidden">
                <h2 class="search-title">Gestiona tu reserva</h2>
                <form method="POST" class="gestion-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="input-label">Código de Reserva</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-ticket input-icon"></i>
                                <input type="text" name="codigo_reserva" class="input-like-button" placeholder="Ej: AF-A1B2C3" required>
                            </div>
                        </div>
                    </div>
                    <div class="gestion-actions">
                        <button type="submit" formaction="checkIn.php" class="btn-search-flights btn-secondary">
                            <i class="fa-solid fa-check-to-slot me-2"></i> Ir al Check-in
                        </button>
                        <button type="submit" formaction="cambiar_asientos.php" class="btn-search-flights btn-secondary">
                            <i class="fa-solid fa-chair me-2"></i> Cambiar Asientos
                        </button>
                    </div>
                </form>
            </div>
            
            <button type="button" class="btn-close-search" id="btn-close-search">
                <i class="fa-solid fa-chevron-up"></i> Ocultar buscador
            </button>

        </div>
    </div>
</div>

<section class="featured-destinations container">
    <h2 class="section-heading">Destinos destacados desde <strong>México</strong></h2>

    <div class="destinations-grid">
        <a href="infoMiami.php" class="destination-card">
            <div class="card-img-wrapper">
                <img src="https://i.postimg.cc/KjxqNwyR/miami.jpg" alt="Miami, Florida">
            </div>
            <div class="card-content">
                <span class="country-label">FLORIDA</span>
                <h3 class="city-title">Miami</h3>
                <p class="card-action">Descúbralo por usted mismo</p>
            </div>
        </a>

        <a href="infoCalifornia.php" class="destination-card">
            <div class="card-img-wrapper">
                <img src="https://i.postimg.cc/Gtd7QV1h/la.jpg" alt="Los Ángeles, California">
            </div>
            <div class="card-content">
                <span class="country-label">CALIFORNIA</span>
                <h3 class="city-title">Los Ángeles</h3>
                <p class="card-action">Descúbralo por usted mismo</p>
            </div>
        </a>

        <a href="infoChicago.php" class="destination-card">
            <div class="card-img-wrapper">
                <img src="https://i.postimg.cc/tJpS5wHb/chicago.jpg" alt="Chicago, Illinois">
            </div>
            <div class="card-content">
                <span class="country-label">ILLINOIS</span>
                <h3 class="city-title">Chicago</h3>
                <p class="card-action">Descúbralo por usted mismo</p>
            </div>
        </a>

        <a href="infoCancun.php" class="destination-card">
            <div class="card-img-wrapper">
                <img src="https://i.postimg.cc/Zn47c2hY/cancun.jpg" alt="Cancún, Quintana Roo">
            </div>
            <div class="card-content">
                <span class="country-label">Quintana Roo</span>
                <h3 class="city-title">Cancún</h3>
                <p class="card-action">Descúbralo por usted mismo</p>
            </div>
        </a>
    </div>

    <div class="destinations-footer">
        <a href="masDestinos.php" class="btn-outline-dark">Más destinos</a>
    </div>
</section>

<section class="loyalty-banner-section">
    <div class="loyalty-content">
        <span class="loyalty-label">AeroFIC Rewards+</span>
        <h2 class="loyalty-title">Mejore sus ventajas con Rewards+</h2>
        <p class="loyalty-desc">Elija uno de los tres paquetes repletos de lo que más le gusta, desde accesos a salas VIP y franquicia de equipaje adicional, hasta tarifas y descuentos exclusivos de Efectivo + Horas.</p>
        <a href="aeroficPlus.php" class="btn-loyalty">Más información</a>
    </div>
</section>

<section class="experience-section">
    <div class="experience-header">
        <h2 class="experience-title">Haga que su viaje sea inolvidable</h2>
        <p class="experience-subtitle">Conozca la experiencia AeroFIC y organice un viaje inolvidable más allá de su vuelo.</p>
    </div>

    <div class="experience-grid container">
        <a href="infoNueva.php" class="main-exp-card">
            <div class="exp-text-top">
                <span class="exp-label">NUEVA YORK</span>
                <h3>Descubra Nueva York</h3>
                <span class="exp-link">Más información</span>
            </div>
            <div class="exp-img-bottom">
                <img src="https://i.postimg.cc/6qtj0gNG/new-Yor.jpg" alt="Descubra Nueva York">
            </div>
        </a>

        <div class="cabins-grid">
            <a href="primeraClase.php" class="cabin-card">
                <div class="cabin-text">
                    <span class="cabin-label">CARACTERÍSTICAS DE LAS CABINAS</span>
                    <h4>Primera clase</h4>
                    <span class="exp-link red-link">Más información</span>
                </div>
                <img src="https://i.postimg.cc/T1f79FXy/premiu.avif" alt="Primera Clase">
            </a>
            
            <a href="business.php" class="cabin-card">
                <div class="cabin-text">
                    <span class="cabin-label">CARACTERÍSTICAS DE LAS CABINAS</span>
                    <h4>Clase Business</h4>
                    <span class="exp-link red-link">Más información</span>
                </div>
                <img src="https://i.postimg.cc/fyD2Kphk/otra.avif" alt="Clase Business">
            </a>

            <a href="turistaPremium.php" class="cabin-card">
                <div class="cabin-text">
                    <span class="cabin-label">CARACTERÍSTICAS DE LAS CABINAS</span>
                    <h4>Turista Premium</h4>
                    <span class="exp-link red-link">Más información</span>
                </div>
                <img src="https://i.postimg.cc/8cNKH9Vf/primera.avif" alt="Turista Premium">
            </a>

            <a href="turista.php" class="cabin-card">
                <div class="cabin-text">
                    <span class="cabin-label">CARACTERÍSTICAS DE LAS CABINAS</span>
                    <h4>Clase Turista</h4>
                    <span class="exp-link red-link">Más información</span>
                </div>
                <img src="https://i.postimg.cc/qq4bLSd3/turista.avif" alt="Clase Turista">
            </a>
        </div>
    </div>
</section>

<div id="modal-auth-required" class="modal-overlay" style="display: none;">
    <div class="modal-card bounce-in">
        <div class="modal-icon-info">
            <i class="fa-solid fa-user-lock"></i>
        </div>
        
        <h3 class="modal-title">¡Inicia sesión para continuar!</h3>
        
        <p class="modal-desc">
            Para garantizar la seguridad de tu reserva y ofrecerte la mejor experiencia AeroFic, es necesario que ingreses a tu cuenta.
        </p>
        
        <div class="modal-actions">
            <a href="auth.php" class="btn-modal primary">
                <i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión
            </a>
            <button type="button" class="btn-modal secondary" id="btn-cerrar-auth">
                Seguir explorando
            </button>
        </div>
    </div>
</div>
<!-- jj -->
<?php require_once 'src/Vistas/footer.php'; ?>