<?php
$paper_signal_featured_count = absint( paper_signal_get_mod( 'featured-posts-count', 4 ) );

if ( ! is_home() || is_paged() || 0 === $paper_signal_featured_count ) {
	return;
}

$paper_signal_featured = new WP_Query( paper_signal_get_featured_query_args() );

if ( ! $paper_signal_featured->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>

<section class="featured-ads" aria-label="合作推荐">
	<a class="featured-ad-tile featured-ad-tile--exchange" href="https://partner.hdmune.cn/bg/1QFL97" target="_blank" rel="noopener noreferrer nofollow sponsored">
		<span class="featured-ad-tile__title">加密货币交易所怎么选，我选 Bitget！</span>
	</a>

	<a class="featured-ad-tile featured-ad-tile--wallet" href="https://YOUR-DOMAIN.com/archives/2300" target="_blank" rel="noopener noreferrer">
		<span class="featured-ad-tile__title">加入币圈必备中文钱包：Bitget 钱包</span>
	</a>

	<a class="featured-ad-tile featured-ad-tile--vps" href="https://YOUR-DOMAIN.com/archives/1483" target="_blank" rel="noopener noreferrer">
		<span class="featured-ad-tile__title">拥有本站同款 VPS：ZGOCLOUD</span>
	</a>
</section>

<section class="featured-posts" aria-label="<?php esc_attr_e( 'Featured posts', 'paper-signal' ); ?>">
	<?php while ( $paper_signal_featured->have_posts() ) : $paper_signal_featured->the_post(); ?>
		<?php get_template_part( 'template-parts/content', 'featured' ); ?>
	<?php endwhile; ?>
</section>

<?php wp_reset_postdata(); ?>