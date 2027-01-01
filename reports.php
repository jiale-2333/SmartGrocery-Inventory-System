<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$selected_item_id = $_GET['item_id'] ?? '';
$calculation_result = null;
$selected_item = null;

if ($selected_item_id !== '') {
    $stmt = $pdo->prepare("SELECT * FROM inventory WHERE item_id = ?");
    $stmt->execute([(int)$selected_item_id]);
    $selected_item = $stmt->fetch();

    if ($selected_item) {
        $quantity = (int)$selected_item['quantity'];
        $unit_price = (float)$selected_item['unit_price'];
        $stock_value = $quantity * $unit_price;

        if ($quantity == 0) {
            $stock_status = 'Out of stock';
        } elseif ($quantity >= 1 && $quantity <= 4) {
            $stock_status = 'Low stock';
        } else {
            $stock_status = 'In stock';
        }

        $calculation_result = [
            'quantity' => $quantity,
            'unit_price' => $unit_price,
            'stock_value' => $stock_value,
            'stock_status' => $stock_status
        ];
    }
}

$items = $pdo->query("SELECT item_id, item_name, quantity, unit_price FROM inventory ORDER BY item_name")->fetchAll();

include 'includes/header.php';
?>

<h2 class="mb-4">Inventory Reports</h2>

<div class="card p-4 shadow mb-4">
    <h4>Stock Status and Value Calculation</h4>
    <p>Select an item to calculate its stock value and determine its stock status.</p>

    <form method="GET" action="reports.php" class="row g-2">
        <div class="col-md-8">
            <select name="item_id" class="form-select" required>
                <option value="">Select an item...</option>
                <?php foreach ($items as $item): ?>
                    <option value="<?= $item['item_id'] ?>"
                        <?= ((string)$item['item_id'] === (string)$selected_item_id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['item_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Calculate</button>
        </div>
    </form>
</div>

<?php if ($selected_item && $calculation_result): ?>
    <div class="card p-4 shadow">
        <h4><?= htmlspecialchars($selected_item['item_name']) ?></h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th>Quantity</th>
                <td><?= $calculation_result['quantity'] ?></td>
            </tr>
            <tr>
                <th>Unit Price</th>
                <td>RM <?= number_format($calculation_result['unit_price'], 2) ?></td>
            </tr>
            <tr>
                <th>Stock Value</th>
                <td>RM <?= number_format($calculation_result['stock_value'], 2) ?></td>
            </tr>
            <tr>
                <th>Stock Status</th>
                <td>
                    <?php if ($calculation_result['stock_status'] === 'Out of stock'): ?>
                        <span class="badge bg-danger">Out of stock</span>
                    <?php elseif ($calculation_result['stock_status'] === 'Low stock'): ?>
                        <span class="badge bg-warning text-dark">Low stock</span>
                    <?php else: ?>
                        <span class="badge bg-success">In stock</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
