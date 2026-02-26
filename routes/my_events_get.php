<?php
// ไฟล์: routes/my_events_get.php

// ตรวจสอบว่าล็อกอินหรือยัง ถ้ายังให้เด้งไปหน้า login
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

$conn = getConnection();
// ดึง user_id จาก Session (หรือใช้ 1 ชั่วคราวถ้าคุณกำลังทดสอบแบบไม่ล็อกอิน)
$user_id = $_SESSION['user_id'] ?? 1; 

// ดึงข้อมูลกิจกรรมที่ user คนนี้ลงทะเบียนไว้ พร้อมสถานะ
$sql = "SELECT e.event_id, e.title, e.start_date, e.end_date, 
               r.registration_id, r.status, r.is_attended 
        FROM registration r
        JOIN event e ON r.event_id = e.event_id
        WHERE r.user_id = $user_id
        ORDER BY e.start_date DESC";

$result = $conn->query($sql);
$my_events = [];

if ($result && $result->num_rows > 0) {
    $my_events = $result->fetch_all(MYSQLI_ASSOC);
}

// ส่งข้อมูลไปให้ View แสดงผล
renderView('my_events', [
    'title' => 'กิจกรรมที่ฉันเข้าร่วม',
    'my_events' => $my_events
]);