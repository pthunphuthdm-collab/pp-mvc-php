<?php
// 1. ตรวจสอบว่าเข้าสู่ระบบหรือยัง (ใช้ Session ตามที่คุณต้องการ)
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /events');
    exit;
}

$conn = getConnection();
$user_id = $_SESSION['user_id']; // ดึง ID จาก Session จริงๆ
$event_id = $_POST['event_id'] ?? '';

// รับค่าจากฟอร์ม
$title = $conn->real_escape_string($_POST['title']);
$description = $conn->real_escape_string($_POST['description']);
$capacity = intval($_POST['capacity']);
$start_date = $conn->real_escape_string($_POST['start_date']);
$end_date = $conn->real_escape_string($_POST['end_date']);

// --- ส่วนที่ 1: บันทึก/แก้ไข ข้อมูลกิจกรรมหลัก ---
if (empty($event_id)) {
    // โหมดสร้างใหม่ (INSERT)
    $sql = "INSERT INTO event (user_id, title, description, capacity, start_date, end_date) 
            VALUES ($user_id, '$title', '$description', $capacity, '$start_date', '$end_date')";
    $conn->query($sql);
    $event_id = $conn->insert_id; // ดึง ID ของกิจกรรมที่เพิ่งสร้าง เพื่อเอาไปใช้กับรูปภาพ
} else {
    // โหมดแก้ไข (UPDATE)
    $event_id = intval($event_id);
    
    // ความปลอดภัย: เช็คก่อนว่าคนที่กดเซฟ เป็นเจ้าของกิจกรรมจริงๆ หรือไม่
    $checkOwner = $conn->query("SELECT user_id FROM event WHERE event_id = $event_id AND user_id = $user_id");
    if ($checkOwner->num_rows === 0) {
        header('Location: /events'); // ถ้าไม่ใช่เจ้าของ ให้เด้งออกไปเลย
        exit;
    }

    $sql = "UPDATE event SET 
            title = '$title', description = '$description', capacity = $capacity, 
            start_date = '$start_date', end_date = '$end_date' 
            WHERE event_id = $event_id";
    $conn->query($sql);
}

// --- ส่วนที่ 2: อัปโหลดรูปภาพและบันทึกลง Database ---
if (!empty($_FILES['images']['name'][0])) {
    $uploadDir = __DIR__ . '/../public/uploads/';
    
    // สร้างโฟลเดอร์ให้อัตโนมัติถ้ายังไม่มี
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    foreach ($_FILES['images']['name'] as $key => $filename) {
        $tmp_name = $_FILES['images']['tmp_name'][$key];
        $error = $_FILES['images']['error'][$key];
        
        if ($error === UPLOAD_ERR_OK) {
            // ตั้งชื่อไฟล์ใหม่กันซ้ำ (ใส่เวลาและ uniqid)
            $newFilename = time() . '_' . uniqid() . '_' . basename($filename);
            $targetPath = $uploadDir . $newFilename;
            
            // ถ้าย้ายไฟล์เข้าโฟลเดอร์ uploads สำเร็จ
            if (move_uploaded_file($tmp_name, $targetPath)) {
                
                // === เพิ่มคำสั่ง SQL บันทึกรูปลงตาราง event_images ที่นี่ ===
                $safe_filename = $conn->real_escape_string($newFilename);
                $imgSql = "INSERT INTO event_images (event_id, image_url) VALUES ($event_id, '$safe_filename')";
                $conn->query($imgSql);
                
            }
        }
    }
}

// บันทึกเสร็จให้กลับไปหน้ารายการกิจกรรม
header('Location: /events');
exit;