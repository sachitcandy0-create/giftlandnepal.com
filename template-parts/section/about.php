<?php
/**
 * Template Part: About Us Section
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$giftland_about_page_id   = get_queried_object_id();
$giftland_about_title     = $giftland_about_page_id ? get_the_title( $giftland_about_page_id ) : __( 'About GiftLand', 'giftland-thm' );
$giftland_about_content   = $giftland_about_page_id ? get_post_field( 'post_content', $giftland_about_page_id ) : '';
$giftland_has_editor_html = '' !== trim( wp_strip_all_tags( (string) $giftland_about_content ) );
$giftland_about_image     = '';
$giftland_about_alt       = __( 'GiftLand gift hamper', 'giftland-thm' );

if ( $giftland_about_page_id && has_post_thumbnail( $giftland_about_page_id ) ) {
	$giftland_about_image = get_the_post_thumbnail_url( $giftland_about_page_id, 'large' );
	$giftland_thumb_id    = get_post_thumbnail_id( $giftland_about_page_id );
	$giftland_thumb_alt   = $giftland_thumb_id ? get_post_meta( $giftland_thumb_id, '_wp_attachment_image_alt', true ) : '';
	if ( ! empty( $giftland_thumb_alt ) ) {
		$giftland_about_alt = $giftland_thumb_alt;
	}
}
if ( empty( $giftland_about_image ) ) {
	$giftland_about_image = get_template_directory_uri() . '/assets/images/dashain-banner.jpg';
}
?>

  <!-- Page Header -->
  <header class="page-header-banner">
    <div class="container text-center">
      <span class="badge bg-white text-danger rounded-pill px-3 py-2 mb-2 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.75rem;">
        <i class="bi bi-gift-fill me-1" aria-hidden="true"></i> <?php esc_html_e( 'Our Story', 'giftland-thm' ); ?>
      </span>
      <h1 class="h2 fw-bold text-white mb-2"><?php echo esc_html( $giftland_about_title ); ?></h1>
      <nav aria-label="<?php esc_attr_e( 'breadcrumb', 'giftland-thm' ); ?>">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'giftland-thm' ); ?></a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php esc_html_e( 'About Us', 'giftland-thm' ); ?></li>
        </ol>
      </nav>
    </div>
  </header>

  <!-- About Content -->
  <main class="container my-5">
    <?php if ( $giftland_has_editor_html ) : ?>
      <div class="row justify-content-center mb-5 pb-lg-4">
        <div class="col-lg-10">
          <article class="gl-page-content bg-white rounded-gl-md border shadow-gl-sm p-4 p-lg-5">
            <?php echo apply_filters( 'the_content', $giftland_about_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </article>
        </div>
      </div>
    <?php else : ?>
      <!-- Story Section (fallback when the page editor is empty) -->
      <div class="row align-items-center g-5 mb-5 pb-lg-4">
        <div class="col-lg-6">
          <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold mb-3"><?php esc_html_e( 'Our Story', 'giftland-thm' ); ?></span>
          <h2 class="display-6 fw-bold mb-4"><?php esc_html_e( 'Curating Meaningful Moments & Unforgettable Gifts', 'giftland-thm' ); ?></h2>
          <p class="text-muted leading-relaxed mb-4">
            <?php esc_html_e( 'At GiftLand, we believe that every gift tells a story. We handpick thoughtful keepsakes, artisanal treats and bespoke gift hampers designed to delight your loved ones across Nepal.', 'giftland-thm' ); ?>
          </p>
          <p class="text-muted leading-relaxed mb-4">
            <?php esc_html_e( 'From custom engraved treasures to beautifully packaged celebration boxes, our team pours heart and craftsmanship into every detail — ensuring each unwrapping is an unforgettable celebration.', 'giftland-thm' ); ?>
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-gl-primary"><?php esc_html_e( 'Explore Gifts', 'giftland-thm' ); ?></a>
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-gl-outline"><?php esc_html_e( 'Get In Touch', 'giftland-thm' ); ?></a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="position-relative">
            <img src="<?php echo esc_url( $giftland_about_image ); ?>" alt="<?php echo esc_attr( $giftland_about_alt ); ?>" class="img-fluid rounded-4 shadow-gl-lg w-100" width="1376" height="768" loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Features / Values Grid -->
    <div class="row g-4 mb-5 pb-lg-3">
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-gl-md border shadow-gl-sm text-center h-100">
          <div class="perk-icon mx-auto mb-3">
            <i class="bi bi-heart-fill text-danger fs-3" aria-hidden="true"></i>
          </div>
          <h5 class="fw-bold mb-2"><?php esc_html_e( 'Thoughtfully Curated', 'giftland-thm' ); ?></h5>
          <p class="text-muted small mb-0"><?php esc_html_e( 'Every box is thoughtfully assembled with quality products and hand-tied ribbons by our gifting team.', 'giftland-thm' ); ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-gl-md border shadow-gl-sm text-center h-100">
          <div class="perk-icon mx-auto mb-3">
            <i class="bi bi-stars text-warning fs-3" aria-hidden="true"></i>
          </div>
          <h5 class="fw-bold mb-2"><?php esc_html_e( 'Personalized Touch', 'giftland-thm' ); ?></h5>
          <p class="text-muted small mb-0"><?php esc_html_e( 'Add names, engravings, photo keepsakes and handwritten greeting cards for every recipient.', 'giftland-thm' ); ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-gl-md border shadow-gl-sm text-center h-100">
          <div class="perk-icon mx-auto mb-3">
            <i class="bi bi-truck text-primary fs-3" aria-hidden="true"></i>
          </div>
          <h5 class="fw-bold mb-2"><?php esc_html_e( 'Free Delivery Across Nepal', 'giftland-thm' ); ?></h5>
          <p class="text-muted small mb-0"><?php esc_html_e( 'Carefully packaged and delivered free of charge anywhere in Nepal, with personal confirmation on WhatsApp.', 'giftland-thm' ); ?></p>
        </div>
      </div>
    </div>
  </main>
