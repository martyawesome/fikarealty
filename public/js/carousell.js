// resources/js/coverflow.js
document.addEventListener('DOMContentLoaded', () => {
    const stage = document.querySelector('.coverflow-stage');
    if (!stage) return;

    const items = Array.from(document.querySelectorAll('.coverflow-item'));
    const dotsContainer = document.getElementById('dotsContainer');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const playPauseBtn = document.getElementById('playPauseBtn');
    const playIcon = document.getElementById('playIcon');
    const pauseIcon = document.getElementById('pauseIcon');

    let activeIndex = Math.floor(items.length / 2);
    let autoplayTimer = null;
    let isPlaying = true;

    items.forEach((_, idx) => {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (idx === activeIndex) dot.classList.add('active');
        dot.addEventListener('click', () => {
            activeIndex = idx;
            updateCoverflow();
            resetAutoplay();
        });
        dotsContainer.appendChild(dot);
    });

    const dots = Array.from(dotsContainer.children);

    function updateCoverflow() {
        items.forEach((item, i) => {
            const offset = i - activeIndex;
            const absOffset = Math.abs(offset);

            if (offset === 0) {
                item.style.transform = `translateX(0px) translateZ(120px) rotateY(0deg) scale(1.15)`;
                item.style.zIndex = '30';
                item.style.opacity = '1';
                item.style.filter = 'none';
            } else if (absOffset === 1) {
                const dir = offset > 0 ? 1 : -1;
                item.style.transform = `translateX(${dir * 170}px) translateZ(0px) rotateY(${-dir * 25}deg) scale(0.9)`;
                item.style.zIndex = '20';
                item.style.opacity = '0.85';
                item.style.filter = 'brightness(0.7)';
            } else if (absOffset === 2) {
                const dir = offset > 0 ? 1 : -1;
                item.style.transform = `translateX(${dir * 290}px) translateZ(-100px) rotateY(${-dir * 40}deg) scale(0.75)`;
                item.style.zIndex = '10';
                item.style.opacity = '0.5';
                item.style.filter = 'brightness(0.4)';
            } else {
                const dir = offset > 0 ? 1 : -1;
                item.style.transform = `translateX(${dir * 380}px) translateZ(-200px) rotateY(${-dir * 50}deg) scale(0.6)`;
                item.style.zIndex = '1';
                item.style.opacity = '0';
            }
        });

        dots.forEach((dot, idx) => {
            dot.classList.toggle('active', idx === activeIndex);
        });
    }

    function nextSlide() {
        activeIndex = (activeIndex + 1) % items.length;
        updateCoverflow();
    }

    function prevSlide() {
        activeIndex = (activeIndex - 1 + items.length) % items.length;
        updateCoverflow();
    }

    function startAutoplay() {
        if (!autoplayTimer) {
            autoplayTimer = setInterval(nextSlide, 3500);
        }
        isPlaying = true;
        playIcon.classList.add('hidden');
        pauseIcon.classList.remove('hidden');
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
        isPlaying = false;
        playIcon.classList.remove('hidden');
        pauseIcon.classList.add('hidden');
    }

    function resetAutoplay() {
        if (isPlaying) {
            stopAutoplay();
            startAutoplay();
        }
    }

    items.forEach((item, idx) => {
        item.addEventListener('click', () => {
            if (activeIndex !== idx) {
                activeIndex = idx;
                updateCoverflow();
                resetAutoplay();
            }
        });
    });

    nextBtn.addEventListener('click', () => { nextSlide(); resetAutoplay(); });
    prevBtn.addEventListener('click', () => { prevSlide(); resetAutoplay(); });
    playPauseBtn.addEventListener('click', () => { isPlaying ? stopAutoplay() : startAutoplay(); });

    updateCoverflow();
    startAutoplay();
});