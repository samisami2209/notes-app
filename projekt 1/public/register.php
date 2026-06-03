<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/User.php';

use Config\Database;
use Classes\Auth;
use Classes\User;

// Ak je používateľ už prihlásený, presmeruj na dashboard
if (Auth::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$db = (new Database())->getConnection();
$user = new User($db);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');

    if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = 'Prosím, vyplňte všetky polia.';
    } elseif (strlen($password) < 6) {
        $error = 'Heslo musí mať najmenej 6 znakov.';
    } elseif ($password !== $password_confirm) {
        $error = 'Heslá sa nezhodujú.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Neplatná e-mailová adresa.';
    } elseif ($user->register($username, $email, $password)) {
        $success = 'Registrácia bola úspešná! Teraz sa môžete <a href="login.php">prihlásiť</a>.';
    } else {
        $error = 'Používateľ s týmto menom alebo e-mailom už existuje.';
    }
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrácia - Notes App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <h1>Notes App</h1>
            <h2>Registrácia</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Meno používateľa:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Heslo:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Potvrďte heslo:</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>

                <button type="submit" class="btn btn-primary">Zaregistrovať sa</button>
            </form>

            <p class="auth-link">Už máte účet? <a href="login.php">Prihláste sa</a></p>
        </div>
    </div>
</body>
</html>
