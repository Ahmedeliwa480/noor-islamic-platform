<?php
// reset_admin.php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$database = new Database();
$conn = $database->getConnection();

// البيانات الجديدة
$new_email = "ahmedeliwa5928@gmail.com";
$new_password = "123456";
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// تحديث بيانات المدير
$query = "UPDATE users SET email = :email, password = :password WHERE id = 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(':email', $new_email);
$stmt->bindParam(':password', $hashed_password);

echo "<h2>نتيجة إعادة التعيين</h2>";

if ($stmt->execute()) {
    echo "<p style='color: green;'>تم تحديث بيانات المدير بنجاح!</p>";
    echo "<p>البريد الإلكتروني: " . $new_email . "</p>";
    echo "<p>كلمة المرور: " . $new_password . "</p>";
    echo "<p><a href='login.php'>انتقل إلى صفحة تسجيل الدخول</a></p>";
} else {
    echo "<p style='color: red;'>حدث خطأ أثناء التحديث</p>";
    print_r($stmt->errorInfo());
}

// إنشاء مستخدم جديد إذا لم يكن موجوداً
$check_query = "SELECT id FROM users WHERE id = 1";
$check_stmt = $conn->prepare($check_query);
$check_stmt->execute();

if ($check_stmt->rowCount() == 0) {
    $insert_query = "INSERT INTO users (id, name, email, password, role) 
                     VALUES (1, 'مدير النظام', :email, :password, 1)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bindParam(':email', $new_email);
    $insert_stmt->bindParam(':password', $hashed_password);
    
    if ($insert_stmt->execute()) {
        echo "<p style='color: green;'>تم إنشاء مدير جديد بنجاح!</p>";
    }
}
?>