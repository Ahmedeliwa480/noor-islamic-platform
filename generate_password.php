<?php
// generate_password.php
$password = '123456';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "كلمة المرور المشفرة: " . $hashed_password;
?>