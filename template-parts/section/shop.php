<?php
/**
 * Template Part: Shop Section
 * Dedicated template for the Shop catalog page
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$shop_url = home_url( '/shop/' );

// Handle query filters (support both pretty /page/2/ and ?paged=2).
$paged_query  = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
$paged        = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : $paged_query;
$cat_filter   = isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '';
$occ_filter   = isset( $_GET['occasion'] ) ? sanitize_title( wp_unslash( $_GET['occasion'] ) ) : '';
$rec_filter   = isset( $_GET['recipient'] ) ? sanitize_title( wp_unslash( $_GET['recipient'] ) ) : '';
$sort_filter  = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'featured';
$budget_filter= isset( $_GET['budget'] ) ? sanitize_key( wp_unslash( $_GET['budget'] ) ) : '';
$view_filter  = isset( $_GET['filter'] ) ? sanitize_key( wp_unslash( $_GET['filter'] ) ) : '';
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : get_search_query();

// Auto-detect when viewing standard WordPress taxonomy archives (e.g. /product-category/cakes/).
if ( empty( $cat_filter ) && is_tax( 'product_category' ) ) {
	$current_term = get_queried_object();
	if ( $current_term && ! is_wp_error( $current_term ) ) {
		$cat_filter = $current_term->slug;
	}
}
if ( empty( $occ_filter ) && is_tax( 'occasion' ) ) {
	$current_occ = get_queried_object();
	if ( $current_occ && ! is_wp_error( $current_occ ) ) {
		$occ_filter = $current_occ->slug;
	}
}
if ( empty( $rec_filter ) && is_tax( 'recipient' ) ) {
	$current_rec = get_queried_object();
	if ( $current_rec && ! is_wp_error( $current_rec ) ) {
		$rec_filter = $current_rec->slug;
	}
}

// Keep the original request path for canonical placement of /shop/ only.
if ( is_tax() ) {
	$archive_url = get_term_link( get_queried_object() );
	$shop_url    = ( $archive_url && ! is_wp_error( $archive_url ) ) ? $archive_url : home_url( '/shop/' );
}

// Customizer options.
$shop_hero_title    = get_theme_mod( 'giftland_shop_hero_title', 'Curated Gift Catalog' );
$shop_hero_subtitle = get_theme_mod( 'giftland_shop_hero_subtitle', 'Explore thoughtfully crafted hampers, personalized keepsakes, and timeless treasures for every special celebration.' );
$shop_hero_badge    = get_theme_mod( 'giftland_shop_hero_badge', 'Handcrafted & Ready to Ship' );

$active_query_args = array_filter(
	array(
		'category'  => $cat_filter,
		'occasion'  => $occ_filter,
		'recipient' => $rec_filter,
		'budget'    => $budget_filter,
		'sort'      => ( 'featured' !== $sort_filter ) ? $sort_filter : '',
		's'         => $search_query,
		'filter'    => $view_filter,
	),
	static function ( $value ) {
		return '' !== $value;
	}
);

/**
 * Build a filter URL, preserving every other active filter.
 */
$build_filter_url = static function ( $key, $value = '' ) use ( $active_query_args, $shop_url ) {
	$args = $active_query_args;
	unset( $args[ $key ] );
	if ( '' !== $value && ( ! isset( $active_query_args[ $key ] ) || $active_query_args[ $key ] !== $value ) ) {
		$args[ $key ] = $value;
	}
	return empty( $args ) ? $shop_url : add_query_arg( $args, $shop_url );
};

$args = array(
	'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
	'posts_per_page' => 12,
	'paged'          => $paged,
	'post_status'    => 'publish',
);

if ( ! empty( $search_query ) ) {
	$args['s'] = $search_query;
}

$meta_query = array( 'relation' => 'AND' );

// Budget filter.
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
		$meta_query[] = $meta_budget;
	}
}

// Homepage tab filters: Best Sellers and Special Offers.
if ( 'bestseller' === $view_filter ) {
	$meta_query[] = array(
		'relation' => 'OR',
		array(
			'key'     => '_giftland_badge',
			'value'   => 'best',
			'compare' => 'LIKE',
		),
		array(
			'key'     => '_giftland_badge',
			'value'   => 'popular',
			'compare' => 'LIKE',
		),
		array(
			'key'     => '_giftland_badge',
			'value'   => 'trending',
			'compare' => 'LIKE',
		),
	);
} elseif ( 'sale' === $view_filter ) {
	$meta_query[] = array(
		'relation' => 'OR',
		array(
			'key'     => '_giftland_old_price',
			'value'   => '',
			'compare' => '!=',
		),
		array(
			'key'     => '_giftland_badge',
			'value'   => 'sale',
			'compare' => 'LIKE',
		),
		array(
			'key'     => '_giftland_badge',
			'value'   => 'save',
			'compare' => 'LIKE',
		),
		array(
			'key'     => '_giftland_badge',
			'value'   => 'off',
			'compare' => 'LIKE',
		),
	);
}

if ( count( $meta_query ) > 1 ) {
	$args['meta_query'] = $meta_query;
}

// Taxonomy filters (exact slugs only; no pluralization guessing).
$tax_query = array( 'relation' => 'AND' );
if ( ! empty( $cat_filter ) ) {
	$tax_query[] = array(
		'taxonomy' => 'product_category',
		'field'    => 'slug',
		'terms'    => $cat_filter,
	);
}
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
if ( count( $tax_query ) > 1 ) {
	$args['tax_query'] = $tax_query;
}

// Sorting.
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

$shop_query = new WP_Query( $args );

$is_filtered = ! empty( $cat_filter ) || ! empty( $occ_filter ) || ! empty( $rec_filter ) || ! empty( $budget_filter ) || ! empty( $search_query ) || ! empty( $view_filter );

// Determine page hero title & breadcrumb label.
$hero_main_title = $shop_hero_title;
$breadcrumb_item = 'All Gifts';

if ( ! empty( $search_query ) ) {
	$hero_main_title = 'Search Results: “' . $search_query . '”';
	$breadcrumb_item = 'Search: “' . $search_query . '”';
} elseif ( ! empty( $cat_filter ) ) {
	$matched_term    = get_term_by( 'slug', $cat_filter, 'product_category' );
	$cat_name        = $matched_term ? $matched_term->name : ucfirst( str_replace( '-', ' ', $cat_filter ) );
	$hero_main_title = $cat_name;
	$breadcrumb_item = $cat_name;
} elseif ( ! empty( $occ_filter ) ) {
	$matched_occ     = get_term_by( 'slug', $occ_filter, 'occasion' );
	$occ_name        = $matched_occ ? $matched_occ->name : ucfirst( str_replace( '-', ' ', $occ_filter ) );
	$hero_main_title = $occ_name . ' Gifts';
	$breadcrumb_item = $occ_name;
} elseif ( ! empty( $rec_filter ) ) {
	$matched_rec     = get_term_by( 'slug', $rec_filter, 'recipient' );
	$rec_name        = $matched_rec ? $matched_rec->name : ucfirst( str_replace( '-', ' ', $rec_filter ) );
	$hero_main_title = ( stripos( $rec_name, 'for' ) === 0 ) ? 'Gifts ' . $rec_name : 'Gifts For ' . $rec_name;
	$breadcrumb_item = $rec_name;
} elseif ( 'bestseller' === $view_filter ) {
	$hero_main_title = 'Best Sellers';
	$breadcrumb_item = 'Best Sellers';
} elseif ( 'sale' === $view_filter ) {
	$hero_main_title = 'Special Offers';
	$breadcrumb_item = 'Special Offers';
}

$showing_count = $shop_query->have_posts() ? (int) $shop_query->post_count : 0;
$total_count   = $shop_query->have_posts() ? (int) $shop_query->found_posts : 0;
?>

  <!-- Page Header / Breadcrumb Banner -->
  <header class="page-header-banner">
    <div class="container text-center">
      <?php if ( ! empty( $shop_hero_badge ) ) : ?>
        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold mb-2"><?php echo esc_html( $shop_hero_badge ); ?></span>
      <?php endif; ?>
      <h1 class="h2 fw-bold text-white mb-2"><?php echo esc_html( $hero_main_title ); ?></h1>
      <?php if ( ! empty( $shop_hero_subtitle ) ) : ?>
        <p class="text-white mb-3 mx-auto" style="max-width: 650px;"><?php echo esc_html( $shop_hero_subtitle ); ?></p>
      <?php endif; ?>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gl justify-content-center mb-0">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="text-white">Shop</a></li>
          <li class="breadcrumb-item active text-white" aria-current="page"><?php echo esc_html( $breadcrumb_item ); ?></li>
        </ol>
      </nav>
    </div>
  </header>

  <!-- Shop Content -->
  <div class="container mb-5 mt-4">
    <div class="row g-4 shop-content-row">
      <!-- Filter Sidebar -->
      <aside class="col-lg-3 shop-sidebar-col">
        <!-- Mobile Filter Toggle Button -->
        <button class="btn btn-gl-outline w-100 d-lg-none mb-3 d-flex justify-content-between align-items-center py-2 px-3 shadow-sm bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#shopFilterCollapse" aria-expanded="false" aria-controls="shopFilterCollapse">
          <span><i class="bi bi-funnel-fill text-danger me-2"></i><strong>Filter &amp; Refine Gifts</strong></span>
          <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small">Toggle</span>
        </button>

        <div class="collapse d-lg-block shop-filter-sticky" id="shopFilterCollapse">
        <?php
        $cats = get_terms( array(
          'taxonomy'   => 'product_category',
          'hide_empty' => false,
        ) );
        if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) :
        ?>
        <div class="filter-widget">
          <h4 class="filter-title">Categories</h4>
          <div class="d-flex flex-column gap-2">
            <?php
            foreach ( $cats as $cat ) :
              $is_active = ( $cat_filter === $cat->slug );
              $url       = $build_filter_url( 'category', $cat->slug );
              ?>
              <a href="<?php echo esc_url( $url ); ?>" class="d-flex justify-content-between align-items-center text-decoration-none py-1 <?php echo $is_active ? 'fw-bold text-primary-custom' : 'text-dark'; ?>" <?php echo $is_active ? 'aria-current="true"' : ''; ?>>
                <span><i class="bi <?php echo $is_active ? 'bi-check-circle-fill text-primary-custom' : 'bi-circle text-muted'; ?> me-2" aria-hidden="true"></i> <?php echo esc_html( $cat->name ); ?></span>
                <span class="badge bg-light text-muted"><?php echo esc_html( $cat->count ); ?></span>
              </a>
              <?php
            endforeach;
            ?>
          </div>
        </div>
        <?php endif; ?>

        <?php
        $db_recipients = get_terms( array( 'taxonomy' => 'recipient', 'hide_empty' => false ) );
        if ( ! empty( $db_recipients ) && ! is_wp_error( $db_recipients ) ) :
        ?>
        <!-- Recipient Filter -->
        <div class="filter-widget">
          <h4 class="filter-title">Gifts For Whom</h4>
          <div class="d-flex flex-wrap gap-2">
            <?php
            foreach ( $db_recipients as $rt ) :
              $is_r_active = ( $rec_filter === $rt->slug );
              $rurl        = $build_filter_url( 'recipient', $rt->slug );
              ?>
              <a href="<?php echo esc_url( $rurl ); ?>" class="btn btn-sm <?php echo $is_r_active ? 'btn-gl-primary text-white' : 'btn-outline-secondary'; ?> rounded-pill d-inline-flex align-items-center gap-1" <?php echo $is_r_active ? 'aria-current="true"' : ''; ?>>
                <span><?php echo esc_html( $rt->name ); ?></span>
                <span class="badge <?php echo $is_r_active ? 'bg-white text-danger' : 'bg-light text-muted'; ?> rounded-pill px-1"><?php echo esc_html( $rt->count ); ?></span>
              </a>
            <?php
            endforeach;
            ?>
          </div>
        </div>
        <?php endif; ?>

        <?php
        $db_occasions = get_terms( array( 'taxonomy' => 'occasion', 'hide_empty' => false ) );
        if ( ! empty( $db_occasions ) && ! is_wp_error( $db_occasions ) ) :
        ?>
        <!-- Occasions Filter -->
        <div class="filter-widget">
          <h4 class="filter-title">Special Occasions</h4>
          <div class="d-flex flex-column gap-2">
            <?php
            foreach ( $db_occasions as $ot ) :
              $is_o_active = ( $occ_filter === $ot->slug );
              $ourl        = $build_filter_url( 'occasion', $ot->slug );
              ?>
              <a href="<?php echo esc_url( $ourl ); ?>" class="d-flex justify-content-between align-items-center text-decoration-none py-1 <?php echo $is_o_active ? 'fw-bold text-primary-custom' : 'text-dark'; ?>" <?php echo $is_o_active ? 'aria-current="true"' : ''; ?>>
                <span><i class="bi <?php echo $is_o_active ? 'bi-check-circle-fill text-primary-custom' : 'bi-circle text-muted'; ?> me-2" aria-hidden="true"></i> <?php echo esc_html( $ot->name ); ?></span>
                <span class="badge bg-light text-muted"><?php echo esc_html( $ot->count ); ?></span>
              </a>
            <?php
            endforeach;
            ?>
          </div>
        </div>
        <?php endif; ?>
        </div><!-- /#shopFilterCollapse -->
      </aside>

      <!-- Products Grid -->
      <main class="col-lg-9">
        <!-- Shop Control Bar -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 bg-white rounded-gl-md border shadow-gl-sm catalog-toolbar">
          <p class="mb-0 text-muted small">
            Showing <strong><?php echo esc_html( $showing_count ); ?></strong> of <strong><?php echo esc_html( $total_count ); ?></strong> curated gift items
          </p>
          <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
              <label for="sortBy" class="small text-muted text-nowrap mb-0">Sort By:</label>
              <select id="sortBy" class="form-select form-select-sm" onchange="if(this.value){location.href=this.value;}">
                <?php
                $sort_options = array(
                  'featured'   => 'Featured Gifts',
                  'price-asc'  => 'Price: Low to High',
                  'price-desc' => 'Price: High to Low',
                  'rating'     => 'Highest Rated',
                  'newest'     => 'Newest Arrivals',
                );
                foreach ( $sort_options as $sort_key => $sort_label ) :
                  $sort_args = $active_query_args;
                  if ( 'featured' === $sort_key ) {
                    unset( $sort_args['sort'] );
                  } else {
                    $sort_args['sort'] = $sort_key;
                  }
                  $sort_url = empty( $sort_args ) ? $shop_url : add_query_arg( $sort_args, $shop_url );
                  ?>
                  <option value="<?php echo esc_url( $sort_url ); ?>" <?php selected( $sort_filter, $sort_key ); ?>><?php echo esc_html( $sort_label ); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>

        <?php
        $active_chips = array();
        if ( ! empty( $cat_filter ) ) {
          $m_cat = get_term_by( 'slug', $cat_filter, 'product_category' );
          $active_chips[] = array(
            'label' => 'Category: ' . ( $m_cat ? $m_cat->name : ucfirst( $cat_filter ) ),
            'url'   => $build_filter_url( 'category' ),
          );
        }
        if ( ! empty( $rec_filter ) ) {
          $m_rec = get_term_by( 'slug', $rec_filter, 'recipient' );
          $active_chips[] = array(
            'label' => 'For: ' . ( $m_rec ? $m_rec->name : ucfirst( $rec_filter ) ),
            'url'   => $build_filter_url( 'recipient' ),
          );
        }
        if ( ! empty( $occ_filter ) ) {
          $m_occ = get_term_by( 'slug', $occ_filter, 'occasion' );
          $active_chips[] = array(
            'label' => 'Occasion: ' . ( $m_occ ? $m_occ->name : ucfirst( $occ_filter ) ),
            'url'   => $build_filter_url( 'occasion' ),
          );
        }
        if ( ! empty( $budget_filter ) ) {
          $active_chips[] = array(
            'label' => 'Budget: ' . ucfirst( str_replace( '-', ' ', $budget_filter ) ),
            'url'   => $build_filter_url( 'budget' ),
          );
        }
        if ( ! empty( $view_filter ) ) {
          $active_chips[] = array(
            'label' => 'bestseller' === $view_filter ? 'Best Sellers' : 'Special Offers',
            'url'   => $build_filter_url( 'filter' ),
          );
        }
        if ( ! empty( $search_query ) ) {
          $active_chips[] = array(
            'label' => 'Search: “' . $search_query . '”',
            'url'   => $build_filter_url( 's' ),
          );
        }
        ?>
        <?php if ( ! empty( $active_chips ) ) : ?>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4 p-2 px-3 bg-light rounded-gl-sm border">
          <span class="small fw-bold text-muted me-1"><i class="bi bi-funnel-fill text-danger me-1" aria-hidden="true"></i>Active:</span>
          <?php foreach ( $active_chips as $chip ) : ?>
            <a href="<?php echo esc_url( $chip['url'] ); ?>" class="badge rounded-pill bg-white text-dark border text-decoration-none px-3 py-2 d-inline-flex align-items-center gap-1 shadow-sm" aria-label="<?php echo esc_attr( 'Remove filter ' . $chip['label'] ); ?>">
              <span><?php echo esc_html( $chip['label'] ); ?></span>
              <i class="bi bi-x-circle-fill text-danger ms-1" aria-hidden="true"></i>
            </a>
          <?php endforeach; ?>
          <a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-sm btn-link text-danger text-decoration-none p-0 ms-auto small fw-semibold">
            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Reset All
          </a>
        </div>
        <?php endif; ?>

        <div class="row product-grid row-cols-2 row-cols-md-3 g-2 g-sm-3 g-md-4">
          <?php
          if ( $shop_query->have_posts() ) :
            while ( $shop_query->have_posts() ) :
              $shop_query->the_post();
              $pid       = get_the_ID();
              $stock     = get_post_meta( $pid, '_giftland_stock_status', true ) ?: 'instock';
              $price     = giftland_get_product_price( $pid );
              $old_price = giftland_get_product_old_price( $pid );
              $badge     = get_post_meta( $pid, '_giftland_badge', true );
              $thumb_url = has_post_thumbnail( $pid ) ? get_the_post_thumbnail_url( $pid, 'medium_large' ) : get_post_meta( $pid, '_giftland_image_url', true );
              if ( empty( $thumb_url ) ) {
                $thumb_url = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';
              }
              $terms    = get_the_terms( $pid, 'product_category' );
              $cat_name = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Gift';
              ?>
              <div class="col">
                <div class="product-card product-card-linkable">
                  <div class="product-thumb">
                    <?php if ( $badge ) : ?>
                      <div class="product-badge-group">
                        <span class="product-badge product-badge-sale"><?php echo esc_html( $badge ); ?></span>
                      </div>
                    <?php endif; ?>
                    <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" width="600" height="600" loading="lazy">
                    <div class="product-actions-bar">
                      <button class="product-action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal" data-stock="<?php echo esc_attr( $stock ); ?>" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-old-price="<?php echo esc_attr( $old_price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" title="Quick View" aria-label="<?php echo esc_attr( 'Quick view ' . get_the_title() ); ?>">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                      </button>
                      <button class="product-action-btn btn-add-to-wishlist" data-stock="<?php echo esc_attr( $stock ); ?>" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" title="Add to Wishlist" aria-label="<?php echo esc_attr( 'Add ' . get_the_title() . ' to wishlist' ); ?>">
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
                      <button class="btn-add-cart-mini btn-add-to-cart" data-id="<?php echo esc_attr( $pid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-img="<?php echo esc_url( $thumb_url ); ?>" data-url="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $cat_name ); ?>" aria-label="<?php echo esc_attr( 'Add ' . get_the_title() . ' to cart' ); ?>" <?php disabled( 'outofstock' === $stock ); ?>>
                        <i class="bi bi-bag-plus" aria-hidden="true"></i> <?php echo 'outofstock' === $stock ? esc_html__( 'Out of stock', 'giftland-thm' ) : esc_html__( 'Add', 'giftland-thm' ); ?>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <?php
            endwhile;
            wp_reset_postdata();
          elseif ( $is_filtered ) :
            $filter_labels = array();
            if ( ! empty( $cat_filter ) ) {
              $m_c = get_term_by( 'slug', $cat_filter, 'product_category' );
              $filter_labels[] = ( $m_c ? $m_c->name : ucfirst( $cat_filter ) );
            }
            if ( ! empty( $rec_filter ) ) {
              $m_r = get_term_by( 'slug', $rec_filter, 'recipient' );
              $filter_labels[] = 'For ' . ( $m_r ? $m_r->name : ucfirst( $rec_filter ) );
            }
            if ( ! empty( $occ_filter ) ) {
              $m_o = get_term_by( 'slug', $occ_filter, 'occasion' );
              $filter_labels[] = ( $m_o ? $m_o->name : ucfirst( $occ_filter ) );
            }
            if ( ! empty( $view_filter ) ) {
              $filter_labels[] = 'bestseller' === $view_filter ? 'Best Sellers' : 'Special Offers';
            }
            if ( ! empty( $search_query ) ) {
              $filter_labels[] = '“' . $search_query . '”';
            }
            $filter_summary = implode( ' + ', $filter_labels );
            ?>
            <div class="col-12 py-5 text-center">
              <div class="p-3 p-sm-5 bg-white rounded-gl-md border shadow-gl-sm mx-auto" style="max-width: 650px;">
                <div class="fs-1 text-primary-custom mb-3">
                  <i class="bi bi-box2-heart" aria-hidden="true"></i>
                </div>
                <h4 class="fw-bold mb-2 text-dark">No gifts found matching <?php echo esc_html( $filter_summary ); ?></h4>
                <p class="text-muted mb-4 small">
                  No products currently match this exact combined criteria. Try clearing one of the filters or exploring each category separately.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                  <?php if ( ! empty( $cat_filter ) ) : ?>
                    <a href="<?php echo esc_url( $build_filter_url( 'category' ) ); ?>" class="btn btn-outline-dark rounded-pill px-3 btn-sm">
                      View all <?php echo esc_html( $m_c ? $m_c->name : ucfirst( $cat_filter ) ); ?>
                    </a>
                  <?php endif; ?>
                  <?php if ( ! empty( $rec_filter ) ) : ?>
                    <a href="<?php echo esc_url( $build_filter_url( 'recipient' ) ); ?>" class="btn btn-outline-dark rounded-pill px-3 btn-sm">
                      View all gifts for <?php echo esc_html( $m_r ? $m_r->name : ucfirst( $rec_filter ) ); ?>
                    </a>
                  <?php endif; ?>
                  <a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-gl-primary rounded-pill px-4 btn-sm">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i> Reset All Filters
                  </a>
                </div>
              </div>
            </div>
            <?php
          else :
            ?>
            <div class="col-12 py-5 text-center">
              <div class="p-3 p-sm-5 bg-white rounded-gl-md border shadow-gl-sm mx-auto" style="max-width: 620px;">
                <div class="fs-1 text-primary-custom mb-3">
                  <i class="bi bi-gift" aria-hidden="true"></i>
                </div>
                <h4 class="fw-bold mb-2 text-dark">New gifts are on the way</h4>
                <p class="text-muted mb-4 small">Our catalog is being refreshed. Message our gifting team on WhatsApp and we will help you find the perfect gift.</p>
                <a href="<?php echo esc_url( giftland_get_whatsapp_url( 'Hello GiftLand! I would like help choosing a gift.' ) ); ?>" target="_blank" rel="noopener" class="btn btn-gl-primary rounded-pill px-4">
                  <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Chat with our gifting team
                </a>
              </div>
            </div>
            <?php
          endif;
          ?>
        </div>

        <!-- Pagination -->
        <?php if ( $shop_query->max_num_pages > 1 ) : ?>
        <nav class="mt-5" aria-label="Catalog pagination">
          <ul class="pagination pagination-gl justify-content-center">
            <?php
            $pagination_base = trailingslashit( $shop_url ) . '%_%';
            $pagination_links = paginate_links( array(
              'base'      => $pagination_base,
              'format'    => 'page/%#%/',
              'current'   => max( 1, $paged ),
              'total'     => $shop_query->max_num_pages,
              'add_args'  => $active_query_args,
              'prev_text' => '<i class="bi bi-chevron-left" aria-hidden="true"></i><span class="visually-hidden">Previous page</span>',
              'next_text' => '<i class="bi bi-chevron-right" aria-hidden="true"></i><span class="visually-hidden">Next page</span>',
              'type'      => 'array',
            ) );
            if ( is_array( $pagination_links ) ) {
              foreach ( $pagination_links as $link ) {
                $is_current  = ( strpos( $link, 'current' ) !== false );
                $is_dots     = ( strpos( $link, 'dots' ) !== false );
                $item_class  = 'page-item' . ( $is_current ? ' active' : '' ) . ( $is_dots ? ' disabled' : '' );
                $styled_link = str_replace(
                  array( 'page-numbers current', 'page-numbers dots', 'page-numbers' ),
                  array( 'page-link', 'page-link', 'page-link' ),
                  $link
                );
                echo '<li class="' . esc_attr( $item_class ) . '">' . $styled_link . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
              }
            }
            ?>
          </ul>
        </nav>
        <?php endif; ?>
      </main>
    </div>
  </div>
