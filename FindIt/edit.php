<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/data.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$item = $id ? getItemById($pdo, $id) : null;
if (!$item) { http_response_code(404); exit('ไม่พบรายการที่ต้องการแก้ไข'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = ($_POST['item_type'] ?? '') === 'found' ? 'found' : 'lost';
    $statusOptions = ['กำลังตามหา','รอเจ้าของติดต่อ','ได้รับคืนแล้ว','ปิดประกาศ'];
    $status = $_POST['status'] ?? '';
    $data = [
        'item_type' => $type,
        'item_name' => trim($_POST['item_name'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'contact' => trim($_POST['contact'] ?? ''),
        'status' => in_array($status, $statusOptions, true) ? $status : 'กำลังตามหา'
    ];
    if (in_array('', [$data['item_name'],$data['category'],$data['description'],$data['location'],$data['contact']], true)) {
        $error = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
    } else {
        updateItem($pdo, (int)$id, $data);
        header('Location: admin.php?updated=1'); exit;
    }
}
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>แก้ไขรายการ | FindIt</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">Find<span>It.</span></a><nav><a href="admin.php">กลับหน้าผู้ดูแล</a></nav></header>
<main class="form-wrap"><p class="eyebrow">EDIT REPORT</p><h1>แก้ไขรายการ</h1>
<?php if ($error): ?><div class="alert"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="panel">
<label>ประเภท<select name="item_type"><option value="lost" <?= $item['item_type']==='lost'?'selected':'' ?>>ของหาย</option><option value="found" <?= $item['item_type']==='found'?'selected':'' ?>>พบของ</option></select></label>
<label>ชื่อสิ่งของ<input name="item_name" value="<?= h($item['item_name']) ?>" required></label>
<label>หมวดหมู่<input name="category" value="<?= h($item['category']) ?>" required></label>
<label>รายละเอียด<textarea name="description" rows="4" required><?= h($item['description']) ?></textarea></label>
<label>สถานที่<input name="location" value="<?= h($item['location']) ?>" required></label>
<label>ช่องทางติดต่อ<input name="contact" value="<?= h($item['contact']) ?>" required></label>
<label>สถานะ<select name="status"><?php foreach (['กำลังตามหา','รอเจ้าของติดต่อ','ได้รับคืนแล้ว','ปิดประกาศ'] as $s): ?><option <?= $item['status']===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select></label>
<button class="btn primary full">บันทึกการแก้ไข</button></form></main></body></html>
