/**
 * Scroll Spy Logic for Landing Page Navigation
 */
document.addEventListener('DOMContentLoaded', function () {
  const sections = document.querySelectorAll('section[id]');
  const menuLinks = document.querySelectorAll('.c-header__menu a');
  const header = document.querySelector('.c-header');

  if (!sections.length || !menuLinks.length) return;

  // Sticky Header Toggle
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  });

  // Identify Anchors to prevent multiple WP-forced highlights
  menuLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href.startsWith('#') || href.startsWith('/#')) {
      link.parentElement.classList.add('menu-item--anchor');
    }
  });

  const observerOptions = {
    root: null,
    rootMargin: '-10% 0px -80% 0px', // Trigger when section is near the top
    threshold: 0
  };

  const observerCallback = (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        
        menuLinks.forEach(link => {
          link.classList.remove('is-active');
          if (link.getAttribute('href') === '#' + id || link.getAttribute('href').endsWith('/#' + id)) {
            link.classList.add('is-active');
          }
        });
      }
    });
  };

  const observer = new IntersectionObserver(observerCallback, observerOptions);
  sections.forEach(section => observer.observe(section));

  // Smooth Scroll for anchor links
  menuLinks.forEach(link => {
    link.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      const isAnchor = href.startsWith('#') || href.startsWith('/#');

      if (isAnchor) {
        const targetId = href.startsWith('#') ? href.substring(1) : href.substring(2);
        const targetElement = document.getElementById(targetId);

        if (targetElement) {
          e.preventDefault();
          window.scrollTo({
            top: targetElement.offsetTop - 80, // Offset for sticky header
            behavior: 'smooth'
          });
          
          // Update URL without reload if desired
          history.pushState(null, null, href);
        }
      }
    });
  });
});
