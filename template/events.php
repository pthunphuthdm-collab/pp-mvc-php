<!DOCTYPE html>
<html>

<head>
    <title><?= htmlspecialchars($data['title']) ?></title>
    <style>
        .search-box {
            background-color: #f9f9f9;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="font-weight-bold">📅 รายการกิจกรรมทั้งหมด</h2>
            <div>
                <a href="/my_events" class="btn btn-info font-weight-bold shadow-sm mr-2 text-white">
                    📋 ดูกิจกรรมที่ฉันเข้าร่วม
                </a>
                <a href="/event_form" class="btn btn-success font-weight-bold shadow-sm">
                    + สร้างกิจกรรมใหม่
                </a>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body bg-light">
                <form action="/events" method="GET" class="row align-items-end">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="font-weight-bold">ชื่อกิจกรรม:</label>
                        <input type="text" name="search_title" class="form-control" value="<?= htmlspecialchars($_GET['search_title'] ?? '') ?>" placeholder="ค้นหาชื่องาน...">
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="font-weight-bold">ตั้งแต่วันที่:</label>
                        <input type="date" name="search_start_date" class="form-control" value="<?= htmlspecialchars($_GET['search_start_date'] ?? '') ?>">
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="font-weight-bold">ถึงวันที่:</label>
                        <input type="date" name="search_end_date" class="form-control" value="<?= htmlspecialchars($_GET['search_end_date'] ?? '') ?>">
                    </div>
                    <div class="col-md-2 text-center">
                        <button type="submit" class="btn btn-primary w-100 mb-2">🔍 ค้นหา</button>
                        <a href="/events" class="btn btn-outline-secondary w-100">ล้างค่า</a>
                    </div>
                </form>
            </div>
        </div>

        <?php if (empty($events)): ?>
            <div class="alert alert-warning text-center shadow-sm" role="alert">
                ไม่พบข้อมูลกิจกรรมในขณะนี้
            </div>
        <?php else: ?>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered mb-0 bg-white">
                    <thead class="thead-dark text-center">
                        <tr>
                            <th width="5%">ลำดับ</th>
                            <th width="15%">รูปหน้าปก</th>
                            <th width="20%">ชื่องาน</th>
                            <th width="25%">ช่วงเวลาจัดงาน</th>
                            <th width="15%">ผู้เข้าร่วม</th>
                            <th width="20%">จัดการ / สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $index => $event): ?>
                            <tr>
                                <td class="text-center align-middle"><?= $index + 1 ?></td>

                                <td class="text-center align-middle">
                                    <?php if (!empty($event['cover_image'])): ?>
                                        <img src="/uploads/<?= htmlspecialchars($event['cover_image']) ?>"
                                            alt="Cover Image"
                                            class="img-thumbnail shadow-sm"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 0.8rem; background-color: #f8f9fa; padding: 10px; border-radius: 5px; border: 1px dashed #ccc;">
                                            ไม่มีรูปภาพ
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="align-middle text-primary font-weight-bold">
                                    <?= htmlspecialchars($event['title']) ?>
                                </td>

                                <td class="align-middle">
                                    <?= date('d/m/Y H:i', strtotime($event['start_date'])) ?> <br>
                                    <span class="text-muted">ถึง</span> <br>
                                    <?= date('d/m/Y H:i', strtotime($event['end_date'])) ?>
                                </td>

                                <td class="text-center align-middle">
                                    <span class="badge badge-info p-2" style="font-size: 0.9rem;">
                                        <?= $event['total_registered'] ?? 0 ?> / <?= $event['capacity'] ?>
                                    </span>
                                </td>

                                <td class="text-center align-middle">
                                    <?php
                                    // เช็คสิทธิ์: ถ้าเป็นเจ้าของกิจกรรม (Admin ของงานนี้)
                                    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $event['user_id']):
                                    ?>
                                        <a href="/event_form?id=<?= $event['event_id'] ?>" class="btn btn-warning btn-sm mb-1 text-dark w-100 shadow-sm">แก้ไขรายละเอียด</a>
                                        <a href="/event_participants?id=<?= $event['event_id'] ?>" class="btn btn-info btn-sm mb-1 text-white w-100 shadow-sm">ตรวจสอบรายชื่อ</a>
                                        
                                        <a href="/verify_attendance?event_id=<?= $event['event_id'] ?>" class="btn btn-success btn-sm mb-1 text-white w-100 shadow-sm">
                                            🔍 สแกน OTP เข้างาน
                                        </a>

                                        <a href="/event_delete?id=<?= $event['event_id'] ?>" class="btn btn-danger btn-sm mb-1 w-100 shadow-sm" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบกิจกรรมนี้?');">ลบกิจกรรม</a>

                                    <?php else: ?>
                                        <?php if (!empty($event['is_registered'])): ?>
                                            <button class="btn btn-success btn-sm w-100 shadow-sm" disabled>ลงทะเบียนเข้าร่วมแล้ว</button>
                                        <?php elseif (($event['total_registered'] ?? 0) >= $event['capacity']): ?>
                                            <button class="btn btn-secondary btn-sm w-100 shadow-sm" disabled>ที่นั่งเต็ม</button>
                                        <?php else: ?>
                                            <a href="/event_register?id=<?= $event['event_id'] ?>" class="btn btn-primary btn-sm w-100 shadow-sm" onclick="return confirm('ยืนยันการลงทะเบียนเข้าร่วมกิจกรรมนี้?');">
                                                ลงทะเบียนเข้าร่วม
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>