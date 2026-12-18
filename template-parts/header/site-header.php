<?php
/**
 * Header situs: branding, navigasi, dan aksi.
 *
 * @package Simpel
 */

$simpel_sticky = simpel_get_option( 'sticky_header' ) ? ' is-sticky' : '';
?>
<header id="masthead" class="site-header<?php echo esc_attr( $simpel_sticky ); ?>">
	<div class="container-page header-inner">
		<?php get_template_part( 'template-parts/header/branding' ); ?>

		<nav class="main-navigation" aria-label="<?php esc_attr_e( 'Menu utama', 'simpel' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'nav-list',
					'depth'          => 2,
					'fallback_cb'    => 'simpel_nav_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<?php
			if ( simpel_get_option( 'dark_mode' ) ) {
				get_template_part( 'template-parts/components/dark-toggle' );
			}

			get_search_form();
			?>

			<button
				type="button"
				class="icon-button menu-toggle"
				aria-expanded="false"
				aria-controls="mobile-navigation"
				data-label-open="<?php esc_attr_e( 'Buka menu', 'simpel' ); ?>"
				data-label-close="<?php esc_attr_e( 'Tutup menu', 'simpel' ); ?>"
				aria-label="<?php esc_attr_e( 'Buka menu', 'simpel' ); ?>"
			>
				<span class="icon-menu"><?php simpel_icon( 'menu' ); ?></span>
				<span class="icon-close"><?php simpel_icon( 'close' ); ?></span>
			</button>
		</div>
	</div>

	<div id="mobile-navigation" class="mobile-navigation" hidden>
		<div class="container-page pb-6">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'mobile-menu',
					'menu_class'     => 'mobile-nav-list',
					'depth'          => 2,
					'fallback_cb'    => 'simpel_nav_fallback',
				)
			);
			?>
			<?php get_search_form(); ?>
		</div>
	</div>
</header>
