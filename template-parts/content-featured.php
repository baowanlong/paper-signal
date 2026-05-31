<article class="featured-card">
	<div class="featured-card__meta">
		<span class="featured-card__time">
			<span class="featured-card__time-label">随便看看</span>
			<time class="featured-card__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
		</span>
	</div>

	<h2 class="featured-card__title">
		<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	</h2>
</article>