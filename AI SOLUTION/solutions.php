<?php
// solutions.php
// Solutions page for AI-Solutions website

require_once 'includes/helpers.php';
include_once 'includes/header.php';
?>

<!-- Header Banner -->
<section class="py-5 bg-white border-bottom">
    <div class="container text-center py-4">
        <span class="badge bg-primary-light text-primary-color px-3 py-2 rounded-pill fw-semibold mb-2">Our Capabilities</span>
        <h1 class="display-5 fw-bold mb-3">Our AI Solutions</h1>
        <p class="lead text-muted col-md-8 mx-auto">We engineer bespoke, secure software architectures integrating high-fidelity machine learning, NLP, and neural models directly into your business logic.</p>
    </div>
</section>

<!-- Solutions Grid Section -->
<section class="py-6">
    <div class="container py-5">
        <div class="row g-4">
            
            <!-- Solution 1: Custom AI Chatbots -->
            <div class="col-md-6 col-lg-4">
                <div class="custom-card p-5">
                    <div class="card-icon-container">
                        <i class="bi bi-chat-left-dots-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Custom AI Chatbots</h4>
                    <p class="text-muted">Deploy secure, conversational virtual assistants engineered using local Large Language Models (LLMs). Fully integrated into your existing CRM, websites, and intranet systems to automate visitor enquiries and customer service routing.</p>
                    <a href="contact.php" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mt-3">
                        Enquire Now <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Solution 2: Predictive Analytics -->
            <div class="col-md-6 col-lg-4">
                <div class="custom-card p-5">
                    <div class="card-icon-container">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Predictive Analytics</h4>
                    <p class="text-muted">Analyze complex historical datasets to forecast market trends, logistical delays, client churn, and warehouse inventory needs. We construct tailor-made regression models and time-series pipelines to optimize operational margins.</p>
                    <a href="contact.php" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mt-3">
                        Enquire Now <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Solution 3: Workflow Automation -->
            <div class="col-md-6 col-lg-4">
                <div class="custom-card p-5">
                    <div class="card-icon-container">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Workflow Automation</h4>
                    <p class="text-muted">Eradicate repetitive data entry pipelines by linking smart automation agents. Auto-sort, parse, index, and upload transaction records, incoming invoice files, and customer feedback logs directly into your databases.</p>
                    <a href="contact.php" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mt-3">
                        Enquire Now <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Solution 4: Computer Vision -->
            <div class="col-md-6 col-lg-4">
                <div class="custom-card p-5">
                    <div class="card-icon-container">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Computer Vision</h4>
                    <p class="text-muted">Deploy convolutional neural networks (CNNs) for industrial manufacturing quality control, retail queue tracking, automated workspace safety monitoring, and secure keyless access authorization using local camera inputs.</p>
                    <a href="contact.php" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mt-3">
                        Enquire Now <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Solution 5: Natural Language Processing -->
            <div class="col-md-6 col-lg-4">
                <div class="custom-card p-5">
                    <div class="card-icon-container">
                        <i class="bi bi-chat-quote-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Natural Language Processing</h4>
                    <p class="text-muted">Translate and extract critical items from complex paperwork, legal contracts, or customer feedback text automatically. We engineer custom tokenizers, sentiment classifiers, and document summary generators.</p>
                    <a href="contact.php" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mt-3">
                        Enquire Now <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Solution 6: Enterprise AI Infrastructure -->
            <div class="col-md-6 col-lg-4">
                <div class="custom-card p-5">
                    <div class="card-icon-container">
                        <i class="bi bi-hdd-network-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Enterprise AI Infrastructure</h4>
                    <p class="text-muted">Equip your team with high-capacity local GPU clusters and virtual machine servers optimized specifically for hosting secure LLMs, neural model training, and private deep-learning APIs locally in Sunderland.</p>
                    <a href="contact.php" class="text-primary-color fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 mt-3">
                        Enquire Now <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
