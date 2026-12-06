/* Katalog & Ürün Detay Etkileşimleri (Sıfır Bağımlılık, Dokunmatik Uyumlu) */
(function () {
    'use strict';

    // Mobil üst menü çekmecesi
    const mobileMenuBtn = document.querySelector('[data-mobile-menu-toggle]');
    const mobileNavDrawer = document.querySelector('[data-mobile-nav-drawer]');

    if (mobileMenuBtn && mobileNavDrawer) {
        mobileMenuBtn.addEventListener('click', function () {
            const isOpen = mobileNavDrawer.classList.toggle('is-open');
            mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Mobil filtre çekmecesi
    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filterControls = document.querySelector('[data-filter-controls]');

    if (filterToggle && filterControls) {
        filterToggle.addEventListener('click', function () {
            const isOpen = filterControls.classList.toggle('is-open');
            filterToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Toast bildirimi
    let toastTimer = null;
    function showToast(message) {
        let toast = document.querySelector('[data-site-toast]');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'site-toast';
            toast.setAttribute('data-site-toast', '');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 2200);
    }

    // Ürün kodu kopyalama
    const copyBtn = document.querySelector('[data-copy-code]');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const code = copyBtn.getAttribute('data-copy-code') || '';
            if (navigator.clipboard && code) {
                navigator.clipboard.writeText(code).then(function () {
                    showToast('Ürün kodu kopyalandı: ' + code);
                });
            } else {
                showToast('Ürün kodu: ' + code);
            }
        });
    }

    // Ürün galerisi & Lightbox fotoğraf büyütme (dokunmatik kaydırma destekli)
    const mainImg = document.querySelector('[data-gallery-main]');
    const stage = document.querySelector('[data-gallery-stage]');
    const thumbButtons = Array.from(document.querySelectorAll('[data-gallery-thumb]'));
    const lightbox = document.querySelector('[data-lightbox]');
    const lightboxImg = document.querySelector('[data-lightbox-img]');
    const lightboxCounter = document.querySelector('[data-lightbox-counter]');
    const lightboxClose = document.querySelector('[data-lightbox-close]');
    const lightboxPrev = document.querySelector('[data-lightbox-prev]');
    const lightboxNext = document.querySelector('[data-lightbox-next]');

    if (mainImg && thumbButtons.length > 0) {
        let currentIndex = 0;

        function setActivePhoto(index) {
            if (index < 0) {
                index = thumbButtons.length - 1;
            }
            if (index >= thumbButtons.length) {
                index = 0;
            }
            currentIndex = index;

            const activeBtn = thumbButtons[currentIndex];
            const src = activeBtn.getAttribute('data-src');
            const alt = activeBtn.getAttribute('data-alt') || '';

            if (src) {
                mainImg.src = src;
                mainImg.alt = alt;
                if (lightboxImg) {
                    lightboxImg.src = src;
                    lightboxImg.alt = alt;
                    lightboxImg.classList.remove('is-zoomed');
                }
            }

            thumbButtons.forEach(function (btn, idx) {
                btn.classList.toggle('is-active', idx === currentIndex);
            });

            if (lightboxCounter) {
                lightboxCounter.textContent = (currentIndex + 1) + ' / ' + thumbButtons.length;
            }
        }

        thumbButtons.forEach(function (btn, idx) {
            btn.addEventListener('click', function () {
                setActivePhoto(idx);
            });
        });

        function openLightbox() {
            if (!lightbox || !lightboxImg) {
                return;
            }
            setActivePhoto(currentIndex);
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            if (!lightbox) {
                return;
            }
            lightbox.classList.remove('is-open');
            if (lightboxImg) {
                lightboxImg.classList.remove('is-zoomed');
            }
            document.body.style.overflow = '';
        }

        if (stage) {
            stage.addEventListener('click', openLightbox);
        }

        if (lightboxImg) {
            lightboxImg.addEventListener('click', function (event) {
                event.stopPropagation();
                lightboxImg.classList.toggle('is-zoomed');
            });

            // Dokunmatik sağa/sola kaydırma (swipe) ile fotoğraf değiştirme
            let touchStartX = 0;
            lightboxImg.addEventListener('touchstart', function (event) {
                if (event.touches.length === 1) {
                    touchStartX = event.touches[0].clientX;
                }
            }, { passive: true });

            lightboxImg.addEventListener('touchend', function (event) {
                if (thumbButtons.length <= 1 || lightboxImg.classList.contains('is-zoomed')) {
                    return;
                }
                const endX = event.changedTouches[0].clientX;
                const deltaX = endX - touchStartX;
                if (Math.abs(deltaX) > 45) {
                    setActivePhoto(deltaX < 0 ? currentIndex + 1 : currentIndex - 1);
                }
            }, { passive: true });
        }

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }

        if (lightbox) {
            lightbox.addEventListener('click', function (event) {
                if (event.target === lightbox) {
                    closeLightbox();
                }
            });
        }

        if (lightboxPrev) {
            lightboxPrev.addEventListener('click', function (event) {
                event.stopPropagation();
                setActivePhoto(currentIndex - 1);
            });
        }

        if (lightboxNext) {
            lightboxNext.addEventListener('click', function (event) {
                event.stopPropagation();
                setActivePhoto(currentIndex + 1);
            });
        }

        document.addEventListener('keydown', function (event) {
            if (!lightbox || !lightbox.classList.contains('is-open')) {
                return;
            }
            if (event.key === 'Escape') {
                closeLightbox();
            } else if (event.key === 'ArrowLeft') {
                setActivePhoto(currentIndex - 1);
            } else if (event.key === 'ArrowRight') {
                setActivePhoto(currentIndex + 1);
            }
        });
    }
})();
