<?php
/**
 * Layout compartido - sidebar + topbar
 * Incluir en cada página del panel ANTES de usar las variables $pageTitle, $currentPage
 */
require_once __DIR__ . '/../config/database.php';
requireAuth();

$pdo = getDBConnection();
$user = getCurrentUser();
$userId = $_SESSION['user_id'];

// Iniciales del avatar
$initials = '';
foreach (explode(' ', $user['nombre']) as $part) {
    $initials .= mb_strtoupper(mb_substr($part, 0, 1));
}
$initials = mb_substr($initials, 0, 2) ?: 'U';

$pageTitle = $pageTitle ?? 'Dashboard';
$currentPage = $currentPage ?? 'dashboard';

$navItems = [
    ['id' => 'dashboard',     'label' => 'Dashboard',      'icon' => 'fa-th-large',      'href' => 'index.php'],
    ['id' => 'productos',     'label' => 'Productos',       'icon' => 'fa-box-open',       'href' => 'productos.php'],
    ['id' => 'comparaciones', 'label' => 'Comparaciones',   'icon' => 'fa-balance-scale',  'href' => 'comparaciones.php'],
    ['id' => 'favoritos',     'label' => 'Favoritos',       'icon' => 'fa-heart',          'href' => 'favoritos.php'],
    ['id' => 'micuenta',      'label' => 'Mi Cuenta',       'icon' => 'fa-user-circle',    'href' => 'micuenta.php'],
    ['id' => 'configuracion', 'label' => 'Configuración',   'icon' => 'fa-cog',            'href' => 'configuracion.php'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageTitle) ?> - Market Comparison">
    <title><?= htmlspecialchars($pageTitle) ?> - Market Comparison</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<div class="bg-effects">
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="index.php" class="sidebar-brand">
                <div class="sidebar-brand-icon"><i class="fas fa-chart-line"></i></div>
                <span class="sidebar-brand-text">Market Comparison</span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($navItems as $item): ?>
            <a href="<?= $item['href'] ?>" class="nav-item <?= $currentPage === $item['id'] ? 'active' : '' ?>" id="nav-<?= $item['id'] ?>">
                <i class="fas <?= $item['icon'] ?>"></i>
                <?= $item['label'] ?>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="../auth/logout.php" class="btn-logout" id="btnLogout">
                <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
                <span class="topbar-title">Market Comparison</span>
            </div>
            <div class="topbar-right">
                <button class="btn-icon" id="btnNotifications" title="Notificaciones"><i class="fas fa-bell"></i></button>
                <div class="user-pill" id="userPill">
                    <div class="user-avatar"><?= htmlspecialchars($initials) ?></div>
                    <span class="user-name"><?= htmlspecialchars($user['nombre']) ?></span>
                </div>
            </div>
        </header>

        <div class="dashboard-content">
