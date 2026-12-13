<?php
/**
 * Footer dokumen.
 *
 * @package Simpel
 */

?>
	</main>

	<?php get_template_part( 'template-parts/footer/site-footer' ); ?>
</div>

<?php
if ( simpel_get_option( 'back_to_top' ) ) {
	get_template_part( 'template-parts/components/back-to-top' );
}

wp_footer();
?>
</body>
</html>
