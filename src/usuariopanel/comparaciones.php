<?php
$pageTitle = 'Comparaciones';
$currentPage = 'comparaciones';
require_once 'layout.php';

$action = $_GET['action'] ?? 'list';
$compId = intval($_GET['id'] ?? 0);
$addProductId = intval($_GET['add_product'] ?? 0);

// --- CREAR NUEVA COMPARACION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_comp'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $desc   = trim($_POST['descripcion'] ?? '');
    if ($nombre) {
        $stmt = $pdo->prepare("INSERT INTO comparisons (user_id, nombre, descripcion) VALUES (?,?,?)");
        $stmt->execute([$userId, $nombre, $desc]);
        $newId = $pdo->lastInsertId();
        header("Location: comparaciones.php?action=view&id=$newId&msg=Comparacion+creada"); exit;
    }
}

// --- AGREGAR PRODUCTO A COMPARACION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_comp'])) {
    $cid = intval($_POST['comp_id']);
    $pid = intval($_POST['prod_id']);
    // Verificar propietario
    $own = $pdo->prepare("SELECT id FROM comparisons WHERE id=? AND user_id=?");
    $own->execute([$cid, $userId]);
    if ($own->fetch()) {
        // Verificar que no esté ya
        $dupChk = $pdo->prepare("SELECT id FROM comparison_items WHERE comparison_id=? AND product_id=?");
        $dupChk->execute([$cid, $pid]);
        if (!$dupChk->fetch()) {
            $pdo->prepare("INSERT INTO comparison_items (comparison_id, product_id) VALUES (?,?)")->execute([$cid, $pid]);
        }
    }
    header("Location: comparaciones.php?action=view&id=$cid"); exit;
}

// --- QUITAR PRODUCTO DE COMPARACION ---
if ($action === 'remove_item') {
    $itemId = intval($_GET['item_id']);
    $pdo->prepare("DELETE ci FROM comparison_items ci JOIN comparisons c ON ci.comparison_id=c.id WHERE ci.id=? AND c.user_id=?")->execute([$itemId, $userId]);
    header("Location: comparaciones.php?action=view&id=$compId"); exit;
}

// --- ELIMINAR COMPARACION ---
if ($action === 'delete' && $compId) {
    $pdo->prepare("DELETE FROM comparisons WHERE id=? AND user_id=?")->execute([$compId, $userId]);
    header('Location: comparaciones.php?msg=Comparacion+eliminada'); exit;
}

// --- VER COMPARACION ---
if ($action === 'view' && $compId) {
    $stmtC = $pdo->prepare("SELECT * FROM comparisons WHERE id=? AND user_id=?");
    $stmtC->execute([$compId, $userId]);
    $comp = $stmtC->fetch();
    if (!$comp) { header('Location: comparaciones.php'); exit; }

    $stmtItems = $pdo->prepare("
        SELECT ci.id as item_id, p.id as product_id, p.nombre, p.precio, p.tienda, p.categoria
        FROM comparison_items ci
        JOIN products p ON ci.product_id = p.id
        WHERE ci.comparison_id = ?
        ORDER BY p.precio ASC
    ");
    $stmtItems->execute([$compId]);
    $items = $stmtItems->fetchAll();

    // Productos del usuario no aún en esta comparación
    $stmtAvail = $pdo->prepare("
        SELECT p.id, p.nombre, p.precio, p.tienda
        FROM products p
        WHERE p.user_id = ?
        AND p.id NOT IN (SELECT product_id FROM comparison_items WHERE comparison_id = ?)
        ORDER BY p.nombre
    ");
    $stmtAvail->execute([$userId, $compId]);
    $available = $stmtAvail->fetchAll();

    // Si venimos con add_product desde otra página
    if ($addProductId) {
        $dupChk = $pdo->prepare("SELECT id FROM comparison_items WHERE comparison_id=? AND product_id=?");
        $dupChk->execute([$compId, $addProductId]);
        if (!$dupChk->fetch()) {
            $own = $pdo->prepare("SELECT id FROM products WHERE id=? AND user_id=?");
            $own->execute([$addProductId, $userId]);
            if ($own->fetch()) {
                $pdo->prepare("INSERT INTO comparison_items (comparison_id, product_id) VALUES (?,?)")->execute([$compId, $addProductId]);
                header("Location: comparaciones.php?action=view&id=$compId"); exit;
            }
        }
    }
}

// --- LISTAR ---
$stmtList = $pdo->prepare("
    SELECT c.*, COUNT(ci.id) as total_items
    FROM comparisons c
    LEFT JOIN comparison_items ci ON c.id = ci.comparison_id
    WHERE c.user_id = ?
    GROUP BY c.id
    ORDER BY c.created_at DESC
");
$stmtList->execute([$userId]);
$comparisons = $stmtList->fetchAll();

// Mis productos para el selector de agregar a comparación
$stmtMyProds = $pdo->prepare("SELECT id, nombre, precio, tienda FROM products WHERE user_id = ? ORDER BY nombre");
$stmtMyProds->execute([$userId]);
$myProducts = $stmtMyProds->fetchAll();
?>

<?php if (isset($_GET['msg'])): ?>
<div class="flash-msg flash-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<?php if ($action === 'view' && isset($comp)): ?>
<!-- ===== VER COMPARACION ===== -->
<div class="page-header animate-in">
    <div>
        <h1><?= htmlspecialchars($comp['nombre']) ?></h1>
        <p><?= $comp['descripcion'] ? htmlspecialchars($comp['descripcion']) : 'Sin descripción' ?></p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="comparaciones.php" class="btn-back"><i class="fas fa-arrow-left"></i> Volver</a>
        <a href="comparaciones.php?action=delete&id=<?= $comp['id'] ?>" class="btn-delete-comp" onclick="return confirm('¿Eliminar esta comparación?')">
            <i class="fas fa-trash"></i> Eliminar
        </a>
    </div>
</div>

<!-- Agregar producto -->
<div class="form-card compact animate-in">
    <h3 style="margin-bottom:14px;font-size:15px;color:var(--accent-green)"><i class="fas fa-plus-circle"></i> Agregar producto a comparación</h3>
    <?php if ($available): ?>
    <form method="POST" action="comparaciones.php" style="display:flex;gap:10px;flex-wrap:wrap">
        <input type="hidden" name="comp_id" value="<?= $comp['id'] ?>">
        <input type="hidden" name="add_to_comp" value="1">
        <select name="prod_id" class="form-input" style="flex:1;min-width:200px" required>
            <option value="">Selecciona un producto...</option>
            <?php foreach ($available as $av): ?>
            <option value="<?= $av['id'] ?>"><?= htmlspecialchars($av['nombre']) ?> — <?= htmlspecialchars($av['tienda']) ?> ($<?= number_format($av['precio'],0,',','.') ?>)</option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-submit" style="padding:11px 20px"><i class="fas fa-plus"></i> Agregar</button>
    </form>
    <?php else: ?>
    <p style="color:var(--text-muted);font-size:14px">Todos tus productos ya están en esta comparación. <a href="productos.php?action=new" style="color:var(--accent-green)">Agrega más productos</a></p>
    <?php endif; ?>
</div>

<!-- Tabla de comparación -->
<?php if (empty($items)): ?>
<div class="empty-state animate-in">
    <i class="fas fa-balance-scale"></i>
    <h3>Sin productos</h3>
    <p>Agrega productos arriba para comenzar a comparar.</p>
</div>
<?php else: ?>
<?php $minPrecio = min(array_column($items, 'precio')); $maxPrecio = max(array_column($items, 'precio')); ?>
<div class="comp-table-wrap animate-in">
    <div class="comp-summary">
        <div class="comp-stat"><span>Más barato</span><strong style="color:var(--accent-green)">$<?= number_format($minPrecio,0,',','.') ?></strong></div>
        <div class="comp-stat"><span>Más caro</span><strong style="color:#f87171">$<?= number_format($maxPrecio,0,',','.') ?></strong></div>
        <div class="comp-stat"><span>Ahorro potencial</span><strong style="color:var(--accent-green)">$<?= number_format($maxPrecio-$minPrecio,0,',','.') ?></strong></div>
        <div class="comp-stat"><span>Productos</span><strong><?= count($items) ?></strong></div>
    </div>
    <table class="data-table">
        <thead>
            <tr><th>#</th><th>Producto</th><th>Tienda</th><th>Categoría</th><th>Precio</th><th>Diferencia</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($items as $i => $item): ?>
        <tr class="<?= $item['precio'] === $minPrecio ? 'row-best' : '' ?>">
            <td><?= $i + 1 ?></td>
            <td><strong><?= htmlspecialchars($item['nombre']) ?></strong></td>
            <td><span class="badge-store"><?= htmlspecialchars($item['tienda']) ?></span></td>
            <td><span class="badge-cat"><?= htmlspecialchars($item['categoria']) ?></span></td>
            <td>
                <strong class="price-text <?= $item['precio'] === $minPrecio ? 'price-best' : ($item['precio'] === $maxPrecio ? 'price-worst' : '') ?>">
                    $<?= number_format($item['precio'],0,',','.') ?>
                </strong>
            </td>
            <td>
                <?php if ($item['precio'] > $minPrecio): ?>
                <span class="diff-badge">+$<?= number_format($item['precio'] - $minPrecio, 0, ',', '.') ?></span>
                <?php else: ?>
                <span class="diff-badge best">✓ Mejor precio</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="comparaciones.php?action=remove_item&id=<?= $compId ?>&item_id=<?= $item['item_id'] ?>"
                   class="btn-action btn-delete" title="Quitar"
                   onclick="return confirm('¿Quitar este producto de la comparación?')">
                    <i class="fas fa-times"></i>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php else: ?>
<!-- ===== LISTADO DE COMPARACIONES ===== -->
<div class="page-header animate-in">
    <div>
        <h1>Comparaciones</h1>
        <p><?= count($comparisons) ?> comparacion<?= count($comparisons) !== 1 ? 'es' : '' ?> creada<?= count($comparisons) !== 1 ? 's' : '' ?></p>
    </div>
    <button class="btn-add" id="btnNewComp"><i class="fas fa-plus"></i> Nueva Comparación</button>
</div>

<!-- Form nueva comparación (colapsable) -->
<div class="form-card compact animate-in" id="formNewComp" style="display:none">
    <h3 style="margin-bottom:14px;font-size:15px;color:var(--accent-green)"><i class="fas fa-plus-circle"></i> Nueva Comparación</h3>
    <form method="POST" action="comparaciones.php">
        <input type="hidden" name="create_comp" value="1">
        <div class="form-grid">
            <div class="form-group">
                <label>Nombre de la comparación *</label>
                <input type="text" name="nombre" class="form-input" placeholder="Ej: Leche más barata" required>
            </div>
            <div class="form-group">
                <label>Descripción (opcional)</label>
                <input type="text" name="descripcion" class="form-input" placeholder="Descripción breve...">
            </div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn-cancel" id="btnCancelComp">Cancelar</button>
            <button type="submit" class="btn-submit"><i class="fas fa-plus"></i> Crear Comparación</button>
        </div>
    </form>
</div>

<?php if ($addProductId): ?>
<div class="flash-msg flash-info animate-in">
    <i class="fas fa-info-circle"></i>
    Selecciona una comparación para agregar el producto, o crea una nueva.
</div>
<?php endif; ?>

<?php if (empty($comparisons)): ?>
<div class="empty-state animate-in">
    <i class="fas fa-balance-scale"></i>
    <h3>Sin comparaciones</h3>
    <p>Crea tu primera comparación para empezar a comparar precios.</p>
</div>
<?php else: ?>
<div class="comp-grid animate-in">
    <?php foreach ($comparisons as $c): ?>
    <div class="comp-card">
        <div class="comp-card-header">
            <div>
                <h3><?= htmlspecialchars($c['nombre']) ?></h3>
                <p><?= $c['descripcion'] ? htmlspecialchars(mb_substr($c['descripcion'],0,70)) : 'Sin descripción' ?></p>
            </div>
            <span class="comp-count"><?= $c['total_items'] ?> <small>productos</small></span>
        </div>
        <div class="comp-card-footer">
            <span class="comp-date"><i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($c['created_at'])) ?></span>
            <div style="display:flex;gap:8px">
                <?php if ($addProductId): ?>
                <form method="POST" action="comparaciones.php">
                    <input type="hidden" name="comp_id" value="<?= $c['id'] ?>">
                    <input type="hidden" name="prod_id" value="<?= $addProductId ?>">
                    <input type="hidden" name="add_to_comp" value="1">
                    <button type="submit" class="btn-product primary" style="padding:8px 14px;font-size:12px">
                        <i class="fas fa-plus"></i> Agregar aquí
                    </button>
                </form>
                <?php else: ?>
                <a href="comparaciones.php?action=view&id=<?= $c['id'] ?>" class="btn-product primary" style="padding:8px 14px;font-size:12px">
                    <i class="fas fa-eye"></i> Ver
                </a>
                <?php endif; ?>
                <a href="comparaciones.php?action=delete&id=<?= $c['id'] ?>" class="btn-product secondary" style="padding:8px 10px;font-size:12px"
                   onclick="return confirm('¿Eliminar comparación?')">
                    <i class="fas fa-trash"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<script>
const btnNew = document.getElementById('btnNewComp');
const formNew = document.getElementById('formNewComp');
const btnCancel = document.getElementById('btnCancelComp');
if (btnNew) btnNew.addEventListener('click', () => {
    formNew.style.display = formNew.style.display === 'none' ? 'block' : 'none';
});
if (btnCancel) btnCancel.addEventListener('click', () => { formNew.style.display = 'none'; });
</script>

<?php require_once 'layout_end.php'; ?>
