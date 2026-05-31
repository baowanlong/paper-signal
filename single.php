<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<div class="single-content-grid">
		<?php get_template_part( 'inc/sidebar' ); ?>

		<div class="single-content-main">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single' ); ?>>
				<h1 class="post-single__title"><?php the_title(); ?></h1>

				<div class="post-single__byline">
					<span class="post-single__avatar"><?php echo get_avatar( get_the_author_meta( 'user_email' ), 40 ); ?></span>
					<span class="post-single__author"><?php the_author(); ?></span>
					<span class="post-single__meta-item">
						<span class="post-single__meta-label"><?php esc_html_e( '发布', 'paper-signal' ); ?></span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</span>
					<?php if ( get_the_category_list() ) : ?>
						<span class="post-single__meta-item post-single__meta-cats">
							<span class="post-single__meta-label"><?php esc_html_e( '分类', 'paper-signal' ); ?></span>
							<?php echo wp_kses_post( get_the_category_list( ' / ' ) ); ?>
						</span>
					<?php endif; ?>
					<span class="post-single__meta-item">
						<span class="post-single__meta-label"><?php esc_html_e( '阅读', 'paper-signal' ); ?></span>
						<?php
						printf(
							/* translators: %d: estimated reading minutes. */
							esc_html__( '约 %d 分钟', 'paper-signal' ),
							(int) paper_signal_get_reading_minutes( get_the_ID() )
						);
						?>
					</span>
					<span class="post-single__meta-item">
						<span class="post-single__meta-label"><?php esc_html_e( '字数', 'paper-signal' ); ?></span>
						<?php
						printf(
							/* translators: %s: formatted article word count. */
							esc_html__( '约 %s 字', 'paper-signal' ),
							esc_html( number_format_i18n( paper_signal_get_content_word_count( get_the_ID() ) ) )
						);
						?>
					</span>
					<span class="post-single__meta-item post-single__meta-item--comments">
						<span class="post-single__meta-label"><?php esc_html_e( '评论', 'paper-signal' ); ?></span>
						<?php
						printf(
							/* translators: %s: formatted comment count. */
							esc_html__( '%s 条', 'paper-signal' ),
							esc_html( number_format_i18n( get_comments_number() ) )
						);
						?>
					</span>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-single__cover">
						<?php the_post_thumbnail( 'paper-signal-cover' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>

				<footer class="entry-footer">
					<?php if ( get_the_tags() ) : ?>
						<div class="post-tags">
							<?php the_tags( '', '', '' ); ?>
						</div>
					<?php endif; ?>

					<?php
					$prev_post = get_previous_post();
					$next_post = get_next_post();
					if ( $prev_post || $next_post ) :
						?>
						<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'paper-signal' ); ?>">
							<?php if ( $prev_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>">
									<span class="post-navigation__label"><?php esc_html_e( '上一篇', 'paper-signal' ); ?></span>
									<span><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
								</a>
							<?php endif; ?>
							<?php if ( $next_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
									<span class="post-navigation__label"><?php esc_html_e( '下一篇', 'paper-signal' ); ?></span>
									<span><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
								</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>

					<?php
					$related_posts = paper_signal_get_related_posts( get_the_ID(), 3 );
					if ( ! empty( $related_posts ) ) :
						?>
						<section class="related-posts">
							<h2 class="related-posts__title"><?php esc_html_e( '继续读', 'paper-signal' ); ?></h2>
							<div class="related-posts__grid">
								<?php foreach ( $related_posts as $related_post ) : ?>
									<article class="related-card">
										<h3 class="related-card__title">
											<a href="<?php echo esc_url( get_permalink( $related_post ) ); ?>"><?php echo esc_html( get_the_title( $related_post ) ); ?></a>
										</h3>
										<div class="related-card__meta"><?php echo esc_html( get_the_date( '', $related_post ) ); ?></div>
									</article>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( comments_open() || get_comments_number() ) : ?>
						<?php comments_template(); ?>
					<?php endif; ?>
				</footer>
			</article>
		</div>
	</div>
<?php endwhile; ?>

<?php get_footer(); ?>