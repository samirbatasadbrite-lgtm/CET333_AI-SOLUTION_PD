<?php
// contact.php
// Contact page and form submission processor for AI-Solutions website
// Implements client-side checks and server-side PHP validation/PDO prepared statements

require_once 'config/db.php';
require_once 'includes/helpers.php';

$errors = [];
$success_message = "";

// Form fields state retention variables
$form_name = "";
$form_email = "";
$form_phone = "";
$form_company = "";
$form_country = "";
$form_job_title = "";
$form_job_details = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitize input values
    $form_name = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
    $form_email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $form_phone = isset($_POST['phone']) ? trim(strip_tags($_POST['phone'])) : '';
    $form_company = isset($_POST['company']) ? trim(strip_tags($_POST['company'])) : '';
    $form_country = isset($_POST['country']) ? trim(strip_tags($_POST['country'])) : '';
    $form_job_title = isset($_POST['job_title']) ? trim(strip_tags($_POST['job_title'])) : '';
    $form_job_details = isset($_POST['job_details']) ? trim(strip_tags($_POST['job_details'])) : '';

    // 2. Server-side Validation checks
    if (empty($form_name)) {
        $errors['name'] = "Full Name is required.";
    } elseif (strlen($form_name) < 2) {
        $errors['name'] = "Full Name must be at least 2 characters long.";
    }

    if (empty($form_email)) {
        $errors['email'] = "Email Address is required.";
    } elseif (!filter_var($form_email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email format (e.g. user@domain.com).";
    }

    if (empty($form_job_details)) {
        $errors['job_details'] = "Project Scope / Job Details are required.";
    } elseif (strlen($form_job_details) < 10) {
        $errors['job_details'] = "Project Scope must be at least 10 characters long.";
    }

    // 3. Process database insertion if no validation errors exist
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO enquiries (name, email, phone, company, country, job_title, job_details) 
                    VALUES (:name, :email, :phone, :company, :country, :job_title, :job_details)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name'        => $form_name,
                ':email'       => $form_email,
                ':phone'       => !empty($form_phone) ? $form_phone : null,
                ':company'     => !empty($form_company) ? $form_company : null,
                ':country'     => !empty($form_country) ? $form_country : null,
                ':job_title'   => !empty($form_job_title) ? $form_job_title : null,
                ':job_details' => $form_job_details
            ]);

            $inserted_id = $pdo->lastInsertId();

            // Handle AJAX Submit (Chatbot widget)
            if (isset($_POST['ajax_submit'])) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'enquiry_id' => $inserted_id
                ]);
                exit;
            }

            // Standard HTML POST success
            $success_message = "Thank you! Your enquiry has been submitted successfully. (Reference ID: #" . $inserted_id . ")";
            
            // Clear inputs on success
            $form_name = $form_email = $form_phone = $form_company = $form_country = $form_job_title = $form_job_details = "";

        } catch (PDOException $e) {
            $db_err_msg = "Database writing failed. Please check MySQL logs.";
            if (isset($_POST['ajax_submit'])) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'errors' => [$db_err_msg]
                ]);
                exit;
            }
            $errors['db'] = $db_err_msg . " (" . $e->getMessage() . ")";
        }
    } else {
        // Handle AJAX validation errors
        if (isset($_POST['ajax_submit'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'errors' => array_values($errors)
            ]);
            exit;
        }
    }
}

// Render regular page layout
include_once 'includes/header.php';
?>

<!-- Header Banner -->
<section class="py-5 bg-white border-bottom">
    <div class="container text-center py-4">
        <span class="badge bg-primary-light text-primary-color px-3 py-2 rounded-pill fw-semibold mb-2">Connect With Us</span>
        <h1 class="display-5 fw-bold mb-3">Contact Us</h1>
        <p class="lead text-muted col-md-8 mx-auto">Have questions about automating workflows or custom chatbot integrations? Submit your requirements and our Sunderland engineering team will get back to you.</p>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-6">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Left Info Panel -->
            <div class="col-lg-5">
                <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                    <h3 class="fw-bold mb-4">Contact Information</h3>
                    <p class="text-muted mb-5">Fill out our form or contact us through any of the options below. Our engineers are ready to discuss your business requirements.</p>
                    
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="fs-4 text-primary-color bg-primary-light rounded-3 px-3 py-2">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Head Office</h6>
                            <p class="text-muted mb-0">Sunderland Software Centre, Tavistock Place, Sunderland, SR1 3PL</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="fs-4 text-primary-color bg-primary-light rounded-3 px-3 py-2">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Address</h6>
                            <p class="text-muted mb-0"><a href="mailto:info@ai-solutions.co.uk" class="text-decoration-none text-muted">info@ai-solutions.co.uk</a></p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="fs-4 text-primary-color bg-primary-light rounded-3 px-3 py-2">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Phone Number</h6>
                            <p class="text-muted mb-0">+44 191 123 4567</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start gap-3">
                        <div class="fs-4 text-primary-color bg-primary-light rounded-3 px-3 py-2">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Office Hours</h6>
                            <p class="text-muted mb-0">Monday – Friday: 9:00 AM – 5:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Form Panel -->
            <div class="col-lg-7">
                <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                    <h3 class="fw-bold mb-4">Submit Enquiry</h3>
                    
                    <!-- Success/Error Alerts -->
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                            <div><?php echo $success_message; ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Validation Failed:</strong> Please fix the errors highlighted below.
                            <?php if (isset($errors['db'])): ?>
                                <div class="small mt-1"><?php echo $errors['db']; ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Public Form -->
                    <form action="contact.php" method="POST" id="publicEnquiryForm" novalidate>
                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name *</label>
                                <input type="text" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($form_name); ?>" placeholder="e.g. Sarah Jenkins" required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address *</label>
                                <input type="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($form_email); ?>" placeholder="e.g. sarah@optima.com" required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($form_phone); ?>" placeholder="Optional">
                            </div>
                            
                            <!-- Company -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Company Name</label>
                                <input type="text" name="company" class="form-control" value="<?php echo htmlspecialchars($form_company); ?>" placeholder="Optional">
                            </div>
                            
                            <!-- Country -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Country</label>
                                <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($form_country); ?>" placeholder="Optional">
                            </div>
                            
                            <!-- Job Title -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Job Title</label>
                                <input type="text" name="job_title" class="form-control" value="<?php echo htmlspecialchars($form_job_title); ?>" placeholder="Optional">
                            </div>
                            
                            <!-- Job Details -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Project Scope / Job Details *</label>
                                <textarea name="job_details" rows="5" class="form-control <?php echo isset($errors['job_details']) ? 'is-invalid' : ''; ?>" placeholder="Please describe what workflows you need automated, or the specifications for model training/integration..." required><?php echo htmlspecialchars($form_job_details); ?></textarea>
                                <?php if (isset($errors['job_details'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['job_details']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3">Submit Enquiry</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
