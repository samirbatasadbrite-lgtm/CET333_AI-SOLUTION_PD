<?php
// admin/enquiries.php
// Manage user enquiries with collapsible details and CSV exporting capabilities

require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Redirect if not authenticated
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 1. Handle Delete Enquiry Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['flash_error'] = 'Invalid security token. Action blocked.';
        header('Location: enquiries.php');
        exit;
    }
    $delete_id = intval($_POST['enquiry_id'] ?? 0);
    if ($delete_id > 0) {
        try {
            $del_stmt = $pdo->prepare("DELETE FROM enquiries WHERE id = ?");
            $del_stmt->execute([$delete_id]);
            $_SESSION['flash_success'] = 'Enquiry #' . $delete_id . ' has been permanently deleted.';
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = 'Failed to delete enquiry: ' . $e->getMessage();
        }
    } else {
        $_SESSION['flash_error'] = 'Invalid enquiry ID.';
    }
    header('Location: enquiries.php');
    exit;
}

// Generate CSRF token if not present
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 2. Handle Export to CSV Action
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    try {
        $stmt = $pdo->query("SELECT * FROM enquiries ORDER BY submitted_at DESC");
        $all_records = $stmt->fetchAll();

        // Set response headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="ai_solutions_enquiries_' . date('Ymd_His') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Write header row
        fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Company', 'Country', 'Job Title', 'Job Details', 'Submitted At']);
        
        // Write data rows
        foreach ($all_records as $row) {
            fputcsv($output, [
                $row['id'],
                $row['name'],
                $row['email'],
                $row['phone'] ?? '',
                $row['company'] ?? '',
                $row['country'] ?? '',
                $row['job_title'] ?? '',
                $row['job_details'],
                $row['submitted_at']
            ]);
        }
        
        fclose($output);
        exit;
    } catch (PDOException $e) {
        die("Export failed: " . $e->getMessage());
    }
}

// 3. Fetch All Enquiries
try {
    $stmt = $pdo->query("SELECT * FROM enquiries ORDER BY submitted_at DESC");
    $enquiries = $stmt->fetchAll();
} catch (PDOException $e) {
    $enquiries = [];
    $db_error = $e->getMessage();
}

$current_date = date('F d, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Enquiries - AI-Solutions</title>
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
                <a href="dashboard.php" class="admin-nav-link">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="enquiries.php" class="admin-nav-link active">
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
            <h5 class="fw-bold mb-0 text-dark">Manage Enquiries</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small"><i class="bi bi-calendar3 me-2"></i><?php echo $current_date; ?></span>
                <span class="badge bg-primary px-3 py-2 rounded"><i class="bi bi-person-circle me-2"></i><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>
            </div>
        </header>

        <!-- Content Body -->
        <div class="admin-content">
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($db_error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Database Error:</strong> <?php echo htmlspecialchars($db_error); ?>
                </div>
            <?php endif; ?>

            <!-- Toolbar Panel -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h6 class="text-muted mb-0 fw-semibold">Submitted client scopes and enquiries</h6>
                
                <!-- CSV Export Trigger -->
                <a href="enquiries.php?export=csv" class="btn btn-success d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i> Export to CSV
                </a>
            </div>

            <!-- Enquiries Collapsible Rows -->
            <?php if (empty($enquiries)): ?>
                <div class="admin-card text-center py-5 text-muted">
                    <i class="bi bi-envelope-x-fill fs-1 d-block mb-3 opacity-50"></i>
                    <h5>No Enquiries Found</h5>
                    <p class="mb-0 small">When clients submit forms, they will show up here.</p>
                </div>
            <?php else: ?>
                <div class="enquiries-accordion-list">
                    <?php foreach ($enquiries as $item): ?>
                        <div class="enquiry-list-item">
                            <!-- Collapsible Trigger Head -->
                            <div class="enquiry-summary">
                                <div class="row align-items-center w-100 g-2">
                                    <div class="col-6 col-md-3">
                                        <span class="fw-bold text-dark d-block"><?php echo htmlspecialchars($item['name']); ?></span>
                                        <small class="text-muted"><?php echo htmlspecialchars($item['email']); ?></small>
                                    </div>
                                    <div class="col-6 col-md-3 text-start">
                                        <span class="badge bg-light text-dark border px-2 py-1"><?php echo htmlspecialchars($item['company'] ?? 'No Company'); ?></span>
                                    </div>
                                    <div class="col-6 col-md-3 text-muted small text-start">
                                        <i class="bi bi-calendar-event me-2"></i><?php echo date('M d, Y - h:i A', strtotime($item['submitted_at'])); ?>
                                    </div>
                                    <div class="col-6 col-md-3 text-end d-flex align-items-center justify-content-end gap-2">
                                        <span class="small text-primary-color me-2">Expand Details</span>
                                        <i class="bi bi-chevron-down chevron-icon fs-6"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Collapsible Content Details -->
                            <div class="enquiry-details">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm-6 col-md-3">
                                        <strong class="text-dark d-block small text-uppercase">Telephone</strong>
                                        <span class="text-muted"><?php echo htmlspecialchars($item['phone'] ?? 'Not provided'); ?></span>
                                    </div>
                                    <div class="col-sm-6 col-md-3">
                                        <strong class="text-dark d-block small text-uppercase">Job Title</strong>
                                        <span class="text-muted"><?php echo htmlspecialchars($item['job_title'] ?? 'Not provided'); ?></span>
                                    </div>
                                    <div class="col-sm-6 col-md-3">
                                        <strong class="text-dark d-block small text-uppercase">Country</strong>
                                        <span class="text-muted"><?php echo htmlspecialchars($item['country'] ?? 'Not provided'); ?></span>
                                    </div>
                                    <div class="col-sm-6 col-md-3">
                                        <strong class="text-dark d-block small text-uppercase">Reference ID</strong>
                                        <span class="text-muted">#<?php echo $item['id']; ?></span>
                                    </div>
                                </div>
                                <div class="border-top pt-3">
                                    <strong class="text-dark d-block mb-2 small text-uppercase">Project Scope / Details</strong>
                                    <div class="p-3 bg-white border rounded text-dark fs-6" style="white-space: pre-wrap;"><?php echo htmlspecialchars($item['job_details']); ?></div>
                                </div>
                                <!-- Delete Button -->
                                <div class="d-flex justify-content-end mt-3 pt-3 border-top">
                                    <button type="button"
                                        class="btn btn-sm btn-danger d-flex align-items-center gap-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-enquiry-id="<?php echo $item['id']; ?>"
                                        data-enquiry-name="<?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>">
                                        <i class="bi bi-trash3-fill"></i> Delete Enquiry
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- ===== Delete Confirmation Modal ===== -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <p class="mb-1">You are about to permanently delete the enquiry from:</p>
                <p class="fw-bold fs-5 text-danger mb-3" id="deleteModalName"></p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    This action <strong>cannot be undone</strong>. The record will be removed from the database.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Cancel
                </button>
                <form method="POST" action="enquiries.php" id="deleteForm">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <input type="hidden" name="enquiry_id" id="deleteEnquiryId" value="">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash3-fill me-1"></i>Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom Site JS -->
<script src="../assets/js/script.js"></script>

<script>
    // Populate delete modal with the correct enquiry ID and name
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        document.getElementById('deleteEnquiryId').value = btn.getAttribute('data-enquiry-id');
        document.getElementById('deleteModalName').textContent = btn.getAttribute('data-enquiry-name');
    });
</script>

</body>
</html>
