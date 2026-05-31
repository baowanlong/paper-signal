<?php
$paper_signal_subtitle = trim( get_bloginfo( 'description' ) );
$paper_signal_profile  = trim( wp_strip_all_tags( paper_signal_get_mod( 'profile-description', '' ) ) );
$paper_signal_name     = trim( paper_signal_get_mod( 'profile-name', get_bloginfo( 'name' ) ) );
$paper_signal_avatar   = paper_signal_get_mod( 'profile-image', '' );
$paper_signal_subtitle_lines = array();

if ( ! empty( $paper_signal_subtitle ) ) {
	$paper_signal_subtitle_lines = array_map( 'trim', preg_split( '/，长达/u', $paper_signal_subtitle, 2 ) );

	if ( count( $paper_signal_subtitle_lines ) > 1 ) {
		$paper_signal_subtitle_lines[1] = '长达' . $paper_signal_subtitle_lines[1];
	} else {
		$paper_signal_subtitle_lines = array( $paper_signal_subtitle );
	}
}
?>

<section class="intro-card intro-card--profile-grid">
	<div class="intro-card__identity">
		<?php if ( ! empty( $paper_signal_avatar ) ) : ?>
			<div class="intro-card-thumb">
				<img src="<?php echo esc_url( $paper_signal_avatar ); ?>" alt="<?php echo esc_attr( $paper_signal_name ); ?>">
			</div>
		<?php endif; ?>

		<p class="intro-card-kicker">BLOG / Gui.Ge / SIGNAL / NODE</p>
		<?php if ( ! empty( $paper_signal_subtitle ) ) : ?>
			<div class="intro-card-subtitle">
				<p class="intro-card-subtitle__text intro-card-subtitle__text--split">
					<?php foreach ( $paper_signal_subtitle_lines as $paper_signal_subtitle_line ) : ?>
						<span><?php echo esc_html( $paper_signal_subtitle_line ); ?></span>
					<?php endforeach; ?>
				</p>
			</div>
		<?php endif; ?>

		<div class="intro-trait-tags" aria-label="<?php echo esc_attr( $paper_signal_name ); ?> 的个人标签">
			<div class="intro-trait-tags__row intro-trait-tags__row--top">
				<span class="intro-trait-tag intro-trait-tag--age">中年</span>
				<span class="intro-trait-tag intro-trait-tag--body">肥胖</span>
				<span class="intro-trait-tag intro-trait-tag--money">贫穷</span>
			</div>
			<div class="intro-trait-tags__row intro-trait-tags__row--bottom">
				<span class="intro-trait-tag intro-trait-tag--it">IT民工</span>
				<span class="intro-trait-tag intro-trait-tag--single">单身</span>
				<span class="intro-trait-tag intro-trait-tag--cat">猫奴</span>
			</div>
		</div>
		</div>

		<div class="intro-card__story">
			<span class="intro-card-era">2006-2026</span>

			<?php if ( ! empty( $paper_signal_profile ) && $paper_signal_profile !== $paper_signal_subtitle ) : ?>
				<p class="intro-card-desc"><?php echo esc_html( $paper_signal_profile ); ?></p>
				<p class="intro-card-quote-source">----郭敬明《幻城》题记</p>
		<?php endif; ?>

		<?php paper_signal_render_social_links(); ?>
	</div>
</section>