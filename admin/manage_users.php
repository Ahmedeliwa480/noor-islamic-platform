<?php
require_once '../includes/header.php';

if (!$isLoggedIn || !$isAdmin) {
    $_SESSION['message'] = 'ليس لديك صلاحية للوصول إلى هذه الصفحة';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php');
    exit;
}

// جلب جميع المستخدمين
$query = "SELECT * FROM users ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// معالجة طلبات التعديل أو الحذف
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        
        // لا يمكن حذف المستخدم المسؤول الرئيسي
        if ($user_id == 1) {
            $_SESSION['message'] = 'لا يمكن حذف المستخدم المسؤول الرئيسي';
            $_SESSION['message_type'] = 'error';
        } else {
            $query = "DELETE FROM users WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':id', $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = 'تم حذف المستخدم بنجاح';
                $_SESSION['message_type'] = 'success';
                header('Location: manage_users.php');
                exit;
            } else {
                $_SESSION['message'] = 'حدث خطأ أثناء حذف المستخدم';
                $_SESSION['message_type'] = 'error';
            }
        }
    } elseif (isset($_POST['update_role'])) {
        $user_id = $_POST['user_id'];
        $role = $_POST['role'];
        
        // لا يمكن تعديل دور المستخدم المسؤول الرئيسي
        if ($user_id == 1) {
            $_SESSION['message'] = 'لا يمكن تعديل دور المستخدم المسؤول الرئيسي';
            $_SESSION['message_type'] = 'error';
        } else {
            $query = "UPDATE users SET role = :role WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':id', $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = 'تم تحديث دور المستخدم بنجاح';
                $_SESSION['message_type'] = 'success';
                header('Location: manage_users.php');
                exit;
            } else {
                $_SESSION['message'] = 'حدث خطأ أثناء تحديث دور المستخدم';
                $_SESSION['message_type'] = 'error';
            }
        }
    }
}
?>

<h2 class="section-title">إدارة المستخدمين</h2>

<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: var(--primary-color); color: white;">
                    <th style="padding: 12px; text-align: right;">ID</th>
                    <th style="padding: 12px; text-align: right;">الاسم</th>
                    <th style="padding: 12px; text-align: right;">البريد الإلكتروني</th>
                    <th style="padding: 12px; text-align: right;">الدور</th>
                    <th style="padding: 12px; text-align: right;">تاريخ التسجيل</th>
                    <th style="padding: 12px; text-align: right;">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) > 0): ?>
                    <?php foreach ($users as $user): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px; text-align: right;"><?php echo $user['id']; ?></td>
                        <td style="padding: 12px; text-align: right;"><?php echo $user['name']; ?></td>
                        <td style="padding: 12px; text-align: right;"><?php echo $user['email']; ?></td>
                        <td style="padding: 12px; text-align: right;">
                            <form method="POST" action="manage_users.php" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <select name="role" onchange="this.form.submit()" <?php echo $user['id'] == 1 ? 'disabled' : ''; ?>>
                                    <option value="0" <?php echo $user['role'] == 0 ? 'selected' : ''; ?>>مستخدم</option>
                                    <option value="1" <?php echo $user['role'] == 1 ? 'selected' : ''; ?>>مدير</option>
                                </select>
                                <input type="hidden" name="update_role" value="1">
                            </form>
                        </td>
                        <td style="padding: 12px; text-align: right;"><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                        <td style="padding: 12px; text-align: right;">
                            <?php if ($user['id'] != 1): ?>
                            <form method="POST" action="manage_users.php" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="delete_user" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">حذف</button>
                            </form>
                            <?php else: ?>
                            <span style="color: #999;">غير مسموح</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center;">لا يوجد مستخدمين مسجلين</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>