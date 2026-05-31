<?php
$paper_signal_notice_date      = '2026年5月25日';
$paper_signal_categories       = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
	)
);
$paper_signal_guestbook_page   = paper_signal_get_guestbook_page();
$paper_signal_guestbook_url    = paper_signal_get_guestbook_url( $paper_signal_guestbook_page );
$paper_signal_sidebar_comments = paper_signal_get_sidebar_comments( 5, $paper_signal_guestbook_page );
$paper_signal_x_items          = paper_signal_get_x_timeline( 3 );
$paper_signal_year_archives    = paper_signal_get_year_archives();
$paper_signal_tags             = get_tags(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 40,
		'hide_empty' => true,
	)
);
$paper_signal_hidden_tags      = array( 'ldquo', 'rdquo', 'lsquo', 'rsquo', 'hellip', 'quot', 'amp', 'nbsp' );
$paper_signal_tags             = array_slice(
	array_values(
		array_filter(
			$paper_signal_tags,
			function ( $paper_signal_tag ) use ( $paper_signal_hidden_tags ) {
				return ! in_array( strtolower( $paper_signal_tag->slug ), $paper_signal_hidden_tags, true )
					&& ! in_array( strtolower( $paper_signal_tag->name ), $paper_signal_hidden_tags, true );
			}
		)
	),
	0,
	24
);
$paper_signal_max_tag_count    = 0;

foreach ( $paper_signal_tags as $paper_signal_tag ) {
	$paper_signal_max_tag_count = max( $paper_signal_max_tag_count, (int) $paper_signal_tag->count );
}

$paper_signal_post_counts    = wp_count_posts( 'post' );
$paper_signal_post_total     = isset( $paper_signal_post_counts->publish ) ? (int) $paper_signal_post_counts->publish : 0;
$paper_signal_comment_counts = wp_count_comments();
$paper_signal_comment_total  = isset( $paper_signal_comment_counts->approved ) ? (int) $paper_signal_comment_counts->approved : 0;
$paper_signal_category_total = wp_count_terms(
	array(
		'taxonomy'   => 'category',
		'hide_empty' => true,
	)
);
$paper_signal_tag_total      = wp_count_terms(
	array(
		'taxonomy'   => 'post_tag',
		'hide_empty' => true,
	)
);
$paper_signal_category_total = is_wp_error( $paper_signal_category_total ) ? 0 : (int) $paper_signal_category_total;
$paper_signal_tag_total      = is_wp_error( $paper_signal_tag_total ) ? 0 : (int) $paper_signal_tag_total;
$paper_signal_total_views    = paper_signal_get_total_views();
$paper_signal_stats          = array(
	array(
		'icon'  => 'fas fa-hourglass-half',
		'label' => '建站天数',
		'value' => number_format_i18n( paper_signal_get_site_days() ),
		'unit'  => '天',
	),
	array(
		'icon'  => 'fas fa-newspaper',
		'label' => '文章总数',
		'value' => number_format_i18n( $paper_signal_post_total ),
		'unit'  => '篇',
	),
	array(
		'icon'  => 'fas fa-eye',
		'label' => '总访问量',
		'value' => $paper_signal_total_views ? number_format_i18n( $paper_signal_total_views ) : '统计中',
		'unit'  => $paper_signal_total_views ? '次' : '',
	),
	array(
		'icon'  => 'fas fa-comments',
		'label' => '评论互动',
		'value' => number_format_i18n( $paper_signal_comment_total ),
		'unit'  => '条',
	),
	array(
		'icon'  => 'fas fa-folder-open',
		'label' => '分类节点',
		'value' => number_format_i18n( $paper_signal_category_total ),
		'unit'  => '个',
	),
	array(
		'icon'  => 'fas fa-tags',
		'label' => '标签索引',
		'value' => number_format_i18n( $paper_signal_tag_total ),
		'unit'  => '枚',
	),
);
$paper_signal_stack_items    = array(
	array(
		'icon' => 'fab fa-wordpress',
		'name' => 'WordPress',
		'desc' => '内容核心',
	),
	array(
		'icon' => 'fas fa-server',
		'name' => 'Nginx',
		'desc' => '入口服务',
	),
	array(
		'icon' => 'fab fa-php',
		'name' => 'PHP 8.2',
		'desc' => '运行环境',
	),
	array(
		'icon' => 'fas fa-database',
		'name' => 'MySQL',
		'desc' => '数据存储',
	),
	array(
		'icon' => 'fab fa-linux',
		'name' => 'Linux',
		'desc' => '服务器系统',
	),
	array(
		'icon' => 'fas fa-layer-group',
		'name' => 'BaoTa',
		'desc' => '站点面板',
	),
);
$paper_signal_friend_slots   = array(
	array(
		'mark' => '01',
		'name' => '笔墨迹',
		'desc' => '博客圈子',
		'url'  => 'https://blogscn.fun/about.html',
		'icon' => get_template_directory_uri() . '/assets/external/blogscn-icon.png',
	),
	array(
		'mark' => '02',
		'name' => '好站网',
		'desc' => '发现好站、展示好站',
		'url'  => 'https://haozhan.wang',
		'icon' => get_template_directory_uri() . '/assets/external/haozhan-favicon.ico',
	),
	array(
		'mark' => '03',
		'name' => '博客录',
		'desc' => '博客收录展示平台',
		'url'  => 'https://boke.lu',
		'icon' => get_template_directory_uri() . '/assets/external/bokelu-logo.png',
	),
	array(
		'mark' => '04',
		'name' => '博客集',
		'desc' => '介绍中文独立博客',
		'url'  => 'https://bloginc.cn',
		'icon' => get_template_directory_uri() . '/assets/external/bloginc-logo.svg',
	),
	array(
		'mark' => '05',
		'name' => '友链席位',
		'desc' => '数字花园',
	),
	array(
		'mark' => '06',
		'name' => '友链席位',
		'desc' => '长期互访',
	),
);
$paper_signal_quick_links    = array(
	array(
		'icon' => 'fas fa-compass',
		'name' => '网址导航',
		'desc' => '常用入口集合',
		'url'  => 'https://nav.YOUR-DOMAIN.com/',
	),
	array(
		'icon' => 'fas fa-images',
		'name' => '专属图床',
		'desc' => '图片上传与分发',
		'url'  => 'https://img.YOUR-DOMAIN.com/',
	),
	array(
		'icon' => 'fas fa-chart-line',
		'name' => '探针监控',
		'desc' => '服务器状态面板',
		'url'  => 'https://ddmm.xyz/',
	),
	array(
		'icon' => 'fas fa-robot',
		'name' => 'API调用',
		'desc' => '模型网关管理',
		'url'  => 'https://ai.YOUR-DOMAIN.com/management.html',
	),
);
?>

<aside class="home-sidebar site-sidebar" aria-label="<?php esc_attr_e( 'Site sidebar', 'paper-signal' ); ?>">
	<section class="home-sidebar-card home-sidebar-card--notice">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-bullhorn"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">NOTICE</span>
				<h2 class="home-sidebar-card__title">网站公告板</h2>
			</div>
		</div>
		<p class="home-sidebar-card__text">最近博客文章基本都是用AI写的，因为自己本身表达能力不是很好，有时候AI能精准的把我想要说的话写出来，感觉以后可能也会是这样一个趋势，希望大家能够理解。</p>
		<span class="home-sidebar-card__date"><i class="fas fa-calendar-day" aria-hidden="true"></i><?php echo esc_html( $paper_signal_notice_date ); ?></span>
	</section>

	<section class="home-sidebar-card home-sidebar-card--quicklinks">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-bolt"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">QUICK ACCESS</span>
				<h2 class="home-sidebar-card__title">快捷链接</h2>
			</div>
		</div>
		<div class="home-sidebar-quicklinks">
			<?php foreach ( $paper_signal_quick_links as $paper_signal_quick_link ) : ?>
				<a class="home-sidebar-quicklink" href="<?php echo esc_url( $paper_signal_quick_link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
					<span class="home-sidebar-quicklink__icon" aria-hidden="true"><i class="<?php echo esc_attr( $paper_signal_quick_link['icon'] ); ?>"></i></span>
					<span class="home-sidebar-quicklink__body">
						<strong><?php echo esc_html( $paper_signal_quick_link['name'] ); ?></strong>
						<em><?php echo esc_html( $paper_signal_quick_link['desc'] ); ?></em>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="home-sidebar-monitor-panel">
			<a class="home-sidebar-monitor" href="https://YOUR-DOMAIN.com/" target="_blank" rel="noopener noreferrer">
				<span class="home-sidebar-monitor__ring" aria-hidden="true">
					<span></span>
				</span>
				<span class="home-sidebar-monitor__body">
					<strong>网站监控</strong>
					<em>9 个站点状态概览</em>
				</span>
				<span class="home-sidebar-monitor__count">9/9</span>
			</a>
			<div class="home-sidebar-monitor-dots" aria-label="网站监控状态概览" data-monitor-dots>
				<?php for ( $paper_signal_dot = 0; $paper_signal_dot < 9; $paper_signal_dot++ ) : ?>
					<span data-state="loading" title="同步中" data-site="同步中" aria-label="同步中"></span>
				<?php endfor; ?>
			</div>
		</div>
	</section>


	<section class="home-sidebar-card home-sidebar-card--categories">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-folder-tree"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">CATEGORY</span>
				<h2 class="home-sidebar-card__title">文章分类</h2>
			</div>
		</div>
		<?php if ( ! empty( $paper_signal_categories ) ) : ?>
			<div class="home-sidebar-list">
				<?php foreach ( $paper_signal_categories as $paper_signal_category ) : ?>
					<a class="home-sidebar-link" href="<?php echo esc_url( get_category_link( $paper_signal_category->term_id ) ); ?>">
						<span><?php echo esc_html( $paper_signal_category->name ); ?></span>
						<em><?php echo esc_html( number_format_i18n( $paper_signal_category->count ) ); ?></em>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="home-sidebar-card__text">暂无分类。</p>
		<?php endif; ?>
	</section>


	<section class="home-sidebar-card home-sidebar-card--comments">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-comment-dots"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">COMMENTS</span>
				<h2 class="home-sidebar-card__title">最新留言</h2>
			</div>
		</div>
		<?php if ( ! empty( $paper_signal_sidebar_comments ) ) : ?>
			<div class="home-sidebar-comments">
				<?php foreach ( $paper_signal_sidebar_comments as $paper_signal_comment ) : ?>
					<?php
					$paper_signal_comment_post         = get_post( $paper_signal_comment->comment_post_ID );
					$paper_signal_comment_is_guestbook = $paper_signal_guestbook_page && $paper_signal_comment_post && (int) $paper_signal_comment_post->ID === (int) $paper_signal_guestbook_page->ID;
					$paper_signal_comment_source       = $paper_signal_comment_is_guestbook ? '留言板' : ( $paper_signal_comment_post ? get_the_title( $paper_signal_comment_post ) : '文章评论' );
					$paper_signal_comment_author       = get_comment_author( $paper_signal_comment ) ? get_comment_author( $paper_signal_comment ) : '匿名';
					$paper_signal_comment_excerpt      = wp_trim_words( wp_strip_all_tags( $paper_signal_comment->comment_content ), 18, '...' );
					$paper_signal_comment_time         = human_time_diff( strtotime( $paper_signal_comment->comment_date_gmt ), current_time( 'timestamp', true ) ) . '前';
					?>
					<a class="home-sidebar-comment" href="<?php echo esc_url( get_comment_link( $paper_signal_comment ) ); ?>">
						<span class="home-sidebar-comment__avatar" aria-hidden="true"><i class="fas fa-user-pen"></i></span>
						<span class="home-sidebar-comment__body">
							<span class="home-sidebar-comment__meta">
								<strong><?php echo esc_html( $paper_signal_comment_author ); ?></strong>
								<em><?php echo esc_html( $paper_signal_comment_time ); ?></em>
							</span>
							<span class="home-sidebar-comment__excerpt"><?php echo esc_html( $paper_signal_comment_excerpt ); ?></span>
							<span class="home-sidebar-comment__source"><?php echo esc_html( $paper_signal_comment_source ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="home-sidebar-card__text">还没有新的留言。</p>
		<?php endif; ?>
		<a class="home-sidebar-comment-button" href="<?php echo esc_url( $paper_signal_guestbook_url ); ?>">
			<i class="fas fa-pen-nib" aria-hidden="true"></i>
			<span>我要留言</span>
		</a>
	</section>

	<section class="home-sidebar-card home-sidebar-card--x">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fab fa-x-twitter"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">X / TWITTER</span>
				<h2 class="home-sidebar-card__title">@YOUR_HANDLE</h2>
			</div>
		</div>
		<div class="home-sidebar-x">
			<?php if ( ! empty( $paper_signal_x_items ) ) : ?>
				<div class="home-sidebar-x__feed">
					<?php foreach ( $paper_signal_x_items as $paper_signal_x_item ) : ?>
						<?php
						$paper_signal_x_time = ! empty( $paper_signal_x_item['timestamp'] ) ? human_time_diff( (int) $paper_signal_x_item['timestamp'], current_time( 'timestamp', true ) ) . '前' : '刚刚更新';
						?>
						<a class="home-sidebar-x-post" href="<?php echo esc_url( $paper_signal_x_item['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<span class="home-sidebar-x-post__media" aria-hidden="true">
								<?php if ( ! empty( $paper_signal_x_item['image'] ) ) : ?>
									<img src="<?php echo esc_url( $paper_signal_x_item['image'] ); ?>" alt="" loading="lazy" decoding="async">
								<?php else : ?>
									<i class="fab fa-x-twitter"></i>
								<?php endif; ?>
							</span>
							<span class="home-sidebar-x-post__body">
								<span class="home-sidebar-x-post__meta">
									<strong>@YOUR_HANDLE</strong>
									<em><?php echo esc_html( $paper_signal_x_time ); ?></em>
								</span>
								<span class="home-sidebar-x-post__text"><?php echo esc_html( $paper_signal_x_item['text'] ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="home-sidebar-card__text">X 动态正在缓存中，稍后会自动刷新。</p>
			<?php endif; ?>
			<a class="home-sidebar-x__button" href="https://x.com/YOUR_HANDLE" target="_blank" rel="noopener noreferrer">
				<i class="fas fa-up-right-from-square" aria-hidden="true"></i>
				<span>打开 X 主页</span>
			</a>
		</div>
	</section>

	<section class="home-sidebar-card home-sidebar-card--years">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-clock-rotate-left"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">ARCHIVE</span>
				<h2 class="home-sidebar-card__title">年份归档</h2>
			</div>
		</div>
		<?php if ( ! empty( $paper_signal_year_archives ) ) : ?>
			<div class="home-sidebar-years">
				<?php foreach ( $paper_signal_year_archives as $paper_signal_year_archive ) : ?>
					<a class="home-sidebar-year" href="<?php echo esc_url( get_year_link( (int) $paper_signal_year_archive->archive_year ) ); ?>">
						<strong><?php echo esc_html( $paper_signal_year_archive->archive_year ); ?></strong>
						<span>(<?php echo esc_html( number_format_i18n( $paper_signal_year_archive->post_count ) ); ?>)</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="home-sidebar-card__text">暂无年份归档。</p>
		<?php endif; ?>
	</section>


	<section class="home-sidebar-card home-sidebar-card--stats">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-chart-simple"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">SITE DATA</span>
				<h2 class="home-sidebar-card__title">网站统计</h2>
			</div>
		</div>
		<div class="home-sidebar-stats">
			<?php foreach ( $paper_signal_stats as $paper_signal_stat ) : ?>
				<div class="home-sidebar-stat">
					<i class="<?php echo esc_attr( $paper_signal_stat['icon'] ); ?>" aria-hidden="true"></i>
					<span><?php echo esc_html( $paper_signal_stat['label'] ); ?></span>
					<strong><?php echo esc_html( $paper_signal_stat['value'] ); ?><?php if ( '' !== $paper_signal_stat['unit'] ) : ?><small><?php echo esc_html( $paper_signal_stat['unit'] ); ?></small><?php endif; ?></strong>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="home-sidebar-card home-sidebar-card--stack">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-code-branch"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">TECH STACK</span>
				<h2 class="home-sidebar-card__title">技术栈</h2>
			</div>
		</div>
		<div class="home-sidebar-tech">
			<?php foreach ( $paper_signal_stack_items as $paper_signal_stack_item ) : ?>
				<div class="home-sidebar-tech__item">
					<i class="<?php echo esc_attr( $paper_signal_stack_item['icon'] ); ?>" aria-hidden="true"></i>
					<strong><?php echo esc_html( $paper_signal_stack_item['name'] ); ?></strong>
					<span><?php echo esc_html( $paper_signal_stack_item['desc'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="home-sidebar-card home-sidebar-card--sponsor">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fab fa-ethereum"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">SPONSOR</span>
				<h2 class="home-sidebar-card__title">打赏 / 赞助</h2>
			</div>
		</div>
		<p class="home-sidebar-card__text">我有一个梦想：不劳而获，一夜暴富，混吃等死，躺赢人生。</p>
		<a class="home-sidebar-wallet" href="https://etherscan.io/address/0x99A4Ad85A4b2173B287199421F61A80Fad54d32d" target="_blank" rel="noopener noreferrer">
			<span>ETH Address</span>
			<strong>0x99A4Ad85A4b2173B287199421F61A80Fad54d32d</strong>
		</a>
	</section>

	<section class="home-sidebar-card home-sidebar-card--friends">
		<div class="home-sidebar-card__head">
			<span class="home-sidebar-card__icon" aria-hidden="true"><i class="fas fa-link"></i></span>
			<div>
				<span class="home-sidebar-card__kicker">FRIENDS</span>
				<h2 class="home-sidebar-card__title">友情链接</h2>
			</div>
		</div>
		<div class="home-sidebar-friends">
			<?php foreach ( $paper_signal_friend_slots as $paper_signal_friend_slot ) : ?>
				<?php
				$paper_signal_friend_url  = isset( $paper_signal_friend_slot['url'] ) ? $paper_signal_friend_slot['url'] : '';
				$paper_signal_friend_icon = isset( $paper_signal_friend_slot['icon'] ) ? $paper_signal_friend_slot['icon'] : '';
				?>
				<?php if ( ! empty( $paper_signal_friend_url ) ) : ?>
					<a class="home-sidebar-friend home-sidebar-friend--linked" href="<?php echo esc_url( $paper_signal_friend_url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php else : ?>
					<div class="home-sidebar-friend">
				<?php endif; ?>
					<?php if ( ! empty( $paper_signal_friend_icon ) ) : ?>
						<img class="home-sidebar-friend__icon" src="<?php echo esc_url( $paper_signal_friend_icon ); ?>" alt="<?php echo esc_attr( $paper_signal_friend_slot['name'] ); ?>">
					<?php else : ?>
						<span><?php echo esc_html( $paper_signal_friend_slot['mark'] ); ?></span>
					<?php endif; ?>
					<strong><?php echo esc_html( $paper_signal_friend_slot['name'] ); ?></strong>
					<em><?php echo esc_html( $paper_signal_friend_slot['desc'] ); ?></em>
				<?php if ( ! empty( $paper_signal_friend_url ) ) : ?>
					</a>
				<?php else : ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<a class="home-sidebar-friend-button" href="https://t.me/YOUR_TELEGRAM" target="_blank" rel="noopener noreferrer">
			<i class="fab fa-telegram" aria-hidden="true"></i>
			<span>申请友链</span>
		</a>
	</section>
</aside>