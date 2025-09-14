<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

// دالة للبحث عن أحاديث
function searchHadith($query) {
    // في التطبيق الحقيقي، سيتم الاتصال بـ API الأحاديث
    // هذا مثال محاكاة للوظيفة
    
    $results = [
        [
            'text' => 'قال رسول الله صلى الله عليه وسلم: "من سن في الإسلام سنة حسنة فعمل بها بعده، كتب له مثل أجر من عمل بها ولا ينقص من أجورهم شيء"',
            'source' => 'صحيح مسلم',
            'sahabi' => 'جرير بن عبد الله البجلي'
        ],
        [
            'text' => 'قال رسول الله صلى الله عليه وسلم: "إنما الأعمال بالنيات، وإنما لكل امرئ ما نوى"',
            'source' => 'صحيح البخاري',
            'sahabi' => 'عمر بن الخطاب'
        ]
    ];
    
    return $results;
}

// معالجة الطلبات
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'search' && isset($_GET['query'])) {
        $query = $_GET['query'];
        $results = searchHadith($query);
        
        echo json_encode(['success' => true, 'results' => $results]);
    } else {
        echo json_encode(['success' => false, 'message' => 'طلب غير صالح']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'لم يتم تحديد action']);
}
?>