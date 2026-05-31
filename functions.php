<?php

if ( ! defined( 'PAPER_SIGNAL_HOME_TITLE_IMAGE' ) ) {
	define( 'PAPER_SIGNAL_HOME_TITLE_IMAGE', 'https://YOUR-DOMAIN.com/wp-content/uploads/2026/03/cropped-Gemini_Generated_Image_1m4r971m4r971m4r.png' );
}

function paper_signal_setup() {
	load_theme_textdomain( 'paper-signal', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'script',
			'style',
		)
	);

	register_nav_menus(
		array(
			'header' => __( 'Header Menu', 'paper-signal' ),
			'mobile' => __( 'Mobile Menu', 'paper-signal' ),
		)
	);

	add_image_size( 'paper-signal-card', 360, 270, true );
	add_image_size( 'paper-signal-cover', 1240, 720, true );
}
add_action( 'after_setup_theme', 'paper_signal_setup' );

function paper_signal_enqueue_assets() {
	wp_enqueue_style( 'paper-signal-douyin-sans', get_template_directory_uri() . '/assets/fonts/douyin-sans/douyin-sans.css', array(), '1.0.0' );
	wp_enqueue_style( 'paper-signal-style', get_stylesheet_uri(), array( 'paper-signal-douyin-sans' ), '1.4.82' );
	wp_enqueue_style( 'paper-signal-code-window', get_template_directory_uri() . '/assets/css/code-window.css', array( 'paper-signal-style' ), '1.0.0' );
	wp_enqueue_style( 'colordive-font-awesome', get_template_directory_uri() . '/fonts/all.min.css', array(), '6.9.4' );
	wp_enqueue_script( 'paper-signal-script', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.4.25', true );
}
add_action( 'wp_enqueue_scripts', 'paper_signal_enqueue_assets' );

function paper_signal_disable_wp_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'tiny_mce_plugins', 'paper_signal_disable_tinymce_emoji' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'paper_signal_disable_wp_emoji' );

function paper_signal_disable_tinymce_emoji( $plugins ) {
	if ( is_array( $plugins ) ) {
		return array_diff( $plugins, array( 'wpemoji' ) );
	}

	return array();
}

function paper_signal_get_legacy_mods() {
	$mods = get_option( 'theme_mods_colordive', array() );

	return is_array( $mods ) ? $mods : array();
}

function paper_signal_get_mod( $key, $default = '' ) {
	$sentinel = '__paper_signal_missing__';
	$value    = get_theme_mod( $key, $sentinel );

	if ( $sentinel !== $value ) {
		return $value;
	}

	$legacy = paper_signal_get_legacy_mods();

	if ( array_key_exists( $key, $legacy ) ) {
		return $legacy[ $key ];
	}

	return $default;
}

function paper_signal_seed_theme_mods() {
	$legacy = paper_signal_get_legacy_mods();

	if ( empty( $legacy ) ) {
		return;
	}

	$seed_keys = array(
		'profile-name',
		'profile-image',
		'profile-description',
		'social-links',
		'featured-posts-count',
		'featured-posts-include',
		'featured-category',
		'excerpt-length',
		'comment-count',
		'header-featured-image',
		'post-nav',
		'related-posts',
		'author-bio',
		'nav_menu_locations',
	);

	foreach ( $seed_keys as $key ) {
		$current = get_theme_mod( $key, '__paper_signal_missing__' );
		if ( '__paper_signal_missing__' === $current && array_key_exists( $key, $legacy ) ) {
			set_theme_mod( $key, $legacy[ $key ] );
		}
	}

	if ( '__paper_signal_missing__' === get_theme_mod( 'home-title-image', '__paper_signal_missing__' ) ) {
		set_theme_mod( 'home-title-image', PAPER_SIGNAL_HOME_TITLE_IMAGE );
	}
}
add_action( 'after_switch_theme', 'paper_signal_seed_theme_mods' );

function paper_signal_get_home_title_image() {
	return paper_signal_get_mod( 'home-title-image', PAPER_SIGNAL_HOME_TITLE_IMAGE );
}

function paper_signal_get_social_links() {
	$links = paper_signal_get_mod( 'social-links', array() );
	$extra = array(
		array(
			'social-title'  => 'Facebook',
			'social-icon'   => 'fa-facebook-f',
			'social-link'   => 'https://www.facebook.com/barry.bao.33',
			'social-target' => true,
		),
		array(
			'social-title'  => 'GitHub',
			'social-icon'   => 'fa-github',
			'social-link'   => 'https://github.com/baowanlong/',
			'social-target' => true,
		),
		array(
			'social-title'  => 'Gmail',
			'social-icon'   => 'fas fa-envelope',
			'social-link'   => 'mailto://your-email@example.com',
			'social-target' => true,
		),
	);

	$links = is_array( $links ) ? $links : array();

	foreach ( $extra as $extra_link ) {
		$exists = false;
		foreach ( $links as $link ) {
			if ( ! empty( $link['social-link'] ) && $link['social-link'] === $extra_link['social-link'] ) {
				$exists = true;
				break;
			}
		}
		if ( ! $exists ) {
			$links[] = $extra_link;
		}
	}

	return $links;
}

function paper_signal_render_social_links() {
	$links = paper_signal_get_social_links();

	if ( empty( $links ) ) {
		return;
	}

	echo '<ul class="social-links">';

	foreach ( $links as $item ) {
		if ( empty( $item['social-icon'] ) || empty( $item['social-link'] ) ) {
			continue;
		}

		$title  = ! empty( $item['social-title'] ) ? $item['social-title'] : '';
		$target = ' target="_blank" rel="noopener noreferrer"';
		$style  = ! empty( $item['social-color'] ) ? ' style="color:' . esc_attr( $item['social-color'] ) . ';"' : '';

		$icon_class = trim( $item['social-icon'] );
		if ( false === strpos( $icon_class, 'fa-' ) || ( false === strpos( $icon_class, 'fab ' ) && false === strpos( $icon_class, 'fas ' ) && false === strpos( $icon_class, 'far ' ) ) ) {
			$icon_class = 'fab ' . $icon_class;
		}

		echo '<li><a href="' . esc_url( $item['social-link'] ) . '"' . $target . ' title="' . esc_attr( $title ) . '"><i class="' . esc_attr( $icon_class ) . '"' . $style . '></i></a></li>';
	}

	echo '</ul>';
}

function paper_signal_get_featured_excluded_category_ids() {
	$ids = array();

	$slug_term = get_term_by( 'slug', 'ai-lab', 'category' );
	if ( $slug_term && ! is_wp_error( $slug_term ) ) {
		$ids[] = (int) $slug_term->term_id;
	}

	$name_term = get_term_by( 'name', 'AI实验室', 'category' );
	if ( $name_term && ! is_wp_error( $name_term ) ) {
		$ids[] = (int) $name_term->term_id;
	}

	return array_values( array_unique( array_filter( $ids ) ) );
}

function paper_signal_get_featured_query_args() {
	$count       = absint( paper_signal_get_mod( 'featured-posts-count', 4 ) );
	$category_id = paper_signal_get_mod( 'featured-category', '' );
	$args        = array(
		'post_type'              => 'post',
		'posts_per_page'         => $count ? $count : 4,
		'ignore_sticky_posts'    => 1,
		'orderby'                => 'rand',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => true,
		'category__not_in'       => paper_signal_get_featured_excluded_category_ids(),
	);

	if ( ! empty( $category_id ) ) {
		$args['cat'] = (int) $category_id;
	}

	return $args;
}

function paper_signal_get_featured_post_ids() {
	$query = new WP_Query( paper_signal_get_featured_query_args() );
	$ids   = wp_list_pluck( $query->posts, 'ID' );
	wp_reset_postdata();

	return array_map( 'intval', $ids );
}

function paper_signal_exclude_featured_from_home( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || is_paged() ) {
		return;
	}

	$query->set( 'posts_per_page', 16 );

	if ( 'on' !== paper_signal_get_mod( 'featured-posts-include', 'off' ) ) {
		return;
	}

	$ids = paper_signal_get_featured_post_ids();
	if ( ! empty( $ids ) ) {
		$query->set( 'post__not_in', $ids );
	}
}
add_action( 'pre_get_posts', 'paper_signal_exclude_featured_from_home' );

function paper_signal_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}

	$theme_length = absint( paper_signal_get_mod( 'excerpt-length', 20 ) );

	return $theme_length ? $theme_length : $length;
}
add_filter( 'excerpt_length', 'paper_signal_excerpt_length', 999 );

function paper_signal_excerpt_more() {
	return '...';
}
add_filter( 'excerpt_more', 'paper_signal_excerpt_more' );

function paper_signal_body_classes( $classes ) {
	if ( is_home() && ! is_paged() ) {
		$classes[] = 'is-home-hub';
	}

	return $classes;
}
add_filter( 'body_class', 'paper_signal_body_classes' );

function paper_signal_get_year_archives() {
	global $wpdb;

	$sql = $wpdb->prepare(
		"SELECT YEAR(post_date) AS archive_year, COUNT(ID) AS post_count
		FROM {$wpdb->posts}
		WHERE post_type = %s
			AND post_status = %s
		GROUP BY YEAR(post_date)
		ORDER BY archive_year DESC",
		'post',
		'publish'
	);

	return $wpdb->get_results( $sql );
}

function paper_signal_get_site_days() {
	$oldest_posts = get_posts(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'orderby'                => 'date',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	if ( empty( $oldest_posts ) ) {
		return 1;
	}

	$started_at = mysql2date( 'U', $oldest_posts[0]->post_date );
	$now        = current_time( 'timestamp' );

	return max( 1, (int) floor( ( $now - $started_at ) / DAY_IN_SECONDS ) + 1 );
}

function paper_signal_get_total_views() {
	global $wpdb;

	$view_keys = array(
		'views',
		'post_views_count',
		'post_views',
		'views_count',
		'post_view_count',
		'wpb_post_views_count',
		'entry_views',
		'_views',
	);

	foreach ( $view_keys as $view_key ) {
		$row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT COUNT(*) AS tracked_posts, SUM(CAST(meta_value AS UNSIGNED)) AS total_views
				FROM {$wpdb->postmeta}
				WHERE meta_key = %s",
				$view_key
			)
		);

		if ( $row && 20 <= (int) $row->tracked_posts && 100 <= (int) $row->total_views ) {
			return (int) $row->total_views;
		}
	}

	return 0;
}

function paper_signal_get_guestbook_page() {
	$page = get_page_by_path( 'guestbook' );

	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$pages = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			's'                      => '博客留言板',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	foreach ( $pages as $page ) {
		if ( '博客留言板' === $page->post_title ) {
			return $page;
		}
	}

	return null;
}

function paper_signal_get_guestbook_url( $page = null ) {
	$page = $page instanceof WP_Post ? $page : paper_signal_get_guestbook_page();

	return $page ? get_permalink( $page ) : home_url( '/guestbook/' );
}

function paper_signal_get_sidebar_comments( $limit = 5, $guestbook_page = null ) {
	$guestbook_page = $guestbook_page instanceof WP_Post ? $guestbook_page : paper_signal_get_guestbook_page();
	$post_ids       = get_posts(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	if ( $guestbook_page ) {
		$post_ids[] = (int) $guestbook_page->ID;
	}

	$args = array(
		'status'  => 'approve',
		'type'    => 'comment',
		'number'  => $limit,
		'orderby' => 'comment_date_gmt',
		'order'   => 'DESC',
	);

	if ( ! empty( $post_ids ) ) {
		$args['post__in'] = array_map( 'intval', array_unique( $post_ids ) );
	} else {
		$args['post_type'] = 'post';
	}

	return get_comments( $args );
}

function paper_signal_get_x_timeline( $limit = 3 ) {
	$limit     = max( 1, (int) $limit );
	$cache_key = 'paper_signal_x_timeline_YOUR_HANDLE_v4';
	$cached    = get_transient( $cache_key );

	if ( is_array( $cached ) && ! empty( $cached['items'] ) ) {
		return array_slice( $cached['items'], 0, $limit );
	}

	$items = paper_signal_fetch_x_timeline( $limit );

	if ( ! empty( $items ) ) {
		$payload = array(
			'items'      => $items,
			'fetched_at' => time(),
		);

		set_transient( $cache_key, $payload, 45 * MINUTE_IN_SECONDS );
		update_option( 'paper_signal_x_timeline_YOUR_HANDLE_backup', $payload, false );

		return array_slice( $items, 0, $limit );
	}

	$backup = get_option( 'paper_signal_x_timeline_YOUR_HANDLE_backup', array() );

	if ( is_array( $backup ) && ! empty( $backup['items'] ) ) {
		set_transient( $cache_key, $backup, 10 * MINUTE_IN_SECONDS );

		return array_slice( $backup['items'], 0, $limit );
	}

	return array();
}

function paper_signal_fetch_x_timeline( $limit = 3 ) {
	$sources = array(
		'https://nitter.net/YOUR_HANDLE/rss',
	);

	foreach ( $sources as $source ) {
		$response = wp_remote_get(
			$source,
			array(
				'timeout'     => 15,
				'redirection' => 3,
				'headers'     => array(
					'Accept'     => 'application/rss+xml, application/xml, text/xml;q=0.9, */*;q=0.8',
					'User-Agent' => 'Mozilla/5.0 PaperSignalBot/1.0; +https://YOUR-DOMAIN.com/',
				),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			continue;
		}

		$body = wp_remote_retrieve_body( $response );

		if ( '' === trim( $body ) ) {
			continue;
		}

		$items = paper_signal_parse_x_rss( $body, $limit );

		if ( ! empty( $items ) ) {
			return $items;
		}
	}

	return array();
}

function paper_signal_parse_x_rss( $body, $limit = 3 ) {
	if ( ! function_exists( 'simplexml_load_string' ) ) {
		return array();
	}

	$previous = libxml_use_internal_errors( true );
	$xml      = simplexml_load_string( $body, 'SimpleXMLElement', LIBXML_NOCDATA );
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	if ( ! $xml || empty( $xml->channel->item ) ) {
		return array();
	}

	$items = array();

	foreach ( $xml->channel->item as $item ) {
		$title       = trim( (string) $item->title );
		$link        = paper_signal_normalize_x_link( trim( (string) $item->link ) );
		$description = (string) $item->description;
		$text        = paper_signal_clean_x_text( $description ? $description : $title );
		$timestamp   = strtotime( (string) $item->pubDate );
		$image       = paper_signal_extract_x_image( $description );

		if ( '' === $text || false !== stripos( $text, 'RSS reader not yet whitelisted' ) ) {
			continue;
		}

		$items[] = array(
			'text'      => paper_signal_trim_x_text( $text, 150 ),
			'url'       => $link ? $link : 'https://x.com/YOUR_HANDLE',
			'image'     => $image,
			'timestamp' => $timestamp ? (int) $timestamp : 0,
		);

		if ( count( $items ) >= $limit ) {
			break;
		}
	}

	return $items;
}

function paper_signal_clean_x_text( $html ) {
	$html = html_entity_decode( (string) $html, ENT_QUOTES, get_bloginfo( 'charset' ) );
	$html = preg_replace( '/<br\\s*\\/?>/i', "\n", $html );
	$text = wp_strip_all_tags( $html );
	$text = preg_replace( '/[ \\t]+/', ' ', $text );
	$text = preg_replace( '/\\n{2,}/', "\n", $text );
	$text = preg_replace( '/\\s*\\.\\.\\.\\s*/', '...', $text );

	return trim( $text );
}

function paper_signal_trim_x_text( $text, $length = 150 ) {
	$text = trim( preg_replace( '/\\s+/', ' ', (string) $text ) );

	if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) ) {
		return mb_strlen( $text, 'UTF-8' ) > $length ? mb_substr( $text, 0, $length, 'UTF-8' ) . '...' : $text;
	}

	return strlen( $text ) > $length ? substr( $text, 0, $length ) . '...' : $text;
}

function paper_signal_extract_x_image( $html ) {
	if ( ! preg_match( "/<img[^>]+src=[\"']([^\"']+)[\"']/i", (string) $html, $matches ) ) {
		return '';
	}

	$url = html_entity_decode( $matches[1], ENT_QUOTES, get_bloginfo( 'charset' ) );

	if ( 0 === strpos( $url, '//' ) ) {
		$url = 'https:' . $url;
	}

	return paper_signal_cache_x_media( $url );
}

function paper_signal_cache_x_media( $url ) {
	if ( ! wp_http_validate_url( $url ) ) {
		return '';
	}

	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	$dir     = trailingslashit( $uploads['basedir'] ) . 'paper-signal-x-cache';
	$baseurl = trailingslashit( $uploads['baseurl'] ) . 'paper-signal-x-cache';

	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}

	$path = rawurldecode( (string) parse_url( $url, PHP_URL_PATH ) );
	$ext  = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
	$ext  = in_array( $ext, array( 'jpg', 'jpeg', 'png', 'gif', 'webp' ), true ) ? $ext : 'jpg';
	$file = 'x-' . md5( $url ) . '.' . $ext;
	$full = trailingslashit( $dir ) . $file;

	if ( file_exists( $full ) && filesize( $full ) > 0 ) {
		return trailingslashit( $baseurl ) . $file;
	}

	$response = wp_remote_get(
		$url,
		array(
			'timeout'     => 15,
			'redirection' => 3,
			'headers'     => array(
				'Accept'     => 'image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8',
				'User-Agent' => 'Mozilla/5.0 PaperSignalBot/1.0; +https://YOUR-DOMAIN.com/',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return '';
	}

	$body = wp_remote_retrieve_body( $response );

	if ( strlen( $body ) < 100 || strlen( $body ) > 6 * MB_IN_BYTES ) {
		return '';
	}

	if ( false === file_put_contents( $full, $body ) ) {
		return '';
	}

	return trailingslashit( $baseurl ) . $file;
}

function paper_signal_normalize_x_link( $link ) {
	if ( preg_match( '#https?://(?:www\\.)?nitter\\.net/([^/]+)/status/(\\d+)#i', $link, $matches ) ) {
		return 'https://x.com/' . rawurlencode( $matches[1] ) . '/status/' . rawurlencode( $matches[2] );
	}

	return $link;
}

function paper_signal_get_related_posts( $post_id, $limit = 3 ) {
	$mode = paper_signal_get_mod( 'related-posts', 'categories' );

	if ( 'disable' === $mode ) {
		return array();
	}

	$args = array(
		'post_type'           => 'post',
		'posts_per_page'      => $limit,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => 1,
		'orderby'             => 'rand',
	);

	if ( 'tags' === $mode ) {
		$terms = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );
		if ( empty( $terms ) ) {
			return array();
		}
		$args['tag__in'] = $terms;
	} else {
		$terms = wp_get_post_categories( $post_id, array( 'fields' => 'ids' ) );
		if ( empty( $terms ) ) {
			return array();
		}
		$args['category__in'] = $terms;
	}

	return get_posts( $args );
}

function paper_signal_get_reading_minutes( $post = null ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return 1;
	}

	$content = strip_shortcodes( $post->post_content );
	$content = wp_strip_all_tags( $content );
	$content = html_entity_decode( $content, ENT_QUOTES, get_bloginfo( 'charset' ) );

	preg_match_all( '/\p{Han}/u', $content, $han_matches );
	$han_count = count( $han_matches[0] );
	$latin     = preg_replace( '/\p{Han}/u', ' ', $content );
	$words     = str_word_count( $latin );
	$minutes   = ( $han_count / 500 ) + ( $words / 220 );

	return max( 1, (int) ceil( $minutes ) );
}

function paper_signal_get_content_word_count( $post = null ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return 0;
	}

	$content = strip_shortcodes( $post->post_content );
	$content = wp_strip_all_tags( $content );
	$content = html_entity_decode( $content, ENT_QUOTES, get_bloginfo( 'charset' ) );

	preg_match_all( '/\p{Han}/u', $content, $han_matches );
	$han_count = count( $han_matches[0] );
	$latin     = preg_replace( '/\p{Han}/u', ' ', $content );
	$words     = str_word_count( $latin );

	return max( 0, (int) $han_count + (int) $words );
}

function paper_signal_get_footer_page_url( $slug, $title ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );

	if ( ! $page ) {
		$query = new WP_Query(
			array(
				'post_type'      => 'page',
				'title'          => $title,
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		$page = $query->have_posts() ? $query->posts[0] : null;
		wp_reset_postdata();
	}

	return $page ? get_permalink( $page ) : home_url( '/' . trim( $slug, '/' ) . '/' );
}

function paper_signal_render_sitemap_shortcode() {
	$pages = get_pages(
		array(
			'sort_column'  => 'menu_order,post_title',
			'post_status'  => 'publish',
			'hierarchical' => 0,
		)
	);
	$categories = get_categories(
		array(
			'hide_empty' => false,
			'orderby'   => 'name',
			'order'     => 'ASC',
		)
	);
	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	ob_start();
	?>
	<div class="paper-sitemap">
		<section class="paper-sitemap__section">
			<h2>主要页面</h2>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">首页</a></li>
				<?php foreach ( $pages as $page ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $page ) ); ?>"><?php echo esc_html( get_the_title( $page ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="paper-sitemap__section">
			<h2>文章分类</h2>
			<ul>
				<?php foreach ( $categories as $category ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a><span><?php echo esc_html( $category->count ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="paper-sitemap__section paper-sitemap__section--wide">
			<h2>最新文章</h2>
			<ul>
				<?php foreach ( $posts as $post_item ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $post_item ) ); ?>"><?php echo esc_html( get_the_title( $post_item ) ); ?></a><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_item ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d', $post_item ) ); ?></time></li>
				<?php endforeach; ?>
			</ul>
		</section>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'paper_signal_sitemap', 'paper_signal_render_sitemap_shortcode' );