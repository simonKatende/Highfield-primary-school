<?php
/**
 * Archive Template (if blog is enabled)
 *
 * @package Highfield_Primary
 */

get_header();
?>

<div class="container">
	<div class="page-content">
		<header class="page-header">
			<h1><?php the_archive_title(); ?></h1>
		</header>

		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'section' ); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="entry-meta">
						<span class="posted-on"><?php echo get_the_date(); ?></span>
					</div>
					<div class="entry-content">
						<?php the_excerpt(); ?>
					</div>
				</article>
				<?php
			endwhile;

			// Pagination
			the_posts_navigation();
		else :
			?>
			<p><?php esc_html_e( 'No posts found.', 'highfield-primary' ); ?></p>
			<?php
		endif;
		?>
	</div>
</div>

<?php
get_footer();
