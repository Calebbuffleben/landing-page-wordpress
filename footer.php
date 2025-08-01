<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-logo">
                    <h3><?php bloginfo('name'); ?></h3>
                    <p>Sabores que contam histórias, momentos que se transformam em memórias doces</p>
                </div>
                                            <div class="social-links">
                                <a href="<?php echo esc_url(get_theme_mod('social_instagram', '#')); ?>" class="social-link" target="_blank">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="<?php echo esc_url(get_theme_mod('social_facebook', '#')); ?>" class="social-link" target="_blank">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="<?php echo esc_url(get_theme_mod('social_youtube', '#')); ?>" class="social-link" target="_blank">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="<?php echo esc_url(get_theme_mod('social_whatsapp', '#')); ?>" class="social-link" target="_blank">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
            </div>

            <div class="footer-section">
                <h4>Produtos</h4>
                <ul class="footer-links">
                    <li><a href="#products">Bolos Artesanais</a></li>
                    <li><a href="#products">Doces Finos</a></li>
                    <li><a href="#products">Cupcakes</a></li>
                    <li><a href="#products">Cookies</a></li>
                    <li><a href="#products">Tortas Especiais</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Serviços</h4>
                <ul class="footer-links">
                    <li><a href="#digital-products">E-books</a></li>
                    <li><a href="#about">Cursos Online</a></li>
                    <li><a href="#about">Mentorias</a></li>
                    <li><a href="#digital-menu">Cardápio Digital</a></li>
                    <li><a href="#community">Comunidade</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contato</h4>
                                            <div class="contact-info">
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <span><?php echo esc_html(get_theme_mod('contact_email', 'contato@docura.com')); ?></span>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <span><?php echo esc_html(get_theme_mod('contact_phone', '+44 123 456 789')); ?></span>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo esc_html(get_theme_mod('contact_address', 'Londres, Reino Unido')); ?></span>
                                </div>
                            </div>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Todos os direitos reservados.</p>
            <div class="footer-bottom-links">
                <a href="#">Política de Privacidade</a>
                <a href="#">Termos de Uso</a>
                <a href="#">Cookies</a>
            </div>
        </div>
    </div>
</footer>

<script>
// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.getElementById('header');
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// Smooth scrolling for navigation links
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

// Mobile menu toggle
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const navMenu = document.querySelector('.nav-menu');

mobileMenuBtn.addEventListener('click', function() {
    navMenu.classList.toggle('active');
    // Change icon when menu is open
    const icon = this.querySelector('i');
    if (navMenu.classList.contains('active')) {
        icon.className = 'fas fa-times';
    } else {
        icon.className = 'fas fa-bars';
    }
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function() {
        navMenu.classList.remove('active');
        const icon = mobileMenuBtn.querySelector('i');
        icon.className = 'fas fa-bars';
    });
});

// Close mobile menu when clicking outside
document.addEventListener('click', function(e) {
    if (!navMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
        navMenu.classList.remove('active');
        const icon = mobileMenuBtn.querySelector('i');
        icon.className = 'fas fa-bars';
    }
});

// Carousel functionality
const carouselTrack = document.getElementById('carouselTrack');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const carouselDots = document.getElementById('carouselDots');
const productCards = document.querySelectorAll('.product-card');

let currentIndex = 0;
const cardsPerView = window.innerWidth > 768 ? 3 : window.innerWidth > 480 ? 2 : 1;
const maxIndex = Math.max(0, productCards.length - cardsPerView);

// Generate dots
function generateDots() {
    carouselDots.innerHTML = '';
    const totalDots = maxIndex + 1;
    
    for (let i = 0; i < totalDots; i++) {
        const dot = document.createElement('div');
        dot.className = `dot ${i === 0 ? 'active' : ''}`;
        dot.addEventListener('click', () => goToSlide(i));
        carouselDots.appendChild(dot);
    }
}

// Update carousel position
function updateCarousel() {
    const cardWidth = 300 + 32; // card width + gap
    const translateX = -currentIndex * cardWidth;
    carouselTrack.style.transform = `translateX(${translateX}px)`;
    
    // Update dots
    const dots = carouselDots.querySelectorAll('.dot');
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentIndex);
    });
    
    // Update button states
    prevBtn.style.opacity = currentIndex === 0 ? '0.5' : '1';
    nextBtn.style.opacity = currentIndex === maxIndex ? '0.5' : '1';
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
nextBtn.addEventListener('click', nextSlide);
prevBtn.addEventListener('click', prevSlide);

// Initialize carousel
generateDots();
updateCarousel();

// Handle window resize
window.addEventListener('resize', function() {
    const newCardsPerView = window.innerWidth > 768 ? 3 : window.innerWidth > 480 ? 2 : 1;
    if (newCardsPerView !== cardsPerView) {
        location.reload(); // Simple solution for responsive carousel
    }
});

// Testimonials Carousel functionality
const testimonialsTrack = document.getElementById('testimonialsTrack');
const prevTestimonialBtn = document.getElementById('prevTestimonial');
const nextTestimonialBtn = document.getElementById('nextTestimonial');
const testimonialDots = document.getElementById('testimonialDots');
const testimonialCards = document.querySelectorAll('.testimonial-card');

let currentTestimonialIndex = 0;
const testimonialsPerView = window.innerWidth > 768 ? 2 : 1;
const maxTestimonialIndex = Math.max(0, testimonialCards.length - testimonialsPerView);

// Generate testimonial dots
function generateTestimonialDots() {
    testimonialDots.innerHTML = '';
    const totalDots = maxTestimonialIndex + 1;
    
    for (let i = 0; i < totalDots; i++) {
        const dot = document.createElement('div');
        dot.className = `testimonial-dot ${i === 0 ? 'active' : ''}`;
        dot.addEventListener('click', () => goToTestimonial(i));
        testimonialDots.appendChild(dot);
    }
}

// Update testimonials position
function updateTestimonials() {
    const cardWidth = 400 + 32; // card width + gap
    const translateX = -currentTestimonialIndex * cardWidth;
    testimonialsTrack.style.transform = `translateX(${translateX}px)`;
    
    // Update dots
    const dots = testimonialDots.querySelectorAll('.testimonial-dot');
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentTestimonialIndex);
    });
    
    // Update button states
    prevTestimonialBtn.style.opacity = currentTestimonialIndex === 0 ? '0.5' : '1';
    nextTestimonialBtn.style.opacity = currentTestimonialIndex === maxTestimonialIndex ? '0.5' : '1';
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
nextTestimonialBtn.addEventListener('click', nextTestimonial);
prevTestimonialBtn.addEventListener('click', prevTestimonial);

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
document.querySelectorAll('.section-title').forEach(title => {
    observer.observe(title);
});

// Form submission handling
const signupForm = document.querySelector('.signup-form');

signupForm.addEventListener('submit', function(e) {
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
</script>

<?php wp_footer(); ?>
</body>
</html> 