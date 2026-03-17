/**
 * Abstrengin Gallery Frontend JS — Lightbox with keyboard/touch navigation.
 */
(function () {
    'use strict';

    var overlay, imgEl, prevBtn, nextBtn, closeBtn, counterEl;
    var images = [];
    var currentIndex = 0;

    function buildLightbox() {
        if (document.getElementById('abstrengin-lightbox')) {
            return;
        }

        overlay = document.createElement('div');
        overlay.id = 'abstrengin-lightbox';
        overlay.className = 'abstrengin-lightbox-overlay';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-label', 'Image lightbox');

        overlay.innerHTML =
            '<button class="abstrengin-lightbox-close" aria-label="Close">&times;</button>' +
            '<button class="abstrengin-lightbox-prev" aria-label="Previous">&#8249;</button>' +
            '<button class="abstrengin-lightbox-next" aria-label="Next">&#8250;</button>' +
            '<img src="" alt="" />' +
            '<div class="abstrengin-lightbox-counter"></div>';

        document.body.appendChild(overlay);

        imgEl = overlay.querySelector('img');
        closeBtn = overlay.querySelector('.abstrengin-lightbox-close');
        prevBtn = overlay.querySelector('.abstrengin-lightbox-prev');
        nextBtn = overlay.querySelector('.abstrengin-lightbox-next');
        counterEl = overlay.querySelector('.abstrengin-lightbox-counter');

        closeBtn.addEventListener('click', closeLightbox);
        prevBtn.addEventListener('click', function () {
            navigate(-1);
        });
        nextBtn.addEventListener('click', function () {
            navigate(1);
        });

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (!overlay.classList.contains('active')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') navigate(-1);
            if (e.key === 'ArrowRight') navigate(1);
        });

        // Touch swipe support.
        var touchStartX = 0;
        overlay.addEventListener(
            'touchstart',
            function (e) {
                touchStartX = e.changedTouches[0].screenX;
            },
            { passive: true }
        );
        overlay.addEventListener(
            'touchend',
            function (e) {
                var diff = e.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) > 50) {
                    navigate(diff > 0 ? -1 : 1);
                }
            },
            { passive: true }
        );
    }

    function openLightbox(galleryImages, index) {
        buildLightbox();
        images = galleryImages;
        currentIndex = index;
        showImage();
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    function navigate(dir) {
        currentIndex =
            (currentIndex + dir + images.length) % images.length;
        showImage();
    }

    function showImage() {
        imgEl.src = images[currentIndex].full;
        imgEl.alt = images[currentIndex].alt || '';
        counterEl.textContent =
            currentIndex + 1 + ' / ' + images.length;
    }

    // Initialize galleries.
    document.addEventListener('DOMContentLoaded', function () {
        var galleries = document.querySelectorAll('.abstrengin-gallery');

        galleries.forEach(function (gallery) {
            var items = gallery.querySelectorAll('.abstrengin-gallery-item');
            var galleryImages = [];

            items.forEach(function (item, i) {
                var full = item.getAttribute('data-full');
                var alt = item.querySelector('img')
                    ? item.querySelector('img').alt
                    : '';
                galleryImages.push({ full: full, alt: alt });

                item.addEventListener('click', function () {
                    openLightbox(galleryImages, i);
                });
            });
        });
    });
})();
