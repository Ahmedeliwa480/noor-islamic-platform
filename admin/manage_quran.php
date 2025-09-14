<?php
require_once '../includes/header.php';

if (!$isLoggedIn || !$isAdmin) {
    $_SESSION['message'] = 'ليس لديك صلاحية للوصول إلى هذه الصفحة';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php');
    exit;
}

// جلب السور من قاعدة البيانات المحلية
$query = "SELECT * FROM quran GROUP BY surah_number ORDER BY surah_number";
$stmt = $conn->prepare($query);
$stmt->execute();
$surahs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// جلب آيات سورة محددة إذا تم طلبها
$surah_ayahs = [];
if (isset($_GET['surah'])) {
    $surah_number = (int)$_GET['surah'];
    $query = "SELECT * FROM quran WHERE surah_number = :surah_number ORDER BY ayah_number";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':surah_number', $surah_number);
    $stmt->execute();
    $surah_ayahs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// معالجة طلبات جلب البيانات من API
if (isset($_POST['fetch_surah'])) {
    $surah_number = (int)$_POST['surah_number'];
    
    // استخدام API لجلب بيانات السورة
    $api_url = "http://api.alquran.cloud/v1/surah/$surah_number/ar.alafasy";
    $response = file_get_contents($api_url);
    $data = json_decode($response, true);
    
    if ($data && $data['code'] == 200) {
        $surah = $data['data'];
        
        // حفظ بيانات السورة في قاعدة البيانات المحلية
        foreach ($surah['ayahs'] as $ayah) {
            $ayah_number = $ayah['numberInSurah'];
            $text_ar = $ayah['text'];
            
            // جلب الترجمة (إذا كانت متاحة)
            $translation = '';
            $translation_url = "http://api.alquran.cloud/v1/ayah/{$ayah['number']}/en.asad";
            $trans_response = file_get_contents($translation_url);
            $trans_data = json_decode($trans_response, true);
            
            if ($trans_data && $trans_data['code'] == 200) {
                $translation = $trans_data['data']['text'];
            }
            
            // التحقق إذا كانت الآية موجودة مسبقاً
            $check_query = "SELECT id FROM quran WHERE surah_number = :surah_number AND ayah_number = :ayah_number";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bindParam(':surah_number', $surah_number);
            $check_stmt->bindParam(':ayah_number', $ayah_number);
            $check_stmt->execute();
            
            if ($check_stmt->rowCount() == 0) {
                // إدخال الآية الجديدة
                $insert_query = "INSERT INTO quran (surah_number, surah_name, ayah_number, text_ar, translation) 
                                VALUES (:surah_number, :surah_name, :ayah_number, :text_ar, :translation)";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->bindParam(':surah_number', $surah_number);
                $insert_stmt->bindParam(':surah_name', $surah['englishName']);
                $insert_stmt->bindParam(':ayah_number', $ayah_number);
                $insert_stmt->bindParam(':text_ar', $text_ar);
                $insert_stmt->bindParam(':translation', $translation);
                $insert_stmt->execute();
            }
        }
        
        $_SESSION['message'] = "تم جلب سورة {$surah['englishName']} بنجاح";
        $_SESSION['message_type'] = 'success';
        header("Location: manage_quran.php?surah=$surah_number");
        exit;
    } else {
        $_SESSION['message'] = 'حدث خطأ أثناء جلب بيانات السورة من API';
        $_SESSION['message_type'] = 'error';
    }
}
?>

<h2 class="section-title">إدارة القرآن الكريم</h2>

<!-- نموذج جلب سورة من API -->
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">جلب سورة من API</h3>
    
    <form method="POST" action="manage_quran.php">
        <div style="margin-bottom: 15px;">
            <label for="surah_number" style="display: block; margin-bottom: 5px;">رقم السورة (1-114)</label>
            <input type="number" id="surah_number" name="surah_number" required min="1" max="114" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <button type="submit" name="fetch_surah" class="btn btn-primary">جلب السورة</button>
    </form>
</div>

<!-- قائمة السور المحفوظة -->
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">السور المحفوظة محلياً</h3>
    
    <?php if (count($surahs) > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px;">
            <?php foreach ($surahs as $surah): ?>
            <a href="manage_quran.php?surah=<?php echo $surah['surah_number']; ?>" style="display: block; padding: 10px; background-color: var(--light-color); border-radius: 4px; text-align: center; text-decoration: none; color: var(--dark-color);">
                سورة <?php echo $surah['surah_name']; ?>
                <br>
                <small>(<?php echo $surah['surah_number']; ?>)</small>
            </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="text-align: center; padding: 20px;">لا توجد سور محفوظة محلياً</p>
    <?php endif; ?>
</div>

<!-- عرض آيات السورة المحددة -->
<?php if (!empty($surah_ayahs)): ?>
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow);">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">
        آيات سورة <?php echo $surah_ayahs[0]['surah_name']; ?>
    </h3>
    
    <div style="max-height: 500px; overflow-y: auto;">
        <?php foreach ($surah_ayahs as $ayah): ?>
        <div style="border-bottom: 1px solid #eee; padding: 10px 0;">
            <div style="font-size: 1.2rem; margin-bottom: 5px; text-align: right;">
                <?php echo $ayah['text_ar']; ?>
            </div>
            <div style="color: var(--secondary-color); font-size: 0.9rem;">
                <strong>الآية <?php echo $ayah['ayah_number']; ?></strong>
                <?php if (!empty($ayah['translation'])): ?>
                <div style="margin-top: 5px; color: #666;">
                    <?php echo $ayah['translation']; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php
require_once '../includes/footer.php';
?>