// Shivalays Premium - Animated & Colorful UI Logic

document.addEventListener('DOMContentLoaded', function() {
    const header = document.getElementById('main-header');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const closeMobileMenu = document.getElementById('close-mobile-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    const cartCount = document.querySelector('.cart-count');

    // 1. Better Sticky Header with Scroll direction
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const currentScroll = window.scrollY;
        
        if (currentScroll > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }

        // Hide header on scroll down, show on scroll up
        if (currentScroll > lastScroll && currentScroll > 200) {
            header.style.transform = 'translateY(-100%)';
        } else {
            header.style.transform = 'translateY(0)';
        }
        lastScroll = currentScroll;
    });

    // 2. Scroll Reveal Animations
    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.15 });

    revealElements.forEach(el => revealObserver.observe(el));

    // 3. Smooth Mobile Menu
    function openMobileMenu() {
        mobileMenu.classList.remove('hidden');
        setTimeout(() => {
            mobileMenu.style.opacity = '1';
            mobileMenu.querySelectorAll('a').forEach((link, i) => {
                link.style.transitionDelay = `${i * 0.1}s`;
                link.style.transform = 'translateY(0)';
                link.style.opacity = '1';
            });
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeMobileMenuFunc() {
        mobileMenu.style.opacity = '0';
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.style.transform = 'translateY(20px)';
            link.style.opacity = '0';
        });
        setTimeout(() => {
            mobileMenu.classList.add('hidden');
        }, 400);
        document.body.style.overflow = '';
    }

    if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openMobileMenu);
    if (closeMobileMenu) closeMobileMenu.addEventListener('click', closeMobileMenuFunc);

    // 4. Vibrant Cart Animation
    let count = 0;
    const addBtns = document.querySelectorAll('.add-to-cart-btn');
    
    addBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            count++;
            if (cartCount) {
                cartCount.textContent = count;
                cartCount.parentElement.classList.add('animate-bounce');
                setTimeout(() => cartCount.parentElement.classList.remove('animate-bounce'), 1000);
            }

            // Create colorful floating effect
            const rect = this.getBoundingClientRect();
            const particles = 5;
            for(let i=0; i<particles; i++) {
                createParticle(rect.left + rect.width/2, rect.top);
            }
        });
    });

    function createParticle(x, y) {
        const p = document.createElement('div');
        p.className = 'fixed pointer-events-none z-[9999]';
        p.style.left = x + 'px';
        p.style.top = y + 'px';
        p.style.width = '10px';
        p.style.height = '10px';
        p.style.borderRadius = '50%';
        p.style.background = `hsl(${Math.random() * 360}, 100%, 50%)`;
        document.body.appendChild(p);

        const destX = x + (Math.random() - 0.5) * 200;
        const destY = y - 200 - Math.random() * 100;

        p.animate([
            { transform: 'translate(0, 0) scale(1)', opacity: 1 },
            { transform: `translate(${destX - x}px, ${destY - y}px) scale(0)`, opacity: 0 }
        ], {
            duration: 1000,
            easing: 'cubic-bezier(0, .9, .57, 1)'
        }).onfinish = () => p.remove();
    }
});
