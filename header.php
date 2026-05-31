<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>
		(function () {
			document.documentElement.setAttribute('data-theme', 'dark');

			try {
				localStorage.removeItem('paper-signal-theme');
				localStorage.removeItem('paper-signal-theme-default');
				localStorage.removeItem('paper-signal-theme-mode');
			} catch (error) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'paper-signal' ); ?></a>

<header class="site-header">
		<div class="ps-shell site-header__inner">
			<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="site-brand__name"><?php bloginfo( 'name' ); ?></span>
				<img class="site-brand__logo site-brand__logo--dark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/gui-ge-title-logo-header.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
			</a>

		<nav class="site-header__nav" aria-label="<?php esc_attr_e( 'Primary menu', 'paper-signal' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'header' ) ? 'header' : 'mobile',
					'container'      => false,
					'fallback_cb'    => 'wp_page_menu',
				)
			);
			?>
			<a class="travellings-link" href="https://www.travellings.cn/go.html" target="_blank" rel="noopener">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/travellings-logo.gif' ); ?>" alt="开往-友链接力">
			</a>
		</nav>

		<div class="site-header__actions">
			<button class="header-toggle" type="button" data-nav-toggle aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'paper-signal' ); ?>">
				<i class="fas fa-bars" aria-hidden="true"></i>
			</button>

			<button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="切换主题">
				<i class="fas fa-adjust" aria-hidden="true"></i>
				<span class="theme-toggle__label" data-theme-label>深色</span>
			</button>

			<div class="header-search" data-search>
				<button class="header-search__toggle" type="button" data-search-toggle aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle search', 'paper-signal' ); ?>">
					<i class="fas fa-search" aria-hidden="true"></i>
				</button>
				<div class="header-search__panel">
					<?php get_search_form(); ?>
				</div>
			</div>
		</div>
	</div>
</header>

<main class="site-main">
	<div class="ps-shell" id="content">