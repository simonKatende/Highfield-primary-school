<?php
/**
 * Main template file (fallback)
 *
 * @package Highfield_Primary
 */

get_header();
?>

<div class="container">
	<div class="page-content">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<h1 class="entry-title"><?php the_title(); ?></h1>
					</header>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
		endif;
		?>
	</div>
</div>

<?php
get_footer();
