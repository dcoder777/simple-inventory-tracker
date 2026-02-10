<?php
require_once __DIR__ . '/../includes/header.php';

$conn = db();
$action = $_GET['action'] ?? '';
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = input('mode');
    $productName = input('product_name');
    $sku = input('sku');
    $category = input('category');
    $costPrice = decimal_or_zero(input('cost_price'));
    $sellingPrice = decimal_or_zero(input('selling_price'));
    $currentStock = int_or_zero(input('current_stock'));
    $threshold = int_or_zero(input('low_stock_threshold'));

    if ($productName === '' || $sku === '') {
        set_flash('error', 'Product Name and SKU are required.');
        redirect('products.php');
    }

    if ($mode === 'create') {
        $sql = 'INSERT INTO products (product_name, sku, category, cost_price, selling_price, current_stock, low_stock_threshold) VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssddii', $productName, $sku, $category, $costPrice, $sellingPrice, $currentStock, $threshold);
        $stmt->execute();
        set_flash('success', 'Product added successfully.');
        redirect('products.php');
    }

    if ($mode === 'update') {
        $id = (int) input('id');
        $sql = 'UPDATE products SET product_name=?, sku=?, category=?, cost_price=?, selling_price=?, current_stock=?, low_stock_threshold=? WHERE id=?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssddiii', $productName, $sku, $category, $costPrice, $sellingPrice, $currentStock, $threshold, $id);
        $stmt->execute();
        set_flash('success', 'Product updated successfully.');
        redirect('products.php');
    }
}

if ($action === 'delete' && $editId > 0) {
    $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    set_flash('success', 'Product deleted.');
    redirect('products.php');
}

$search = trim($_GET['search'] ?? '');
$categoryFilter = trim($_GET['category'] ?? '');
$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = '(product_name LIKE ? OR sku LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $types .= 'ss';
}
if ($categoryFilter !== '') {
    $where[] = 'category = ?';
    $params[] = $categoryFilter;
    $types .= 's';
}

$sql = 'SELECT * FROM products';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY product_name ASC';

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

$categories = $conn->query('SELECT DISTINCT category FROM products WHERE category <> "" ORDER BY category ASC');

$editing = null;
if ($action === 'edit' && $editId > 0) {
    $stmt = $conn->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
}
?>
<section class="card">
    <h2><?= $editing ? 'Edit Product' : 'Add Product' ?></h2>
    <form method="post" class="form-grid cols-3">
        <input type="hidden" name="mode" value="<?= $editing ? 'update' : 'create' ?>">
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>"><?php endif; ?>
        <div><label>Product Name</label><input required name="product_name" value="<?= e($editing['product_name'] ?? '') ?>"></div>
        <div><label>SKU</label><input required name="sku" value="<?= e($editing['sku'] ?? '') ?>"></div>
        <div><label>Category</label><input name="category" value="<?= e($editing['category'] ?? '') ?>"></div>
        <div><label>Cost Price</label><input type="number" step="0.01" min="0" name="cost_price" value="<?= e((string) ($editing['cost_price'] ?? '0')) ?>"></div>
        <div><label>Selling Price</label><input type="number" step="0.01" min="0" name="selling_price" value="<?= e((string) ($editing['selling_price'] ?? '0')) ?>"></div>
        <div><label>Current Stock</label><input type="number" min="0" name="current_stock" value="<?= e((string) ($editing['current_stock'] ?? '0')) ?>"></div>
        <div><label>Low Stock Threshold</label><input type="number" min="0" name="low_stock_threshold" value="<?= e((string) ($editing['low_stock_threshold'] ?? '0')) ?>"></div>
        <div><button type="submit" class="btn btn-primary"><?= $editing ? 'Update Product' : 'Add Product' ?></button></div>
    </form>
</section>

<section class="card">
    <h2>Products</h2>
    <form method="get" class="form-grid cols-3">
        <div><label>Search</label><input name="search" value="<?= e($search) ?>" placeholder="Name or SKU"></div>
        <div>
            <label>Category</label>
            <select name="category">
                <option value="">All Categories</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= e($cat['category']) ?>" <?= $categoryFilter === $cat['category'] ? 'selected' : '' ?>><?= e($cat['category']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div><label>&nbsp;</label><button class="btn btn-secondary" type="submit">Apply Filters</button></div>
    </form>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>SKU</th><th>Category</th><th>Cost</th><th>Selling</th><th>Stock</th><th>Threshold</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while ($row = $products->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['product_name']) ?></td>
                    <td><?= e($row['sku']) ?></td>
                    <td><?= e($row['category']) ?></td>
                    <td><?= e(DEFAULT_CURRENCY) . number_format((float) $row['cost_price'], 2) ?></td>
                    <td><?= e(DEFAULT_CURRENCY) . number_format((float) $row['selling_price'], 2) ?></td>
                    <td class="<?= ((int) $row['current_stock'] <= (int) $row['low_stock_threshold']) ? 'low-stock' : '' ?>"><?= (int) $row['current_stock'] ?></td>
                    <td><?= (int) $row['low_stock_threshold'] ?></td>
                    <td class="row">
                        <a class="btn btn-secondary" href="products.php?action=edit&id=<?= (int) $row['id'] ?>">Edit</a>
                        <a class="btn btn-danger" data-confirm="Delete this product?" href="products.php?action=delete&id=<?= (int) $row['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
