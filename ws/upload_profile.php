<?php
// ตั้งค่าการแสดงข้อผิดพลาด (สำหรับการพัฒนาเท่านั้น)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ฟังก์ชันแสดงหน้าข้อผิดพลาด
function showError($message) {
    echo '<!DOCTYPE html>
    <html lang="th">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ข้อผิดพลาด</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="alert alert-danger">
                <h4 class="alert-heading">เกิดข้อผิดพลาด!</h4>
                <p>'.htmlspecialchars($message).'</p>
                <hr>
                <a href="upload_form.html" class="btn btn-warning">ลองอีกครั้ง</a>
            </div>
        </div>
    </body>
    </html>';
    exit;
}

// ตรวจสอบว่ามีการส่งไฟล์มาหรือไม่
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showError('วิธีการร้องขอไม่ถูกต้อง');
}

// ตรวจสอบว่ามีไฟล์ถูกอัปโหลดมา
if (!isset($_FILES['inputFile'])) {
    showError('ไม่มีไฟล์ถูกอัปโหลด');
}

// ตรวจสอบข้อผิดพลาดในการอัปโหลด
if ($_FILES['inputFile']['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE => 'ขนาดไฟล์ใหญ่เกินค่าที่กำหนดในเซิร์ฟเวอร์',
        UPLOAD_ERR_FORM_SIZE => 'ขนาดไฟล์ใหญ่เกินค่าที่กำหนดในฟอร์ม',
        UPLOAD_ERR_PARTIAL => 'ไฟล์ถูกอัปโหลดเพียงบางส่วน',
        UPLOAD_ERR_NO_FILE => 'ไม่มีไฟล์ถูกอัปโหลด',
        UPLOAD_ERR_NO_TMP_DIR => 'ไม่มีโฟลเดอร์ชั่วคราว',
        UPLOAD_ERR_CANT_WRITE => 'ไม่สามารถเขียนไฟล์ลงดิสก์',
        UPLOAD_ERR_EXTENSION => 'การอัปโหลดถูกขัดจังหวะโดยส่วนขยาย PHP'
    ];
    $errorMsg = $errorMessages[$_FILES['inputFile']['error']] ?? 'ข้อผิดพลาดที่ไม่รู้จัก';
    showError('เกิดข้อผิดพลาดในการอัปโหลดไฟล์: ' . $errorMsg);
}

// ข้อมูลไฟล์
$fileTmpPath = $_FILES['inputFile']['tmp_name'];
$fileName = $_FILES['inputFile']['name'];
$fileSize = $_FILES['inputFile']['size'];
$fileType = $_FILES['inputFile']['type'];

// ตรวจสอบขนาดไฟล์ (ไม่เกิน 5MB)
$maxFileSize = 5 * 1024 * 1024; // 5MB
if ($fileSize > $maxFileSize) {
    showError('ขนาดไฟล์ใหญ่เกินไป (สูงสุด 5MB)');
}

// ตรวจสอบว่าไฟล์ถูกอัปโหลดจริงๆ (ป้องกันการโจมตี)
if (!is_uploaded_file($fileTmpPath)) {
    showError('ไฟล์ไม่ถูกอัปโหลดอย่างถูกต้อง');
}

// โฟลเดอร์ปลายทาง
$uploadDir = 'uploads/';

// ตรวจสอบว่ามีโฟลเดอร์หรือไม่ ถ้าไม่มีให้สร้าง
if (!file_exists($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        showError('ไม่สามารถสร้างโฟลเดอร์สำหรับอัปโหลด');
    }
}

// สร้างชื่อไฟล์ใหม่เพื่อความปลอดภัย
$fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
$newFileName = md5(uniqid() . $fileName) . '.' . $fileExtension;
$destPath = $uploadDir . $newFileName;

// ย้ายไฟล์ไปยังโฟลเดอร์ปลายทาง
if (!move_uploaded_file($fileTmpPath, $destPath)) {
    showError('เกิดข้อผิดพลาดในการบันทึกไฟล์');
}

// แสดงผลสำเร็จ
echo '<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>อัปโหลดสำเร็จ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success">
            <h4 class="alert-heading">อัปโหลดสำเร็จ!</h4>
            <p><strong>ชื่อไฟล์:</strong> '.htmlspecialchars($fileName).'</p>
            <p><strong>ขนาด:</strong> '.round($fileSize / 1024, 2).' KB</p>
            <p><strong>ประเภท:</strong> '.htmlspecialchars($fileType).'</p>
            <hr>
            <a href="upload_form.html" class="btn btn-success">อัปโหลดไฟล์อื่น</a>
            <a href="'.htmlspecialchars($destPath).'" target="_blank" class="btn btn-primary">ดูไฟล์</a>
        </div>
    </div>
</body>
</html>';
?>