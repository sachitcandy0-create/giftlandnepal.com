<?php
/**
 * Template Name: My Account Page
 *
 * Guest order hub. Checkout is guest/WhatsApp based, so this page gives
 * customers a place to look up order status and contact the gifting team.
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

  <header class="page-header-banner">
    <div class="container text-center">
      <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold mb-2">Guest Checkout</span>
      <h1 class="h2 fw-bold text-white mb-2">My Account</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">My Account</li>
        </ol>
      </nav>
    </div>
  </header>

  <main class="container my-5">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="bg-white p-4 p-md-5 rounded-gl-md border shadow-gl-sm h-100">
          <h2 class="h4 fw-bold mb-2">Track Your Order</h2>
          <p class="text-muted small mb-4">GiftLand uses guest checkout, so there is no password to remember. Enter your order number and checkout email to see the latest status.</p>

          <form id="giftlandAccountTrackForm" class="row g-3" novalidate>
            <input type="hidden" name="action" value="giftland_track_order">
            <input type="hidden" name="security" value="<?php echo esc_attr( wp_create_nonce( 'giftland_track_nonce' ) ); ?>">
            <div class="col-md-6">
              <label class="form-label small fw-bold" for="accountOrderNumber">Order Number *</label>
              <input type="text" class="form-control" id="accountOrderNumber" name="order_number" placeholder="GL-261221-1234" required maxlength="40" autocomplete="off">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold" for="accountOrderEmail">Email Address *</label>
              <input type="email" class="form-control" id="accountOrderEmail" name="order_email" placeholder="you@example.com" required maxlength="120" autocomplete="email">
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-gl-primary px-4">
                <i class="bi bi-search me-1"></i> Track Order
              </button>
            </div>
          </form>

          <div id="accountTrackFeedback" class="alert d-none mt-4 mb-0" role="status" aria-live="polite"></div>
          <div id="accountTrackResult" class="mt-4 d-none"></div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="d-flex flex-column gap-3 h-100">
          <div class="bg-white p-4 rounded-gl-md border shadow-gl-sm">
            <h3 class="h6 fw-bold mb-2"><i class="bi bi-bag-heart text-primary-custom me-2"></i> Saved Wishlist</h3>
            <p class="small text-muted mb-3">Your wishlist is saved on this device. Sign in is not required.</p>
            <a href="<?php echo esc_url( home_url( '/wishlist' ) ); ?>" class="btn btn-gl-outline btn-sm">Open Wishlist</a>
          </div>
          <div class="bg-white p-4 rounded-gl-md border shadow-gl-sm">
            <h3 class="h6 fw-bold mb-2"><i class="bi bi-whatsapp text-success me-2"></i> Order &amp; Delivery Help</h3>
            <p class="small text-muted mb-3">Our gifting team can help with order changes, delivery dates and custom hampers on WhatsApp.</p>
            <a href="<?php echo esc_url( giftland_get_whatsapp_url( 'Hello GiftLand, I need help with my order.' ) ); ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm"><i class="bi bi-whatsapp me-1"></i> Chat on WhatsApp</a>
          </div>
          <div class="bg-white p-4 rounded-gl-md border shadow-gl-sm">
            <h3 class="h6 fw-bold mb-2"><i class="bi bi-envelope text-primary-custom me-2"></i> Email Us</h3>
            <?php $account_email = giftland_default_contact_details()['email']; ?>
            <a href="mailto:<?php echo esc_attr( $account_email ); ?>" class="small fw-semibold text-primary-custom"><?php echo esc_html( $account_email ); ?></a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    (function () {
      const form = document.getElementById('giftlandAccountTrackForm');
      if (!form) return;
      const btn = form.querySelector('button[type="submit"]');
      const feedback = document.getElementById('accountTrackFeedback');
      const resultBox = document.getElementById('accountTrackResult');

      function showMessage(message, isSuccess) {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.className = 'alert mt-4 mb-0 ' + (isSuccess ? 'alert-success' : 'alert-danger');
        feedback.classList.remove('d-none');
      }

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const number = form.querySelector('[name="order_number"]').value.trim();
        const email = form.querySelector('[name="order_email"]').value.trim();
        if (!number || !email) {
          showMessage('Please enter your order number and email address.', false);
          return;
        }
        const ajaxUrl = (typeof giftland_vars !== 'undefined' && giftland_vars.ajax_url) ? giftland_vars.ajax_url : '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>';
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Checking...';
        }
        const body = new URLSearchParams();
        body.append('action', 'giftland_track_order');
        body.append('security', form.querySelector('[name="security"]').value);
        body.append('order_number', number);
        body.append('order_email', email);
        fetch(ajaxUrl, { method: 'POST', body: body })
          .then(res => res.json().then(data => ({ ok: res.ok, data })))
          .then(res => {
            if (res.ok && res.data && res.data.success) {
              const d = res.data.data || {};
              showMessage('Order found.', true);
              if (resultBox) {
                resultBox.classList.remove('d-none');
                resultBox.innerHTML = '';
                const wrap = document.createElement('div');
                wrap.className = 'p-3 bg-light rounded-gl-sm border';
                [['Order Number', d.order_number || number], ['Status', d.status || 'Pending'], ['Placed', d.date || ''], ['Total', d.total || ''], ['Items', d.items || '']].forEach(function (row) {
                  const line = document.createElement('div');
                  line.className = 'd-flex justify-content-between gap-3 py-2 border-bottom';
                  const label = document.createElement('span');
                  label.className = 'text-muted small';
                  label.textContent = row[0];
                  const value = document.createElement('span');
                  value.className = 'fw-semibold text-dark small text-end';
                  value.style.whiteSpace = 'pre-line';
                  value.textContent = row[1];
                  line.appendChild(label);
                  line.appendChild(value);
                  wrap.appendChild(line);
                });
                resultBox.appendChild(wrap);
              }
            } else {
              if (resultBox) resultBox.classList.add('d-none');
              showMessage((res.data && res.data.data && res.data.data.message) ? res.data.data.message : 'No order was found with those details.', false);
            }
          })
          .catch(function () {
            if (resultBox) resultBox.classList.add('d-none');
            showMessage('Unable to check your order right now. Please check your connection and try again.', false);
          })
          .finally(function () {
            if (btn) {
              btn.disabled = false;
              btn.innerHTML = '<i class="bi bi-search me-1"></i> Track Order';
            }
          });
      });
    })();
  </script>

<?php
get_footer();
