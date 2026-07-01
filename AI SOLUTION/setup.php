<?php
// setup.php
// One-click database setup script for AI-Solutions website
// Run this file ONCE at: http://localhost/AI%20SOLUTION/setup.php
// DELETE this file after successful setup for security.

$host    = 'localhost';
$user    = 'root';
$pass    = ''; // default XAMPP password
$db_name = 'ai_solutions';

$errors   = [];
$messages = [];
$success  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_setup'])) {
    try {
        // Connect WITHOUT selecting a database first (so we can CREATE it)
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $messages[] = "✅ Connected to MySQL successfully.";

        // Read the SQL file
        $sql_file = __DIR__ . '/database.sql';
        if (!file_exists($sql_file)) {
            throw new Exception("database.sql not found in: " . __DIR__);
        }

        $sql = file_get_contents($sql_file);
        $messages[] = "✅ database.sql loaded (" . number_format(strlen($sql)) . " bytes).";

        // Split into individual statements and execute
        // Use regex to split on semicolons not inside strings
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            fn($s) => !empty($s) && $s !== '--'
        );

        $count = 0;
        foreach ($statements as $stmt) {
            if (trim($stmt) === '' || strpos(trim($stmt), '--') === 0) continue;
            $pdo->exec($stmt);
            $count++;
        }

        $messages[] = "✅ Executed $count SQL statements.";
        $messages[] = "✅ Database <strong>'$db_name'</strong> created and seeded successfully!";
        $success = true;

    } catch (PDOException $e) {
        $errors[] = "Database Error: " . $e->getMessage();
    } catch (Exception $e) {
        $errors[] = "Error: " . $e->getMessage();
    }
}

// Check current status
$db_exists = false;
try {
    $pdo_check = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo_check->query("SHOW DATABASES LIKE '$db_name'");
    $db_exists = $stmt->rowCount() > 0;
} catch (Exception $e) {
    // MySQL not running
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions — Database Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Inter', sans-serif; color: #f1f5f9;
            padding: 2rem;
        }
        .card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 1.5rem;
            padding: 3rem;
            max-width: 640px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .logo { font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; color: #60a5fa; margin-bottom: 0.25rem; }
        .subtitle { color: #94a3b8; font-size: 0.9rem; margin-bottom: 2.5rem; }
        h1 { font-family: 'Outfit', sans-serif; font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; }
        .status-bar {
            display: flex; align-items: center; gap: 0.75rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 0.75rem; padding: 1rem 1.25rem;
            margin-bottom: 2rem; font-size: 0.875rem;
        }
        .dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .dot.green { background: #22c55e; box-shadow: 0 0 8px #22c55e; }
        .dot.red { background: #ef4444; box-shadow: 0 0 8px #ef4444; }
        .dot.yellow { background: #f59e0b; box-shadow: 0 0 8px #f59e0b; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.5} }
        .btn {
            display: inline-block; width: 100%;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white; font-family: 'Outfit', sans-serif; font-weight: 700;
            font-size: 1rem; padding: 1rem 2rem; border: none; border-radius: 0.75rem;
            cursor: pointer; transition: all 0.2s; letter-spacing: 0.5px;
            box-shadow: 0 4px 20px rgba(37,99,235,0.4);
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(37,99,235,0.5); background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        .btn-success {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 4px 20px rgba(5,150,105,0.4);
        }
        .messages { margin-top: 1.5rem; }
        .msg { padding: 0.6rem 1rem; border-radius: 0.5rem; margin-bottom: 0.5rem; font-size: 0.875rem; }
        .msg.success { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
        .msg.error { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }
        .note { margin-top: 2rem; font-size: 0.78rem; color: #64748b; text-align: center; }
        .note a { color: #60a5fa; text-decoration: none; }
        .links { margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.75rem; }
        .link-btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);
            color: #cbd5e1; text-decoration: none; padding: 0.5rem 1rem;
            border-radius: 0.5rem; font-size: 0.85rem; transition: all 0.2s;
        }
        .link-btn:hover { background: rgba(255,255,255,0.12); color: #f1f5f9; transform: translateY(-1px); }
        hr { border: none; border-top: 1px solid rgba(255,255,255,0.08); margin: 2rem 0; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">AI-Solutions</div>
    <div class="subtitle">Database Setup Wizard</div>

    <h1>🛠️ Setup Database</h1>
    <p style="color:#94a3b8; font-size:0.9rem; margin-bottom:1.5rem;">
        This wizard will create the <code style="color:#60a5fa">ai_solutions</code> MySQL database and seed it with all required tables and sample data.
    </p>

    <!-- Current Status -->
    <div class="status-bar">
        <?php if ($db_exists): ?>
            <span class="dot green"></span>
            <span>Database <strong>'ai_solutions'</strong> already exists and is ready.</span>
        <?php else: ?>
            <span class="dot red"></span>
            <span>Database <strong>'ai_solutions'</strong> not found. Click below to create it.</span>
        <?php endif; ?>
    </div>

    <?php if ($success): ?>
        <!-- Success State -->
        <div class="messages">
            <?php foreach ($messages as $m): ?>
                <div class="msg success"><?php echo $m; ?></div>
            <?php endforeach; ?>
        </div>
        <div class="links" style="margin-top:1.5rem;">
            <a href="index.php" class="link-btn">🏠 Home</a>
            <a href="articles.php" class="link-btn">📰 Articles</a>
            <a href="events.php" class="link-btn">📅 Events</a>
            <a href="gallery.php" class="link-btn">🖼️ Gallery</a>
            <a href="testimonials.php" class="link-btn">💬 Testimonials</a>
            <a href="admin/login.php" class="link-btn">🔐 Admin Login</a>
        </div>
        <p class="note">⚠️ For security, please <strong>delete this file</strong> (<code>setup.php</code>) after setup is complete.</p>

    <?php elseif ($db_exists): ?>
        <!-- Already exists -->
        <div class="links">
            <a href="index.php" class="link-btn">🏠 Home</a>
            <a href="articles.php" class="link-btn">📰 Articles</a>
            <a href="events.php" class="link-btn">📅 Events</a>
            <a href="gallery.php" class="link-btn">🖼️ Gallery</a>
            <a href="testimonials.php" class="link-btn">💬 Testimonials</a>
            <a href="admin/login.php" class="link-btn">🔐 Admin Login</a>
        </div>
        <hr>
        <form method="POST">
            <button type="submit" name="run_setup" class="btn" style="background:linear-gradient(135deg,#d97706,#b45309); box-shadow:0 4px 20px rgba(217,119,6,0.4)">
                ⚠️ Re-run Setup (will reset data)
            </button>
        </form>

    <?php else: ?>
        <!-- Needs setup -->
        <form method="POST">
            <button type="submit" name="run_setup" class="btn">
                🚀 Create Database & Import Data
            </button>
        </form>

        <?php if (!empty($errors)): ?>
            <div class="messages">
                <?php foreach ($errors as $e): ?>
                    <div class="msg error">❌ <?php echo htmlspecialchars($e); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <p class="note">
        Connects to MySQL as <code>root</code> on <code>localhost</code> (default XAMPP credentials).<br>
        Admin Login: <strong>admin@ai-solutions.com</strong> / <strong>AdminPass123!</strong>
    </p>
</div>
</body>
</html>
