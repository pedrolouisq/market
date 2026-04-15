<?php
$pageTitle = 'Mi Cuenta';
$currentPage = 'micuenta';
require_once 'layout.php';

$msg = ''; $msgType = 'success';

// --- ACTUALIZAR PERFIL ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    if (empty($nombre) || empty($email)) {
        $msg = 'El nombre y correo son obligatorios.'; $msgType = 'error';
    } else {
        $existing = $pdo->prepare("SELECT id FROM users WHERE email=? AND id != ?");
        $existing->execute([$email, $userId]);
        if ($existing->fetch()) {
            $msg = 'Ese correo ya está en uso por otra cuenta.'; $msgType = 'error';
        } else {
            $pdo->prepare("UPDATE users SET nombre=?, email=? WHERE id=?")->execute([$nombre, $email, $userId]);
            $_SESSION['user_nombre'] = $nombre; $_SESSION['user_email'] = $email;
            $user = getCurrentUser();
            $msg = '¡Perfil actualizado correctamente!';
        }
    }
}

// --- CAMBIAR CONTRASEÑA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_pass'])) {
    $current  = $_POST['current_password'] ?? '';
    $newPass  = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $dbUser = $pdo->prepare("SELECT password FROM users WHERE id=?");
    $dbUser->execute([$userId]); $dbUser = $dbUser->fetch();

    if (!password_verify($current, $dbUser['password'])) {
        $msg = 'La contraseña actual no es correcta.'; $msgType = 'error';
    } elseif (strlen($newPass) < 6) {
        $msg = 'La nueva contraseña debe tener al menos 6 caracteres.'; $msgType = 'error';
    } elseif ($newPass !== $confirm) {
        $msg = 'Las contraseñas no coinciden.'; $msgType = 'error';
    } else {
        $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($newPass, PASSWORD_DEFAULT), $userId]);
        $msg = '¡Contraseña actualizada correctamente!';
    }
}

// Estadísticas de la cuenta
$stmtStat = $pdo->prepare("SELECT
    (SELECT COUNT(*) FROM products WHERE user_id=?) as total_products,
    (SELECT COUNT(*) FROM comparisons WHERE user_id=?) as total_comparisons,
    (SELECT COUNT(*) FROM favorites WHERE user_id=?) as total_favorites
");
$stmtStat->execute([$userId, $userId, $userId]); $stats = $stmtStat->fetch();
?>

<?php if ($msg): ?>
<div class="flash-msg flash-<?= $msgType ?>">
    <i class="fas <?= $msgType === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
    <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<div class="page-header animate-in">
    <div>
        <h1>Mi Cuenta</h1>
        <p>Gestiona tu información personal y seguridad</p>
    </div>
</div>

<!-- Perfil + stats -->
<div class="account-grid animate-in">
    <!-- Tarjeta de perfil -->
    <div class="account-profile-card">
        <div class="profile-avatar-lg"><?= htmlspecialchars($initials) ?></div>
        <h2><?= htmlspecialchars($user['nombre']) ?></h2>
        <p style="color:var(--text-muted);font-size:14px"><?= htmlspecialchars($user['email']) ?></p>
        <p style="color:var(--text-muted);font-size:12px;margin-top:8px">
            <i class="fas fa-calendar"></i> Miembro desde <?= date('d/m/Y', strtotime($user['created_at'])) ?>
        </p>
        <div class="profile-stats">
            <div class="profile-stat"><strong><?= $stats['total_products'] ?></strong><span>Productos</span></div>
            <div class="profile-stat"><strong><?= $stats['total_comparisons'] ?></strong><span>Comparaciones</span></div>
            <div class="profile-stat"><strong><?= $stats['total_favorites'] ?></strong><span>Favoritos</span></div>
        </div>
    </div>

    <!-- Formularios -->
    <div>
        <!-- Editar perfil -->
        <div class="form-card animate-in" style="margin-bottom:20px">
            <h3 class="form-card-title"><i class="fas fa-user-edit"></i> Editar Perfil</h3>
            <form method="POST" action="micuenta.php">
                <input type="hidden" name="update_profile" value="1">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre" class="form-input" required value="<?= htmlspecialchars($user['nombre']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="email" class="form-input" required value="<?= htmlspecialchars($user['email']) ?>">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Guardar Cambios</button>
                </div>
            </form>
        </div>

        <!-- Cambiar contraseña -->
        <div class="form-card animate-in">
            <h3 class="form-card-title"><i class="fas fa-lock"></i> Cambiar Contraseña</h3>
            <form method="POST" action="micuenta.php">
                <input type="hidden" name="change_pass" value="1">
                <div class="form-group">
                    <label>Contraseña Actual</label>
                    <input type="password" name="current_password" class="form-input" placeholder="••••••••" required>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="new_password" class="form-input" placeholder="Mínimo 6 caracteres" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmar Nueva Contraseña</label>
                        <input type="password" name="confirm_password" class="form-input" placeholder="Repite la contraseña" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-key"></i> Cambiar Contraseña</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout_end.php'; ?>
