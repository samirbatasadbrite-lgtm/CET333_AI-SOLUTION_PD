<?php
// admin/login.php
// Admin authentication portal for AI-Solutions dashboard

require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        try {
            // Find administrator record
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_id'] = $admin['id'];
                
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid email address or password.";
            }
        } catch (PDOException $e) {
            $error = "Authentication system error. Please verify database connectivity.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AI-Solutions</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="login-container">
    <div class="login-card">
        <!-- Logo and Heading -->
        <div class="text-center mb-4">
            <div class="card-icon-container mx-auto mb-3" style="width: 60px; height: 60px;">
                <i class="bi bi-lock-fill fs-3"></i>
            </div>
            <h4 class="fw-bold mb-1">Admin Login</h4>
            <p class="text-muted small">Sign in to manage AI-Solutions portal</p>
        </div>
        
        <!-- Error Alerts -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger p-2 small mb-3 text-center" role="alert">
                <i class="bi bi-exclamation-octagon-fill me-1"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Login Form -->
        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="admin@ai-solutions.com" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary-custom w-100 py-2">Sign In</button>
        </form>
        
        <!-- Return Link -->
        <div class="text-center mt-4">
            <a href="../index.php" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Return to Site</a>
        </div>
    </div>
</div>

</body>
</html>
