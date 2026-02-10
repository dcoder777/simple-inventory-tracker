<?php
require_once __DIR__ . '/../includes/header.php';

$conn = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int) input('product_id');
    $movementType = input('movement_type');
    $reason = input('reason');
    $quantity = int_or_zero(input('quantity'));
    $note = input('note');

    if ($productId <= 0 || $quantity <= 0 || !in_array($movementType, ['in', 'out'], true)) {
        set_flash('error', 'Please provide valid stock movement details.');
        redirect('stock.php');
    }

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare('SELECT current_stock FROM products WHERE id=? LIMIT 1 FOR UPDATE');
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();

        if (!$product) {
            throw new RuntimeException('Product not found.');
        }

        $currentStock = (int) $product['current_stock'];
        $newStock = $movementType === 'in' ? $currentStock + $quantity : $currentStock - $quantity;

        if ($newStock < 0) {
            throw new RuntimeException('Stock cannot be negative.');
        }

        $stmt = $conn->prepare('UPDATE products SET current_stock = ? WHERE id = ?');
        $stmt->bind_param('ii', $newStock, $productId);
        $stmt->execute();

        $stmt = $conn->prepare('INSERT INTO stock_movements (product_id, movement_type, reason, quantity, note) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('issis', $productId, $movementType, $reason, $quantity, $note);
        $stmt->execute();

        $conn->commit();
        set_flash('success', 'Stock movement saved.');
    } catch (Throwable $e) {
        $conn->rollback();
        set_flash('error', $e->getMessage());
    }

    redirect('stock.php');
}

$products = $conn->query('SELECT id, product_name, sku, current_stock FROM products ORDER BY product_name ASC');
$history = $conn->query('SELECT sm.*, p.product_name, p.sku FROM stock_movements sm JOIN products p ON p.id = sm.product_id ORDER BY sm.created_at DESC LIMIT 50');
?>
<section class="card">
    <h2>Record Stock Movement</h2>
    <form method="post" class="form-grid cols-3">
        <div>
            <label>Product</label>
            <select name="product_id" required>
                <option value="">Select Product</option>
                <?php while ($product = $products->fetch_assoc()): ?>
                    <option value="<?= (int) $product['id'] ?>"><?= e($product['product_name']) ?> (<?= e($product['sku']) ?>) - Stock: <?= (int) $product['current_stock'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label>Movement Type</label>
            <select name="movement_type" required>
                <option value="in">Stock IN</option>
                <option value="out">Stock OUT</option>
            </select>
        </div>
        <div>
            <label>Reason</label>
            <select name="reason" required>
                <option value="purchase">Purchase</option>
                <option value="return">Return</option>
                <option value="sale">Sale</option>
                <option value="damage">Damage</option>
                <option value="adjustment">Adjustment</option>
            </select>
        </div>
        <div><label>Quantity</label><input type="number" name="quantity" min="1" required></div>
        <div style="grid-column: 1 / -1;"><label>Note</label><textarea name="note" placeholder="Optional note"></textarea></div>
        <div><button class="btn btn-primary" type="submit">Save Movement</button></div>
    </form>
</section>

<section class="card">
    <h2>Movement History</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Product</th><th>SKU</th><th>Type</th><th>Reason</th><th>Quantity</th><th>Note</th></tr></thead>
            <tbody>
            <?php while ($row = $history->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['created_at']) ?></td>
                    <td><?= e($row['product_name']) ?></td>
                    <td><?= e($row['sku']) ?></td>
                    <td><span class="badge <?= $row['movement_type'] === 'in' ? 'badge-in' : 'badge-out' ?>"><?= e(strtoupper($row['movement_type'])) ?></span></td>
                    <td><?= e(ucfirst($row['reason'])) ?></td>
                    <td><?= (int) $row['quantity'] ?></td>
                    <td><?= e($row['note'] ?? '') ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
