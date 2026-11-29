const stage = document.getElementById('stage');
const caption = document.getElementById('caption');
let photos = [], currentIndex = -1, currentPhotoId = null;
const DISPLAY_MS = 5000, POLL_MS = 3000;
function showPhoto(index) {
  if (!photos.length) {
    stage.innerHTML = '<div class="wall-empty"><span>✳</span><h1>Every picture holds a moment.</h1><p>Shared photos will appear here.</p></div>';
    caption.textContent = 'A COLLECTION OF SHARED MOMENTS'; currentPhotoId = null; currentIndex = -1; return;
  }
  currentIndex = ((index % photos.length) + photos.length) % photos.length;
  const photo = photos[currentIndex]; currentPhotoId = photo.id;
  const img = document.createElement('img'); img.className = 'wall-photo'; img.src = photo.src;
  img.alt = 'Shared by ' + photo.visitor; img.onload = () => img.classList.add('visible');
  stage.replaceChildren(img); caption.textContent = 'A MOMENT SHARED BY ' + photo.visitor.toUpperCase();
}
function nextPhoto() { if (photos.length) showPhoto(currentIndex + 1); }
async function refreshPhotos() {
  try {
    const response = await fetch('api/slideshow.php', {cache:'no-store'});
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error(result.message || 'Unable to refresh slideshow');
    const oldId = currentPhotoId; photos = result.photos;
    if (!photos.length) { showPhoto(-1); return; }
    const preserved = photos.findIndex(item => item.id === oldId);
    if (preserved >= 0) currentIndex = preserved;
    else if (oldId === null) showPhoto(0);
    else showPhoto(Math.min(Math.max(currentIndex, 0), photos.length - 1));
  } catch (error) { console.error('Slideshow refresh failed:', error); }
}
async function start() { await refreshPhotos(); setInterval(nextPhoto, DISPLAY_MS); setInterval(refreshPhotos, POLL_MS); }
start();
