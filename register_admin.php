<?php
session_start();
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'admin';

    // Prevent duplicate admin emails
    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->rowCount() > 0) {
        $error = "An account with that email already exists.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $role]);
        $success = "Admin account created successfully. <a href='login.php'>Click here to login</a>";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="my-5">
    <h2>👨‍💼 Register Admin</h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" required class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" required class="form-control">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" required class="form-control">
        </div>

        <button class="btn btn-primary">Register Admin</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
