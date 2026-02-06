/**
 * script.js - Полная логика сайта radon-buzz.fit
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Инициализация иконок Lucide
    lucide.createIcons();

    // 2. Мобильное меню
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-menu__link');

    function toggleMenu() {
        burger.classList.toggle('burger--active');
        mobileMenu.classList.toggle('mobile-menu--active');
        document.body.classList.toggle('no-scroll'); // запрет скролла при открытом меню
    }

    if (burger) {
        burger.addEventListener('click', toggleMenu);
    }

    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (mobileMenu.classList.contains('mobile-menu--active')) {
                toggleMenu();
            }
        });
    });

    // 3. Cookie Popup (localStorage)
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieAccept = document.getElementById('cookie-accept');

    if (cookiePopup && !localStorage.getItem('radon_cookie_accepted')) {
        setTimeout(() => {
            cookiePopup.classList.add('cookie-popup--active');
        }, 2000);
    }

    if (cookieAccept) {
        cookieAccept.addEventListener('click', () => {
            localStorage.setItem('radon_cookie_accepted', 'true');
            cookiePopup.classList.remove('cookie-popup--active');
        });
    }

    // 4. Математическая капча и Форма контактов
    const form = document.getElementById('main-form');
    const captchaLabel = document.getElementById('captcha-question');
    const successMsg = document.getElementById('form-success');
    let captchaResult;

    function generateCaptcha() {
        const a = Math.floor(Math.random() * 10) + 1;
        const b = Math.floor(Math.random() * 10) + 1;
        captchaResult = a + b;
        if (captchaLabel) captchaLabel.textContent = `${a} + ${b}`;
    }

    if (form) {
        generateCaptcha();
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const captchaInput = document.getElementById('captcha').value;
            const phoneInput = document.getElementById('user-phone').value;

            // Валидация телефона (только цифры и +)
            if (!/^[0-9+]+$/.test(phoneInput)) {
                alert("Введите корректный номер телефона.");
                return;
            }

            // Проверка капчи
            if (parseInt(captchaInput) !== captchaResult) {
                alert("Ошибка капчи! Попробуйте снова.");
                generateCaptcha();
                return;
            }

            // Имитация отправки
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.textContent;
            btn.textContent = "Отправка...";
            btn.disabled = true;

            setTimeout(() => {
                successMsg.classList.add('form-success--active');
                form.reset();
                setTimeout(() => {
                    successMsg.classList.remove('form-success--active');
                    btn.textContent = originalText;
                    btn.disabled = false;
                    generateCaptcha();
                }, 4000);
            }, 1500);
        });
    }

    // 5. Анимация появления при скролле (Intersection Observer)
    const revealElements = document.querySelectorAll('.strategy-card, .insight-card, .blog-card, .expertise__info, .accordion__item');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = "1";
                entry.target.style.transform = "translateY(0)";
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach(el => {
        el.style.opacity = "0";
        el.style.transform = "translateY(30px)";
        el.style.transition = "all 0.8s ease-out";
        revealObserver.observe(el);
    });

    // 6. Плавный скролл для якорей
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // 7. Слайдер инсайтов (простой контроль)
    const slider = document.getElementById('insights-slider');
    const nextBtn = document.getElementById('insight-next');
    const prevBtn = document.getElementById('insight-prev');

    if (slider && nextBtn && prevBtn) {
        nextBtn.addEventListener('click', () => slider.scrollLeft += 400);
        prevBtn.addEventListener('click', () => slider.scrollLeft -= 400);
    }
    
    // 8. Аккордеон экспертизы
    const accordionItems = document.querySelectorAll('.accordion__item');
    accordionItems.forEach(item => {
        item.querySelector('.accordion__header').addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            accordionItems.forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });
});

/** * Stage 0: Background Animation Canvas (частицы)
 * Оставляем выносным блоком для производительности
 */
(function() {
    const canvas = document.getElementById('bg-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let particles = [];
    
    function init() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    
    class Particle {
        constructor() { this.reset(); }
        reset() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 2 + 0.5;
            this.speedX = Math.random() * 0.4 - 0.2;
            this.speedY = Math.random() * 0.4 - 0.2;
            this.opacity = Math.random() * 0.3;
        }
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) this.reset();
        }
        draw() {
            ctx.fillStyle = `rgba(99, 102, 241, ${this.opacity})`;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
        }
    }
    
    for (let i = 0; i < 100; i++) particles.push(new Particle());
    
    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => { p.update(); p.draw(); });
        requestAnimationFrame(animate);
    }
    
    window.addEventListener('resize', init);
    init();
    animate();
})();