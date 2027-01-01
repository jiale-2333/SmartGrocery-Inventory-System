<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare("SELECT id, email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600);

        $stmt = $pdo->prepare(
            "UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?"
        );
        $stmt->execute([$token, $expires, $user['id']]);

        $reset_link = "http://localhost/grocery-inventory/reset_password.php?token=" . $token;

        $message = "If the email exists, a reset link has been generated. For testing, use: " .
                   htmlspecialchars($reset_link);
    } else {
        $message = "If the email exists, a reset link has been generated.";
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="text-center mb-4">Forgot Password</h3>

                <?php if ($message): ?>
                    <div class="alert alert-info"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST" action="forgot_password.php">
                    <div class="mb-3">
                        <label for="email" class="form-label">Registered Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Generate Reset Link</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
