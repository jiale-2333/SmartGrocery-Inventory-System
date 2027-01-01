<?php 
require_once 'includes/header.php';
requireLogin();

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = '';
$params = [];

if (!empty($search)) {
    $where = "WHERE item_name LIKE ?";
    $params[] = "%$search%";
}

// Fetch inventory
$stmt = $pdo->prepare("SELECT * FROM inventory $where ORDER BY item_name ASC");
$stmt->execute($params);
$items = $stmt->fetchAll();

// Selection statement function - stock status rule
function getStockStatus($quantity) {
    if ($quantity == 0) {
        return ['text' => 'Out of Stock', 'class' => 'danger'];
    } elseif ($quantity >= 1 && $quantity <= 4) {
        return ['text' => 'Low Stock', 'class' => 'warning'];
    } else {
        return ['text' => 'In Stock', 'class' => 'success'];
    }
}

// Calculation function
function calculateStockValue($quantity, $unit_price) {
    return $quantity * $unit_price;
}

// Calculate total inventory value
$total_value = 0;
foreach ($items as $item) {
    $total_value += calculateStockValue($item['quantity'], $item['unit_price']);
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-box-seam me-2"></i>Inventory List</h2>
    <a href="add_item.php" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i> Add New Item
    </a>
</div>

<!-- Summary cards with calculation -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h5 class="card-title">Total Items</h5>
                <h3><?php echo count($items); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h5 class="card-title">Total Stock Value</h5>
                <h3>RM <?php echo number_format($total_value, 2); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <h5 class="card-title">Low / Out of Stock</h5>
                <h3>
                    <?php 
                    $low_count = 0;
                    foreach ($items as $item) {
                        if ($item['quantity'] <= 4) $low_count++;
                    }
                    echo $low_count;
                    ?>
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Search form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Search by item name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i> Search
                </button>
                <a href="index.php" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<?php if(!empty($search)): ?>
    <p class="text-muted">Search results for: <strong>"<?php echo htmlspecialchars($search); ?>"</strong></p>
<?php endif; ?>

<?php if(empty($items)): ?>
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-info-circle fs-1"></i>
        <h4 class="mt-2">No items found</h4>
        <p class="mb-0"><?php echo !empty($search) ? 'No items match your search term.' : 'No inventory items yet. Add your first item!'; ?></p>
    </div>
<?php else: ?>

<div class="table-responsive">
    <table class="table table-hover table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Stock Value (RM)</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): 
                $status = getStockStatus($item['quantity']);
                $stock_value = calculateStockValue($item['quantity'], $item['unit_price']);
            ?>
            <tr>
                <td style="width: 100px;">
                    <?php if(!empty($item['image_path']) && file_exists($item['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-light text-center py-3 rounded">
                            <i class="bi bi-image text-muted fs-3"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?php echo htmlspecialchars($item['item_name']); ?></strong>
                    <br><small class="text-muted"><?php echo htmlspecialchars($item['description'] ?? 'No description'); ?></small>
                </td>
                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($item['category']); ?></span></td>
                <td class="text-center"><?php echo $item['quantity']; ?></td>
                <td>RM <?php echo number_format($item['unit_price'], 2); ?></td>
                <td class="fw-bold">RM <?php echo number_format($stock_value, 2); ?></td>
                <td>
                    <span class="badge bg-<?php echo $status['class']; ?>">
                        <?php echo $status['text']; ?>
                    </span>
                </td>
                <td>
                    <a href="edit_item.php?id=<?php echo $item['item_id']; ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="delete_item.php?id=<?php echo $item['item_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete();">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Legend for selection statement rule -->
<div class="card mt-4">
    <div class="card-header bg-light">
        <strong>Stock Status Rules (Selection Statement)</strong>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <span class="badge bg-danger me-2">Out of Stock</span>
                Quantity = 0 units
            </div>
            <div class="col-md-4">
                <span class="badge bg-warning text-dark me-2">Low Stock</span>
                Quantity = 1 to 4 units
            </div>
            <div class="col-md-4">
                <span class="badge bg-success me-2">In Stock</span>
                Quantity &ge; 5 units
            </div>
        </div>
        <hr class="my-2">
        <p class="mb-0 small text-muted">
            <strong>Calculation:</strong> Stock Value = Quantity × Unit Price (displayed in RM). Total inventory value is shown above.
        </p>
    </div>
</div>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
