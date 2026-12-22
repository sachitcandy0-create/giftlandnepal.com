<?php
/**
 * Template Part: Cart Section
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

  <!-- Page Header -->
  <header class="page-header-banner">
    <div class="container text-center">
      <h1 class="h2 fw-bold text-white mb-2">Your Shopping Cart</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Cart</li>
        </ol>
      </nav>
    </div>
  </header>

  <!-- Cart Content -->
  <main class="container mb-5">
    <!-- Empty Cart Notice (shown when cart is empty) -->
    <div id="emptyCartNotice" class="text-center py-5 bg-white rounded-gl-md border shadow-gl-sm my-4 p-4 p-md-5 d-none">
      <div class="empty-wishlist-icon-wrapper mb-3 mx-auto">
        <i class="bi bi-bag-x text-muted" style="font-size: 2.75rem;"></i>
      </div>
      <h3 class="fw-bold mt-2 mb-2">Your Gift Cart is Empty</h3>
      <p class="text-muted max-w-500 mx-auto mb-4" style="max-width: 460px;">
        You haven't added any gift hampers, celebration boxes, or keepsakes yet. Browse our curated gift catalog to pick your favorites!
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-gl-primary px-4 py-2">
          <i class="bi bi-shop me-1"></i> Browse Gift Catalog
        </a>
        <a href="<?php echo esc_url( home_url( '/wishlist' ) ); ?>" class="btn btn-gl-outline px-4 py-2">
          <i class="bi bi-heart me-1"></i> View Wishlist
        </a>
      </div>
    </div>

    <!-- Active Cart Content (shown when cart has items) -->
    <div class="row g-4 d-none" id="cartContentRow">
      <!-- Left: Cart Items Table -->
      <div class="col-lg-8">
        <div class="bg-white rounded-gl-md border shadow-gl-sm p-3 p-md-4">
          <div class="table-responsive">
            <table class="table cart-table align-middle" id="cartTable" role="table" aria-label="Cart items">
              <thead role="rowgroup">
                <tr role="row">
                  <th role="columnheader" scope="col">Gift Item</th>
                  <th role="columnheader" scope="col">Price</th>
                  <th role="columnheader" scope="col">Quantity</th>
                  <th role="columnheader" scope="col">Subtotal</th>
                  <th role="columnheader" scope="col" class="text-end">Action</th>
                </tr>
              </thead>
              <tbody id="cartTableBody" role="rowgroup">
                <!-- Dynamically populated from localStorage gl_cart_items -->
              </tbody>
            </table>
          </div>

          <!-- Gifting Options Box -->
          <div class="p-3 bg-light rounded-gl-sm border mt-3">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
              <div>
                <h6 class="fw-bold mb-1"><i class="bi bi-gift text-primary-custom me-2"></i> Free Signature Gift Packaging Included</h6>
                <small class="text-muted">Every box is wrapped with luxury textured paper and double-faced satin ribbon.</small>
              </div>
              <span class="badge bg-success-subtle text-success fw-bold px-3 py-2 rounded-pill">FREE</span>
            </div>
            
            <div class="mt-3 pt-3 border-top">
              <label for="orderGiftNote" class="form-label small fw-bold text-dark">Gift Message for the Order (Optional)</label>
              <textarea id="orderGiftNote" class="form-control form-control-sm" rows="2" placeholder="Write your heartfelt message here..."></textarea>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mt-4">
            <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-gl-outline btn-sm">
              <i class="bi bi-arrow-left me-1"></i> Continue Shopping
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger" id="btnClearCart" onclick="clearCart()">
              <i class="bi bi-trash me-1"></i> Clear Cart
            </button>
          </div>
        </div>
      </div>

      <!-- Right: Order Summary -->
      <div class="col-lg-4">
        <div class="bg-white rounded-gl-md border shadow-gl-sm p-4 sticky-top" style="top: 100px;">
          <h4 class="fw-bold mb-3">Order Summary</h4>

          <div class="d-flex justify-content-between py-2 border-bottom">
            <span class="text-muted">Subtotal</span>
            <span class="fw-bold text-dark" id="summarySubtotal">Rs. 0.00</span>
          </div>

          <div class="d-flex justify-content-between py-2 border-bottom">
            <span class="text-muted">Gift Wrapping</span>
            <span class="text-success fw-bold">FREE</span>
          </div>

          <div class="d-flex justify-content-between py-2 border-bottom">
            <span class="text-muted">Estimated Shipping</span>
            <span class="fw-semibold text-dark" id="summaryShipping">FREE</span>
          </div>

          <div class="d-flex justify-content-between py-2 border-bottom d-none" id="discountRow">
            <span class="text-success fw-bold" id="summaryDiscountLabel">Discount</span>
            <span class="text-success fw-bold" id="summaryDiscount">-Rs. 0.00</span>
          </div>

          <div class="d-flex justify-content-between py-3 fs-5 border-bottom">
            <strong class="text-dark">Total Amount</strong>
            <strong class="text-primary-custom" id="summaryTotal">Rs. 0.00</strong>
          </div>

          <!-- Coupon Code Input -->
          <div class="mt-4 mb-4">
            <label class="form-label small fw-bold text-muted">Have a Promo Code?</label>
            <div class="input-group">
              <input type="text" id="couponCodeInput" class="form-control" placeholder="Try GIFT20">
              <button class="btn btn-outline-dark" type="button" id="btnApplyCoupon" onclick="applyGiftCoupon()">Apply</button>
            </div>
            <small id="couponFeedback" class="text-success d-none mt-1 d-block font-monospace">Code GIFT20 applied! (20% off)</small>
          </div>

          <!-- Checkout CTA Button -->
          <button type="button" class="btn btn-gl-primary w-100 btn-lg mb-2" data-bs-toggle="modal" data-bs-target="#checkoutModal">
            Proceed to Checkout <i class="bi bi-arrow-right ms-1"></i>
          </button>
          <button type="button" id="btnCartWhatsApp" class="btn btn-success w-100 btn-lg mb-3">
            <i class="bi bi-whatsapp me-2"></i> Order via WhatsApp
          </button>

          <!-- Security note -->
          <div class="text-center text-muted small">
            <i class="bi bi-shield-check text-success me-1"></i> Secure Ordering &bull; Fast Delivery
          </div>
          <div class="text-center small mt-3 pt-3 border-top">
            Need help with your order? <a href="<?php echo esc_url( giftland_get_whatsapp_url( 'Hello GiftLand, I need help with my order.' ) ); ?>" target="_blank" rel="noopener" class="fw-bold text-success text-decoration-none"><i class="bi bi-whatsapp me-1"></i> Chat on WhatsApp</a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Checkout Modal (Saves to gift_order CPT) -->
  <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-gl-lg border-0 shadow-lg">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold" id="checkoutModalLabel"><i class="bi bi-gift-fill text-primary-custom me-2"></i> Complete Your Gift Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="giftlandCheckoutForm" onsubmit="handleGiftCheckout(event)">
            <input type="hidden" name="action" value="giftland_submit_order">
            <input type="hidden" name="security" value="<?php echo esc_attr( wp_create_nonce( 'giftland_order_nonce' ) ); ?>">
            <input type="hidden" name="coupon_code" id="hiddenCouponCode" value="">
            <input type="hidden" name="order_cart_json" id="hiddenOrderCartJson" value="">
            <div class="d-none" aria-hidden="true">
              <label for="checkoutCompany">Company</label>
              <input type="text" name="company" id="checkoutCompany" tabindex="-1" autocomplete="off">
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="checkoutName">Full Name *</label>
                <input type="text" name="customer_name" id="checkoutName" class="form-control" placeholder="e.g. Sita Sharma" required maxlength="80">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="checkoutEmail">Email Address *</label>
                <input type="email" name="customer_email" id="checkoutEmail" class="form-control" placeholder="you@example.com" required maxlength="120">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="checkoutPhone">Phone Number *</label>
                <input type="tel" name="customer_phone" id="checkoutPhone" class="form-control" placeholder="+977 98XXXXXXXX" required maxlength="30">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold" for="checkoutCity">Delivery Country &amp; City *</label>
                <input type="text" name="delivery_city" id="checkoutCity" class="form-control" placeholder="Kathmandu, Nepal" required maxlength="80">
              </div>
              <div class="col-12">
                <label class="form-label small fw-bold" for="checkoutAddress">Recipient Shipping Address *</label>
                <textarea name="customer_address" id="checkoutAddress" class="form-control" rows="2" placeholder="Street address, apartment, suite, postal code..." required maxlength="300"></textarea>
              </div>
              <div class="col-12">
                <label class="form-label small fw-bold" for="modalGiftMessage">Custom Greeting Message on Complimentary Card</label>
                <textarea name="gift_message" id="modalGiftMessage" class="form-control" rows="2" placeholder="Wishing you the happiest celebration..." maxlength="200"></textarea>
              </div>
            </div>

            <!-- Order Total Recap -->
            <div class="p-3 bg-light rounded-gl-sm mt-4 d-flex justify-content-between align-items-center">
              <div>
                <span class="text-muted small">Order Total (pay on confirmation):</span>
                <h4 class="fw-bold text-primary-custom mb-0" id="modalOrderTotal">Rs. 0.00</h4>
              </div>
              <button type="submit" id="btnSubmitOrder" class="btn btn-success btn-lg">
                <i class="bi bi-whatsapp me-1"></i> Order via WhatsApp
              </button>
            </div>
            <p class="small text-muted mt-2 mb-0"><i class="bi bi-shield-check me-1"></i> Your cart is saved on this device until you clear it. Send the WhatsApp message to confirm your order.</p>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    function applyGiftCoupon() {
      const input = document.getElementById('couponCodeInput');
      const code = input ? input.value.trim().toUpperCase() : '';
      const feedback = document.getElementById('couponFeedback');
      const applyBtn = document.getElementById('btnApplyCoupon');

      if (code === '') {
        if (feedback) {
          feedback.innerText = 'Please enter a coupon code.';
          feedback.className = 'text-warning mt-1 d-block font-monospace';
        }
        return;
      }

      const ajaxUrl = (typeof giftland_vars !== 'undefined' && giftland_vars.ajax_url) ? giftland_vars.ajax_url : '';
      if (!ajaxUrl) {
        if (feedback) {
          feedback.innerText = 'Unable to validate coupons right now. Please try again later.';
          feedback.className = 'text-danger mt-1 d-block font-monospace';
        }
        return;
      }

      if (applyBtn) {
        applyBtn.disabled = true;
        applyBtn.textContent = 'Checking…';
      }

      const body = new URLSearchParams();
      body.append('action', 'giftland_validate_coupon');
      body.append('security', giftland_vars.coupon_nonce || '');
      body.append('coupon_code', code);

      fetch(ajaxUrl, { method: 'POST', body })
        .then(res => res.json())
        .then(data => {
          if (data && data.success) {
            window.appliedDiscount = Number(data.data.discount_rate) || 0;
            window.appliedCoupon = data.data.code || code;
            const hiddenCoupon = document.getElementById('hiddenCouponCode');
            if (hiddenCoupon) hiddenCoupon.value = window.appliedCoupon;
            if (feedback) {
              feedback.innerText = 'Coupon ' + window.appliedCoupon + ' applied (' + (data.data.label || 'discount') + ')!';
              feedback.className = 'text-success mt-1 d-block font-monospace';
            }
            if (typeof showToast === 'function') {
              showToast('Coupon Applied!', 'Your discount has been applied to this order.', 'bi-tag-fill');
            }
            if (typeof recalculateCart === 'function') recalculateCart();
          } else {
            window.appliedDiscount = 0;
            window.appliedCoupon = '';
            const hiddenCoupon = document.getElementById('hiddenCouponCode');
            if (hiddenCoupon) hiddenCoupon.value = '';
            if (feedback) {
              feedback.innerText = (data && data.data && data.data.message) ? data.data.message : 'Invalid coupon code.';
              feedback.className = 'text-danger mt-1 d-block font-monospace';
            }
            if (typeof recalculateCart === 'function') recalculateCart();
          }
        })
        .catch(() => {
          if (feedback) {
            feedback.innerText = 'Unable to validate the coupon. Please check your connection and try again.';
            feedback.className = 'text-danger mt-1 d-block font-monospace';
          }
        })
        .finally(() => {
          if (applyBtn) {
            applyBtn.disabled = false;
            applyBtn.textContent = 'Apply';
          }
        });
    }

    function handleGiftCheckout(e) {
      e.preventDefault();
      const form = e.target;
      const btn = document.getElementById('btnSubmitOrder');
      const orderNoteEl = document.getElementById('orderGiftNote');
      const modalGiftEl = document.getElementById('modalGiftMessage');

      if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
        return;
      }

      if (modalGiftEl && orderNoteEl && !modalGiftEl.value.trim() && orderNoteEl.value.trim()) {
        modalGiftEl.value = orderNoteEl.value.trim();
      }

      const fieldValue = (name) => {
        const el = form.querySelector('[name="' + name + '"]');
        return el ? String(el.value || '').trim() : '';
      };
      const items = (typeof getCartItems === 'function') ? getCartItems() : [];
      if (!items.length) {
        if (typeof showToast === 'function') {
          showToast('Cart Empty', 'Add a gift to your cart first.', 'bi-bag-x');
        }
        return;
      }

      const formatItemLine = (item) => {
        const qty = Math.min(99, Math.max(1, parseInt(item.qty, 10) || 1));
        const price = parseGiftlandPrice(item.price);
        let line = '• ' + item.title + ' x' + qty + ' — ' + formatGiftlandNPR(price * qty);
        const p = item.personalization || {};
        if (p.recipient) line += '\n   Gift tag: ' + p.recipient;
        if (p.message) line += '\n   Card: ' + p.message;
        if (p.ribbon) line += '\n   Ribbon: ' + p.ribbon;
        return line;
      };

      const itemLines = items.map(formatItemLine);
      const subtotal = items.reduce((sum, item) => {
        const qty = Math.min(99, Math.max(1, parseInt(item.qty, 10) || 1));
        return sum + (parseGiftlandPrice(item.price) * qty);
      }, 0);
      const discountRate = Number(window.appliedDiscount) || 0;
      const discountAmount = subtotal * discountRate;
      const shipping = 0;
      const total = Math.max(0, subtotal - discountAmount + shipping);
      const totalText = formatGiftlandNPR(total);

      const cartJsonEl = document.getElementById('hiddenOrderCartJson');
      if (cartJsonEl) {
        cartJsonEl.value = JSON.stringify(items.map(item => ({
          id: item.id,
          qty: Math.min(99, Math.max(1, parseInt(item.qty, 10) || 1)),
          personalization: item.personalization || {}
        })));
      }
      const couponEl = document.getElementById('hiddenCouponCode');
      if (couponEl) couponEl.value = window.appliedCoupon || '';

      const customerName = fieldValue('customer_name');
      const customerPhone = fieldValue('customer_phone');
      const customerEmail = fieldValue('customer_email');
      const deliveryCity = fieldValue('delivery_city');
      const customerAddress = fieldValue('customer_address');
      const giftMessage = fieldValue('gift_message');

      const waMessage =
        'Hello GiftLand! 👋\n\n' +
        'I would like to place an order.\n\n' +
        'Items:\n' + itemLines.join('\n') + '\n\n' +
        'Subtotal: ' + formatGiftlandNPR(subtotal) + '\n' +
        (discountRate > 0 ? 'Coupon: ' + (window.appliedCoupon || '') + ' (-' + formatGiftlandNPR(discountAmount) + ')\n' : '') +
        'Delivery: FREE across Nepal\n' +
        'Total: ' + totalText + '\n\n' +
        'Name: ' + customerName + '\n' +
        'Phone: ' + customerPhone + '\n' +
        'Email: ' + customerEmail + '\n' +
        'Delivery City: ' + deliveryCity + '\n' +
        'Address: ' + customerAddress + '\n' +
        'Gift Message: ' + (giftMessage || '—') + '\n\n' +
        'Please confirm my order and delivery.';

      // Open WhatsApp inside the click/submit gesture so popup blockers allow it.
      let waOpened = true;
      if (typeof openGiftlandWhatsApp === 'function') {
        const win = openGiftlandWhatsApp(waMessage, false);
        waOpened = !!win;
      }
      if (!waOpened) {
        // Do not record an order the customer cannot confirm in WhatsApp.
        if (typeof showToast === 'function') {
          showToast('Allow Popups', 'Please allow popups for this site, then submit again to open WhatsApp. Your cart is still saved.', 'bi-exclamation-triangle');
        } else {
          window.alert('Please allow popups for this site, then submit again to open WhatsApp. Your cart is still saved.');
        }
        return;
      }

      const formData = new FormData(form);
      const ajaxUrl = (typeof giftland_vars !== 'undefined' && giftland_vars.ajax_url) ? giftland_vars.ajax_url : '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>';

      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Preparing Order...';
      }

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(result => {
          if (!result.ok || !result.data || !result.data.success) {
            const message = result.data && result.data.data && result.data.data.message
              ? result.data.data.message
              : 'Your order could not be recorded. Please try again or contact us on WhatsApp.';
            throw new Error(message);
          }
          window.lastGiftlandOrder = result.data.data || {};
          if (typeof showToast === 'function') {
            showToast(
              'Order Prepared',
              'Order ' + (result.data.data.order_number || '') + ' saved. Send the WhatsApp message to confirm. Your cart is still saved.',
              'bi-check-circle-fill'
            );
          }
        })
        .catch(err => {
          if (typeof showToast === 'function') {
            showToast('Order Not Recorded', err.message || 'Please check your connection and try again.', 'bi-exclamation-triangle');
          } else {
            window.alert(err.message || 'Your order could not be recorded. Please try again.');
          }
        })
        .finally(() => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-whatsapp me-1"></i> Order via WhatsApp';
          }
        });
    }
  </script>
