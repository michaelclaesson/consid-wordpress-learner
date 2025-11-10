<nav>
    <h2>Genres</h2>

    <?php
    $genres = get_terms(array(
        'taxonomy' => 'genre',
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC',
    ));

    $current_term = get_queried_object();

    if (!empty($genres) && !is_wp_error($genres)) {
        echo '<ul class="genre-list">';
        foreach ($genres as $genre) {
            $currentGenre = ($current_term && $current_term->term_id === $genre->term_id) ? 'current-genre' : '';
            echo '<li><a href="' . esc_url(get_term_link($genre)) . '" class="' . esc_attr($currentGenre) . '">' . esc_html($genre->name) . ' (' . $genre->count . ')</a></li>';
        }
        echo '</ul>';
    }
    ?>
</nav>