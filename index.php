<?php get_header(); ?>

<?php if ( is_home() && ! is_paged() ) : ?>
	<?php get_template_part( 'inc/intro' ); ?>
	<?php get_template_part( 'inc/featured' ); ?>
<?php else : ?>
	<section class="archive-intro">
		<p class="archive-intro__eyebrow"><?php esc_html_e( 'Archive Stream', 'paper-signal' ); ?></p>
		<h1 class="archive-intro__title"><?php bloginfo( 'name' ); ?></h1>
		<p class="archive-intro__desc"><?php bloginfo( 'description' ); ?></p>
	</section>
<?php endif; ?>

<?php if ( have_posts() ) : ?>
	<?php if ( is_home() && ! is_paged() ) : ?>
		<div class="home-content-grid">
			<?php get_template_part( 'inc/sidebar' ); ?>

			<div class="home-content-main">
				<div class="archive-feed archive-feed--full">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/content', 'card' ); ?>
					<?php endwhile; ?>
				</div>

				<nav class="pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'paper-signal' ); ?>">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => __( 'Prev', 'paper-signal' ),
							'next_text' => __( 'Next', 'paper-signal' ),
						)
					);
					?>
				</nav>
			</div>
		</div>
	<?php else : ?>
		<div class="archive-content-grid">
			<?php get_template_part( 'inc/sidebar' ); ?>

			<div class="archive-content-main">
				<div class="archive-feed archive-feed--full">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/content', 'card' ); ?>
					<?php endwhile; ?>
				</div>

				<nav class="pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'paper-signal' ); ?>">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => __( 'Prev', 'paper-signal' ),
							'next_text' => __( 'Next', 'paper-signal' ),
						)
					);
					?>
				</nav>
			</div>
		</div>
	<?php endif; ?>
<?php else : ?>
	<div class="entry-empty no-posts">
		<?php esc_html_e( 'No posts found yet.', 'paper-signal' ); ?>
	</div>
<?php endif; ?>

<?php get_footer(); ?>