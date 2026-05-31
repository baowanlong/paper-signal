<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single' ); ?>>
		<h1 class="post-single__title"><?php the_title(); ?></h1>
		<div class="entry-content">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>
		<?php if ( comments_open() || get_comments_number() ) : ?>
			<footer class="entry-footer">
				<?php comments_template(); ?>
			</footer>
		<?php endif; ?>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>