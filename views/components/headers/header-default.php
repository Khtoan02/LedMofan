<?php
/**
 * LED Mofan — light glass header (2026 redesign).
 *
 * Menu content stays Admin-managed (Appearance > Header menu) through
 * ledmofan_header_menu_settings(); this view only decides presentation.
 */

defined('ABSPATH') || exit;

$header_menu_configs = ledmofan_header_menu_settings();
$theme_uri = get_template_directory_uri();
$font_dir = $theme_uri . '/assets/fonts/';

// The site_logo option is shared by every theme on this install, so use the brand file.
$logo = get_template_directory_uri() . '/assets/images/ledmofan-logo-480.webp';

$hotline = '0931.056.111';
$hotline_tel = 'tel:0931056111';
$zalo_url = 'https://zalo.me/0931056111';
$contact_url = ledmofan_managed_page_url('contact');

// Desktop shows a curated, short set; every enabled item stays in the mobile drawer.
$desktop_keys = [
    'about'     => __('Giới thiệu', 'ledmofan'),
    'led'       => __('Màn hình LED', 'ledmofan'),
    'videowall' => __('Màn hình ghép', 'ledmofan'),
    'led_trang_tri' => __('LED toà nhà', 'ledmofan'),
    'solutions' => __('Giải pháp', 'ledmofan'),
    'audio'     => __('Âm thanh', 'ledmofan'),
    'projects'  => __('Dự án', 'ledmofan'),
    'news'      => __('Tin tức', 'ledmofan'),
];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#F4F6F9">
  <script>document.documentElement.classList.add('ui-js');</script>
  <link rel="preload" href="<?php echo esc_url($font_dir . 'be-vietnam-pro-vietnamese-400-normal.woff2'); ?>" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo esc_url($font_dir . 'be-vietnam-pro-latin-400-normal.woff2'); ?>" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo esc_url($font_dir . 'be-vietnam-pro-vietnamese-600-normal.woff2'); ?>" as="font" type="font/woff2" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class('bg-ui-bg text-ui-body'); ?>>
<?php wp_body_open(); ?>

<a href="#primary" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[9999] focus:px-5 focus:py-3 focus:rounded-full focus:bg-ui-ink focus:text-white">
  <?php esc_html_e('Chuyển đến nội dung chính', 'ledmofan'); ?>
</a>

<header id="site-header" class="ui-header" data-ui-header>
  <div class="ui-container">
    <div class="ui-header-bar">

      <a href="<?php echo esc_url(home_url('/')); ?>" class="ui-header-logo" aria-label="<?php esc_attr_e('LED Mofan — Trang chủ', 'ledmofan'); ?>">
        <img src="<?php echo esc_url($logo); ?>" alt="LED Mofan" width="140" height="34" fetchpriority="high" decoding="async">
      </a>

      <nav class="ui-nav" aria-label="<?php esc_attr_e('Menu chính', 'ledmofan'); ?>">
        <?php foreach ($desktop_keys as $key => $short_label):
          $menu = $header_menu_configs[$key] ?? [];
          if (empty($menu) || empty($menu['enabled'])) continue;
          $kind = $menu['kind'] ?? 'link';
          $url = $menu['url'] ?? '#';

          if ($kind === 'link' || (empty($menu['items']) && empty($menu['columns']))): ?>
            <div class="ui-nav-item">
              <a class="ui-nav-link" href="<?php echo esc_url($url); ?>"><?php echo esc_html($short_label); ?></a>
            </div>
          <?php continue; endif;

          $is_mega = $kind === 'mega';
          ?>
          <div class="ui-nav-item <?php echo $is_mega ? 'ui-nav-item--mega' : ''; ?>"
               x-data="ledmofanNavMenu('<?php echo esc_attr($key); ?>')"
               :class="open && 'is-open'"
               @mouseenter="openMenu()" @mouseleave="scheduleClose()"
               @focusout="handleFocusOut($event)"
               @keydown.escape.prevent.stop="closeMenu(true)">
            <a class="ui-nav-link" href="<?php echo esc_url($url); ?>" x-ref="trigger"
               aria-haspopup="true" :aria-expanded="open.toString()"
               @keydown.arrow-down.prevent="focusFirst()">
              <?php echo esc_html($short_label); ?>
              <i class="ph ph-caret-down" aria-hidden="true"></i>
            </a>
            <div class="ui-nav-panel <?php echo $is_mega ? 'ui-nav-panel--mega' : ''; ?>" role="menu"
                 x-show="open" x-cloak
                 x-transition:enter="ui-panel-enter" x-transition:enter-start="ui-panel-from" x-transition:enter-end="ui-panel-to"
                 x-transition:leave="ui-panel-leave" x-transition:leave-start="ui-panel-to" x-transition:leave-end="ui-panel-from"
                 @mouseenter="openMenu()"
                 @keydown.arrow-down.prevent="focusItem(1)" @keydown.arrow-up.prevent="focusItem(-1)"
                 @keydown.home.prevent="focusBoundary('start')" @keydown.end.prevent="focusBoundary('end')">
              <?php
              if ($is_mega) {
                  ledmofan_render_mega_menu($menu);
              } else {
                  ledmofan_render_header_dropdown_items($menu['items'] ?? []);
              }
              ?>
            </div>
          </div>
        <?php endforeach; ?>
      </nav>

      <div class="ui-header-actions">
        <button type="button" class="ui-icon-btn" @click="$store.ui.openSearch()" x-data aria-label="<?php esc_attr_e('Tìm kiếm', 'ledmofan'); ?>">
          <i class="ph ph-magnifying-glass text-[20px]" aria-hidden="true"></i>
        </button>
        <a href="<?php echo esc_url($hotline_tel); ?>" class="ui-only-wide ui-link px-3 text-[14.5px]">
          <i class="ph ph-phone text-[18px] text-brand-600" aria-hidden="true"></i><?php echo esc_html($hotline); ?>
        </a>
        <a href="<?php echo esc_url($contact_url); ?>" class="ui-only-desktop ui-btn ui-btn--primary ui-btn--sm">
          <?php esc_html_e('Nhận báo giá', 'ledmofan'); ?>
        </a>
        <button type="button" class="ui-icon-btn ui-only-mobile" x-data @click="$store.ui.drawer = true" aria-label="<?php esc_attr_e('Mở menu', 'ledmofan'); ?>" aria-controls="ui-drawer">
          <i class="ph ph-list text-[22px]" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </div>
</header>

<!-- Search overlay -->
<div class="ui-search" x-data x-show="$store.ui.search" x-cloak
     x-transition:enter="ui-panel-enter" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="ui-panel-leave" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     @keydown.escape.window="$store.ui.search = false" @click.self="$store.ui.search = false"
     role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Tìm kiếm', 'ledmofan'); ?>">
  <div class="w-full grid justify-items-center gap-5" x-show="$store.ui.search"
       x-transition:enter="ui-panel-enter" x-transition:enter-start="ui-panel-from" x-transition:enter-end="ui-panel-to">
    <form class="ui-search-box" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
      <i class="ph ph-magnifying-glass text-[22px] text-ui-muted" aria-hidden="true"></i>
      <label for="ui-search-input" class="sr-only"><?php esc_html_e('Tìm sản phẩm, giải pháp', 'ledmofan'); ?></label>
      <input id="ui-search-input" type="search" name="s" x-ref="input" autocomplete="off"
             placeholder="<?php esc_attr_e('Tìm màn hình LED, màn hình ghép, giải pháp…', 'ledmofan'); ?>">
      <button type="submit" class="ui-btn ui-btn--primary ui-btn--sm"><?php esc_html_e('Tìm', 'ledmofan'); ?></button>
    </form>
    <div class="flex flex-wrap justify-center gap-2">
      <?php foreach (['LED P2.5 trong nhà', 'LED ngoài trời', 'LED film dán kính', 'LED studio', 'LED cong'] as $suggestion): ?>
        <a class="ui-chip hover:text-ui-ink" href="<?php echo esc_url(add_query_arg('s', $suggestion, home_url('/'))); ?>"><?php echo esc_html($suggestion); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Mobile drawer -->
<div id="ui-drawer" class="ui-drawer" x-data="{ activeAccordion: null }" x-show="$store.ui.drawer" x-cloak
     x-transition:enter="ui-panel-enter" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="ui-panel-leave" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     @keydown.escape.window="$store.ui.drawer = false"
     role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Menu', 'ledmofan'); ?>">
  <div class="flex items-center justify-between h-[76px] px-5 pt-3">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="ui-header-logo !pl-0">
      <img src="<?php echo esc_url($logo); ?>" alt="LED Mofan" width="140" height="34">
    </a>
    <button type="button" class="ui-icon-btn bg-white shadow-soft" @click="$store.ui.drawer = false" aria-label="<?php esc_attr_e('Đóng menu', 'ledmofan'); ?>">
      <i class="ph ph-x text-[20px]" aria-hidden="true"></i>
    </button>
  </div>

  <div class="flex-1 overflow-y-auto overscroll-contain px-5 pb-8">
    <button type="button" @click="$store.ui.drawer = false; $store.ui.openSearch()" class="w-full flex items-center gap-3 h-12 px-4 my-3 rounded-full bg-white text-ui-muted text-[15px] shadow-soft">
      <i class="ph ph-magnifying-glass text-[18px]" aria-hidden="true"></i><?php esc_html_e('Tìm kiếm sản phẩm…', 'ledmofan'); ?>
    </button>
    <nav aria-label="<?php esc_attr_e('Menu di động', 'ledmofan'); ?>">
      <?php
      foreach ($header_menu_configs as $key => $menu) {
          if ($key === 'home') continue;
          ledmofan_render_mobile_header_menu($menu, $key);
      }
      ?>
    </nav>
  </div>

  <div class="grid grid-cols-2 gap-3 p-5 pb-[calc(20px+env(safe-area-inset-bottom))] bg-ui-bg border-t border-ui-line">
    <a href="<?php echo esc_url($hotline_tel); ?>" class="ui-btn ui-btn--light"><i class="ph ph-phone" aria-hidden="true"></i><?php esc_html_e('Gọi ngay', 'ledmofan'); ?></a>
    <a href="<?php echo esc_url($contact_url); ?>" class="ui-btn ui-btn--primary"><?php esc_html_e('Nhận báo giá', 'ledmofan'); ?></a>
  </div>
</div>

<!-- Mobile quick bar -->
<nav class="ui-quickbar" x-data aria-label="<?php esc_attr_e('Thao tác nhanh', 'ledmofan'); ?>">
  <a href="<?php echo esc_url(home_url('/')); ?>"><i class="ph ph-house" aria-hidden="true"></i><?php esc_html_e('Trang chủ', 'ledmofan'); ?></a>
  <a href="<?php echo esc_url($header_menu_configs['led']['url'] ?? home_url('/man-hinh-led/')); ?>"><i class="ph ph-monitor" aria-hidden="true"></i><?php esc_html_e('Sản phẩm', 'ledmofan'); ?></a>
  <a href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener"><i class="ph ph-chat-circle-dots" aria-hidden="true"></i>Zalo</a>
  <a href="<?php echo esc_url($hotline_tel); ?>" class="is-primary"><i class="ph ph-phone" aria-hidden="true"></i><?php esc_html_e('Gọi', 'ledmofan'); ?></a>
</nav>
