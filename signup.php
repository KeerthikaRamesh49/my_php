<?php
require __DIR__ . '/config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$username || !$email || !$password || !$confirm) {
        $errors[] = 'All fields are required';
    }

    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }

    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username or Email already exists';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $ins->execute([$username, $email, $hash]);
            $_SESSION['success'] = 'Account created. Please log in.';
            header('Location: login.php');
            exit;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign Up</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h2>Create an account</h2>
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" value="<?php echo e($_POST['username'] ?? ''); ?>">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email" value="<?php echo e($_POST['email'] ?? ''); ?>">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm password">

        <button type="submit">Sign Up</button>
    </form>

    <p>Already have an account? <a href="login.php">Log in</a></p>
</div>
</body>
</html>
