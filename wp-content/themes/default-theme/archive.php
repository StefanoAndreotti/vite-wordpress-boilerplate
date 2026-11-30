<?php
/**
 * Template degli archivi (categorie, tassonomie, post type archive).
 *
 * @package default-theme
 */

get_header();
?>

<div class="container py-5">
    <h1><?php the_archive_title(); ?></h1>

    <?php if ( have_posts() ) : ?>
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article <?php post_class(); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>

        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'Nessun contenuto trovato.', 'default-theme' ); ?></p>
    <?php endif; ?>
</div>

<?php
get_footer();
