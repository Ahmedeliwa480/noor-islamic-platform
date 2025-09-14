<?php
// dorar_proxy.php
header('Content-Type: application/json; charset=utf-8');

// ✅ التحقق من وجود كلمة البحث
if (!isset($_GET['q']) || trim($_GET['q']) === '') {
    http_response_code(400);
    echo json_encode(['error' => 'missing_query']);
    exit;
}

$q = trim($_GET['q']);
$url = "https://dorar.net/dorar_api.json?skey=" . urlencode($q);

// ✅ جلب البيانات من الدرر باستخدام cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'MySiteDorarProxy/1.0 (yourdomain.com)');
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode !== 200) {
    http_response_code(502);
    echo json_encode([
        'error' => 'upstream_failed',
        'http' => $httpCode,
        'curl_error' => $curlErr
    ]);
    exit;
}

// ✅ تنظيف الاستجابة (ممكن ترجع JSONP أو HTML)
$trim = trim($response);

// لو الاستجابة JSONP: callback({...});
if (preg_match('/^[a-zA-Z0-9_]+\s*\(\s*(\{.*\})\s*\)\s*;?$/s', $trim, $m)) {
    $jsonPart = $m[1];
} else {
    // نحاول نلاقي JSON داخل النص
    if (preg_match('/\{.*\}/s', $trim, $m)) {
        $jsonPart = $m[0];
    } else {
        http_response_code(502);
        echo json_encode([
            'error' => 'no_json_found',
            'raw' => $trim
        ]);
        exit;
    }
}

// ✅ فك JSON
$decoded = json_decode($jsonPart, true);
if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(502);
    echo json_encode([
        'error' => 'invalid_json_from_upstream',
        'raw' => $jsonPart
    ]);
    exit;
}

// ✅ تجهيز الاستجابة بشكل مرتب (الأحاديث فقط)
$output = [];
if (isset($decoded['ahadith'])) {
    foreach ($decoded['ahadith'] as $h) {
        $output[] = [
            'th'  => $h['th'] ?? '',
            'tk'  => $h['tk'] ?? '',
            'ref' => $h['ref'] ?? ''
        ];
    }
}

// ✅ إرجاع JSON النهائي
echo json_encode(['ahadith' => $output], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
