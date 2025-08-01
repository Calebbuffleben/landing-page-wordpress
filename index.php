<?php
/**
 * Template principal do tema Doçura
 * 
 * @package Doçura Theme
 */

get_header(); ?>

<!-- Hero Section -->
<?php 
$hero_image = get_theme_mod('hero_image');
$hero_text_alignment = get_theme_mod('hero_text_alignment', 'center');
?>
<section class="hero<?php echo !empty($hero_image) ? ' has-background-image' : ''; ?>" id="home"<?php echo !empty($hero_image) ? ' style="background-image: url(' . esc_url($hero_image) . ');"' : ''; ?>>
<div class="hero-content hero-text-<?php echo esc_attr($hero_text_alignment); ?>">
        <div class="hero-text">
            <h1 class="hero-title">
                <span class="hero-title-line"><?php echo esc_html(get_theme_mod('hero_title_line1', 'Renata Becker')); ?></span>
                <span class="hero-title-line"><?php echo esc_html(get_theme_mod('hero_title_line2', 'Confeitaria Artesanal')); ?></span>
            </h1>
            <p class="hero-subtitle"><?php echo esc_html(get_theme_mod('hero_subtitle', 'Sabores que contam histórias, momentos que se transformam em memórias doces')); ?></p>
            <div class="hero-features">
                <div class="hero-feature">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo esc_html(get_theme_mod('hero_feature1', 'Ingredientes Premium')); ?></span>
                </div>
                <div class="hero-feature">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo esc_html(get_theme_mod('hero_feature2', 'Feito com Amor')); ?></span>
                </div>
                <div class="hero-feature">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo esc_html(get_theme_mod('hero_feature3', 'Sabores Únicos')); ?></span>
                </div>
            </div>
            <div class="hero-buttons">
                <a href="#products" class="cta-button primary-cta">
                    <span><?php echo esc_html(get_theme_mod('hero_cta_primary_text', 'Descubra Nossos Sabores')); ?></span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="<?php echo esc_url(get_theme_mod('hero_cta_secondary_url', 'https://drive.google.com/file/d/1B0DdQB0eH1C74pdX8THZaO5LUGHZZ_BM/view')); ?>" target="_blank" class="cta-button secondary-cta">
                    <i class="fas fa-utensils"></i>
                    <span><?php echo esc_html(get_theme_mod('hero_cta_secondary_text', 'Ver Cardápio')); ?></span>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- About Section -->
<section class="about" id="about">
    <div class="about-container">
        <div class="about-content">
            <div class="about-text">
                <h2 class="section-title"><?php echo esc_html(get_theme_mod('about_title', 'Sobre Mim')); ?></h2>
                <div class="about-description">
                    <p><?php echo esc_html(get_theme_mod('about_paragraph1', 'Renata Becker é uma confeiteira e mentora brasileira que atua principalmente em Londres, focando no ensino e formação de confeiteiras de alto padrão.')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('about_paragraph2', 'Com forte presença digital no Instagram, ela combina a venda de bolos artesanais com cursos e mentorias sobre técnica e posicionamento profissional.')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('about_paragraph3', 'Sua empresa, embora já encerrada formalmente em 2024, reflete uma trajetória consolidada de transformação da confeitaria em negócio de sucesso.')); ?></p>
                </div>
                <div class="about-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo esc_html(get_theme_mod('about_stat1_number', '+400')); ?></span>
                        <span class="stat-label"><?php echo esc_html(get_theme_mod('about_stat1_label', 'Alunos')); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo esc_html(get_theme_mod('about_stat2_number', '+10')); ?></span>
                        <span class="stat-label"><?php echo esc_html(get_theme_mod('about_stat2_label', 'Anos de Experiência')); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo esc_html(get_theme_mod('about_stat3_number', '+200')); ?></span>
                        <span class="stat-label"><?php echo esc_html(get_theme_mod('about_stat3_label', 'Mentorias especializadas')); ?></span>
                    </div>
                </div>
            </div>
            <div class="about-image">
                <?php $about_image = get_theme_mod('about_image');
                if (!empty($about_image)) : ?>
                    <img src="<?php echo esc_url($about_image); ?>" alt="Foto da Renata" class="about-image-real">
                <?php else : ?>
                    <div class="image-placeholder">
                        <i class="fas fa-user-circle"></i>
                        <span>Foto da Renata</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products" id="products">
    <div class="products-container">
        <h2 class="section-title"><?php echo esc_html(get_theme_mod('products_title', 'Nossos Produtos')); ?></h2>
        <p class="section-subtitle"><?php echo esc_html(get_theme_mod('products_subtitle', 'Sabores únicos criados com técnica e paixão')); ?></p>
        
        <div class="carousel-container">
            <button class="carousel-btn prev-btn" id="prevBtn">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="carousel-wrapper">
                <div class="carousel-track" id="carouselTrack">
                    <?php for ($i = 1; $i <= 6; $i++) : 
                        $product_title = get_theme_mod("product{$i}_title", '');
                        $product_description = get_theme_mod("product{$i}_description", '');
                        $product_category = get_theme_mod("product{$i}_category", '');
                        $product_image = get_theme_mod("product{$i}_image", '');
                        
                        if (!empty($product_title)) : ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <?php if (!empty($product_image)) : ?>
                                        <img src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_title); ?>">
                                    <?php else : ?>
                                        <div class="image-placeholder">
                                            <i class="fas fa-birthday-cake"></i>
                                            <span><?php echo esc_html($product_title); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h3><?php echo esc_html($product_title); ?></h3>
                                    <p><?php echo esc_html($product_description); ?></p>
                                    <span class="product-category"><?php echo esc_html($product_category); ?></span>
                                </div>
                            </div>
                        <?php endif;
                    endfor; ?>
                </div>
            </div>
            
            <button class="carousel-btn next-btn" id="nextBtn">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <div class="carousel-dots" id="carouselDots">
            <!-- Dots will be generated by JavaScript -->
        </div>
    </div>
</section>

<!-- Digital Products Section -->
<section class="digital-products" id="digital-products">
    <div class="digital-products-container">
        <h2 class="section-title"><?php echo esc_html(get_theme_mod('digital_products_title', 'Nossos Produtos Digitais')); ?></h2>
        <p class="section-subtitle"><?php echo esc_html(get_theme_mod('digital_products_subtitle', 'Conhecimento e receitas que transformam sua confeitaria')); ?></p>
        
        <div class="ebooks-grid">
            <div class="ebook-card">
                <div class="ebook-image">
                    <div class="ebook-cover">
                        <i class="fas fa-heart"></i>
                        <span>E-book</span>
                    </div>
                </div>
                <div class="ebook-content">
                    <h3 class="ebook-title"><?php echo esc_html(get_theme_mod('ebook1_title', 'Morango do Amor')); ?></h3>
                    <p class="ebook-subtitle"><?php echo esc_html(get_theme_mod('ebook1_subtitle', 'O Sabor que Encanta e Vende!')); ?></p>
                    <p class="ebook-description">
                        <?php echo esc_html(get_theme_mod('ebook1_description', 'Descubra a receita irresistível do bombom de morango que conquistou milhares de corações! Um passo a passo simples, com dicas valiosas para deixar seu doce perfeito, seja para presentear, vender ou se apaixonar ainda mais pela confeitaria.')); ?>
                    </p>
                    <a href="<?php echo esc_url(get_theme_mod('ebook1_button_url', '#')); ?>" class="ebook-button"><?php echo esc_html(get_theme_mod('ebook1_button_text', 'Quero Este E-book')); ?></a>
                </div>
            </div>

            <div class="ebook-card">
                <div class="ebook-image">
                    <div class="ebook-cover">
                        <i class="fas fa-home"></i>
                        <span>E-book</span>
                    </div>
                </div>
                <div class="ebook-content">
                    <h3 class="ebook-title"><?php echo esc_html(get_theme_mod('ebook2_title', 'Caseirinhos')); ?></h3>
                    <p class="ebook-subtitle"><?php echo esc_html(get_theme_mod('ebook2_subtitle', 'Sabores que Abraçam')); ?></p>
                    <p class="ebook-description">
                        <?php echo esc_html(get_theme_mod('ebook2_description', 'Receitas de bolos no pote feitas com carinho, praticidade e aquele toque de casa que aquece o coração. Ideal para quem quer começar a empreender na confeitaria ou simplesmente espalhar afeto em forma de doce. Simples, lucrativo e cheio de amor!')); ?>
                    </p>
                    <a href="<?php echo esc_url(get_theme_mod('ebook2_button_url', '#')); ?>" class="ebook-button"><?php echo esc_html(get_theme_mod('ebook2_button_text', 'Quero Este E-book')); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials" id="testimonials">
    <div class="testimonials-container">
        <h2 class="section-title"><?php echo esc_html(get_theme_mod('testimonials_title', 'O que Nossas Clientes Dizem')); ?></h2>
        <p class="section-subtitle"><?php echo esc_html(get_theme_mod('testimonials_subtitle', 'Histórias reais de transformação e sucesso')); ?></p>
        
        <div class="testimonials-carousel">
            <button class="testimonial-btn prev-testimonial" id="prevTestimonial">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="testimonials-wrapper">
                <div class="testimonials-track" id="testimonialsTrack">
                    <?php for ($i = 1; $i <= 5; $i++) : 
                        $testimonial_text = get_theme_mod("testimonial{$i}_text", '');
                        $testimonial_name = get_theme_mod("testimonial{$i}_name", '');
                        $testimonial_role = get_theme_mod("testimonial{$i}_role", '');
                        $testimonial_image = get_theme_mod("testimonial{$i}_image", '');
                        
                        if (!empty($testimonial_text) && !empty($testimonial_name)) : ?>
                            <div class="testimonial-card">
                                <div class="testimonial-content">
                                    <div class="stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <p class="testimonial-text">
                                        "<?php echo esc_html($testimonial_text); ?>"
                                    </p>
                                    <div class="testimonial-author">
                                        <div class="author-avatar">
                                            <?php if (!empty($testimonial_image)) : ?>
                                                <img src="<?php echo esc_url($testimonial_image); ?>" alt="<?php echo esc_attr($testimonial_name); ?>">
                                            <?php else : ?>
                                                <i class="fas fa-user-circle"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="author-info">
                                            <h4><?php echo esc_html($testimonial_name); ?></h4>
                                            <span><?php echo esc_html($testimonial_role); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif;
                    endfor; ?>
                </div>
            </div>
            
            <button class="testimonial-btn next-testimonial" id="nextTestimonial">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <div class="testimonial-dots" id="testimonialDots">
            <!-- Dots will be generated by JavaScript -->
        </div>
    </div>
</section>

<!-- Digital Menu Section -->
<section class="digital-menu" id="digital-menu">
    <div class="digital-menu-container">
        <h2 class="section-title"><?php echo esc_html(get_theme_mod('digital_menu_title', 'Cardápio Digital')); ?></h2>
        <p class="section-subtitle"><?php echo esc_html(get_theme_mod('digital_menu_subtitle', 'Explore nossa seleção completa de doces artesanais')); ?></p>
        
        <div class="menu-content">
            <div class="menu-description">
                <h3><?php echo esc_html(get_theme_mod('digital_menu_description_title', 'Descubra Nossos Sabores')); ?></h3>
                <p>
                    <?php echo esc_html(get_theme_mod('digital_menu_description', 'Navegue pelo nosso cardápio digital e descubra uma variedade incrível de doces artesanais, cada um criado com ingredientes selecionados e muito carinho. Desde bolos personalizados até doces finos para eventos especiais, temos a opção perfeita para cada ocasião.')); ?>
                </p>
                <div class="menu-features">
                    <div class="menu-feature">
                        <i class="fas fa-star"></i>
                        <span>Receitas exclusivas</span>
                    </div>
                    <div class="menu-feature">
                        <i class="fas fa-heart"></i>
                        <span>Feito com amor</span>
                    </div>
                    <div class="menu-feature">
                        <i class="fas fa-gem"></i>
                        <span>Ingredientes premium</span>
                    </div>
                </div>
            </div>
            
            <div class="menu-card">
                <div class="menu-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3>Cardápio Completo</h3>
                <p>Acesse nosso cardápio digital e explore todas as opções disponíveis para encomenda.</p>
                <a href="<?php echo esc_url(get_theme_mod('digital_menu_button_url', 'https://drive.google.com/file/d/1B0DdQB0eH1C74pdX8THZaO5LUGHZZ_BM/view')); ?>" target="_blank" class="menu-button">
                    <i class="fas fa-external-link-alt"></i>
                    <?php echo esc_html(get_theme_mod('digital_menu_button_text', 'Ver Cardápio')); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Community Section -->
<section class="community" id="community">
    <div class="community-container">
        <h2 class="section-title"><?php echo esc_html(get_theme_mod('community_title', 'Faça Parte Dessa Comunidade')); ?></h2>
        <p class="section-subtitle"><?php echo esc_html(get_theme_mod('community_subtitle', 'Junte-se a nós e receba conteúdos exclusivos, dicas e novidades')); ?></p>
        
        <div class="community-content">
            <div class="community-info">
                <h3><?php echo esc_html(get_theme_mod('community_description_title', 'Conecte-se Conosco')); ?></h3>
                <p>
                    <?php echo esc_html(get_theme_mod('community_description', 'Faça parte da nossa comunidade de apaixonados por confeitaria! Receba em primeira mão receitas exclusivas, dicas de técnicas, novidades sobre nossos produtos e muito mais.')); ?>
                </p>
                <div class="community-benefits">
                    <div class="benefit-item">
                        <i class="fas fa-gift"></i>
                        <div class="benefit-text">
                            <h4>Receitas Exclusivas</h4>
                            <span>Acesso a receitas que não estão disponíveis publicamente</span>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-lightbulb"></i>
                        <div class="benefit-text">
                            <h4>Dicas Valiosas</h4>
                            <span>Técnicas e truques para aprimorar sua confeitaria</span>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-bell"></i>
                        <div class="benefit-text">
                            <h4>Novidades em Primeira Mão</h4>
                            <span>Seja o primeiro a saber sobre novos produtos e promoções</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="community-form">
                <form class="signup-form">
                    <h3><?php echo esc_html(get_theme_mod('community_form_title', 'Inscreva-se Agora')); ?></h3>
                    <p><?php echo esc_html(get_theme_mod('community_form_subtitle', 'Preencha seus dados e comece a receber nosso conteúdo exclusivo')); ?></p>
                    
                    <div class="form-group">
                        <label for="name">Nome Completo</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Telefone (opcional)</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="interest">Área de Interesse</label>
                        <select id="interest" name="interest" required>
                            <option value="">Selecione uma opção</option>
                            <option value="bolos">Bolos Artesanais</option>
                            <option value="doces">Doces Finos</option>
                            <option value="cursos">Cursos e Mentorias</option>
                            <option value="ebooks">E-books e Receitas</option>
                            <option value="todos">Todos os Produtos</option>
                        </select>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="newsletter" required>
                            <span class="checkmark"></span>
                            Concordo em receber e-mails com novidades e conteúdos exclusivos
                        </label>
                    </div>
                    
                    <button type="submit" class="submit-button">
                        <i class="fas fa-paper-plane"></i>
                        <?php echo esc_html(get_theme_mod('community_button_text', 'Inscrever-se')); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?> 