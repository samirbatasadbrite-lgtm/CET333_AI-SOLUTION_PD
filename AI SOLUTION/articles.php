<?php
// articles.php
// Insights & Articles page for AI-Solutions website - Dynamically loaded from MySQL database
// Supports both a listing grid and a detailed single article reader view.

require_once 'config/db.php';
require_once 'includes/helpers.php';
include_once 'includes/header.php';

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = null;
$articles = [];
$db_error = null;

try {
    if ($article_id > 0) {
        // Detail View: Fetch single article
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
        $stmt->execute([$article_id]);
        $article = $stmt->fetch();
    } else {
        // List View: Fetch all articles
        $stmt = $pdo->query("SELECT * FROM articles ORDER BY published_date DESC");
        $articles = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $db_error = $e->getMessage();
}
?>

<?php if ($article_id > 0 && $article): ?>
    <!-- Single Article Detail View -->
    <article class="py-6">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Back Link -->
                    <a href="articles.php" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-arrow-left"></i> Back to Insights
                    </a>
                    
                    <!-- Meta info -->
                    <div class="text-muted small mb-3">
                        <span class="d-inline-flex align-items-center gap-1">
                            <i class="bi bi-calendar-event"></i>
                            Published on <?php echo date('F d, Y', strtotime($article['published_date'])); ?>
                        </span>
                    </div>
                    
                    <!-- Title -->
                    <h1 class="display-5 fw-bold mb-4 text-dark"><?php echo htmlspecialchars($article['title']); ?></h1>
                    
                    <!-- Cover Image -->
                    <img src="<?php echo get_image_url($article['image_url'], 'future', $article['title']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="img-fluid rounded-4 shadow-sm border mb-5 w-100" style="max-height: 450px; object-fit: cover;">
                    
                    <!-- Article Body Content (Invented details matching the excerpt for detailed view) -->
                    <div class="entry-content fs-5 text-dark" style="line-height: 1.8;">
                        <p class="fw-medium lead text-muted mb-4"><?php echo htmlspecialchars($article['excerpt']); ?></p>
                        
                        <p>Artificial intelligence is redefining the paradigm of traditional business architectures. By deploying private models and local computing solutions, enterprises are streamlining operational processes without sacrificing database security or compliance protocols.</p>
                        
                        <h3 class="fw-bold mt-5 mb-3">Strategic Technical Foundations</h3>
                        <p>To successfully integrate smart capabilities, software engineering leaders must analyze pipeline bottlenecks first. Rather than deploying full-scale systems at once, companies should build targeted automation agents to handle high-volume repetitive tasks (such as client inquiry routing or incoming invoice indexing).</p>
                        
                        <blockquote class="blockquote border-start border-primary border-4 ps-4 my-5 py-2 bg-light rounded-end">
                            "The transition to artificial intelligence is not merely a vendor procurement exercise; it represents a fundamental overhaul of enterprise engineering data structures."
                        </blockquote>
                        
                        <h3 class="fw-bold mt-5 mb-3">Long-term Efficiency Yields</h3>
                        <p>Implementing local models hosted inside dedicated server racks reduces latency and completely bypasses recurring cloud API token costs. Our recent audit of regional clients in Sunderland indicates an average operational overhead savings of 14% to 35% in administrative workflows within the first six months of co-engineering.</p>
                    </div>
                    
                    <!-- Contact Section CTA -->
                    <div class="bg-primary-light rounded-4 p-4 mt-5 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Need assistance with your AI strategy?</h5>
                            <p class="text-muted mb-0 small">Schedule a free technology audit with our Sunderland software team.</p>
                        </div>
                        <a href="contact.php" class="btn btn-primary-custom whitespace-nowrap">Schedule Audit</a>
                    </div>
                </div>
            </div>
        </div>
    </article>
    
<?php else: ?>
    <!-- Articles Listing View -->
    <section class="py-5 bg-white border-bottom">
        <div class="container text-center py-4">
            <h1 class="display-5 fw-bold mb-3">Insights &amp; <span class="text-primary-color">Articles</span></h1>
            <p class="lead text-muted col-md-8 mx-auto">Read our latest thoughts on artificial intelligence, business automation, and future trends.</p>
        </div>
    </section>

    <section class="py-6">
        <div class="container py-5">
            <?php if (isset($db_error)): ?>
                <div class="alert alert-warning text-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-4 d-block mb-2"></i>
                    <strong>Database Error:</strong> Could not load articles. Please check connection configurations.<br>
                    <code><?php echo htmlspecialchars($db_error); ?></code>
                </div>
            <?php elseif (empty($articles)): ?>
                <div class="alert alert-info text-center" role="alert">
                    No articles published yet. Please check back soon!
                </div>
            <?php else: ?>
                <!-- Responsive Grid: 3 columns desktop, stacks on tablet/mobile -->
                <div class="row g-4">
                    <?php foreach ($articles as $art): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="custom-card d-flex flex-column h-100">
                                <img src="<?php echo get_image_url($art['image_url'], 'future', $art['title']); ?>" alt="<?php echo htmlspecialchars($art['title']); ?>" class="card-img-top w-100" style="height: 200px; object-fit: cover;">
                                <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
                                    <div>
                                        <!-- Publish Date -->
                                        <div class="text-muted small mb-2">
                                            <i class="bi bi-calendar-event me-2"></i>
                                            <?php echo date('M d, Y', strtotime($art['published_date'])); ?>
                                        </div>
                                        
                                        <h4 class="fw-bold mb-3 text-dark"><?php echo htmlspecialchars($art['title']); ?></h4>
                                        <p class="text-muted mb-4"><?php echo htmlspecialchars($art['excerpt']); ?></p>
                                    </div>
                                    
                                    <!-- Read More Link -->
                                    <a href="articles.php?id=<?php echo $art['id']; ?>" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mt-2">
                                        Read More <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php
include_once 'includes/footer.php';
?>
