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
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'الاسم مطلوب';
    }
    
    if (empty($email)) {
        $errors[] = 'البريد الإلكتروني مطلوب';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'صيغة البريد الإلكتروني غير صحيحة';
    } else {
        // التحقق من عدم وجود البريد مسبقاً
        $query = "SELECT id FROM users WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $errors[] = 'البريد الإلكتروني مسجل مسبقاً';
        }
    }
    
    if (empty($password)) {
        $errors[] = 'كلمة المرور مطلوبة';
    } elseif (strlen($password) < 6) {
        $errors[] = 'كلمة المرور يجب أن تكون على الأقل 6 أحرف';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'كلمة المرور غير متطابقة';
    }
    
    if (empty($errors)) {
        $hashedPassword = hashPassword($password);
        
        $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = 'تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن';
            $_SESSION['message_type'] = 'success';
            // استخدام JavaScript للتحويل بدلاً من header
            echo '<script>window.location.href = "login.php";</script>';
            exit;
        } else {
            $errors[] = 'حدث خطأ أثناء إنشاء الحساب';
        }
    }
}

// إنهاء buffer وإرسال المحتوى
ob_end_flush();
?>

<h2 class="section-title">إنشاء حساب جديد</h2>

<div style="max-width: 400px; margin: 0 auto;">
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul style="margin: 0; padding-right: 15px;">
            <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="register.php">
        <div style="margin-bottom: 15px;">
            <label for="name" style="display: block; margin-bottom: 5px;">الاسم الكامل</label>
            <input type="text" id="name" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" value="<?php echo isset($name) ? $name : ''; ?>">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="email" style="display: block; margin-bottom: 5px;">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" value="<?php echo isset($email) ? $email : ''; ?>">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="password" style="display: block; margin-bottom: 5px;">كلمة المرور</label>
            <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="confirm_password" style="display: block; margin-bottom: 5px;">تأكيد كلمة المرور</label>
            <input type="password" id="confirm_password" name="confirm_password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">إنشاء حساب</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px;">
        لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
    </p>
</div>

<?php
require_once 'includes/footer.php';
?>