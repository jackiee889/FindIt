<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/data.php';
$type = ($_GET['type'] ?? 'lost') === 'found' ? 'found' : 'lost';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['item_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $postedType = ($_POST['item_type'] ?? 'lost') === 'found' ? 'found' : 'lost';
    if ($name === '' || $category === '' || $description === '' || $location === '' || $contact === '') {
        $error = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
    } else {
        $userStmt = $pdo->prepare("SELECT id FROM users WHERE contact = ? LIMIT 1");
        $userStmt->execute([$contact]);
        $userId = $userStmt->fetchColumn();
        if (!$userId) {
            $userStmt = $pdo->prepare("INSERT INTO users (full_name, contact) VALUES (?, ?)");
            $userStmt->execute([trim($_POST['reporter_name'] ?? 'ผู้แจ้ง'), $contact]);
            $userId = (int)$pdo->lastInsertId();
        }
        createItem($pdo, [
            'user_id' => (int)$userId, 'item_type' => $postedType, 'item_name' => $name,
            'category' => $category, 'description' => $description, 'location' => $location,
            'contact' => $contact, 'status' => $postedType === 'lost' ? 'กำลังตามหา' : 'รอเจ้าของติดต่อ'
        ]);
        header('Location: index.php?success=1'); exit;
    }
}
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>แจ้งรายการ | FindIt</title><link rel="stylesheet" href="style.css"></head>
<body><header class="topbar"><a class="brand" href="index.php">Find<span>It.</span></a><nav><a href="index.php">กลับหน้าหลัก</a></nav></header>
<main class="form-wrap"><p class="eyebrow">MAKE A REPORT</p><h1><?= $type==='lost'?'แจ้งสิ่งของที่หาย':'แจ้งสิ่งของที่พบ' ?></h1><p class="muted">กรอกข้อมูลให้ชัดเจน เพื่อช่วยให้ตามหาเจ้าของได้ง่ายขึ้น</p>
<?php if ($error): ?><div class="alert"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="panel">
<input type="hidden" name="item_type" value="<?= h($type) ?>">
<label>ชื่อผู้แจ้ง<input name="reporter_name" required></label>
<label>ชื่อสิ่งของ<input name="item_name" required placeholder="เช่น กระเป๋าสตางค์สีดำ"></label>
<label>หมวดหมู่<select name="category" required><option value="">เลือกหมวดหมู่</option><option>อุปกรณ์การเรียน</option><option>อุปกรณ์อิเล็กทรอนิกส์</option><option>กระเป๋าและเครื่องแต่งกาย</option><option>เอกสาร</option><option>อื่น ๆ</option></select></label>
<label>รายละเอียด<textarea name="description" rows="4" required placeholder="ลักษณะ สี ยี่ห้อ หรือตำหนิ"></textarea></label>
<label>สถานที่หาย / พบ<input name="location" required placeholder="เช่น อาคาร 2 ชั้น 1"></label>
<label>ช่องทางติดต่อ<input name="contact" required placeholder="เบอร์โทรหรือ LINE ID"></label>
<button class="btn primary full">ส่งข้อมูล</button></form></main></body></html>
