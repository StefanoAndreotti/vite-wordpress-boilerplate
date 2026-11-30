<section class="block-example<?= esc_attr( render_options( $options ) ) ?>"<?= render_bg_color( $options ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- già escapato in render_bg_color() ?>>
    <?= esc_html( $fields['title'] ?? '' ) ?>
</section>
