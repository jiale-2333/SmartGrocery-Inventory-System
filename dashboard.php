<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$total_items = $pdo->query("SELECT COUNT(*) FROM inventory")->fetchColumn();
$total_quantity = $pdo->query("SELECT SUM(quantity) FROM inventory")->fetchColumn();
$total_value = $pdo->query("SELECT SUM(quantity * unit_price) FROM inventory")->fetchColumn();
$low_stock = $pdo->query("SELECT COUNT(*) FROM inventory WHERE quantity BETWEEN 1 AND 4")->fetchColumn();
$out_of_stock = $pdo->query("SELECT COUNT(*) FROM inventory WHERE quantity = 0")->fetchColumn();

include 'includes/header.php';
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row">
    <div class="col-md-3">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h5>Total Items</h5>
                <h3><?= (int)$total_items ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5>Total Quantity</h5>
                <h3><?= (int)$total_quantity ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h5>Stock Value</h5>
                <h3>RM <?= number_format((float)$total_value, 2) ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-danger mb-3">
            <div class="card-body">
                <h5>Out of Stock</h5>
                <h3><?= (int)$out_of_stock ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info">
    Low stock items: <strong><?= (int)$low_stock ?></strong>
</div>

<a href="add_item.php" class="btn btn-success">Add New Item</a>
<a href="inventory.php" class="btn btn-outline-success">View Inventory</a>

<?php include 'includes/footer.php'; ?>
