<?php
/**
 * Home Page Template
 *
 * @package Highfield_Primary
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
	<div class="container">
		<div class="hero-content">
			<h1 class="hero-title"><?php bloginfo( 'name' ); ?></h1>
			<p class="hero-subtitle">Providing quality education with discipline, integrity, and academic excellence. A trusted institution committed to holistic learner development.</p>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact-us' ) ) ); ?>" class="btn">Visit the School</a>
		</div>
		<div class="hero-image">
			<?php
			// Placeholder for school image
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large' );
			} else {
				echo highfield_placeholder( 'image', 'School Building' );
			}
			?>
		</div>
	</div>
</section>

<!-- Short Introduction -->
<section class="intro-section">
	<div class="container">
		<div class="intro-text">
			<p>Highfield Primary School is dedicated to providing affordable quality education in a disciplined and nurturing environment. We are committed to fostering academic excellence while developing well-rounded individuals.</p>
		</div>
	</div>
</section>

<!-- Key Highlights -->
<section class="highlights-section">
	<div class="container">
		<h2 style="text-align: left; margin-bottom: 40px;">Why Choose Highfield Primary School</h2>
		<div class="highlights-grid">
			<div class="highlight-item">
				<div class="highlight-icon">✓</div>
				<div class="highlight-content">
					<h3>Licensed by Ministry of Education & Sports</h3>
					<p>Fully recognized and licensed educational institution.</p>
				</div>
			</div>
			<div class="highlight-item">
				<div class="highlight-icon">✓</div>
				<div class="highlight-content">
					<h3>UNEB Registered</h3>
					<p>Registered examination center for UNEB assessments.</p>
				</div>
			</div>
			<div class="highlight-item">
				<div class="highlight-icon">✓</div>
				<div class="highlight-content">
					<h3>Discipline & Academic Focus</h3>
					<p>Balanced approach to academic achievement and character development.</p>
				</div>
			</div>
			<div class="highlight-item">
				<div class="highlight-icon">✓</div>
				<div class="highlight-content">
					<h3>Affordable Quality Education</h3>
					<p>Excellence in education accessible to all families.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Call to Action -->
<section class="cta-section">
	<div class="container">
		<div class="cta-content">
			<h2>Get in Touch</h2>
			<p>We welcome you to visit our school and learn more about our programs. Contact us to schedule a visit or inquire about enrollment.</p>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact-us' ) ) ); ?>" class="btn">Contact Us</a>
		</div>
	</div>
</section>

<?php
get_footer();
