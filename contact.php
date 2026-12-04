<?php
/*
Template Name: Contact Page
*/

// ── Form Processing Logic ──────────────────────────────────────────────────
$ct_errors  = array();$ct_success = false;

if ( isset( $_POST['ct_submit'] ) ) {

	if ( ! isset( $_POST['ct_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['ct_nonce'] ), 'pba_contact_form' ) ) {$ct_errors[] = __( 'Security check failed. Please refresh the page and try again.', 'pba' );
	} elseif ( ! empty( $_POST['ct_hp'] ) ) {
		// Honeypot triggered — silently accept without emailing.
		$ct_success = true;
	} else {
		$ct_name     = isset( $_POST['ct_name'] )     ? sanitize_text_field( wp_unslash( $_POST['ct_name'] ) )     : '';
		$ct_email    = isset( $_POST['ct_email'] )    ? sanitize_email( wp_unslash( $_POST['ct_email'] ) )        : '';
		$ct_phone    = isset( $_POST['ct_phone'] )    ? sanitize_text_field( wp_unslash( $_POST['ct_phone'] ) )    : '';
		$ct_category = isset( $_POST['ct_category'] ) ? sanitize_text_field( wp_unslash( $_POST['ct_category'] ) ) : '';
		$ct_message  = isset( $_POST['ct_message'] )  ? sanitize_textarea_field( wp_unslash( $_POST['ct_message'] ) ) : '';

		if ( '' === $ct_name ) {
			$ct_errors[] = __( 'Please enter your name.', 'pba' );
		}
		if ( '' === $ct_email || ! is_email( $ct_email ) ) {
			$ct_errors[] = __( 'Please enter a valid email address.', 'pba' );
		}
		if ( '' === $ct_category ) {
			$ct_errors[] = __( 'Please select what we can help you with.', 'pba' );
		}

		if ( empty( $ct_errors ) ) {
			$to      = 'support@gopbacademy.com';
			$subject = sprintf( __( 'New Contact Form Submission from %s', 'pba' ), $ct_name );
			$body    = "New contact form submission:\n\n"
				. "Name: {$ct_name}\n"
				. "Email: {$ct_email}\n"
				. "Phone: {$ct_phone}\n"
				. "Category: {$ct_category}\n\n"
				. "Message:\n{$ct_message}\n";
			$headers = array(
				'Content-Type: text/plain; charset=UTF-8',
				'From: PB Academy <noreply@gopbacademy.com>',
				'Reply-To: ' . $ct_name . ' <' . $ct_email . '>',
			);

			$ct_success = (bool) wp_mail( $to, $subject, $body, $headers );

			// ── HubSpot CRM API Integration ──
			if ( $ct_success ) {
				$email_var = $ct_email;
				$name_var  = $ct_name;
				$phone_var = $ct_phone;

				$hubspot_token = defined( 'PBA_HUBSPOT_TOKEN' ) ? PBA_HUBSPOT_TOKEN : '';
				if ( ! empty( $hubspot_token ) && ! empty( $email_var ) ) {
					$name_parts = explode( ' ', trim( $name_var ), 2 );
					$hs_first   = $name_parts[0];
					$hs_last    = isset( $name_parts[1] ) ? $name_parts[1] : '';

					$contact_properties = array(
						'email'          => $email_var,
						'firstname'      => $hs_first,
						'lifecyclestage' => 'lead',
					);
					if ( ! empty( $hs_last ) )  $contact_properties['lastname'] = $hs_last;
					if ( ! empty( $phone_var ) ) $contact_properties['phone']    = $phone_var;

					// Compile form details into the HubSpot 'message' property
					$hs_message  = "SOURCE: Contact Form\n";
					$hs_message .= "Category: {$ct_category}\n";
					$hs_message .= "Message: {$ct_message}";
					$contact_properties['message'] = $hs_message;

					$payload = json_encode( array( 'properties' => $contact_properties ) );

					$ch = curl_init( 'https://api.hubapi.com/crm/v3/objects/contacts' );
					curl_setopt_array( $ch, array(
						CURLOPT_POST           => true,
						CURLOPT_POSTFIELDS     => $payload,
						CURLOPT_HTTPHEADER     => array( 'Authorization: Bearer ' . $hubspot_token, 'Content-Type: application/json' ),
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_TIMEOUT        => 5,
					) );
					$hs_response  = curl_exec( $ch );
					$hs_http_code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
					curl_close( $ch );

					if ( 409 === $hs_http_code && ! empty( $hs_response ) ) {
						$hs_data = json_decode( $hs_response, true );
						if ( ! empty( $hs_data['message'] ) && preg_match( '/Existing ID:\s*(\d+)/i', $hs_data['message'], $hs_matches ) ) {
							$patch_ch = curl_init( 'https://api.hubapi.com/crm/v3/objects/contacts/' . $hs_matches[1] );
							curl_setopt_array( $patch_ch, array(
								CURLOPT_CUSTOMREQUEST  => 'PATCH',
								CURLOPT_POSTFIELDS     => $payload,
								CURLOPT_HTTPHEADER     => array( 'Authorization: Bearer ' . $hubspot_token, 'Content-Type: application/json' ),
								CURLOPT_RETURNTRANSFER => true,
								CURLOPT_TIMEOUT        => 5,
							) );
							curl_exec( $patch_ch );
							curl_close( $patch_ch );
						}
					}
				}
				// Clear fields so the form renders empty on success.
				$ct_name = $ct_email = $ct_phone = $ct_category = $ct_message = '';
				$_POST = array();
			}

			if ( ! $ct_success ) {$ct_errors[] = __( 'Sorry, something went wrong sending your message. Please email us directly or call us.', 'pba' );
			}
		}
	}
}
// ─────────────────────────────────────────────────────────────────────────────

get_header();
?>

<main class="contact-page pba-bg-pattern">

    <!-- ============================================================
         PHASE 1: REDESIGNED HERO SECTION (Static Image)
         ============================================================ -->
    <section class="ct-new-hero" data-mascot-msg="We'd love to hear from you! Send us a message or give us a call.">
        <img class="hero-video-bg" src="<?php echo get_template_directory_uri(); ?>/media/contact-hero-bg.webp" alt="Contact PB Academy" aria-hidden="true" style="object-fit: cover;">
        <div class="hero-container">
            <div class="hero-content anim-fade-up">
                
                <h1><span style="color: var(--navy);text-shadow: 0 2px 15px rgb(255 255 255 / 70%)!important;">CONTACT </span><br><span class="highlight program-hero-main" >PB ACADEMY</span></h1>
                
                <!-- <div class="ct-hero-tags" style="margin-top: 25px;">
                    <span class="ct-tag">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="var(--green)">
                            <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.47 11.47 0 003.59.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.47 11.47 0 00.57 3.59 1 1 0 01-.25 1.01z"/>
                        </svg>
                        Quick Response
                    </span>
                    <span class="ct-tag">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="var(--green)">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                        </svg>
                        Beginners Welcome
                    </span>
                </div> -->

                <!-- Quick-Jump Anchor Bar -->
                <div class="hero-quick-jump anim-fade-up" style="animation-delay: 1.1s;">
                    <span class="qj-label">Click To View More:</span>
                    <div class="qj-links">
                        <a href="#contact-info" class="qj-link">Contact Info</a>
                        <a href="#location-map" class="qj-link">Location &amp; Map</a>
                        <a href="#community" class="qj-link">Community</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         PHASE 2: MAIN CONTACT SPLIT (Info + Refactored Form)
         ============================================================ -->
    <section id="contact-info" class="contact-split container anim-fade-up" data-mascot-msg="Fill out the form below and our team will get right back to you.">
        <div class="contact-split-grid">

            <!-- LEFT: Get In Touch (Phone, Email, Web) -->
            <div class="ct-info-card">
                <div class="ct-card-header">
                    <h2 class="ct-section-title">Get In Touch</h2>
                    <div class="ct-title-line"></div>
                    <p class="ct-card-intro">We'd love to connect with you. Reach out via phone, email, or explore our site!</p>
                </div>
                <ul class="ct-contact-list">
                    <li class="ct-contact-item">
                        <div class="ct-ci-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div class="ct-ci-text">
                            <span class="ct-ci-label">Location / Address</span>
                            <a href="https://maps.google.com/?q=1375+Gateway+Blvd+Ste+545,+Boynton+Beach,+FL+33426" target="_blank" rel="noopener noreferrer" class="ct-ci-value">
                                1375 Gateway Blvd Ste 545<br>Boynton Beach, FL 33426
                            </a>
                        </div>
                    </li>
                    <li class="ct-contact-item">
                        <div class="ct-ci-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.47 11.47 0 003.59.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.47 11.47 0 00.57 3.59 1 1 0 01-.25 1.01z"/></svg>
                        </div>
                        <div class="ct-ci-text">
                            <span class="ct-ci-label">Phone</span>
                            <a href="tel:5618559500" class="ct-ci-value">561-855-9500</a>
                        </div>
                    </li>
                    <li class="ct-contact-item">
                        <div class="ct-ci-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div class="ct-ci-text">
                            <span class="ct-ci-label">Email</span>
                            <a href="mailto:info@gopbacademy.com" class="ct-ci-value">info@gopbacademy.com</a>
                        </div>
                    </li>
                    <li class="ct-contact-item">
                        <div class="ct-ci-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        </div>
                        <div class="ct-ci-text">
                            <span class="ct-ci-label">Website</span>
                            <a href="https://GoPBAcademy.com" target="_blank" class="ct-ci-value">GoPBAcademy.com</a>
                        </div>
                    </li>
                </ul>
                <div class="ct-social-strip" style="margin-top: auto;">
                    <p class="ct-social-label">Follow us</p>
                    <div class="ct-social-icons">
                        <a href="https://www.facebook.com/gopbacademy" target="_blank" rel="noopener noreferrer" class="ct-social-link si-fb" aria-label="Facebook">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/gopbacademy" target="_blank" rel="noopener noreferrer" class="ct-social-link si-ig" aria-label="Instagram">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/company/go-pickleball-academy/" target="_blank" rel="noopener noreferrer" class="ct-social-link si-li" aria-label="LinkedIn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Contact Form -->
            <div class="ct-form-card" id="ct-form">
                <div class="ct-card-header">
                    <h2 class="ct-section-title">Send Us a Message</h2>
                    <div class="ct-title-line"></div>
                </div>

                <?php if ( $ct_success ) : ?>
                    <div class="jt-alert jt-alert--success" role="status">
                        <?php esc_html_e( 'Thank you! Your message has been sent. We\'ll be in touch shortly.', 'pba' ); ?>
                    </div>
                <?php elseif ( ! empty( $ct_errors ) ) : ?>
                    <div class="jt-alert jt-alert--error" role="alert">
                        <ul>
                            <?php foreach ( $ct_errors as $ct_error ) : ?>
                                <li><?php echo esc_html( $ct_error ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="ct-form" action="<?php echo esc_url( get_permalink() ); ?>#ct-form" method="post" novalidate>
                    <?php wp_nonce_field( 'pba_contact_form', 'ct_nonce' ); ?>
                    <input type="text" name="ct_hp" value="" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;" tabindex="-1" autocomplete="off" aria-hidden="true">
                    
                    <div class="ct-form-row">
                        <div class="ct-form-group ct-form-group--full">
                            <label for="ct-name">Name <span aria-hidden="true">*</span></label>
                            <input type="text" id="ct-name" name="ct_name" placeholder="Your full name" required value="<?php echo isset($ct_name) ? esc_attr($ct_name) : ''; ?>">
                        </div>
                    </div>
                    <div class="ct-form-row">
                        <div class="ct-form-group">
                            <label for="ct-email">Email Address <span aria-hidden="true">*</span></label>
                            <input type="email" id="ct-email" name="ct_email" placeholder="you@example.com" required value="<?php echo isset($ct_email) ? esc_attr($ct_email) : ''; ?>">
                        </div>
                        <div class="ct-form-group">
                            <label for="ct-phone">Phone Number</label>
                            <input type="tel" id="ct-phone" name="ct_phone" placeholder="(561) 855-9500" value="<?php echo isset($ct_phone) ? esc_attr($ct_phone) : ''; ?>">
                        </div>
                    </div>
                    <div class="ct-form-row">
                        <div class="ct-form-group ct-form-group--full">
                            <label for="ct-category">What can we help you with? <span aria-hidden="true">*</span></label>
                            <select id="ct-category" name="ct_category" required>
                                <option value="" disabled selected>Select a topic...</option>
                                <option value="Lessons & Programs" <?php selected(isset($ct_category) && $ct_category === 'Lessons & Programs'); ?>>Lessons & Programs</option>
                                <option value="Core 4" <?php selected(isset($ct_category) && $ct_category === 'Core 4'); ?>>Core 4</option>
                                <option value="Instructor Question" <?php selected(isset($ct_category) && $ct_category === 'Instructor Question'); ?>>Instructor Question</option>
                                <option value="Events" <?php selected(isset($ct_category) && $ct_category === 'Events'); ?>>Events</option>
                                <option value="Retreats" <?php selected(isset($ct_category) && $ct_category === 'Retreats'); ?>>Retreats</option>
                                <option value="Beginner Manual" <?php selected(isset($ct_category) && $ct_category === 'Beginner Manual'); ?>>Beginner Manual</option>
                                <option value="Shop / Order" <?php selected(isset($ct_category) && $ct_category === 'Shop / Order'); ?>>Shop / Order</option>
                                <option value="Community / HOA / Country Club" <?php selected(isset($ct_category) && $ct_category === 'Community / HOA / Country Club'); ?>>Community / HOA / Country Club</option>
                                <option value="General Question" <?php selected(isset($ct_category) && $ct_category === 'General Question'); ?>>General Question</option>
                                <option value="Other" <?php selected(isset($ct_category) && $ct_category === 'Other'); ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="ct-form-row">
                        <div class="ct-form-group ct-form-group--full">
                            <label for="ct-message">Message</label>
                            <textarea id="ct-message" name="ct_message" rows="4" placeholder="How can we assist you today?"><?php echo isset($ct_message) ? esc_textarea($ct_message) : ''; ?></textarea>
                        </div>
                    </div>
                    <button type="submit" name="ct_submit" value="1" class="btn btn-green ct-submit-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        SEND MESSAGE
                    </button>
                </form>
            </div>

        </div>
    </section>

    <!-- ============================================================
         PHASE 3: FIND US — Location & Google Map Block
         ============================================================ -->
    <section id="location-map" class="ct-map-section container anim-fade-up" data-mascot-msg="Visit us at 1375 Gateway Blvd Ste 545 in Boynton Beach!">
        <div class="ct-map-header">
            <h2 class="ct-section-title">Find Us</h2>
            <div class="ct-title-line"></div>
            <p>1375 Gateway Blvd Ste 545, Boynton Beach, FL 33426 &mdash; centrally located and easy to reach from anywhere in Palm Beach County.</p>
        </div>
        <div class="ct-map-wrapper">
            <iframe
                title="PB Academy Location — 1375 Gateway Blvd Ste 545, Boynton Beach, FL 33426"
                src="https://maps.google.com/maps?q=1375+Gateway+Blvd+Ste+545,+Boynton+Beach,+FL+33426&amp;t=&amp;z=16&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        <div class="ct-map-tags">
            <span class="ct-map-tag">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="var(--green)"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                1375 Gateway Blvd Ste 545
            </span>
            <span class="ct-map-tag">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="var(--green)"><path d="M18.92 5.01C18.72 4.42 18.16 4 17.5 4h-11c-.66 0-1.21.42-1.42 1.01L3 11v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 6h10.29l1.04 3H5.81l1.04-3zM19 17H5v-5h14v5z"/><circle cx="7.5" cy="14.5" r="1.5"/><circle cx="16.5" cy="14.5" r="1.5"/></svg>
                Plenty of Parking
            </span>
            <span class="ct-map-tag">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="var(--green)"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                Boynton Beach, FL 33426
            </span>
        </div>
    </section>

    <!-- ============================================================
         PHASE 4: COMMUNITY / HOA CALLOUT
         ============================================================ -->
    <section id="community" class="container" style="padding-bottom: 80px;">
        <div class="ct-community-banner anim-fade-up">
            <div class="ct-cb-text">
                <h2>INTERESTED IN BRINGING PB ACADEMY TO YOUR COMMUNITY?</h2>
                <p>We partner with HOAs, country clubs, and local communities to build and manage world-class pickleball programs.</p>
            </div>
            <div class="ct-cb-action">
                <button id="trigger-community-contact" class="btn btn-outline-white">CONTACT US TO LEARN MORE</button>
            </div>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var commBtn = document.getElementById('trigger-community-contact');
    var categorySelect = document.querySelector('select[name="ct_category"]');
    var formSection = document.getElementById('ct-form');

    if(commBtn && categorySelect && formSection) {
        commBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Scroll to the contact form smoothly
            formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            
            // Auto-select the Community/HOA dropdown option
            categorySelect.value = 'Community / HOA / Country Club';
            
            // Provide a brief, accessible visual flash to show the user the field was updated
            categorySelect.style.transition = 'box-shadow 0.3s ease';
            categorySelect.style.boxShadow = '0 0 0 4px rgba(103, 155, 48, 0.4)';
            setTimeout(function() {
                categorySelect.style.boxShadow = 'none';
            }, 1500);
        });
    }
});
</script>

<?php get_footer(); ?>