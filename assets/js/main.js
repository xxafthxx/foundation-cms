const menuBtn = document.getElementById('menuBtn');
const mainNav = document.getElementById('mainNav');

if (menuBtn && mainNav) {
  menuBtn.addEventListener('click', () => {
    const isOpen = mainNav.classList.toggle('is-open');
    menuBtn.setAttribute('aria-expanded', String(isOpen));
    menuBtn.textContent = isOpen ? '×' : '☰';
  });

  mainNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      mainNav.classList.remove('is-open');
      menuBtn.setAttribute('aria-expanded', 'false');
      menuBtn.textContent = '☰';
    });
  });
}


document.querySelectorAll('.newsletter button, .contact-form button').forEach((button) => {
  button.addEventListener('click', () => {
    const form = button.closest('form');
    if (!form) return;
    form.classList.add('form-touched');
    button.textContent = button.closest('.contact-form') ? 'Съобщението е подготвено' : 'OK';
  });
});
