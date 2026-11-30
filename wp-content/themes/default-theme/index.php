<?php
/**
 * Template di fallback (blog / archivi generici).
 *
 * @package default-theme
 */

get_header();

if ( have_posts() ) :
    ?>
    <div class="container py-5">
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
    </div>
<?php else : ?>
    <div class="container py-5">
        <p><?php esc_html_e( 'Nessun contenuto trovato.', 'default-theme' ); ?></p>
    </div>
    <?php
endif;

get_footer();
