<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold">เช็คชื่อ: <?= htmlspecialchars($data['event_title']) ?></h3>
                <a href="/event_participants?id=<?= $data['event_id'] ?>" class="btn btn-secondary btn-sm">กลับหน้ารายชื่อ</a>
            </div>

            <?= $data['msg'] ?? '' ?>

            <div class="card shadow-sm">
                <div class="card-body p-4 text-center">
                    <form action="/verify_attendance?event_id=<?= $data['event_id'] ?>" method="POST">
                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">กรอกรหัส OTP ของผู้เข้าร่วม 6 หลัก</label>
                            <input type="text" name="otp_code" class="form-control form-control-lg text-center" 
                                   placeholder="เช่น 123456" maxlength="6" required autofocus style="letter-spacing: 5px; font-size: 1.5rem;">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">🔍 ตรวจสอบและเช็คชื่อ</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>