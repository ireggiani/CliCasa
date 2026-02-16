/**
 * Simple Video Lightbox Utility
 */
document.addEventListener('DOMContentLoaded', () => {
    const lightbox = document.getElementById('video-lightbox');
    const iframe = lightbox ? lightbox.querySelector('.c-lightbox__iframe') : null;
    const closeBtn = lightbox ? lightbox.querySelector('.c-lightbox__close') : null;
    const triggers = document.querySelectorAll('.js-video-lightbox');

    if (!lightbox || !iframe || !closeBtn) return;

    /**
     * Convert standard YouTube/Vimeo URLs to Embed URLs
     */
    const getEmbedUrl = (url) => {
        let videoId = '';
        if (url.includes('youtube.com') || url.includes('youtu.be')) {
            videoId = url.includes('v=') ? url.split('v=')[1].split('&')[0] : url.split('/').pop();
            return `https://www.youtube.com/embed/${videoId}?autoplay=1`;
        }
        if (url.includes('vimeo.com')) {
            videoId = url.split('/').pop();
            return `https://player.vimeo.com/video/${videoId}?autoplay=1`;
        }
        return url;
    };

    const openLightbox = (e) => {
        e.preventDefault();
        const url = e.currentTarget.getAttribute('data-video-url') || e.currentTarget.href;
        if (!url) return;

        iframe.src = getEmbedUrl(url);
        lightbox.classList.add('c-lightbox--active');
        document.body.style.overflow = 'hidden'; // Prevent scroll
    };

    const closeLightbox = () => {
        lightbox.classList.remove('c-lightbox--active');
        iframe.src = ''; // Stop video playback
        document.body.style.overflow = '';
    };

    triggers.forEach(trigger => trigger.addEventListener('click', openLightbox));
    closeBtn.addEventListener('click', closeLightbox);
    
    // Close on overlay click
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    // Close on ESC key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('c-lightbox--active')) {
            closeLightbox();
        }
    });
});
