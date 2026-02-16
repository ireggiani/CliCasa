/**
 * Testimonials Slider Logic (Mobile Only)
 * Syncs Scroll Snap position with dots
 */
document.addEventListener('DOMContentLoaded', () => {
  const slider = document.querySelector('.js-testimonials-slider');
  const dots = document.querySelectorAll('.js-testimonial-dot');

  if (!slider || dots.length === 0) return;

  const updateDots = () => {
    const slideWidth = slider.offsetWidth;
    const activeIndex = Math.round(slider.scrollLeft / slideWidth);

    dots.forEach((dot, index) => {
      dot.classList.toggle('is-active', index === activeIndex);
    });
  };

  // Sync dots on scroll
  slider.addEventListener('scroll', updateDots);

  // Click events for dots
  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      const slideWidth = slider.offsetWidth;
      slider.scrollTo({
        left: slideWidth * index,
        behavior: 'smooth'
      });
    });
  });

  // Initial update
  updateDots();
});
