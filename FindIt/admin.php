<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/data.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($action === 'delete' && $id) { deleteItem($pdo, $id); }
    if ($action === 'status' && $id) {
        $allowed = ['กำลังตามหา','รอเจ้าของติดต่อ','ได้รับคืนแล้ว','ปิดประกาศ'];
        $status = $_POST['status'] ?? '';
        if (in_array($status, $allowed, true)) {
            $stmt = $pdo->prepare("UPDATE items SET status=? WHERE id=?");
            $stmt->execute([$status, $id]);
        }
    }
    header('Location: admin.php'); exit;
}
$q = trim($_GET['q'] ?? '');
$type = $_GET['type'] ?? 'all';
$items = getItems($pdo, $type, $q);
$claims = getClaims($pdo);
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>จัดการข้อมูล | FindIt</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">Find<span>It.</span></a><nav><a href="index.php">ดูหน้าเว็บไซต์</a></nav></header>
<main class="container admin"><p class="eyebrow">ADMINISTRATION</p><h1>จัดการรายการ FindIt</h1><p class="muted">ค้นหา กรอง เปลี่ยนสถานะ และลบรายการ</p>
<form class="search admin-search"><input name="q" value="<?= h($q) ?>" placeholder="ค้นหาชื่อสิ่งของ / สถานที่"><select name="type"><option value="all">ทั้งหมด</option><option value="lost" <?= $type==='lost'?'selected':'' ?>>ของหาย</option><option value="found" <?= $type==='found'?'selected':'' ?>>พบของ</option></select><button class="btn primary">ค้นหา</button></form>
<div class="table-wrap"><table><thead><tr><th>รายการ</th><th>ประเภท</th><th>สถานที่</th><th>ผู้แจ้ง</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody>
<?php foreach ($items as $item): ?><tr><td><strong><?= h($item['item_name']) ?></strong><small><?= h($item['category']) ?></small></td><td><?= $item['item_type']==='lost'?'ของหาย':'พบของ' ?></td><td><?= h($item['location']) ?></td><td><?= h($item['full_name'] ?? '-') ?></td><td><form method="post" class="inline-form"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><select name="status" onchange="this.form.submit()"><?php foreach (['กำลังตามหา','รอเจ้าของติดต่อ','ได้รับคืนแล้ว','ปิดประกาศ'] as $s): ?><option <?= $item['status']===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select></form></td><td><a class="btn small" href="edit.php?id=<?= (int)$item['id'] ?>">แก้ไข</a> <form method="post" style="display:inline" onsubmit="return confirm('ยืนยันลบรายการนี้?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="btn danger small">ลบ</button></form></td></tr><?php endforeach; ?>
<?php if (!$items): ?><tr><td colspan="6">ไม่มีข้อมูล</td></tr><?php endif; ?></tbody></table></div>
<h2 class="claims-title">ข้อมูลที่ผู้ใช้ส่งเพิ่มเติม</h2><div class="table-wrap"><table><thead><tr><th>รายการ</th><th>ผู้ติดต่อ</th><th>ช่องทาง</th><th>รายละเอียด</th><th>วันที่</th></tr></thead><tbody>
<?php foreach ($claims as $c): ?><tr><td><?= h($c['item_name']) ?></td><td><?= h($c['claimant_name']) ?></td><td><?= h($c['contact']) ?></td><td><?= h($c['details']) ?></td><td><?= h($c['created_at']) ?></td></tr><?php endforeach; ?>
<?php if (!$claims): ?><tr><td colspan="5">ยังไม่มีข้อมูล</td></tr><?php endif; ?></tbody></table></div>
</main></body></html>
