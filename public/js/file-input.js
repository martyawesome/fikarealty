const actualBtn = document.getElementById('profile_photo');
const fileChosen = document.getElementById('file-chosen');

actualBtn.addEventListener('change', function() {
  // Check if a file was actually selected
  if (this.files && this.files.length > 0) {
    fileChosen.textContent = this.files[0].name;
  } else {
    fileChosen.textContent = 'No file chosen';
  }
});