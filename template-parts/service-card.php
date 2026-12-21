<?php
/**
 * Service card – one row of the "pa_services" repeater.
 * Called inside have_rows() / the_row().
 */

defined( 'ABSPATH' ) || exit;

$title = get_sub_field( 'service_title' );
$text  = get_sub_field( 'service_text' );
$link  = get_sub_field( 'service_link' ); // Link field (array).

if ( ! $title ) {
	return; // Skip empty rows so the layout never breaks.
}
?>

<li class="pa-card">
	<h3 class="pa-card__title"><?php echo esc_html( $title ); ?></h3>

	<?php if ( $text ) : ?>
		<p class="pa-card__text"><?php echo esc_html( $text ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $link['url'] ) ) : ?>
		<a class="pa-card__link" href="<?php echo esc_url( $link['url'] ); ?>">
			<?php echo esc_html( $link['title'] ? $link['title'] : __( 'Learn more', 'acf-pa' ) ); ?>
			<span class="screen-reader-text"><?php echo esc_html( ' – ' . $title ); ?></span>
		</a>
	<?php endif; ?>
</li>
