<?php 
get_header(); 

$year = get_field('year');
$pages = get_field('pages');
$genres = get_the_terms(get_the_ID(), 'genre');
?>

    <section class="books">

        <aside>
            <?php get_template_part('template-parts/genres'); ?>
        </aside>

        <article class="book">
            <h1><?php the_title(); ?></h1>
            
            <?php the_content(); ?>
            
            <ul>
                <li><strong>Pages:</strong> <?php echo esc_html($pages); ?></li>
                <li><strong>Published:</strong> <?php echo esc_html($year); ?></li>
                <?php if ($genres && !is_wp_error($genres)): ?>
                    <li><strong>Genre(s):</strong> 
                    <?php
                    $genreNames = [];
                    foreach ($genres as $genre) {
                        $genreNames[] = esc_html($genre->name);
                    }
                    echo implode(', ', $genreNames);
                    ?>
                    </li>
                <?php endif; ?>
            </ul>
        </article>

    </section>

<?php get_footer(); ?>