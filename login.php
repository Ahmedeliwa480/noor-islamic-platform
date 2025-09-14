<?php
// بداية buffer للمخرجات
ob_start();

require_once 'includes/header.php';

if ($isLoggedIn) {
    $_SESSION['message'] = 'أنت مسجل دخول بالفعل!';
    $_SESSION['message_type'] = 'success';
    // استخدام JavaScript للتحويل بدلاً من header
    echo '<script>window.location.href = "index.php";</script>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (!empty($email) && !empty($password)) {
        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                $_SESSION['message'] = 'تم تسجيل الدخول بنجاح!';
                $_SESSION['message_type'] = 'success';
                
                // استخدام JavaScript للتحويل بدلاً من header
                echo '<script>window.location.href = "index.php";</script>';
                exit;
            } else {
                $error = 'كلمة المرور غير صحيحة';
            }
        } else {
            $error = 'البريد الإلكتروني غير مسجل';
        }
    } else {
        $error = 'يرجى ملء جميع الحقول';
    }
}

// إنهاء buffer وإرسال المحتوى
ob_end_flush();
?>

<h2 class="section-title">تسجيل الدخول</h2>

<div style="max-width: 400px; margin: 0 auto;">
    <?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="login.php">
        <div style="margin-bottom: 15px;">
            <label for="email" style="display: block; margin-bottom: 5px;">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="password" style="display: block; margin-bottom: 5px;">كلمة المرور</label>
            <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">تسجيل الدخول</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px;">
        ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a>
    </p>
</div>

<?php
require_once 'includes/footer.php';
?>