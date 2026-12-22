<?php
/**
 * Template Part: Contact & FAQ Section
 * Unified Contact page section editable directly from WordPress Pages -> Edit Contact
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
$contact_page = get_page_by_path( 'contact' );
if ( ! $post_id || get_post_field( 'post_name', $post_id ) !== 'contact' ) {
	if ( $contact_page ) {
		$post_id = $contact_page->ID;
	}
}
$opts = get_option( 'giftland_contact_settings', array() );
$contact_status = isset( $_GET['contact_status'] ) ? sanitize_key( wp_unslash( $_GET['contact_status'] ) ) : '';

// Read customizable fields from Contact page meta or stored settings (outside Customizer)
$hero_title    = get_post_meta( $post_id, '_giftland_contact_hero_title', true ) ?: ( $opts['_giftland_contact_hero_title'] ?? 'Contact Our Gifting Concierge' );
$hero_subtitle = get_post_meta( $post_id, '_giftland_contact_hero_subtitle', true ) ?: ( $opts['_giftland_contact_hero_subtitle'] ?? 'We’re here to assist with custom corporate hampers, order inquiries, and personal gifting advice.' );

$phone_title   = get_post_meta( $post_id, '_giftland_contact_phone_title', true ) ?: ( $opts['_giftland_contact_phone_title'] ?? 'Call Our Gifting Team' );
$phone         = giftland_resolve_contact_phone( get_post_meta( $post_id, '_giftland_contact_phone', true ) ?: ( $opts['_giftland_contact_phone'] ?? giftland_default_contact_details()['phone'] ) );
$phone_desc    = get_post_meta( $post_id, '_giftland_contact_phone_desc', true ) ?: ( $opts['_giftland_contact_phone_desc'] ?? 'Speak directly with a personal concierge.' );

$email_title   = get_post_meta( $post_id, '_giftland_contact_email_title', true ) ?: ( $opts['_giftland_contact_email_title'] ?? 'Email & Inquiries' );
$email         = giftland_resolve_contact_email( get_post_meta( $post_id, '_giftland_contact_email', true ) ?: ( $opts['_giftland_contact_email'] ?? giftland_default_contact_details()['email'] ) );
$email_desc    = get_post_meta( $post_id, '_giftland_contact_email_desc', true ) ?: ( $opts['_giftland_contact_email_desc'] ?? 'We respond within 2 to 4 business hours.' );

$addr_title    = get_post_meta( $post_id, '_giftland_contact_address_title', true ) ?: ( $opts['_giftland_contact_address_title'] ?? 'Visit Our Showroom' );
$addr          = giftland_resolve_contact_address( get_post_meta( $post_id, '_giftland_contact_address', true ) ?: ( $opts['_giftland_contact_address'] ?? giftland_default_contact_details()['address'] ) );
$addr_desc     = get_post_meta( $post_id, '_giftland_contact_address_desc', true ) ?: ( $opts['_giftland_contact_address_desc'] ?? 'Our gifting studio in Hetauda serves customers across Nepal.' );

$form_badge    = get_post_meta( $post_id, '_giftland_contact_form_badge', true ) ?: ( $opts['_giftland_contact_form_badge'] ?? 'Send a Message' );
$form_title    = get_post_meta( $post_id, '_giftland_contact_form_title', true ) ?: ( $opts['_giftland_contact_form_title'] ?? 'How Can We Help You Celebrate?' );
$form_desc     = get_post_meta( $post_id, '_giftland_contact_form_desc', true ) ?: ( $opts['_giftland_contact_form_desc'] ?? 'Whether you need a custom corporate gift hamper or advice on a personalized gift, we’re here to assist.' );

$faq_badge     = get_post_meta( $post_id, '_giftland_contact_faq_badge', true ) ?: ( $opts['_giftland_contact_faq_badge'] ?? 'Common Questions' );
$faq_title     = get_post_meta( $post_id, '_giftland_contact_faq_title', true ) ?: ( $opts['_giftland_contact_faq_title'] ?? 'Frequently Asked Questions' );

$help_title    = get_post_meta( $post_id, '_giftland_contact_help_title', true ) ?: ( $opts['_giftland_contact_help_title'] ?? 'Need a quick custom recommendation?' );
$help_desc     = giftland_resolve_help_copy( get_post_meta( $post_id, '_giftland_contact_help_desc', true ) ?: ( $opts['_giftland_contact_help_desc'] ?? giftland_default_contact_details()['help'] ) );

// Query FAQs from giftland_faq CPT
$faq_query = new WP_Query( array(
	'post_type'      => 'giftland_faq',
	'posts_per_page' => 10,
	'post_status'    => 'publish',
) );
?>

  <!-- Page Header -->
  <header class="page-header-banner">
    <div class="container text-center">
      <h1 class="h2 fw-bold text-white mb-2"><?php echo esc_html( $hero_title ); ?></h1>
      <?php if ( ! empty( $hero_subtitle ) ) : ?>
        <p class="text-white mb-3 mx-auto" style="max-width: 650px;"><?php echo esc_html( $hero_subtitle ); ?></p>
      <?php endif; ?>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Contact</li>
        </ol>
      </nav>
    </div>
  </header>

  <?php
  // WordPress Page Content (Editable directly via WordPress Page Editor)
  $page_content = get_post_field( 'post_content', $post_id );
  if ( ! empty( trim( $page_content ) ) ) :
  ?>
  <div class="container my-4">
    <div class="p-4 p-md-5 bg-white rounded-gl-md border shadow-gl-sm">
      <?php echo apply_filters( 'the_content', $page_content ); ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Contact & FAQ Body -->
  <main class="container my-5">
    <!-- Contact Info Cards -->
    <div class="row g-4 mb-5">
      <!-- Phone Card -->
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-gl-md border shadow-gl-sm text-center h-100">
          <div class="perk-icon mx-auto mb-3">
            <i class="bi bi-telephone-inbound"></i>
          </div>
          <h5 class="fw-bold mb-1"><?php echo esc_html( $phone_title ); ?></h5>
          <p class="text-muted small mb-2"><?php echo esc_html( $phone_desc ); ?></p>
          <a href="<?php echo esc_url( giftland_phone_tel_url( $phone ) ); ?>" class="fw-bold text-primary-custom fs-6"><?php echo esc_html( giftland_format_phone_display( $phone ) ); ?></a>
        </div>
      </div>

      <!-- Email Card -->
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-gl-md border shadow-gl-sm text-center h-100">
          <div class="perk-icon mx-auto mb-3">
            <i class="bi bi-envelope-open"></i>
          </div>
          <h5 class="fw-bold mb-1"><?php echo esc_html( $email_title ); ?></h5>
          <p class="text-muted small mb-2"><?php echo esc_html( $email_desc ); ?></p>
          <a href="<?php echo esc_url( 'mailto:' . sanitize_email( $email ) ); ?>" class="fw-bold text-primary-custom fs-6"><?php echo esc_html( $email ); ?></a>
        </div>
      </div>

      <!-- Showroom Card -->
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-gl-md border shadow-gl-sm text-center h-100">
          <div class="perk-icon mx-auto mb-3">
            <i class="bi bi-shop"></i>
          </div>
          <h5 class="fw-bold mb-1"><?php echo esc_html( $addr_title ); ?></h5>
          <p class="text-muted small mb-2"><?php echo esc_html( $addr_desc ); ?></p>
          <span class="fw-bold text-dark fs-6"><?php echo esc_html( $addr ); ?></span>
        </div>
      </div>
    </div>

    <!-- Contact Form & FAQs -->
    <div class="row g-5">
      <!-- Left: Form -->
      <div class="col-lg-6">
        <div class="bg-white p-4 p-md-5 rounded-gl-md border shadow-gl-sm">
          <span class="badge-pill-soft bg-primary-subtle-custom mb-2 d-inline-block"><?php echo esc_html( $form_badge ); ?></span>
          <h3 class="h4 fw-bold mb-3"><?php echo esc_html( $form_title ); ?></h3>
          <p class="text-muted small mb-4">
            <?php echo esc_html( $form_desc ); ?>
          </p>

          <form id="giftlandContactForm" method="post" action="<?php echo esc_url( get_permalink( $post_id ) . '#giftlandContactForm' ); ?>" onsubmit="handleContactSubmission(event)">
            <input type="hidden" name="action" value="giftland_submit_contact">
            <input type="hidden" name="gl_contact_submit" value="1">
            <input type="hidden" name="security" value="<?php echo esc_attr( wp_create_nonce( 'giftland_contact_nonce' ) ); ?>">
            <div class="d-none" aria-hidden="true">
              <label for="contactCompany">Company</label>
              <input type="text" id="contactCompany" name="company" tabindex="-1" autocomplete="off">
            </div>
            <?php if ( 'success' === $contact_status ) : ?>
              <div class="alert alert-success mb-3" role="status"><?php esc_html_e( 'Thank you! Your message has been sent to our gifting team. We will respond shortly.', 'giftland-thm' ); ?></div>
            <?php elseif ( 'error' === $contact_status ) : ?>
              <div class="alert alert-danger mb-3" role="alert"><?php esc_html_e( 'Your message could not be sent. Please check the form and try again, or contact us on WhatsApp.', 'giftland-thm' ); ?></div>
            <?php endif; ?>
            <div id="contactFormFeedback" class="alert d-none mb-3" role="alert"></div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="contactName">Your Full Name *</label>
                <input type="text" id="contactName" name="sender_name" class="form-control" placeholder="e.g. Sita Sharma" required maxlength="80" autocomplete="name">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="contactEmail">Email Address *</label>
                <input type="email" id="contactEmail" name="sender_email" class="form-control" placeholder="you@example.com" required maxlength="120" autocomplete="email">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="contactPhone">Phone Number</label>
                <input type="tel" id="contactPhone" name="sender_phone" class="form-control" placeholder="+977 98XXXXXXXX" maxlength="30" autocomplete="tel">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="contactSubject">Inquiry Topic</label>
                <select id="contactSubject" name="inquiry_subject" class="form-select">
                  <option value="Custom Hamper Inquiry">Custom Hamper Inquiry</option>
                  <option value="Corporate / Bulk Order">Corporate / Bulk Order</option>
                  <option value="Order Tracking / Delivery">Order Tracking / Delivery</option>
                  <option value="General Questions">General Questions</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small fw-bold" for="contactMessage">Your Message *</label>
                <textarea id="contactMessage" name="inquiry_message" class="form-control" rows="4" placeholder="Tell us about the celebration, recipient preferences, or any specific delivery requests..." required maxlength="5000"></textarea>
              </div>
              <div class="col-12 mt-4">
                <button type="submit" id="btnContactSubmit" class="btn btn-gl-primary btn-lg w-100">
                  <i class="bi bi-send me-1"></i> Send Concierge Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Right: FAQs Accordion -->
      <div class="col-lg-6">
        <span class="badge-pill-soft bg-primary-subtle-custom mb-2 d-inline-block"><?php echo esc_html( $faq_badge ); ?></span>
        <h3 class="h4 fw-bold mb-4"><?php echo esc_html( $faq_title ); ?></h3>

        <div class="accordion accordion-gl" id="faqAccordion">
          <?php
          if ( $faq_query->have_posts() ) :
            $faq_idx = 0;
            while ( $faq_query->have_posts() ) :
              $faq_query->the_post();
              $faq_idx++;
              $is_first = ( $faq_idx === 1 );
              ?>
              <div class="accordion-item">
                <h2 class="accordion-header" id="heading<?php echo esc_attr( $faq_idx ); ?>">
                  <button class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo esc_attr( $faq_idx ); ?>" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
                    <?php the_title(); ?>
                  </button>
                </h2>
                <div id="collapse<?php echo esc_attr( $faq_idx ); ?>" class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    <?php the_content(); ?>
                  </div>
                </div>
              </div>
              <?php
            endwhile;
            wp_reset_postdata();
          else :
            // Graceful default FAQs
            $default_faqs = array(
              array(
                'q' => 'How does free gift wrapping work?',
                'a' => 'Every single item purchased at GiftLand automatically qualifies for our signature complimentary gift packaging. We hand-wrap each gift box with textured luxury paper, hand-tied satin ribbon, and an optional custom greeting card containing your personalized message.',
              ),
              array(
                'q' => 'Can I schedule delivery for a future celebration date?',
                'a' => 'Absolutely! During checkout, simply specify your preferred delivery date in the gift notes, or contact our concierge team. We will dispatch the package exactly so it arrives right on their special day.',
              ),
              array(
                'q' => 'Do you offer bulk orders for corporate gifting?',
                'a' => 'Yes! We specialize in tailored corporate hampers for employee recognition, clients, and holiday parties. We can incorporate your custom corporate branding, logo ribbon, and personalized laser engraving. Contact us for custom tier pricing.',
              ),
              array(
                'q' => 'What happens if the recipient is not home when delivered?',
                'a' => 'Our courier partners leave the package in a secure, weather-protected spot and immediately send photo delivery confirmation via SMS and email. If a signature is required, redelivery will be attempted the next day.',
              ),
              array(
                'q' => 'Can I include a custom handwritten or printed card?',
                'a' => 'Yes! Every hamper includes a complimentary heavyweight card. You can write your custom message (up to 200 characters) on any product page or during checkout, and our artisans will print or handwrite it beautifully.',
              ),
            );

            foreach ( $default_faqs as $i => $df ) :
              $is_first = ( $i === 0 );
              ?>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingDefault<?php echo esc_attr( $i ); ?>">
                  <button class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDefault<?php echo esc_attr( $i ); ?>" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
                    <?php echo esc_html( $df['q'] ); ?>
                  </button>
                </h2>
                <div id="collapseDefault<?php echo esc_attr( $i ); ?>" class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    <?php echo esc_html( $df['a'] ); ?>
                  </div>
                </div>
              </div>
              <?php
            endforeach;
          endif;
          ?>
        </div>

        <!-- Concierge Help Card -->
        <div class="mt-4 p-4 rounded-gl-md bg-primary-subtle-custom border border-danger-subtle d-flex align-items-center gap-3">
          <div class="fs-1 text-primary-custom">
            <i class="bi bi-chat-heart-fill"></i>
          </div>
          <div>
            <h6 class="fw-bold mb-1 text-dark"><?php echo esc_html( $help_title ); ?></h6>
            <p class="small text-muted mb-0"><?php echo esc_html( $help_desc ); ?></p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    function handleContactSubmission(e) {
      e.preventDefault();
      const form = e.target;
      const btn = document.getElementById('btnContactSubmit');
      const feedback = document.getElementById('contactFormFeedback');
      if (btn && btn.disabled) return;

      const showContactFeedback = (message, isSuccess) => {
        if (!feedback) {
          if (typeof showToast === 'function') {
            showToast(isSuccess ? 'Message Sent!' : 'Message Not Sent', message, isSuccess ? 'bi-check-circle-fill' : 'bi-exclamation-triangle');
          } else {
            alert(message);
          }
          return;
        }
        feedback.textContent = message;
        feedback.className = 'alert mb-3 ' + (isSuccess ? 'alert-success' : 'alert-danger');
        feedback.classList.remove('d-none');
      };

      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending Message...';
      }
      if (feedback) feedback.classList.add('d-none');

      const formData = new FormData(form);
      const ajaxUrl = (typeof giftland_vars !== 'undefined' && giftland_vars.ajax_url) ? giftland_vars.ajax_url : '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>';

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json().then(data => ({ ok: res.ok, data })))
      .then(result => {
        if (result.ok && result.data && result.data.success) {
          form.reset();
          const message = result.data.data && result.data.data.message
            ? result.data.data.message
            : 'Thank you! Your message has been sent. We will respond shortly.';
          showContactFeedback(message, true);
          if (typeof showToast === 'function') {
            showToast('Message Sent!', message, 'bi-check-circle-fill');
          }
        } else {
          const message = result.data && result.data.data && result.data.data.message
            ? result.data.data.message
            : 'Your message could not be sent. Please check the form and try again.';
          showContactFeedback(message, false);
        }
      })
      .catch(err => {
        console.error(err);
        showContactFeedback('We could not send your message due to a connection problem. Please try again or contact us on WhatsApp. Your message has not been cleared.', false);
      })
      .finally(() => {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-send me-1"></i> Send Concierge Message';
        }
      });
    }
  </script>
