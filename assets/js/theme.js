document.addEventListener('DOMContentLoaded', function () {
	var root = document.documentElement;
	var themeToggle = document.querySelector('[data-theme-toggle]');
	var themeLabel = document.querySelector('[data-theme-label]');
	var navToggle = document.querySelector('[data-nav-toggle]');
	var nav = document.querySelector('.site-header__nav');
	var searchWrap = document.querySelector('[data-search]');
	var searchToggle = document.querySelector('[data-search-toggle]');

	function applyTheme(theme) {
		root.setAttribute('data-theme', theme);

		if (themeToggle) {
			themeToggle.hidden = true;
			themeToggle.setAttribute('aria-hidden', 'true');
			themeToggle.setAttribute('aria-pressed', theme === 'light' ? 'true' : 'false');
			themeToggle.setAttribute('title', theme === 'light' ? '切换到深色' : '切换到浅色');
		}

		if (themeLabel) {
			themeLabel.textContent = theme === 'light' ? '深色' : '浅色';
		}
	}

	function initStarfield() {
		var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		var canvas = document.getElementById('ps-starfield');
		if (!canvas) {
			canvas = document.createElement('canvas');
			canvas.id = 'ps-starfield';
			canvas.setAttribute('aria-hidden', 'true');
			document.body.insertBefore(canvas, document.body.firstChild);
		}

		var context = canvas.getContext('2d');
		if (!context) {
			return;
		}

		var width = 0;
		var height = 0;
		var ratio = 1;
		var stars = [];
		var meteors = [];
		var lastMeteor = 0;
		var lastTime = performance.now();
		var animationId = 0;
		var hidden = false;
		var frameInterval = reduceMotion ? 1000 / 30 : 1000 / 60;
		var lastDraw = 0;

		function random(min, max) {
			return min + Math.random() * (max - min);
		}

		function resize() {
			ratio = Math.min(window.devicePixelRatio || 1, window.innerWidth < 760 ? 1.25 : 1.5);
			width = window.innerWidth;
			height = window.innerHeight;
			canvas.width = Math.floor(width * ratio);
			canvas.height = Math.floor(height * ratio);
			canvas.style.width = width + 'px';
			canvas.style.height = height + 'px';
			context.setTransform(ratio, 0, 0, ratio, 0, 0);

			var count = Math.min(1180, Math.max(520, Math.floor((width * height) / 1350)));
			if (width < 760) {
				count = Math.min(460, Math.max(190, Math.floor((width * height) / 3200)));
			}
			stars = [];
			for (var i = 0; i < count; i++) {
				var near = Math.random() > 0.74;
				stars.push({
					x: Math.random() * width,
					y: Math.random() * height,
					size: near ? random(1.15, 2.5) : random(0.55, 1.45),
					speed: near ? random(24, 72) : random(10, 34),
					drift: near ? random(-12, 12) : random(-6, 6),
					alpha: near ? random(0.68, 1) : random(0.42, 0.9),
					pulse: random(0.012, 0.034),
					phase: Math.random() * Math.PI * 2,
					color: Math.random() > 0.78 ? '255, 229, 172' : (Math.random() > 0.5 ? '255, 255, 255' : '191, 219, 254')
				});
			}
		}

		function drawStar(star, time) {
			var twinkle = star.alpha + Math.sin(time * star.pulse + star.phase) * 0.38;
			var alpha = Math.max(0.22, Math.min(1, twinkle));
			var glow = star.size * 6.2;

			context.beginPath();
			context.fillStyle = 'rgba(' + star.color + ', ' + alpha + ')';
			context.shadowBlur = glow;
			context.shadowColor = 'rgba(' + star.color + ', ' + Math.min(0.85, alpha) + ')';
			context.arc(star.x, star.y, star.size, 0, Math.PI * 2);
			context.fill();
		}

		function spawnMeteor(now) {
			if (window.innerWidth < 760 || now - lastMeteor < random(5200, 9800) || meteors.length > 1) {
				return;
			}

			lastMeteor = now;
			meteors.push({
				x: random(width * 0.12, width * 0.92),
				y: random(-height * 0.12, height * 0.28),
				length: random(120, 240),
				speed: random(520, 760),
				alpha: random(0.55, 0.9)
			});
		}

		function drawMeteor(meteor, delta) {
			meteor.x -= meteor.speed * delta;
			meteor.y += meteor.speed * 0.42 * delta;

			var endX = meteor.x + meteor.length;
			var endY = meteor.y - meteor.length * 0.42;
			var gradient = context.createLinearGradient(meteor.x, meteor.y, endX, endY);
			gradient.addColorStop(0, 'rgba(255,255,255,0)');
			gradient.addColorStop(0.22, 'rgba(191,219,254,' + meteor.alpha * 0.24 + ')');
			gradient.addColorStop(1, 'rgba(255,255,255,' + meteor.alpha + ')');

			context.beginPath();
			context.strokeStyle = gradient;
			context.lineWidth = 2;
			context.shadowBlur = 16;
			context.shadowColor = 'rgba(191,219,254,0.85)';
			context.moveTo(meteor.x, meteor.y);
			context.lineTo(endX, endY);
			context.stroke();

			return meteor.x > -meteor.length && meteor.y < height + meteor.length;
		}

		function render(now) {
			if (hidden) {
				animationId = window.requestAnimationFrame(render);
				return;
			}

			if (now - lastDraw < frameInterval) {
				animationId = window.requestAnimationFrame(render);
				return;
			}

			var delta = Math.min(0.04, (now - lastTime) / 1000);
			lastTime = now;
			lastDraw = now;

			context.clearRect(0, 0, width, height);
			var background = context.createRadialGradient(width * 0.68, height * 0.12, 0, width * 0.68, height * 0.12, Math.max(width, height));
			background.addColorStop(0, '#071023');
			background.addColorStop(0.42, '#030814');
			background.addColorStop(1, '#02030a');
			context.fillStyle = background;
			context.fillRect(0, 0, width, height);

			context.save();
			for (var i = 0; i < stars.length; i++) {
				var star = stars[i];
				star.y += star.speed * delta;
				star.x += star.drift * delta;

				if (star.y > height + 8) {
					star.y = -8;
					star.x = Math.random() * width;
				}
				if (star.x < -8) {
					star.x = width + 8;
				} else if (star.x > width + 8) {
					star.x = -8;
				}

				drawStar(star, now);
			}
			context.restore();

			spawnMeteor(now);
			context.save();
			meteors = meteors.filter(function (meteor) {
				return drawMeteor(meteor, delta);
			});
			context.restore();

			animationId = window.requestAnimationFrame(render);
		}

		resize();
		window.addEventListener('resize', resize);
		document.addEventListener('visibilitychange', function () {
			hidden = document.hidden;
			lastTime = performance.now();
		});
		animationId = window.requestAnimationFrame(render);
	}

	function initSidebarMonitor() {
		var dotsWrap = document.querySelector('[data-monitor-dots]');
		var panel = dotsWrap ? dotsWrap.closest('.home-sidebar-monitor-panel') : null;
		if (!dotsWrap || !panel) {
			return;
		}

		var countEl = panel.querySelector('.home-sidebar-monitor__count');
		var descEl = panel.querySelector('.home-sidebar-monitor__body em');

		function renderLoading() {
			dotsWrap.innerHTML = '';
			dotsWrap.style.gridTemplateColumns = 'repeat(9, minmax(0, 1fr))';
			for (var i = 0; i < 9; i++) {
				var dot = document.createElement('span');
				dot.dataset.state = 'loading';
				dot.dataset.site = '同步中';
				dot.title = '同步中';
				dot.setAttribute('aria-label', '同步中');
				dotsWrap.appendChild(dot);
			}
			if (countEl) {
				countEl.textContent = '...';
			}
			if (descEl) {
				descEl.textContent = '正在同步监控状态';
			}
		}

		function renderSites(sites) {
			dotsWrap.innerHTML = '';
			dotsWrap.style.gridTemplateColumns = 'repeat(' + Math.max(sites.length, 1) + ', minmax(0, 1fr))';

			sites.forEach(function (site) {
				var name = site.name || '未命名站点';
				var healthy = !!site.healthy;
				var dot = document.createElement('span');
				dot.dataset.state = healthy ? 'up' : 'down';
				dot.dataset.site = name;
				dot.title = name + (healthy ? ' · 正常' : ' · 异常');
				dot.setAttribute('aria-label', dot.title);
				dotsWrap.appendChild(dot);
			});

			var healthyCount = sites.filter(function (site) {
				return !!site.healthy;
			}).length;

			if (countEl) {
				countEl.textContent = healthyCount + '/' + sites.length;
			}
			if (descEl) {
				descEl.textContent = sites.length + ' 个站点状态概览';
			}
		}

		function renderError() {
			dotsWrap.innerHTML = '';
			dotsWrap.style.gridTemplateColumns = 'repeat(1, minmax(0, 1fr))';
			var dot = document.createElement('span');
			dot.dataset.state = 'down';
			dot.dataset.site = '监控状态暂不可用';
			dot.title = '监控状态暂不可用';
			dot.setAttribute('aria-label', '监控状态暂不可用');
			dotsWrap.appendChild(dot);
			if (countEl) {
				countEl.textContent = '--';
			}
			if (descEl) {
				descEl.textContent = '监控状态暂不可用';
			}
		}

		function sync() {
			fetch('https://YOUR-DOMAIN.com/uptime-kuma-status.php', { cache: 'no-store' })
				.then(function (response) {
					if (!response.ok) {
						throw new Error('HTTP ' + response.status);
					}
					return response.json();
				})
				.then(function (payload) {
					if (!payload || !payload.ok || !Array.isArray(payload.sites)) {
						throw new Error('Invalid payload');
					}
					renderSites(payload.sites);
				})
				.catch(renderError);
		}

		renderLoading();
		sync();
		window.setInterval(sync, 60000);
	}

	function initCodeWindows() {
		var blocks = document.querySelectorAll('.entry-content pre');
		if (!blocks.length) {
			return;
		}

		function getLanguage(pre, code) {
			var className = ((code && code.className) || '') + ' ' + (pre.className || '');
			var match = className.match(/(?:language|lang)-([a-z0-9_#+.-]+)/i);
			var lang = match ? match[1] : (pre.getAttribute('data-language') || '');
			return lang ? lang.replace(/-/g, ' ').toUpperCase() : 'CODE';
		}

		function copyText(text) {
			if (navigator.clipboard && window.isSecureContext) {
				return navigator.clipboard.writeText(text);
			}

			return new Promise(function (resolve, reject) {
				var textarea = document.createElement('textarea');
				textarea.value = text;
				textarea.setAttribute('readonly', 'readonly');
				textarea.style.position = 'fixed';
				textarea.style.top = '-999px';
				textarea.style.left = '-999px';
				document.body.appendChild(textarea);
				textarea.select();

				try {
					if (document.execCommand('copy')) {
						resolve();
					} else {
						reject(new Error('Copy command failed'));
					}
				} catch (error) {
					reject(error);
				} finally {
					document.body.removeChild(textarea);
				}
			});
		}

		blocks.forEach(function (pre, index) {
			if (pre.closest('.ps-code-window')) {
				return;
			}

			var code = pre.querySelector('code');
			var wrapper = document.createElement('div');
			var toolbar = document.createElement('div');
			var dots = document.createElement('span');
			var title = document.createElement('span');
			var button = document.createElement('button');

			wrapper.className = 'ps-code-window';
			wrapper.dataset.language = getLanguage(pre, code);
			toolbar.className = 'ps-code-window__toolbar';
			dots.className = 'ps-code-window__dots';
			dots.setAttribute('aria-hidden', 'true');
			title.className = 'ps-code-window__title';
			title.textContent = wrapper.dataset.language;
			button.className = 'ps-code-window__copy';
			button.type = 'button';
			button.textContent = '复制';
			button.setAttribute('aria-label', '复制代码块 ' + (index + 1));

			for (var i = 0; i < 3; i++) {
				dots.appendChild(document.createElement('span'));
			}

			pre.parentNode.insertBefore(wrapper, pre);
			toolbar.appendChild(dots);
			toolbar.appendChild(title);
			toolbar.appendChild(button);
			wrapper.appendChild(toolbar);
			wrapper.appendChild(pre);
			pre.classList.add('ps-code-window__pre');

			button.addEventListener('click', function () {
				var text = code ? code.innerText : pre.innerText;
				copyText(text).then(function () {
					button.textContent = '已复制';
					button.classList.add('is-copied');
					window.setTimeout(function () {
						button.textContent = '复制';
						button.classList.remove('is-copied');
					}, 1800);
				}).catch(function () {
					button.textContent = '失败';
					window.setTimeout(function () {
						button.textContent = '复制';
					}, 1800);
				});
			});
		});
	}

	applyTheme('dark');
	try {
		localStorage.removeItem('paper-signal-theme');
		localStorage.removeItem('paper-signal-theme-default');
		localStorage.removeItem('paper-signal-theme-mode');
	} catch (error) {}
	initStarfield();
	initSidebarMonitor();
	initCodeWindows();

	if (navToggle && nav) {
		navToggle.addEventListener('click', function () {
			var isOpen = nav.classList.toggle('is-open');
			navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});
	}

	if (searchWrap && searchToggle) {
		searchToggle.addEventListener('click', function () {
			var isOpen = searchWrap.classList.toggle('is-open');
			searchToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});

		document.addEventListener('click', function (event) {
			if (!searchWrap.contains(event.target)) {
				searchWrap.classList.remove('is-open');
				searchToggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	if (themeToggle) {
		themeToggle.setAttribute('tabindex', '-1');
	}
});