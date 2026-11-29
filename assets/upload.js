const form = document.getElementById('uploadForm');
const fileInput = document.getElementById('photos');
const fileNames = document.getElementById('fileNames');
const statusBox = document.getElementById('uploadStatus');
const submitBtn = document.getElementById('submitBtn');

fileInput.addEventListener('change', () => {
  const files = [...fileInput.files];
  fileNames.textContent = files.length ? files.map(f => f.name).join(', ') : 'No photos selected';
});

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  statusBox.className = 'status';
  const selected = [...fileInput.files];
  if (!selected.length) { statusBox.textContent = 'Choose at least one photo.'; statusBox.classList.add('error'); return; }
  if (selected.length > 10) { statusBox.textContent = 'Choose no more than 10 photos at once.'; statusBox.classList.add('error'); return; }
  const allowed = ['image/jpeg', 'image/png', 'image/webp'];
  if (selected.some(f => !allowed.includes(f.type) || f.size > 20 * 1024 * 1024)) {
    statusBox.textContent = 'Use JPG, PNG or WEBP files, each no larger than 20 MB.';
    statusBox.classList.add('error'); return;
  }
  submitBtn.disabled = true; submitBtn.textContent = 'Uploading…';
  try {
    const response = await fetch('upload.php', { method: 'POST', body: new FormData(form), headers: {'X-CSRF-Token': window.PAGE_CSRF} });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error(result.message || 'Upload failed.');
    statusBox.textContent = `${result.message} (${result.uploaded} photo(s))`;
    statusBox.classList.add('success'); form.reset(); fileNames.textContent = 'No photos selected';
  } catch (error) {
    statusBox.textContent = error.message || 'Something went wrong. Please try again.';
    statusBox.classList.add('error');
  } finally {
    submitBtn.disabled = false; submitBtn.innerHTML = 'Add to the wall <span>→</span>';
  }
});
