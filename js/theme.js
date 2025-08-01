/**
 * Doçura Theme JavaScript
 * 
 * @package Doçura Theme
 * @version 1.0.0
 */

(function($) {
    'use strict';

    // Aguardar o DOM estar pronto
    $(document).ready(function() {
        
        // Header scroll effect
        $(window).scroll(function() {
            const header = $('#header');
            if ($(window).scrollTop() > 50) {
                header.addClass('scrolled');
            } else {
                header.removeClass('scrolled');
            }
        });

        // Smooth scrolling for navigation links
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $($(this).attr('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        });

        // Mobile menu toggle
        const mobileMenuBtn = $('#mobile-menu-btn');
        const navMenu = $('.nav-menu');

        mobileMenuBtn.on('click', function() {
            navMenu.toggleClass('active');
            const icon = $(this).find('i');
            if (navMenu.hasClass('active')) {
                icon.removeClass('fa-bars').addClass('fa-times');
            } else {
                icon.removeClass('fa-times').addClass('fa-bars');
            }
        });

        // Close mobile menu when clicking on a link
        $('.nav-link').on('click', function() {
            navMenu.removeClass('active');
            mobileMenuBtn.find('i').removeClass('fa-times').addClass('fa-bars');
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            if (!navMenu.is(e.target) && navMenu.has(e.target).length === 0 && 
                !mobileMenuBtn.is(e.target) && mobileMenuBtn.has(e.target).length === 0) {
                navMenu.removeClass('active');
                mobileMenuBtn.find('i').removeClass('fa-times').addClass('fa-bars');
            }
        });

        // Products Carousel
        const carouselTrack = $('#carouselTrack');
        const prevBtn = $('#prevBtn');
        const nextBtn = $('#nextBtn');
        const carouselDots = $('#carouselDots');
        const productCards = $('.product-card');

        let currentIndex = 0;
        const cardsPerView = window.innerWidth > 768 ? 3 : window.innerWidth > 480 ? 2 : 1;
        const maxIndex = Math.max(0, productCards.length - cardsPerView);

        // Generate dots
        function generateDots() {
            carouselDots.empty();
            const totalDots = maxIndex + 1;
            
            for (let i = 0; i < totalDots; i++) {
                const dot = $('<div>').addClass(`dot ${i === 0 ? 'active' : ''}`).on('click', () => goToSlide(i));
                carouselDots.append(dot);
            }
        }

        // Update carousel position
        function updateCarousel() {
            const cardWidth = 300 + 32; // card width + gap
            const translateX = -currentIndex * cardWidth;
            carouselTrack.css('transform', `translateX(${translateX}px)`);
            
            // Update dots
            carouselDots.find('.dot').removeClass('active').eq(currentIndex).addClass('active');
            
            // Update button states
            prevBtn.css('opacity', currentIndex === 0 ? '0.5' : '1');
            nextBtn.css('opacity', currentIndex === maxIndex ? '0.5' : '1');
        }

        // Go to specific slide
        function goToSlide(index) {
            currentIndex = Math.max(0, Math.min(index, maxIndex));
            updateCarousel();
        }

        // Next slide
        function nextSlide() {
            if (currentIndex < maxIndex) {
                currentIndex++;
                updateCarousel();
            }
        }

        // Previous slide
        function prevSlide() {
            if (currentIndex > 0) {
                currentIndex--;
                updateCarousel();
            }
        }

        // Event listeners
        nextBtn.on('click', nextSlide);
        prevBtn.on('click', prevSlide);

        // Initialize carousel
        generateDots();
        updateCarousel();

        // Testimonials Carousel
        const testimonialsTrack = $('#testimonialsTrack');
        const prevTestimonialBtn = $('#prevTestimonial');
        const nextTestimonialBtn = $('#nextTestimonial');
        const testimonialDots = $('#testimonialDots');
        const testimonialCards = $('.testimonial-card');

        let currentTestimonialIndex = 0;
        const testimonialsPerView = window.innerWidth > 768 ? 2 : 1;
        const maxTestimonialIndex = Math.max(0, testimonialCards.length - testimonialsPerView);

        // Generate testimonial dots
        function generateTestimonialDots() {
            testimonialDots.empty();
            const totalDots = maxTestimonialIndex + 1;
            
            for (let i = 0; i < totalDots; i++) {
                const dot = $('<div>').addClass(`testimonial-dot ${i === 0 ? 'active' : ''}`).on('click', () => goToTestimonial(i));
                testimonialDots.append(dot);
            }
        }

        // Update testimonials position
        function updateTestimonials() {
            const cardWidth = 400 + 32; // card width + gap
            const translateX = -currentTestimonialIndex * cardWidth;
            testimonialsTrack.css('transform', `translateX(${translateX}px)`);
            
            // Update dots
            testimonialDots.find('.testimonial-dot').removeClass('active').eq(currentTestimonialIndex).addClass('active');
            
            // Update button states
            prevTestimonialBtn.css('opacity', currentTestimonialIndex === 0 ? '0.5' : '1');
            nextTestimonialBtn.css('opacity', currentTestimonialIndex === maxTestimonialIndex ? '0.5' : '1');
        }

        // Go to specific testimonial
        function goToTestimonial(index) {
            currentTestimonialIndex = Math.max(0, Math.min(index, maxTestimonialIndex));
            updateTestimonials();
        }

        // Next testimonial
        function nextTestimonial() {
            if (currentTestimonialIndex < maxTestimonialIndex) {
                currentTestimonialIndex++;
                updateTestimonials();
            }
        }

        // Previous testimonial
        function prevTestimonial() {
            if (currentTestimonialIndex > 0) {
                currentTestimonialIndex--;
                updateTestimonials();
            }
        }

        // Event listeners for testimonials
        nextTestimonialBtn.on('click', nextTestimonial);
        prevTestimonialBtn.on('click', prevTestimonial);

        // Initialize testimonials carousel
        generateTestimonialDots();
        updateTestimonials();

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe all section titles
        $('.section-title').each(function() {
            observer.observe(this);
        });

        // Form submission handling
        const signupForm = $('.signup-form');

        signupForm.on('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const name = formData.get('name');
            const email = formData.get('email');
            const phone = formData.get('phone');
            const interest = formData.get('interest');
            const newsletter = formData.get('newsletter');
            
            // Simple validation
            if (!name || !email || !interest || !newsletter) {
                alert('Por favor, preencha todos os campos obrigatórios.');
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Por favor, insira um e-mail válido.');
                return;
            }
            
            // Success message (in a real application, you would send this data to a server)
            alert('Obrigado por se inscrever! Você receberá nosso conteúdo exclusivo em breve.');
            
            // Reset form
            this.reset();
        });

        // Handle window resize
        $(window).on('resize', function() {
            const newCardsPerView = window.innerWidth > 768 ? 3 : window.innerWidth > 480 ? 2 : 1;
            if (newCardsPerView !== cardsPerView) {
                location.reload(); // Simple solution for responsive carousel
            }
        });

        // Add loading animation
        $(window).on('load', function() {
            $('body').addClass('loaded');
        });

        // Parallax effect for hero section
        $(window).on('scroll', function() {
            const scrolled = $(window).scrollTop();
            const hero = $('.hero');
            const heroContent = $('.hero-content');
            
            if (hero.length) {
                heroContent.css('transform', `translateY(${scrolled * 0.5}px)`);
            }
        });

        // Animate numbers in stats
        function animateNumbers() {
            $('.stat-number').each(function() {
                const $this = $(this);
                const countTo = $this.text().replace(/[^\d]/g, '');
                
                $({ countNum: 0 }).animate({
                    countNum: countTo
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $this.text(Math.floor(this.countNum));
                    },
                    complete: function() {
                        $this.text(countTo);
                    }
                });
            });
        }

        // Trigger number animation when stats section is visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateNumbers();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        $('.about-stats').each(function() {
            statsObserver.observe(this);
        });

        // Add hover effects to cards
        $('.product-card, .ebook-card, .testimonial-card').on('mouseenter', function() {
            $(this).addClass('hover');
        }).on('mouseleave', function() {
            $(this).removeClass('hover');
        });

        // Smooth reveal animation for sections
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                }
            });
        }, { threshold: 0.1 });

        $('section').each(function() {
            revealObserver.observe(this);
        });

        // Add CSS classes for animations
        $('<style>')
            .prop('type', 'text/css')
            .html(`
                .revealed {
                    animation: fadeInUp 0.8s ease-out forwards;
                }
                
                @keyframes fadeInUp {
                    from {
                        opacity: 0;
                        transform: translateY(30px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                
                .hover {
                    transform: translateY(-10px) scale(1.02);
                }
                
                .loaded {
                    opacity: 1;
                }
                
                body {
                    opacity: 0;
                    transition: opacity 0.5s ease;
                }
            `)
            .appendTo('head');

    });

})(jQuery); 