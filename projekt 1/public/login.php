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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Prosím, vyplňte všetky polia.';
    } elseif ($user->login($username, $password)) {
        Auth::login($user->getId(), $user->getUsername());
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Nesprávné prihlasovací údaje.';
    }
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prihlásenie - Notes App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <h1>Notes App</h1>
            <h2>Prihlásenie</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Meno používateľa:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Heslo:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Prihlásiť sa</button>
            </form>

            <p class="auth-link">Ešte nemáte účet? <a href="register.php">Zaregistrujte sa</a></p>
        </div>
    </div>
</body>
</html>
