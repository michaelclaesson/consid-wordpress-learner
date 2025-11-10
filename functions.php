<?php
add_action('init', 'theme_setup');

function theme_setup() {
    $args = array(
        'labels' => array(
            'name'               => __('Books', 'textdomain'),
            'singular_name'      => __('Book', 'textdomain'),
            'add_new_item'       => __('Add New Book', 'textdomain'),
            'edit_item'          => __('Edit Book', 'textdomain'),
            'new_item'           => __('New Book', 'textdomain'),
            'view_item'          => __('View Book', 'textdomain'),
            'search_items'       => __('Search Books', 'textdomain'),
            'not_found'          => __('No books found', 'textdomain'),
            'not_found_in_trash' => __('No books found in Trash', 'textdomain'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'books'),
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'),
        'show_in_rest'        => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-book',
    );

    register_post_type('book', $args);

    $taxonomy_args = array(
        'labels' => array(
            'name'              => __('Genres', 'textdomain'),
            'singular_name'     => __('Genre', 'textdomain'),
            'search_items'      => __('Search Genres', 'textdomain'),
            'all_items'         => __('All Genres', 'textdomain'),
            'edit_item'         => __('Edit Genre', 'textdomain'),
            'update_item'       => __('Update Genre', 'textdomain'),
            'add_new_item'      => __('Add New Genre', 'textdomain'),
            'new_item_name'     => __('New Genre Name', 'textdomain'),
            'menu_name'         => __('Genres', 'textdomain'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'genre'),
        'show_in_rest'      => true,
    );

    register_taxonomy('genre', 'book', $taxonomy_args);

    add_theme_support('menus');

    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'textdomain'),
    ));
}

add_filter('nav_menu_css_class', function ($classes, $item, $args) {
    if ($args->theme_location == 'main-menu') {
        if ($item->url == '/books/' && (is_tax('genre') || is_singular('book'))) {
            $classes[] = 'current-menu-item';
        }
    }
    return $classes;
}, 10, 3);
