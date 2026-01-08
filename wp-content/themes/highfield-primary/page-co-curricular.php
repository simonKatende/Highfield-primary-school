<?php
/**
 * Template Name: Co-Curricular Activities
 * Template Post Type: page
 *
 * @package Highfield_Primary
 */

get_header();
?>

<div class="container">
	<div class="page-content">
		
		<h1><?php the_title(); ?></h1>

		<p>At Highfield Primary School, we believe that education extends beyond the classroom. Our co-curricular activities provide opportunities for learners to develop confidence, teamwork, and discipline while exploring their talents and interests.</p>

		<!-- Music, Dance and Drama -->
		<section class="section">
			<h2>Music, Dance and Drama (MDD)</h2>
			<p>Our MDD program allows learners to express themselves creatively through music, dance, and dramatic arts. This program helps students develop self-confidence, stage presence, and cultural appreciation. Participation in MDD activities enhances communication skills and fosters a sense of achievement.</p>
			<div style="margin-top: 30px; max-width: 600px;">
			<img src="<?php echo esc_url( content_url( '/uploads/2026/01/MDD-festival-24.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
			</div>
		</section>

		<!-- Sports -->
		<section class="section">
			<h2>Sports</h2>
			<p>Physical activity is an essential part of our educational program. Through organized sports, learners develop physical fitness, teamwork, discipline, and good sportsmanship.</p>

			<div class="section">
				<h3>Football</h3>
				<p>Our football program promotes physical fitness, teamwork, and strategic thinking. Students learn to work together toward common goals while developing coordination and endurance.</p>
				<div style="margin-top: 30px; max-width: 600px;">
				<img src="<?php echo esc_url( content_url( '/uploads/2026/01/DSC_4829.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
				</div>
			</div>

			<div class="section">
				<h3>Netball</h3>
				<p>Netball teaches precision, teamwork, and quick decision-making. The sport helps learners develop coordination, communication, and cooperation skills.</p>
				<div style="margin-top: 30px; max-width: 600px;">
				<img src="<?php echo esc_url( content_url( '/uploads/2026/01/DSC_4852.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
				</div>
			</div>

			<div class="section">
				<h3>Volleyball</h3>
				<p>Volleyball emphasizes teamwork, communication, and physical agility. Students learn the importance of collaboration and supporting one another in achieving shared objectives.</p>
				<div style="margin-top: 30px; max-width: 600px;">
				<img src="<?php echo esc_url( content_url( '/uploads/2026/01/DSC_4860.JPG-scaled.jpg' ) ); ?>" alt="Classroom Activity 1">
				</div>
			</div>
		</section>

		<!-- Benefits -->
		<section class="section">
			<h2>Benefits of Co-Curricular Activities</h2>
			<p>Our co-curricular programs contribute to:</p>
			<ul>
				<li><strong>Confidence:</strong> Learners gain self-assurance through participation and achievement in various activities.</li>
				<li><strong>Teamwork:</strong> Students learn to collaborate, support teammates, and work toward common goals.</li>
				<li><strong>Discipline:</strong> Regular practice and participation instill time management, commitment, and self-discipline.</li>
				<li><strong>Holistic Development:</strong> These activities complement academic learning, contributing to well-rounded personal growth.</li>
			</ul>
		</section>

	</div>
</div>

<?php
get_footer();
