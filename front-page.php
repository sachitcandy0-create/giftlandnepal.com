<?php
/**
 * The template for displaying the front page
 *
 * @package giftland-thm
 */

get_header();

$giftland_default_banner = get_template_directory_uri() . '/assets/images/dashain-banner.jpg';
?>

  <?php if ( get_theme_mod( 'giftland_hero_enable', true ) ) : ?>
  <!-- Hero Section (Full-Width Cinematic Slideshow) -->
  <?php 
  $hero_height   = absint( get_theme_mod( 'giftland_hero_image_height', 560 ) );
  $hero_img_fit  = get_theme_mod( 'giftland_hero_image_fit', 'cover' );

  $default_slides = array(
    1 => array( 'img' => $giftland_default_banner, 'alt' => 'GiftLand curated gift hamper' ),
    2 => array( 'img' => '', 'alt' => 'Curated celebration hamper' ),
    3 => array( 'img' => '', 'alt' => 'Personalized keepsakes' ),
    4 => array( 'img' => '', 'alt' => 'Birthday surprise box' ),
    5 => array( 'img' => '', 'alt' => 'Festive gift hamper' ),
  );

  $hero_slides = array();
  for ( $s = 1; $s <= 5; $s++ ) {
    $mod_key = 1 === $s ? 'giftland_hero_image' : "giftland_hero_image_{$s}";
    $img_val = get_theme_mod( $mod_key, $default_slides[ $s ]['img'] );
    if ( ! empty( $img_val ) ) {
      $hero_slides[] = array(
        'img' => $img_val,
        'alt' => $default_slides[ $s ]['alt'],
      );
    }
  }
  if ( empty( $hero_slides ) ) {
    $hero_slides[] = $default_slides[1];
  }

  $hero_badge     = get_theme_mod( 'giftland_hero_badge', 'EXCLUSIVE GIFT COLLECTION' );
  $hero_title     = get_theme_mod( 'giftland_hero_title', 'A Little Something' );
  $hero_highlight = get_theme_mod( 'giftland_hero_highlight', "They'll Remember." );
  $hero_btn_text  = get_theme_mod( 'giftland_hero_btn1_text', 'Shop Collection' );
  $hero_btn_url   = get_theme_mod( 'giftland_hero_btn1_url' ) ?: home_url( '/shop' );
  ?>
  <section class="hero-unimart-section py-3">
    <div class="container-fluid px-md-4 px-3">
      <div class="hero-unimart-card">
        <div id="heroGiftCarousel" class="carousel slide carousel-fade hero-unimart-carousel" data-bs-ride="carousel" data-bs-interval="5000" style="height: <?php echo esc_attr( $hero_height ); ?>px;">
          
          <!-- Slides (Full Width of Card & Proportional Height) -->
          <div class="carousel-inner">
            <?php foreach ( $hero_slides as $idx => $s ) : ?>
              <div class="carousel-item <?php echo 0 === $idx ? 'active' : ''; ?>">
                <img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" class="d-block w-100 hero-unimart-img" width="1920" height="900" style="object-fit: <?php echo esc_attr( $hero_img_fit ); ?>;" <?php echo 0 === $idx ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
                <!-- Contrast gradient scrim -->
                <div class="hero-unimart-scrim"></div>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- Centered Editorial Text Overlay (Unimart Reference Style) -->
          <div class="hero-unimart-content">
            <div class="text-center text-white px-3">
              <!-- Subtitle / Tagline -->
              <?php if ( ! empty( $hero_badge ) ) : ?>
                <p class="hero-unimart-tagline mb-2">
                  <?php echo esc_html( $hero_badge ); ?>
                </p>
              <?php endif; ?>

              <!-- Main Bold Headline -->
              <?php if ( ! empty( $hero_title ) || ! empty( $hero_highlight ) ) : ?>
                <h1 class="hero-unimart-title mb-4">
                  <?php echo esc_html( $hero_title ); ?> <br>
                  <span><?php echo esc_html( $hero_highlight ); ?></span>
                </h1>
              <?php endif; ?>

              <!-- Centered Pill Button -->
              <?php if ( ! empty( $hero_btn_text ) ) : ?>
                <div>
                  <a href="<?php echo esc_url( $hero_btn_url ); ?>" class="btn btn-unimart-cta">
                    <?php echo esc_html( $hero_btn_text ); ?>
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <?php if ( count( $hero_slides ) > 1 ) : ?>
            <!-- Carousel Controls (Prev / Next Theme Arrows) -->
            <button class="carousel-control-prev unimart-nav-btn" type="button" data-bs-target="#heroGiftCarousel" data-bs-slide="prev" aria-label="Previous Slide">
              <i class="bi bi-arrow-left" aria-hidden="true"></i>
            </button>
            <button class="carousel-control-next unimart-nav-btn" type="button" data-bs-target="#heroGiftCarousel" data-bs-slide="next" aria-label="Next Slide">
              <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </button>

            <!-- Bottom Pill Indicator Tab (Exact Unimart Style) -->
            <div class="unimart-indicator-pill-tab">
              <div class="carousel-indicators unimart-indicators m-0">
                <?php foreach ( $hero_slides as $idx => $s ) : ?>
                  <button type="button" data-bs-target="#heroGiftCarousel" data-bs-slide-to="<?php echo esc_attr( $idx ); ?>" class="<?php echo 0 === $idx ? 'active' : ''; ?>" aria-current="<?php echo 0 === $idx ? 'true' : 'false'; ?>" aria-label="Slide <?php echo esc_attr( $idx + 1 ); ?>"></button>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( get_theme_mod( 'giftland_delivery_notice_enable', false ) ) : ?>
  <!-- Delivery Notice Strip -->
  <div class="delivery-notice-bar py-2 bg-light border-bottom text-center">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-3 small">
      <?php if ( $ktm_notice = get_theme_mod( 'giftland_delivery_notice_ktm', 'Same Day Express Delivery (Order by 6 PM)' ) ) : ?>
        <span class="d-inline-flex align-items-center gap-1">
          <i class="bi bi-lightning-charge-fill text-warning"></i> <?php echo esc_html( $ktm_notice ); ?>
        </span>
      <?php endif; ?>
      <?php if ( $nepal_notice = get_theme_mod( 'giftland_delivery_notice_nepal', 'Fast Doorstep Delivery across 70+ Cities' ) ) : ?>
        <span class="d-inline-flex align-items-center gap-1 text-muted">
          &bull; <i class="bi bi-geo-alt-fill text-danger ms-2 me-1"></i> <?php echo esc_html( $nepal_notice ); ?>
        </span>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>


  <?php if ( get_theme_mod( 'giftland_categories_enable', true ) ) : ?>
  <!-- Popular Categories Section -->
  <section class="py-5">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
        <div>
          <?php if ( $cat_badge = get_theme_mod( 'giftland_categories_badge', 'Browse Collections' ) ) : ?>
            <span class="badge-pill-soft bg-primary-subtle-custom mb-2 d-inline-block"><?php echo esc_html( $cat_badge ); ?></span>
          <?php endif; ?>
          <h2 class="h2 fw-bold mb-0"><?php echo esc_html( get_theme_mod( 'giftland_categories_title', 'Shop by Category' ) ); ?></h2>
        </div>
        <?php
        $cats_link_text = get_theme_mod( 'giftland_categories_link_text', 'View All Collections' );
        $cats_link_url  = get_theme_mod( 'giftland_categories_link_url' ) ?: home_url( '/shop' );
        if ( ! empty( $cats_link_text ) ) :
          ?>
          <a href="<?php echo esc_url( $cats_link_url ); ?>" class="fw-bold text-primary-custom d-inline-flex align-items-center gap-1 mt-2 mt-sm-0">
            <?php echo esc_html( $cats_link_text ); ?> <i class="bi bi-arrow-right"></i>
          </a>
        <?php endif; ?>
      </div>

      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 g-lg-4">
        <?php
        $cat_count  = absint( get_theme_mod( 'giftland_categories_count', 6 ) );
        $categories = get_terms( array(
          'taxonomy'   => 'product_category',
          'hide_empty' => false,
          'number'     => $cat_count > 0 ? $cat_count : 12,
        ) );

        if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
          foreach ( $categories as $cat ) {
            $cat_img = get_term_meta( $cat->term_id, 'product_category_image', true );
            if ( empty( $cat_img ) ) {
              $cat_img = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';
            }
            ?>
            <div class="col">
              <a href="<?php echo esc_url( add_query_arg( 'category', $cat->slug, home_url( '/shop' ) ) ); ?>" class="category-card">
                <div class="category-thumb-wrapper">
                  <img src="<?php echo esc_url( $cat_img ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>" width="300" height="300" loading="lazy" decoding="async">
                </div>
                <h6 class="fw-bold mb-1"><?php echo esc_html( $cat->name ); ?></h6>
                <small class="text-muted"><?php echo esc_html( $cat->count ); ?> Gifts</small>
              </a>
            </div>
            <?php
          }
        }
        ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( get_theme_mod( 'giftland_deal_enable', true ) ) : 
    $deal_badge     = get_theme_mod( 'giftland_deal_badge', 'Free Delivery Across Nepal' );
    $deal_title     = get_theme_mod( 'giftland_deal_title', 'Gifts Worth Remembering, Delivered Free' );
    $deal_desc      = get_theme_mod( 'giftland_deal_desc', 'Handpicked hampers, personalized keepsakes and celebration boxes — prepared with care and delivered to your door anywhere in Nepal.' );
    $deal_price     = get_theme_mod( 'giftland_deal_price', '' );
    $deal_old_price = get_theme_mod( 'giftland_deal_old_price', '' );
    if ( function_exists( 'giftland_format_npr_price' ) ) {
      if ( ! empty( $deal_price ) && strpos( $deal_price, '$' ) === 0 ) {
        $deal_price = giftland_format_npr_price( $deal_price );
      }
      if ( ! empty( $deal_old_price ) && strpos( $deal_old_price, '$' ) === 0 ) {
        $deal_old_price = giftland_format_npr_price( $deal_old_price );
      }
    }
    $deal_btn_text  = get_theme_mod( 'giftland_deal_btn_text' ) ?: 'Shop Gifts';
    $deal_btn_url   = get_theme_mod( 'giftland_deal_btn_url' ) ?: home_url( '/shop' );
    $deal_image     = get_theme_mod( 'giftland_deal_image', $giftland_default_banner );
    $deal_target    = get_theme_mod( 'giftland_deal_target_date', '' );
  ?>
  <!-- Deal of the Day / Surprise Banner -->
  <section class="py-5">
    <div class="container">
      <div class="deal-banner" data-deal-section data-target-date="<?php echo esc_attr( $deal_target ); ?>">
        <div class="row align-items-center g-4">
          <div class="col-lg-7">
            <?php if ( ! empty( $deal_badge ) ) : ?>
              <span class="badge-pill-soft bg-primary-custom mb-3 d-inline-block"><?php echo esc_html( $deal_badge ); ?></span>
            <?php endif; ?>
            <h2 class="display-5 fw-bold text-white mb-3"><?php echo esc_html( $deal_title ); ?></h2>
            <?php if ( ! empty( $deal_desc ) ) : ?>
              <p class="lead text-light mb-4" style="opacity: 0.9;">
                <?php echo esc_html( $deal_desc ); ?>
              </p>
            <?php endif; ?>

            <div class="d-flex align-items-center gap-3 mt-4">
              <?php if ( ! empty( $deal_price ) ) : ?>
                <span class="fs-2 fw-bold text-white"><?php echo esc_html( $deal_price ); ?></span>
              <?php endif; ?>
              <?php if ( ! empty( $deal_old_price ) ) : ?>
                <span class="fs-5 text-decoration-line-through text-white"><?php echo esc_html( $deal_old_price ); ?></span>
              <?php endif; ?>
              <a href="<?php echo esc_url( $deal_btn_url ); ?>" class="btn btn-gl-primary btn-lg ms-3">
                <i class="bi bi-bag-check me-2"></i> <?php echo esc_html( $deal_btn_text ); ?>
              </a>
            </div>
          </div>

          <div class="col-lg-5 text-center">
            <img src="<?php echo esc_url( $deal_image ); ?>" alt="<?php echo esc_attr( $deal_title ); ?>" class="img-fluid rounded-gl-lg shadow-lg border border-3 border-white-50" style="max-height: 380px; object-fit: cover;" width="700" height="500" loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( get_theme_mod( 'giftland_products_enable', true ) ) : ?>
  <!-- Featured Products Section -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
          <?php if ( $prod_badge = get_theme_mod( 'giftland_products_badge', 'Curated For You' ) ) : ?>
            <span class="badge-pill-soft bg-primary-subtle-custom mb-2 d-inline-block"><?php echo esc_html( $prod_badge ); ?></span>
          <?php endif; ?>
          <h2 class="h2 fw-bold mb-0"><?php echo esc_html( get_theme_mod( 'giftland_products_title', 'Trending Gift Boxes' ) ); ?></h2>
        </div>
        <!-- Filter Tabs -->
        <ul class="nav nav-pills d-flex align-items-center flex-wrap gap-2 mt-3 mt-md-0" id="productTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="btn btn-outline-dark rounded-pill active btn-sm px-3" data-bs-toggle="pill" data-bs-target="#tab-all">All Gifts</button>
          </li>
          <li class="nav-item" role="presentation">
            <a href="<?php echo esc_url( add_query_arg( 'filter', 'bestseller', home_url( '/shop' ) ) ); ?>" class="btn btn-outline-dark rounded-pill btn-sm px-3">Best Sellers</a>
          </li>
          <li class="nav-item" role="presentation">
            <a href="<?php echo esc_url( add_query_arg( 'filter', 'sale', home_url( '/shop' ) ) ); ?>" class="btn btn-outline-dark rounded-pill btn-sm px-3">Special Offers</a>
          </li>
        </ul>
      </div>

      <div class="tab-content" id="productTabContent">
        <div class="tab-pane fade show active" id="tab-all" role="tabpanel">
          <div class="row product-grid row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-sm-3 g-md-4">
            <?php
            $prod_count = absint( get_theme_mod( 'giftland_products_count', 8 ) );
            $home_query = new WP_Query( array(
              'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
              'posts_per_page' => $prod_count > 0 ? $prod_count : 8,
              'post_status'    => 'publish',
            ) );
            $placeholder_img = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';

            if ( $home_query->have_posts() ) :
              while ( $home_query->have_posts() ) :
                $home_query->the_post();
                $pid        = get_the_ID();
                $stock     = get_post_meta( $pid, '_giftland_stock_status', true ) ?: 'instock';
                $price      = giftland_get_product_price( $pid );
                $old_price  = giftland_get_product_old_price( $pid );
                $badge      = get_post_meta( $pid, '_giftland_badge', true );
                $rating     = get_post_meta( $pid, '_giftland_rating', true ) ?: '0';
                $reviews    = get_post_meta( $pid, '_giftland_reviews_count', true ) ?: '0';
                $thumb_url  = has_post_thumbnail( $pid ) ? get_the_post_thumbnail_url( $pid, 'medium_large' ) : get_post_meta( $pid, '_giftland_image_url', true );
                if ( empty( $thumb_url ) ) {
                  $thumb_url = $placeholder_img;
                }
                $terms      = get_the_terms( $pid, 'product_category' );
                $cat_name   = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Luxury Hamper';
                ?>
                <div class="col">
                  <div class="product-card product-card-linkable">
                    <div class="product-thumb">
                      <?php if ( $badge ) : ?>
                        <div class="product-badge-group">
                          <span class="product-badge product-badge-sale"><?php echo esc_html( $badge ); ?></span>
                        </div>
                      <?php endif; ?>
                      <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" width="600" height="600" loading="lazy" decoding="async">
                      <div class="product-actions-bar">
                        <button class="product-action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" data-stock="<?php echo esc_attr( $stock ); ?>" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-old-price="<?php echo esc_attr( $old_price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" title="Quick View" aria-label="<?php echo esc_attr( sprintf( __( 'Quick view %s', 'giftland-thm' ), get_the_title() ) ); ?>">
                          <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                        <button class="product-action-btn btn-add-to-wishlist" data-stock="<?php echo esc_attr( $stock ); ?>" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" title="Add to Wishlist" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to wishlist', 'giftland-thm' ), get_the_title() ) ); ?>">
                          <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                      </div>
                    </div>
                    <div class="product-content">
                      <span class="product-cat"><?php echo esc_html( $cat_name ); ?></span>
                      <h3 class="product-title">
                        <a class="product-card-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                      </h3>
                      <div class="product-footer">
                        <div class="product-price">
                          <span class="current-price"><?php echo esc_html( $price ); ?></span>
                          <?php if ( $old_price ) : ?><span class="old-price"><?php echo esc_html( $old_price ); ?></span><?php endif; ?>
                        </div>
                        <button class="btn-add-cart-mini btn-add-to-cart" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to cart', 'giftland-thm' ), get_the_title() ) ); ?>" <?php disabled( 'outofstock' === $stock ); ?>>
                          <i class="bi bi-bag-plus" aria-hidden="true"></i> <?php echo 'outofstock' === $stock ? esc_html__( 'Out', 'giftland-thm' ) : esc_html__( 'Add', 'giftland-thm' ); ?>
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
                <div class="p-3 p-sm-5 bg-light rounded-gl-md border text-center mx-auto" style="max-width: 640px;">
                  <div class="fs-1 text-primary-custom mb-2"><i class="bi bi-gift" aria-hidden="true"></i></div>
                  <h3 class="h5 fw-bold text-dark">New gifts are on the way</h3>
                  <p class="text-muted small mb-4">Our catalog is being refreshed. Message our gifting team on WhatsApp and we will help you find or create the perfect gift.</p>
                  <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="btn btn-gl-outline rounded-pill px-4"><?php esc_html_e( 'Visit the Shop', 'giftland-thm' ); ?></a>
                    <a href="<?php echo esc_url( giftland_get_whatsapp_url( 'Hello GiftLand! I would like help choosing a gift.' ) ); ?>" target="_blank" rel="noopener" class="btn btn-gl-primary rounded-pill px-4"><i class="bi bi-whatsapp me-1" aria-hidden="true"></i> <?php esc_html_e( 'Ask our gifting team', 'giftland-thm' ); ?></a>
                  </div>
                </div>
              </div>
              <?php
            endif;
            ?>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>





  <?php if ( get_theme_mod( 'giftland_perks_enable', true ) ) : ?>
  <!-- Value Perks & Trust Badges Section -->
  <section class="py-5 bg-white border-top border-bottom">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 g-md-4">
        <?php
        $default_perks = array(
          1 => array( 'icon' => 'bi-truck', 'title' => 'Free Delivery', 'desc' => 'Free delivery across Nepal on all orders' ),
          2 => array( 'icon' => 'bi-gift', 'title' => 'Free Gift Packaging', 'desc' => 'Signature ribbon boxes & wax seal' ),
          3 => array( 'icon' => 'bi-shield-check', 'title' => 'Secure Checkout', 'desc' => 'Personal order confirmation on WhatsApp' ),
          4 => array( 'icon' => 'bi-headset', 'title' => 'Gifting Concierge', 'desc' => 'Expert advice for custom corporate gifts' ),
        );

        for ( $p = 1; $p <= 4; $p++ ) :
          $p_icon  = get_theme_mod( "giftland_perk{$p}_icon", $default_perks[ $p ]['icon'] );
          $p_title = get_theme_mod( "giftland_perk{$p}_title", $default_perks[ $p ]['title'] );
          $p_desc  = get_theme_mod( "giftland_perk{$p}_desc", $default_perks[ $p ]['desc'] );
          ?>
          <div class="col">
            <div class="perk-box h-100">
              <div class="perk-icon">
                <i class="bi <?php echo esc_attr( $p_icon ); ?>"></i>
              </div>
              <div class="perk-text">
                <h6 class="fw-bold mb-1 perk-title"><?php echo esc_html( $p_title ); ?></h6>
                <p class="small text-muted mb-0 perk-desc"><?php echo esc_html( $p_desc ); ?></p>
              </div>
            </div>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( get_theme_mod( 'giftland_newsletter_enable', true ) ) : 
    $nl_badge    = get_theme_mod( 'giftland_newsletter_badge', 'Special Subscriber Perk' );
    $nl_title    = get_theme_mod( 'giftland_newsletter_title', 'Get 20% Off Your First Gift' );
    $nl_desc     = get_theme_mod( 'giftland_newsletter_desc', 'Join the GiftLand VIP club to receive exclusive holiday gift guides, early access to limited hampers, and special seasonal discounts.' );
    $nl_btn_text = get_theme_mod( 'giftland_newsletter_btn_text', 'Get My 20% Off' );
    $nl_note     = get_theme_mod( 'giftland_newsletter_note', 'We respect your privacy. Unsubscribe at any time.' );
  ?>
  <!-- Newsletter Subscription Box -->
  <section class="py-5">
    <div class="container">
      <div class="newsletter-box">
        <?php if ( ! empty( $nl_badge ) ) : ?>
          <span class="badge-pill-soft bg-primary-custom mb-3 d-inline-block"><?php echo esc_html( $nl_badge ); ?></span>
        <?php endif; ?>
        <h2 class="display-6 fw-bold text-dark mb-2"><?php echo esc_html( $nl_title ); ?></h2>
        <?php if ( ! empty( $nl_desc ) ) : ?>
          <p class="text-muted mx-auto" style="max-width: 580px;"><?php echo esc_html( $nl_desc ); ?></p>
        <?php endif; ?>

        <form class="input-group-custom gl-newsletter-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" aria-label="<?php esc_attr_e( 'Newsletter signup', 'giftland-thm' ); ?>">
          <input type="hidden" name="action" value="giftland_subscribe_newsletter">
          <input type="hidden" name="security" value="<?php echo esc_attr( wp_create_nonce( 'giftland_newsletter_nonce' ) ); ?>">
          <div class="d-none" aria-hidden="true">
            <label for="newsletterCompany">Company</label>
            <input type="text" id="newsletterCompany" name="company" tabindex="-1" autocomplete="off">
          </div>
          <label class="visually-hidden" for="newsletterEmail"><?php esc_html_e( 'Email address', 'giftland-thm' ); ?></label>
          <input type="email" id="newsletterEmail" name="newsletter_email" placeholder="Enter your email address..." required maxlength="120" autocomplete="email">
          <button type="submit" class="btn btn-gl-primary"><?php echo esc_html( $nl_btn_text ); ?></button>
        </form>
        <p class="gl-newsletter-feedback small mt-2 mb-0 d-none" role="status" aria-live="polite"></p>

        <?php if ( ! empty( $nl_note ) ) : ?>
          <p class="small text-muted mt-3 mb-0">
            <i class="bi bi-lock me-1"></i> <?php echo esc_html( $nl_note ); ?>
          </p>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php
  // Render content from WordPress Page Editor (Pages -> Home / Front Page)
  if ( have_posts() ) :
    while ( have_posts() ) :
      the_post();
      $page_content = get_the_content();
      if ( ! empty( trim( $page_content ) ) ) :
        ?>
        <section class="py-5 bg-white border-top">
          <div class="container">
            <div class="entry-content">
              <?php the_content(); ?>
            </div>
          </div>
        </section>
        <?php
      endif;
    endwhile;
  endif;
  ?>

<?php
get_footer();
