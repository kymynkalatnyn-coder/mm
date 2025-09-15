<?php
// view.php - يعرض قائمة الملفات من قاعدة البيانات
$dbHost = 'localhost';
$dbName = 'academy_db';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->query("SELECT id, filename, original_name, title, description, size, uploaded_at FROM files ORDER BY uploaded_at DESC LIMIT 200");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(!$rows){
        echo '<p class="small">لا توجد ملفات مرفوعة بعد.</p>';
    } else {
        foreach($rows as $r){
            $url = 'uploads/' . urlencode($r['filename']);
            $ext = strtolower(pathinfo($r['original_name'], PATHINFO_EXTENSION));
            echo '<div class="file-card">';
            // preview
            if(in_array($ext, ['jpg','jpeg','png','gif'])){
                echo '<div class="preview"><img src="'.htmlspecialchars($url).'" style="width:70px;height:50px;object-fit:cover;border-radius:6px;"></div>';
            } else {
                echo '<div class="preview">'.strtoupper(htmlspecialchars($ext)).'</div>';
            }
            echo '<div class="file-meta">';
            $title = $r['title'] ? htmlspecialchars($r['title']) : htmlspecialchars($r['original_name']);
            echo '<h3>'. $title .'</h3>';
            echo '<p class="small">'. htmlspecialchars($r['description']) .'</p>';
            echo '<p class="small">حجم: '. round($r['size']/1024) .' KB — مرفوع في: '. htmlspecialchars($r['uploaded_at']) .'</p>';
            echo '</div>';
            echo '<div class="file-actions">';
            echo '<a class="link" href="'.htmlspecialchars($url).'" target="_blank" rel="noopener">عرض / تنزيل</a>';
            echo '<a class="link" href="delete.php?id='.intval($r['id']).'" onclick="return confirm(\'هل تريد حذف هذا الملف؟\')">حذف</a>';
            echo '</div>';
            echo '</div>';
        }
    }
} catch (Exception $e){
    echo '<p class="small">خطأ في الاتصال بقاعدة البيانات.</p>';
}
?>