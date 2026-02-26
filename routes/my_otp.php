<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

date_default_timezone_set('Asia/Bangkok'); 
$conn = getConnection();
$conn->query("SET time_zone = '+07:00'");

$user_id = $_SESSION['user_id'];

$sql = "SELECT otp_code, expires_at FROM otp 
        WHERE user_id = $user_id AND is_used = FALSE AND expires_at > NOW() 
        ORDER BY created_at DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $otp_data = $result->fetch_assoc();
    $otp_code = $otp_data['otp_code'];
    $expires_at = $otp_data['expires_at'];
} else {
    $otp_code = sprintf("%06d", mt_rand(1, 999999));
    $expires_at = date('Y-m-d H:i:s', strtotime('+30 minutes'));
    
    $conn->query("UPDATE otp SET is_used = TRUE WHERE user_id = $user_id");
    
    $insert_sql = "INSERT INTO otp (user_id, otp_code, expires_at, is_used) 
                   VALUES ($user_id, '$otp_code', '$expires_at', FALSE)";
    $conn->query($insert_sql);
}

$expires_timestamp = strtotime($expires_at);

renderView('my_otp', [
    'title' => 'รหัส OTP ของฉัน',
    'otp_code' => $otp_code,
    'expires_timestamp' => $expires_timestamp 
]);