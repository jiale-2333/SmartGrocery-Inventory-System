<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM inventory WHERE item_id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    header("Location: inventory.php");
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $quantity = $_POST['quantity'] ?? '';
    $unit_price = $_POST['unit_price'] ?? '';

    if ($item_name === '') $errors[] = 'Item name is required.';
    if ($category === '') $errors[] = 'Category is required.';
    if (!is_numeric($quantity) || (int)$quantity < 0) $errors[] = 'Invalid quantity.';
    if (!is_numeric($unit_price) || (float)$unit_price < 0) $errors[] = 'Invalid unit price.';

    $image_path = $item['image_path'];

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {
            $errors[] = 'Invalid image format.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image is too large.';
        } else {
            $new_name = uniqid() . '.' . $extension;
            $upload_dir = 'assets/uploads/';

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_name)) {
                $errors[] = 'Image upload failed.';
            } else {
                if (!empty($image_path) && file_exists($upload_dir . $image_path)) {
                    unlink($upload_dir . $image_path);
                }
                $image_path = $new_name;
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE inventory
            SET item_name = ?, category = ?, description = ?,
                quantity = ?, unit_price = ?, image_path = ?
            WHERE item_id = ?
        ");

        $stmt->execute([
            $item_name,
            $category,
            $description,
            (int)$quantity,
            (float)$unit_price,
            $image_path,
            $id
        ]);

        $success = 'Item updated successfully.';

        $stmt = $pdo->prepare("SELECT * FROM inventory WHERE item_id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
    }
}

include 'includes/header.php';
?>

<h2 class="mb-4">Edit Item</h2>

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

<form method="POST" action="edit_item.php?id=<?= $id ?>" enctype="multipart/form-data" class="card p-4 shadow">
    <div class="mb-3">
        <label class="form-label">Item Name</label>
        <input type="text" name="item_name" class="form-control"
               value="<?= htmlspecialchars($item['item_name']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control"
               value="<?= htmlspecialchars($item['category']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($item['description']) ?></textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" min="0" step="1" name="quantity" class="form-control"
                   value="<?= (int)$item['quantity'] ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Unit Price (RM)</label>
            <input type="number" min="0" step="0.01" name="unit_price" class="form-control"
                   value="<?= htmlspecialchars($item['unit_price']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Current Image</label><br>
        <?php if (!empty($item['image_path'])): ?>
            <img src="assets/uploads/<?= htmlspecialchars($item['image_path']) ?>"
                 width="100" height="100" class="rounded object-fit-cover">
        <?php else: ?>
            <span class="text-muted">No image uploaded.</span>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Replace Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">Update Item</button>
    <a href="inventory.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
