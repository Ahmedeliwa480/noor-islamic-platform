<?php
require_once '../includes/header.php';

if (!$isLoggedIn || !$isAdmin) {
    $_SESSION['message'] = 'ليس لديك صلاحية للوصول إلى هذه الصفحة';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php');
    exit;
}

// جلب جميع الأذكار
$query = "SELECT * FROM adhkar ORDER BY type, id";
$stmt = $conn->prepare($query);
$stmt->execute();
$adhkar = $stmt->fetchAll(PDO::FETCH_ASSOC);

// معالجة طلبات الإضافة والتعديل والحذف
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_dhikr'])) {
        $content = trim($_POST['content']);
        $type = $_POST['type'];
        $source = trim($_POST['source']);
        $times = isset($_POST['times']) ? (int)$_POST['times'] : 1;
        
        if (!empty($content) && !empty($source)) {
            $query = "INSERT INTO adhkar (content, type, source, times) VALUES (:content, :type, :source, :times)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':source', $source);
            $stmt->bindParam(':times', $times);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = 'تم إضافة الذكر بنجاح';
                $_SESSION['message_type'] = 'success';
                header('Location: manage_adhkar.php');
                exit;
            } else {
                $_SESSION['message'] = 'حدث خطأ أثناء إضافة الذكر';
                $_SESSION['message_type'] = 'error';
            }
        } else {
            $_SESSION['message'] = 'يرجى ملء جميع الحقول المطلوبة';
            $_SESSION['message_type'] = 'error';
        }
    } elseif (isset($_POST['update_dhikr'])) {
        $id = $_POST['id'];
        $content = trim($_POST['content']);
        $type = $_POST['type'];
        $source = trim($_POST['source']);
        $times = isset($_POST['times']) ? (int)$_POST['times'] : 1;
        
        if (!empty($content) && !empty($source)) {
            $query = "UPDATE adhkar SET content = :content, type = :type, source = :source, times = :times WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':source', $source);
            $stmt->bindParam(':times', $times);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = 'تم تحديث الذكر بنجاح';
                $_SESSION['message_type'] = 'success';
                header('Location: manage_adhkar.php');
                exit;
            } else {
                $_SESSION['message'] = 'حدث خطأ أثناء تحديث الذكر';
                $_SESSION['message_type'] = 'error';
            }
        } else {
            $_SESSION['message'] = 'يرجى ملء جميع الحقول المطلوبة';
            $_SESSION['message_type'] = 'error';
        }
    } elseif (isset($_POST['delete_dhikr'])) {
        $id = $_POST['id'];
        
        $query = "DELETE FROM adhkar WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = 'تم حذف الذكر بنجاح';
            $_SESSION['message_type'] = 'success';
            header('Location: manage_adhkar.php');
            exit;
        } else {
            $_SESSION['message'] = 'حدث خطأ أثناء حذف الذكر';
            $_SESSION['message_type'] = 'error';
        }
    }
}
?>

<h2 class="section-title">إدارة الأذكار</h2>

<!-- نموذج إضافة ذكر جديد -->
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">إضافة ذكر جديد</h3>
    
    <form method="POST" action="manage_adhkar.php">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label for="type" style="display: block; margin-bottom: 5px;">نوع الذكر</label>
                <select id="type" name="type" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="morning">أذكار الصباح</option>
                    <option value="evening">أذكار المساء</option>
                    <option value="sleep">أذكار النوم</option>
                    <option value="general">أذكار عامة</option>
                </select>
            </div>
            
            <div>
                <label for="times" style="display: block; margin-bottom: 5px;">عدد المرات (اختياري)</label>
                <input type="number" id="times" name="times" value="1" min="1" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="source" style="display: block; margin-bottom: 5px;">المصدر</label>
            <input type="text" id="source" name="source" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="content" style="display: block; margin-bottom: 5px;">نص الذكر</label>
            <textarea id="content" name="content" required rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
        </div>
        
        <button type="submit" name="add_dhikr" class="btn btn-primary">إضافة الذكر</button>
    </form>
</div>

<!-- قائمة الأذكار -->
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow);">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">قائمة الأذكار</h3>
    
    <?php if (count($adhkar) > 0): ?>
        <?php 
        $grouped_adhkar = [];
        foreach ($adhkar as $dhikr) {
            $grouped_adhkar[$dhikr['type']][] = $dhikr;
        }
        ?>
        
        <?php foreach ($grouped_adhkar as $type => $type_adhkar): ?>
        <h4 style="margin-top: 20px; color: var(--secondary-color);">
            <?php 
            if ($type == 'morning') echo 'أذكار الصباح';
            elseif ($type == 'evening') echo 'أذكار المساء';
            elseif ($type == 'sleep') echo 'أذكار النوم';
            else echo 'أذكار عامة';
            ?>
        </h4>
        
        <?php foreach ($type_adhkar as $dhikr): ?>
        <div style="border: 1px solid #eee; border-radius: 8px; padding: 15px; margin-bottom: 15px;">
            <form method="POST" action="manage_adhkar.php">
                <input type="hidden" name="id" value="<?php echo $dhikr['id']; ?>">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; margin-bottom: 5px;">نوع الذكر</label>
                        <select name="type" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            <option value="morning" <?php echo $dhikr['type'] == 'morning' ? 'selected' : ''; ?>>أذكار الصباح</option>
                            <option value="evening" <?php echo $dhikr['type'] == 'evening' ? 'selected' : ''; ?>>أذكار المساء</option>
                            <option value="sleep" <?php echo $dhikr['type'] == 'sleep' ? 'selected' : ''; ?>>أذكار النوم</option>
                            <option value="general" <?php echo $dhikr['type'] == 'general' ? 'selected' : ''; ?>>أذكار عامة</option>
                        </select>
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 5px;">عدد المرات</label>
                        <input type="number" name="times" value="<?php echo $dhikr['times']; ?>" min="1" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">المصدر</label>
                    <input type="text" name="source" value="<?php echo htmlspecialchars($dhikr['source']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">نص الذكر</label>
                    <textarea name="content" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"><?php echo htmlspecialchars($dhikr['content']); ?></textarea>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" name="update_dhikr" class="btn btn-primary" style="padding: 8px 15px;">تحديث</button>
                    <button type="submit" name="delete_dhikr" onclick="return confirm('هل أنت متأكد من حذف هذا الذكر؟')" style="background: #e74c3c; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">حذف</button>
                </div>
            </form>
        </div>
        <?php endforeach; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; padding: 20px;">لا توجد أذكار مسجلة</p>
    <?php endif; ?>
</div>

<?php
require_once '../includes/footer.php';
?>