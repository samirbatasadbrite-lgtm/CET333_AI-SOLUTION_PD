<?php
// index.php
// Homepage of AI-Solutions website

require_once 'includes/helpers.php';
include_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left Column: Content -->
            <div class="col-lg-6">
                <span class="badge bg-primary-light text-primary-color mb-3 px-3 py-2 rounded-pill fw-semibold">Sunderland's Leading AI Startup</span>
                <h1 class="display-4 fw-bold mb-4" style="line-height: 1.2;">
                    Empower Your Business with <span class="hero-highlight">Smart AI</span>
                </h1>
                <p class="lead text-muted mb-5">
                    AI-Solutions designs, builds, and deploys high-performance, private artificial intelligence systems to automate manual workflows, analyze historical records, and optimize local enterprise productivity.
                </p>
                <div class="d-flex flex-wrap gap-3 hero-buttons">
                    <a href="solutions.php" class="btn btn-primary-custom px-4 py-3">Explore Solutions</a>
                    <a href="contact.php" class="btn btn-outline-custom px-4 py-3">Get in Touch</a>
                </div>
            </div>
            
            <!-- Right Column: Hero Graphic -->
            <div class="col-lg-6">
                <div class="position-relative">
                    <!-- Base Hero Image -->
                    <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=900&q=85&fit=crop" alt="AI Robotics Graphic" class="img-fluid rounded-4 shadow-lg border w-100" style="object-fit: cover; max-height: 420px;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-6 bg-white border-top border-bottom">
    <div class="container py-5">
        <div class="section-header text-center">
            <span class="text-primary-color fw-semibold">WHY WORK WITH US</span>
            <h2 class="d-block mt-2">Why Choose AI-Solutions?</h2>
            <p class="text-muted col-md-8 mx-auto mt-2">We build private, local-first artificial intelligence models with extreme focus on security, reliability, and local Sunderland-based engineering support.</p>
        </div>
        
        <div class="row g-4 mt-2">
            <!-- Feature 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="custom-card p-4 text-center">
                    <div class="card-icon-container mx-auto">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Private &amp; Secure</h5>
                    <p class="text-muted mb-0">Your corporate data never leaves your networks. We host models locally using private cloud infrastructures.</p>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="custom-card p-4 text-center">
                    <div class="card-icon-container mx-auto">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Bespoke Models</h5>
                    <p class="text-muted mb-0">No generic systems. We fine-tune models using your industry vocabulary, databases, and workflow rules.</p>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="custom-card p-4 text-center">
                    <div class="card-icon-container mx-auto">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-3">High Efficiency</h5>
                    <p class="text-muted mb-0">Automate hundreds of hours of manual copy-paste data tasks, processing records in seconds instead of days.</p>
                </div>
            </div>
            

        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 text-center bg-primary-color text-white position-relative" style="overflow: hidden;">
    <!-- Abstract circle graphics -->
    <div class="position-absolute" style="width:300px; height:300px; border-radius:50%; border:20px solid rgba(255,255,255,0.03); top:-100px; left:-100px;"></div>
    <div class="position-absolute" style="width:400px; height:400px; border-radius:50%; border:30px solid rgba(255,255,255,0.02); bottom:-200px; right:-100px;"></div>
    
    <div class="container py-4 position-relative">
        <h2 class="fw-bold mb-3">Ready to transition your business with AI?</h2>
        <p class="lead mb-4 opacity-75">Connect with our Sunderland engineering team to arrange a custom feasibility audit.</p>
        <a href="contact.php" class="btn btn-light btn-lg px-4 py-2 text-primary-color fw-semibold">Get Started Today</a>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
