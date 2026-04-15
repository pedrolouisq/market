<?php
$pageTitle = 'Configuración';
$currentPage = 'configuracion';
require_once 'layout.php';

$msg = ''; $msgType = 'success';

// Simulación de guardado de configuraciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = '¡Configuración guardada correctamente!';
}
?>

<?php if ($msg): ?>
<div class="flash-msg flash-<?= $msgType ?>">
    <i class="fas <?= $msgType === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
    <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<div class="page-header animate-in">
    <div>
        <h1>Configuración</h1>
        <p>Ajusta las preferencias de tu cuenta y de la aplicación</p>
    </div>
</div>

<div class="account-grid animate-in">
    <div>
        <!-- Preferencias de la App -->
        <div class="form-card animate-in" style="margin-bottom:20px">
            <h3 class="form-card-title"><i class="fas fa-sliders-h"></i> Preferencias de Visualización</h3>
            <form method="POST" action="configuracion.php">
                <div class="form-group">
                    <label>Modo de Color</label>
                    <select class="form-input">
                        <option value="dark" selected>Modo Oscuro (Predeterminado)</option>
                        <option value="light">Modo Claro</option>
                        <option value="system">Seguir sistema</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Moneda Predeterminada</label>
                    <select class="form-input">
                        <option value="COP" selected>Peso Colombiano (COP)</option>
                        <option value="USD">Dólar (USD)</option>
                        <option value="EUR">Euro (EUR)</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Guardar Preferencias</button>
                </div>
            </form>
        </div>

        <!-- Notificaciones -->
        <div class="form-card animate-in">
            <h3 class="form-card-title"><i class="fas fa-bell"></i> Notificaciones</h3>
            <form method="POST" action="configuracion.php">
                <div class="form-group">
                    <label class="checkbox-container">
                        Recibir alertas de precios bajos
                        <input type="checkbox" checked>
                        <span class="checkmark"></span>
                    </label>
                </div>
                <div class="form-group" style="margin-top:10px">
                    <label class="checkbox-container">
                        Resumen semanal por correo
                        <input type="checkbox">
                        <span class="checkmark"></span>
                    </label>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Guardar Notificaciones</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ayuda y Soporte -->
    <div class="form-card animate-in" style="height: fit-content;">
        <h3 class="form-card-title"><i class="fas fa-question-circle"></i> Ayuda y Soporte</h3>
        <p style="color:var(--text-secondary); font-size:14px; margin-bottom: 20px;">
            Si tienes dudas o problemas con el uso de Market Comparison, puedes contactarnos.
        </p>
        <ul style="list-style:none; padding:0; font-size:14px;">
            <li style="margin-bottom:12px; display:flex; align-items:center; gap:10px; color:var(--text-secondary);">
                <i class="fas fa-book" style="color:var(--accent-green)"></i> Guía de usuario
            </li>
            <li style="margin-bottom:12px; display:flex; align-items:center; gap:10px; color:var(--text-secondary);">
                <i class="fas fa-envelope" style="color:var(--accent-green)"></i> soporte@market.com
            </li>
            <li style="margin-bottom:12px; display:flex; align-items:center; gap:10px; color:var(--text-secondary);">
                <i class="fas fa-info-circle" style="color:var(--accent-green)"></i> Versión 1.0.0
            </li>
        </ul>
    </div>
</div>

<style>
/* Estilos extra para settings */
.checkbox-container {
    display: block;
    position: relative;
    padding-left: 35px;
    margin-bottom: 12px;
    cursor: pointer;
    font-size: 14px;
    color: var(--text-secondary);
    user-select: none;
}
.checkbox-container input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
}
.checkmark {
    position: absolute;
    top: 0;
    left: 0;
    height: 20px;
    width: 20px;
    background-color: var(--bg-input);
    border: 1px solid var(--border-light);
    border-radius: 4px;
}
.checkbox-container:hover input ~ .checkmark {
    background-color: rgba(108, 60, 224, 0.1);
}
.checkbox-container input:checked ~ .checkmark {
    background-color: var(--accent-green);
}
.checkmark:after {
    content: "";
    position: absolute;
    display: none;
}
.checkbox-container input:checked ~ .checkmark:after {
    display: block;
}
.checkbox-container .checkmark:after {
    left: 7px;
    top: 3px;
    width: 5px;
    height: 10px;
    border: solid #000;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}
</style>

<?php require_once 'layout_end.php'; ?>
