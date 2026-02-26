<div class="container mt-5 text-center">
    <div class="card shadow-sm mx-auto" style="max-width: 400px;">
        <div class="card-body py-5">
            <h4 class="fw-bold mb-4">📱 รหัสผ่านเข้างานของคุณ</h4>
            <p class="text-muted">โปรดแสดงรหัสนี้ให้เจ้าหน้าที่เพื่อเช็คชื่อเข้างาน</p>
            
            <div class="p-3 mb-3 bg-light border rounded">
                <h1 class="display-3 fw-bold text-primary tracking-widest" style="letter-spacing: 5px;">
                    <?php echo htmlspecialchars($data['otp_code']); ?>
                </h1>
            </div>
            
            <p class="text-danger font-weight-bold">
                รหัสนี้จะหมดอายุใน: <span id="countdown">--:--</span> นาที
            </p>
            
            <a href="/my_otp" class="btn btn-outline-secondary mt-3">🔄 โหลดรหัสใหม่ด้วยตัวเอง</a>
            <div class="mt-4">
                <a href="/my_events" class="btn btn-link">กลับไปหน้ากิจกรรมของฉัน</a>
            </div>
        </div>
    </div>
</div>

<script>
    var timestamp = <?php echo isset($data['expires_timestamp']) ? $data['expires_timestamp'] : 0; ?>;
    
    if (timestamp === 0) {
        document.getElementById("countdown").innerHTML = "Error: ไม่พบเวลา";
    } else {
        var expireTime = timestamp * 1000;

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = expireTime - now;

            if (distance <= 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "กำลังโหลด...";
                window.location.reload(); 
            } else {
                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                document.getElementById("countdown").innerHTML = minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
            }
        }, 1000);
    }
</script>