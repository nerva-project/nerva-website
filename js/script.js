/* ═══════════════════════════════════════════════
   NERVA — Modern Website JavaScript
   Vanilla JS, no jQuery dependency
   ═══════════════════════════════════════════════ */
(function() {
    'use strict';

    /* ─── Navbar scroll effect ─── */
    const nav = document.getElementById('nav');
    let ticking = false;
    
    function updateNav() {
        if (window.scrollY > 40) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
        ticking = false;
    }
    
    window.addEventListener('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(updateNav);
            ticking = true;
        }
    }, { passive: true });
    
    updateNav();

    /* ─── Mobile menu toggle ─── */
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function() {
            navToggle.classList.toggle('open');
            navLinks.classList.toggle('open');
        });
        
        // Close menu when a link is clicked
        navLinks.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                navToggle.classList.remove('open');
                navLinks.classList.remove('open');
            });
        });
    }

    /* ─── Theme toggle (dark/light) ─── */
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    
    // Load saved theme or default to dark
    const savedTheme = localStorage.getItem('nerva-theme') || 'dark';
    html.setAttribute('data-theme', savedTheme);
    
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('nerva-theme', next);
        });
    }

    /* ─── Scroll reveal animation (Intersection Observer) ─── */
    const revealElements = document.querySelectorAll('.reveal');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        revealElements.forEach(function(el) {
            observer.observe(el);
        });
    } else {
        // Fallback: show all
        revealElements.forEach(function(el) {
            el.classList.add('in');
        });
    }

    /* ─── Animated counters for hero stats ─── */
    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target)) return;
        
        const duration = 2000;
        const start = performance.now();
        const startVal = 0;
        
        function update(now) {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(startVal + (target - startVal) * eased);
            
            // Format with commas
            el.textContent = current.toLocaleString('en-US');
            
            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = target.toLocaleString('en-US');
            }
        }
        
        requestAnimationFrame(update);
    }
    
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(function(el) {
            counterObserver.observe(el);
        });
    } else {
        // Fallback
        counters.forEach(function(el) {
            const target = parseInt(el.getAttribute('data-count'), 10);
            if (!isNaN(target)) el.textContent = target.toLocaleString('en-US');
        });
    }

    /* ─── Active nav link highlight on scroll ─── */
    const sections = document.querySelectorAll('section[id], header[id]');
    const navItems = document.querySelectorAll('.nav-links a[href^="#"]');
    
    if (sections.length > 0 && navItems.length > 0 && 'IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    navItems.forEach(function(item) {
                        const href = item.getAttribute('href');
                        if (href === '#' + id) {
                            item.style.color = 'var(--accent)';
                        } else if (href && href.startsWith('#')) {
                            item.style.color = '';
                        }
                    });
                }
            });
        }, { rootMargin: '-30% 0px -60% 0px' });
        
        sections.forEach(function(s) { sectionObserver.observe(s); });
    }

})();
