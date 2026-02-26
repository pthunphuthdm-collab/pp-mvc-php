<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📋 <?= htmlspecialchars($data['title'] ?? 'รายชื่อผู้เข้าร่วม') ?></h2>
        <a href="/events" class="btn btn-secondary shadow-sm font-weight-bold">
            ⬅️ กลับหน้ารายการกิจกรรม
        </a>
    </div>

    <?php if (empty($data['participants'])): ?>
        <div class="alert alert-warning text-center shadow-sm" role="alert">
            <h5 class="mb-0">ยังไม่มีผู้ลงทะเบียนเข้าร่วมกิจกรรมนี้</h5>
        </div>
    <?php else: ?>
        <div class="alert alert-info shadow-sm mb-4">
            จำนวนผู้ลงทะเบียนทั้งหมด: <strong class="text-primary" style="font-size: 1.2rem;"><?= count($data['participants']) ?></strong> คน
        </div>

        <div class="table-responsive shadow-sm">
            <table class="table table-hover table-bordered mb-0 bg-white">
                <thead class="thead-dark text-center">
                    <tr>
                        <th width=\"5%\">ลำดับ</th>
                        <th width=\"20%\">ชื่อ - นามสกุล</th>
                        <th width=\"20%\">อีเมล</th>
                        <th width=\"10%\">เพศ</th>
                        <th width=\"15%\">จังหวัด</th>
                        <th width=\"15%\">สถานะปัจจุบัน</th>
                        <th width=\"15%\">จัดการ (Admin)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['participants'] as $index => $user): ?>
                    <tr>
                        <td class="text-center align-middle"><?= $index + 1 ?></td>
                        <td class="align-middle font-weight-bold"><?= htmlspecialchars($user['full_name']) ?></td>
                        <td class="align-middle text-muted"><?= htmlspecialchars($user['email']) ?></td>
                        <td class="text-center align-middle"><?= htmlspecialchars($user['gender'] ?? '-') ?></td>
                        <td class="text-center align-middle"><?= htmlspecialchars($user['province'] ?? '-') ?></td>
                        
                        <td class="text-center align-middle">
                            <?php 
                                if ($user['status'] == 'Confirmed') {
                                    echo '<span class="badge badge-success p-2" style="font-size: 0.85rem;">✅ อนุมัติแล้ว</span>';
                                } elseif ($user['status'] == 'Rejected') {
                                    echo '<span class="badge badge-danger p-2" style="font-size: 0.85rem;">❌ ถูกปฏิเสธ</span>';
                                } else {
                                    echo '<span class="badge badge-warning p-2 text-dark" style="font-size: 0.85rem;">⏳ รอตรวจสอบ</span>';
                                }
                            ?>
                        </td>

                        <td class="text-center align-middle">
                            <?php if ($user['status'] != 'Confirmed'): ?>
                                <a href="/update_status?reg_id=<?= $user['registration_id'] ?>&status=Confirmed&event_id=<?= $data['event_id'] ?>" 
                                   class="btn btn-success btn-sm shadow-sm w-100 mb-1" 
                                   onclick="return confirm('ยืนยันการอนุมัติบุคคลนี้?');">
                                   อนุมัติ
                                </a>
                            <?php endif; ?>

                            <?php if ($user['status'] != 'Rejected'): ?>
                                <a href="/update_status?reg_id=<?= $user['registration_id'] ?>&status=Rejected&event_id=<?= $data['event_id'] ?>" 
                                   class="btn btn-danger btn-sm shadow-sm w-100" 
                                   onclick="return confirm('ยืนยันการปฏิเสธบุคคลนี้?');">
                                   ปฏิเสธ
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>