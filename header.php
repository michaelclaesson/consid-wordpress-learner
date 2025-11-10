<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (is_front_page()): ?>
        <title><?php bloginfo('name'); ?><?php if (get_bloginfo('description')): ?> - <?php bloginfo('description'); ?><?php endif; ?></title>
    <?php else: ?>
        <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <div id="site">
    <header class="main">
        <nav>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container'      => false,
                'menu_class'     => 'main-menu',
            ));
            ?>
        </nav>
    </header>
    <section class="main">