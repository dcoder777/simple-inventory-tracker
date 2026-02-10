<?php
require_once __DIR__ . '/../includes/header.php';

$conn = db();

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="inventory_export_' . date('Ymd_His') . '.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Product Name', 'SKU', 'Category', 'Cost Price', 'Selling Price', 'Current Stock', 'Low Stock Threshold']);

    $rows = $conn->query('SELECT product_name, sku, category, cost_price, selling_price, current_stock, low_stock_threshold FROM products ORDER BY product_name');
    while ($row = $rows->fetch_assoc()) {
        fputcsv($out, $row);
    }

    fclose($out);
    exit;
}

$daily = $conn->query("SELECT DATE(created_at) AS day, SUM(CASE WHEN movement_type='in' THEN quantity ELSE 0 END) AS stock_in, SUM(CASE WHEN movement_type='out' THEN quantity ELSE 0 END) AS stock_out FROM stock_movements WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(created_at) ORDER BY day DESC");
$monthly = $conn->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(CASE WHEN movement_type='in' THEN quantity ELSE 0 END) AS stock_in, SUM(CASE WHEN movement_type='out' THEN quantity ELSE 0 END) AS stock_out FROM stock_movements WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month DESC");
$low = $conn->query('SELECT product_name, sku, current_stock, low_stock_threshold FROM products WHERE current_stock <= low_stock_threshold ORDER BY current_stock ASC');
?>
<section class="card">
    <div class="row" style="justify-content: space-between; align-items: center;">
        <h2>Reports</h2>
        <a href="reports.php?export=csv" class="btn btn-primary">Export Inventory CSV</a>
    </div>
</section>

<section class="card">
    <h3>Low Stock Report</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Product</th><th>SKU</th><th>Current Stock</th><th>Threshold</th></tr></thead>
            <tbody>
            <?php while ($row = $low->fetch_assoc()): ?>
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
    <h3>Daily Summary (Last 30 Days)</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Stock IN</th><th>Stock OUT</th><th>Net</th></tr></thead>
            <tbody>
            <?php while ($row = $daily->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['day']) ?></td>
                    <td><?= (int) $row['stock_in'] ?></td>
                    <td><?= (int) $row['stock_out'] ?></td>
                    <td><?= (int) $row['stock_in'] - (int) $row['stock_out'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card">
    <h3>Monthly Summary (Last 12 Months)</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Month</th><th>Stock IN</th><th>Stock OUT</th><th>Net</th></tr></thead>
            <tbody>
            <?php while ($row = $monthly->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['month']) ?></td>
                    <td><?= (int) $row['stock_in'] ?></td>
                    <td><?= (int) $row['stock_out'] ?></td>
                    <td><?= (int) $row['stock_in'] - (int) $row['stock_out'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
