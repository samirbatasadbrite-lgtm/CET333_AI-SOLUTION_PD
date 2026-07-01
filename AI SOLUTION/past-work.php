<?php
// past-work.php
// Past Work (Portfolio) page for AI-Solutions website

require_once 'includes/helpers.php';
include_once 'includes/header.php';
?>

<!-- Header Banner -->
<section class="py-5 bg-white border-bottom">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold mb-3"><span class="text-primary-color">Past Work</span> &amp; Prototypes</h1>
        <p class="lead text-muted col-md-8 mx-auto">A selection of our recent projects showcasing how AI-Solutions has helped businesses modernize their operations.</p>
    </div>
</section>

<!-- Portfolio Section -->
<section class="py-6">
    <div class="container py-5">
        <div class="row g-4">
            
            <!-- Project 1 -->
            <div class="col-md-6">
                <div class="custom-card">
                    <img src="<?php echo get_image_url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80&fit=crop', 'analytics', 'Retail Demand Forecasting'); ?>" alt="Retail Demand Forecasting" class="card-img-top w-100" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <span class="text-primary-color fw-bold text-uppercase fs-6 tracking-wide d-block mb-2">Predictive Analytics</span>
                        <h4 class="fw-bold mb-3">Retail Demand Forecasting</h4>
                        <p class="text-muted mb-4">Developed a custom machine learning model for a national retailer that predicts inventory needs with 94% accuracy, reducing stockouts by 30%.</p>
                    </div>
                </div>
            </div>
            
            <!-- Project 2 -->
            <div class="col-md-6">
                <div class="custom-card">
                    <img src="<?php echo get_image_url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=800&q=80&fit=crop', 'automation', 'Automated HR Assistant'); ?>" alt="Automated HR Assistant" class="card-img-top w-100" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <span class="text-primary-color fw-bold text-uppercase fs-6 tracking-wide d-block mb-2">NLP &amp; Chatbot</span>
                        <h4 class="fw-bold mb-3">Automated HR Assistant</h4>
                        <p class="text-muted mb-4">Built an internal conversational AI for a 500+ employee firm that handles leave requests, policy queries, and onboarding documentation automatically.</p>
                    </div>
                </div>
            </div>
            
            <!-- Project 3 -->
            <div class="col-md-6">
                <div class="custom-card">
                    <img src="<?php echo get_image_url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=800&q=80&fit=crop', 'lab', 'Defect Detection System'); ?>" alt="Defect Detection System" class="card-img-top w-100" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <span class="text-primary-color fw-bold text-uppercase fs-6 tracking-wide d-block mb-2">Computer Vision</span>
                        <h4 class="fw-bold mb-3">Defect Detection System</h4>
                        <p class="text-muted mb-4">Integrated a real-time computer vision system on a manufacturing line to identify product defects, saving the client thousands in potential returns.</p>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="col-md-6">
                <div class="custom-card">
                    <img src="<?php echo get_image_url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800&q=80&fit=crop', 'future', 'Secure AI Cloud Migration'); ?>" alt="Secure AI Cloud Migration" class="card-img-top w-100" style="height: 250px; object-fit: cover;">
                    <div class="p-4">
                        <span class="text-primary-color fw-bold text-uppercase fs-6 tracking-wide d-block mb-2">Infrastructure</span>
                        <h4 class="fw-bold mb-3">Secure AI Cloud Migration</h4>
                        <p class="text-muted mb-4">Migrated legacy data pipelines to a modern, secure AI-ready cloud architecture, enabling faster model training and deployment.</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
