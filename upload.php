<?php
// upload.php - بسيط وآمن إلى حدٍ معقول
// إعدادات الاتصال بقاعدة البيانات - عدّل عليها لتطابق بيئتك:
$dbHost = 'localhost';
$dbName = 'academy_db';
$dbUser = 'root';
$dbPass = '';

// مكان حفظ الملفات
$uploadDir = __DIR__ . '/uploads/';
if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK){
        http_response_code(400);
        echo "خطأ في رفع الملف.";
        exit;
    }

    $file = $_FILES['file'];
    $originalName = basename($file['name']);
    $size = $file['size'];
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // قيود أساسية
    $allowed = ['pdf','doc','docx','ppt','pptx','xls','xlsx','jpg','jpeg','png','gif','mp4','webm','ogg','txt','zip','rar'];
    if(!in_array($ext, $allowed)){
        echo "نوع الملف غير مدعوم.";
        exit;
    }
    if($size > 200 * 1024 * 1024){ // 200MB حد مبدئي
        echo "الملف كبير جدًا (الحد 200MB).";
        exit;
    }

    // اسم آمن ومميز
    $safeName = preg_replace('/[^A-Za-z0-9_\-\.]/','_', $originalName);
    $unique = time() . '_' . bin2hex(random_bytes(6)) . '_' . $safeName;
    $target = $uploadDir . $unique;

    if(!move_uploaded_file($file['tmp_name'], $target)){
        echo "فشل حفظ الملف.";
        exit;
    }

    // حفظ بيانات في قاعدة البيانات (PDO)
    try {
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $title = trim($_POST['title'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $stmt = $pdo->prepare("INSERT INTO files (filename, original_name, title, description, size, uploaded_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([basename($target), $originalName, $title, $desc, $size]);

    } catch (Exception $e){
        // لو فشل الحفظ في DB، نحذف الملف للحفاظ على تناسق
        unlink($target);
        echo "خطأ في قاعدة البيانات: " . htmlspecialchars($e->getMessage());
        exit;
    }

    header('Location: index.html');
    exit;
}
echo "طريقة الطلب غير مدعومة.";
