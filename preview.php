<?php
header('Content-Type: application/json; charset=utf-8');

if (empty($_GET['url'])) {
    echo json_encode(['error' => 'missing_url']);
    exit;
}

$url = trim($_GET['url']);
// Basic validation
if (!preg_match('#^https?://#i', $url)) {
    echo json_encode(['error' => 'invalid_url']);
    exit;
}

// Use cURL to fetch headers first
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 8);
curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$final_url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
$headers = curl_getinfo($ch);
$xframe = null;
$raw = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
$response_headers = [];
$header_text = curl_exec($ch);
// fetch headers via a HEAD-like request by reading CURLINFO_HEADER_OUT not reliable; instead we'll do a small GET when needed
curl_close($ch);

$blocked = false;
$xframe_header = null;

// Make a small GET to obtain body and headers (with limit)
$ch2 = curl_init($url);
curl_setopt($ch2, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch2, CURLOPT_MAXREDIRS, 5);
curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch2, CURLOPT_TIMEOUT, 8);
curl_setopt($ch2, CURLOPT_HEADER, true);
curl_setopt($ch2, CURLOPT_NOBODY, false);
curl_setopt($ch2, CURLOPT_RANGE, '0-200000'); // limit to first 200KB
$resp = curl_exec($ch2);
if ($resp === false) {
    echo json_encode(['error' => 'fetch_failed']);
    exit;
}
$header_size = curl_getinfo($ch2, CURLINFO_HEADER_SIZE);
$header_part = substr($resp, 0, $header_size);
$body_part = substr($resp, $header_size);
$effective = curl_getinfo($ch2, CURLINFO_EFFECTIVE_URL);
curl_close($ch2);

// parse headers
$lines = preg_split('/\r?\n/', $header_part);
foreach ($lines as $line) {
    if (strpos($line, ':') !== false) {
        list($k,$v) = explode(':', $line, 2);
        $response_headers[strtolower(trim($k))] = trim($v);
    }
}

if (isset($response_headers['x-frame-options'])) {
    $xframe_header = $response_headers['x-frame-options'];
    $blocked = true;
}

$meta = ['title' => null, 'description' => null, 'image' => null];

// Extract title
if (preg_match('#<title.*?>(.*?)</title>#is', $body_part, $m)) {
    $meta['title'] = html_entity_decode(strip_tags($m[1]));
}
// og:title
if (preg_match('#<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']+)["\']#is', $body_part, $m2)) {
    $meta['title'] = html_entity_decode($m2[1]);
}
// description
if (preg_match('#<meta[^>]+name=["\']description["\'][^>]+content=["\']([^"\']+)["\']#is', $body_part, $m3)) {
    $meta['description'] = html_entity_decode($m3[1]);
}
// og:description
if (preg_match('#<meta[^>]+property=["\']og:description["\'][^>]+content=["\']([^"\']+)["\']#is', $body_part, $m4)) {
    $meta['description'] = html_entity_decode($m4[1]);
}
// og:image
if (preg_match('#<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']#is', $body_part, $m5)) {
    $meta['image'] = html_entity_decode($m5[1]);
}

// If no og:image but there is an img tag, pick first
if (empty($meta['image']) && preg_match('#<img[^>]+src=["\']([^"\']+)["\']#is', $body_part, $m6)) {
    $meta['image'] = html_entity_decode($m6[1]);
}

// Normalize image URL
if (!empty($meta['image'])) {
    $img = $meta['image'];
    if (strpos($img, '//') === 0) $img = 'https:' . $img;
    if (!preg_match('#^https?://#i', $img)) {
        // relative
        $u = parse_url($effective);
        $base = $u['scheme'] . '://' . $u['host'];
        $meta['image'] = rtrim($base, '/') . '/' . ltrim($img, '/');
    } else {
        $meta['image'] = $img;
    }
}

$out = [
    'url' => $effective,
    'http_code' => $http_code ?? null,
    'content_type' => $content_type ?? null,
    'blocked_by_xframe' => $blocked,
    'xframe_header' => $xframe_header,
    'meta' => $meta,
];

echo json_encode($out);

?>
