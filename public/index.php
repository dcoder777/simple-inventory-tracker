<?php
require_once __DIR__ . '/../includes/header.php';

$totalProducts = (int) db()->query('SELECT COUNT(*) AS c FROM products')->fetch_assoc()['c'];
$lowStock = (int) db()->query('SELECT COUNT(*) AS c FROM products WHERE current_stock <= low_stock_threshold')->fetch_assoc()['c'];
$todayMovements = (int) db()->query("SELECT COUNT(*) AS c FROM stock_movements WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['c'];
$stockValue = (float) db()->query('SELECT COALESCE(SUM(current_stock * cost_price), 0) AS total FROM products')->fetch_assoc()['total'];

$recent = db()->query('SELECT sm.created_at, sm.movement_type, sm.quantity, p.product_name FROM stock_movements sm JOIN products p ON p.id = sm.product_id ORDER BY sm.created_at DESC LIMIT 10');
$lowItems = db()->query('SELECT product_name, sku, current_stock, low_stock_threshold FROM products WHERE current_stock <= low_stock_threshold ORDER BY current_stock ASC LIMIT 10');
?>
<section class="card">
    <h2>Dashboard</h2>
    <div class="grid-4">
        <article class="card stat"><h3><?= $totalProducts ?></h3><p>Total Products</p></article>
        <article class="card stat"><h3><?= $lowStock ?></h3><p>Low Stock Items</p></article>
        <article class="card stat"><h3><?= $todayMovements ?></h3><p>Today's Movements</p></article>
        <article class="card stat"><h3><?= e(DEFAULT_CURRENCY) . number_format($stockValue, 2) ?></h3><p>Inventory Cost Value</p></article>
    </div>
</section>

<section class="card">
    <h3>Low Stock Alerts</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Product</th><th>SKU</th><th>Current</th><th>Threshold</th></tr></thead>
            <tbody>
            <?php while ($row = $lowItems->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['product_name']) ?></td>
                    <td><?= e($row['sku']) ?></td>
                    <td class="low-stock"><?= (int) $row['current_stock'] ?></td>
                    <td><?= (int) $row['low_stock_threshold'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card">
    <h3>Recent Stock Activity</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Qty</th></tr></thead>
            <tbody>
            <?php while ($row = $recent->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['created_at']) ?></td>
                    <td><?= e($row['product_name']) ?></td>
                    <td><span class="badge <?= $row['movement_type'] === 'in' ? 'badge-in' : 'badge-out' ?>"><?= e(strtoupper($row['movement_type'])) ?></span></td>
                    <td><?= (int) $row['quantity'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
