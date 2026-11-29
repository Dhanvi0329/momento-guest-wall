<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$photos = db()->query("SELECT p.id,p.file_name,p.original_name,p.uploaded_at,v.name,v.phone FROM photos p JOIN visitors v ON v.id=p.visitor_id ORDER BY p.uploaded_at DESC")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Photo Admin</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="upload-page"><main class="shell wide"><nav class="topbar"><a class="brand" href="../index.php">✦ Guest Moments</a><a class="text-link" href="logout.php">Log out</a></nav>
<section class="hero compact"><span class="eyebrow">CONTROL ROOM</span><h1>Photo <em>management.</em></h1><p><?= count($photos) ?> uploaded photos</p></section>
<section class="panel"><div class="admin-grid">
<?php foreach ($photos as $p): ?><article class="photo-card"><img src="../uploads/<?= rawurlencode($p['file_name']) ?>" alt="Uploaded photo"><div><strong><?= htmlspecialchars($p['name']) ?></strong><p class="muted small"><?= htmlspecialchars($p['original_name']) ?></p><form method="post" action="delete.php" onsubmit="return confirm('Delete this photo permanently?')"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="delete-button">Delete photo</button></form></div></article><?php endforeach; ?>
<?php if (!$photos): ?><p>No photos uploaded yet.</p><?php endif; ?>
</div></section></main></body></html>
