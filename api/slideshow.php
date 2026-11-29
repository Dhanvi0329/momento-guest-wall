<?php
require_once __DIR__ . '/../config/config.php';
try {
    $stmt = db()->query("SELECT p.id, p.file_name, v.name AS visitor_name
        FROM photos p JOIN visitors v ON v.id = p.visitor_id
        WHERE p.consent_public = 1 ORDER BY p.uploaded_at ASC, p.id ASC");
    $items = [];
    foreach ($stmt as $row) {
        $items[] = ['id'=>(int)$row['id'], 'src'=>'uploads/' . rawurlencode($row['file_name']),
            'visitor'=>$row['visitor_name']];
    }
    json_response(['success'=>true,'photos'=>$items]);
} catch (Throwable $e) {
    error_log('Slideshow API failed: ' . $e->getMessage());
    json_response(['success'=>false,'message'=>'Could not load slideshow.'], 500);
}
