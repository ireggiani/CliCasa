/**
 * Interactive Steps Tabs Logic
 */
document.addEventListener('DOMContentLoaded', () => {
    const navItems = document.querySelectorAll('.js-step-trigger');
    const images = document.querySelectorAll('.js-step-image');

    if (navItems.length === 0) return;

    navItems.forEach(item => {
        item.addEventListener('click', () => {
            const parentItem = item.closest('.js-step-item');
            const allItems = document.querySelectorAll('.js-step-item');

            // Update States
            allItems.forEach(el => {
                el.classList.remove('is-active');
                el.querySelector('.js-step-trigger').setAttribute('aria-selected', 'false');
            });

            parentItem.classList.add('is-active');
            item.setAttribute('aria-selected', 'true');
        });
    });
});
