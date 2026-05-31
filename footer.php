	</div>
</main>

<footer class="site-footer">
	<div class="ps-shell site-footer__inner">
		<div class="site-footer__meta">
			<p class="site-footer__copyright">
				<?php
				$privacy_url   = function_exists( 'paper_signal_get_footer_page_url' ) ? paper_signal_get_footer_page_url( 'privacy-policy', '隐私政策' ) : home_url( '/privacy-policy/' );
				$copyright_url = function_exists( 'paper_signal_get_footer_page_url' ) ? paper_signal_get_footer_page_url( 'copyright', '版权声明' ) : home_url( '/copyright/' );
				$sitemap_url   = function_exists( 'paper_signal_get_footer_page_url' ) ? paper_signal_get_footer_page_url( 'sitemap', '站点地图' ) : home_url( '/sitemap/' );
				?>
				<span class="site-footer__copyright-main">
					Copyright &copy; 2006 - 2026 <?php bloginfo( 'name' ); ?>
					
				</span>
				<span class="site-footer__copyright-extra">
					All rights reserved. Powered by
					<a class="footer-wordpress-link" href="<?php echo esc_url( admin_url() ); ?>" title="WordPress 管理后台" aria-label="WordPress 管理后台">
						<i class="fab fa-wordpress" aria-hidden="true"></i>
					</a>
				</span>
				<span class="site-footer__legal">
					<a href="<?php echo esc_url( $privacy_url ); ?>">隐私政策</a>
					<a href="<?php echo esc_url( $copyright_url ); ?>">版权声明</a>
					<a href="<?php echo esc_url( $sitemap_url ); ?>">站点地图</a>
					<a href="<?php echo esc_url( get_feed_link() ); ?>">RSS</a>
					<a class="site-footer__license" href="https://creativecommons.org/licenses/by-nc-sa/4.0/deed.zh-hans" target="_blank" rel="license noopener">
						<span>本站遵循</span>
						<span class="site-footer__license-icons" aria-hidden="true">
							<i class="fab fa-creative-commons"></i>
							<i class="fab fa-creative-commons-by"></i>
							<i class="fab fa-creative-commons-nc"></i>
							<i class="fab fa-creative-commons-sa"></i>
						</span>
						<span>CC-BY-NC-SA 4.0 协议</span>
					</a>
				</span>
				<span class="site-footer__badges">
					<a class="travellings-link travellings-link--footer" href="https://www.travellings.cn/go.html" target="_blank" rel="noopener">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/travellings-logo.gif' ); ?>" alt="开往-友链接力">
					</a>
					<!-- Add your analytics badge here -->
					<!-- Example: <a class="footer-stat-link" target="_blank" title="Analytics" href="https://your-analytics.com" rel="noopener"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/external/analytics.png' ); ?>" alt="Analytics"></a> -->
					<a class="moe-icp-link" href="https://icp.gov.moe/?keyword=20262062" target="_blank" rel="noopener">萌ICP备20262062号</a>
				</span>
			</p>
		</div>

		<div class="site-footer__links">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'header' ) ? 'header' : 'mobile',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
		<div class="site-footer__social">
			<?php paper_signal_render_social_links(); ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>