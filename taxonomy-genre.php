<?php get_header(); ?>

    <section class="books">

        <aside>
            <?php get_template_part('template-parts/genres'); ?>
        </aside>

        <div class="book-list">
            <?php get_template_part('template-parts/book-list'); ?> 
        </div>

    </section>

<?php get_footer(); ?>