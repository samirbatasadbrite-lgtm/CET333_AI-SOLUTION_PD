<?php
// gallery.php
// Innovation Gallery page for AI-Solutions website - Dynamically loaded from MySQL database

require_once 'config/db.php';
require_once 'includes/helpers.php';
include_once 'includes/header.php';

// Fetch gallery images
try {
    $stmt = $pdo->query("SELECT * FROM gallery ORDER BY id ASC");
    $gallery_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $gallery_items = [];
    $db_error = $e->getMessage();
}
?>

<!-- Header Banner -->
<section class="py-5 bg-white border-bottom">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold mb-3">Innovation <span class="text-primary-color">Gallery</span></h1>
        <p class="lead text-muted col-md-8 mx-auto">A visual journey through our AI labs, workspace, and team events.</p>
    </div>
</section>

<!-- Gallery Grid Section -->
<section class="py-6">
    <div class="container py-5">
        <?php if (isset($db_error)): ?>
            <div class="alert alert-warning text-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 d-block mb-2"></i>
                <strong>Database Error:</strong> Could not load gallery. Please verify connection configurations.<br>
                <code><?php echo htmlspecialchars($db_error); ?></code>
            </div>
        <?php elseif (empty($gallery_items)): ?>
            <div class="alert alert-info text-center" role="alert">
                No items found in the gallery database. Please seed the `gallery` table.
            </div>
        <?php else: ?>
            <!-- Responsive Grid: 3 columns desktop, 2 tablet, 1 mobile -->
            <div class="row g-4">
                <?php foreach ($gallery_items as $item): ?>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="custom-card p-3 bg-white">
                            <div class="overflow-hidden" style="height: 240px; border-radius: 8px;">
                                <img src="<?php echo get_image_url($item['image_url'], 'lab', $item['caption']); ?>" alt="<?php echo htmlspecialchars($item['caption']); ?>" class="w-100 h-100" style="object-fit: cover; transition: transform 0.5s ease;">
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
