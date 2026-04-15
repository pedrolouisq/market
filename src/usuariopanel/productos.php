<?php
$pageTitle = 'Productos';
$currentPage = 'productos';
require_once 'layout.php';

$action = $_GET['action'] ?? 'list';
$editId = intval($_GET['id'] ?? 0);
$msg = ''; $msgType = 'success';

// --- PROCESAR FORMULARIO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $precio    = floatval(str_replace(['.', ','], ['', '.'], $_POST['precio'] ?? 0));
    $tienda    = trim($_POST['tienda'] ?? '');
    $categoria = trim($_POST['categoria'] ?? 'General');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $postId    = intval($_POST['id'] ?? 0);

    if (empty($nombre) || $precio <= 0 || empty($tienda)) {
        $msg = 'Por favor completa todos los campos obligatorios.'; $msgType = 'error';
        $action = $postId ? 'edit' : 'new'; $editId = $postId;
    } else {
        if ($postId) {
            // Editar
            $stmt = $pdo->prepare("UPDATE products SET nombre=?, precio=?, tienda=?, categoria=?, descripcion=?, updated_at=NOW() WHERE id=? AND user_id=?");
            $stmt->execute([$nombre, $precio, $tienda, $categoria, $descripcion, $postId, $userId]);
            header('Location: productos.php?msg=Producto+actualizado+correctamente&type=success'); exit;
        } else {
            // Nuevo
            $stmt = $pdo->prepare("INSERT INTO products (user_id, nombre, precio, tienda, categoria, descripcion) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$userId, $nombre, $precio, $tienda, $categoria, $descripcion]);
            header('Location: productos.php?msg=Producto+agregado+correctamente&type=success'); exit;
        }
    }
}

// --- ELIMINAR ---
if ($action === 'delete' && $editId) {
    $pdo->prepare("DELETE FROM products WHERE id = ? AND user_id = ?")->execute([$editId, $userId]);
    header('Location: productos.php?msg=Producto+eliminado&type=success'); exit;
}

// --- CARGAR DATOS PARA EDITAR ---
$editProduct = null;
if ($action === 'edit' && $editId) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?");
    $stmt->execute([$editId, $userId]);
    $editProduct = $stmt->fetch();
    if (!$editProduct) { header('Location: productos.php'); exit; }
}

// --- LISTAR ---
$search = trim($_GET['q'] ?? '');
$catFilter = trim($_GET['cat'] ?? '');
$sql = "SELECT * FROM products WHERE user_id = ?";
$params = [$userId];
if ($search) { $sql .= " AND (nombre LIKE ? OR tienda LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($catFilter) { $sql .= " AND categoria = ?"; $params[] = $catFilter; }
$sql .= " ORDER BY created_at DESC";
$stmtList = $pdo->prepare($sql);
$stmtList->execute($params);
$products = $stmtList->fetchAll();

// Categorías únicas para filtro
$cats = $pdo->prepare("SELECT DISTINCT categoria FROM products WHERE user_id = ? ORDER BY categoria");
$cats->execute([$userId]); $categorias = $cats->fetchAll(PDO::FETCH_COLUMN);

$categoriasPredefinidas = ['Lácteos','Granos','Aceites','Bebidas','Panadería','Huevos','Endulzantes','Aseo','Carnes','Enlatados','General'];
?>

<?php if (isset($_GET['msg'])): ?>
<div class="flash-msg flash-<?= htmlspecialchars($_GET['type'] ?? 'success') ?>">
    <i class="fas <?= ($_GET['type'] ?? '') === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
    <?= htmlspecialchars($_GET['msg']) ?>
</div>
<?php endif; ?>
<?php if ($msg): ?>
<div class="flash-msg flash-<?= $msgType ?>">
    <i class="fas <?= $msgType === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
    <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<?php if ($action === 'new' || $action === 'edit'): ?>
<!-- ===== FORMULARIO ===== -->
<div class="page-header animate-in">
    <div>
        <h1><?= $action === 'edit' ? 'Editar Producto' : 'Agregar Producto' ?></h1>
        <p><?= $action === 'edit' ? 'Modifica los datos del producto' : 'Registra un nuevo producto para comparar' ?></p>
    </div>
    <a href="productos.php" class="btn-back"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

<div class="form-card animate-in">
    <form method="POST" action="productos.php">
        <?php if ($editProduct): ?>
        <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label>Nombre del Producto *</label>
                <input type="text" name="nombre" class="form-input" placeholder="Ej: Leche Colanta 1L" required
                       value="<?= htmlspecialchars($editProduct['nombre'] ?? $_POST['nombre'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Tienda / Supermercado *</label>
                <input type="text" name="tienda" class="form-input" placeholder="Ej: Éxito, D1, Jumbo" required
                       value="<?= htmlspecialchars($editProduct['tienda'] ?? $_POST['tienda'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Precio *</label>
                <input type="number" name="precio" class="form-input" placeholder="0" min="0" step="1" required
                       value="<?= $editProduct['precio'] ?? $_POST['precio'] ?? '' ?>">
            </div>
            <div class="form-group">
                <label>Categoría</label>
                <select name="categoria" class="form-input">
                    <?php foreach ($categoriasPredefinidas as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($editProduct['categoria'] ?? $_POST['categoria'] ?? 'General') === $cat ? 'selected' : '' ?>>
                        <?= $cat ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="grid-column:1/-1">
                <label>Descripción (opcional)</label>
                <textarea name="descripcion" class="form-input" rows="3" placeholder="Detalles del producto..."><?= htmlspecialchars($editProduct['descripcion'] ?? $_POST['descripcion'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="productos.php" class="btn-cancel">Cancelar</a>
            <button type="submit" class="btn-submit">
                <i class="fas <?= $action === 'edit' ? 'fa-save' : 'fa-plus' ?>"></i>
                <?= $action === 'edit' ? 'Guardar Cambios' : 'Agregar Producto' ?>
            </button>
        </div>
    </form>
</div>

<?php else: ?>
<!-- ===== LISTADO ===== -->
<div class="page-header animate-in">
    <div>
        <h1>Productos</h1>
        <p><?= count($products) ?> producto<?= count($products) !== 1 ? 's' : '' ?> registrado<?= count($products) !== 1 ? 's' : '' ?></p>
    </div>
    <a href="productos.php?action=new" class="btn-add"><i class="fas fa-plus"></i> Agregar Producto</a>
</div>

<!-- Filtros -->
<form method="GET" action="productos.php" class="filter-bar animate-in">
    <div class="filter-search">
        <i class="fas fa-search"></i>
        <input type="text" name="q" placeholder="Buscar producto o tienda..." value="<?= htmlspecialchars($search) ?>" class="filter-input">
    </div>
    <select name="cat" class="filter-select">
        <option value="">Todas las categorías</option>
        <?php foreach ($categorias as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>" <?= $catFilter === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn-filter"><i class="fas fa-filter"></i> Filtrar</button>
    <?php if ($search || $catFilter): ?>
    <a href="productos.php" class="btn-clear"><i class="fas fa-times"></i> Limpiar</a>
    <?php endif; ?>
</form>

<?php if (empty($products)): ?>
<div class="empty-state animate-in">
    <i class="fas fa-box-open"></i>
    <h3>Sin productos</h3>
    <p>No encontramos productos. <a href="productos.php?action=new">Agrega el primero</a></p>
</div>
<?php else: ?>
<div class="table-card animate-in">
    <table class="data-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Tienda</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
        <tr id="row-<?= $p['id'] ?>">
            <td>
                <div class="td-product">
                    <span class="td-name"><?= htmlspecialchars($p['nombre']) ?></span>
                    <?php if ($p['descripcion']): ?>
                    <span class="td-desc"><?= htmlspecialchars(mb_substr($p['descripcion'], 0, 60)) ?>...</span>
                    <?php endif; ?>
                </div>
            </td>
            <td><span class="badge-store"><?= htmlspecialchars($p['tienda']) ?></span></td>
            <td><span class="badge-cat"><?= htmlspecialchars($p['categoria']) ?></span></td>
            <td><strong class="price-text">$<?= number_format($p['precio'], 0, ',', '.') ?></strong></td>
            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
            <td>
                <div class="action-btns">
                    <a href="comparaciones.php?add_product=<?= $p['id'] ?>" class="btn-action btn-compare" title="Comparar"><i class="fas fa-balance-scale"></i></a>
                    <button class="btn-action btn-fav-tbl" data-id="<?= $p['id'] ?>" title="Favorito"><i class="fas fa-heart"></i></button>
                    <a href="productos.php?action=edit&id=<?= $p['id'] ?>" class="btn-action btn-edit" title="Editar"><i class="fas fa-pencil-alt"></i></a>
                    <button class="btn-action btn-delete" data-id="<?= $p['id'] ?>" data-name="<?= htmlspecialchars($p['nombre']) ?>" title="Eliminar"><i class="fas fa-trash"></i></button>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Modal Confirmación Eliminar -->
<div class="modal-overlay" id="modalDelete">
    <div class="modal-box">
        <div class="modal-icon danger"><i class="fas fa-trash"></i></div>
        <h3>¿Eliminar producto?</h3>
        <p id="modalDeleteMsg">Esta acción no se puede deshacer.</p>
        <div class="modal-actions">
            <button class="btn-modal-cancel" id="modalCancelBtn">Cancelar</button>
            <a href="#" class="btn-modal-confirm" id="modalConfirmBtn">Sí, eliminar</a>
        </div>
    </div>
</div>

<script>
// Eliminar con confirmación
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        document.getElementById('modalDeleteMsg').textContent = '¿Eliminar "' + name + '"? Esta acción no se puede deshacer.';
        document.getElementById('modalConfirmBtn').href = 'productos.php?action=delete&id=' + id;
        document.getElementById('modalDelete').classList.add('active');
    });
});
document.getElementById('modalCancelBtn').addEventListener('click', () => {
    document.getElementById('modalDelete').classList.remove('active');
});
document.getElementById('modalDelete').addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('active');
});

// Favoritos en tabla
document.querySelectorAll('.btn-fav-tbl').forEach(btn => {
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
            showToast(data.action === 'added' ? '❤️ Agregado a favoritos' : '💔 Quitado de favoritos');
        }
    });
});

function showToast(msg) {
    const t = document.createElement('div');
    t.className = 'toast'; t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.classList.add('show'), 10);
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 2500);
}
</script>

<?php require_once 'layout_end.php'; ?>
