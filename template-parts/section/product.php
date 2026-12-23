<?php
/**
 * Template Part: Product Details Section
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Check if we are viewing a single product post or a page
$product_id = get_queried_object_id();
$is_product_cpt = in_array( get_post_type(), array( 'giftland_product', 'giftland_personalized' ), true );

// If not on single product, try to fetch the latest product
if ( ! $is_product_cpt ) {
	$latest_prod = get_posts( array(
		'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
		'posts_per_page' => 1,
		'post_status'    => 'publish',
	) );
	if ( empty( $latest_prod ) ) {
		?>
		<main class="container py-5 text-center">
			<h1><?php esc_html_e( 'No products available', 'giftland-thm' ); ?></h1>
			<a class="btn btn-gl-primary mt-3" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Visit the shop', 'giftland-thm' ); ?></a>
		</main>
		<?php
		return;
	}
	$product_id = $latest_prod[0]->ID;
}

// Fetch product meta
$title        = get_the_title( $product_id );
$price        = giftland_get_product_price( $product_id );
$old_price    = giftland_get_product_old_price( $product_id );
$badge        = get_post_meta( $product_id, '_giftland_badge', true );
$stock_status = get_post_meta( $product_id, '_giftland_stock_status', true ) ?: 'instock';
$delivery_note= get_post_meta( $product_id, '_giftland_delivery_note', true ) ?: 'Dispatches in 24 hours';
$gallery_raw  = get_post_meta( $product_id, '_giftland_gallery_images', true );
$is_out_of_stock = ( 'outofstock' === $stock_status );
$is_preorder     = ( 'preorder' === $stock_status );

// Real review summary (calculated from approved customer reviews)
$review_summary = function_exists( 'giftland_get_product_review_summary' )
	? giftland_get_product_review_summary( $product_id )
	: array( 'count' => 0, 'avg' => 0 );
$rating      = $review_summary['avg'];
$reviews_cnt = $review_summary['count'];

// Prefer the featured photo, then the legacy image URL, then gallery photos.
$featured_id = get_post_thumbnail_id( $product_id );
$featured_url = $featured_id ? wp_get_attachment_image_url( $featured_id, 'large' ) : '';
$extra_images = is_string( $gallery_raw ) ? preg_split( '/[,\r\n]+/', $gallery_raw ) : array();
$gallery_urls = array();
foreach ( array_merge( array( $featured_url, get_post_meta( $product_id, '_giftland_image_url', true ) ), $extra_images ) as $candidate ) {
	if ( is_string( $candidate ) ) {
		$url = esc_url_raw( trim( $candidate ), array( 'http', 'https' ) );
		if ( $url && ! in_array( $url, $gallery_urls, true ) ) {
			$gallery_urls[] = $url;
		}
	}
}
$main_img = $gallery_urls[0] ?? '';

// Category
$terms = get_the_terms( $product_id, 'product_category' );
$cat_name = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Luxury Hampers Collection';
$cat_slug = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'hampers';

// Description
$content = get_post_field( 'post_content', $product_id );
if ( empty( trim( wp_strip_all_tags( $content ) ) ) ) {
	$content = sprintf(
		/* translators: %s: product title */
		__( '%s is part of the GiftLand collection, selected and packed with care in Nepal. Complimentary gift personalization and delivery across Nepal are available with every order.', 'giftland-thm' ),
		$title
	);
}

// What's Inside items: use product-specific meta when set, otherwise derive
// sensible category-based content instead of a generic hamper list.
$inside_items = array();
$inside_raw   = get_post_meta( $product_id, '_giftland_whats_inside', true );
if ( is_string( $inside_raw ) && '' !== trim( $inside_raw ) ) {
	$inside_lines = preg_split( '/\r\n|\r|\n|,/', $inside_raw );
	foreach ( (array) $inside_lines as $inside_line ) {
		$inside_line = trim( wp_strip_all_tags( $inside_line ) );
		if ( '' !== $inside_line ) {
			$inside_items[] = array( 'name' => $inside_line, 'desc' => '' );
		}
	}
}
if ( empty( $inside_items ) ) {
	$is_perfume = ( false !== stripos( $cat_slug, 'perfume' ) || false !== stripos( $cat_name, 'perfume' ) );
	if ( $is_perfume ) {
		$inside_items = array(
			array( 'name' => $title, 'desc' => __( 'Original fragrance in its presentation packaging', 'giftland-thm' ) ),
			array( 'name' => __( 'Protective Gift Wrap', 'giftland-thm' ), 'desc' => __( 'Wrapped and cushioned for safe delivery across Nepal', 'giftland-thm' ) ),
			array( 'name' => __( 'Complimentary Message Card', 'giftland-thm' ), 'desc' => __( 'Add a free personalized note above before adding to cart', 'giftland-thm' ) ),
		);
	} else {
		$inside_items = array(
			array( 'name' => $title, 'desc' => __( 'Selected and quality-checked by our gifting team', 'giftland-thm' ) ),
			array( 'name' => __( 'Gift Presentation', 'giftland-thm' ), 'desc' => __( 'Packed with a complimentary ribbon and optional message card', 'giftland-thm' ) ),
			array( 'name' => __( 'Delivery Protection', 'giftland-thm' ), 'desc' => __( 'Protective packaging for safe delivery across Nepal', 'giftland-thm' ) ),
		);
	}
}
$review_status = isset( $_GET['review_status'] ) ? sanitize_key( wp_unslash( $_GET['review_status'] ) ) : '';

// Price calculations
$num_price = (float) preg_replace( '/[^0-9.]/', '', str_ireplace( array( 'Rs.', 'Rs', 'NPR', '$', ',' ), '', $price ) );
$num_old   = (float) preg_replace( '/[^0-9.]/', '', str_ireplace( array( 'Rs.', 'Rs', 'NPR', '$', ',' ), '', $old_price ) );
$savings   = $num_old > $num_price ? ( $num_old - $num_price ) : 0;
?>

  <!-- Breadcrumb -->
  <div class="container pt-4">
    <div class="product-detail-nav d-flex align-items-start justify-content-between gap-3 mb-4">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>">Shop</a></li>
          <li class="breadcrumb-item"><a href="<?php echo esc_url( add_query_arg( 'category', $cat_slug, home_url( '/shop' ) ) ); ?>"><?php echo esc_html( $cat_name ); ?></a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $title ); ?></li>
        </ol>
      </nav>
      <a class="product-close" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" aria-label="<?php esc_attr_e( 'Close product details and return to shop', 'giftland-thm' ); ?>" title="<?php esc_attr_e( 'Return to shop', 'giftland-thm' ); ?>">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </a>
    </div>
  </div>

  <!-- Product Showcase -->
  <main class="container mb-5">
    <div class="row g-4 g-xl-5">
      <div class="col-lg-6" data-product-gallery>
        <div class="gallery-stage">
          <?php if ( $main_img ) : ?>
            <img id="mainGalleryImg" src="<?php echo esc_url( $main_img ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="gallery-main-img" loading="eager" fetchpriority="high" decoding="async">
          <?php endif; ?>
          <div class="gallery-placeholder"<?php echo $main_img ? ' hidden' : ''; ?>>
            <i class="bi bi-image" aria-hidden="true"></i>
            <span><?php esc_html_e( 'Product photo unavailable', 'giftland-thm' ); ?></span>
          </div>
          <?php if ( $badge ) : ?>
            <span class="badge-pill-soft bg-primary-custom position-absolute top-0 start-0 m-3">
              <?php echo esc_html( $badge ); ?>
            </span>
          <?php endif; ?>
        </div>

        <?php if ( count( $gallery_urls ) > 1 ) : ?>
          <div class="gallery-thumbs">
            <?php foreach ( $gallery_urls as $idx => $g_url ) : ?>
              <?php $image_label = sprintf( __( 'View photo %1$d of %2$d for %3$s', 'giftland-thm' ), $idx + 1, count( $gallery_urls ), $title ); ?>
              <a href="<?php echo esc_url( $g_url ); ?>" class="gallery-thumb-item"<?php echo 0 === $idx ? ' aria-current="true"' : ''; ?> aria-label="<?php echo esc_attr( $image_label ); ?>">
                <?php if ( $g_url === $featured_url ) : ?>
                  <?php echo wp_get_attachment_image( $featured_id, 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
                <?php else : ?>
                  <img src="<?php echo esc_url( $g_url ); ?>" alt="" width="72" height="72" loading="lazy" decoding="async">
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Right: Product Information & Customization -->
      <div class="col-lg-6 product-details-container">
        <span class="badge-pill-soft bg-primary-subtle-custom mb-2 d-inline-block"><?php echo esc_html( $cat_name ); ?></span>
        <h1 class="h2 fw-bold text-dark mb-3"><?php echo esc_html( $title ); ?></h1>

        <div class="d-flex flex-wrap align-items-baseline gap-2 mb-3">
          <span class="fs-2 fw-bold text-primary-custom"><?php echo esc_html( $price ); ?></span>
          <?php if ( $old_price ) : ?>
            <span class="fs-5 text-decoration-line-through text-muted"><?php echo esc_html( $old_price ); ?></span>
          <?php endif; ?>
          <?php if ( $savings > 0 ) : ?>
            <span class="badge bg-success-subtle text-success fw-bold px-2 py-1 rounded">Save Rs. <?php echo esc_html( number_format( $savings, 2 ) ); ?></span>
          <?php endif; ?>
          <?php if ( $is_out_of_stock ) : ?>
            <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1 rounded">Out of Stock</span>
          <?php elseif ( $is_preorder ) : ?>
            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold px-2 py-1 rounded">Pre-Order</span>
          <?php else : ?>
            <span class="badge bg-success-subtle text-success fw-bold px-2 py-1 rounded">In Stock</span>
          <?php endif; ?>
        </div>

        <div class="text-muted mb-4 lead fs-6">
          <?php echo wp_kses_post( wpautop( $content ) ); ?>
        </div>

        <!-- Personalization Box -->
        <div class="p-3 bg-light rounded-gl-md border mb-4">
          <h5 class="fw-bold fs-6 mb-3"><i class="bi bi-pencil-square text-primary-custom me-2"></i> Free Personalization Options</h5>
          
          <div class="mb-3">
            <label class="form-label small fw-bold text-dark" for="recipientNameInput">Recipient's Name (for Gift Tag)</label>
            <input type="text" id="recipientNameInput" class="form-control form-control-sm" placeholder="e.g. Sita Sharma" maxlength="80" autocomplete="off">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold text-dark" for="giftMessageInput">Complimentary Greeting Card Message</label>
            <textarea id="giftMessageInput" class="form-control form-control-sm" rows="2" placeholder="Write your heartfelt message here (up to 200 characters)..." maxlength="200"></textarea>
          </div>

          <div>
            <span class="form-label small fw-bold text-dark d-block" id="ribbonStyleLabel">Ribbon Style</span>
            <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-labelledby="ribbonStyleLabel">
              <input type="radio" class="btn-check" name="ribbonColor" id="ribbon1" value="Festive Crimson" checked>
              <label class="btn btn-sm ribbon-choice rounded-pill" for="ribbon1">Festive Crimson</label>

              <input type="radio" class="btn-check" name="ribbonColor" id="ribbon2" value="Champagne Gold">
              <label class="btn btn-sm ribbon-choice rounded-pill" for="ribbon2">Champagne Gold</label>

              <input type="radio" class="btn-check" name="ribbonColor" id="ribbon3" value="Midnight Indigo">
              <label class="btn btn-sm ribbon-choice rounded-pill" for="ribbon3">Midnight Indigo</label>
            </div>
          </div>
        </div>

        <!-- Purchase Stepper & Actions -->
        <div class="product-purchase-actions d-flex flex-wrap align-items-center gap-2 mb-4">
          <div class="quantity-stepper">
            <button type="button" class="qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'giftland-thm' ); ?>"><i class="bi bi-dash" aria-hidden="true"></i></button>
            <input type="text" id="productQtyInput" value="1" readonly inputmode="numeric" aria-label="<?php esc_attr_e( 'Quantity', 'giftland-thm' ); ?>">
            <button type="button" class="qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'giftland-thm' ); ?>"><i class="bi bi-plus" aria-hidden="true"></i></button>
          </div>

          <button class="btn btn-gl-primary btn-lg flex-grow-1 btn-add-to-cart" data-id="<?php echo esc_attr( $product_id ); ?>" data-title="<?php echo esc_attr( $title ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-img="<?php echo esc_url( $main_img ); ?>" data-url="<?php echo esc_url( get_permalink( $product_id ) ); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" <?php disabled( $is_out_of_stock ); ?>>
            <i class="bi bi-bag-plus me-2"></i> <?php echo $is_out_of_stock ? esc_html__( 'Out of Stock', 'giftland-thm' ) : esc_html__( 'Add to Gift Cart', 'giftland-thm' ); ?>
          </button>

          <button class="btn-icon-round btn-add-to-wishlist" title="Save to Wishlist" aria-label="<?php echo esc_attr( sprintf( __( 'Save %s to wishlist', 'giftland-thm' ), $title ) ); ?>" aria-pressed="false" data-stock="<?php echo esc_attr( $stock_status ); ?>" data-id="<?php echo esc_attr( $product_id ); ?>" data-title="<?php echo esc_attr( $title ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-img="<?php echo esc_url( $main_img ); ?>" data-url="<?php echo esc_url( get_permalink( $product_id ) ); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>">
            <i class="bi bi-heart fs-5"></i>
          </button>
        </div>
        <?php if ( $is_out_of_stock ) : ?>
          <div class="alert alert-danger small py-2 mb-4"><i class="bi bi-exclamation-circle me-1"></i> This item is currently out of stock. Please check back soon or contact us for availability.</div>
        <?php endif; ?>

        <!-- Trust Badges -->
        <div class="d-flex flex-wrap gap-4 pt-3 border-top text-muted small">
          <div><i class="bi bi-truck text-primary-custom me-1"></i> <?php echo esc_html( $delivery_note ); ?></div>
          <div><i class="bi bi-box-seam text-primary-custom me-1"></i> Signature Satin Ribbon Gift Box</div>
          <div><i class="bi bi-arrow-repeat text-primary-custom me-1"></i> 100% Satisfaction Guaranteed</div>
        </div>
      </div>
    </div>

    <!-- Product Tabs (Description, What's Inside, Reviews, Shipping) -->
    <div class="mt-5 pt-4 border-top">
      <ul class="nav nav-tabs justify-content-md-center border-bottom-0 mb-4 nav-tabs-mobile-scroll" id="prodTabs" role="tablist">
        <li class="nav-item">
          <button class="nav-link active fw-bold text-dark px-4 py-2" data-bs-toggle="tab" data-bs-target="#tab-details">Description &amp; Story</button>
        </li>
        <li class="nav-item">
          <button class="nav-link fw-bold text-dark px-4 py-2" data-bs-toggle="tab" data-bs-target="#tab-inside">What's Inside</button>
        </li>
        <li class="nav-item">
          <button class="nav-link fw-bold text-dark px-4 py-2" data-bs-toggle="tab" data-bs-target="#tab-reviews">Customer Reviews (<?php echo esc_html( $reviews_cnt ); ?>)</button>
        </li>
        <li class="nav-item">
          <button class="nav-link fw-bold text-dark px-4 py-2" data-bs-toggle="tab" data-bs-target="#tab-shipping">Shipping &amp; Delivery</button>
        </li>
      </ul>

      <div class="tab-content bg-white p-4 p-md-5 rounded-gl-md border shadow-gl-sm" id="prodTabsContent">
        <div class="tab-pane fade show active" id="tab-details">
          <h4 class="fw-bold mb-3">About This Gift</h4>
          <p class="text-muted leading-relaxed">
            <?php echo esc_html( $title ); ?> is hand-checked and packed by the GiftLand team in Nepal. Every order includes complimentary gift personalization — add a gift tag name, greeting card message and ribbon style above before adding it to your cart.
          </p>
          <p class="text-muted leading-relaxed mb-0">
            Have a question about this item, bulk gifting or delivery timing? Message our gifting team on WhatsApp and we will be happy to help.
          </p>
        </div>

        <div class="tab-pane fade" id="tab-inside">
          <h4 class="fw-bold mb-3">What's Inside</h4>
          <div class="row g-3">
            <?php foreach ( $inside_items as $inside_item ) : ?>
              <div class="col-md-6">
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-gl-sm h-100">
                  <i class="bi bi-check2-circle text-primary-custom fs-4" aria-hidden="true"></i>
                  <div>
                    <h6 class="fw-bold mb-0"><?php echo esc_html( $inside_item['name'] ); ?></h6>
                    <?php if ( ! empty( $inside_item['desc'] ) ) : ?>
                      <small class="text-muted"><?php echo esc_html( $inside_item['desc'] ); ?></small>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="tab-pane fade" id="tab-reviews">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div>
              <h4 class="fw-bold mb-1">Customer Reviews</h4>
              <?php if ( $reviews_cnt > 0 ) : ?>
                <p class="text-muted small mb-0 d-flex align-items-center gap-2 flex-wrap">
                  <?php echo giftland_render_star_rating( $rating ); ?>
                  <span><strong><?php echo esc_html( number_format( (float) $rating, 1 ) ); ?></strong> / 5 based on <?php echo esc_html( $reviews_cnt ); ?> <?php echo 1 === (int) $reviews_cnt ? 'review' : 'reviews'; ?></span>
                </p>
              <?php else : ?>
                <p class="text-muted small mb-0">No reviews yet. Share your experience with this gift!</p>
              <?php endif; ?>
            </div>
            <a href="#writeReview" class="btn btn-sm btn-outline-dark rounded-pill"><i class="bi bi-pencil-square me-1"></i> Write a Review</a>
          </div>

          <?php
          $review_query = new WP_Query( array(
            'post_type'      => 'product_review',
            'post_status'    => 'publish',
            'posts_per_page' => 20,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_query'     => array(
              array(
                'key'     => '_review_product_id',
                'value'   => $product_id,
                'compare' => '=',
                'type'    => 'NUMERIC',
              ),
            ),
          ) );
          ?>

          <?php if ( $review_query->have_posts() ) : ?>
            <div class="d-flex flex-column gap-3 mb-5">
              <?php while ( $review_query->have_posts() ) : $review_query->the_post(); ?>
                <?php
                $r_rating   = absint( get_post_meta( get_the_ID(), '_review_rating', true ) );
                $r_name     = get_post_meta( get_the_ID(), '_review_author_name', true );
                $r_verified = get_post_meta( get_the_ID(), '_review_verified', true );
                $r_title    = get_the_title();
                ?>
                <div class="p-3 bg-light rounded-gl-sm gl-review-item">
                  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                      <strong class="text-dark"><?php echo esc_html( $r_name ? $r_name : 'Anonymous' ); ?></strong>
                      <?php if ( $r_verified ) : ?>
                        <span class="badge bg-success-subtle text-success small"><i class="bi bi-patch-check-fill"></i> Verified Buyer</span>
                      <?php endif; ?>
                      <span class="text-muted small"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
                    </div>
                    <span class="text-accent-custom small"><?php echo giftland_render_star_rating( $r_rating ); ?></span>
                  </div>
                  <?php if ( $r_title && 0 !== strpos( $r_title, 'Review by ' ) ) : ?>
                    <h6 class="fw-bold mb-1"><?php echo esc_html( $r_title ); ?></h6>
                  <?php endif; ?>
                  <p class="text-muted small mb-0"><?php echo esc_html( get_the_content() ); ?></p>
                </div>
              <?php endwhile; ?>
              <?php wp_reset_postdata(); ?>
            </div>
          <?php else : ?>
            <div class="p-4 bg-light rounded-gl-sm text-center mb-5">
              <i class="bi bi-chat-square-quote fs-2 text-muted d-block mb-2"></i>
              <p class="text-muted mb-0">There are no customer reviews for this product yet. Be the first to share your thoughts!</p>
            </div>
          <?php endif; ?>

          <div class="p-4 bg-light rounded-gl-md border" id="writeReview">
            <h5 class="fw-bold mb-3"><i class="bi bi-pencil-square text-primary-custom me-2"></i>Write a Review</h5>
            <?php if ( 'success' === $review_status ) : ?>
              <div class="alert alert-success small" role="status"><?php esc_html_e( 'Thank you! Your review has been submitted and will appear once it is approved.', 'giftland-thm' ); ?></div>
            <?php elseif ( 'error' === $review_status ) : ?>
              <div class="alert alert-danger small" role="alert"><?php esc_html_e( 'Your review could not be submitted. Please check the form and try again.', 'giftland-thm' ); ?></div>
            <?php endif; ?>
            <form class="gl-review-form" data-product-id="<?php echo esc_attr( $product_id ); ?>" method="post" action="<?php echo esc_url( get_permalink( $product_id ) . '#writeReview' ); ?>">
              <input type="hidden" name="action" value="giftland_submit_review">
              <input type="hidden" name="gl_review_submit" value="1">
              <input type="hidden" name="security" value="<?php echo esc_attr( wp_create_nonce( 'giftland_review_nonce' ) ); ?>">
              <input type="hidden" name="product_id" value="<?php echo esc_attr( $product_id ); ?>">

              <div class="d-none" aria-hidden="true">
                <label for="reviewWebsite">Website</label>
                <input type="text" id="reviewWebsite" name="website" tabindex="-1" autocomplete="off">
              </div>

              <div class="mb-3">
                <label class="form-label small fw-bold d-block">Your Rating *</label>
                <div class="gl-star-input" role="radiogroup" aria-label="Your Rating">
                  <?php for ( $i = 5; $i >= 1; $i-- ) : ?>
                    <input type="radio" class="btn-check gl-star-radio" name="rating" id="reviewStar<?php echo (int) $i; ?>" value="<?php echo (int) $i; ?>" autocomplete="off" required>
                    <label class="gl-star-label" for="reviewStar<?php echo (int) $i; ?>" title="<?php echo esc_attr( $i . ' star' . ( $i > 1 ? 's' : '' ) ); ?>"><span class="visually-hidden"><?php echo esc_html( $i . ' star' . ( $i > 1 ? 's' : '' ) ); ?></span><i class="bi bi-star-fill" aria-hidden="true"></i></label>
                  <?php endfor; ?>
                </div>
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-bold" for="reviewAuthorName">Your Name *</label>
                  <input type="text" class="form-control form-control-sm" id="reviewAuthorName" name="author_name" placeholder="e.g. Sophia P." required maxlength="80">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-bold" for="reviewAuthorEmail">Email Address * <span class="text-muted fw-normal">(not published)</span></label>
                  <input type="email" class="form-control form-control-sm" id="reviewAuthorEmail" name="author_email" placeholder="you@example.com" required maxlength="120">
                </div>
                <div class="col-12">
                  <label class="form-label small fw-bold" for="reviewTitle">Review Title</label>
                  <input type="text" class="form-control form-control-sm" id="reviewTitle" name="review_title" placeholder="Summarize your experience" maxlength="120">
                </div>
                <div class="col-12">
                  <label class="form-label small fw-bold" for="reviewContent">Your Review *</label>
                  <textarea class="form-control form-control-sm" id="reviewContent" name="review_content" rows="4" placeholder="What did you love about this gift?" required minlength="10" maxlength="3000"></textarea>
                </div>
              </div>

              <div class="mt-3 d-flex flex-wrap align-items-center gap-3">
                <button type="submit" class="btn btn-gl-primary px-4"><i class="bi bi-send me-1"></i> Submit Review</button>
                <small class="text-muted">Reviews are published after moderation.</small>
              </div>
              <div class="gl-review-feedback mt-3 d-none"></div>
            </form>
          </div>
        </div>

        <div class="tab-pane fade" id="tab-shipping">
          <h4 class="fw-bold mb-3">Delivery Information</h4>
          <p class="text-muted leading-relaxed">
            Orders placed before 2:00 PM (NPT) are typically prepared and dispatched the same business day. Every gift is packed with protective packaging and a complimentary signature gift box.
          </p>
          <ul class="text-muted small leading-relaxed">
            <li><strong>Standard Delivery (2-4 business days):</strong> FREE across Nepal on all orders</li>
            <li><strong>Express Delivery (1-2 business days):</strong> Available in major cities</li>
            <li><strong>Same-Day Kathmandu Valley:</strong> Contact us for availability</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    <div class="mt-5 pt-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="h4 fw-bold mb-0">You May Also Adore</h3>
        <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="fw-bold text-primary-custom">View All Gifts <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-sm-3 g-md-4">
        <?php
        $related_args = array(
          'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
          'posts_per_page' => 4,
          'post__not_in'   => array( $product_id ),
          'post_status'    => 'publish',
        );
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
          $related_args['tax_query'] = array(
            array(
              'taxonomy' => 'product_category',
              'field'    => 'term_id',
              'terms'    => wp_list_pluck( $terms, 'term_id' ),
            ),
          );
        }
        $related_query = new WP_Query( $related_args );

        if ( $related_query->have_posts() ) :
          while ( $related_query->have_posts() ) :
            $related_query->the_post();
            $r_id    = get_the_ID();
            $r_price = giftland_get_product_price( $r_id );
            if ( has_post_thumbnail( $r_id ) ) {
              $r_thumb = get_the_post_thumbnail_url( $r_id, 'medium_large' );
            } else {
              $r_thumb = get_post_meta( $r_id, '_giftland_image_url', true );
              if ( ! $r_thumb ) {
                $r_thumb = $placeholder_img;
              }
            }
            $r_terms = get_the_terms( $r_id, 'product_category' );
            $r_cat   = ( ! empty( $r_terms ) && ! is_wp_error( $r_terms ) ) ? $r_terms[0]->name : 'Gifts';
            $r_stock = get_post_meta( $r_id, '_giftland_stock_status', true ) ?: 'instock';
            ?>
            <div class="col">
              <div class="product-card">
                <div class="product-thumb">
                  <img src="<?php echo esc_url( $r_thumb ); ?>" alt="<?php the_title_attribute(); ?>" width="600" height="600" loading="lazy" decoding="async">
                  <div class="product-actions-bar">
                    <button class="product-action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" data-stock="<?php echo esc_attr( $r_stock ); ?>" data-id="<?php echo esc_attr( $r_id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $r_price ); ?>" data-img="<?php echo esc_url( $r_thumb ); ?>" data-cat="<?php echo esc_attr( $r_cat ); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>" title="Quick View" aria-label="<?php echo esc_attr( sprintf( __( 'Quick view %s', 'giftland-thm' ), get_the_title() ) ); ?>">
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    <button class="product-action-btn btn-add-to-wishlist" title="Add to Wishlist" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to wishlist', 'giftland-thm' ), get_the_title() ) ); ?>" data-stock="<?php echo esc_attr( $r_stock ); ?>" data-id="<?php echo esc_attr( $r_id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $r_price ); ?>" data-img="<?php echo esc_url( $r_thumb ); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>" data-cat="<?php echo esc_attr( $r_cat ); ?>">
                      <i class="bi bi-heart"></i>
                    </button>
                  </div>
                </div>
                <div class="product-content">
                  <span class="product-cat"><?php echo esc_html( $r_cat ); ?></span>
                  <h3 class="product-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                  <div class="product-footer">
                    <div class="product-price">
                      <span class="current-price"><?php echo esc_html( $r_price ); ?></span>
                    </div>
                    <button class="btn-add-cart-mini btn-add-to-cart" data-id="<?php echo esc_attr( $r_id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $r_price ); ?>" data-img="<?php echo esc_url( $r_thumb ); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>" data-cat="<?php echo esc_attr( $r_cat ); ?>" <?php disabled( 'outofstock' === $r_stock ); ?>><?php echo 'outofstock' === $r_stock ? 'Out' : '<i class="bi bi-bag-plus"></i> Add'; ?></button>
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
            <div class="p-4 bg-white rounded-gl-md border text-center text-muted small">
              <?php esc_html_e( 'More gifts are on the way.', 'giftland-thm' ); ?>
              <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="fw-bold text-primary-custom ms-1"><?php esc_html_e( 'Browse the full shop', 'giftland-thm' ); ?></a>
            </div>
          </div>
          <?php
        endif;
        ?>
      </div>
    </div>
  </main>
