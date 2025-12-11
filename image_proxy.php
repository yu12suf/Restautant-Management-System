<?php
// Simple image proxy to avoid cross-origin blocking for external images
// Allowed hosts safeguard
$allowedHosts = [
    'upload.wikimedia.org',
    'images.unsplash.com'
];

$url = isset($_GET['url']) ? $_GET['url'] : '';
if (!$url) {
    http_response_code(400);
    echo 'Missing url parameter';
    exit;
}

$parts = parse_url($url);
if (!$parts || !isset($parts['scheme']) || !isset($parts['host'])) {
    http_response_code(400);
    echo 'Invalid URL';
    exit;
}

$scheme = strtolower($parts['scheme']);
$host = strtolower($parts['host']);
if (!in_array($scheme, ['http', 'https'], true) || !in_array($host, $allowedHosts, true)) {
    http_response_code(403);
    echo 'Host not allowed';
    exit;
}

// Fetch the image
$data = null;
$contentType = null;
if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'WebServices-ImageProxy/1.0');
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    if ($httpCode >= 400 || $data === false) {
        $data = null; // fall through to fopen method
    }
}

if ($data === null) {
    // Fallback to file_get_contents if cURL is not available or fails
    $opts = [
        'http' => [
            'method' => 'GET',
            'timeout' => 10,
            'header' => "User-Agent: WebServices-ImageProxy/1.0\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $data = @file_get_contents($url, false, $context);
    // Try to infer content-type from headers
    if (isset($http_response_header)) {
        foreach ($http_response_header as $hdr) {
            if (stripos($hdr, 'Content-Type:') === 0) {
                $contentType = trim(substr($hdr, strlen('Content-Type:')));
                break;
            }
        }
    }
}

if ($data === false || $data === null) {
    http_response_code(502);
    echo 'Failed to fetch image';
    exit;
}

// Default to image/jpeg if unknown
if (!$contentType || stripos($contentType, 'image/') !== 0) {
    $contentType = 'image/jpeg';
}

header('Content-Type: ' . $contentType);
header('Cache-Control: public, max-age=86400');
echo $data;
exit;
?>