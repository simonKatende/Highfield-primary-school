<?php
/**
 * Template Name: Contact Us
 * Template Post Type: page
 *
 * @package Highfield_Primary
 */

get_header();
?>

<div class="container">
	<div class="page-content">
		
		<h1><?php the_title(); ?></h1>

		<!-- Contact Information -->
		<div class="contact-info">
			<div class="contact-item">
				<strong>Physical Location</strong>
				<p>17km on Gayaza Zirobwe Road just 2km from Gayaza Town. Exactly opposite Makerere University Kabanyoro Farm.</p>
			</div>

			<div class="contact-item">
				<strong>Phone Numbers</strong>
				<p>+256 776-403561 <br>
				+256 752-403561 (WhatsApp)</p>
			</div>

			<div class="contact-item">
				<strong>Office Hours</strong>
				<p>Monday - Friday: 8:00 AM - 5:00 PM<br>
				Saturday: Closed<br>
				Sunday: 9:00 AM - 1:00 PM</p>
			</div>
		</div>

		<!-- Contact Form -->
		<div class="contact-form">
			<h2>Send us a Message</h2>
			<?php
			// Display success/error messages
			if ( isset( $_GET['contact'] ) ) {
				if ( 'success' === $_GET['contact'] ) {
					echo '<div class="form-message success">Thank you for your message. We will get back to you soon.</div>';
				} elseif ( 'error' === $_GET['contact'] ) {
					echo '<div class="form-message error">There was an error sending your message. Please try again.</div>';
				}
			}
			?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="highfield_contact_form">
				<?php wp_nonce_field( 'highfield_contact_form_action', 'highfield_contact_form_nonce' ); ?>
				
				<label for="contact_name">Name *</label>
				<input type="text" id="contact_name" name="contact_name" required>

				<label for="contact_email">Email *</label>
				<input type="email" id="contact_email" name="contact_email" required>

				<label for="contact_phone">Phone</label>
				<input type="tel" id="contact_phone" name="contact_phone">

				<label for="contact_message">Message *</label>
				<textarea id="contact_message" name="contact_message" rows="5" required></textarea>

				<button type="submit">Send Message</button><br><br>
			</form>
		</div>

		<!-- Google Map -->
<div class="map-container">
	<?php
	// Replace this iframe src with your Google Maps embed code
	?>
	<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3792.27791617802!2d32.597881199999996!3d0.46985659999999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177db3c822563033%3A0x650aab2b2f2730d2!2sHighfield%20Primary%20School!5e1!3m2!1sen!2sug!4v1767911774190!5m2!1sen!2sug" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
	</div>
</div>

<?php
get_footer();
