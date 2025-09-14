<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

// دالة لجلب سورة من API
function fetchSurahFromAPI($surah_number) {
    $api_url = "http://api.alquran.cloud/v1/surah/$surah_number/ar.alafasy";
    
    // استخدام cURL للاتصال بالAPI
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Noor-Islamic-Platform/1.0');
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code == 200 && $response) {
        $data = json_decode($response, true);
        if ($data && $data['code'] == 200) {
            return $data['data'];
        }
    }
    
    return false;
}

// دالة لجلب ترجمة آية
function fetchAyahTranslation($ayah_number, $edition = 'en.asad') {
    $translation_url = "http://api.alquran.cloud/v1/ayah/$ayah_number/$edition";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $translation_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Noor-Islamic-Platform/1.0');
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code == 200 && $response) {
        $data = json_decode($response, true);
        if ($data && $data['code'] == 200) {
            return $data['data']['text'];
        }
    }
    
    return '';
}

// دالة للحصول على معلومات السورة
function getSurahInfo($surah_number) {
    $surahs_info = [
        1 => ['name' => 'الفاتحة', 'englishName' => 'Al-Fatiha', 'ayahs' => 7],
        2 => ['name' => 'البقرة', 'englishName' => 'Al-Baqarah', 'ayahs' => 286],
        3 => ['name' => 'آل عمران', 'englishName' => 'Aal Imran', 'ayahs' => 200],
        // يمكن إضافة باقي السور هنا
        114 => ['name' => 'الناس', 'englishName' => 'An-Nas', 'ayahs' => 6]
    ];
    
    return isset($surahs_info[$surah_number]) ? $surahs_info[$surah_number] : false;
}

// دالة للحصول على قائمة السور
function getSurahsList() {
    $query = "SELECT DISTINCT surah_number, surah_name FROM quran ORDER BY surah_number";
    $database = new Database();
    $conn = $database->getConnection();
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// دالة للحصول على آيات السورة
function getSurahAyahs($surah_number) {
    $query = "SELECT * FROM quran WHERE surah_number = :surah_number ORDER BY ayah_number";
    $database = new Database();
    $conn = $database->getConnection();
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':surah_number', $surah_number, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// دالة للبحث في القرآن
function searchQuran($keyword) {
    $query = "SELECT * FROM quran WHERE text_ar LIKE :keyword OR translation LIKE :keyword ORDER BY surah_number, ayah_number";
    $database = new Database();
    $conn = $database->getConnection();
    
    $stmt = $conn->prepare($query);
    $search_keyword = "%$keyword%";
    $stmt->bindParam(':keyword', $search_keyword);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    
    switch ($action) {
        case 'get_surahs':
            $surahs = getSurahsList();
            echo json_encode(['success' => true, 'surahs' => $surahs]);
            break;
            
        case 'get_surah':
            if (isset($_GET['surah_number'])) {
                $surah_number = (int)$_GET['surah_number'];
                $ayahs = getSurahAyahs($surah_number);
                
                if (!empty($ayahs)) {
                    echo json_encode(['success' => true, 'surah' => $ayahs]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'السورة غير موجودة في قاعدة البيانات']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'لم يتم تحديد رقم السورة']);
            }
            break;
            
        case 'fetch_surah':
            if (isset($_GET['surah_number'])) {
                $surah_number = (int)$_GET['surah_number'];
                
                // التحقق إذا كانت السورة موجودة مسبقاً
                $existing_ayahs = getSurahAyahs($surah_number);
                if (!empty($existing_ayahs)) {
                    echo json_encode(['success' => true, 'message' => 'السورة موجودة مسبقاً', 'surah' => $existing_ayahs]);
                    break;
                }
                
                // جلب السورة من API
                $surah = fetchSurahFromAPI($surah_number);
                
                if ($surah) {
                    // حفظ السورة في قاعدة البيانات
                    $saved_ayahs = 0;
                    foreach ($surah['ayahs'] as $ayah) {
                        $ayah_number = $ayah['numberInSurah'];
                        $text_ar = $ayah['text'];
                        $translation = fetchAyahTranslation($ayah['number']);
                        
                        $insert_query = "INSERT INTO quran (surah_number, surah_name, ayah_number, text_ar, translation) 
                                        VALUES (:surah_number, :surah_name, :ayah_number, :text_ar, :translation)";
                        $insert_stmt = $conn->prepare($insert_query);
                        $insert_stmt->bindParam(':surah_number', $surah_number);
                        $insert_stmt->bindParam(':surah_name', $surah['englishName']);
                        $insert_stmt->bindParam(':ayah_number', $ayah_number);
                        $insert_stmt->bindParam(':text_ar', $text_ar);
                        $insert_stmt->bindParam(':translation', $translation);
                        
                        if ($insert_stmt->execute()) {
                            $saved_ayahs++;
                        }
                    }
                    
                    echo json_encode([
                        'success' => true, 
                        'message' => "تم جلب وحفظ سورة {$surah['englishName']} بنجاح ($saved_ayahs آية)",
                        'surah' => getSurahAyahs($surah_number)
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء جلب بيانات السورة من API']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'لم يتم تحديد رقم السورة']);
            }
            break;
            
        case 'search':
            if (isset($_GET['keyword'])) {
                $keyword = $_GET['keyword'];
                $results = searchQuran($keyword);
                
                echo json_encode(['success' => true, 'results' => $results]);
            } else {
                echo json_encode(['success' => false, 'message' => 'لم يتم تحديد كلمة البحث']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action غير معروف']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method غير مسموح']);
}
?>