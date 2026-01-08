<?php
/**
 * Template Name: Gallery
 * Template Post Type: page
 *
 * @package Highfield_Primary
 */

get_header();
?>

<div class="container">
	<div class="page-content">
		
		<h1><?php the_title(); ?></h1>

		<p>Browse through our gallery to see glimpses of school life, classroom activities, and co-curricular programs at Highfield Primary School.</p>

		<!-- Gallery Grid -->
		<div class="gallery-grid">
			<!-- Classroom Activities -->
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/IMG_0881-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/@1-53-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/IMG_1041.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>

			<!-- School Environment -->
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/IMG_2801-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/DSC_4872.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/DSC_4852.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>

			<!-- Co-Curricular Activities -->
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/MDD-festival-24.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/MDD-festival-18.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/DSC_4829.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>

			<!-- Additional Placeholders -->
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( 'uploads/2026/01/DSC_4795.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/@1-82-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
			<div class="gallery-item">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/MDD-festival-26.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
		</div>

	</div>
</div>

<?php
get_footer();
