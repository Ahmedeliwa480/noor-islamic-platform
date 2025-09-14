<?php
require_once '../includes/header.php';

if (!$isLoggedIn || !$isAdmin) {
    $_SESSION['message'] = 'ليس لديك صلاحية للوصول إلى هذه الصفحة';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php');
    exit;
}

// جلب الأحاديث من قاعدة البيانات المحلية
$query = "SELECT * FROM hadiths ORDER BY id DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$hadiths = $stmt->fetchAll(PDO::FETCH_ASSOC);

// معالجة طلبات الإضافة والحذف
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_hadith'])) {
        $text = trim($_POST['text']);
        $source = trim($_POST['source']);
        $sahabi_name = trim($_POST['sahabi_name']);
        $category = trim($_POST['category']);
        
        if (!empty($text) && !empty($source)) {
            $query = "INSERT INTO hadiths (text, source, sahabi_name, category) VALUES (:text, :source, :sahabi_name, :category)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':text', $text);
            $stmt->bindParam(':source', $source);
            $stmt->bindParam(':sahabi_name', $sahabi_name);
            $stmt->bindParam(':category', $category);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = 'تم إضافة الحديث بنجاح';
                $_SESSION['message_type'] = 'success';
                header('Location: manage_hadith.php');
                exit;
            } else {
                $_SESSION['message'] = 'حدث خطأ أثناء إضافة الحديث';
                $_SESSION['message_type'] = 'error';
            }
        } else {
            $_SESSION['message'] = 'يرجى ملء نص الحديث والمصدر';
            $_SESSION['message_type'] = 'error';
        }
    } elseif (isset($_POST['delete_hadith'])) {
        $id = $_POST['id'];
        
        $query = "DELETE FROM hadiths WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = 'تم حذف الحديث بنجاح';
            $_SESSION['message_type'] = 'success';
            header('Location: manage_hadith.php');
            exit;
        } else {
            $_SESSION['message'] = 'حدث خطأ أثناء حذف الحديث';
            $_SESSION['message_type'] = 'error';
        }
    }
}
?>

<h2 class="section-title">إدارة الأحاديث النبوية</h2>

<!-- نموذج إضافة حديث جديد -->
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">إضافة حديث جديد</h3>
    
    <form method="POST" action="manage_hadith.php">
        <div style="margin-bottom: 15px;">
            <label for="text" style="display: block; margin-bottom: 5px;">نص الحديث</label>
            <textarea id="text" name="text" required rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label for="source" style="display: block; margin-bottom: 5px;">المصدر</label>
                <input type="text" id="source" name="source" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div>
                <label for="sahabi_name" style="display: block; margin-bottom: 5px;">اسم الصحابي (اختياري)</label>
                <input type="text" id="sahabi_name" name="sahabi_name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="category" style="display: block; margin-bottom: 5px;">التصنيف (اختياري)</label>
            <input type="text" id="category" name="category" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <button type="submit" name="add_hadith" class="btn btn-primary">إضافة الحديث</button>
    </form>
</div>

<!-- قائمة الأحاديث -->
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow);">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">قائمة الأحاديث</h3>
    
    <?php if (count($hadiths) > 0): ?>
        <?php foreach ($hadiths as $hadith): ?>
        <div style="border: 1px solid #eee; border-radius: 8px; padding: 15px; margin-bottom: 15px;">
            <div style="font-size: 1.1rem; margin-bottom: 10px; text-align: right;">
                <?php echo $hadith['text']; ?>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div style="color: var(--secondary-color); font-size: 0.9rem;">
                    <?php if (!empty($hadith['sahabi_name'])): ?>
                    <strong>الراوي: <?php echo $hadith['sahabi_name']; ?></strong> |
                    <?php endif; ?>
                    المصدر: <?php echo $hadith['source']; ?>
                    <?php if (!empty($hadith['category'])): ?>
                    | التصنيف: <?php echo $hadith['category']; ?>
                    <?php endif; ?>
                </div>
                
                <form method="POST" action="manage_hadith.php">
                    <input type="hidden" name="id" value="<?php echo $hadith['id']; ?>">
                    <button type="submit" name="delete_hadith" onclick="return confirm('هل أنت متأكد من حذف هذا الحديث؟')" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">حذف</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; padding: 20px;">لا توجد أحاديث مسجلة</p>
    <?php endif; ?>
</div>

<?php
require_once '../includes/footer.php';
?>