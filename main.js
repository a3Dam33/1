const navLinks = document.querySelectorAll('header nav a');

function setActiveLink() {
  const fromTop = window.scrollY + 120;
  navLinks.forEach(link => {
    const section = document.querySelector(link.hash);
    if (!section) return;
    const top = section.offsetTop;
    const height = section.offsetHeight;
    if (fromTop >= top && fromTop < top + height) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });
}

window.addEventListener('scroll', setActiveLink);
setActiveLink();
