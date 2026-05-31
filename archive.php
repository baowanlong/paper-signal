<?php get_header(); ?>

<section class="archive-intro">
	<p class="archive-intro__eyebrow"><?php esc_html_e( 'Archive', 'paper-signal' ); ?></p>
	<h1 class="archive-intro__title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<p class="archive-intro__desc">', '</p>' ); ?>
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

			<nav class="pagination" aria-label="<?php esc_attr_e( 'Archive navigation', 'paper-signal' ); ?>">
				<?php the_posts_pagination(); ?>
			</nav>
		</div>
	</div>
<?php else : ?>
	<div class="entry-empty"><?php esc_html_e( 'No content found.', 'paper-signal' ); ?></div>
<?php endif; ?>

<?php get_footer(); ?>