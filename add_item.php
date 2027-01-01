<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $quantity = $_POST['quantity'] ?? '';
    $unit_price = $_POST['unit_price'] ?? '';

    if ($item_name === '') {
        $errors[] = 'Item name is required.';
    }

    if ($category === '') {
        $errors[] = 'Category is required.';
    }

    if (!is_numeric($quantity) || (int)$quantity < 0) {
        $errors[] = 'Quantity must be a non-negative integer.';
    }

    if (!is_numeric($unit_price) || (float)$unit_price < 0) {
        $errors[] = 'Unit price must be a non-negative number.';
    }

    $image_path = '';

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {
            $errors[] = 'Only JPG, JPEG, PNG, GIF, or WEBP images are allowed.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image size must not exceed 5MB.';
        } else {
            $new_name = uniqid() . '.' . $extension;
            $upload_dir = 'assets/uploads/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_name)) {
                $errors[] = 'Failed to upload image.';
            } else {
                $image_path = $new_name;
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO inventory
            (item_name, category, description, quantity, unit_price, image_path)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $item_name,
            $category,
            $description,
            (int)$quantity,
            (float)$unit_price,
            $image_path
        ]);

        $success = 'Item added successfully.';
    }
}

include 'includes/header.php';
?>

<h2 class="mb-4">Add Item</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <div><?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="POST" action="add_item.php" enctype="multipart/form-data" class="card p-4 shadow">
    <div class="mb-3">
        <label for="item_name" class="form-label">Item Name</label>
        <input type="text" class="form-control" id="item_name" name="item_name" required>
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">Category</label>
        <input type="text" class="form-control" id="category" name="category" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" min="0" step="1" class="form-control" id="quantity" name="quantity" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="unit_price" class="form-label">Unit Price (RM)</label>
            <input type="number" min="0" step="0.01" class="form-control" id="unit_price" name="unit_price" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Item Image</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">Add Item</button>
    <a href="inventory.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
