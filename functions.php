<?php
/**
 * Funções do tema Doçura
 * 
 * @package Doçura Theme
 */

// Prevenir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configurações do tema
 */
function docura_theme_setup() {
    // Adicionar suporte a título dinâmico
    add_theme_support('title-tag');
    
    // Adicionar suporte a logo personalizada
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Adicionar suporte a miniaturas destacadas
    add_theme_support('post-thumbnails');
    
    // Adicionar suporte a imagens personalizadas
    add_theme_support('custom-header', array(
        'default-image' => '',
        'width'         => 1200,
        'height'        => 400,
        'flex-width'    => true,
        'flex-height'   => true,
    ));
    
    add_theme_support('custom-background', array(
        'default-color' => '#ffffff',
        'default-image' => '',
    ));
    
    // Adicionar suporte a HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Adicionar suporte a menus
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'docura-theme'),
        'footer'  => __('Menu do Rodapé', 'docura-theme'),
    ));
    
    // Adicionar suporte a widgets
    add_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', 'docura_theme_setup');

/**
 * Registrar scripts e estilos
 */
function docura_theme_scripts() {
    // Registrar e enfileirar estilos
    wp_enqueue_style('docura-theme-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Registrar e enfileirar Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap', array(), null);
    
    // Registrar e enfileirar Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Registrar e enfileirar scripts
    wp_enqueue_script('docura-theme-script', get_template_directory_uri() . '/js/theme.js', array('jquery'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'docura_theme_scripts');

/**
 * Registrar área de widgets
 */
function docura_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar Principal', 'docura-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Adicione widgets aqui.', 'docura-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Rodapé 1', 'docura-theme'),
        'id'            => 'footer-1',
        'description'   => __('Primeira coluna do rodapé.', 'docura-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Rodapé 2', 'docura-theme'),
        'id'            => 'footer-2',
        'description'   => __('Segunda coluna do rodapé.', 'docura-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Rodapé 3', 'docura-theme'),
        'id'            => 'footer-3',
        'description'   => __('Terceira coluna do rodapé.', 'docura-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'docura_theme_widgets_init');

/**
 * Adicionar suporte a Customizer - Cores
 */
function docura_theme_customize_register($wp_customize) {
    // Seção de cores
    $wp_customize->add_section('docura_colors', array(
        'title'    => __('Cores do Tema', 'docura-theme'),
        'priority' => 30,
    ));
    
    // Cor primária
    $wp_customize->add_setting('primary_color', array(
        'default'           => '#A80777',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label'   => __('Cor Primária', 'docura-theme'),
        'section' => 'docura_colors',
    )));
    
    // Cor secundária
    $wp_customize->add_setting('secondary_color', array(
        'default'           => '#DB8200',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
        'label'   => __('Cor Secundária', 'docura-theme'),
        'section' => 'docura_colors',
    )));
    
    // Cor de texto
    $wp_customize->add_setting('text_color', array(
        'default'           => '#2c1810',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'text_color', array(
        'label'   => __('Cor do Texto', 'docura-theme'),
        'section' => 'docura_colors',
    )));
    
    // Cor de fundo
    $wp_customize->add_setting('background_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'background_color', array(
        'label'   => __('Cor de Fundo', 'docura-theme'),
        'section' => 'docura_colors',
    )));
    
    // Seção Hero
    $wp_customize->add_section('docura_hero', array(
        'title'    => __('Seção Hero', 'docura-theme'),
        'priority' => 35,
    ));
    
    // Badge do Hero
    $wp_customize->add_setting('hero_badge', array(
        'default'           => 'Confeitaria Artesanal de Qualidade',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_badge', array(
        'label'   => __('Texto do Badge', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    // Título principal do Hero
    $wp_customize->add_setting('hero_title_line1', array(
        'default'           => 'Renata Becker',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_title_line1', array(
        'label'   => __('Título Principal - Linha 1', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_title_line2', array(
        'default'           => 'Confeitaria Artesanal',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_title_line2', array(
        'label'   => __('Título Principal - Linha 2', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    // Subtítulo do Hero
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'Sabores que contam histórias, momentos que se transformam em memórias doces',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label'   => __('Subtítulo', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'textarea',
    ));
    
    // Features do Hero
    $wp_customize->add_setting('hero_feature1', array(
        'default'           => 'Ingredientes Premium',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_feature1', array(
        'label'   => __('Feature 1', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_feature2', array(
        'default'           => 'Feito com Amor',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_feature2', array(
        'label'   => __('Feature 2', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_feature3', array(
        'default'           => 'Sabores Únicos',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_feature3', array(
        'label'   => __('Feature 3', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    // Botões do Hero
    $wp_customize->add_setting('hero_cta_primary_text', array(
        'default'           => 'Descubra Nossos Sabores',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_cta_primary_text', array(
        'label'   => __('Texto do Botão Principal', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_cta_secondary_text', array(
        'default'           => 'Ver Cardápio',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_cta_secondary_text', array(
        'label'   => __('Texto do Botão Secundário', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_cta_secondary_url', array(
        'default'           => 'https://drive.google.com/file/d/1B0DdQB0eH1C74pdX8THZaO5LUGHZZ_BM/view',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('hero_cta_secondary_url', array(
        'label'   => __('URL do Botão Secundário', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'url',
    ));
    
    // Imagem do Hero
    $wp_customize->add_setting('hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'docura_sanitize_image',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_image', array(
        'label'   => __('Imagem do Hero', 'docura-theme'),
        'section' => 'docura_hero',
    )));
    
    // Alinhamento do texto do Hero
    $wp_customize->add_setting('hero_text_alignment', array(
        'default'           => 'center',
        'sanitize_callback' => 'docura_sanitize_select',
    ));
    
    $wp_customize->add_control('hero_text_alignment', array(
        'label'   => __('Alinhamento do Texto', 'docura-theme'),
        'section' => 'docura_hero',
        'type'    => 'select',
        'choices' => array(
            'center' => __('Centralizado', 'docura-theme'),
            'left'   => __('Esquerda', 'docura-theme'),
        ),
    ));
    
    // Seção Sobre
    $wp_customize->add_section('docura_about', array(
        'title'    => __('Seção Sobre', 'docura-theme'),
        'priority' => 40,
    ));
    
    $wp_customize->add_setting('about_title', array(
        'default'           => 'Sobre Mim',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('about_title', array(
        'label'   => __('Título da Seção', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('about_paragraph1', array(
        'default'           => 'Renata Becker é uma confeiteira e mentora brasileira que atua principalmente em Londres, focando no ensino e formação de confeiteiras de alto padrão.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('about_paragraph1', array(
        'label'   => __('Primeiro Parágrafo', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('about_paragraph2', array(
        'default'           => 'Com forte presença digital no Instagram, ela combina a venda de bolos artesanais com cursos e mentorias sobre técnica e posicionamento profissional.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('about_paragraph2', array(
        'label'   => __('Segundo Parágrafo', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('about_paragraph3', array(
        'default'           => 'Sua empresa, embora já encerrada formalmente em 2024, reflete uma trajetória consolidada de transformação da confeitaria em negócio de sucesso.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('about_paragraph3', array(
        'label'   => __('Terceiro Parágrafo', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'textarea',
    ));
    
    // Estatísticas
    $wp_customize->add_setting('about_stat1_number', array(
        'default'           => '+400',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('about_stat1_number', array(
        'label'   => __('Estatística 1 - Número', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('about_stat1_label', array(
        'default'           => 'Alunos',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('about_stat1_label', array(
        'label'   => __('Estatística 1 - Rótulo', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('about_stat2_number', array(
        'default'           => '+10',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('about_stat2_number', array(
        'label'   => __('Estatística 2 - Número', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('about_stat2_label', array(
        'default'           => 'Anos de Experiência',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('about_stat2_label', array(
        'label'   => __('Estatística 2 - Rótulo', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('about_stat3_number', array(
        'default'           => '+200',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('about_stat3_number', array(
        'label'   => __('Estatística 3 - Número', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('about_stat3_label', array(
        'default'           => 'Mentorias especializadas',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('about_stat3_label', array(
        'label'   => __('Estatística 3 - Rótulo', 'docura-theme'),
        'section' => 'docura_about',
        'type'    => 'text',
    ));
    
    // Imagem da seção Sobre
    $wp_customize->add_setting('about_image', array(
        'default'           => '',
        'sanitize_callback' => 'docura_sanitize_image',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_image', array(
        'label'   => __('Imagem da Seção Sobre', 'docura-theme'),
        'section' => 'docura_about',
    )));
    
    // Seção Produtos
    $wp_customize->add_section('docura_products', array(
        'title'    => __('Seção Produtos', 'docura-theme'),
        'priority' => 45,
    ));
    
    $wp_customize->add_setting('products_title', array(
        'default'           => 'Nossos Produtos',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('products_title', array(
        'label'   => __('Título da Seção', 'docura-theme'),
        'section' => 'docura_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('products_subtitle', array(
        'default'           => 'Sabores únicos criados com técnica e paixão',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('products_subtitle', array(
        'label'   => __('Subtítulo da Seção', 'docura-theme'),
        'section' => 'docura_products',
        'type'    => 'text',
    ));
    
    // Produtos individuais
    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting("product{$i}_title", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("product{$i}_title", array(
            'label'   => __("Produto {$i} - Título", 'docura-theme'),
            'section' => 'docura_products',
            'type'    => 'text',
        ));
        
        $wp_customize->add_setting("product{$i}_description", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("product{$i}_description", array(
            'label'   => __("Produto {$i} - Descrição", 'docura-theme'),
            'section' => 'docura_products',
            'type'    => 'text',
        ));
        
        $wp_customize->add_setting("product{$i}_category", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("product{$i}_category", array(
            'label'   => __("Produto {$i} - Categoria", 'docura-theme'),
            'section' => 'docura_products',
            'type'    => 'text',
        ));
        
        $wp_customize->add_setting("product{$i}_image", array(
            'default'           => '',
            'sanitize_callback' => 'docura_sanitize_image',
            'transport'         => 'refresh',
        ));
        
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "product{$i}_image", array(
            'label'   => __("Produto {$i} - Imagem", 'docura-theme'),
            'section' => 'docura_products',
        )));
    }
    
    // Seção Produtos Digitais
    $wp_customize->add_section('docura_digital_products', array(
        'title'    => __('Produtos Digitais', 'docura-theme'),
        'priority' => 50,
    ));
    
    $wp_customize->add_setting('digital_products_title', array(
        'default'           => 'Nossos Produtos Digitais',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('digital_products_title', array(
        'label'   => __('Título da Seção', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('digital_products_subtitle', array(
        'default'           => 'Conhecimento e receitas que transformam sua confeitaria',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('digital_products_subtitle', array(
        'label'   => __('Subtítulo da Seção', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    // E-book 1
    $wp_customize->add_setting('ebook1_title', array(
        'default'           => 'Morango do Amor',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('ebook1_title', array(
        'label'   => __('E-book 1 - Título', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('ebook1_subtitle', array(
        'default'           => 'O Sabor que Encanta e Vende!',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('ebook1_subtitle', array(
        'label'   => __('E-book 1 - Subtítulo', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('ebook1_description', array(
        'default'           => 'Descubra a receita irresistível do bombom de morango que conquistou milhares de corações! Um passo a passo simples, com dicas valiosas para deixar seu doce perfeito, seja para presentear, vender ou se apaixonar ainda mais pela confeitaria.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('ebook1_description', array(
        'label'   => __('E-book 1 - Descrição', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('ebook1_button_text', array(
        'default'           => 'Quero Este E-book',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('ebook1_button_text', array(
        'label'   => __('E-book 1 - Texto do Botão', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('ebook1_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('ebook1_button_url', array(
        'label'   => __('E-book 1 - URL do Botão', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'url',
    ));
    
    // E-book 2
    $wp_customize->add_setting('ebook2_title', array(
        'default'           => 'Caseirinhos',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('ebook2_title', array(
        'label'   => __('E-book 2 - Título', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('ebook2_subtitle', array(
        'default'           => 'Sabores que Abraçam',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('ebook2_subtitle', array(
        'label'   => __('E-book 2 - Subtítulo', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('ebook2_description', array(
        'default'           => 'Receitas de bolos no pote feitas com carinho, praticidade e aquele toque de casa que aquece o coração. Ideal para quem quer começar a empreender na confeitaria ou simplesmente espalhar afeto em forma de doce. Simples, lucrativo e cheio de amor!',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('ebook2_description', array(
        'label'   => __('E-book 2 - Descrição', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('ebook2_button_text', array(
        'default'           => 'Quero Este E-book',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('ebook2_button_text', array(
        'label'   => __('E-book 2 - Texto do Botão', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('ebook2_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('ebook2_button_url', array(
        'label'   => __('E-book 2 - URL do Botão', 'docura-theme'),
        'section' => 'docura_digital_products',
        'type'    => 'url',
    ));
    
    // Seção Depoimentos
    $wp_customize->add_section('docura_testimonials', array(
        'title'    => __('Seção Depoimentos', 'docura-theme'),
        'priority' => 55,
    ));
    
    $wp_customize->add_setting('testimonials_title', array(
        'default'           => 'O que Nossas Clientes Dizem',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('testimonials_title', array(
        'label'   => __('Título da Seção', 'docura-theme'),
        'section' => 'docura_testimonials',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('testimonials_subtitle', array(
        'default'           => 'Histórias reais de transformação e sucesso',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('testimonials_subtitle', array(
        'label'   => __('Subtítulo da Seção', 'docura-theme'),
        'section' => 'docura_testimonials',
        'type'    => 'text',
    ));
    
    // Depoimentos individuais
    for ($i = 1; $i <= 5; $i++) {
        $wp_customize->add_setting("testimonial{$i}_text", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        
        $wp_customize->add_control("testimonial{$i}_text", array(
            'label'   => __("Depoimento {$i} - Texto", 'docura-theme'),
            'section' => 'docura_testimonials',
            'type'    => 'textarea',
        ));
        
        $wp_customize->add_setting("testimonial{$i}_name", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("testimonial{$i}_name", array(
            'label'   => __("Depoimento {$i} - Nome", 'docura-theme'),
            'section' => 'docura_testimonials',
            'type'    => 'text',
        ));
        
        $wp_customize->add_setting("testimonial{$i}_role", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("testimonial{$i}_role", array(
            'label'   => __("Depoimento {$i} - Cargo/Função", 'docura-theme'),
            'section' => 'docura_testimonials',
            'type'    => 'text',
        ));
        
        $wp_customize->add_setting("testimonial{$i}_image", array(
            'default'           => '',
            'sanitize_callback' => 'docura_sanitize_image',
            'transport'         => 'refresh',
        ));
        
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "testimonial{$i}_image", array(
            'label'   => __("Depoimento {$i} - Foto", 'docura-theme'),
            'section' => 'docura_testimonials',
        )));
    }
    
    // Seção Cardápio Digital
    $wp_customize->add_section('docura_digital_menu', array(
        'title'    => __('Cardápio Digital', 'docura-theme'),
        'priority' => 60,
    ));
    
    $wp_customize->add_setting('digital_menu_title', array(
        'default'           => 'Cardápio Digital',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('digital_menu_title', array(
        'label'   => __('Título da Seção', 'docura-theme'),
        'section' => 'docura_digital_menu',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('digital_menu_subtitle', array(
        'default'           => 'Explore nossa seleção completa de doces artesanais',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('digital_menu_subtitle', array(
        'label'   => __('Subtítulo da Seção', 'docura-theme'),
        'section' => 'docura_digital_menu',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('digital_menu_description_title', array(
        'default'           => 'Descubra Nossos Sabores',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('digital_menu_description_title', array(
        'label'   => __('Título da Descrição', 'docura-theme'),
        'section' => 'docura_digital_menu',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('digital_menu_description', array(
        'default'           => 'Navegue pelo nosso cardápio digital e descubra uma variedade incrível de doces artesanais, cada um criado com ingredientes selecionados e muito carinho. Desde bolos personalizados até doces finos para eventos especiais, temos a opção perfeita para cada ocasião.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('digital_menu_description', array(
        'label'   => __('Descrição', 'docura-theme'),
        'section' => 'docura_digital_menu',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('digital_menu_button_text', array(
        'default'           => 'Ver Cardápio',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('digital_menu_button_text', array(
        'label'   => __('Texto do Botão', 'docura-theme'),
        'section' => 'docura_digital_menu',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('digital_menu_button_url', array(
        'default'           => 'https://drive.google.com/file/d/1B0DdQB0eH1C74pdX8THZaO5LUGHZZ_BM/view',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('digital_menu_button_url', array(
        'label'   => __('URL do Cardápio', 'docura-theme'),
        'section' => 'docura_digital_menu',
        'type'    => 'url',
    ));
    
    // Seção Comunidade
    $wp_customize->add_section('docura_community', array(
        'title'    => __('Seção Comunidade', 'docura-theme'),
        'priority' => 65,
    ));
    
    $wp_customize->add_setting('community_title', array(
        'default'           => 'Faça Parte Dessa Comunidade',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('community_title', array(
        'label'   => __('Título da Seção', 'docura-theme'),
        'section' => 'docura_community',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('community_subtitle', array(
        'default'           => 'Junte-se a nós e receba conteúdos exclusivos, dicas e novidades',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('community_subtitle', array(
        'label'   => __('Subtítulo da Seção', 'docura-theme'),
        'section' => 'docura_community',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('community_description_title', array(
        'default'           => 'Conecte-se Conosco',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('community_description_title', array(
        'label'   => __('Título da Descrição', 'docura-theme'),
        'section' => 'docura_community',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('community_description', array(
        'default'           => 'Faça parte da nossa comunidade de apaixonados por confeitaria! Receba em primeira mão receitas exclusivas, dicas de técnicas, novidades sobre nossos produtos e muito mais.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('community_description', array(
        'label'   => __('Descrição', 'docura-theme'),
        'section' => 'docura_community',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('community_form_title', array(
        'default'           => 'Inscreva-se Agora',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('community_form_title', array(
        'label'   => __('Título do Formulário', 'docura-theme'),
        'section' => 'docura_community',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('community_form_subtitle', array(
        'default'           => 'Preencha seus dados e comece a receber nosso conteúdo exclusivo',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('community_form_subtitle', array(
        'label'   => __('Subtítulo do Formulário', 'docura-theme'),
        'section' => 'docura_community',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('community_button_text', array(
        'default'           => 'Inscrever-se',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('community_button_text', array(
        'label'   => __('Texto do Botão', 'docura-theme'),
        'section' => 'docura_community',
        'type'    => 'text',
    ));
    
    // Seção Informações de Contato
    $wp_customize->add_section('docura_contact', array(
        'title'    => __('Informações de Contato', 'docura-theme'),
        'priority' => 70,
    ));
    
    $wp_customize->add_setting('contact_email', array(
        'default'           => 'contato@docura.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label'   => __('Email de Contato', 'docura-theme'),
        'section' => 'docura_contact',
        'type'    => 'email',
    ));
    
    $wp_customize->add_setting('contact_phone', array(
        'default'           => '+44 123 456 789',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_phone', array(
        'label'   => __('Telefone de Contato', 'docura-theme'),
        'section' => 'docura_contact',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('contact_address', array(
        'default'           => 'Londres, Reino Unido',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_address', array(
        'label'   => __('Endereço', 'docura-theme'),
        'section' => 'docura_contact',
        'type'    => 'text',
    ));
    
    // Redes Sociais
    $wp_customize->add_setting('social_instagram', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('social_instagram', array(
        'label'   => __('Instagram URL', 'docura-theme'),
        'section' => 'docura_contact',
        'type'    => 'url',
    ));
    
    $wp_customize->add_setting('social_facebook', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('social_facebook', array(
        'label'   => __('Facebook URL', 'docura-theme'),
        'section' => 'docura_contact',
        'type'    => 'url',
    ));
    
    $wp_customize->add_setting('social_youtube', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('social_youtube', array(
        'label'   => __('YouTube URL', 'docura-theme'),
        'section' => 'docura_contact',
        'type'    => 'url',
    ));
    
    $wp_customize->add_setting('social_whatsapp', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('social_whatsapp', array(
        'label'   => __('WhatsApp URL', 'docura-theme'),
        'section' => 'docura_contact',
        'type'    => 'url',
    ));
}
// Função de sanitização personalizada para imagens
function docura_sanitize_image($input) {
    if ($input) {
        $filetype = wp_check_filetype($input);
        if ($filetype['ext']) {
            return esc_url_raw($input);
        }
    }
    return '';
}

// Função de sanitização para select
function docura_sanitize_select($input, $setting) {
    $input = sanitize_key($input);
    $choices = $setting->manager->get_control($setting->id)->choices;
    return (array_key_exists($input, $choices) ? $input : $setting->default);
}

add_action('customize_register', 'docura_theme_customize_register');



/**
 * Adicionar estilos personalizados do Customizer
 */
function docura_theme_customizer_css() {
    $primary_color = get_theme_mod('primary_color', '#A80777');
    $secondary_color = get_theme_mod('secondary_color', '#DB8200');
    $text_color = get_theme_mod('text_color', '#2c1810');
    $background_color = get_theme_mod('background_color', '#ffffff');
    
    echo '<style type="text/css">
        :root {
            --primary-color: ' . $primary_color . ';
            --secondary-color: ' . $secondary_color . ';
            --text-color: ' . $text_color . ';
            --background-color: ' . $background_color . ';
        }
    </style>';
}
add_action('wp_head', 'docura_theme_customizer_css');

/**
 * Adicionar suporte a WooCommerce (se ativo)
 */
function docura_theme_woocommerce_support() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'docura_theme_woocommerce_support');

/**
 * Limitar número de produtos por página no WooCommerce
 */
function docura_theme_woocommerce_products_per_page() {
    return 12;
}
add_filter('loop_shop_per_page', 'docura_theme_woocommerce_products_per_page');

/**
 * Adicionar suporte a SEO
 */
function docura_theme_seo_meta() {
    if (is_front_page()) {
        echo '<meta name="description" content="' . get_bloginfo('description') . '">';
        echo '<meta property="og:title" content="' . get_bloginfo('name') . '">';
        echo '<meta property="og:description" content="' . get_bloginfo('description') . '">';
        echo '<meta property="og:type" content="website">';
        echo '<meta property="og:url" content="' . home_url() . '">';
    }
}
add_action('wp_head', 'docura_theme_seo_meta');

/**
 * Adicionar suporte a breadcrumbs
 */
function docura_theme_breadcrumbs() {
    if (is_front_page()) {
        return;
    }
    
    echo '<nav class="breadcrumbs">';
    echo '<a href="' . home_url() . '">Início</a>';
    
    if (is_category() || is_single()) {
        echo ' > ';
        the_category(' > ');
        if (is_single()) {
            echo ' > ';
            the_title();
        }
    } elseif (is_page()) {
        echo ' > ';
        the_title();
    }
    
    echo '</nav>';
}

/**
 * Adicionar suporte a paginação personalizada
 */
function docura_theme_pagination() {
    global $wp_query;
    
    $big = 999999999;
    
    echo paginate_links(array(
        'base'    => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'  => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total'   => $wp_query->max_num_pages,
        'prev_text' => '&laquo; Anterior',
        'next_text' => 'Próximo &raquo;',
    ));
}

/**
 * Adicionar suporte a comentários personalizados
 */
function docura_theme_comment($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
        <article class="comment-body">
            <footer class="comment-meta">
                <div class="comment-author vcard">
                    <?php echo get_avatar($comment, 60); ?>
                    <?php printf(__('<cite class="fn">%s</cite>', 'docura-theme'), get_comment_author_link()); ?>
                </div>
                
                <div class="comment-metadata">
                    <a href="<?php echo htmlspecialchars(get_comment_link($comment->comment_ID)); ?>">
                        <?php printf(__('%1$s at %2$s', 'docura-theme'), get_comment_date(), get_comment_time()); ?>
                    </a>
                    <?php edit_comment_link(__('(Edit)', 'docura-theme'), '  ', ''); ?>
                </div>
            </footer>
            
            <div class="comment-content">
                <?php comment_text(); ?>
            </div>
            
            <div class="reply">
                <?php comment_reply_link(array_merge($args, array('add_below' => 'div-comment', 'depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
            </div>
        </article>
    </li>
    <?php
}

/**
 * Adicionar suporte a segurança
 */
function docura_theme_security_headers() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
}
add_action('send_headers', 'docura_theme_security_headers');

/**
 * Remover versão do WordPress
 */
function docura_theme_remove_version() {
    return '';
}
add_filter('the_generator', 'docura_theme_remove_version');

/**
 * Adicionar suporte a performance
 */
function docura_theme_remove_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'docura_theme_remove_emojis');

/**
 * Adicionar suporte a cache
 */
function docura_theme_cache_headers() {
    if (!is_user_logged_in()) {
        header('Cache-Control: public, max-age=3600');
    }
}
add_action('send_headers', 'docura_theme_cache_headers'); 