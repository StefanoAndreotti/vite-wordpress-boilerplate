<?php
/**
 * Template delle pagine senza template dedicato: titolo + contenuto dell'editor.
 * Per le pagine a blocchi usa il template "Template Block" (pages/page-template-block.php).
 *
 * @package default-theme
 */

get_header();

while ( have_posts() ) :
    the_post();
    ?>
    <div class="container py-5">
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
    </div>
    <?php
endwhile;

get_footer();
