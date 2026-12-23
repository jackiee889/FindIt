<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/data.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$item = $id ? getItemById($pdo, $id) : null;
$message = '';
if (!$item) { http_response_code(404); exit('ไม่พบรายการ'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['claimant_name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $details = trim($_POST['details'] ?? '');
    if ($name !== '' && $contact !== '' && $details !== '') {
        createClaim($pdo, (int)$id, $name, $contact, $details);
        $message = 'ส่งข้อมูลเรียบร้อยแล้ว ผู้ดูแลจะตรวจสอบข้อมูล';
    } else { $message = 'กรุณากรอกข้อมูลให้ครบ'; }
}
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ให้ข้อมูลเพิ่มเติม | FindIt</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">Find<span>It.</span></a><nav><a href="index.php">กลับหน้าหลัก</a></nav></header>
<main class="form-wrap"><p class="eyebrow">ITEM INFORMATION</p><h1><?= h($item['item_name']) ?></h1><div class="panel"><p><?= h($item['description']) ?></p><p>สถานที่: <?= h($item['location']) ?></p><p>ช่องทางติดต่อผู้แจ้ง: <?= h($item['contact']) ?></p></div>
<h2>ส่งข้อมูลเกี่ยวกับรายการนี้</h2><?php if ($message): ?><div class="alert"><?= h($message) ?></div><?php endif; ?>
<form method="post" class="panel"><label>ชื่อของคุณ<input name="claimant_name" required></label><label>ช่องทางติดต่อ<input name="contact" required></label><label>รายละเอียด<textarea name="details" rows="4" required placeholder="แจ้งข้อมูลที่ช่วยยืนยันหรือช่วยตามหา"></textarea></label><button class="btn primary full">ส่งข้อมูล</button></form></main></body></html>
