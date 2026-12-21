<?php
/**
 * Template Name: Practice Area
 *
 * Displays a law-firm practice area page using ACF fields:
 * hero (title, intro, image), a repeater of services and a CTA.
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Guard: the template still renders the page content if ACF is missing.
$has_acf = function_exists( 'get_field' );

$hero_title = $has_acf ? get_field( 'pa_hero_title' ) : '';
$hero_intro = $has_acf ? get_field( 'pa_hero_intro' ) : '';
$hero_image = $has_acf ? get_field( 'pa_hero_image' ) : 0; // Returns image ID.
?>

<main id="primary" class="practice-area">

	<section class="pa-hero">
		<div class="pa-hero__text">
			<h1 class="pa-hero__title">
				<?php echo esc_html( $hero_title ? $hero_title : get_the_title() ); ?>
			</h1>

			<?php if ( $hero_intro ) : ?>
				<div class="pa-hero__intro">
					<?php echo wp_kses_post( $hero_intro ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $hero_image ) : ?>
			<div class="pa-hero__media">
				<?php
				// Responsive image with srcset/sizes and the alt text from the media library.
				echo wp_get_attachment_image(
					$hero_image,
					'large',
					false,
					array(
						'class'   => 'pa-hero__img',
						'loading' => 'eager',
						'sizes'   => '(min-width: 900px) 50vw, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</section>

	<?php if ( $has_acf && have_rows( 'pa_services' ) ) : ?>
		<section class="pa-services" aria-labelledby="pa-services-title">
			<h2 id="pa-services-title" class="pa-services__title">
				<?php esc_html_e( 'How we can help', 'acf-pa' ); ?>
			</h2>

			<ul class="pa-services__grid">
				<?php
				while ( have_rows( 'pa_services' ) ) :
					the_row();
					get_template_part( 'template-parts/service-card' );
				endwhile;
				?>
			</ul>
		</section>
	<?php endif; ?>

	<?php
	$cta = $has_acf ? get_field( 'pa_cta' ) : null; // Group field: label + link.
	if ( ! empty( $cta['link']['url'] ) ) :
		?>
		<section class="pa-cta">
			<a class="pa-cta__button"
				href="<?php echo esc_url( $cta['link']['url'] ); ?>"
				target="<?php echo esc_attr( $cta['link']['target'] ? $cta['link']['target'] : '_self' ); ?>">
				<?php echo esc_html( $cta['label'] ? $cta['label'] : $cta['link']['title'] ); ?>
			</a>
		</section>
	<?php endif; ?>

	<?php
	// Regular editor content below the ACF sections.
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>

</main>

<?php
get_footer();
