<?php
/**
 * Template Name: Our Work — Case Study
 *
 * A custom page template for the Woodbine case-study page.
 * All content is editable via the ACF field group
 * "Our Work — Case Study".
 *
 * Markup is intentionally semantic and accessible:
 *  - one <h1> only (the hero title)
 *  - testimonial uses <blockquote> + <cite>
 *  - decorative shapes (stripes) are CSS, marked aria-hidden
 *  - all dynamic output is escaped
 *
 * @package ITNW_Woodbine
 */

get_header();

/*
 * Pull all ACF values once, up front. get_field() returns the
 * Image URL string for image fields (return format = url).
 * Fallbacks to the theme's bundled assets keep the page looking
 * right even before the editor uploads anything.
 */
$assets = get_template_directory_uri() . '/assets/images';

$hero_logo     = get_field( 'hero_logo' )     ?: $assets . '/woodbine-logo.svg';
$hero_title    = get_field( 'hero_title' )    ?: 'A Legacy Reinvented';
$hero_image    = get_field( 'hero_image' )    ?: $assets . '/hero-horse.png';
$quote_text    = get_field( 'quote_text' );
$quote_author  = get_field( 'quote_author' )  ?: 'Andrew Fuss';
$quote_role    = get_field( 'quote_role' )    ?: 'Senior Marketing Manager';
$quote_avatar  = get_field( 'quote_avatar' )  ?: $assets . '/avatar.png';

$challenge_heading = get_field( 'challenge_heading' ) ?: 'The Challenge';
$challenge_body    = get_field( 'challenge_body' );

$mockups = array(
	get_field( 'mockup_1' ) ?: $assets . '/mockup_1.png',
	get_field( 'mockup_2' ) ?: $assets . '/mockup_2.png',
	get_field( 'mockup_3' ) ?: $assets . '/mockup_3.png',
	get_field( 'mockup_4' ) ?: $assets . '/mockup_4.png',
);

/*
 * Split the challenge heading so the LAST word can render in red,
 * matching the design ("The Challenge" — "Challenge" is red).
 */
$heading_parts = explode( ' ', trim( $challenge_heading ) );
$heading_last  = array_pop( $heading_parts );
$heading_first = implode( ' ', $heading_parts );
?>

<main id="primary" class="site-main case-study">

	<?php /* ---------- HERO ---------- */ ?>
	<section class="cs-hero" aria-labelledby="cs-hero-title">

		<?php /* Striped "back to work" bar. Stripes are decorative (CSS). */ ?>
		<div class="cs-hero__topbar">
			<span class="cs-stripes cs-stripes--left" aria-hidden="true"></span>
			<a class="cs-back" href="<?php echo esc_url( home_url( '/work/' ) ); ?>">
				<span class="cs-back__arrow" aria-hidden="true"></span>
				<?php esc_html_e( 'Back to Work', 'itnw-woodbine' ); ?>
			</a>
			<span class="cs-stripes cs-stripes--right" aria-hidden="true"></span>
		</div>

		<div class="cs-hero__inner">

			<div class="cs-hero__content">
				<?php if ( $hero_logo ) : ?>
					<img class="cs-hero__logo"
					     src="<?php echo esc_url( $hero_logo ); ?>"
					     alt="<?php esc_attr_e( 'Woodbine', 'itnw-woodbine' ); ?>" />
				<?php endif; ?>

				<h1 id="cs-hero-title" class="cs-hero__title">
					<?php echo esc_html( $hero_title ); ?>
				</h1>

				<span class="cs-divider" aria-hidden="true"></span>

				<?php if ( $quote_text ) : ?>
					<figure class="cs-quote">
						<blockquote class="cs-quote__text">
							<?php echo wp_kses_post( wpautop( $quote_text ) ); ?>
						</blockquote>
						<figcaption class="cs-quote__by">
							<?php if ( $quote_avatar ) : ?>
								<img class="cs-quote__avatar"
								     src="<?php echo esc_url( $quote_avatar ); ?>"
								     alt="<?php echo esc_attr( $quote_author ); ?>" />
							<?php endif; ?>
							<span class="cs-quote__meta">
								<cite class="cs-quote__author"><?php echo esc_html( $quote_author ); ?></cite>
								<span class="cs-quote__role"><?php echo esc_html( $quote_role ); ?></span>
							</span>
						</figcaption>
					</figure>
				<?php endif; ?>
			</div><!-- .cs-hero__content -->

			<?php if ( $hero_image ) : ?>
				<div class="cs-hero__media">
					<img class="cs-hero__image"
					     src="<?php echo esc_url( $hero_image ); ?>"
					     alt="<?php esc_attr_e( 'Jockey racing on a horse', 'itnw-woodbine' ); ?>" />
				</div>
			<?php endif; ?>

		</div><!-- .cs-hero__inner -->

		<?php /* Lower striped bar (decorative). */ ?>
		<div class="cs-hero__bottombar">
			<span class="cs-stripes cs-stripes--vertical" aria-hidden="true"></span>
		</div>

	</section><!-- .cs-hero -->


	<?php /* ---------- THE CHALLENGE ---------- */ ?>
	<section class="cs-challenge" aria-labelledby="cs-challenge-title">
		<div class="cs-challenge__inner">

			<div class="cs-challenge__text">
				<h2 id="cs-challenge-title" class="cs-challenge__title">
					<?php
					echo esc_html( $heading_first );
					echo ' <span class="cs-challenge__title-accent">' . esc_html( $heading_last ) . '</span>';
					?>
				</h2>
				<span class="cs-divider cs-divider--small" aria-hidden="true"></span>

				<?php if ( $challenge_body ) : ?>
					<div class="cs-challenge__body">
						<?php echo wp_kses_post( wpautop( $challenge_body ) ); ?>
					</div>
				<?php endif; ?>
			</div><!-- .cs-challenge__text -->

			<div class="cs-challenge__gallery">
				<?php
				foreach ( $mockups as $i => $mockup ) :
					if ( ! $mockup ) {
						continue;
					}
					$num = $i + 1;
					?>
					<figure class="cs-mockup cs-mockup--<?php echo esc_attr( $num ); ?>">
						<img src="<?php echo esc_url( $mockup ); ?>"
						     alt="<?php
								/* translators: %d: mockup number */
								echo esc_attr( sprintf( __( 'Website mockup %d', 'itnw-woodbine' ), $num ) );
								?>"
						     loading="lazy" />
					</figure>
				<?php endforeach; ?>
			</div><!-- .cs-challenge__gallery -->

		</div><!-- .cs-challenge__inner -->
	</section><!-- .cs-challenge -->

</main><!-- #primary -->

<?php
get_footer();