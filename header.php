<?php
/**
 * Header dokumen.
 *
 * @package Simpel
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="<?php echo esc_attr( implode( ' ', simpel_html_classes() ) ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> data-rest-base="<?php echo esc_url( rest_url() ); ?>" data-posts-per-page="<?php echo (int) get_option( 'posts_per_page', 6 ); ?>">

<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Lewati ke konten', 'simpel' ); ?></a>

<div id="page" class="flex min-h-screen flex-col">
	<?php
	if ( simpel_get_option( 'enable_top_bar' ) ) {
		get_template_part( 'template-parts/header/top-bar' );
	}
	?>
	<?php get_template_part( 'template-parts/header/site-header' ); ?>

	<main id="main" class="flex-1" tabindex="-1">
