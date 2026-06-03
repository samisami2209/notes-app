<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Note.php';

use Config\Database;
use Classes\Auth;
use Classes\Note;

Auth::requireLogin();

$db = (new Database())->getConnection();
$note = new Note($db);
$user_id = Auth::getUserId();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title) || empty($content)) {
        $error = 'Názov a obsah poznámky sú povinné.';
    } elseif ($note->create($user_id, $title, $content)) {
        $message = 'Poznámka bola úspešne vytvorená!';
    } else {
        $error = 'Chyba pri vytváraní poznámky.';
    }
}

$notes = $note->getNotesByUser($user_id);
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Notes App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <h1>Notes App</h1>
                <div class="user-info">
                    <span>Prihlásený: <strong><?php echo htmlspecialchars(Auth::getUsername()); ?></strong></span>
                    <form method="POST" action="logout.php" style="display: inline;">
                        <button type="submit" class="btn btn-logout">Odhlásiť sa</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="dashboard">
            <?php if (!empty($message)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="form-section">
                <h2>Nová poznámka</h2>
                <form method="POST" action="" class="note-form">
                    <input type="hidden" name="action" value="create">

                    <div class="form-group">
                        <label for="title">Názov:</label>
                        <input type="text" id="title" name="title" required>
                    </div>

                    <div class="form-group">
                        <label for="content">Obsah:</label>
                        <textarea id="content" name="content" required rows="8"></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Vytvoriť poznámku</button>
                    </div>
                </form>
            </div>

            <div class="notes-section">
                <h2>Vaše poznámky (<?php echo count($notes); ?>)</h2>

                <?php if (empty($notes)): ?>
                    <p class="no-notes">Zatiaľ nemáte žiadne poznámky. Vytvorte si prvú!</p>
                <?php else: ?>
                    <div class="notes-grid">
                        <?php foreach ($notes as $n): ?>
                            <div class="note-card">
                                <div class="note-header">
                                    <h3><?php echo htmlspecialchars($n['title']); ?></h3>
                                </div>
                                <div class="note-content">
                                    <?php echo nl2br(htmlspecialchars(substr($n['content'], 0, 200))); ?>
                                    <?php if (strlen($n['content']) > 200): ?>
                                        ...
                                    <?php endif; ?>
                                </div>
                                <div class="note-footer">
                                    <small>Vytvorená: <?php echo date('d.m.Y H:i', strtotime($n['created_at'])); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
