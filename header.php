<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <?php
  $topbar_phone         = giftland_resolve_contact_phone( get_theme_mod( 'giftland_header_phone', '' ) );
  $topbar_phone_display = giftland_format_phone_display( $topbar_phone );
  $topbar_phone_url     = trim( (string) get_theme_mod( 'giftland_header_phone_url', '' ) );
  if ( '' === $topbar_phone_url || false !== strpos( $topbar_phone_url, '800' ) || false !== strpos( $topbar_phone_url, '4438526' ) ) {
    $topbar_phone_url = giftland_phone_tel_url( $topbar_phone );
  }
  ?>
  <?php if ( get_theme_mod( 'giftland_topbar_enable', true ) ) : ?>
  <!-- Top Notification Bar -->
  <div class="top-bar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-1">
      <div class="d-none d-sm-flex align-items-center gap-3">
        <span><i class="bi bi-gift text-primary-custom me-1"></i> <?php echo wp_kses_post( get_theme_mod( 'giftland_topbar_announcement', 'Special: <strong>Free Gift Wrapping</strong> &amp; Greeting Card on all orders!' ) ); ?></span>
      </div>
      <div class="d-flex align-items-center gap-4 ms-sm-auto mx-auto me-sm-0">
        <span>
          <i class="bi bi-telephone me-1"></i>
          <a href="<?php echo esc_url( $topbar_phone_url ); ?>" class="text-white text-decoration-none" aria-label="<?php echo esc_attr( 'Call ' . $topbar_phone_display ); ?>">
            Help: <?php echo esc_html( $topbar_phone_display ); ?>
          </a>
        </span>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Main Navbar -->
  <nav class="navbar navbar-expand-lg navbar-gl sticky-top" aria-label="Main navigation">
    <div class="container">
      <!-- Brand Logo -->
      <?php if ( has_custom_logo() ) : ?>
        <div class="site-logo"><?php the_custom_logo(); ?></div>
      <?php else : ?>
        <a class="navbar-brand navbar-brand-gl" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <span class="brand-icon"><i class="bi bi-box2-heart-fill"></i></span>
          <span><?php echo esc_html( get_theme_mod( 'giftland_brand_prefix', 'Gift' ) ); ?><span class="brand-accent"><?php echo esc_html( get_theme_mod( 'giftland_brand_suffix', 'Land' ) ); ?></span></span>
        </a>
      <?php endif; ?>

      <!-- Search Input in Navbar (Desktop) -->
      <form class="header-search d-none d-lg-block mx-lg-2 mx-xl-4" action="<?php echo esc_url( home_url( '/shop' ) ); ?>" method="get" role="search">
        <div class="search-input-wrapper position-relative">
          <i class="bi bi-search search-icon" aria-hidden="true"></i>
          <input type="text" name="s" class="form-control" placeholder="<?php echo esc_attr( get_theme_mod( 'giftland_search_placeholder', 'Search gifts, flowers, hampers...' ) ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" aria-label="Search">
          <input type="hidden" name="post_type" value="giftland_product">
        </div>
      </form>

      <!-- Right Action Group (Always visible on Mobile & Desktop) -->
      <div class="d-flex align-items-center gap-2 gap-sm-3 ms-auto ms-lg-2 order-lg-3">
        <!-- Wishlist -->
        <a href="<?php echo esc_url( home_url( '/wishlist' ) ); ?>" class="btn-icon-round position-relative text-decoration-none <?php echo is_page( 'wishlist' ) ? 'active' : ''; ?>" title="Wishlist" aria-label="View wishlist">
          <i class="bi bi-heart fs-5" aria-hidden="true"></i>
          <span class="badge-counter wishlist-count-badge d-none">0</span>
        </a>

        <!-- Cart -->
        <a href="<?php echo esc_url( home_url( '/cart' ) ); ?>" class="btn-icon-round position-relative text-decoration-none <?php echo is_page( 'cart' ) ? 'active' : ''; ?>" title="View Cart" aria-label="View shopping cart">
          <i class="bi bi-bag fs-5" aria-hidden="true"></i>
          <span class="badge-counter cart-count-badge d-none">0</span>
        </a>

        <!-- Order Online CTA (Desktop/Tablet) -->
        <a href="<?php echo esc_url( get_theme_mod( 'giftland_cta_url' ) ?: home_url( '/shop' ) ); ?>" class="btn btn-gl-primary d-none d-xl-inline-flex align-items-center gap-2">
          <span><?php echo esc_html( get_theme_mod( 'giftland_cta_text', 'Shop Now' ) ); ?></span>
          <i class="bi bi-arrow-right"></i>
        </a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler border-0 p-1 ms-1 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
          <i class="bi bi-list fs-2 text-dark"></i>
        </button>
      </div>

      <!-- Collapsible Nav Links & Mobile Search -->
      <div class="collapse navbar-collapse order-lg-2" id="navbarContent">
        <!-- Mobile Search Input inside Menu -->
        <form class="header-search-mobile d-lg-none my-3" action="<?php echo esc_url( home_url( '/shop' ) ); ?>" method="get" role="search">
          <div class="input-group">
            <input type="text" name="s" class="form-control" placeholder="<?php echo esc_attr( get_theme_mod( 'giftland_search_placeholder', 'Search gifts, flowers, hampers...' ) ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" aria-label="Search">
            <input type="hidden" name="post_type" value="giftland_product">
            <button class="btn btn-gl-primary search-submit-btn" type="submit" aria-label="Submit search">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </form>

        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 py-2 py-lg-0">
          <li class="nav-item">
            <a class="nav-link nav-link-gl <?php echo ( is_front_page() || is_home() ) ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-gl <?php echo is_page( 'shop' ) || is_post_type_archive( 'giftland_product' ) ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/shop' ) ); ?>">Shop</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-gl <?php echo ( is_page( 'personalize' ) || is_page( 'personalized' ) ) ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/personalize' ) ); ?>">Personalize</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-gl <?php echo ( is_page( 'about' ) || is_page( 'about-us' ) ) ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-gl <?php echo is_page( 'contact' ) ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a>
          </li>
        </ul>

        <!-- Mobile Shop Now CTA inside Drawer -->
        <div class="d-lg-none pb-3 pt-1">
          <a href="<?php echo esc_url( get_theme_mod( 'giftland_cta_url' ) ?: home_url( '/shop' ) ); ?>" class="btn btn-gl-primary w-100 d-flex justify-content-center align-items-center gap-2 py-2">
            <span><?php echo esc_html( get_theme_mod( 'giftland_cta_text', 'Shop Now' ) ); ?></span>
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Mobile Menu Backdrop Overlay -->
  <div class="navbar-mobile-backdrop d-lg-none" id="navbarMobileBackdrop" aria-hidden="true"></div>
 