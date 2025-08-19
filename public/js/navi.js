// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for all buttons
    document.querySelectorAll('.nav-btn, .content-nav-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (this.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Update active nav button
                    if (this.classList.contains('nav-btn')) {
                        document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                    }
                }
            }
        });
    });

    // Animate paragraphs on scroll
    const animateOnScroll = () => {
        const containers = document.querySelectorAll('.para-container');
        const windowHeight = window.innerHeight;
        
        containers.forEach(container => {
            const containerTop = container.getBoundingClientRect().top;
            if (containerTop < windowHeight - 100) {
                container.classList.add('visible');
                container.style.transitionDelay = `${Math.random() * 0.3}s`; // Random delay for staggered effect
            }
        });
    };

    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Run once on load

    // Navbar background change on scroll
    const nav = document.querySelector('.nav');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            nav.style.background = 'rgba(0, 0, 0, 0.9)';
            nav.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.2)';
        } else {
            nav.style.background = 'rgba(0, 0, 0, 0.7)';
            nav.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
        }
    });

    // Toggle mobile navigation
    const navToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });

    // Back to top button visibility
    const backToTop = document.querySelector('.back-to-top');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.style.opacity = '1';
            backToTop.style.transform = 'translateY(0)';
            backToTop.style.transition = 'all 0.5s ease';
        } else {
            backToTop.style.opacity = '0';
            backToTop.style.transform = 'translateY(20px)';
        }
    });

    // Button hover ripple effect
    const buttons = document.querySelectorAll('.nav-btn, .content-nav-btn, .back-to-top');
    buttons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const ripple = document.createElement('span');
            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            ripple.classList.add('ripple');

            btn.appendChild(ripple);

            ripple.addEventListener('animationend', () => {
                ripple.remove();
            });
        });
    });

    // Add IonIcons if not already loaded
    if (!window.Ionic) {
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js';
        script.type = 'module';
        document.body.appendChild(script);
    }
});