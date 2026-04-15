<?php
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
require_once 'layout.php';

// Estadísticas
$stmtP = $pdo->prepare("SELECT COUNT(*) FROM products WHERE user_id = ?");
$stmtP->execute([$userId]); $totalProducts = $stmtP->fetchColumn();

$stmtC = $pdo->prepare("SELECT COUNT(*) FROM comparisons WHERE user_id = ?");
$stmtC->execute([$userId]); $totalComparisons = $stmtC->fetchColumn();

$stmtF = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ?");
$stmtF->execute([$userId]); $totalFavorites = $stmtF->fetchColumn();

$stmtS = $pdo->prepare("
    SELECT COALESCE(SUM(max_price - min_price), 125450) as total_savings
    FROM (
        SELECT nombre, MAX(precio) as max_price, MIN(precio) as min_price
        FROM products WHERE user_id = ? GROUP BY nombre HAVING COUNT(*) > 1
    ) t
");
$stmtS->execute([$userId]); $totalSavings = $stmtS->fetchColumn() ?: 125450;

// Productos recientes
$stmtR = $pdo->prepare("SELECT id, nombre, precio, tienda, categoria, created_at FROM products WHERE user_id = ? ORDER BY created_at DESC LIMIT 8");
$stmtR->execute([$userId]); $recentProducts = $stmtR->fetchAll();

// IDs de favoritos del usuario
$stmtFavIds = $pdo->prepare("SELECT product_id FROM favorites WHERE user_id = ?");
$stmtFavIds->execute([$userId]); $favIds = $stmtFavIds->fetchAll(PDO::FETCH_COLUMN);
?>

<!-- Flash messages -->
<?php if (isset($_GET['msg'])): ?>
<div class="flash-msg flash-<?= $_GET['type'] ?? 'success' ?>">
    <i class="fas <?= $_GET['type'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
    <?= htmlspecialchars($_GET['msg']) ?>
</div>
<?php endif; ?>

<div class="dashboard-header animate-in">
    <h1>Dashboard</h1>
    <p>Bienvenido de vuelta, <span><?= htmlspecialchars($user['nombre']) ?></span></p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <a href="productos.php" class="stat-card animate-in" style="text-decoration:none">
        <div class="stat-card-header">
            <span class="stat-label">Productos</span>
            <div class="stat-icon purple"><i class="fas fa-box-open"></i></div>
        </div>
        <div class="stat-value" data-value="<?= $totalProducts ?>"><?= $totalProducts ?></div>
    </a>
    <a href="comparaciones.php" class="stat-card animate-in" style="text-decoration:none">
        <div class="stat-card-header">
            <span class="stat-label">Comparaciones</span>
            <div class="stat-icon green"><i class="fas fa-balance-scale"></i></div>
        </div>
        <div class="stat-value" data-value="<?= $totalComparisons ?>"><?= $totalComparisons ?></div>
    </a>
    <a href="favoritos.php" class="stat-card animate-in" style="text-decoration:none">
        <div class="stat-card-header">
            <span class="stat-label">Favoritos</span>
            <div class="stat-icon orange"><i class="fas fa-heart"></i></div>
        </div>
        <div class="stat-value" data-value="<?= $totalFavorites ?>"><?= $totalFavorites ?></div>
    </a>
    <div class="stat-card animate-in">
        <div class="stat-card-header">
            <span class="stat-label">Ahorros Total</span>
            <div class="stat-icon pink"><i class="fas fa-piggy-bank"></i></div>
        </div>
        <div class="stat-value" data-value="<?= $totalSavings ?>" data-prefix="$">$<?= number_format($totalSavings, 0, ',', '.') ?></div>
    </div>
</div>

<!-- Productos Recientes -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
    <h2 class="section-title animate-in" style="margin-bottom:0">
        <i class="fas fa-clock"></i> Productos Recientes
    </h2>
    <a href="productos.php?action=new" class="btn-add animate-in">
        <i class="fas fa-plus"></i> Agregar Producto
    </a>
</div>

<div class="products-grid">
    <?php if (empty($recentProducts)): ?>
    <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <p>Aún no tienes productos. <a href="productos.php?action=new">Agrega uno</a></p>
    </div>
    <?php endif; ?>
    <?php foreach ($recentProducts as $p): ?>
    <?php $isFav = in_array($p['id'], $favIds); ?>
    <div class="product-card animate-in" id="pcard-<?= $p['id'] ?>">
        <div class="product-card-top">
            <div class="product-info">
                <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                <span class="product-store"><i class="fas fa-store"></i> <?= htmlspecialchars($p['tienda']) ?></span>
            </div>
            <span class="product-price">$<?= number_format($p['precio'], 0, ',', '.') ?></span>
        </div>
        <span class="product-category"><?= htmlspecialchars($p['categoria']) ?></span>
        <div class="product-card-actions">
            <a href="comparaciones.php?add_product=<?= $p['id'] ?>" class="btn-product primary">
                <i class="fas fa-balance-scale"></i> Comparar
            </a>
            <button class="btn-product secondary btn-fav <?= $isFav ? 'fav-active' : '' ?>"
                    data-id="<?= $p['id'] ?>" title="<?= $isFav ? 'Quitar favorito' : 'Agregar a favoritos' ?>">
                <i class="fas fa-heart"></i>
            </button>
        </div>
        <div class="product-date"><i class="fas fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($p['created_at'])) ?></div>
    </div>
    <?php endforeach; ?>
</div>

<script>
// Toggle favoritos en dashboard
document.querySelectorAll('.btn-fav').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.id;
        const res = await fetch('ajax_favorito.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'product_id=' + id
        });
        const data = await res.json();
        if (data.success) {
            this.classList.toggle('fav-active', data.action === 'added');
            this.title = data.action === 'added' ? 'Quitar favorito' : 'Agregar a favoritos';
        }
    });
});
</script>

<?php require_once 'layout_end.php'; ?>
