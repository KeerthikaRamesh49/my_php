<?php
require __DIR__ . '/config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$identifier || !$password) {
        $errors[] = 'All fields are required';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if (!$user) {
            $errors[] = 'User does not exist';
        } else {
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = 'Incorrect username/email or password';
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="success"><?php echo e($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Username or Email</label>
        <input type="text" name="identifier" placeholder="Username or email" value="<?php echo e($_POST['identifier'] ?? ''); ?>">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">

        <button type="submit">Log In</button>
    </form>

    <p>Don't have an account? <a href="signup.php">Sign up</a></p>
</div>
</body>
</html>
