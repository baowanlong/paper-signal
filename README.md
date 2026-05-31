# Paper Signal

<div align="center">

![WordPress](https://img.shields.io/badge/WordPress-6.x-blue?logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php)
![License](https://img.shields.io/badge/License-GPL--2.0-green)

**一款现代化的暗色 WordPress 博客主题，具有毛玻璃效果、星空动画背景和响应式设计。**

[在线预览](https://blog.gui.ge) · [安装使用](#安装) · [功能特性](#功能特性)

</div>

---

## 功能特性

- **星空动画背景** — 基于 Canvas 的闪烁星空，跟随鼠标交互
- **毛玻璃 UI** — 半透明卡片 + backdrop blur + 渐变光晕
- **深色/浅色模式** — 一键切换，自动检测系统偏好
- **响应式网格布局** — 文章卡片、侧边栏、精选内容自适应排列
- **个人介绍首屏** — 双栏头像卡片，支持标签、简介、时间轴
- **固定导航栏** — 顶部搜索、菜单、主题切换
- **友链面板** — 可配置的友情链接区域，支持图标
- **快捷链接** — 可自定义的快捷入口网格
- **Twitter/X 时间线** — 侧边栏推文展示（带缓存）
- **自动加载更多** — 文章列表无限滚动（最多 3 页，之后分页）
- **代码窗口样式** — 带窗口圆角的代码高亮块
- **本地化字体** — 抖音 Sans（中文）+ Inter Variable（英文）+ Font Awesome 图标，全部本地加载
- **SEO 友好** — 语义化 HTML5、Open Graph 支持、干净的永久链接结构
- **性能优化** — 字体本地化、懒加载、最少外部请求

## 安装

1. 下载或克隆本仓库：
   ```bash
   git clone https://github.com/baowanlong/paper-signal.git
   ```

2. 将 `paper-signal` 文件夹复制到 WordPress 主题目录：
   ```
   wp-content/themes/paper-signal/
   ```

3. 在 **WordPress 后台 → 外观 → 主题** 中启用

4. 在 **外观 → 自定义** 中配置主题

## 配置说明

### Logo 和品牌

替换 `assets/` 目录下的文件：
- `gui-ge-title-logo-header.png` — 顶部导航 Logo
- `gui-ge-title-logo.png` — 页脚 / Favicon Logo

或在 `functions.php` 中定义自定义 Logo：
```php
define( 'PAPER_SIGNAL_HOME_TITLE_IMAGE', 'https://your-domain.com/your-logo.png' );
```

### 社交链接

编辑 `functions.php`，更新社交链接数组：
```php
'social-link' => 'mailto://your-email@example.com',
```

### 友情链接

编辑 `inc/sidebar.php`，更新 `$paper_signal_friend_slots` 数组：
```php
$paper_signal_friend_slots = array(
    array(
        'mark' => '01',
        'name' => '博客名称',
        'desc' => '描述',
        'url'  => 'https://example.com',
        'icon' => get_template_directory_uri() . '/assets/external/icon.png',
    ),
    // 继续添加...
);
```

### 快捷链接

编辑 `inc/sidebar.php`，更新 `$paper_signal_quick_links` 数组。

### 导航菜单

在 **外观 → 菜单** 中创建菜单并分配到 "Header" 位置。

### 侧边栏组件

侧边栏支持以下区域：
- **公告板** — 通知卡片
- **随便看看** — 随机文章推荐
- **最新评论** — 最新评论展示

## 文件结构

```
paper-signal/
├── style.css              # 主样式表（CSS 变量、响应式）
├── functions.php          # 主题设置、样式/脚本加载、自定义函数
├── header.php             # 顶部导航、星空 Canvas
├── footer.php             # 页脚、社交链接、版权
├── index.php              # 首页模板
├── single.php             # 文章详情模板
├── archive.php            # 归档/分类模板
├── page.php               # 独立页面模板
├── 404.php                # 404 错误页
├── search.php             # 搜索结果模板
├── searchform.php         # 搜索表单
├── comments.php           # 评论模板
├── inc/
│   ├── intro.php          # 首屏个人介绍
│   ├── sidebar.php        # 侧边栏组件、友链、快捷链接
│   └── featured.php       # 精选文章区域
├── template-parts/
│   ├── content-card.php   # 文章卡片模板
│   └── content-featured.php # 精选卡片模板
├── assets/
│   ├── css/
│   │   └── code-window.css
│   ├── js/
│   │   └── theme.js       # 星空动画、交互逻辑
│   ├── fonts/
│   │   ├── InterVariable.woff2
│   │   └── douyin-sans/   # 中文字体文件
│   └── external/          # 外部图标占位
├── fonts/
│   ├── all.min.css        # Font Awesome 样式
│   └── fa-*.woff2         # Font Awesome 字体文件
└── screenshot.png         # 主题预览截图
```

## 自定义

### 颜色

编辑 `style.css` 中的 CSS 变量：
```css
:root {
    --ps-bg: #111c2c;
    --ps-bg-soft: #18283c;
    --ps-surface: rgba(30,45,66,0.92);
    --ps-text: #f0f6ff;
    --ps-text-soft: #c3d1e2;
    --ps-accent: #8d9cff;
    --ps-accent-strong: #bbc6ff;
    --ps-line: #3c5574;
}
```

### 星空动画

星空动画在 `assets/js/theme.js` 中，可调整：
- 星星数量和大小
- 动画速度
- 鼠标交互强度
- 颜色调板

### 字体

主题使用三种字体：
- **抖音 Sans** — 中文文本（本地化在 `assets/fonts/douyin-sans/`）
- **Inter Variable** — 英文文本（本地化在 `assets/fonts/`）
- **Font Awesome** — 图标（本地化在 `fonts/`）

如需更换中文字体，替换 douyin-sans 文件并更新 `douyin-sans.css`。

## 环境要求

- WordPress 6.0+
- PHP 8.0+
- 现代浏览器（Chrome、Firefox、Safari、Edge）

## 许可证

本主题基于 [GNU 通用公共许可证 v2.0](LICENSE) 开源。

## 致谢

- [Font Awesome](https://fontawesome.com/) — 图标
- [Inter](https://rsms.me/inter/) — 英文字体
- [抖音 Sans](https://www.douyin.com/) — 中文字体
- [开往](https://www.travellings.cn/) — 博客互助网络

## 参与贡献

欢迎提交 Issue 和 Pull Request！

1. Fork 本仓库
2. 创建功能分支（`git checkout -b feature/amazing-feature`）
3. 提交更改（`git commit -m '添加某个功能'`）
4. 推送到分支（`git push origin feature/amazing-feature`）
5. 发起 Pull Request

---

<div align="center">

**作者博客：[blog.gui.ge](https://blog.gui.ge)**

</div>
