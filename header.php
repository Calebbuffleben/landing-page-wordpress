<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Header -->
<header class="header" id="header">
    <nav class="nav-container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo"><?php bloginfo('name'); ?></a>
        <ul class="nav-menu">
            <li><a href="#home" class="nav-link">Início</a></li>
            <li><a href="#about" class="nav-link">Sobre</a></li>
            <li><a href="#products" class="nav-link">Produtos</a></li>
            <li><a href="#digital-products" class="nav-link">E-books</a></li>
            <li><a href="#testimonials" class="nav-link">Depoimentos</a></li>
            <li><a href="#digital-menu" class="nav-link">Cardápio</a></li>
            <li><a href="#community" class="nav-link">Comunidade</a></li>
            <li><a href="#gallery" class="nav-link">Galeria</a></li>
            <li><a href="#contact" class="nav-link">Contato</a></li>
        </ul>
        <button class="mobile-menu-btn" id="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
</header> 