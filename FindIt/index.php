<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/data.php';

$keyword = trim($_GET['q'] ?? '');
$type = $_GET['type'] ?? 'all';
$items = getItems($pdo, $type, $keyword);
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>FindIt | ตามหาของหาย</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="index.php">Find<span>It.</span></a>
<nav><a href="report.php?type=lost">แจ้งของหาย</a><a href="report.php?type=found">แจ้งพบของ</a><a href="admin.php">ผู้ดูแลระบบ</a></nav></header>
<main class="container">
<section class="hero"><div><p class="eyebrow">COMMUNITY LOST & FOUND</p><h1>ของหาย…<br>อาจมีคนเจอแล้วก็ได้</h1>
<p>พื้นที่กลางสำหรับแจ้งของหาย แจ้งพบ และช่วยส่งคืนสิ่งของให้เจ้าของ</p>
<div class="actions"><a class="btn primary" href="report.php?type=lost">แจ้งของหาย</a><a class="btn light" href="report.php?type=found">แจ้งพบของ</a></div></div>
<div class="hero-art"><div class="big-icon">⌕</div><strong>Find what matters.</strong><small>ค้นหา • แจ้งพบ • ส่งคืน</small></div></section>
<section class="section-head"><div><p class="eyebrow">EXPLORE REPORTS</p><h2>รายการล่าสุด</h2></div>
<form class="search" method="get"><input name="q" value="<?= h($keyword) ?>" placeholder="ค้นหาชื่อสิ่งของหรือสถานที่...">
<select name="type"><option value="all">ทั้งหมด</option><option value="lost" <?= $type==='lost'?'selected':'' ?>>ของหาย</option><option value="found" <?= $type==='found'?'selected':'' ?>>พบของ</option></select><button class="btn primary">ค้นหา</button></form></section>
<div class="cards">
<?php foreach ($items as $item): ?>
<article class="item-card"><div class="card-top"><span class="tag <?= h($item['item_type']) ?>"><?= $item['item_type']==='lost'?'กำลังตามหา':'พบสิ่งของ' ?></span><span class="status"><?= h($item['status']) ?></span></div>
<h3><?= h($item['item_name']) ?></h3><p><?= h($item['description']) ?></p><div class="meta">หมวดหมู่: <?= h($item['category']) ?></div><div class="meta">สถานที่: <?= h($item['location']) ?></div>
<a class="text-link" href="claim.php?id=<?= (int)$item['id'] ?>">ฉันมีข้อมูล / ติดต่อเรื่องนี้ →</a></article>
<?php endforeach; ?>
<?php if (!$items): ?><div class="empty">ยังไม่มีรายการที่ตรงกับการค้นหา</div><?php endif; ?>
</div></main><footer>FindIt — ช่วยกันตามหา ส่งคืน และแบ่งปันความช่วยเหลือ</footer></body></html>
