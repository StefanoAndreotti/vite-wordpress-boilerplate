<?php
/**
 * Template 404.
 *
 * @package default-theme
 */

get_header();
?>

<div class="container py-5 text-center">
    <h1>404</h1>
    <p><?php esc_html_e( 'La pagina che cerchi non esiste o è stata spostata.', 'default-theme' ); ?></p>
    <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Torna alla home', 'default-theme' ); ?></a>
</div>

<?php
get_footer();
