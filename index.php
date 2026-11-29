<?php
require_once __DIR__ . '/config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$csrf = ensure_csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Momento | Leave a little memory</title><link rel="stylesheet" href="assets/style.css">
</head>
<body class="guest-page">
  <main class="shell">
    <header class="masthead"><a class="wordmark" href="index.php"><span class="mark">m.</span> momento</a><a class="nav-link" href="slideshow.php">View the memory wall ↗</a></header>
    <section class="intro"><p class="kicker">A SHARED SPACE FOR GOOD TIMES</p><h1>Leave a little<br><em>piece of today.</em></h1><p class="intro-copy">Add your favourite moments to the guest wall. Your pictures will appear on the shared screen for everyone to enjoy.</p><div class="note"><span>01</span><p>Choose the photos you love.</p></div><div class="note"><span>02</span><p>Give permission for the shared display.</p></div><div class="note"><span>03</span><p>Watch the memory wall come alive.</p></div><div class="intro-art"><span>✳</span><small>GOOD MOMENTS<br>LIVE ON</small></div></section>
    <section class="form-card">
      <div class="card-heading"><div><p class="kicker">GUEST CONTRIBUTION</p><h2>Your moment starts here</h2></div><span class="step-tag">01 / 01</span></div><form id="uploadForm" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES) ?>">
        <label for="visitorName">Name</label>
        <input id="visitorName" name="name" type="text" maxlength="100" placeholder="How should we credit you?" required>
        <label for="visitorPhone">Mobile number <small>Used to reconnect your visits</small></label>
        <input id="visitorPhone" name="phone" type="tel" maxlength="20" placeholder="Enter 8–15 digits" required>
        <label for="photos">Your photographs</label>
        <label class="picker" for="photos"><span class="picker-icon">↑</span><strong>Browse your gallery</strong><small>JPG, PNG or WEBP · 20 MB each · Up to 10 files</small><span id="fileNames" class="selected-files">No photos selected</span></label>
        <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required hidden>
        <div class="permission">
          <input type="checkbox" id="consent" name="consent" value="1" required>
          <label for="consent">I agree that these photos may be shown on the public memory wall, and I have permission to share everyone pictured.</label>
        </div>
        <button class="button" type="submit" id="submitBtn">Add to the wall <span>↗</span></button>
        <div id="uploadStatus" class="status" role="status" aria-live="polite"></div>
      </form>
    <p class="privacy-foot">Only upload images you have permission to share. Ask the host if you want a photo removed.</p></section>
    <footer class="footer"><span>MOMENTO MEMORY WALL</span><span>MADE TO BE SHARED</span></footer>
  </main>
  <script>window.PAGE_CSRF = <?= json_encode($csrf) ?>;</script>
  <script src="assets/upload.js"></script>
</body></html>
