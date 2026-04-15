<?php
$pageTitle = 'Favoritos';
$currentPage = 'favoritos';
require_once 'layout.php';

// Quitar favorito
if (isset($_GET['remove'])) {
    $pid = intval($_GET['remove']);
    $pdo->prepare("DELETE FROM favorites WHERE user_id=? AND product_id=?")->execute([$userId, $pid]);
    header('Location: favoritos.php?msg=Eliminado+de+favoritos'); exit;
}

// Obtener favoritos con datos del producto
$stmt = $pdo->prepare("
    SELECT p.id, p.nombre, p.precio, p.tienda, p.categoria, p.descripcion, f.created_at as fav_date
    FROM favorites f
    JOIN products p ON f.product_id = p.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->execute([$userId]);
$favorites = $stmt->fetchAll();
?>

<?php if (isset($_GET['msg'])): ?>
<div class="flash-msg flash-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="page-header animate-in">
    <div>
        <h1>Favoritos</h1>
        <p><?= count($favorites) ?> producto<?= count($favorites) !== 1 ? 's' : '' ?> guardado<?= count($favorites) !== 1 ? 's' : '' ?></p>
    </div>
    <a href="productos.php" class="btn-add"><i class="fas fa-box-open"></i> Ver Productos</a>
</div>

<?php if (empty($favorites)): ?>
<div class="empty-state animate-in">
    <i class="fas fa-heart"></i>
    <h3>Sin favoritos</h3>
    <p>Guarda productos como favoritos desde <a href="productos.php">Productos</a> o el <a href="index.php">Dashboard</a>.</p>
</div>
<?php else: ?>
<div class="products-grid">
    <?php foreach ($favorites as $p): ?>
    <div class="product-card animate-in" id="fav-card-<?= $p['id'] ?>">
        <div class="product-card-top">
            <div class="product-info">
                <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                <span class="product-store"><i class="fas fa-store"></i> <?= htmlspecialchars($p['tienda']) ?></span>
            </div>
            <span class="product-price">$<?= number_format($p['precio'], 0, ',', '.') ?></span>
        </div>
        <span class="product-category"><?= htmlspecialchars($p['categoria']) ?></span>
        <?php if ($p['descripcion']): ?>
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px"><?= htmlspecialchars(mb_substr($p['descripcion'],0,80)) ?></p>
        <?php endif; ?>
        <div class="product-card-actions">
            <a href="comparaciones.php?add_product=<?= $p['id'] ?>" class="btn-product primary">
                <i class="fas fa-balance-scale"></i> Comparar
            </a>
            <button class="btn-product secondary btn-remove-fav fav-active"
                    data-id="<?= $p['id'] ?>" title="Quitar de favoritos">
                <i class="fas fa-heart"></i>
            </button>
        </div>
        <div class="product-date"><i class="fas fa-calendar-alt"></i> Guardado el <?= date('d/m/Y', strtotime($p['fav_date'])) ?></div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
document.querySelectorAll('.btn-remove-fav').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.id;
        const card = document.getElementById('fav-card-' + id);
        const res = await fetch('ajax_favorito.php', {
            method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'product_id='+id
        });
        const data = await res.json();
        if (data.success && data.action === 'removed') {
            card.style.opacity = '0'; card.style.transform = 'scale(0.95)';
            card.style.transition = 'all 0.3s';
            setTimeout(() => card.remove(), 300);
        }
    });
});
</script>

<?php require_once 'layout_end.php'; ?>
