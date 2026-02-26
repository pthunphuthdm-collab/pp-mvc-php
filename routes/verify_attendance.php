<?php
if (!isset($_SESSION['user_id']) || !isset($_GET['event_id'])) {
    header('Location: /events');
    exit;
}

$conn = getConnection();
$event_id = intval($_GET['event_id']);
$staff_id = $_SESSION['user_id'];
$msg = '';

$checkOwner = $conn->query("SELECT title FROM event WHERE event_id = $event_id AND user_id = $staff_id");
if ($checkOwner->num_rows == 0) {
    header('Location: /events');
    exit;
}
$event = $checkOwner->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['otp_code'])) {
    $otp_input = $conn->real_escape_string($_POST['otp_code']);
    
    $sql = "SELECT otp_id, user_id FROM otp 
            WHERE otp_code = '$otp_input' AND is_used = FALSE AND expires_at > NOW() LIMIT 1";
    $res = $conn->query($sql);
    
    if ($res && $res->num_rows > 0) {
        $otp_row = $res->fetch_assoc();
        $attendee_user_id = $otp_row['user_id'];
        
        $checkReg = $conn->query("SELECT registration_id, status, is_attended FROM registration 
                                  WHERE user_id = $attendee_user_id AND event_id = $event_id");
                                  
        if ($checkReg && $checkReg->num_rows > 0) {
            $reg = $checkReg->fetch_assoc();
            if ($reg['status'] == 'Confirmed') {
                if ($reg['is_attended']) {
                    $msg = '<div class="alert alert-warning">⚠️ ผู้ใช้นี้เช็คชื่อเข้างานไปแล้ว</div>';
                } else {
                    $reg_id = $reg['registration_id'];
                    $otp_id = $otp_row['otp_id'];
                    $conn->query("UPDATE registration SET is_attended = TRUE WHERE registration_id = $reg_id");
                    $conn->query("UPDATE otp SET is_used = TRUE WHERE otp_id = $otp_id");
                    $msg = '<div class="alert alert-success">✅ เช็คชื่อเข้างานสำเร็จ!</div>';
                }
            } else {
                $msg = '<div class="alert alert-danger">❌ ผู้ใช้นี้ยังไม่ได้รับการอนุมัติ (Status: '.$reg['status'].')</div>';
            }
        } else {
            $msg = '<div class="alert alert-danger">❌ รหัสถูกต้อง แต่บุคคลนี้ไม่ได้ลงทะเบียนในกิจกรรมนี้</div>';
        }
    } else {
        $msg = '<div class="alert alert-danger">❌ OTP ไม่ถูกต้อง, ถูกใช้ไปแล้ว หรือหมดอายุ</div>';
    }
}

renderView('verify_attendance', [
    'title' => 'เช็คชื่อเข้างาน',
    'event_title' => $event['title'],
    'event_id' => $event_id,
    'msg' => $msg
]);