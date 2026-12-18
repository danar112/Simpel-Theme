<?php
/**
 * Hero Section (from Customizer options).
 *
 * @package Simpel
 */

$hero_title       = get_theme_mod( 'hero_title', '' );
$hero_description = get_theme_mod( 'hero_description', '' );
$hero_button_text = get_theme_mod( 'hero_button_text', '' );
$hero_button_url  = get_theme_mod( 'hero_button_url', '' );
$hero_bg          = get_theme_mod( 'hero_background', '#ffffff' );
?>

<div class="container-page py-10 lg:py-14">
	<div class="<?php echo esc_attr( simpel_layout_class() ); ?>">
		<div class="layout-main">
			<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

			<header class="hero-header mb-8">
				<h1 class="hero-title"><?php echo wp_kses_post( $hero_title ); ?></h1>
				<?php if ( $hero_description ) : ?>
					<div class="hero-description"><?php echo wp_kses_post( $hero_description ); ?></div>
				<?php endif; ?>
				<?php if ( $hero_button_text && $hero_button_url ) : ?>
					<a class="btn" href="<?php echo esc_url( $hero_button_url ); ?>"><?php echo esc_html( $hero_button_text ); ?></a>
				<?php endif; ?>
			</header>
		</div>
	</div>
</div>
