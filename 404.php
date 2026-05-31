<?php get_header(); ?>

<section class="archive-intro">
	<p class="archive-intro__eyebrow">404</p>
	<h1 class="archive-intro__title"><?php esc_html_e( '页面走丢了', 'paper-signal' ); ?></h1>
	<p class="archive-intro__desc"><?php esc_html_e( '你可以返回首页，或者试试搜索。', 'paper-signal' ); ?></p>
</section>

<div class="entry-empty">
	<?php get_search_form(); ?>
</div>

<?php get_footer(); ?>