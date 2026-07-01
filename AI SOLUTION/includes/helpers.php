<?php
// includes/helpers.php
// Helper functions for AI-Solutions website

/**
 * Returns an image URL for use in <img src="...">.
 * - External URLs (http/https) are passed through directly.
 * - Local paths are checked on disk; SVG files served via serve_image.php.
 * - Falls back to a dynamic SVG placeholder if nothing is found.
 */
function get_image_url($path, $type = 'ai', $label = 'AI-Solutions') {
    if (empty($path)) {
        return 'image_placeholder.php?text=' . urlencode($label) . '&type=' . urlencode($type);
    }

    // Pass through external URLs directly
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        return $path;
    }

    $local_path = dirname(__DIR__) . '/' . ltrim($path, '/');
    if (file_exists($local_path)) {
        $fh = fopen($local_path, 'r');
        $header = fread($fh, 10);
        fclose($fh);
        if (strpos(ltrim($header), '<svg') !== false || strpos(ltrim($header), '<SVG') !== false) {
            return 'serve_image.php?file=' . urlencode(ltrim($path, '/'));
        }
        return $path;
    }

    // Try alternate image extension (.jpg <-> .png)
    $ext      = strtolower(pathinfo($local_path, PATHINFO_EXTENSION));
    $alt_ext   = ($ext === 'jpg' || $ext === 'jpeg') ? 'png' : 'jpg';
    $alt_local = substr($local_path, 0, -(strlen($ext))) . $alt_ext;
    $alt_path  = substr(ltrim($path, '/'), 0, -(strlen($ext))) . $alt_ext;
    if (file_exists($alt_local)) {
        $fh2     = fopen($alt_local, 'r');
        $header2 = fread($fh2, 10);
        fclose($fh2);
        if (strpos(ltrim($header2), '<svg') !== false) {
            return 'serve_image.php?file=' . urlencode($alt_path);
        }
        return $alt_path;
    }

    // Fallback to dynamic SVG placeholder
    return 'image_placeholder.php?text=' . urlencode($label) . '&type=' . urlencode($type);
}
?>
