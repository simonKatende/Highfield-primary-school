<?php
/**
 * 404 Error Page
 *
 * @package Highfield_Primary
 */

get_header();
?>

<div class="container">
	<div class="page-content">
		<h1><?php esc_html_e( 'Page Not Found', 'highfield-primary' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for does not exist.', 'highfield-primary' ); ?></p>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn"><?php esc_html_e( 'Return to Home', 'highfield-primary' ); ?></a></p>
	</div>
</div>

<?php
get_footer();
