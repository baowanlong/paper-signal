<?php get_header(); ?>

<section class="archive-intro">
	<p class="archive-intro__eyebrow"><?php esc_html_e( 'Search', 'paper-signal' ); ?></p>
	<h1 class="archive-intro__title"><?php printf( esc_html__( '搜索 “%s”', 'paper-signal' ), get_search_query() ); ?></h1>
</section>

<?php if ( have_posts() ) : ?>
	<div class="archive-content-grid">
		<?php get_template_part( 'inc/sidebar' ); ?>

		<div class="archive-content-main">
			<div class="year-block__posts">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content', 'card' ); ?>
				<?php endwhile; ?>
			</div>
		</div>
	</div>
<?php else : ?>
	<div class="entry-empty"><?php esc_html_e( 'No matching results.', 'paper-signal' ); ?></div>
<?php endif; ?>

<?php get_footer(); ?>