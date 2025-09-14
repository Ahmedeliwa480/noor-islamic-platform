<?php
require_once '../includes/header.php';

if (!$isLoggedIn || !$isAdmin) {
    $_SESSION['message'] = 'ليس لديك صلاحية للوصول إلى هذه الصفحة';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php');
    exit;
}
?>

<h2 class="section-title">لوحة إدارة المنصة</h2>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-users"></i>
            <h3>إدارة المستخدمين</h3>
        </div>
        <div class="card-body">
            <p>إدارة حسابات المستخدمين وتعديل الصلاحيات</p>
            <a href="manage_users.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">إدارة المستخدمين</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-pray"></i>
            <h3>إدارة الأذكار</h3>
        </div>
        <div class="card-body">
            <p>إضافة وتعديل وحذف الأذكار من المنصة</p>
            <a href="manage_adhkar.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">إدارة الأذكار</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-book"></i>
            <h3>إدارة القرآن</h3>
        </div>
        <div class="card-body">
            <p>إدارة محتوى القرآن الكريم والتفسيرات</p>
            <a href="manage_quran.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">إدارة القرآن</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-book-open"></i>
            <h3>إدارة الأحاديث</h3>
        </div>
        <div class="card-body">
            <p>إدارة الأحاديث النبوية وتصنيفها</p>
            <a href="manage_hadith.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">إدارة الأحاديث</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-chart-bar"></i>
            <h3>الإحصائيات</h3>
        </div>
        <div class="card-body">
            <p>عرض إحصائيات استخدام المنصة والتسبيحات</p>
            <a href="stats.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">عرض الإحصائيات</a>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>