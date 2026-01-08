<?php
/**
 * Template Name: About the School
 * Template Post Type: page
 *
 * @package Highfield_Primary
 */

get_header();
?>

<div class="container">
	<div class="page-content">
		
		<!-- School Background -->
		<section class="section">
			<h2>School Background</h2>
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
			else :
				// Placeholder for approved paragraph
				?>
				<p>[PLACEHOLDER: School Background paragraph - To be provided]</p>
				<?php
			endif;
			?>
		</section>

		<!-- Vision -->
		<section class="section">
			<h2>Vision</h2>
			<p>To become one of the leading producers of responsible, productive and God-fearing citizens who are prepared to meet and deal with the challenges of today and tomorrow.</p>
		</section>

		<!-- Mission -->
		<section class="section">
			<h2>Mission</h2>
			<p>We exist to produce responsible, hardworking and God-fearing citizens who are self-reliant with ability to respond to the challenges of society.</p>
		</section>

		<!-- Core Values -->
		<section class="section">
			<h2>Core Values</h2>
			<ul class="core-values-list">
				<li>God-fearing</li>
				<li>Commitment</li>
				<li>Reliability</li>
				<li>Integrity</li>
				<li>Academic Excellence</li>
			</ul>
		</section>

		<!-- Main Goal -->
		<section class="section">
			<h2>Main Goal of the Institution</h2>
			<p>To provide accessible, quality primary education that combines academic rigor with character formation, ensuring every learner reaches their full potential in a supportive and disciplined environment.</p>
		</section>

	</div>
</div>

<?php
get_footer();
