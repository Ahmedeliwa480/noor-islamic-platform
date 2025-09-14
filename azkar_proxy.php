<?php
header('Content-Type: application/json; charset=utf-8');

$type = isset($_GET['type']) ? $_GET['type'] : 'morning';

$map = [
    'morning' => 130, // أذكار الصباح
    'evening' => 131, // أذكار المساء
    'sleep'   => 133, // أذكار النوم
    'general' => 134  // أذكار عامة
];

if (!isset($map[$type])) {
    $type = 'morning';
}

$url = "https://dorar.net/azkar?id=" . $map[$type];

// جلب الصفحة
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0");
$html = curl_exec($ch);
curl_close($ch);

if (!$html) {
    echo json_encode(['error' => 'fetch_failed']);
    exit;
}

// استخراج الأذكار باستخدام regex (مبسط)
preg_match_all('/<p class="(?:text-azkar|main-text)">(.*?)<\/p>/u', $html, $matches);

$adhkar = [];
if (!empty($matches[1])) {
    foreach ($matches[1] as $dhikr) {
        $adhkar[] = trim(strip_tags($dhikr));
    }
}

echo json_encode(['adhkar' => $adhkar], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
