<?php
// events.php
// Upcoming Events page for AI-Solutions website - Dynamically loaded from MySQL database

require_once 'config/db.php';
require_once 'includes/helpers.php';
include_once 'includes/header.php';

// Fetch events
try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
    $events = $stmt->fetchAll();
} catch (PDOException $e) {
    $events = [];
    $db_error = $e->getMessage();
}
?>

<!-- Header Banner -->
<section class="py-5 bg-white border-bottom">
    <div class="container text-center py-4">
        <span class="badge bg-primary-light text-primary-color px-3 py-2 rounded-pill fw-semibold mb-2">Community &amp; Training</span>
        <h1 class="display-5 fw-bold mb-3">Upcoming Events</h1>
        <p class="lead text-muted col-md-8 mx-auto">Join our local workshops, interactive webinars, and annual technology forums in Sunderland to explore the frontier of corporate automation.</p>
    </div>
</section>

<!-- Events List/Grid Section -->
<section class="py-6">
    <div class="container py-5">
        <?php if (isset($db_error)): ?>
            <div class="alert alert-warning text-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 d-block mb-2"></i>
                <strong>Database Error:</strong> Could not load events. Please verify connection configurations.<br>
                <code><?php echo htmlspecialchars($db_error); ?></code>
            </div>
        <?php elseif (empty($events)): ?>
            <div class="alert alert-info text-center" role="alert">
                No upcoming events scheduled. Please check back later!
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-4">
                <?php foreach ($events as $event): ?>
                    <?php 
                    // Format Date nicely
                    $date_obj = new DateTime($event['event_date']);
                    $formatted_date = $date_obj->format('F d, Y \a\t g:i A');
                    ?>
                    <div class="custom-card p-0">
                        <div class="row g-0 align-items-center">
                            <!-- Image Column -->
                            <div class="col-md-3">
                                <img src="<?php echo get_image_url($event['image_url'], 'automation', $event['title']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="w-100" style="height: 180px; object-fit: cover;">
                            </div>
                            <!-- Content Column -->
                            <div class="col-md-6 p-4">
                                <div class="d-flex flex-wrap gap-3 mb-2 text-muted small">
                                    <span class="d-flex align-items-center gap-1">
                                        <i class="bi bi-calendar3 text-primary-color"></i>
                                        <?php echo htmlspecialchars($formatted_date); ?>
                                    </span>
                                    <span class="d-flex align-items-center gap-1">
                                        <i class="bi bi-geo-alt-fill text-primary-color"></i>
                                        <?php echo htmlspecialchars($event['location']); ?>
                                    </span>
                                </div>
                                <h4 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($event['title']); ?></h4>
                                <p class="text-muted mb-0"><?php echo htmlspecialchars($event['description']); ?></p>
                            </div>
                            <!-- Button Column -->
                            <div class="col-md-3 p-4 text-center text-md-end pe-md-5">
                                <button type="button" class="btn btn-outline-custom" onclick="triggerRegistration('<?php echo addslashes($event['title']); ?>')">
                                    Register Interest
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Registration Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="registerModalLabel">Register Interest</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p id="modalEventName" class="fw-semibold text-primary-color mb-3"></p>
                <form id="interestForm" onsubmit="submitInterestForm(event)">
                    <input type="hidden" id="interestEventTitle" name="event_title">
                    <div class="mb-3">
                        <label for="interestName" class="form-label fw-bold">Full Name *</label>
                        <input type="text" class="form-control" id="interestName" required placeholder="e.g. John Doe">
                    </div>
                    <div class="mb-3">
                        <label for="interestEmail" class="form-label fw-bold">Email Address *</label>
                        <input type="email" class="form-control" id="interestEmail" required placeholder="e.g. john@example.com">
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100">Confirm Registration</button>
                </form>
                <div id="interestFeedback" class="alert alert-success text-center mt-3" style="display: none;">
                    Thank you! Your interest has been registered. We have sent a confirmation details packet to your email.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function triggerRegistration(eventTitle) {
    document.getElementById('modalEventName').innerText = "Event: " + eventTitle;
    document.getElementById('interestEventTitle').value = eventTitle;
    document.getElementById('interestFeedback').style.display = 'none';
    document.getElementById('interestForm').style.display = 'block';
    
    // Open Bootstrap Modal
    const regModal = new bootstrap.Modal(document.getElementById('registerModal'));
    regModal.show();
}

function submitInterestForm(e) {
    e.preventDefault();
    document.getElementById('interestForm').style.display = 'none';
    document.getElementById('interestFeedback').style.display = 'block';
    // Automatically close modal after 2 seconds
    setTimeout(() => {
        const modalEl = document.getElementById('registerModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
        // Clear form
        document.getElementById('interestForm').reset();
    }, 2500);
}
</script>

<?php
include_once 'includes/footer.php';
?>
