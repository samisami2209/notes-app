<?php
declare(strict_types=1);
$username = 'Demo používateľ';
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
                    <span>Prihlásený: <strong><?php echo htmlspecialchars($username); ?></strong></span>
                    <a href="logout.php" class="btn btn-logout">Odhlásiť sa</a>
                </div>
            </div>
        </header>

        <main class="dashboard">
            <div class="alert alert-success">Toto je ukážková verzia dashboardu. Funkcia ukladania poznámok je zatiaľ vo vývoji.</div>

            <div class="form-section">
                <h2>Nová poznámka</h2>
                <form method="POST" action="">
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
                <h2>Ukážka poznámok</h2>
                <div class="notes-grid">
                    <div class="note-card">
                        <div class="note-header">
                            <h3>Prvá poznámka</h3>
                        </div>
                        <div class="note-content">
                            Toto je ukážkový text poznámky. V tejto fáze je zobrazený len staticky.
                        </div>
                        <div class="note-footer">
                            <small>Vytvorená: 20.05.2026 16:00</small>
                        </div>
                    </div>
                    <div class="note-card">
                        <div class="note-header">
                            <h3>Nová aktivita</h3>
                        </div>
                        <div class="note-content">
                            Rozpracovaná verzia aplikácie obsahuje layout a formulár. Čoskoro bude pridaná databázová logika.
                        </div>
                        <div class="note-footer">
                            <small>Vytvorená: 20.05.2026 16:05</small>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
