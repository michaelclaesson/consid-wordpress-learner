<?php if (is_tax('genre')): ?>
    <h1><?php single_term_title(); ?> books</h1>
<?php else: ?>
    <h1>Books</h1>
<?php endif; ?>

<?php if (have_posts()): ?>
    <ul>
    <?php while (have_posts()): the_post(); ?>
        <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
    <?php endwhile; ?>
    </ul>

    <nav class="pagination">
        <?php echo paginate_links(); ?>
    </nav>
<?php else: ?>
    <p>No books found.</p>
<?php endif; ?>