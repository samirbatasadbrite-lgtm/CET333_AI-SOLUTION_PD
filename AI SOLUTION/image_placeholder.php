<?php
// image_placeholder.php
// Generates beautiful dynamic SVG placeholders on-the-fly to support local execution without broken images

header('Content-Type: image/svg+xml');

$text = isset($_GET['text']) ? htmlspecialchars($_GET['text']) : 'AI-Solutions';
$type = isset($_GET['type']) ? $_GET['type'] : 'default';

// Color themes based on content type
switch ($type) {
    case 'automation':
        $stop1 = '#047857'; // Green theme
        $stop2 = '#10b981';
        $icon = '<rect x="360" y="210" width="80" height="80" rx="15" fill="none" stroke="white" stroke-width="4" stroke-dasharray="10 5" opacity="0.3"/>';
        break;
    case 'analytics':
        $stop1 = '#7c3aed'; // Purple theme
        $stop2 = '#a78bfa';
        $icon = '<path d="M350 280 L380 230 L410 250 L450 200" fill="none" stroke="white" stroke-width="5" stroke-linecap="round" opacity="0.4"/>';
        break;
    case 'future':
        $stop1 = '#db2777'; // Pink/Rose theme
        $stop2 = '#f472b6';
        $icon = '<polygon points="400,200 440,270 360,270" fill="none" stroke="white" stroke-width="4" opacity="0.3"/>';
        break;
    case 'lab':
        $stop1 = '#0891b2'; // Cyan/Teal theme
        $stop2 = '#22d3ee';
        $icon = '<circle cx="400" cy="250" r="60" fill="none" stroke="white" stroke-width="4" opacity="0.3"/>';
        break;
    case 'hero':
        $stop1 = '#1e3a8a'; // Deep Navy Blue
        $stop2 = '#3b82f6';
        $icon = '<circle cx="400" cy="250" r="100" fill="none" stroke="white" stroke-width="2" stroke-dasharray="20 10" opacity="0.2"/>';
        break;
    default: // AI / Blue Theme
        $stop1 = '#1d4ed8'; // Royal Blue
        $stop2 = '#60a5fa';
        $icon = '<circle cx="400" cy="250" r="80" fill="none" stroke="white" stroke-width="4" stroke-dasharray="5 5" opacity="0.3"/>';
        break;
}
?>
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
    <defs>
        <linearGradient id="svgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:<?php echo $stop1; ?>;stop-opacity:1" />
            <stop offset="100%" style="stop-color:<?php echo $stop2; ?>;stop-opacity:1" />
        </linearGradient>
        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(255,255,255,0.07)" stroke-width="1"/>
        </pattern>
    </defs>
    
    <!-- Background Gradient -->
    <rect width="100%" height="100%" fill="url(#svgGrad)" />
    
    <!-- Tech Grid Overlay -->
    <rect width="100%" height="100%" fill="url(#grid)" />
    
    <!-- Abstract Icon Outline -->
    <?php echo $icon; ?>
    
    <!-- Outer Glow Details -->
    <circle cx="400" cy="250" r="150" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
    <circle cx="400" cy="250" r="220" fill="none" stroke="rgba(255,255,255,0.02)" stroke-width="1"/>
    
    <!-- Core Text -->
    <text x="50%" y="45%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="'Outfit', 'Segoe UI', sans-serif" font-size="36" font-weight="800" letter-spacing="1">
        <?php echo strtoupper($text); ?>
    </text>
    
    <!-- Tech Label -->
    <text x="50%" y="55%" dominant-baseline="middle" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-family="'Inter', 'Segoe UI', sans-serif" font-size="14" font-weight="600" letter-spacing="4">
        AI-SOLUTIONS LABS
    </text>
</svg>
