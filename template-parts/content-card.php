<?php
$paper_signal_has_thumb = has_post_thumbnail();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' . ( $paper_signal_has_thumb ? '' : ' post-card--no-thumb' ) ); ?>>
	<div class="post-card__inner">
		<div class="post-card__content">
			<div class="post-card__meta">
				<span><?php echo esc_html( get_the_date() ); ?></span>
				<span><?php the_category( ' / ' ); ?></span>
				<?php if ( comments_open() && 'on' === paper_signal_get_mod( 'comment-count', 'on' ) && get_comments_number() > 0 ) : ?>
					<span class="post-card__comment-count"><i class="fas fa-comment-dots" aria-hidden="true"></i><?php comments_number( '0', '1', '%' ); ?></span>
				<?php endif; ?>
			</div>

			<h2 class="post-card__title">
				<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
			</h2>

			<?php if ( 0 !== absint( paper_signal_get_mod( 'excerpt-length', 20 ) ) ) : ?>
				<p class="post-card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $paper_signal_has_thumb ) : ?>
			<a class="post-card__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php the_post_thumbnail( 'paper-signal-card' ); ?>
			</a>
		<?php endif; ?>
	</div>
</article>