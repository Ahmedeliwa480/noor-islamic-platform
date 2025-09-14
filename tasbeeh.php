<?php
// بداية buffer للمخرجات
ob_start();

require_once 'includes/header.php';

if (!$isLoggedIn) {
    $_SESSION['message'] = 'يجب تسجيل الدخول للوصول إلى المسبحة الإلكترونية';
    $_SESSION['message_type'] = 'error';
    // استخدام JavaScript للتحويل بدلاً من header
    echo '<script>window.location.href = "login.php";</script>';
    exit;
}

// حفظ التسبيحات إذا تم إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['count'])) {
    $count = (int)$_POST['count'];
    if ($count > 0) {
        if (recordTasbeeh($_SESSION['user_id'], $count, $conn)) {
            $_SESSION['message'] = 'تم حفظ التسبيحات بنجاح!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'حدث خطأ أثناء حفظ التسبيحات';
            $_SESSION['message_type'] = 'error';
        }
        // إعادة التوجيه بعد المعالجة
        echo '<script>window.location.href = "tasbeeh.php";</script>';
        exit;
    }
}

// الحصول على إحصائيات التسبيح
$stats = getTasbeehStats($_SESSION['user_id'], $conn);

// إنهاء buffer وإرسال المحتوى
ob_end_flush();
?>

<h2 class="section-title">المسبحة الإلكترونية</h2>

<div class="tasbeeh-counter">
    <div class="counter-display">0</div>
    <div class="counter-controls">
        <button class="counter-btn" onclick="incrementTasbeeh()">+</button>
        <button class="counter-btn reset-btn" onclick="resetTasbeeh()"><i class="fas fa-redo"></i></button>
    </div>
    <p>اضغط على الزر (+) لتسجيل تسبيحة، يمكنك التسبيح بـ: سبحان الله، الحمد لله، الله أكبر</p>
    
    <form id="tasbeeh-form" method="POST" action="tasbeeh.php">
        <input type="hidden" name="count" id="tasbeeh-count" value="0">
        <button type="submit" class="btn btn-primary" style="margin-top: 15px;">حفظ التسبيحات</button>
    </form>
</div>

<?php if ($stats && $stats['total_count'] > 0): ?>
<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-top: 20px;">
    <h3 style="color: var(--primary-color); margin-bottom: 15px;">إحصائيات التسبيح</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <div style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo $stats['total_count']; ?></div>
            <div>إجمالي التسبيحات</div>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo $stats['days']; ?></div>
            <div>أيام التسبيح</div>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo round($stats['total_count'] / max($stats['days'], 1)); ?></div>
            <div>متوسط التسبيحات اليومي</div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
let tasbeehCount = 0;
const counterDisplay = document.querySelector('.counter-display');
const tasbeehCountInput = document.getElementById('tasbeeh-count');

function incrementTasbeeh() {
    tasbeehCount++;
    counterDisplay.textContent = tasbeehCount;
    tasbeehCountInput.value = tasbeehCount;
    
    // Animation effect
    counterDisplay.style.transform = 'scale(1.2)';
    setTimeout(() => {
        counterDisplay.style.transform = 'scale(1)';
    }, 200);
}

function resetTasbeeh() {
    tasbeehCount = 0;
    counterDisplay.textContent = tasbeehCount;
    tasbeehCountInput.value = tasbeehCount;
}
</script>

<?php
require_once 'includes/footer.php';
?>