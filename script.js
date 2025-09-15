// UX صغير: إظهار اسم الملف المختار
document.getElementById('file').addEventListener('change', function(e){
  const file = e.target.files[0];
  if(!file) return;
  const label = document.querySelector('.file-input');
  label.textContent = file.name + " — حجم: " + Math.round(file.size/1024) + " KB";
});
