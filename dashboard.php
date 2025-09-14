<?php
require_once 'includes/header.php';

if (!$isLoggedIn) {
    $_SESSION['message'] = 'يجب تسجيل الدخول للوصول إلى لوحة التحكم';
    $_SESSION['message_type'] = 'error';
    header('Location: login.php');
    exit;
}

// الحصول على إحصائيات التسبيح للمستخدم
$stats = getTasbeehStats($_SESSION['user_id'], $conn);
?>

<h2 class="section-title">لوحة التحكم - مرحباً <?php echo $_SESSION['user_name']; ?></h2>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-hands-praying"></i>
            <h3>إحصائيات التسبيح</h3>
        </div>
        <div class="card-body">
            <?php if ($stats && $stats['total_count'] > 0): ?>
                <p>إجمالي التسبيحات: <strong><?php echo $stats['total_count']; ?></strong></p>
                <p>أيام التسبيح: <strong><?php echo $stats['days']; ?></strong></p>
                <p>المتوسط اليومي: <strong><?php echo round($stats['total_count'] / max($stats['days'], 1)); ?></strong></p>
            <?php else: ?>
                <p>لم تقم بتسجيل أي تسبيحات بعد.</p>
            <?php endif; ?>
            <a href="tasbeeh.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">الذهاب إلى المسبحة</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-pray"></i>
            <h3>الأذكار اليومية</h3>
        </div>
        <div class="card-body">
            <p>تابع أذكارك اليومية واحرص على عدم تفويتها</p>
            <div style="display: flex; gap: 10px; margin-top: 15px;">
                <a href="adhkar.php?type=morning" class="btn btn-primary" style="flex: 1;">أذكار الصباح</a>
                <a href="adhkar.php?type=evening" class="btn btn-primary" style="flex: 1;">أذكار المساء</a>
            </div>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-user"></i>
            <h3>معلومات الحساب</h3>
        </div>
        <div class="card-body">
            <p>الاسم: <strong><?php echo $_SESSION['user_name']; ?></strong></p>
            <p>البريد الإلكتروني: <strong><?php echo $_SESSION['user_email']; ?></strong></p>
            <p>نوع العضوية: <strong><?php echo $isAdmin ? 'مدير' : 'مستخدم'; ?></strong></p>
            <a href="logout.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">تسجيل الخروج</a>
        </div>
    </div>
</div>

<?php if ($isAdmin): ?>
<h2 class="section-title">أدوات المدير</h2>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-users"></i>
            <h3>إدارة المستخدمين</h3>
        </div>
        <div class="card-body">
            <p>إدارة حسابات المستخدمين وتعديل الصلاحيات</p>
            <a href="admin/manage_users.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">الذهاب إلى الإدارة</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-pray"></i>
            <h3>إدارة الأذكار</h3>
        </div>
        <div class="card-body">
            <p>إضافة وتعديل وحذف الأذكار من المنصة</p>
            <a href="admin/manage_adhkar.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">الذهاب إلى الإدارة</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-chart-bar"></i>
            <h3>الإحصائيات</h3>
        </div>
        <div class="card-body">
            <p>عرض إحصائيات استخدام المنصة والتسبيحات</p>
            <a href="admin/stats.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">عرض الإحصائيات</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php
require_once 'includes/footer.php';
?>