<?php
/**
 * Template dei risultati di ricerca.
 *
 * @package default-theme
 */

get_header();
?>

<div class="container py-5">
    <h1>
        <?php
        /* translators: %s: search query */
        printf( esc_html__( 'Risultati per: %s', 'default-theme' ), esc_html( get_search_query() ) );
        ?>
    </h1>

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
        <p><?php esc_html_e( 'Nessun risultato.', 'default-theme' ); ?></p>
        <?php get_search_form(); ?>
    <?php endif; ?>
</div>

<?php
get_footer();
