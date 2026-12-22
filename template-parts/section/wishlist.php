<?php
/**
 * Template Part: Wishlist Section
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

  <!-- Page Header Banner -->
  <header class="page-header-banner">
    <div class="container text-center">
      <span class="badge bg-white text-danger rounded-pill px-3 py-2 mb-2 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.75rem;">
        <i class="bi bi-heart-fill me-1" aria-hidden="true"></i> Curated Favorites
      </span>
      <h1 class="h2 fw-bold text-white mb-2">My Saved Wishlist</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
        </ol>
      </nav>
    </div>
  </header>

  <!-- Wishlist Main Content -->
  <main class="container my-5">
    <div class="row g-4">
      <div class="col-12">
        <!-- Wishlist Box Card -->
        <div class="bg-white rounded-gl-md border shadow-gl-sm p-3 p-md-4">
          
          <!-- Toolbar Header -->
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom" id="wishlistToolbar">
            <div>
              <h5 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-box2-heart text-primary-custom"></i>
                <span>Saved Gift Items</span>
                <span class="badge rounded-pill bg-danger-subtle text-danger fs-6 px-2 py-1" id="wishlistCountPill">0</span>
              </h5>
              <p class="text-muted small mb-0">Items saved here remain stored on this device so you can return anytime. Use <strong>Share Wishlist</strong> to send your saved items to someone else.</p>
            </div>
            
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <button type="button" class="btn btn-sm btn-gl-outline d-inline-flex align-items-center gap-1" id="btnShareWishlist" onclick="shareWishlist()" aria-label="Share wishlist with friends">
                <i class="bi bi-share" aria-hidden="true"></i> Share Wishlist
              </button>
              <button type="button" class="btn btn-sm btn-gl-primary d-inline-flex align-items-center gap-1" id="btnMoveAllToCart" onclick="moveAllWishlistToCart()" aria-label="Move all wishlist items to cart">
                <i class="bi bi-bag-plus" aria-hidden="true"></i> Move All to Cart
              </button>
              <button type="button" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" id="btnClearWishlist" onclick="clearAllWishlist()" aria-label="Clear all wishlist items">
                <i class="bi bi-trash3" aria-hidden="true"></i> Clear All
              </button>
            </div>
          </div>

          <!-- Wishlist Table (Desktop & Tablets) -->
          <div class="table-responsive d-none d-md-block" id="wishlistTableWrapper">
            <table class="table wishlist-table align-middle mb-0" id="wishlistTable">
              <thead>
                <tr>
                  <th scope="col" style="min-width: 320px;">Gift Details</th>
                  <th scope="col" style="width: 140px;">Price</th>
                  <th scope="col" style="width: 170px;">Stock Status</th>
                  <th scope="col" class="text-end" style="width: 220px;">Actions</th>
                </tr>
              </thead>
              <tbody id="wishlistTableBody">
                <!-- Dynamically populated by JS from localStorage -->
              </tbody>
            </table>
          </div>

          <!-- Wishlist Cards (Mobile) -->
          <div class="d-md-none" id="wishlistMobileCards">
            <!-- Dynamically populated by JS from localStorage -->
          </div>

          <!-- Empty Wishlist State -->
          <div id="emptyWishlistState" class="text-center py-5 d-none">
            <div class="empty-wishlist-icon-wrapper mb-3 mx-auto">
              <i class="bi bi-heart text-danger"></i>
            </div>
            <h4 class="fw-bold mb-2">Your Wishlist is Empty</h4>
            <p class="text-muted max-w-500 mx-auto mb-4" style="max-width: 460px;">
              You haven't saved any gift ideas yet! Explore our luxury hampers, personalized keepsakes, and sweet surprises to save your favorites.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
              <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-gl-primary px-4 py-2">
                <i class="bi bi-shop me-1"></i> Browse Gift Catalog
              </a>
              <a href="<?php echo esc_url( home_url( '/personalize' ) ); ?>" class="btn btn-gl-outline px-4 py-2">
                <i class="bi bi-magic me-1"></i> Personalize a Gift
              </a>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Suggested Gifts / Discover More -->
    <section class="mt-5 pt-3">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
          <span class="badge-pill-soft bg-primary-subtle-custom mb-1 d-inline-block">Inspiration</span>
          <h3 class="h4 fw-bold mb-0">Popular Gifts to Explore</h3>
        </div>
        <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-gl-outline btn-sm">
          View All Gifts <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-sm-3 g-md-4 wishlist-suggestions" id="wishlistSuggestions">
        <?php
        $suggested_query = new WP_Query( array(
          'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
          'posts_per_page' => 8,
          'post_status'    => 'publish',
          'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
        ) );
        $placeholder_img = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';

        if ( $suggested_query->have_posts() ) :
          while ( $suggested_query->have_posts() ) :
            $suggested_query->the_post();
            $s_id        = get_the_ID();
            $s_price     = function_exists( 'giftland_get_product_price' ) ? giftland_get_product_price( $s_id ) : get_post_meta( $s_id, '_giftland_price', true );
            $s_old_price = function_exists( 'giftland_get_product_old_price' ) ? giftland_get_product_old_price( $s_id ) : '';
            $s_badge     = get_post_meta( $s_id, '_giftland_badge', true );
            $s_thumb_url = has_post_thumbnail( $s_id ) ? get_the_post_thumbnail_url( $s_id, 'medium_large' ) : get_post_meta( $s_id, '_giftland_image_url', true );
            if ( empty( $s_thumb_url ) ) {
              $s_thumb_url = $placeholder_img;
            }
            $s_terms     = get_the_terms( $s_id, 'product_category' );
            $s_cat       = ( ! empty( $s_terms ) && ! is_wp_error( $s_terms ) ) ? $s_terms[0]->name : 'Gift';
            $s_stock     = get_post_meta( $s_id, '_giftland_stock_status', true ) ?: 'instock';
            ?>
            <div class="col" data-suggest-cat="<?php echo esc_attr( strtolower( $s_cat ) ); ?>">
              <div class="product-card h-100">
                <div class="product-thumb">
                  <?php if ( $s_badge ) : ?>
                    <div class="product-badge-group">
                      <span class="product-badge product-badge-sale"><?php echo esc_html( $s_badge ); ?></span>
                    </div>
                  <?php endif; ?>
                  <img src="<?php echo esc_url( $s_thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" width="600" height="600" loading="lazy" decoding="async">
                  <div class="product-actions-bar">
                    <button class="product-action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" data-stock="<?php echo esc_attr( $s_stock ); ?>" data-id="<?php echo esc_attr( $s_id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $s_price ); ?>" data-old-price="<?php echo esc_attr( $s_old_price ); ?>" data-img="<?php echo esc_url( $s_thumb_url ); ?>" data-cat="<?php echo esc_attr( $s_cat ); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>" title="Quick View" aria-label="<?php echo esc_attr( sprintf( __( 'Quick view %s', 'giftland-thm' ), get_the_title() ) ); ?>">
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    <button class="product-action-btn btn-add-to-wishlist" data-stock="<?php echo esc_attr( $s_stock ); ?>" data-id="<?php echo esc_attr( $s_id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $s_price ); ?>" data-img="<?php echo esc_url( $s_thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $s_cat ); ?>" title="Add to Wishlist" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to wishlist', 'giftland-thm' ), get_the_title() ) ); ?>">
                      <i class="bi bi-heart" aria-hidden="true"></i>
                    </button>
                  </div>
                </div>
                <div class="product-content">
                  <span class="product-cat"><?php echo esc_html( $s_cat ); ?></span>
                  <h3 class="product-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  </h3>
                  <div class="product-footer">
                    <div class="product-price">
                      <span class="current-price"><?php echo esc_html( $s_price ? $s_price : __( 'Ask for price', 'giftland-thm' ) ); ?></span>
                      <?php if ( $s_old_price ) : ?><span class="old-price"><?php echo esc_html( $s_old_price ); ?></span><?php endif; ?>
                    </div>
                    <button class="btn btn-sm btn-gl-primary btn-add-to-cart" data-id="<?php echo esc_attr( $s_id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $s_price ); ?>" data-img="<?php echo esc_url( $s_thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $s_cat ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to cart', 'giftland-thm' ), get_the_title() ) ); ?>" <?php disabled( 'outofstock' === $s_stock ); ?>>
                      <i class="bi bi-bag-plus" aria-hidden="true"></i> <?php echo 'outofstock' === $s_stock ? esc_html__( 'Out of Stock', 'giftland-thm' ) : esc_html__( 'Add', 'giftland-thm' ); ?>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <?php
          endwhile;
          wp_reset_postdata();
        else :
          ?>
          <div class="col-12">
            <div class="p-4 bg-white rounded-gl-md border text-center">
              <p class="text-muted small mb-3"><?php esc_html_e( 'Our catalog is being refreshed. Tell us what kind of gift you are looking for and we will help.', 'giftland-thm' ); ?></p>
              <a href="<?php echo esc_url( giftland_get_whatsapp_url( 'Hello GiftLand! I would like help choosing a gift.' ) ); ?>" target="_blank" rel="noopener" class="btn btn-gl-primary btn-sm rounded-pill px-4">
                <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> <?php esc_html_e( 'Ask our gifting team', 'giftland-thm' ); ?>
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- Perks / Gifting Guarantees Bar -->
    <div class="row g-3 mt-5 pt-3 border-top">
      <div class="col-sm-6 col-lg-3">
        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-gl-sm">
          <i class="bi bi-gift fs-2 text-primary-custom" aria-hidden="true"></i>
          <div>
            <h6 class="fw-bold mb-0">Free Signature Box</h6>
            <small class="text-muted">Luxury ribbon &amp; paper wrapping</small>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-gl-sm">
          <i class="bi bi-truck fs-2 text-primary-custom"></i>
          <div>
            <h6 class="fw-bold mb-0">Express Dispatch</h6>
            <small class="text-muted">Delivered directly on schedule</small>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-gl-sm">
          <i class="bi bi-card-text fs-2 text-primary-custom" aria-hidden="true"></i>
          <div>
            <h6 class="fw-bold mb-0">Custom Greeting Card</h6>
            <small class="text-muted">Personal message with wax seal</small>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-gl-sm">
          <i class="bi bi-shield-check fs-2 text-primary-custom"></i>
          <div>
            <h6 class="fw-bold mb-0">100% Delight Guarantee</h6>
            <small class="text-muted">Hassle-free replacement policy</small>
          </div>
        </div>
      </div>
    </div>
  </main>
