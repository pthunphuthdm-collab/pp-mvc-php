<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= htmlspecialchars($data['title']) ?></h2>
        <a href="/events" class="btn btn-outline-primary">กลับไปหน้ากิจกรรมทั้งหมด</a>
    </div>
    
    <?php if (empty($data['my_events'])): ?>
        <div class="alert alert-warning text-center" role="alert">
            คุณยังไม่ได้ลงทะเบียนเข้าร่วมกิจกรรมใดๆ เลย <br>
            <a href="/events" class="alert-link">คลิกที่นี่เพื่อค้นหากิจกรรมที่น่าสนใจ!</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center">ลำดับ</th>
                        <th>ชื่อกิจกรรม</th>
                        <th>ช่วงเวลาจัดงาน</th>
                        <th class="text-center">สถานะการเข้าร่วม</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['my_events'] as $index => $event): ?>
                    <tr>
                        <td class="text-center"><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($event['title']) ?></td>
                        <td>
                            <?= date('d/m/Y H:i', strtotime($event['start_date'])) ?> 
                            - 
                            <?= date('d/m/Y H:i', strtotime($event['end_date'])) ?>
                        </td>
                        <td class="text-center">
                            <?php 
                                // แสดงสีของสถานะให้ดูง่ายๆ
                                if ($event['status'] == 'Confirmed') {
                                    echo '<span class="badge badge-success" style="font-size: 0.9rem;">ได้รับการอนุมัติ</span>';
                                } elseif ($event['status'] == 'Rejected') {
                                    echo '<span class="badge badge-danger" style="font-size: 0.9rem;">ที่นั่งเต็ม/ถูกปฏิเสธ</span>';
                                } else {
                                    echo '<span class="badge badge-warning" style="font-size: 0.9rem;">รอตรวจสอบ</span>';
                                }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>