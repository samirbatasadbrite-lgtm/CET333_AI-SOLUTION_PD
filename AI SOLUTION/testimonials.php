<?php
// testimonials.php
// Testimonials page for AI-Solutions website - Dynamically loaded from MySQL database

require_once 'config/db.php';
require_once 'includes/helpers.php';
include_once 'includes/header.php';

// Fetch all testimonials from the database
try {
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
    $testimonials = $stmt->fetchAll();
} catch (PDOException $e) {
    $testimonials = [];
    $db_error = $e->getMessage();
}

// Helper function to extract initials from Name
function get_initials($name) {
    $words = explode(" ", $name);
    $initials = "";
    foreach ($words as $w) {
        $initials .= strtoupper(substr($w, 0, 1));
    }
    return substr($initials, 0, 2);
}

// Background colors for avatars
$avatar_colors = ['#2563eb', '#10b981', '#7c3aed', '#db2777', '#0891b2', '#f59e0b'];
?>

<!-- Header Banner -->
<section class="py-5 bg-white border-bottom">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold mb-3">Client <span class="text-primary-color">Testimonials</span></h1>
        <p class="lead text-muted col-md-8 mx-auto">Hear from the businesses that have transformed their operations with our smart software.</p>
    </div>
</section>

<!-- Testimonials Content Grid -->
<section class="py-6">
    <div class="container py-5">
        <?php if (isset($db_error)): ?>
            <div class="alert alert-warning text-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 d-block mb-2"></i>
                <strong>Database Error:</strong> Could not load testimonials. Please make sure the database is configured. <br>
                <code><?php echo htmlspecialchars($db_error); ?></code>
            </div>
        <?php elseif (empty($testimonials)): ?>
            <div class="alert alert-info text-center" role="alert">
                No testimonials found in the database. Please add testimonials via phpMyAdmin or the database seeder.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($testimonials as $index => $t): ?>
                    <?php 
                    // Select a color based on the index to give variations
                    $color = $avatar_colors[$index % count($avatar_colors)];
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="custom-card p-4 d-flex flex-column justify-content-between h-100">
                            <div>
                                <!-- Star Rating Renders -->
                                <div class="star-rating mb-3 fs-5">
                                    <?php 
                                    $rating = (int)$t['rating'];
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $rating) {
                                            echo '<i class="bi bi-star-fill"></i> ';
                                        } else {
                                            echo '<i class="bi bi-star"></i> ';
                                        }
                                    }
                                    ?>
                                </div>
                                
                                <!-- Quote Quote -->
                                <blockquote class="blockquote fs-6 text-dark mb-4">
                                    "<?php echo htmlspecialchars($t['quote']); ?>"
                                </blockquote>
                            </div>
                            
                            <!-- Client Bio -->
                            <div class="d-flex align-items-center gap-3 pt-2">
                                <div class="avatar-circle" style="background-color: <?php echo $color; ?>;">
                                    <?php echo get_initials($t['client_name']); ?>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($t['client_name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($t['job_title']); ?>, <?php echo htmlspecialchars($t['company']); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
