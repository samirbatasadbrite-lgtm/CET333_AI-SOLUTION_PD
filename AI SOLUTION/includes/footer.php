<?php
// includes/footer.php
// Common page footer for AI-Solutions website

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_admin_path = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$root_prefix = $is_admin_path ? '../' : './';
?>

<?php if (!$is_admin_path): ?>
<!-- Public Footer Section -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <!-- Column 1: Company Blurb -->
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="logo-icon" style="width: 24px; height: 24px; border-width: 2px; animation: none;"></span>
                    <h5 class="fw-bold mb-0 text-white">AI-Solutions</h5>
                </div>
                <p class="pe-md-5">Transforming businesses through smart software and cutting-edge artificial intelligence. Based in Sunderland.</p>
            </div>
            
            <!-- Column 2: Quick Links -->
            <div class="col-md-3">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="solutions.php" class="footer-link">Our Solutions</a></li>
                    <li><a href="past-work.php" class="footer-link">Past Work</a></li>
                    <li><a href="events.php" class="footer-link">Upcoming Events</a></li>
                    <li><a href="contact.php" class="footer-link">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Column 3: Contact Info -->
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Contact</h5>
                <ul class="list-unstyled d-flex flex-column gap-3">
                    <li class="footer-contact-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Sunderland Software Centre</span>
                    </li>
                    <li class="footer-contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto:info@ai-solutions.co.uk">info@ai-solutions.co.uk</a>
                    </li>
                    <li class="footer-contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span>+44 191 123 4567</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright Bottom -->
        <div class="row footer-bottom text-center">
            <div class="col-12">
                <p class="mb-0">&copy; 2026 AI-Solutions. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<!-- Floating AI Chatbot Widget -->
<!-- Chat Bubble Trigger -->
<button id="chatBubble" class="chat-widget-bubble" aria-label="Open Chatbot Assistant">
    <i class="bi bi-chat-dots-fill"></i>
    <span class="badge-dot"></span>
</button>

<!-- Chat Window Panel -->
<div id="chatPanel" class="chat-panel">
    <!-- Chat Header -->
    <div class="chat-header">
        <div class="d-flex align-items-center gap-2">
            <span class="logo-icon" style="width: 24px; height: 24px; border-width: 2px;"></span>
            <h6>AI Assistant</h6>
        </div>
        <button id="chatClose" class="chat-close-btn" aria-label="Close Chat Window">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    
    <!-- Chat Message Log -->
    <div id="chatBody" class="chat-body">
        <div class="chat-message bot">
            Hello! I am your AI-Solutions assistant. 🤖<br><br>
            Ask me anything about our software engineering solutions, office hours, or how to get in touch. Or submit an enquiry right here in the chat! Click the <strong>Submit Enquiry</strong> button below:
            <button class="btn btn-sm btn-primary-custom mt-2 w-100" onclick="showChatEnquiryForm()">Submit Enquiry</button>
        </div>
    </div>
    
    <!-- Chat Input Box -->
    <div class="chat-footer">
        <form id="chatForm">
            <div class="chat-input-group">
                <button type="button" class="chat-btn-attach" aria-label="Attach File">
                    <i class="bi bi-paperclip"></i>
                </button>
                <input type="text" id="chatInput" placeholder="Ask me anything..." required autocomplete="off">
                <button type="submit" class="chat-btn-send" aria-label="Send Message">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

<!-- Custom Site JavaScript -->
<script src="<?php echo $root_prefix; ?>assets/js/script.js"></script>

</body>
</html>
