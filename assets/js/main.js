/**
 * GiftLand Theme - Main JavaScript
 * Handles cart state, quick-view modal, countdown timer, toast notifications & interactive elements.
 */

document.addEventListener('DOMContentLoaded', () => {
  initProductGallery();
  initNavbarScroll();
  initCountdownTimer();
  initCartWishlistState();
  initQuickViewModal();
  initQuantitySteppers();
  initCartPageLogic();
  initWishlistPageLogic();
  initReviewForms();
  initMobileMenuDismiss();
  initNewsletterForms();
  initReducedMotion();
});

function initProductGallery() {
  const gallery = document.querySelector('[data-product-gallery]');
  const image = gallery?.querySelector('#mainGalleryImg');
  if (!image) return;

  const links = [...gallery.querySelectorAll('.gallery-thumb-item')];
  const placeholder = gallery.querySelector('.gallery-placeholder');

  function selectPhoto(selected) {
    links.forEach(link => link.removeAttribute('aria-current'));
    selected.setAttribute('aria-current', 'true');
    image.src = selected.href;
    image.alt = selected.getAttribute('aria-label').trim();
    image.hidden = false;
    placeholder.hidden = true;
  }

  function handleImageError() {
    const failed = links.find(link => link.href === image.src);
    if (failed) {
      failed.setAttribute('aria-disabled', 'true');
      failed.removeAttribute('aria-current');
      const next = links.find(link => !link.hasAttribute('aria-disabled'));
      if (next) {
        selectPhoto(next);
        return;
      }
    }

    image.hidden = true;
    placeholder.hidden = false;
  }

  links.forEach(link => {
    link.addEventListener('click', event => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      if (!link.hasAttribute('aria-disabled') && !link.hasAttribute('aria-current')) {
        selectPhoto(link);
      }
    });
  });

  image.addEventListener('error', handleImageError);
  if (image.complete && image.naturalWidth === 0) handleImageError();
}

// 1. Sticky Navbar on Scroll
function initNavbarScroll() {
  const navbar = document.querySelector('.navbar-gl');
  if (!navbar) return;

  const handleScroll = () => {
    if (window.scrollY > 40) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  };

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();
}

// 2. Deal of the Day Countdown Timer
function initCountdownTimer() {
  const countdownBox = document.getElementById('deal-countdown') || document.querySelector('.countdown-box');
  const daysEl = document.getElementById('cd-days');
  const hoursEl = document.getElementById('cd-hours');
  const minsEl = document.getElementById('cd-mins');
  const secsEl = document.getElementById('cd-secs');

  if (!daysEl || !hoursEl || !minsEl || !secsEl) return;

  const customTarget = (countdownBox && countdownBox.getAttribute('data-target-date'))
    || (typeof giftland_vars !== 'undefined' && giftland_vars.deal_target_date)
    || '';
  const targetDate = customTarget ? new Date(customTarget) : null;

  const hideCountdown = () => {
    const section = countdownBox ? (countdownBox.closest('[data-deal-section]') || countdownBox.closest('section') || countdownBox) : null;
    if (section) section.classList.add('d-none');
    if (countdownBox) countdownBox.setAttribute('aria-hidden', 'true');
  };

  // No valid future target date: hide the countdown instead of faking one.
  if (!targetDate || isNaN(targetDate.getTime()) || targetDate.getTime() <= Date.now()) {
    hideCountdown();
    return;
  }

  let timerId = null;
  function updateTimer() {
    const diff = targetDate.getTime() - Date.now();
    if (diff <= 0) {
      hideCountdown();
      if (timerId) clearInterval(timerId);
      return;
    }
    const d = Math.floor(diff / (1000 * 60 * 60 * 24));
    const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    const sec = Math.floor((diff % (1000 * 60)) / 1000);
    daysEl.textContent = String(d).padStart(2, '0');
    hoursEl.textContent = String(h).padStart(2, '0');
    minsEl.textContent = String(m).padStart(2, '0');
    secsEl.textContent = String(sec).padStart(2, '0');
  }

  updateTimer();
  timerId = setInterval(updateTimer, 1000);
}

// 3. Cart & Wishlist State Management
function getWishlistItems() {
  const raw = localStorage.getItem('gl_wishlist_items');
  if (!raw) return [];
  try {
    const items = JSON.parse(raw);
    return Array.isArray(items) ? items.filter(item => item && typeof item.title === 'string') : [];
  } catch (e) {
    return [];
  }
}

function saveWishlistItems(items) {
  localStorage.setItem('gl_wishlist_items', JSON.stringify(items));
  localStorage.setItem('gl_wishlist_count', items.length);
  const wishlistBadges = document.querySelectorAll('.wishlist-count-badge');
  wishlistBadges.forEach(el => {
    el.textContent = items.length;
    el.setAttribute('data-count', items.length);
    if (items.length > 0) {
      el.classList.remove('d-none');
    } else {
      el.classList.add('d-none');
    }
  });
  const pill = document.getElementById('wishlistCountPill');
  if (pill) pill.textContent = items.length;
}

function getCartItems() {
  const raw = localStorage.getItem('gl_cart_items');
  if (!raw) return [];
  try {
    const items = JSON.parse(raw);
    return Array.isArray(items) ? items.filter(item => item && typeof item.title === 'string') : [];
  } catch (e) {
    return [];
  }
}

function saveCartItems(items) {
  localStorage.setItem('gl_cart_items', JSON.stringify(items));
  const totalCount = items.reduce((sum, item) => sum + (parseInt(item.qty, 10) || 1), 0);
  localStorage.setItem('gl_cart_count', totalCount);
  const cartBadges = document.querySelectorAll('.cart-count-badge');
  cartBadges.forEach(el => {
    el.textContent = totalCount;
    el.setAttribute('data-count', totalCount);
    if (totalCount > 0) {
      el.classList.remove('d-none');
    } else {
      el.classList.add('d-none');
    }
  });
}

function parseGiftlandPrice(val) {
  const cleaned = String(val || '').replace(/,/g, '').replace(/(?:Rs\.?|NPR|\$)/gi, '');
  const match = cleaned.match(/\d+(?:\.\d+)?/);
  return match ? parseFloat(match[0]) : 0;
}

function formatGiftlandNPR(amount) {
  const num = Number(amount) || 0;
  return 'Rs. ' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function escapeGiftlandHtml(value) {
  return String(value == null ? '' : value).replace(/[&<>"']/g, function (ch) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
  });
}

function safeGiftlandUrl(value) {
  const url = String(value || '').trim();
  if (!url || url === '#') return '#';
  if (/^(https?:\/\/|\/|#)/i.test(url)) return url;
  return '#';
}

function giftlandJsEscape(value) {
  return String(value == null ? '' : value)
    .replace(/\\/g, '\\\\')
    .replace(/'/g, "\\'")
    .replace(/"/g, '&quot;')
    .replace(/\r?\n/g, ' ');
}

function giftlandImagePlaceholder() {
  return 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';
}

function giftlandProductImageUrl(value) {
  const url = safeGiftlandUrl(value);
  return url === '#' || url.startsWith('#') ? giftlandImagePlaceholder() : url;
}

function getGiftlandWhatsAppNumber() {
  const fromVars = (typeof giftland_vars !== 'undefined' && giftland_vars.whatsapp_number) ? String(giftland_vars.whatsapp_number) : '';
  const digits = fromVars.replace(/\D/g, '');
  return digits || '9779843876498';
}

function buildGiftlandWhatsAppUrl(message) {
  return 'https://wa.me/' + getGiftlandWhatsAppNumber() + '?text=' + encodeURIComponent(message || '');
}

function openGiftlandWhatsApp(message, redirectOnBlock) {
  const url = buildGiftlandWhatsAppUrl(message);
  const win = window.open(url, '_blank');
  if (win) {
    try { win.opener = null; } catch (e) {}
    return win;
  }
  if (false !== redirectOnBlock) {
    window.location.href = url;
  }
  return null;
}

function buildGiftlandCartMessage(extraLines) {
  const items = getCartItems();
  if (!items.length) return '';

  let subtotal = 0;
  const lines = items.map(item => {
    const qty = Math.min(99, Math.max(1, parseInt(item.qty, 10) || 1));
    const price = parseGiftlandPrice(item.price);
    subtotal += price * qty;
    let line = '- ' + item.title + ' x' + qty + ' - ' + formatGiftlandNPR(price * qty);
    const p = item.personalization || {};
    const details = [];
    if (p.recipient) details.push('Gift tag: ' + p.recipient);
    if (p.message) details.push('Card: ' + p.message);
    if (p.ribbon) details.push('Ribbon: ' + p.ribbon);
    if (details.length) line += '\n  ' + details.join(' | ');
    return line;
  });

  let message = 'Hello GiftLand!\n\nI would like to order:\n' + lines.join('\n') + '\n\nTotal: ' + formatGiftlandNPR(subtotal);
  if (extraLines) {
    message += '\n\n' + extraLines;
  }
  return message;
}

function addToCart(product, options) {
  options = options || {};
  let items = getCartItems();
  const qtyToAdd = Math.min(99, Math.max(1, parseInt(product.qty, 10) || 1));
  const existing = items.find(i => {
    if (product.id && i.id) {
      return String(i.id) === String(product.id);
    }
    return product.title && i.title && i.title.toLowerCase() === product.title.toLowerCase();
  });
  if (existing) {
    existing.qty = Math.min(99, (parseInt(existing.qty, 10) || 1) + qtyToAdd);
    if (product.personalization) {
      existing.personalization = product.personalization;
    }
  } else {
    items.push({
      id: product.id || ('gl-item-' + Date.now()),
      title: product.title || 'Curated Gift Box',
      price: product.price || '',
      image: product.image || giftlandImagePlaceholder(),
      url: product.url || '#',
      category: product.category || 'Curated Gift',
      qty: qtyToAdd,
      personalization: product.personalization || {}
    });
  }
  saveCartItems(items);
  if (options.silent) return;
  const toastText = qtyToAdd > 1
    ? `${product.title} x${qtyToAdd} were added to your gift cart!`
    : `${product.title} was added to your gift cart!`;
  showToast('Added to Cart', toastText, 'bi-bag-check-fill');
}
window.addToCart = addToCart;

function updateWishlistButtonState(btn, isActive) {
  if (!btn) return;
  const icon = btn.querySelector('i');
  if (isActive) {
    btn.classList.add('active');
    if (icon) {
      icon.classList.remove('bi-heart');
      icon.classList.add('bi-heart-fill');
      icon.style.color = 'var(--gl-primary, #e11d48)';
    }
  } else {
    btn.classList.remove('active');
    if (icon) {
      icon.classList.remove('bi-heart-fill');
      icon.classList.add('bi-heart');
      icon.style.color = '';
    }
  }
}

function syncWishlistButtons() {
  const items = getWishlistItems();
  const wishButtons = document.querySelectorAll('.btn-add-to-wishlist');
  wishButtons.forEach(btn => {
    const card = btn.closest('.product-card') || btn.closest('.product-details-container');
    const title = btn.dataset.title || card?.querySelector('.product-title a, h1')?.textContent?.trim() || '';
    const exists = items.some(item => (btn.dataset.id && item.id === btn.dataset.id) || (title && item.title.toLowerCase() === title.toLowerCase()));
    updateWishlistButtonState(btn, exists);
  });
}

function initCartWishlistState() {
  const cartItems = getCartItems();
  const totalCartCount = cartItems.reduce((sum, item) => sum + (parseInt(item.qty, 10) || 1), 0);
  localStorage.setItem('gl_cart_count', totalCartCount);

  const wishlistItems = getWishlistItems();
  let wishlistCount = wishlistItems.length;
  localStorage.setItem('gl_wishlist_count', wishlistCount);

  const cartBadges = document.querySelectorAll('.cart-count-badge');
  const wishlistBadges = document.querySelectorAll('.wishlist-count-badge');

  const updateBadges = () => {
    const latestCartCount = getCartItems().reduce((sum, item) => sum + (parseInt(item.qty, 10) || 1), 0);
    const latestWishCount = getWishlistItems().length;
    cartBadges.forEach(el => {
      el.textContent = latestCartCount;
      el.setAttribute('data-count', latestCartCount);
      if (latestCartCount > 0) {
        el.classList.remove('d-none');
      } else {
        el.classList.add('d-none');
      }
    });
    wishlistBadges.forEach(el => {
      el.textContent = latestWishCount;
      el.setAttribute('data-count', latestWishCount);
      if (latestWishCount > 0) {
        el.classList.remove('d-none');
      } else {
        el.classList.add('d-none');
      }
    });
  };
  updateBadges();
  syncWishlistButtons();

  // Add to cart buttons
  document.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.btn-add-to-cart');
    if (addBtn) {
      e.preventDefault();
      const card = addBtn.closest('.product-card') || addBtn.closest('.product-details-container') || addBtn.closest('.modal-content') || addBtn.closest('main') || addBtn.parentElement;
      const qvBtn = card ? card.querySelector('[data-bs-target="#quickViewModal"]') : null;
      const wishBtn = card ? card.querySelector('.btn-add-to-wishlist') : null;

      const title = addBtn.dataset.title || (qvBtn ? qvBtn.dataset.title : '') || (wishBtn ? wishBtn.dataset.title : '') || card?.querySelector('.product-title a, .qv-title, h1, h2, h3')?.textContent?.trim() || 'Curated Gift Box';
      const price = addBtn.dataset.price || (qvBtn ? qvBtn.dataset.price : '') || (wishBtn ? wishBtn.dataset.price : '') || card?.querySelector('.current-price, .qv-price')?.textContent?.trim() || '';
      const image = addBtn.dataset.img || (qvBtn ? qvBtn.dataset.img : '') || (wishBtn ? wishBtn.dataset.img : '') || card?.querySelector('img')?.getAttribute('src') || giftlandImagePlaceholder();
      const url = addBtn.dataset.url || (qvBtn ? qvBtn.dataset.url : '') || card?.querySelector('.product-title a')?.getAttribute('href') || '#';
      const category = addBtn.dataset.cat || (qvBtn ? qvBtn.dataset.cat : '') || card?.querySelector('.product-cat, .qv-cat')?.textContent?.trim() || 'Curated Gift';
      const id = addBtn.dataset.id || (qvBtn ? qvBtn.dataset.id : '') || title.toLowerCase().replace(/[^a-z0-9]+/g, '-');

      let personalization = {};
      const personalizationScope = addBtn.closest('.product-details-container');
      if (personalizationScope) {
        const recipientEl = personalizationScope.querySelector('#recipientNameInput');
        const messageEl = personalizationScope.querySelector('#giftMessageInput');
        const ribbonEl = personalizationScope.querySelector('input[name="ribbonColor"]:checked');
        personalization = {
          recipient: recipientEl ? recipientEl.value.trim() : '',
          message: messageEl ? messageEl.value.trim() : '',
          ribbon: ribbonEl ? ribbonEl.value : ''
        };
      }

      const stepperContainer = addBtn.closest('.d-flex') || card;
      let qtyInput = stepperContainer ? stepperContainer.querySelector('.quantity-stepper input') : null;
      if (!qtyInput) {
        const qtyScope = addBtn.closest('.product-details-container, .modal-content');
        if (qtyScope) qtyInput = qtyScope.querySelector('.quantity-stepper input');
      }
      const qty = Math.min(99, Math.max(1, parseInt(qtyInput ? qtyInput.value : '1', 10) || 1));

      addToCart({ id, title, price, image, url, category, qty, personalization });

      // Button feedback without blocking repeated clicks
      if (!addBtn.dataset.originalHtml) {
        addBtn.dataset.originalHtml = addBtn.innerHTML;
      }
      if (addBtn._resetTimer) {
        clearTimeout(addBtn._resetTimer);
      }
      addBtn.innerHTML = '<i class="bi bi-check2"></i> Added!';
      addBtn._resetTimer = setTimeout(() => {
        if (addBtn.dataset.originalHtml) {
          addBtn.innerHTML = addBtn.dataset.originalHtml;
        }
        addBtn._resetTimer = null;
      }, 1500);
    }

    // Wishlist buttons
    const wishBtn = e.target.closest('.btn-add-to-wishlist');
    if (wishBtn) {
      e.preventDefault();
      const card = wishBtn.closest('.product-card') || wishBtn.closest('.product-details-container') || wishBtn.parentElement;
      const qvBtn = card ? card.querySelector('[data-bs-target="#quickViewModal"]') : null;
      const cartBtn = card ? card.querySelector('.btn-add-to-cart') : null;

      const title = wishBtn.dataset.title || (qvBtn ? qvBtn.dataset.title : '') || (cartBtn ? cartBtn.dataset.title : '') || card?.querySelector('.product-title a, h1, h2, h3')?.textContent?.trim() || 'Curated Gift Box';
      const price = wishBtn.dataset.price || (qvBtn ? qvBtn.dataset.price : '') || (cartBtn ? cartBtn.dataset.price : '') || card?.querySelector('.current-price')?.textContent?.trim() || '';
      const image = wishBtn.dataset.img || (qvBtn ? qvBtn.dataset.img : '') || card?.querySelector('img')?.getAttribute('src') || giftlandImagePlaceholder();
      const url = wishBtn.dataset.url || card?.querySelector('.product-title a')?.getAttribute('href') || (typeof giftland_vars !== 'undefined' && giftland_vars.home_url ? giftland_vars.home_url + 'shop' : '#');
      const category = wishBtn.dataset.cat || (qvBtn ? qvBtn.dataset.cat : '') || card?.querySelector('.product-cat')?.textContent?.trim() || 'Curated Gift';
      const id = wishBtn.dataset.id || title.toLowerCase().replace(/[^a-z0-9]+/g, '-');

      let currentItems = getWishlistItems();
      const existingIndex = currentItems.findIndex(item => item.id === id || item.title.toLowerCase() === title.toLowerCase());

      if (existingIndex > -1) {
        currentItems.splice(existingIndex, 1);
        saveWishlistItems(currentItems);
        wishlistCount = currentItems.length;
        updateWishlistButtonState(wishBtn, false);
        showToast('Removed from Wishlist', `${title} was removed from your favorites.`, 'bi-heart');
        if (typeof renderWishlistPage === 'function') {
          renderWishlistPage();
        }
      } else {
        currentItems.unshift({ id, title, price, image, url, category, inStock: (wishBtn.dataset.stock || qvBtn?.dataset.stock) !== 'outofstock' });
        saveWishlistItems(currentItems);
        wishlistCount = currentItems.length;
        updateWishlistButtonState(wishBtn, true);
        showToast('Saved to Wishlist', `${title} was added to your favorites collection!`, 'bi-heart-fill');
        if (typeof renderWishlistPage === 'function') {
          renderWishlistPage();
        }
      }
      updateBadges();
    }
  });
}

// 4. Quick View Modal Dynamic Content
function initQuickViewModal() {
  const modalEl = document.getElementById('quickViewModal');
  if (!modalEl) return;

  const modalImg = modalEl.querySelector('.qv-img');
  const photoPlaceholder = modalEl.querySelector('.gallery-placeholder');
  const showPhotoPlaceholder = (show) => {
    modalImg.hidden = show;
    photoPlaceholder.hidden = !show;
  };

  modalImg.addEventListener('error', () => showPhotoPlaceholder(true));

  modalEl.addEventListener('show.bs.modal', (event) => {
    const triggerBtn = event.relatedTarget;
    if (!triggerBtn) return;

    const id = triggerBtn.getAttribute('data-id') || '';
    const title = triggerBtn.getAttribute('data-title') || 'Luxury Gift Box';
    const price = triggerBtn.getAttribute('data-price') || '';
    const oldPrice = triggerBtn.getAttribute('data-old-price') || '';
    const img = triggerBtn.getAttribute('data-img') || '';
    const url = triggerBtn.getAttribute('data-url') || '#';
    const cat = triggerBtn.getAttribute('data-cat') || 'Gifts & Hampers';
    const stock = triggerBtn.dataset.stock;

    const modalTitle = modalEl.querySelector('.qv-title');
    const modalPrice = modalEl.querySelector('.qv-price');
    const modalOldPrice = modalEl.querySelector('.qv-old-price');
    const modalCat = modalEl.querySelector('.qv-cat');
    const modalQtyInput = modalEl.querySelector('.quantity-stepper input');
    const modalAddBtn = modalEl.querySelector('.qv-add-btn');

    if (modalTitle) modalTitle.textContent = title;
    if (modalPrice) modalPrice.textContent = price;
    if (modalOldPrice) {
      modalOldPrice.textContent = oldPrice;
      modalOldPrice.classList.toggle('d-none', !oldPrice);
    }
    const imageUrl = giftlandProductImageUrl(img);
    modalImg.alt = title;
    modalImg.src = imageUrl;
    showPhotoPlaceholder(imageUrl === giftlandImagePlaceholder());
    const detailsLink = modalEl.querySelector('.qv-details-link');
    if (detailsLink) detailsLink.href = safeGiftlandUrl(url);
    const stockLabel = modalEl.querySelector('.qv-stock');
    if (stockLabel) {
      stockLabel.querySelector('span').textContent = stock === 'outofstock'
        ? stockLabel.dataset.unavailable
        : stock === 'preorder' ? stockLabel.dataset.preorder : stockLabel.dataset.available;
    }
    if (modalCat) modalCat.textContent = cat;
    if (modalQtyInput) modalQtyInput.value = '1';

    if (modalAddBtn) {
      modalAddBtn.disabled = stock === 'outofstock';
      if (id) {
        modalAddBtn.dataset.id = id;
      } else {
        delete modalAddBtn.dataset.id;
      }
      modalAddBtn.dataset.title = title;
      modalAddBtn.dataset.price = price;
      modalAddBtn.dataset.img = img;
      modalAddBtn.dataset.url = url;
      modalAddBtn.dataset.cat = cat;
    }
  });
}

// 5. Quantity Steppers
function initQuantitySteppers() {
  document.addEventListener('click', (e) => {
    const stepMinus = e.target.closest('.qty-minus');
    const stepPlus = e.target.closest('.qty-plus');

    if (stepMinus) {
      e.preventDefault();
      const input = stepMinus.parentElement.querySelector('input');
      if (input) {
        let val = parseInt(input.value, 10) || 1;
        if (val > 1) {
          input.value = val - 1;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }
      }
    }

    if (stepPlus) {
      e.preventDefault();
      const input = stepPlus.parentElement.querySelector('input');
      if (input) {
        let val = parseInt(input.value, 10) || 1;
        input.value = Math.min(99, val + 1);
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }
  });
}

// 6. Cart Page Logic (Total Calculations & Coupon)
function initCartPageLogic() {
  const emptyNotice = document.getElementById('emptyCartNotice');
  const cartContentRow = document.getElementById('cartContentRow');
  const tableBody = document.getElementById('cartTableBody');
  if (!emptyNotice || !cartContentRow || !tableBody) return;

  function renderCart() {
    const items = getCartItems();
    if (items.length === 0) {
      emptyNotice.classList.remove('d-none');
      cartContentRow.classList.add('d-none');
      const hiddenCart = document.getElementById('hiddenOrderCartJson');
      if (hiddenCart) hiddenCart.value = '[]';
      return;
    }

    emptyNotice.classList.add('d-none');
    cartContentRow.classList.remove('d-none');

    tableBody.innerHTML = items.map(item => {
      const numPrice = parseGiftlandPrice(item.price);
      const qty = Math.min(99, Math.max(1, parseInt(item.qty, 10) || 1));
      const subtotal = numPrice * qty;
      const safeId = giftlandJsEscape(item.id);
      const itemUrl = escapeGiftlandHtml(safeGiftlandUrl(item.url));
      const itemTitle = escapeGiftlandHtml(item.title);
      const itemImage = escapeGiftlandHtml(giftlandProductImageUrl(item.image));
      const p = item.personalization || {};
      const personalization = [];
      if (p.recipient) personalization.push('Gift tag: ' + escapeGiftlandHtml(p.recipient));
      if (p.message) personalization.push('Card: ' + escapeGiftlandHtml(p.message));
      if (p.ribbon) personalization.push('Ribbon: ' + escapeGiftlandHtml(p.ribbon));
      const personalizationHtml = personalization.length
        ? `<div class="small text-muted mt-1">${personalization.join(' · ')}</div>`
        : '';

      return `
        <tr role="row" data-id="${escapeGiftlandHtml(item.id)}" data-price="${numPrice.toFixed(2)}">
          <td role="cell" class="cart-product-cell">
            <div class="d-flex align-items-center gap-2 gap-sm-3">
              <img src="${itemImage}" alt="" class="cart-product-image rounded" loading="lazy" width="65" height="65">
              <div class="cart-product-info">
                <h6 class="fw-bold mb-1"><a href="${itemUrl}" class="text-dark text-decoration-none">${itemTitle}</a></h6>
                <span class="badge bg-success-subtle text-success small py-1 px-2 rounded-pill"><i class="bi bi-gift me-1" aria-hidden="true"></i> Free Gift Card Included</span>
                ${personalizationHtml}
              </div>
            </div>
          </td>
          <td role="cell"><span class="cart-cell-label" aria-hidden="true">Price</span><span class="fw-bold text-dark">${formatGiftlandNPR(numPrice)}</span></td>
          <td role="cell">
            <span class="cart-cell-label" aria-hidden="true">Quantity</span>
            <div class="input-group input-group-sm cart-qty-group">
              <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateCartItemQty('${safeId}', -1)" aria-label="Decrease quantity"><i class="bi bi-dash" aria-hidden="true"></i></button>
              <input type="number" class="form-control text-center cart-qty-input fw-semibold" value="${qty}" min="1" max="99" inputmode="numeric" onchange="setCartItemQty('${safeId}', this.value)" onkeydown="if(event.key==='Enter'){event.preventDefault();this.blur();}" aria-label="Quantity">
              <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateCartItemQty('${safeId}', 1)" aria-label="Increase quantity"><i class="bi bi-plus" aria-hidden="true"></i></button>
            </div>
          </td>
          <td role="cell">
            <span class="cart-cell-label" aria-hidden="true">Subtotal</span>
            <strong class="text-primary-custom item-subtotal-cell">${formatGiftlandNPR(subtotal)}</strong>
          </td>
          <td role="cell" class="cart-remove-cell text-end">
            <button type="button" class="btn btn-link cart-remove text-danger p-0 fs-5" onclick="removeCartItem('${safeId}')" title="Remove Item" aria-label="Remove ${itemTitle} from cart">
              <i class="bi bi-trash" aria-hidden="true"></i>
            </button>
          </td>
        </tr>
      `;
    }).join('');

    recalculateCart();
  }

  window.recalculateCart = function() {
    const items = getCartItems();
    let subtotal = 0;
    items.forEach(item => {
      const numPrice = parseGiftlandPrice(item.price);
      const qty = parseInt(item.qty, 10) || 1;
      subtotal += numPrice * qty;
    });

    const subtotalEl = document.getElementById('summarySubtotal');
    const shippingEl = document.getElementById('summaryShipping');
    const discountRow = document.getElementById('discountRow');
    const discountEl = document.getElementById('summaryDiscount');
    const discountLabelEl = document.getElementById('summaryDiscountLabel');
    const totalEl = document.getElementById('summaryTotal');
    const modalTotal = document.getElementById('modalOrderTotal');
    const hiddenCart = document.getElementById('hiddenOrderCartJson');

    const shipping = 0;
    const discountRate = Number(window.appliedDiscount) || 0;
    const discountAmount = subtotal * discountRate;
    const grandTotal = Math.max(0, subtotal - discountAmount + shipping);

    if (subtotalEl) subtotalEl.textContent = formatGiftlandNPR(subtotal);
    if (shippingEl) shippingEl.textContent = 'FREE across Nepal';

    if (discountRate > 0) {
      if (discountRow) discountRow.classList.remove('d-none');
      if (discountEl) discountEl.textContent = '-' + formatGiftlandNPR(discountAmount);
      if (discountLabelEl) discountLabelEl.textContent = 'Discount (' + (window.appliedCoupon || Math.round(discountRate * 100) + '% OFF') + ')';
    } else {
      if (discountRow) discountRow.classList.add('d-none');
    }

    if (totalEl) totalEl.textContent = formatGiftlandNPR(grandTotal);
    if (modalTotal) modalTotal.textContent = formatGiftlandNPR(grandTotal);
    if (hiddenCart) {
      hiddenCart.value = JSON.stringify(items.map(item => ({
        id: item.id,
        qty: Math.min(99, Math.max(1, parseInt(item.qty, 10) || 1)),
        personalization: item.personalization || {}
      })));
    }
  };

  window.updateCartItemQty = function(id, delta) {
    let items = getCartItems();
    const item = items.find(i => String(i.id) === String(id));
    if (!item) return;

    let newQty = (parseInt(item.qty, 10) || 1) + delta;
    if (newQty <= 0) {
      window.removeCartItem(id);
      return;
    }
    item.qty = Math.min(99, newQty);
    saveCartItems(items);
    renderCart();
  };

  window.setCartItemQty = function(id, value) {
    let items = getCartItems();
    const item = items.find(i => String(i.id) === String(id));
    if (!item) return;

    let newQty = parseInt(value, 10);
    if (isNaN(newQty) || newQty < 1) newQty = 1;
    if (newQty > 99) newQty = 99;
    item.qty = newQty;
    saveCartItems(items);
    renderCart();
  };

  window.removeCartItem = function(id) {
    let items = getCartItems();
    const removed = items.find(i => String(i.id) === String(id));
    items = items.filter(i => String(i.id) !== String(id));
    saveCartItems(items);
    renderCart();
    showToast('Item Removed', `${removed ? removed.title : 'Item'} was removed from your cart.`, 'bi-trash');
  };

  window.clearCart = function() {
    if (!confirm('Are you sure you want to empty your cart?')) return;
    saveCartItems([]);
    renderCart();
    showToast('Cart Cleared', 'Your gift cart is now empty.', 'bi-trash');
  };

  window.renderGiftlandCart = renderCart;

  const cartWhatsAppBtn = document.getElementById('btnCartWhatsApp');
  if (cartWhatsAppBtn && !cartWhatsAppBtn.dataset.glBound) {
    cartWhatsAppBtn.dataset.glBound = '1';
    cartWhatsAppBtn.addEventListener('click', (e) => {
      e.preventDefault();
      if (!getCartItems().length) {
        showToast('Cart Empty', 'Add a gift to your cart first.', 'bi-bag-x');
        return;
      }
      openGiftlandWhatsApp(buildGiftlandCartMessage('Please confirm availability and delivery.'));
    });
  }

  renderCart();
}

// 7. Toast Notification Utility
function showToast(title, message, iconClass = 'bi-bell-fill') {
  let container = document.querySelector('.toast-container-gl');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container-gl';
    document.body.appendChild(container);
  }

  const toastId = 'gl-toast-' + Date.now();
  const safeTitle = escapeGiftlandHtml(title);
  const safeMessage = escapeGiftlandHtml(message);
  const safeIcon = String(iconClass || 'bi-bell-fill').replace(/[^a-z0-9\- ]/gi, '');
  const toastHtml = `
    <div id="${toastId}" class="toast align-items-center text-bg-white border-0 shadow-lg mb-2" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex align-items-center p-3">
        <div class="rounded-circle bg-primary-subtle-custom p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
          <i class="bi ${safeIcon} text-primary-custom fs-5" aria-hidden="true"></i>
        </div>
        <div class="flex-grow-1">
          <strong class="d-block text-dark fw-bold">${safeTitle}</strong>
          <small class="text-muted">${safeMessage}</small>
        </div>
        <button type="button" class="btn-close ms-2" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  `;

  container.insertAdjacentHTML('beforeend', toastHtml);
  const toastEl = document.getElementById(toastId);
  if (window.bootstrap && window.bootstrap.Toast) {
    const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
  }
}
window.showToast = showToast;

// 8. Wishlist Page Interactive Rendering & Actions
function encodeWishlistShare(items) {
  try {
    const compact = items.map(item => ({
      i: item.id,
      t: item.title,
      p: item.price,
      m: item.image,
      u: item.url,
      c: item.category
    }));
    const bytes = new TextEncoder().encode(JSON.stringify(compact));
    let bin = '';
    bytes.forEach(b => { bin += String.fromCharCode(b); });
    return btoa(bin).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
  } catch (e) {
    return '';
  }
}

function decodeWishlistShare(encoded) {
  try {
    const b64 = String(encoded || '').replace(/-/g, '+').replace(/_/g, '/');
    const bin = atob(b64);
    const bytes = Uint8Array.from(bin, c => c.charCodeAt(0));
    const parsed = JSON.parse(new TextDecoder().decode(bytes));
    if (!Array.isArray(parsed)) return [];
    return parsed.slice(0, 60).map(entry => ({
      id: String(entry.i || ('gl-item-' + Date.now())),
      title: String(entry.t || 'Curated Gift'),
      price: String(entry.p || ''),
      image: giftlandProductImageUrl(entry.m),
      url: safeGiftlandUrl(entry.u || '#'),
      category: String(entry.c || 'Curated Gift'),
      inStock: true
    }));
  } catch (e) {
    return [];
  }
}

function prioritizeWishlistSuggestions(items) {
  const grid = document.getElementById('wishlistSuggestions');
  if (!grid || !items || !items.length) return;
  const cats = new Set(
    items
      .map(item => String(item.category || '').trim().toLowerCase())
      .filter(Boolean)
  );
  if (!cats.size) return;
  const cols = Array.from(grid.querySelectorAll(':scope > .col[data-suggest-cat]'));
  if (!cols.length) return;
  cols.sort((a, b) => {
    const aMatch = cats.has((a.dataset.suggestCat || '').toLowerCase()) ? 0 : 1;
    const bMatch = cats.has((b.dataset.suggestCat || '').toLowerCase()) ? 0 : 1;
    return aMatch - bMatch;
  });
  cols.forEach(col => grid.appendChild(col));
}

function initWishlistPageLogic() {
  const tbody = document.getElementById('wishlistTableBody');
  const mobileContainer = document.getElementById('wishlistMobileCards');
  if (!tbody && !mobileContainer) return;

  // Import a shared wishlist from the URL (?wl=...).
  try {
    const params = new URLSearchParams(window.location.search);
    const shared = params.get('wl');
    if (shared) {
      const imported = decodeWishlistShare(shared);
      if (imported.length) {
        saveWishlistItems(imported);
        syncWishlistButtons();
        showToast('Shared Wishlist Loaded', `${imported.length} item${imported.length === 1 ? '' : 's'} from the shared wishlist were added to your device.`, 'bi-share-fill');
      }
      params.delete('wl');
      const cleanUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '') + window.location.hash;
      window.history.replaceState({}, '', cleanUrl);
    }
  } catch (e) {}

  window.renderWishlistPage = function() {
    const items = getWishlistItems();
    const countPill = document.getElementById('wishlistCountPill');
    const toolbar = document.getElementById('wishlistToolbar');
    const tableWrapper = document.getElementById('wishlistTableWrapper');
    const mobileCards = document.getElementById('wishlistMobileCards');
    const emptyState = document.getElementById('emptyWishlistState');

    if (countPill) countPill.textContent = items.length;

    if (items.length === 0) {
      if (toolbar) toolbar.classList.add('d-none');
      if (tableWrapper) tableWrapper.classList.add('d-none');
      if (mobileCards) mobileCards.classList.add('d-none');
      if (emptyState) emptyState.classList.remove('d-none');
      return;
    }

    if (toolbar) toolbar.classList.remove('d-none');
    if (tableWrapper) tableWrapper.classList.remove('d-none');
    if (mobileCards) mobileCards.classList.remove('d-none');
    if (emptyState) emptyState.classList.add('d-none');
    prioritizeWishlistSuggestions(items);

    const rowHtml = (item, isMobile) => {
      const domId = encodeURIComponent(String(item.id || ''));
      const encId = escapeGiftlandHtml(domId);
      const encTitle = escapeGiftlandHtml(encodeURIComponent(String(item.title || '')));
      const encPrice = escapeGiftlandHtml(encodeURIComponent(formatGiftlandNPR(parseGiftlandPrice(item.price))));
      const safeTitle = escapeGiftlandHtml(item.title || 'Curated Gift');
      const safeCategory = escapeGiftlandHtml(item.category || 'Curated Gift');
      const safeUrl = escapeGiftlandHtml(safeGiftlandUrl(item.url));
      const safeImage = escapeGiftlandHtml(giftlandProductImageUrl(item.image));
      const priceLabel = formatGiftlandNPR(parseGiftlandPrice(item.price));
      const addBtn = `<button type="button" class="btn btn-sm btn-gl-primary${isMobile ? ' flex-grow-1' : ' d-inline-flex align-items-center gap-1'}" data-id="${encId}" data-title="${encTitle}" data-price="${encPrice}" onclick="addWishlistItemToCart(decodeURIComponent(this.dataset.id), decodeURIComponent(this.dataset.title), decodeURIComponent(this.dataset.price))" aria-label="Add ${safeTitle} to cart"><i class="bi bi-bag-plus" aria-hidden="true"></i> Add to Cart</button>`;
      const removeBtn = `<button type="button" class="btn-wishlist-remove" data-id="${encId}" onclick="removeFromWishlist(decodeURIComponent(this.dataset.id))" title="Remove from Wishlist" aria-label="Remove ${safeTitle} from wishlist"><i class="bi bi-trash fs-5" aria-hidden="true"></i></button>`;
      if (isMobile) {
        return `
        <div class="wishlist-card-mobile" id="wl-card-${encId}">
          <div class="d-flex align-items-start gap-3">
            <a href="${safeUrl}">
              <img src="${safeImage}" alt="${safeTitle}" class="wishlist-thumb-img" style="width: 72px; height: 72px;" width="72" height="72" loading="lazy">
            </a>
            <div class="flex-grow-1">
              <span class="badge bg-light text-muted border small mb-1">${safeCategory}</span>
              <h6 class="wishlist-item-title mb-1">
                <a href="${safeUrl}">${safeTitle}</a>
              </h6>
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fw-bold text-dark">${priceLabel}</span>
                <span class="stock-status-pill in-stock py-0 px-2 small">
                  <span class="pulse-dot"></span> In Stock
                </span>
              </div>
              <div class="d-flex align-items-center gap-2 pt-2 border-top">
                ${addBtn}
                ${removeBtn}
              </div>
            </div>
          </div>
        </div>`;
      }
      return `
        <tr id="wl-row-${encId}">
          <td>
            <div class="d-flex align-items-center gap-3">
              <a href="${safeUrl}">
                <img src="${safeImage}" alt="${safeTitle}" class="wishlist-thumb-img" width="72" height="72" loading="lazy">
              </a>
              <div>
                <span class="badge bg-light text-muted border small mb-1">${safeCategory}</span>
                <h6 class="wishlist-item-title mb-1">
                  <a href="${safeUrl}">${safeTitle}</a>
                </h6>
                <small class="text-success"><i class="bi bi-gift me-1" aria-hidden="true"></i> Complimentary Gift Packaging</small>
              </div>
            </div>
          </td>
          <td>
            <span class="fw-bold text-dark fs-6">${priceLabel}</span>
          </td>
          <td>
            <span class="stock-status-pill in-stock">
              <span class="pulse-dot"></span> In Stock
            </span>
          </td>
          <td class="text-end">
            <div class="d-inline-flex align-items-center gap-2">
              ${addBtn}
              ${removeBtn}
            </div>
          </td>
        </tr>`;
    };

    if (tbody) {
      tbody.innerHTML = items.map(item => rowHtml(item, false)).join('');
    }
    if (mobileCards) {
      mobileCards.innerHTML = items.map(item => rowHtml(item, true)).join('');
    }
  };

  window.removeFromWishlist = function(id) {
    const encId = encodeURIComponent(String(id || ''));
    const row = document.getElementById(`wl-row-${encId}`);
    const card = document.getElementById(`wl-card-${encId}`);
    if (row) row.classList.add('wishlist-row-fadeout');
    if (card) card.classList.add('wishlist-row-fadeout');

    setTimeout(() => {
      let items = getWishlistItems();
      const removed = items.find(i => String(i.id) === String(id));
      items = items.filter(i => String(i.id) !== String(id));
      saveWishlistItems(items);
      syncWishlistButtons();
      renderWishlistPage();
      showToast('Item Removed', `${removed ? removed.title : 'Item'} was removed from your wishlist.`, 'bi-trash');
    }, 250);
  };

  window.addWishlistItemToCart = function(id, title, price) {
    const wlItems = getWishlistItems();
    const found = wlItems.find(i => String(i.id) === String(id));
    addToCart({
      id: id,
      title: title,
      price: price,
      image: found ? found.image : giftlandImagePlaceholder(),
      url: found ? found.url : '',
      category: found ? found.category : 'Curated Gift',
      qty: 1
    });
  };

  window.moveAllWishlistToCart = function() {
    const items = getWishlistItems();
    if (!items.length) {
      showToast('Wishlist Empty', 'No items in your wishlist to add.', 'bi-info-circle');
      return;
    }
    items.forEach(item => {
      addToCart({
        id: item.id,
        title: item.title,
        price: item.price,
        image: item.image,
        url: item.url,
        category: item.category,
        qty: 1
      }, { silent: true });
    });

    showToast('All Items Added!', `All ${items.length} item${items.length === 1 ? '' : 's'} from your wishlist were added to your cart.`, 'bi-bag-check-fill');
  };

  window.clearAllWishlist = function() {
    if (!confirm('Are you sure you want to clear your entire wishlist?')) return;
    saveWishlistItems([]);
    syncWishlistButtons();
    renderWishlistPage();
    showToast('Wishlist Cleared', 'All saved items were cleared from your collection.', 'bi-trash');
  };

  window.shareWishlist = function() {
    const items = getWishlistItems();
    if (!items.length) {
      showToast('Wishlist Empty', 'Add items to your wishlist before sharing it.', 'bi-info-circle');
      return;
    }
    const shareUrl = window.location.href.split('?')[0].split('#')[0] + '?wl=' + encodeWishlistShare(items);
    if (navigator.share) {
      navigator.share({
        title: 'My GiftLand Wishlist',
        text: 'Take a peek at my curated gift wishlist on GiftLand!',
        url: shareUrl,
      }).catch(() => {});
    } else if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(shareUrl).then(() => {
        showToast('Link Copied!', 'Your shared wishlist link was copied. Anyone who opens it will see these items.', 'bi-share-fill');
      }).catch(() => {
        prompt('Copy your wishlist link below:', shareUrl);
      });
    } else {
      prompt('Copy your wishlist link below:', shareUrl);
    }
  };

  // Initial render
  window.renderWishlistPage();
}

// 8. Mobile Menu Auto-dismiss on Outside Click & Backdrop
function initMobileMenuDismiss() {
  const navbarCollapse = document.getElementById('navbarContent');
  const navbarToggler = document.querySelector('.navbar-toggler');
  const backdrop = document.getElementById('navbarMobileBackdrop');
  if (!navbarCollapse) return;

  const closeMenu = () => {
    if (navbarCollapse.classList.contains('show') || navbarCollapse.classList.contains('collapsing')) {
      if (window.bootstrap && window.bootstrap.Collapse) {
        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse) || new bootstrap.Collapse(navbarCollapse, { toggle: false });
        bsCollapse.hide();
      } else {
        navbarCollapse.classList.remove('show');
        if (navbarToggler) {
          navbarToggler.setAttribute('aria-expanded', 'false');
          navbarToggler.classList.add('collapsed');
        }
      }
      document.body.classList.remove('mobile-menu-open');
    }
  };

  // Close when clicking outside of navbarContent and navbarToggler
  document.addEventListener('click', (e) => {
    if (navbarCollapse.classList.contains('show')) {
      if (!navbarCollapse.contains(e.target) && (!navbarToggler || !navbarToggler.contains(e.target))) {
        closeMenu();
      }
    }
  });

  // Touchstart outside on mobile devices
  document.addEventListener('touchstart', (e) => {
    if (navbarCollapse.classList.contains('show')) {
      if (!navbarCollapse.contains(e.target) && (!navbarToggler || !navbarToggler.contains(e.target))) {
        closeMenu();
      }
    }
  }, { passive: true });

  // Direct click/tap on backdrop
  if (backdrop) {
    backdrop.addEventListener('click', closeMenu);
    backdrop.addEventListener('touchstart', closeMenu, { passive: true });
  }

  // Close when pressing Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && navbarCollapse.classList.contains('show')) {
      closeMenu();
    }
  });

  // Close when clicking nav links inside the menu on mobile
  navbarCollapse.querySelectorAll('.nav-link, .btn:not([type="submit"])').forEach((elem) => {
    elem.addEventListener('click', () => {
      if (window.innerWidth < 992) {
        closeMenu();
      }
    });
  });

  // Sync body state with Bootstrap collapse events
  navbarCollapse.addEventListener('show.bs.collapse', () => {
    document.body.classList.add('mobile-menu-open');
  });
  navbarCollapse.addEventListener('hidden.bs.collapse', () => {
    document.body.classList.remove('mobile-menu-open');
  });
}

// 9. Product Review Submission Forms
function initReviewForms() {
  const forms = document.querySelectorAll('.gl-review-form');
  if (!forms.length) return;

  forms.forEach(form => {
    if (form.dataset.glBound === '1') return;
    form.dataset.glBound = '1';

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const feedback = form.querySelector('.gl-review-feedback');
      const btn = form.querySelector('button[type="submit"]');

      const showFeedback = (text, isSuccess) => {
        if (!feedback) {
          window.alert(text);
          return;
        }
        feedback.className = 'gl-review-feedback mt-3 alert ' + (isSuccess ? 'alert-success' : 'alert-danger') + ' mb-0';
        feedback.textContent = text;
      };

      const nameInput = form.querySelector('[name="author_name"]');
      const emailInput = form.querySelector('[name="author_email"]');
      const ratingInput = form.querySelector('input[name="rating"]:checked');
      const contentInput = form.querySelector('[name="review_content"]');
      const name = nameInput ? nameInput.value.trim() : '';
      const email = emailInput ? emailInput.value.trim() : '';
      const content = contentInput ? contentInput.value.trim() : '';

      if (!ratingInput) {
        showFeedback('Please select a star rating.', false);
        return;
      }
      if (!name) {
        showFeedback('Please enter your name.', false);
        return;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showFeedback('Please enter a valid email address.', false);
        return;
      }
      if (content.length < 10) {
        showFeedback('Please write at least 10 characters in your review.', false);
        return;
      }

      const ajaxUrl = (typeof giftland_vars !== 'undefined' && giftland_vars.ajax_url) ? giftland_vars.ajax_url : '';
      if (!ajaxUrl) {
        showFeedback('Unable to submit your review right now. Please try again later.', false);
        return;
      }

      const originalBtnHtml = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Submitting...';
      }

      fetch(ajaxUrl, {
        method: 'POST',
        body: new FormData(form)
      })
        .then(res => res.json())
        .then(data => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalBtnHtml;
          }
          if (data && data.success) {
            showFeedback((data.data && data.data.message) ? data.data.message : 'Thank you! Your review has been submitted.', true);
            form.reset();
            if (typeof showToast === 'function') {
              showToast('Review Submitted', 'Thank you for sharing your experience!', 'bi-star-fill');
            }
          } else {
            showFeedback((data && data.data && data.data.message) ? data.data.message : 'Your review could not be submitted. Please try again.', false);
          }
        })
        .catch(() => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalBtnHtml;
          }
          showFeedback('Something went wrong while submitting your review. Please check your connection and try again.', false);
        });
    });
  });
}

// 10. Newsletter Signup (homepage)
function initNewsletterForms() {
  const forms = document.querySelectorAll('.gl-newsletter-form');
  if (!forms.length) return;

  forms.forEach(form => {
    if (form.dataset.glBound === '1') return;
    form.dataset.glBound = '1';

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const emailInput = form.querySelector('input[type="email"], input[name="newsletter_email"]');
      const btn = form.querySelector('button[type="submit"]');
      const feedback = form.querySelector('.gl-newsletter-feedback')
        || (form.parentElement ? form.parentElement.querySelector('.gl-newsletter-feedback') : null);
      if (!emailInput) return;

      const email = emailInput.value.trim();
      const showMsg = (message, isSuccess) => {
        if (feedback) {
          feedback.textContent = message;
          feedback.className = 'gl-newsletter-feedback small mt-2 mb-0 ' + (isSuccess ? 'text-success' : 'text-danger');
          feedback.classList.remove('d-none');
        }
        if (typeof showToast === 'function') {
          showToast(isSuccess ? 'Subscribed!' : 'Subscription Problem', message, isSuccess ? 'bi-envelope-check-fill' : 'bi-exclamation-triangle-fill');
        }
      };

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showMsg('Please enter a valid email address.', false);
        return;
      }

      const ajaxUrl = (typeof giftland_vars !== 'undefined' && giftland_vars.ajax_url) ? giftland_vars.ajax_url : '';
      const nonceInput = form.querySelector('input[name="security"]');
      if (!ajaxUrl || !nonceInput) {
        showMsg('Newsletter signup is temporarily unavailable. Please try again later.', false);
        return;
      }

      const originalBtn = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>';
      }

      const body = new URLSearchParams();
      body.append('action', 'giftland_subscribe_newsletter');
      body.append('security', nonceInput.value);
      body.append('newsletter_email', email);
      const honeypot = form.querySelector('input[name="company"]');
      if (honeypot) body.append('company', honeypot.value);

      fetch(ajaxUrl, { method: 'POST', body: body })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(res => {
          if (res.data && res.data.success) {
            showMsg((res.data.data && res.data.data.message) ? res.data.data.message : 'Welcome to GiftLand!', true);
            form.reset();
          } else {
            showMsg((res.data && res.data.data && res.data.data.message) ? res.data.data.message : 'Your subscription could not be processed. Please try again.', false);
          }
        })
        .catch(() => {
          showMsg('Unable to subscribe right now. Please check your connection and try again.', false);
        })
        .finally(() => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalBtn;
          }
        });
    });
  });
}

// 11. Respect prefers-reduced-motion for auto-playing carousels
function initReducedMotion() {
  if (!window.matchMedia || !window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  document.querySelectorAll('.carousel').forEach(el => {
    el.setAttribute('data-bs-interval', 'false');
    if (window.bootstrap && bootstrap.Carousel) {
      const instance = bootstrap.Carousel.getInstance(el);
      if (instance) instance.pause();
    }
  });
}
