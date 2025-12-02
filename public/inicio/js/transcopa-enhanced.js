/* TransCopacabana - JavaScript Mejorado */

// Configuración global
const TransCopacabana = {
    init: function() {
        this.setupPreloader();
        this.setupNavbar();
        this.setupScrollAnimations();
        this.setupCounters();
        this.setupSmoothScroll();
        this.setupParallax();
        this.setupPerformanceOptimizations();
    },

    // Preloader
    setupPreloader: function() {
        window.addEventListener('load', function() {
            const preloader = document.querySelector('.preloader');
            if (preloader) {
                setTimeout(() => {
                    preloader.classList.add('hidden');
                    setTimeout(() => {
                        preloader.remove();
                    }, 500);
                }, 1000);
            }
        });
    },

    // Navbar effects
    setupNavbar: function() {
        const navbar = document.querySelector('.main-nav');
        let scrollTimeout;

        const handleScroll = () => {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }, 10);
        };

        window.addEventListener('scroll', handleScroll, { passive: true });
    },

    // Scroll animations con Intersection Observer optimizado
    setupScrollAnimations: function() {
        const animateElements = document.querySelectorAll('.animate-on-scroll');

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                        observer.unobserve(entry.target); // Optimización: dejar de observar una vez animado
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            animateElements.forEach((el) => {
                observer.observe(el);
            });
        } else {
            // Fallback para navegadores sin Intersection Observer
            animateElements.forEach(el => el.classList.add('animated'));
        }
    },

    // Counter animation optimizada
    setupCounters: function() {
        const counters = document.querySelectorAll('.stat-number');

        const countUp = (element) => {
            const target = parseInt(element.getAttribute('data-count'));
            const increment = target / 100; // Reducido para mejor performance
            let current = 0;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toLocaleString();
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current).toLocaleString();
                }
            }, 20); // Aumentado el intervalo para mejor performance
        };

        if ('IntersectionObserver' in window) {
            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        countUp(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            counters.forEach((counter) => {
                counterObserver.observe(counter);
            });
        }
    },

    // Smooth scrolling mejorado
    setupSmoothScroll: function() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const target = document.querySelector(targetId);

                if (target) {
                    const offsetTop = target.offsetTop - 80; // Compensar navbar

                    if ('scrollBehavior' in document.documentElement.style) {
                        window.scrollTo({
                            top: offsetTop,
                            behavior: 'smooth'
                        });
                    } else {
                        // Fallback para navegadores sin smooth scroll
                        window.scrollTo(0, offsetTop);
                    }
                }
            });
        });
    },

    // Efectos parallax ligeros
    setupParallax: function() {
        const parallaxElements = document.querySelectorAll('.hero-section');

        if (window.innerWidth > 768 && 'requestAnimationFrame' in window) {
            let ticking = false;

            const updateParallax = () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.5;

                parallaxElements.forEach(element => {
                    element.style.transform = `translateY(${rate}px)`;
                });

                ticking = false;
            };

            const requestTick = () => {
                if (!ticking) {
                    requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            };

            window.addEventListener('scroll', requestTick, { passive: true });
        }
    },

    // Optimizaciones de performance
    setupPerformanceOptimizations: function() {
        // Lazy loading para imágenes
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Preload critical resources
        const criticalResources = [
            'inicio/images/logo.png',
            'inicio/images/phones/phone-2.png'
        ];

        criticalResources.forEach(resource => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.href = resource;
            link.as = 'image';
            document.head.appendChild(link);
        });
    }
};

// Modal functionality
const ModalManager = {
    init: function() {
        this.setupEventListeners();
    },

    openLoginModal: function() {
        const modal = document.getElementById('loginModal');
        if (modal) {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';

            // Focus en el primer input
            setTimeout(() => {
                const firstInput = modal.querySelector('input[type="email"]');
                if (firstInput) firstInput.focus();
            }, 100);
        }
    },

    closeLoginModal: function() {
        const modal = document.getElementById('loginModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    },

    toggleModalPassword: function() {
        const passwordField = document.getElementById('modalPassword');
        const toggleIcon = document.getElementById('modalToggleIcon');

        if (passwordField && toggleIcon) {
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    },

    setupEventListeners: function() {
        // Click fuera del modal
        window.addEventListener('click', (event) => {
            const modal = document.getElementById('loginModal');
            if (event.target === modal) {
                this.closeLoginModal();
            }
        });

        // Tecla Escape
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                this.closeLoginModal();
            }
        });
    }
};

// Logout functionality
function logoutUser() {
    if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = window.logoutRoute || '/logout';

        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = window.csrfToken || '';

        form.appendChild(token);
        document.body.appendChild(form);
        form.submit();
    }
}

// Funciones globales para compatibilidad
function openLoginModal() {
    ModalManager.openLoginModal();
}

function closeLoginModal() {
    ModalManager.closeLoginModal();
}

function toggleModalPassword() {
    ModalManager.toggleModalPassword();
}

// Inicialización cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    TransCopacabana.init();
    ModalManager.init();

    // Performance monitoring
    if ('performance' in window) {
        window.addEventListener('load', () => {
            const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
            console.log(`Página cargada en ${loadTime}ms`);
        });
    }
});

// Manejo de errores globales
window.addEventListener('error', function(e) {
    console.error('Error de JavaScript:', e.error);
});

// Export para uso en otros scripts
window.TransCopacabana = TransCopacabana;
window.ModalManager = ModalManager;
