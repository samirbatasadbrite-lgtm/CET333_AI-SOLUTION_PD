<?php
// serve_image.php
// Serves image files with correct MIME type (handles SVG files saved as .jpg/.png)

$file = isset($_GET['file']) ? $_GET['file'] : '';

// Security: only allow files from assets/images/ directory
$file = ltrim(str_replace('..', '', $file), '/');
if (!preg_match('#^assets/images/[a-zA-Z0-9_\-]+\.(jpg|jpeg|png|gif|svg|webp)$#i', $file)) {
    http_response_code(403);
    exit('Forbidden');
}

$local_path = __DIR__ . '/' . $file;
if (!file_exists($local_path)) {
    http_response_code(404);
    exit('Not Found');
}

// Read first bytes to detect actual type
$fh = fopen($local_path, 'r');
$header = fread($fh, 20);
fclose($fh);

if (strpos(ltrim($header), '<svg') !== false || strpos(ltrim($header), '<SVG') !== false) {
    header('Content-Type: image/svg+xml');
} elseif (substr($header, 0, 8) === "\x89PNG\r\n\x1a\n") {
    header('Content-Type: image/png');
} elseif (substr($header, 0, 3) === "\xFF\xD8\xFF") {
    header('Content-Type: image/jpeg');
} elseif (substr($header, 0, 6) === 'GIF87a' || substr($header, 0, 6) === 'GIF89a') {
    header('Content-Type: image/gif');
} else {
    header('Content-Type: application/octet-stream');
}

header('Cache-Control: public, max-age=86400');
header('Content-Length: ' . filesize($local_path));
readfile($local_path);
exit;
?>
