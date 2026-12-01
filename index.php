
<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, fullname, email, password
             FROM users
             WHERE email = :email"
        );

        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];

            set_flash(
                'success',
                'Welcome back, ' . $user['fullname'] . '! Login successful.'
            );

            header('Location: index.php');
            exit;
        } else {
            $error = 'Incorrect email or password.';
        }
    }
}

$flash = get_flash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BlueWave</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <div class="brand">
            <div class="brand-icon">B</div>
            <h1>BlueWave</h1>
            <p>Welcome back! Please login to your account.</p>
        </div>

        <?php if ($flash): ?>
            <div class="alert success">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!isset($_SESSION['user_id'])): ?>

            <form method="POST" action="index.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrf_token()) ?>"
                >

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        autocomplete="email"
                        maxlength="254"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                        >Show</button>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    Login
                </button>

            </form>

            <div class="auth-footer">
                Don't have an account?
                <a href="register.php">Create an account</a>
            </div>

        <?php else: ?>

            <div class="welcome-panel">
                <h2>Hello, <?= e($_SESSION['fullname']) ?>!</h2>
                <p>You are currently logged in.</p>
                <p><?= e($_SESSION['email']) ?></p>

                <a href="logout.php" class="btn-logout">Logout</a>
            </div>

        <?php endif; ?>

    </div>

    <p class="copyright">
        © <?= date('Y') ?> BlueWave. All rights reserved.
    </p>
</div>

<script src="script.js"></script>
</body>
</html>