<?php
// admin/dashboard.php
// Administration management dashboard for AI-Solutions start-up

require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Redirect if not authenticated
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Fetch Stats Counts and Recent Enquiries
try {
    // 1. Total Enquiries
    $stmt = $pdo->query("SELECT COUNT(*) FROM enquiries");
    $total_enquiries = $stmt->fetchColumn();

    // 2. Total Articles
    $stmt = $pdo->query("SELECT COUNT(*) FROM articles");
    $total_articles = $stmt->fetchColumn();

    // 3. Total Testimonials
    $stmt = $pdo->query("SELECT COUNT(*) FROM testimonials");
    $total_testimonials = $stmt->fetchColumn();

    // 4. Fetch 5 Recent Enquiries
    $stmt = $pdo->query("SELECT * FROM enquiries ORDER BY submitted_at DESC LIMIT 5");
    $recent_enquiries = $stmt->fetchAll();
} catch (PDOException $e) {
    $total_enquiries = $total_articles = $total_testimonials = 0;
    $recent_enquiries = [];
    $db_error = $e->getMessage();
}

$current_date = date('F d, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AI-Solutions</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
    <!-- Dark Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-header">
            <span class="logo-icon" style="width: 28px; height: 28px; border-width: 2.5px;"></span>
            <span class="admin-sidebar-logo">AI-Admin</span>
        </div>
        <ul class="admin-nav">
            <li class="admin-nav-item">
                <a href="dashboard.php" class="admin-nav-link active">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="enquiries.php" class="admin-nav-link">
                    <i class="bi bi-envelope-open-fill"></i> Enquiries
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="../index.php" target="_blank" class="admin-nav-link">
                    <i class="bi bi-globe"></i> View Site
                </a>
            </li>
            <li class="admin-nav-item mt-auto">
                <a href="logout.php" class="admin-nav-link text-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <main class="admin-main">
        <!-- Top Navigation Bar -->
        <header class="admin-navbar">
            <h5 class="fw-bold mb-0 text-dark">Management Panel</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small"><i class="bi bi-calendar3 me-2"></i><?php echo $current_date; ?></span>
                <span class="badge bg-primary px-3 py-2 rounded"><i class="bi bi-person-circle me-2"></i><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>
            </div>
        </header>

        <!-- Dynamic Content Body -->
        <div class="admin-content">
            <?php if (isset($db_error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>System Database Error:</strong> <?php echo htmlspecialchars($db_error); ?>
                </div>
            <?php endif; ?>

            <!-- Stat Summary Cards -->
            <div class="row g-4 mb-4">
                <!-- Stat Card 1: Enquiries -->
                <div class="col-md-4">
                    <div class="admin-card admin-stat-card border-start border-primary border-4">
                        <div class="admin-stat-info">
                            <span class="text-muted small fw-bold text-uppercase">Total Enquiries</span>
                            <h3><?php echo $total_enquiries; ?></h3>
                        </div>
                        <div class="admin-stat-icon bg-primary-light text-primary-color">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 2: Articles -->
                <div class="col-md-4">
                    <div class="admin-card admin-stat-card border-start border-success border-4">
                        <div class="admin-stat-info">
                            <span class="text-muted small fw-bold text-uppercase">Articles Published</span>
                            <h3><?php echo $total_articles; ?></h3>
                        </div>
                        <div class="admin-stat-icon" style="background-color: rgba(25, 135, 84, 0.1); color: #198754;">
                            <i class="bi bi-journal-text"></i>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 3: Testimonials -->
                <div class="col-md-4">
                    <div class="admin-card admin-stat-card border-start border-warning border-4">
                        <div class="admin-stat-info">
                            <span class="text-muted small fw-bold text-uppercase">Client Testimonials</span>
                            <h3><?php echo $total_testimonials; ?></h3>
                        </div>
                        <div class="admin-stat-icon" style="background-color: rgba(255, 193, 7, 0.1); color: #ffc107;">
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Enquiries Section -->
            <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0 text-dark">Recent Enquiries</h5>
                    <div class="d-flex align-items-center gap-2">
                        <a href="enquiries.php?export=csv" class="btn btn-sm btn-success d-flex align-items-center gap-1">
                            <i class="bi bi-file-earmark-spreadsheet-fill"></i> Export CSV
                        </a>
                        <a href="enquiries.php" class="btn btn-sm btn-primary-custom">View All</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Client Name</th>
                                <th>Company</th>
                                <th>Email</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_enquiries)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No enquiries logged yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_enquiries as $enquiry): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($enquiry['submitted_at'])); ?></td>
                                        <td class="fw-semibold"><?php echo htmlspecialchars($enquiry['name']); ?></td>
                                        <td><?php echo htmlspecialchars($enquiry['company'] ?? 'N/A'); ?></td>
                                        <td><a href="mailto:<?php echo htmlspecialchars($enquiry['email']); ?>"><?php echo htmlspecialchars($enquiry['email']); ?></a></td>
                                        <td class="text-end">
                                            <a href="enquiries.php" class="btn btn-sm btn-outline-custom">View Details</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
