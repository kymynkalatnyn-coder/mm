<?php
// حذف ملف (بسيط، لاستخدام داخلي فقط) — لا تقم بتشغيله بدون حماية إضافية (مثلاً مصادقة)
$dbHost = 'localhost';
$dbName = 'academy_db';
$dbUser = 'root';
$dbPass = '';

if(!isset($_GET['id'])){ header('Location: index.html'); exit; }
$id = intval($_GET['id']);

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $stmt = $pdo->prepare("SELECT filename FROM files WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if($row){
        $file = __DIR__ . '/uploads/' . $row['filename'];
        if(file_exists($file)) unlink($file);
        $del = $pdo->prepare("DELETE FROM files WHERE id = ?");
        $del->execute([$id]);
    }
} catch(Exception $e){
    // تجاهل الأخطاء الصغيرة
}

header('Location: index.html');
exit;
?>