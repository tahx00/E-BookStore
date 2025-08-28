const buyBtn = document.getElementById('buyBtn');
const banner = document.querySelector('.banner');

buyBtn.addEventListener('click', () => {
  banner.style.display = 'block';
  setTimeout(() => {
    banner.style.display = 'none';
  }, 3000); // banner will be displayed for 3 seconds
});