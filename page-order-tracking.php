<?php
/**
 * Template Name: Order Tracking Page
 *
 * Lets customers look up an order using the order number and checkout email.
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
      <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold mb-2">Order Status</span>
      <h1 class="h2 fw-bold text-white mb-2">Track Your Gift Order</h1>
      <p class="text-white mb-3 mx-auto" style="max-width: 620px;">Enter the order number from your confirmation and the email address used at checkout.</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Order Tracking</li>
        </ol>
      </nav>
    </div>
  </header>

  <main class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="bg-white p-4 p-md-5 rounded-gl-md border shadow-gl-sm">
          <h2 class="h4 fw-bold mb-2">Find Your Order</h2>
          <p class="text-muted small mb-4">Your order number looks like <strong>GL-261221-1234</strong> and is shown after checkout (also emailed to the store). If you ordered through WhatsApp only, message us and we will help.</p>

          <form id="giftlandTrackForm" class="row g-3" novalidate>
            <input type="hidden" name="action" value="giftland_track_order">
            <input type="hidden" name="security" value="<?php echo esc_attr( wp_create_nonce( 'giftland_track_nonce' ) ); ?>">
            <div class="col-md-6">
              <label class="form-label small fw-bold" for="trackOrderNumber">Order Number *</label>
              <input type="text" class="form-control" id="trackOrderNumber" name="order_number" placeholder="GL-261221-1234" required maxlength="40" autocomplete="off">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold" for="trackOrderEmail">Email Address *</label>
              <input type="email" class="form-control" id="trackOrderEmail" name="order_email" placeholder="you@example.com" required maxlength="120" autocomplete="email">
            </div>
            <div class="col-12">
              <button type="submit" id="btnTrackOrder" class="btn btn-gl-primary px-4">
                <i class="bi bi-search me-1"></i> Track Order
              </button>
            </div>
          </form>

          <div id="trackOrderFeedback" class="alert d-none mt-4 mb-0" role="status" aria-live="polite"></div>
          <div id="trackOrderResult" class="mt-4 d-none"></div>

          <hr class="my-4">
          <p class="small text-muted mb-0">
            Need help with an order? <a href="<?php echo esc_url( giftland_get_whatsapp_url( 'Hello GiftLand, I need help tracking my order.' ) ); ?>" target="_blank" rel="noopener" class="fw-bold text-success text-decoration-none"><i class="bi bi-whatsapp me-1"></i> Chat on WhatsApp</a>
          </p>
        </div>
      </div>
    </div>
  </main>

  <script>
    (function () {
      const form = document.getElementById('giftlandTrackForm');
      if (!form) return;
      const btn = document.getElementById('btnTrackOrder');
      const feedback = document.getElementById('trackOrderFeedback');
      const resultBox = document.getElementById('trackOrderResult');

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const number = form.querySelector('[name="order_number"]').value.trim();
        const email = form.querySelector('[name="order_email"]').value.trim();
        if (!number || !email) {
          showTrackMessage('Please enter your order number and email address.', false);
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
              showTrackMessage('Order found.', true);
              if (resultBox) {
                resultBox.classList.remove('d-none');
                resultBox.innerHTML = '';
                const wrap = document.createElement('div');
                wrap.className = 'p-3 bg-light rounded-gl-sm border';
                const rows = [
                  ['Order Number', d.order_number || number],
                  ['Status', d.status || 'Pending'],
                  ['Placed', d.date || ''],
                  ['Total', d.total || ''],
                  ['Items', d.items || '']
                ];
                rows.forEach(function (row) {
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
              showTrackMessage((res.data && res.data.data && res.data.data.message) ? res.data.data.message : 'No order was found with those details.', false);
            }
          })
          .catch(function () {
            if (resultBox) resultBox.classList.add('d-none');
            showTrackMessage('Unable to check your order right now. Please check your connection and try again.', false);
          })
          .finally(function () {
            if (btn) {
              btn.disabled = false;
              btn.innerHTML = '<i class="bi bi-search me-1"></i> Track Order';
            }
          });
      });

      function showTrackMessage(message, isSuccess) {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.className = 'alert mt-4 mb-0 ' + (isSuccess ? 'alert-success' : 'alert-danger');
        feedback.classList.remove('d-none');
      }
    })();
  </script>

<?php
get_footer();
