/**
 * Mobile Menu Toggle Logic
 */
document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.js-mobile-menu-toggle');
  const closeBtn = document.querySelector('.js-mobile-menu-close');
  const nav = document.querySelector('.js-mobile-nav');
  const overlay = document.querySelector('.js-mobile-nav-overlay');
  const menuLinks = document.querySelectorAll('.c-mobile-nav__menu-list a');

  if (!toggle || !nav) return;

  const openMenu = () => {
    nav.classList.add('is-open');
    document.body.style.overflow = 'hidden'; // Prevent scroll
  };

  const closeMenu = () => {
    nav.classList.remove('is-open');
    document.body.style.overflow = ''; // Restore scroll
  };

  toggle.addEventListener('click', openMenu);
  closeBtn.addEventListener('click', closeMenu);
  overlay.addEventListener('click', closeMenu);

  // Close menu when a link is clicked (important for anchors)
  menuLinks.forEach(link => {
    link.addEventListener('click', closeMenu);
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) {
      closeMenu();
    }
  });
});
