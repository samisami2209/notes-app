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

// Spracovanie akcií
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($title) || empty($content)) {
            $error = 'Názov a obsah poznámky sú povinné.';
        } elseif ($note->create($user_id, $title, $content)) {
            $message = 'Poznámka bola úspešne vytvorená!';
        } else {
            $error = 'Chyba pri vytváraní poznámky.';
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($id === 0 || empty($title) || empty($content)) {
            $error = 'Všetky polia sú povinné.';
        } elseif ($note->update($id, $user_id, $title, $content)) {
            $message = 'Poznámka bola úspešne upravená!';
        } else {
            $error = 'Chyba pri úprave poznámky.';
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);

        if ($id === 0) {
            $error = 'Neplatná poznámka.';
        } elseif ($note->delete($id, $user_id)) {
            $message = 'Poznámka bola úspešne vymazaná!';
        } else {
            $error = 'Chyba pri mazaní poznámky.';
        }
    }
}

// GET akcie (zobrazenie editačného formulára)
$edit_note = null;
$action = $_GET['action'] ?? '';
$note_id = (int)($_GET['id'] ?? 0);

if ($action === 'edit' && $note_id > 0) {
    $edit_note = $note->getNoteById($note_id, $user_id);
    if (!$edit_note) {
        header('Location: dashboard.php');
        exit;
    }
}

// Získaj všetky poznámky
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
            <!-- Správy -->
            <?php if (!empty($message)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Formulár na vytvorenie/úpravu poznámky -->
            <div class="form-section">
                <h2><?php echo $edit_note ? 'Upraviť poznámku' : 'Nová poznámka'; ?></h2>
                
                <form method="POST" action="" class="note-form">
                    <input type="hidden" name="action" value="<?php echo $edit_note ? 'update' : 'create'; ?>">
                    <?php if ($edit_note): ?>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$edit_note['id']); ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="title">Názov:</label>
                        <input type="text" id="title" name="title" required 
                               value="<?php echo $edit_note ? htmlspecialchars($edit_note['title']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="content">Obsah:</label>
                        <textarea id="content" name="content" required rows="8"><?php echo $edit_note ? htmlspecialchars($edit_note['content']) : ''; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_note ? 'Uložiť zmeny' : 'Vytvoriť poznámku'; ?>
                        </button>
                        <?php if ($edit_note): ?>
                            <a href="dashboard.php" class="btn btn-secondary">Zrušiť</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Zoznam poznámok -->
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
                                    <div class="note-actions">
                                        <a href="?action=edit&id=<?php echo $n['id']; ?>" class="btn btn-sm btn-secondary">Upraviť</a>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $n['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Naozaj chcete vymazať túto poznámku?');">Vymazať</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="note-content">
                                    <?php echo nl2br(htmlspecialchars(substr($n['content'], 0, 200))); ?>
                                    <?php if (strlen($n['content']) > 200): ?>
                                        ...
                                    <?php endif; ?>
                                </div>
                                <div class="note-footer">
                                    <small>Vytvorená: <?php echo date('d.m.Y H:i', strtotime($n['created_at'])); ?></small>
                                    <small>Upravená: <?php echo date('d.m.Y H:i', strtotime($n['updated_at'])); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
