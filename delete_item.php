<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT image_path FROM inventory WHERE item_id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if ($item) {
    if (!empty($item['image_path'])) {
        $file = 'assets/uploads/' . $item['image_path'];
        if (file_exists($file)) {
            unlink($file);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM inventory WHERE item_id = ?");
    $stmt->execute([$id]);

    header("Location: inventory.php?message=Item deleted successfully.");
    exit;
}

header("Location: inventory.php");
exit;
?>
