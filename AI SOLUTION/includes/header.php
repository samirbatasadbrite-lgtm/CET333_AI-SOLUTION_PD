<?php
// includes/header.php
// Common page header for AI-Solutions website

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function to check if the current page is within the admin section
$is_admin_path = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$root_prefix = $is_admin_path ? '../' : './';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions - Sunderland Smart AI Start-Up</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?php echo $root_prefix; ?>assets/css/style.css">
</head>
<body>

<?php if (!$is_admin_path): ?>
<!-- Public Top Navigation Bar -->
<nav class="navbar navbar-expand-lg sticky-navbar py-3">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            <span class="logo-icon"></span>
            AI-Solutions
        </a>
        
        <!-- Toggle Button for Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="solutions.php">Solutions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="past-work.php">Past Work</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="testimonials.php">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="events.php">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="articles.php">Articles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin/dashboard.php">
                        <i class="bi bi-lock-fill"></i> Admin
                    </a>
                </li>
            </ul>
            <!-- Contact Us CTA Button -->
            <div class="d-flex">
                <a href="contact.php" class="btn btn-primary-custom">Contact Us</a>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>
