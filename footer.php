<!-- Footer -->
  <footer class="footer-gl">
    <div class="container">
      <div class="row g-4 g-lg-5 mb-5">
        <!-- Col 1: About -->
        <div class="col-lg-5">
          <?php 
          $footer_logo = get_theme_mod( 'giftland_footer_logo' );
          if ( ! empty( $footer_logo ) ) : ?>
            <div class="site-logo mb-3">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
                <img src="<?php echo esc_url( $footer_logo ); ?>" class="custom-logo footer-logo" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
              </a>
            </div>
          <?php elseif ( has_custom_logo() ) : ?>
            <div class="site-logo mb-3"><?php the_custom_logo(); ?></div>
          <?php else : ?>
            <a class="navbar-brand-gl text-white mb-3 d-inline-flex" href="<?php echo esc_url( home_url( '/' ) ); ?>">
              <span class="brand-icon"><i class="bi bi-box2-heart-fill"></i></span>
              <span class="text-white"><?php echo esc_html( get_theme_mod( 'giftland_brand_prefix', 'Gift' ) ); ?><span class="brand-accent"><?php echo esc_html( get_theme_mod( 'giftland_brand_suffix', 'Land' ) ); ?></span></span>
            </a>
          <?php endif; ?>
          <p class="footer-bio mb-4 pe-lg-4">
            <?php echo esc_html( get_theme_mod( 'giftland_footer_bio', 'Curating meaningful gift hampers, personalized keepsakes, and celebratory surprises for life’s most cherished moments.' ) ); ?>
          </p>
          <div class="social-links">
            <?php if ( get_theme_mod( 'giftland_facebook_url' ) ) : ?>
              <a href="<?php echo esc_url( get_theme_mod( 'giftland_facebook_url' ) ); ?>" class="social-btn" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
            <?php endif; ?>
            <?php if ( get_theme_mod( 'giftland_instagram_url' ) ) : ?>
              <a href="<?php echo esc_url( get_theme_mod( 'giftland_instagram_url' ) ); ?>" class="social-btn" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
            <?php endif; ?>
            <?php 
            $wa_url = giftland_get_whatsapp_url( 'Hello GiftLand! I would like help choosing a gift.' );
            ?>
              <a href="<?php echo esc_url( $wa_url ); ?>" class="social-btn whatsapp-btn" aria-label="WhatsApp" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i></a>
            <?php if ( get_theme_mod( 'giftland_pinterest_url' ) ) : ?>
              <a href="<?php echo esc_url( get_theme_mod( 'giftland_pinterest_url' ) ); ?>" class="social-btn" aria-label="Pinterest" target="_blank" rel="noopener"><i class="bi bi-pinterest"></i></a>
            <?php endif; ?>
            <?php if ( get_theme_mod( 'giftland_tiktok_url' ) ) : ?>
              <a href="<?php echo esc_url( get_theme_mod( 'giftland_tiktok_url' ) ); ?>" class="social-btn" aria-label="TikTok" target="_blank" rel="noopener"><i class="bi bi-tiktok"></i></a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Col 2: Quick Links -->
        <div class="col-sm-6 col-md-5 col-lg-3">
          <h5><?php echo esc_html( get_theme_mod( 'giftland_footer_col2_title', 'Quick Shop' ) ); ?></h5>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>">All Gift Boxes</a></li>
            <li><a href="<?php echo esc_url( home_url( '/wishlist' ) ); ?>">My Wishlist</a></li>
            <li><a href="<?php echo esc_url( add_query_arg( 'occasion', 'birthday', home_url( '/shop' ) ) ); ?>">Birthday Gifts</a></li>
            <li><a href="<?php echo esc_url( add_query_arg( 'occasion', 'anniversary', home_url( '/shop' ) ) ); ?>">Anniversary Hampers</a></li>
            <li><a href="<?php echo esc_url( add_query_arg( 'category', 'personalized', home_url( '/shop' ) ) ); ?>">Personalized Keepsakes</a></li>
            <li><a href="<?php echo esc_url( add_query_arg( 'occasion', 'corporate', home_url( '/shop' ) ) ); ?>">Corporate Gifting</a></li>
          </ul>
        </div>

        <!-- Col 3: Contact & Hours -->
        <div class="col-sm-6 col-md-7 col-lg-4">
          <?php
          $footer_address = giftland_resolve_contact_address( get_theme_mod( 'giftland_footer_address', 'Hetauda, Makwanpur, Nepal' ) );
          $footer_email   = giftland_resolve_contact_email( get_theme_mod( 'giftland_footer_email', 'hello@giftland.com.np' ) );
          ?>
          <h5><?php echo esc_html( get_theme_mod( 'giftland_footer_col4_title', 'Get In Touch' ) ); ?></h5>
          <p class="small footer-contact-text mb-2"><i class="bi bi-geo-alt-fill text-white me-2"></i> <?php echo esc_html( $footer_address ); ?></p>
          <p class="small footer-contact-text mb-2">
            <i class="bi bi-envelope-fill text-white me-2"></i> 
            <a href="mailto:<?php echo esc_attr( sanitize_email( $footer_email ) ); ?>" class="footer-contact-link text-decoration-none">
              <?php echo esc_html( $footer_email ); ?>
            </a>
          </p>
          <p class="small footer-contact-text mb-3"><i class="bi bi-clock-fill text-white me-2"></i> <?php echo esc_html( giftland_normalize_footer_hours( get_theme_mod( 'giftland_footer_hours', 'Everyday · 9:00 AM – 7:00 PM NPT' ) ) ); ?></p>
          <div class="footer-status-pill d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill">
            <span class="badge bg-success rounded-pill px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i>Online</span>
            <span class="small fw-semibold text-white"><?php echo esc_html( get_theme_mod( 'giftland_footer_badge_text', 'Gifting Concierge Available' ) ); ?></span>
          </div>
        </div>
      </div>

      <!-- Footer Bottom -->
      <div class="footer-bottom text-center">
        <?php
        $brand  = giftland_site_brand();
        $raw_cr = trim( (string) get_theme_mod( 'giftland_footer_copyright', '' ) );

        if ( '' === $raw_cr || ( false === strpos( $raw_cr, '©' ) && false === strpos( $raw_cr, '{year}' ) ) ) {
          $cr_text = '© ' . date( 'Y' ) . ' ' . $brand . '. All rights reserved.';
          if ( $raw_cr && false !== stripos( $raw_cr, 'Hashtag' ) ) {
            $cr_text .= ' Developed by Hashtag Web Solutions.';
          }
        } else {
          $cr_text = str_replace( '{year}', date( 'Y' ), $raw_cr );
        }
        ?>
        <p class="mb-0 footer-copyright"><?php echo wp_kses_post( $cr_text ); ?></p>
      </div>
    </div>
  </footer>

  <!-- Quick View Modal -->
  <div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-gl-lg overflow-hidden">
        <div class="modal-header border-0 pb-0 justify-content-end">
          <button type="button" class="product-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Close quick view', 'giftland-thm' ); ?>">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
          </button>
        </div>
        <div class="modal-body p-4 pt-0">
          <div class="row g-4 align-items-center">
            <div class="col-md-6">
              <div class="qv-media">
                <img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="Product Preview" class="qv-img" loading="lazy">
                <div class="gallery-placeholder" hidden>
                  <i class="bi bi-image" aria-hidden="true"></i>
                  <span><?php esc_html_e( 'Product photo unavailable', 'giftland-thm' ); ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <span class="qv-cat badge-pill-soft bg-primary-subtle-custom mb-2 d-inline-block">Category</span>
              <h3 class="qv-title h4 fw-bold mb-3" id="quickViewModalLabel">Product Title</h3>

              <div class="d-flex flex-wrap align-items-baseline gap-2 mb-3">
                <span class="qv-price fs-3 fw-bold text-primary-custom"></span>
                <span class="qv-old-price text-decoration-line-through text-muted fs-6 d-none"></span>
              </div>

              <p class="text-muted small mb-2">
                Hand-packed by our gifting team with complimentary gift wrapping and an optional personalized message card.
              </p>
              <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="qv-details-link small fw-bold text-primary-custom d-inline-block mb-4">View full details <i class="bi bi-arrow-right" aria-hidden="true"></i></a>

              <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                <div class="quantity-stepper">
                  <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="bi bi-dash" aria-hidden="true"></i></button>
                  <input type="text" value="1" readonly aria-label="Quantity">
                  <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="bi bi-plus" aria-hidden="true"></i></button>
                </div>
                <button type="button" class="btn btn-gl-primary flex-grow-1 qv-add-btn btn-add-to-cart" data-bs-dismiss="modal">
                  <i class="bi bi-bag-plus me-1"></i> Add to Cart
                </button>
              </div>

              <div class="small text-muted qv-stock" data-available="<?php esc_attr_e( 'In stock', 'giftland-thm' ); ?>" data-unavailable="<?php esc_attr_e( 'Out of stock', 'giftland-thm' ); ?>" data-preorder="<?php esc_attr_e( 'Pre-order', 'giftland-thm' ); ?>">
                <i class="bi bi-box-seam me-1" aria-hidden="true"></i><span></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>