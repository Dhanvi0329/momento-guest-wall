<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = db()->prepare('SELECT file_name FROM photos WHERE id=?'); $stmt->execute([$id]); $photo = $stmt->fetch();
    if ($photo) {
        db()->prepare('DELETE FROM photos WHERE id=?')->execute([$id]);
        $path = __DIR__ . '/../uploads/' . basename($photo['file_name']);
        if (is_file($path)) unlink($path);
    }
}
header('Location: index.php'); exit;
