<div class="container mt-5 mb-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <?= empty($data['event']['event_id']) ? '✨ สร้างกิจกรรมใหม่' : '✏️ แก้ไขรายละเอียดกิจกรรม' ?>
                </h2>
                <a href="/events" class="btn btn-outline-secondary">ยกเลิก / กลับ</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body bg-light p-4">

                    <form action="/event_save" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="event_id" value="<?= $data['event']['event_id'] ?>">

                        <div class="form-group mb-3">
                            <label class="font-weight-bold">ชื่องาน (Event Title) <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="ระบุชื่อกิจกรรมของคุณ" value="<?= htmlspecialchars($data['event']['title'] ?? '') ?>" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold">รายละเอียดกิจกรรม <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" placeholder="อธิบายเกี่ยวกับงานนี้สักหน่อย..."><?= htmlspecialchars($data['event']['description'] ?? '') ?></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="font-weight-bold">จำนวนที่รับ (คน) <span class="text-danger">*</span></label>
                                <input type="number" name="capacity" class="form-control" value="<?= $data['event']['capacity'] ?? '' ?>" required min="1">
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="font-weight-bold">วันที่เริ่มงาน <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" class="form-control" value="<?= $data['event']['start_date'] ?? '' ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="font-weight-bold">วันสิ้นสุดงาน <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_date" class="form-control" value="<?= $data['event']['end_date'] ?? '' ?>" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">อัปโหลดรูปภาพหน้าปก (Cover Image)</label>
                            <input type="file" name="images[]" class="form-control-file" multiple accept="image/*">
                            <small class="form-text text-muted">สามารถเลือกได้หลายรูป (รองรับไฟล์ .jpg, .png)</small>
                        </div>

                        <?php if (!empty($data['images'])): ?>
                            <div class="mb-4 p-3 bg-white rounded border">
                                <p class="font-weight-bold mb-2 text-secondary">รูปภาพปัจจุบัน:</p>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($data['images'] as $img): ?>

                                        <img src="/uploads/<?= htmlspecialchars($img['image_url']) ?>"
                                            alt="Event Image"
                                            class="img-thumbnail mr-2 mb-2"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">

                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="text-right mt-4">
                            <button type="submit" class="btn btn-success btn-lg font-weight-bold shadow-sm px-5">
                                <?= empty($data['event']['event_id']) ? 'บันทึกและสร้างกิจกรรม' : 'บันทึกการเปลี่ยนแปลง' ?>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>