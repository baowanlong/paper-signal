<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'paper-signal' ); ?></span>
		<input type="search" class="search-field" placeholder="<?php esc_attr_e( '搜索文章...', 'paper-signal' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	</label>
	<button type="submit" class="search-submit"><?php esc_html_e( '搜索', 'paper-signal' ); ?></button>
</form>