<?php
// دالة لتشفير كلمة المرور
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// دالة للتحقق من كلمة المرور
function verifyPassword($password, $hashedPassword) {
    return password_verify($password, $hashedPassword);
}

// دالة للتحقق من تسجيل الدخول
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// دالة للتحقق من صلاحية المدير
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1;
}

// دالة للحصول على الأذكار حسب النوع
function getAdhkarByType($type, $conn) {
    $query = "SELECT * FROM adhkar WHERE type = :type";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':type', $type);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// دالة لتسجيل التسبيحات
function recordTasbeeh($user_id, $count, $conn) {
    $today = date('Y-m-d');
    
    // التحقق إذا كان هناك تسجيل لهذا اليوم
    $query = "SELECT * FROM tasbeeh_records WHERE user_id = :user_id AND date = :date";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':date', $today);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        // تحديث العدد الحالي
        $query = "UPDATE tasbeeh_records SET count = count + :count WHERE user_id = :user_id AND date = :date";
    } else {
        // إدخال جديد
        $query = "INSERT INTO tasbeeh_records (user_id, count, date) VALUES (:user_id, :count, :date)";
    }
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':count', $count);
    $stmt->bindParam(':date', $today);
    return $stmt->execute();
}

// دالة للحصول على إحصائيات التسبيح
function getTasbeehStats($user_id, $conn) {
    $query = "SELECT SUM(count) as total_count, COUNT(DISTINCT date) as days FROM tasbeeh_records WHERE user_id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>