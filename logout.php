<?php
require_once 'includes/config.php';

// تدمير جميع بيانات الجلسة
session_destroy();

// إعادة التوجيه إلى الصفحة الرئيسية
header('Location: index.php');
exit;
?>