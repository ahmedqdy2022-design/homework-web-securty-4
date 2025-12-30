<?php
session_start();

// تخزين نوع المستخدم
$userType = $_SESSION['user_type'];

// نوع التقرير المطلوب
$requestedReport = $_GET['type'];

// فحص الصلاحيات
if ($requestedReport == 'admin' && $userType != 'admin') {
    // إذا ماكنش الو صلاحية بنطلعلو هاي الرسالة
    echo "عفواً، ليس لديك صلاحية لعرض هذا التقرير";
    exit();
}
// إذا وصل هنا معناه الصلاحية صحيحة
if ($requestedReport == 'admin') {
    include 'admin_report.php';
} else {
    include 'user_report.php';
}
?>
