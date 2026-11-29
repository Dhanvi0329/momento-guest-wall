<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
verify_csrf();

const MAX_FILE_BYTES = 20 * 1024 * 1024;
const MAX_FILES = 10;
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

$name = trim((string)($_POST['name'] ?? ''));
$phone = preg_replace('/[\s\-()+]/', '', (string)($_POST['phone'] ?? ''));
$consent = ($_POST['consent'] ?? '') === '1';

if ($name === '' || mb_strlen($name) > 100) json_response(['success'=>false,'message'=>'Enter a name (maximum 100 characters).'], 422);
if (!preg_match('/^[0-9]{8,15}$/', $phone)) json_response(['success'=>false,'message'=>'Enter a valid mobile number with 8 to 15 digits.'], 422);
if (!$consent) json_response(['success'=>false,'message'=>'Public display consent is required before uploading.'], 422);
if (!isset($_FILES['photos'])) json_response(['success'=>false,'message'=>'Choose at least one photo.'], 422);

$upload = $_FILES['photos'];
$count = is_array($upload['name']) ? count($upload['name']) : 0;
if ($count < 1 || $count > MAX_FILES) json_response(['success'=>false,'message'=>'Choose between 1 and 10 photos per upload.'], 422);

$validated = [];
$finfo = new finfo(FILEINFO_MIME_TYPE);
for ($i = 0; $i < $count; $i++) {
    if ($upload['error'][$i] !== UPLOAD_ERR_OK) json_response(['success'=>false,'message'=>'One of the files could not be uploaded. Try again.'], 422);
    if ($upload['size'][$i] > MAX_FILE_BYTES) json_response(['success'=>false,'message'=>'Each photo must be 5 MB or smaller.'], 422);
    $tmp = $upload['tmp_name'][$i];
    $mime = $finfo->file($tmp);
    if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) json_response(['success'=>false,'message'=>'Only valid JPG, PNG and WEBP image files are accepted.'], 422);
    $validated[] = ['tmp'=>$tmp, 'mime'=>$mime, 'ext'=>$allowed[$mime], 'size'=>(int)$upload['size'][$i],
        'original'=>basename((string)$upload['name'][$i])];
}

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) json_response(['success'=>false,'message'=>'Upload folder is not available.'], 500);

$moved = [];
try {
    $pdo = db();
    $pdo->beginTransaction();
    // A unique phone number is the returning-visitor identifier. Existing visitor records are reused.
    $stmt = $pdo->prepare('SELECT id FROM visitors WHERE phone = ?');
    $stmt->execute([$phone]);
    $visitor = $stmt->fetch();
    if ($visitor) {
        $visitorId = (int)$visitor['id'];
        $pdo->prepare('UPDATE visitors SET name = ? WHERE id = ?')->execute([$name, $visitorId]);
    } else {
        $pdo->prepare('INSERT INTO visitors (name, phone) VALUES (?, ?)')->execute([$name, $phone]);
        $visitorId = (int)$pdo->lastInsertId();
    }

    $insert = $pdo->prepare('INSERT INTO photos (visitor_id,file_name,original_name,mime_type,file_size,consent_public) VALUES (?,?,?,?,?,1)');
    foreach ($validated as $file) {
        $stored = bin2hex(random_bytes(16)) . '.' . $file['ext'];
        $destination = $uploadDir . '/' . $stored;
        if (!move_uploaded_file($file['tmp'], $destination)) throw new RuntimeException('Could not store an uploaded photo.');
        $moved[] = $destination;
        $insert->execute([$visitorId, $stored, $file['original'], $file['mime'], $file['size']]);
    }
    $pdo->commit();
    json_response(['success'=>true,'message'=>'Your photos have been uploaded and added to the slideshow.','visitor_id'=>$visitorId,'uploaded'=>count($validated)]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    foreach ($moved as $path) if (is_file($path)) @unlink($path);
    error_log('Photo upload failed: ' . $e->getMessage());
    json_response(['success'=>false,'message'=>'Upload could not be completed. Please try again or contact the host.'], 500);
}
