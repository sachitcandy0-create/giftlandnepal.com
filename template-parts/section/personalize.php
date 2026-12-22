<?php
/**
 * Template Part: Personalize Section
 * Dedicated template for the Personalize page
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Handle query filters
$paged         = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
$occ_filter    = isset( $_GET['occasion'] ) ? sanitize_text_field( $_GET['occasion'] ) : '';
$rec_filter    = isset( $_GET['recipient'] ) ? sanitize_text_field( $_GET['recipient'] ) : '';
$sort_filter   = isset( $_GET['sort'] ) ? sanitize_text_field( $_GET['sort'] ) : 'featured';
$budget_filter = isset( $_GET['budget'] ) ? sanitize_text_field( $_GET['budget'] ) : '';
$search_query  = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';

// Hero Customizer Settings
$hero_title    = get_theme_mod( 'giftland_personalize_hero_title', 'Personalized Gifts & Keepsakes' );
$hero_subtitle = get_theme_mod( 'giftland_personalize_hero_subtitle', 'Custom engraved, monogrammed, and uniquely crafted keepsakes tailored just for your loved ones.' );
$hero_badge    = get_theme_mod( 'giftland_personalize_hero_badge', 'Bespoke Handcrafted' );
$finder_title  = get_theme_mod( 'giftland_personalize_finder_title', 'Instant Gift Finder' );
$finder_sub    = get_theme_mod( 'giftland_personalize_finder_subtitle', 'Pick your parameters to see curated pairings tailored for your celebration.' );

// Query Arguments
$args = array(
	'post_type'      => array( 'giftland_personalized', 'giftland_product' ),
	'posts_per_page' => 12,
	'paged'          => $paged,
	'post_status'    => 'publish',
);

// Search
if ( ! empty( $search_query ) ) {
	$args['s'] = $search_query;
}

// Budget Filter
if ( ! empty( $budget_filter ) ) {
	$meta_budget = array();
	switch ( $budget_filter ) {
		case 'under-50':
			$meta_budget = array(
				'key'     => '_giftland_price',
				'value'   => 50,
				'type'    => 'NUMERIC',
				'compare' => '<=',
			);
			break;
		case '50-100':
			$meta_budget = array(
				'key'     => '_giftland_price',
				'value'   => array( 50, 100 ),
				'type'    => 'NUMERIC',
				'compare' => 'BETWEEN',
			);
			break;
		case '100-200':
			$meta_budget = array(
				'key'     => '_giftland_price',
				'value'   => array( 100, 200 ),
				'type'    => 'NUMERIC',
				'compare' => 'BETWEEN',
			);
			break;
		case 'above-200':
			$meta_budget = array(
				'key'     => '_giftland_price',
				'value'   => 200,
				'type'    => 'NUMERIC',
				'compare' => '>=',
			);
			break;
	}
	if ( ! empty( $meta_budget ) ) {
		$args['meta_query'] = array( $meta_budget );
	}
}

// Taxonomies query (Always filter for personalized category + optional recipient & occasion)
$tax_query = array( 'relation' => 'AND' );

$tax_query[] = array(
	'taxonomy' => 'product_category',
	'field'    => 'slug',
	'terms'    => array( 'personalized', 'personalize', 'personalized-keepsakes' ),
);

if ( ! empty( $occ_filter ) ) {
	$tax_query[] = array(
		'taxonomy' => 'occasion',
		'field'    => 'slug',
		'terms'    => $occ_filter,
	);
}
if ( ! empty( $rec_filter ) ) {
	$tax_query[] = array(
		'taxonomy' => 'recipient',
		'field'    => 'slug',
		'terms'    => $rec_filter,
	);
}
$args['tax_query'] = $tax_query;

// Sorting
switch ( $sort_filter ) {
	case 'price-asc':
		$args['meta_key'] = '_giftland_price';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'ASC';
		break;
	case 'price-desc':
		$args['meta_key'] = '_giftland_price';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
		break;
	case 'rating':
		$args['meta_key'] = '_giftland_rating';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
		break;
	case 'newest':
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
		break;
	default:
		$args['orderby'] = 'menu_order date';
		$args['order']   = 'DESC';
		break;
}

$personalize_query = new WP_Query( $args );
?>

  <!-- Page Header / Breadcrumb Banner -->
  <header class="page-header-banner">
    <div class="container text-center">
      <?php if ( ! empty( $hero_badge ) ) : ?>
        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold mb-2"><?php echo esc_html( $hero_badge ); ?></span>
      <?php endif; ?>
      <h1 class="h2 fw-bold text-white mb-2"><?php echo esc_html( $hero_title ); ?></h1>
      <?php if ( ! empty( $hero_subtitle ) ) : ?>
        <p class="text-white mb-3 mx-auto" style="max-width: 650px;"><?php echo esc_html( $hero_subtitle ); ?></p>
      <?php endif; ?>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="text-white">Shop</a></li>
          <li class="breadcrumb-item active text-white" aria-current="page">Personalize</li>
        </ol>
      </nav>
    </div>
  </header>


  <!-- Instant Gift Finder (Personalize Page) -->
  <section class="instant-gift-finder-section py-4">
    <div class="container">
      <div class="gift-finder-card">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="gift-finder-icon-badge">
            <i class="bi bi-stars"></i>
          </div>
          <div>
            <h3 class="gift-finder-title mb-1"><?php echo esc_html( $finder_title ); ?></h3>
            <p class="gift-finder-subtitle mb-0"><?php echo esc_html( $finder_sub ); ?></p>
          </div>
        </div>

        <form action="<?php echo esc_url( home_url( '/personalize' ) ); ?>" method="get" class="gift-finder-form">
          <div class="row g-3 align-items-end">
            <!-- Occasion -->
            <div class="col-12 col-sm-6 col-lg">
              <label class="finder-label">OCCASION</label>
              <select name="occasion" class="form-select finder-select">
                <option value="">Any Occasion</option>
                <?php
                $finder_occasions = get_terms( array( 'taxonomy' => 'occasion', 'hide_empty' => false ) );
                if ( ! empty( $finder_occasions ) && ! is_wp_error( $finder_occasions ) ) {
                  foreach ( $finder_occasions as $fo ) {
                    echo '<option value="' . esc_attr( $fo->slug ) . '" ' . selected( $occ_filter, $fo->slug, false ) . '>' . esc_html( $fo->name ) . '</option>';
                  }
                }
                ?>
              </select>
            </div>

            <!-- Recipient -->
            <div class="col-12 col-sm-6 col-lg">
              <label class="finder-label">FOR WHOM</label>
              <select name="recipient" class="form-select finder-select">
                <option value="">Anyone Special</option>
                <?php
                $finder_recipients = get_terms( array( 'taxonomy' => 'recipient', 'hide_empty' => false ) );
                if ( ! empty( $finder_recipients ) && ! is_wp_error( $finder_recipients ) ) {
                  foreach ( $finder_recipients as $fr ) {
                    echo '<option value="' . esc_attr( $fr->slug ) . '" ' . selected( $rec_filter, $fr->slug, false ) . '>' . esc_html( $fr->name ) . '</option>';
                  }
                }
                ?>
              </select>
            </div>

            <!-- Budget -->
            <div class="col-12 col-sm-6 col-lg">
              <label class="finder-label">BUDGET</label>
              <select name="budget" class="form-select finder-select">
                <option value="">All Budgets</option>
                <option value="under-50" <?php selected( $budget_filter, 'under-50' ); ?>>Under Rs. 50</option>
                <option value="50-100" <?php selected( $budget_filter, '50-100' ); ?>>Rs. 50 - Rs. 100</option>
                <option value="100-200" <?php selected( $budget_filter, '100-200' ); ?>>Rs. 100 - Rs. 200</option>
                <option value="above-200" <?php selected( $budget_filter, 'above-200' ); ?>>Rs. 200 &amp; Above</option>
              </select>
            </div>

            <!-- Submit Button -->
            <div class="col-12 col-lg-auto">
              <button type="submit" class="btn btn-finder-submit">
                <i class="bi bi-search me-1"></i> Find My Gift
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- Personalized Products Catalog (Full Width, No Sidebar) -->
  <div class="container mb-5">
    <div class="row g-4">
      <main class="col-12">
        <!-- Shop Control Bar -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 bg-white rounded-gl-md border shadow-gl-sm catalog-toolbar">
          <p class="mb-0 text-muted small">
            <?php if ( $personalize_query->have_posts() ) : ?>
              Showing <strong><?php echo esc_html( $personalize_query->post_count ); ?></strong> of <strong><?php echo esc_html( $personalize_query->found_posts ); ?></strong> bespoke gift items
            <?php else : ?>
              Showing <strong>0</strong> bespoke gift items
            <?php endif; ?>
          </p>
          <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
              <label for="sortBy" class="small text-muted text-nowrap mb-0">Sort By:</label>
              <select id="sortBy" class="form-select form-select-sm" onchange="location.href=this.value">
                <option value="<?php echo esc_url( add_query_arg( 'sort', 'featured' ) ); ?>" <?php selected( $sort_filter, 'featured' ); ?>>Featured Gifts</option>
                <option value="<?php echo esc_url( add_query_arg( 'sort', 'price-asc' ) ); ?>" <?php selected( $sort_filter, 'price-asc' ); ?>>Price: Low to High</option>
                <option value="<?php echo esc_url( add_query_arg( 'sort', 'price-desc' ) ); ?>" <?php selected( $sort_filter, 'price-desc' ); ?>>Price: High to Low</option>
                <option value="<?php echo esc_url( add_query_arg( 'sort', 'rating' ) ); ?>" <?php selected( $sort_filter, 'rating' ); ?>>Highest Rated</option>
                <option value="<?php echo esc_url( add_query_arg( 'sort', 'newest' ) ); ?>" <?php selected( $sort_filter, 'newest' ); ?>>Newest Arrivals</option>
              </select>
            </div>
          </div>
        </div>

        <div class="row product-grid row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-sm-3 g-md-4">
          <?php
          if ( $personalize_query->have_posts() ) :
            while ( $personalize_query->have_posts() ) :
              $personalize_query->the_post();
              $pid       = get_the_ID();
              $stock     = get_post_meta( $pid, '_giftland_stock_status', true ) ?: 'instock';
              $price     = giftland_get_product_price( $pid );
              $old_price = giftland_get_product_old_price( $pid );
              $badge     = get_post_meta( $pid, '_giftland_badge', true ) ?: 'Bespoke';
              $rating    = get_post_meta( $pid, '_giftland_rating', true ) ?: '0';
              $reviews   = get_post_meta( $pid, '_giftland_reviews_count', true ) ?: '0';
              $thumb_url = has_post_thumbnail( $pid ) ? get_the_post_thumbnail_url( $pid, 'medium_large' ) : get_post_meta( $pid, '_giftland_image_url', true );
              if ( empty( $thumb_url ) ) {
                $thumb_url = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';
              }
              $terms     = get_the_terms( $pid, 'product_category' );
              $cat_name  = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Personalized Keepsakes';
              ?>
              <div class="col">
                <div class="product-card">
                  <div class="product-thumb">
                    <?php if ( $badge ) : ?>
                      <div class="product-badge-group">
                        <span class="product-badge product-badge-sale"><?php echo esc_html( $badge ); ?></span>
                      </div>
                    <?php endif; ?>
                    <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" width="600" height="600" loading="lazy">
                    <div class="product-actions-bar">
                      <button class="product-action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" data-stock="<?php echo esc_attr( $stock ); ?>" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-old-price="<?php echo esc_attr( $old_price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" title="Quick View" aria-label="Quick view <?php echo esc_attr( get_the_title() ); ?>">
                        <i class="bi bi-eye"></i>
                      </button>
                      <button class="product-action-btn btn-add-to-wishlist" data-stock="<?php echo esc_attr( $stock ); ?>" data-id="<?php echo esc_attr( $pid ); ?>" title="Add to Wishlist" aria-label="Add <?php echo esc_attr( get_the_title() ); ?> to wishlist">
                        <i class="bi bi-heart"></i>
                      </button>
                    </div>
                  </div>
                  <div class="product-content">
                    <span class="product-cat"><?php echo esc_html( $cat_name ); ?></span>
                    <h3 class="product-title">
                      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <div class="product-footer">
                      <div class="product-price">
                        <span class="current-price"><?php echo esc_html( $price ); ?></span>
                        <?php if ( $old_price ) : ?><span class="old-price"><?php echo esc_html( $old_price ); ?></span><?php endif; ?>
                      </div>
                      <button class="btn-add-cart-mini btn-add-to-cart" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" <?php disabled( 'outofstock' === $stock ); ?>>
                        <i class="bi bi-bag-plus" aria-hidden="true"></i> <?php echo 'outofstock' === $stock ? esc_html__( 'Out of stock', 'giftland-thm' ) : esc_html__( 'Add', 'giftland-thm' ); ?>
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
  <div class="col-12 py-5 text-center">
    <div class="p-3 p-sm-5 bg-white rounded-gl-md border shadow-gl-sm mx-auto" style="max-width: 620px;">
      <div class="fs-1 text-primary-custom mb-3"><i class="bi bi-stars" aria-hidden="true"></i></div>
      <h4 class="fw-bold mb-2 text-dark">Personalized keepsakes coming soon</h4>
      <p class="text-muted mb-4 small">We are preparing new engraved and monogrammed gifts. Tell us what you have in mind and our team will help create it.</p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="btn btn-gl-outline rounded-pill px-4 btn-sm">Browse the Shop</a>
        <a href="<?php echo esc_url( giftland_get_whatsapp_url( 'Hello GiftLand! I would like a custom personalized gift.' ) ); ?>" target="_blank" rel="noopener" class="btn btn-gl-primary rounded-pill px-4 btn-sm"><i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Ask for a custom gift</a>
      </div>
    </div>
  </div>
  <?php
  
          endif;
          ?>
        </div>

<!-- Pagination -->
<?php if ( $personalize_query->max_num_pages > 1 ) : ?>
<nav class="mt-5" aria-label="Personalized gifts pagination">
  <ul class="pagination pagination-gl justify-content-center">
    <?php
    echo paginate_links( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
      'base'      => trailingslashit( home_url( '/personalize/' ) ) . '%_%',
      'format'    => 'page/%#%/',
      'current'   => max( 1, $paged ),
      'total'     => $personalize_query->max_num_pages,
      'add_args'  => array_filter( array(
        'occasion'  => $occ_filter,
        'recipient' => $rec_filter,
        'sort'      => ( 'featured' !== $sort_filter ) ? $sort_filter : '',
        'budget'    => $budget_filter,
        's'         => $search_query,
      ) ),
      'prev_text' => '<i class="bi bi-chevron-left" aria-hidden="true"></i><span class="visually-hidden">Previous page</span>',
      'next_text' => '<i class="bi bi-chevron-right" aria-hidden="true"></i><span class="visually-hidden">Next page</span>',
      'type'      => 'list',
    ) );
    ?>
  </ul>
</nav>
<?php endif; ?>

      </main>
    </div>
  </div>
