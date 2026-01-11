import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

window.konsultasiPaket = function (paket) {
    const pesan = `Halo StudioProjectID, saya tertarik dengan paket ${paket}. Bisa kita diskusikan lebih lanjut?`;

    window.open(
        'https://wa.me/6285960296108?text=' + encodeURIComponent(pesan),
        '_blank'
    );
};

window.openLightbox = function (src) {
    const lightbox = document.getElementById('lightbox');
    const img = document.getElementById('lightboxImage');

    img.src = src;
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
};

window.closeLightbox = function () {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
};

// Close dengan ESC
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

window.slideNext = function () {
    const slider = document.getElementById('gallerySlider');
    if (!slider) return;

    slider.scrollBy({
        left: 320,
        behavior: 'smooth'
    });
};

window.slidePrev = function () {
    const slider = document.getElementById('gallerySlider');
    if (!slider) return;

    slider.scrollBy({
        left: -320,
        behavior: 'smooth'
    });
};

let testimonialIndex = 0;
let testimonialInterval = null;

function showTestimonial(index) {
    const slider = document.getElementById('testimonialSlider');
    if (!slider) return;

    const total = slider.children.length;
    if (total === 0) return;

    testimonialIndex = (index + total) % total;
    slider.style.transform = `translateX(-${testimonialIndex * 100}%)`;
}

window.nextTestimonial = function () {
    showTestimonial(testimonialIndex + 1);
    resetTestimonialAuto();
};

window.prevTestimonial = function () {
    showTestimonial(testimonialIndex - 1);
    resetTestimonialAuto();
};

function startTestimonialAuto() {
    testimonialInterval = setInterval(() => {
        showTestimonial(testimonialIndex + 1);
    }, 5000); // 5 detik
}

function resetTestimonialAuto() {
    clearInterval(testimonialInterval);
    startTestimonialAuto();
}

document.addEventListener('DOMContentLoaded', function () {
    startTestimonialAuto();
});

