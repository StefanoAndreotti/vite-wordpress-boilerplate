<?php
/**
 * Template dei singoli contenuti (post e custom post type).
 * Per un CPT con layout dedicato crea single-<post-type>.php.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package default-theme
 */

get_header();

while ( have_posts() ) :
    the_post();
    ?>
    <article <?php post_class( 'container py-5' ); ?>>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
    </article>
    <?php
endwhile;

get_footer();
