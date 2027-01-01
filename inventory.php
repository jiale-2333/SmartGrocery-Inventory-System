<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$search = trim($_GET['search'] ?? '');
$message = $_GET['message'] ?? '';

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT * FROM inventory
        WHERE item_name LIKE ?
        ORDER BY item_id DESC
    ");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM inventory ORDER BY item_id DESC");
}

$items = $stmt->fetchAll();

include 'includes/header.php';
?>

<h2 class="mb-4">Inventory</h2>

<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="GET" action="inventory.php" class="row g-2 mb-4">
    <div class="col-md-8">
        <input type="text" name="search" class="form-control"
               placeholder="Search by item name..."
               value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-success w-100">Search</button>
    </div>
    <div class="col-md-2">
        <a href="inventory.php" class="btn btn-secondary w-100">Reset</a>
    </div>
</form>

<?php if (empty($items)): ?>
    <div class="alert alert-warning">
        No inventory items found.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-success">
                <tr>
                    <th>Image</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Stock Status</th>
                    <th>Stock Value</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <?php
                    $quantity = (int)$item['quantity'];
                    $unit_price = (float)$item['unit_price'];
                    $stock_value = $quantity * $unit_price;

                    if ($quantity == 0) {
                        $status = 'Out of stock';
                        $badge = 'bg-danger';
                    } elseif ($quantity >= 1 && $quantity <= 4) {
                        $status = 'Low stock';
                        $badge = 'bg-warning text-dark';
                    } else {
                        $status = 'In stock';
                        $badge = 'bg-success';
                    }
                    ?>
                    <tr>
                        <td>
                            <?php if (!empty($item['image_path'])): ?>
                                <img src="assets/uploads/<?= htmlspecialchars($item['image_path']) ?>"
                                     alt="<?= htmlspecialchars($item['item_name']) ?>"
                                     width="70" height="70" class="object-fit-cover rounded">
                            <?php else: ?>
                                <span class="text-muted">No image</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                        <td><?= htmlspecialchars($item['category']) ?></td>
                        <td><?= htmlspecialchars($item['description']) ?></td>
                        <td><?= $quantity ?></td>
                        <td>RM <?= number_format($unit_price, 2) ?></td>
                        <td><span class="badge <?= $badge ?>"><?= $status ?></span></td>
                        <td>RM <?= number_format($stock_value, 2) ?></td>
                        <td>
                            <a href="edit_item.php?id=<?= $item['item_id'] ?>"
                               class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete_item.php?id=<?= $item['item_id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this item?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
