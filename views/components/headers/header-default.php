<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style"
    href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap">
  <link
    href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap"
    rel="stylesheet" media="print" onload="this.media='all'">
  <noscript>
    <link
      href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap"
      rel="stylesheet">
  </noscript>

  <style>
    :root {
      --mofan-cyan: #2DAFC9;
      --mofan-cyan-light: #E6F7FA;
      --mofan-cyan-dark: #1B7C91;
      --mofan-green: #8CCA40;
      --mofan-green-soft: #F2F9EC;
      --mofan-green-dark: #70A630;
      --mofan-red: #C93345;
      --mofan-red-soft: #FDF2F4;
      --mofan-surface: #FFFFFF;
      --mofan-bg: #F8FAFC;
      --mofan-ink: #0F172A;
      --mofan-muted: #64748B;
      --mofan-dark: #0F172A;
      --mofan-dark-deep: #020617;
      --mofan-border: #E2E8F0;
      --mofan-gradient-shell: #FFFFFF;
      --mofan-gradient-panel: linear-gradient(135deg, #F0F9FF 0%, #FFFFFF 50%, #F0FDF4 100%);
      --mofan-gradient-line: linear-gradient(90deg, #2DAFC9 0%, #8CCA40 100%);
    }

    /* Core Critical Header Styles - Clean Light Mode */
    .site-header {
      position: fixed;
      top: 0;
      left: 0;
      z-index: 200;
      width: 100%;
      background: #FFFFFF !important;
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 4px 20px -5px rgba(15, 23, 42, 0.06);
    }
    .mofan-brand-shell {
      background: #FFFFFF !important;
    }
    .mofan-accent-line {
      background: var(--mofan-gradient-line) !important;
    }
    .hdr-logo img, #hdr-logo-el img {
      height: 42px !important;
      max-height: 44px !important;
      width: auto !important;
      object-fit: contain;
    }
    @media (min-width: 1280px) {
      .hdr-logo img, #hdr-logo-el img {
        height: 44px !important;
        max-height: 46px !important;
      }
    }
    @media (min-width: 1024px) {
      .group\/navitem:hover > .mega-menu-wrapper,
      .group\\/navitem:hover > .mofan-nav-dropdown {
        display: flex !important;
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
      }
    }
    @media (max-width: 1023px) {
      .mofan-desktop-navigation {
        display: none !important;
      }
    }
    @media (min-width: 1024px) {
      .mofan-mobile-navigation {
        display: none !important;
      }
    }

    [x-cloak] {
      display: none !important;
    }

    .hdr-logo-ds {
      display: none !important;
    }

    php-block {
      display: none !important;
    }

    /* Custom Scrollbar Mobile */
    .mobile-scroll::-webkit-scrollbar {
      width: 4px;
    }

    .mobile-scroll::-webkit-scrollbar-thumb {
      background: rgba(100, 116, 139, 0.25);
      border-radius: 99px;
    }
  </style>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <php-block class="hidden">
    <?php
    $header_menu_configs = ledmofan_header_menu_settings();
    $about_url = home_url('/gioi-thieu/');
    $services_url = home_url('/dich-vu/');
    $contact_url = home_url('/lien-he/');
    $news_url = home_url('/tin-tuc/');
    $posts_url = home_url('/bai-viet/');

    $about_page = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-about.php'));
    if (!empty($about_page))
      $about_url = get_permalink($about_page[0]->ID);

    $services_page = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-services.php'));
    if (!empty($services_page))
      $services_url = get_permalink($services_page[0]->ID);

    $contact_page = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-contact.php'));
    if (!empty($contact_page))
      $contact_url = get_permalink($contact_page[0]->ID);

    $custom_logo_id = get_theme_mod('custom_logo');
    $logo = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : get_template_directory_uri() . '/assets/images/logo-mofan.png';
    $showcase_led = get_template_directory_uri() . '/assets/images/showcase-led.webp';
    $showcase_audio = get_template_directory_uri() . '/assets/images/showcase-audio.webp';

    $led_cat = get_category_by_slug('blog-man-hinh-led');
    $led_url = $led_cat ? get_category_link($led_cat->term_id) : home_url('/blog-man-hinh-led/');

    $audio_cat = get_category_by_slug('blog-am-thanh');
    $audio_url = $audio_cat ? get_category_link($audio_cat->term_id) : home_url('/blog-am-thanh/');

    $tech_cat = get_category_by_slug('huong-dan-ky-thuat');
    $tech_url = $tech_cat ? get_category_link($tech_cat->term_id) : home_url('/kien-thuc-ky-thuat/');

    $news_cat = get_category_by_slug('tin-tuc');
    $news_url = $news_cat ? get_category_link($news_cat->term_id) : home_url('/tin-tuc/');

    $project_in_cat = get_category_by_slug('du-an-trong-nha');
    $project_in_url = $project_in_cat ? get_category_link($project_in_cat->term_id) : home_url('/du-an-trong-nha/');

    $project_out_cat = get_category_by_slug('du-an-ngoai-troi');
    $project_out_url = $project_out_cat ? get_category_link($project_out_cat->term_id) : home_url('/du-an-ngoai-troi/');

    $project_school_cat = get_category_by_slug('du-an-truong-hoc');
    $project_school_url = $project_school_cat ? get_category_link($project_school_cat->term_id) : home_url('/du-an-truong-hoc/');

    $project_videowall_cat = get_category_by_slug('du-an-man-hinh-ghep');
    $project_videowall_url = $project_videowall_cat ? get_category_link($project_videowall_cat->term_id) : home_url('/du-an-man-hinh-ghep/');

    $project_audio_cat = get_category_by_slug('du-an-am-thanh');
    $project_audio_url = $project_audio_cat ? get_category_link($project_audio_cat->term_id) : home_url('/du-an-am-thanh/');
    ?>
  </php-block>

  <!-- ═══════════════════════════════════════════════════════════
     SITE HEADER – LED Mofan Brand Navigation
     ═══════════════════════════════════════════════════════════ -->
  <header id="site-header" x-data="{ mobile: false, scrolled: false, searchOpen: false }" @scroll.window="scrolled = (window.scrollY > 30)"
    class="site-header fixed top-0 left-0 z-[200] w-full transition-all duration-300 ease-out bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs"
    :class="scrolled ? 'shadow-md bg-white/98' : 'bg-white/95'">

    <!-- ══ Technical Accent Line ══ -->
    <div class="h-[2.5px] w-full relative z-30 mofan-accent-line"></div>

    <!-- ══ SINGLE UNIFIED NAVBAR (DESKTOP) ══ -->
    <div class="mofan-desktop-navigation hidden lg:block w-full relative">
      <div class="max-w-[1560px] mx-auto px-4 lg:px-8 h-[74px] flex items-center justify-between gap-6 relative z-20">

        <!-- 1. LOGO -->
        <div class="hdr-logo shrink-0" id="hdr-logo-el">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="hdr-logo-link block py-1.5 focus:outline-none" aria-label="LED Mofan - Trang chủ">
            <img src="<?php echo esc_url($logo); ?>" alt="LED Mofan" class="h-[42px] xl:h-[44px] w-auto object-contain transition-transform duration-300 hover:scale-[1.02]" />
          </a>
        </div>

        <!-- 2. STREAMLINED MENU -->
        <nav class="flex items-center gap-1 xl:gap-2">

          <!-- ── MÀN HÌNH LED (MEGA MENU) ── -->
          <?php if (ledmofan_header_menu_enabled('led')): ?>
          <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('led')" @mouseenter="openMenu()" @mouseleave="scheduleClose()">
            <a href="<?php echo esc_url(ledmofan_header_menu_url('led')); ?>"
              class="group relative font-sans font-semibold text-slate-800 hover:text-mofan-cyan flex items-center gap-1.5 px-3.5 xl:px-4 py-6 transition-colors whitespace-nowrap text-[15px] xl:text-[15.5px]">
              <span><?php echo esc_html(ledmofan_header_menu_label('led')); ?></span>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-mofan-cyan transition-transform duration-200" :class="open ? 'rotate-180 text-mofan-cyan' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
              <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2.5px] bg-gradient-to-r from-mofan-cyan to-mofan-green transition-all duration-300" :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
            </a>
            <div x-show="open" x-cloak @click.away="open = false"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
              class="mega-menu-wrapper">
              <?php get_template_part('views/components/headers/mega/led'); ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- ── MÀN HÌNH GHÉP (MEGA MENU) ── -->
          <?php if (ledmofan_header_menu_enabled('videowall')): ?>
          <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('videowall')" @mouseenter="openMenu()" @mouseleave="scheduleClose()">
            <a href="<?php echo esc_url(ledmofan_header_menu_url('videowall')); ?>"
              class="group relative font-sans font-semibold text-slate-800 hover:text-mofan-cyan flex items-center gap-1.5 px-3.5 xl:px-4 py-6 transition-colors whitespace-nowrap text-[15px] xl:text-[15.5px]">
              <span><?php echo esc_html(ledmofan_header_menu_label('videowall')); ?></span>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-mofan-cyan transition-transform duration-200" :class="open ? 'rotate-180 text-mofan-cyan' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
              <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2.5px] bg-gradient-to-r from-mofan-cyan to-mofan-green transition-all duration-300" :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
            </a>
            <div x-show="open" x-cloak @click.away="open = false"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
              class="mega-menu-wrapper mega-sm">
              <?php get_template_part('views/components/headers/mega/videowall'); ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- ── LED TRANG TRÍ TÒA NHÀ (LINK) ── -->
          <?php if (ledmofan_header_menu_enabled('led_trang_tri')): ?>
          <a href="<?php echo esc_url(ledmofan_header_menu_url('led_trang_tri')); ?>"
            class="group relative font-sans font-semibold text-slate-800 hover:text-mofan-cyan flex items-center gap-1.5 px-3.5 xl:px-4 py-6 transition-colors whitespace-nowrap text-[15px] xl:text-[15.5px]">
            <span><?php echo esc_html(ledmofan_header_menu_label('led_trang_tri')); ?></span>
            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2.5px] bg-gradient-to-r from-mofan-cyan to-mofan-green transition-all duration-300 group-hover:w-full"></span>
          </a>
          <?php endif; ?>

          <!-- ── GIẢI PHÁP (MEGA MENU) ── -->
          <?php if (ledmofan_header_menu_enabled('solutions')): ?>
          <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('solutions')" @mouseenter="openMenu()" @mouseleave="scheduleClose()">
            <a href="<?php echo esc_url(ledmofan_header_menu_url('solutions')); ?>"
              class="group relative font-sans font-semibold text-slate-800 hover:text-mofan-cyan flex items-center gap-1.5 px-3.5 xl:px-4 py-6 transition-colors whitespace-nowrap text-[15px] xl:text-[15.5px]">
              <span><?php echo esc_html(ledmofan_header_menu_label('solutions')); ?></span>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-mofan-cyan transition-transform duration-200" :class="open ? 'rotate-180 text-mofan-cyan' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
              <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2.5px] bg-gradient-to-r from-mofan-cyan to-mofan-green transition-all duration-300" :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
            </a>
            <div x-show="open" x-cloak @click.away="open = false"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
              class="mega-menu-wrapper">
              <?php get_template_part('views/components/headers/mega/solutions'); ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- ── ÂM THANH (MEGA MENU) ── -->
          <?php if (ledmofan_header_menu_enabled('audio')): ?>
          <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('audio')" @mouseenter="openMenu()" @mouseleave="scheduleClose()">
            <a href="<?php echo esc_url(ledmofan_header_menu_url('audio')); ?>"
              class="group relative font-sans font-semibold text-slate-800 hover:text-mofan-cyan flex items-center gap-1.5 px-3.5 xl:px-4 py-6 transition-colors whitespace-nowrap text-[15px] xl:text-[15.5px]">
              <span><?php echo esc_html(ledmofan_header_menu_label('audio')); ?></span>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-mofan-cyan transition-transform duration-200" :class="open ? 'rotate-180 text-mofan-cyan' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
              <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2.5px] bg-gradient-to-r from-mofan-cyan to-mofan-green transition-all duration-300" :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
            </a>
            <div x-show="open" x-cloak @click.away="open = false"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
              class="mega-menu-wrapper">
              <?php get_template_part('views/components/headers/mega/audio'); ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- ── VỀ MOFAN LED (CONSOLIDATED DROPDOWN) ── -->
          <div class="relative group/navitem" x-data="ledmofanNavMenu('about')" @mouseenter="openMenu()" @mouseleave="scheduleClose()">
            <a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>"
              class="group relative font-sans font-semibold text-slate-800 hover:text-mofan-cyan flex items-center gap-1.5 px-3.5 xl:px-4 py-6 transition-colors whitespace-nowrap text-[15px] xl:text-[15.5px]">
              <span>Về Mofan LED</span>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-mofan-cyan transition-transform duration-200" :class="open ? 'rotate-180 text-mofan-cyan' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
              <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2.5px] bg-gradient-to-r from-mofan-cyan to-mofan-green transition-all duration-300" :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
            </a>

            <!-- Consolidated Dropdown Menu -->
            <div x-show="open" x-cloak @click.away="open = false"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
              class="mofan-nav-dropdown absolute top-full right-0 translate-y-[2px] w-[360px] bg-white rounded-2xl shadow-[0_20px_50px_-15px_rgba(15,23,42,0.18)] border border-slate-200/90 p-3.5 z-[150]">
              
              <div class="flex flex-col space-y-1">
                <!-- 1. Giới thiệu chung -->
                <a href="<?php echo esc_url(ledmofan_managed_page_url('about')); ?>" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                  <div class="w-9 h-9 rounded-lg bg-cyan-50 text-mofan-cyan flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                  </div>
                  <div>
                    <div class="text-[13.5px] font-bold text-slate-800 group-hover/item:text-mofan-cyan transition-colors">Giới thiệu chung</div>
                    <div class="text-[11px] text-slate-500">Năng lực &amp; lịch sử LED Mofan</div>
                  </div>
                </a>

                <!-- 2. Dịch vụ -->
                <a href="<?php echo esc_url(ledmofan_managed_page_url('services')); ?>" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                  <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.07a4.5 4.5 0 004.486-6.32l-3.27 3.27-2.83-2.83 3.27-3.27a4.5 4.5 0 00-6.32 4.486c.118.58.094 1.193-.07 1.743" /></svg>
                  </div>
                  <div>
                    <div class="text-[13.5px] font-bold text-slate-800 group-hover/item:text-mofan-cyan transition-colors">Dịch vụ chuyên nghiệp</div>
                    <div class="text-[11px] text-slate-500">Thi công, bảo trì, sửa chữa 24/7</div>
                  </div>
                </a>

                <!-- 3. Dự án đã thi công -->
                <a href="<?php echo esc_url(ledmofan_managed_page_url('projects')); ?>" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                  <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                  </div>
                  <div>
                    <div class="text-[13.5px] font-bold text-slate-800 group-hover/item:text-mofan-cyan transition-colors">Dự án đã thực hiện</div>
                    <div class="text-[11px] text-slate-500">Hàng ngàn công trình thực tế tiêu biểu</div>
                  </div>
                </a>

                <!-- 4. Tin tức & Blog -->
                <a href="<?php echo esc_url(home_url('/tin-tuc-su-kien/')); ?>" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                  <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" /></svg>
                  </div>
                  <div>
                    <div class="text-[13.5px] font-bold text-slate-800 group-hover/item:text-mofan-cyan transition-colors">Tin tức &amp; Blog</div>
                    <div class="text-[11px] text-slate-500">Kiến thức công nghệ &amp; sự kiện mới</div>
                  </div>
                </a>

                <!-- 5. Cam kết chất lượng -->
                <a href="<?php echo esc_url(home_url('/cam-ket-chat-luong/')); ?>" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                  <div class="w-9 h-9 rounded-lg bg-green-50 text-mofan-green flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                  </div>
                  <div>
                    <div class="text-[13.5px] font-bold text-slate-800 group-hover/item:text-mofan-cyan transition-colors">Cam kết chất lượng</div>
                    <div class="text-[11px] text-slate-500">CO/CQ chuẩn, bảo hành tới 36 tháng</div>
                  </div>
                </a>

                <!-- 6. Tuyển dụng -->
                <a href="<?php echo esc_url(ledmofan_managed_page_url('careers')); ?>" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                  <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                  </div>
                  <div>
                    <div class="text-[13.5px] font-bold text-slate-800 group-hover/item:text-mofan-cyan transition-colors">Tuyển dụng nhân tài</div>
                    <div class="text-[11px] text-slate-500">Cơ hội phát triển cùng LED Mofan</div>
                  </div>
                </a>

                <!-- 7. Liên hệ -->
                <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50/80 hover:bg-cyan-50 transition-colors group/item border border-slate-200/60 mt-1">
                  <div class="w-9 h-9 rounded-lg bg-mofan-cyan text-white flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.802-5.127-4.106-6.93-6.93l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                  </div>
                  <div>
                    <div class="text-[13.5px] font-bold text-slate-900 group-hover/item:text-mofan-cyan transition-colors">Liên hệ tư vấn</div>
                    <div class="text-[11px] text-slate-500">Hotline: 0931.056.111 (Hỗ trợ 24/7)</div>
                  </div>
                </a>
              </div>
            </div>
          </div>

        </nav>

        <!-- 3. ACTIONS: NÚT TÌM KIẾM + BUTTON BÁO GIÁ NGAY -->
        <div class="flex items-center gap-3 shrink-0">
          <!-- Nút tìm kiếm (kích hoạt Search Drawer) -->
          <button type="button" @click="searchOpen = !searchOpen"
                  class="w-10 h-10 rounded-full flex items-center justify-center text-slate-600 hover:text-mofan-cyan hover:bg-slate-100 transition-all border border-slate-200/80 shadow-xs cursor-pointer"
                  aria-label="Tìm kiếm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z" />
            </svg>
          </button>

          <!-- Button Báo giá ngay -->
          <a href="<?php echo esc_url(home_url('/lien-he/')); ?>"
             class="inline-flex items-center justify-center gap-2 px-5 xl:px-6 py-2.5 rounded-full bg-gradient-to-r from-mofan-cyan to-mofan-cyanDark hover:from-mofan-cyanDark hover:to-mofan-cyan text-white text-[13.5px] xl:text-[14px] font-bold tracking-wide shadow-md shadow-mofan-cyan/25 hover:shadow-mofan-cyan/40 hover:-translate-y-0.5 transition-all duration-200">
            <span>Báo giá ngay</span>
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>
        </div>

      </div>

      <!-- Quick Search Overlay Dropdown -->
      <div x-show="searchOpen" x-cloak @click.away="searchOpen = false"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="opacity-0 -translate-y-2"
           x-transition:enter-end="opacity-100 translate-y-0"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="opacity-100 translate-y-0"
           x-transition:leave-end="opacity-0 -translate-y-2"
           class="absolute top-full left-0 w-full bg-white/98 backdrop-blur-md border-b border-slate-200 shadow-xl py-4 px-4 z-[190]">
        <div class="max-w-2xl mx-auto">
          <form method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search" class="relative">
            <input type="search" name="s" autofocus
                   placeholder="Tìm sản phẩm, module LED, màn hình ghép, giải pháp..."
                   class="w-full rounded-full pl-12 pr-12 py-3 text-sm text-slate-800 placeholder-slate-400 bg-slate-50 border border-slate-200 focus:outline-none focus:border-mofan-cyan focus:bg-white focus:ring-2 focus:ring-mofan-cyan/20 transition-all shadow-inner" />
            <span class="absolute left-4.5 top-1/2 -translate-y-1/2 text-slate-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z" />
              </svg>
            </span>
            <button type="button" @click="searchOpen = false" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs px-2 py-1 bg-slate-200/60 rounded">ESC</button>
          </form>
        </div>
      </div>
    </div>

    <!-- ══ MOBILE HEADER (TOP BAR) ══ -->
    <div class="lg:hidden flex items-center justify-between px-4 h-16 bg-white relative z-20">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="block py-1" aria-label="LED Mofan">
        <img src="<?php echo esc_url($logo); ?>" alt="LED Mofan" class="h-9 w-auto object-contain" />
      </a>
      <div class="flex items-center gap-2">
        <a href="<?php echo esc_url(home_url('/lien-he/')); ?>" class="px-3.5 py-1.5 rounded-full bg-mofan-cyan text-white text-xs font-bold shadow-sm">
          Báo giá
        </a>
      </div>
    </div>
  </header>

  <?php
  // Define local variables for mobile bar
  $footer_about_url = home_url('/gioi-thieu/');
  $footer_services_url = home_url('/dich-vu/');
  $footer_contact_url = home_url('/lien-he/');
  $footer_news_url = home_url('/tin-tuc/');
  $footer_commitment_url = home_url('/cam-ket-chat-luong/');
  $footer_careers_url = home_url('/tuyen-dung/');

  $footer_about_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-about.php'));
  if (!empty($footer_about_pages))
    $footer_about_url = get_permalink($footer_about_pages[0]->ID);

  $footer_services_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-services.php'));
  if (!empty($footer_services_pages))
    $footer_services_url = get_permalink($footer_services_pages[0]->ID);

  $footer_contact_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-contact.php'));
  if (!empty($footer_contact_pages))
    $footer_contact_url = get_permalink($footer_contact_pages[0]->ID);

  $footer_commitment_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-commitment.php'));
  if (!empty($footer_commitment_pages))
    $footer_commitment_url = get_permalink($footer_commitment_pages[0]->ID);

  $footer_careers_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-careers.php'));
  if (!empty($footer_careers_pages))
    $footer_careers_url = get_permalink($footer_careers_pages[0]->ID);

  $footer_job_args = array(
    'post_type' => 'job',
    'posts_per_page' => 5,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
  );
  $footer_jobs = get_posts($footer_job_args);
  ?>
  <!-- Mobile Bottom Navigation & Drawers (lg:hidden) -->
  <div x-data="{ activeDrawer: null }" class="mofan-mobile-navigation lg:hidden">

      <!-- Backdrop Overlay -->
      <div x-show="activeDrawer" x-cloak @click="activeDrawer = null"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[190]">
      </div>

      <!-- Bottom Navigation Bar -->
      <nav aria-label="Mobile Navigation"
        class="mofan-mobile-bottom-bar fixed bottom-0 left-0 right-0 z-[210] bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-[0_-4px_25px_rgba(0,0,0,0.08)]"
        style="padding-bottom: env(safe-area-inset-bottom);">
        <div class="flex justify-around items-center h-16 px-2">

          <!-- Tab 1: Trang chủ -->
          <a href="<?php echo esc_url(home_url('/')); ?>"
            class="flex items-center justify-center w-16 h-full transition-all duration-200"
            :class="activeDrawer === null && (window.location.pathname === '/' || window.location.pathname === '/index.php') ? 'text-mofan-cyan scale-105' : 'text-slate-500 hover:text-mofan-cyan'">
            <i class="text-[26px]"
              :class="activeDrawer === null && (window.location.pathname === '/' || window.location.pathname === '/index.php') ? 'ph-fill ph-house' : 'ph-bold ph-house'"></i>
          </a>

          <!-- Tab 2: Sản phẩm -->
          <button aria-label="Sản phẩm" @click="activeDrawer = activeDrawer === 'products' ? null : 'products'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'products' ? 'text-mofan-cyan scale-105' : 'text-slate-500 hover:text-mofan-cyan'">
            <i class="text-[26px]"
              :class="activeDrawer === 'products' ? 'ph-fill ph-package' : 'ph-bold ph-package'"></i>
          </button>

          <!-- Tab 3: Blog -->
          <button aria-label="Blog" @click="activeDrawer = activeDrawer === 'blog' ? null : 'blog'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'blog' ? 'text-mofan-cyan scale-105' : 'text-slate-500 hover:text-mofan-cyan'">
            <i class="text-[26px]"
              :class="activeDrawer === 'blog' ? 'ph-fill ph-newspaper' : 'ph-bold ph-newspaper'"></i>
          </button>

          <!-- Tab 4: Info -->
          <button aria-label="Thông tin" @click="activeDrawer = activeDrawer === 'info' ? null : 'info'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'info' ? 'text-mofan-cyan scale-105' : 'text-slate-500 hover:text-mofan-cyan'">
            <i class="text-[26px]" :class="activeDrawer === 'info' ? 'ph-fill ph-info' : 'ph-bold ph-info'"></i>
          </button>

          <!-- Tab 5: Menu -->
          <button aria-label="Menu" @click="activeDrawer = activeDrawer === 'menu' ? null : 'menu'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'menu' ? 'text-mofan-cyan scale-105' : 'text-slate-500 hover:text-mofan-cyan'">
            <i class="text-[26px]" :class="activeDrawer === 'menu' ? 'ph-fill ph-list' : 'ph-bold ph-list'"></i>
          </button>

        </div>
      </nav>

      <!-- Drawer 1: Sản phẩm -->
      <div x-show="activeDrawer === 'products'" x-cloak x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[80vh] rounded-t-[2.5rem] bg-white border-t border-slate-200 text-slate-800 flex flex-col shadow-2xl pb-20 overflow-hidden">

        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-slate-200 shrink-0 relative z-10 bg-white">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-mofan-cyan flex items-center gap-2">
            <i class="ph-fill ph-package text-lg"></i> Danh Mục Sản Phẩm
          </h3>
          <button @click="activeDrawer = null"
            class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
            <i class="ph-bold ph-x"></i>
          </button>
        </div>
        <div class="overflow-y-auto px-6 py-4 space-y-4 mobile-scroll flex-1 text-left relative z-10">

          <!-- LED TRONG NHÀ -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-mofan-cyan/90 mb-2 border-b border-slate-200 pb-1 text-slate-800 font-bold">
              Màn Hình LED Trong Nhà</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="https://ledmofan.com/man-hinh-led-trong-nha/"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Tất
                cả trong nhà</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p0-9-trong-nha/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P0.9</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p1-25-trong-nha/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P1.25</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p1-53-trong-nha/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P1.53</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p1-8-trong-nha/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P1.8</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p2-trong-nha/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P2</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p2-5-trong-nha/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P2.5</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p3-trong-nha/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P3</a>
            </div>
          </div>

          <!-- LED NGOÀI TRỜI -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-mofan-cyan/90 mb-2 border-b border-slate-200 pb-1 text-slate-800 font-bold">
              Màn Hình LED Ngoài Trời</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="https://ledmofan.com/man-hinh-led-ngoai-troi/"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Tất
                cả ngoài trời</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p2-5-ngoai-troi/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P2.5</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p3-ngoai-troi/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P3</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p4-ngoai-troi/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P4</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p5-ngoai-troi/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P5</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p10-ngoai-troi/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">LED
                P10</a>
            </div>
          </div>

          <!-- MÀN HÌNH GHÉP LCD -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-mofan-cyan/90 mb-2 border-b border-slate-200 pb-1 text-slate-800 font-bold">
              Màn Hình Ghép LCD</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="https://ledmofan.com/man-hinh-ghep/"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Tất
                cả màn ghép</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-ghep-boe/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Màn
                ghép BOE</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-ghep-orion/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Màn
                ghép Orion</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-ghep-vestel/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Màn
                ghép Vestel</a>
            </div>
          </div>

          <!-- ÂM THANH & ÁNH SÁNG -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-mofan-cyan/90 mb-2 border-b border-slate-200 pb-1 text-slate-800 font-bold">
              Âm Thanh | Ánh Sáng</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="https://ledmofan.com/am-thanh/"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Tất
                cả âm thanh</a>
              <a href="<?php echo esc_url(home_url('/dbacoustic-loa/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Loa
                DBacoustic</a>
              <a href="<?php echo esc_url(home_url('/dbacoustic-amply/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Amply
                DBacoustic</a>
              <a href="<?php echo esc_url(home_url('/dbacoustic-micro/')); ?>"
                class="block p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs font-semibold text-slate-700 hover:bg-cyan-50 hover:border-mofan-cyan hover:text-mofan-cyan transition-all">Micro
                DBacoustic</a>
            </div>
          </div>

        </div>
      </div>

      <!-- Drawer 2: Blog -->
      <div x-show="activeDrawer === 'blog'" x-cloak x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[80vh] rounded-t-[2.5rem] bg-white border-t border-slate-200 text-slate-800 flex flex-col shadow-2xl pb-20 overflow-hidden">

        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-slate-200 shrink-0 relative z-10 bg-white">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-mofan-cyan flex items-center gap-2">
            <i class="ph-fill ph-article text-lg"></i> Tin Tức & Blog
          </h3>
          <button @click="activeDrawer = null"
            class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
            <i class="ph-bold ph-x"></i>
          </button>
        </div>
        <div class="overflow-y-auto px-6 py-5 space-y-3 mobile-scroll flex-1 text-left relative z-10">
          <a href="<?php echo esc_url($footer_news_url); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#fbbf24] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-mofan-cyan flex items-center justify-center shrink-0">
              <i class="ph-bold ph-newspaper text-xl"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Xem tất cả Tin Tức & Blog</p>
              <p class="text-xs text-slate-400 group-hover:text-mofan-cyan">Cập nhật xu hướng & dự án nổi bật</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors"></i>
          </a>

          <a href="<?php echo esc_url(home_url('/blog-man-hinh-led/')); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#fbbf24] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-mofan-cyan flex items-center justify-center shrink-0">
              <i class="ph-bold ph-monitor text-xl"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Blog về màn hình LED</p>
              <p class="text-xs text-slate-400 group-hover:text-mofan-cyan">Kiến thức chuyên sâu về màn hình LED</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors"></i>
          </a>

          <a href="<?php echo esc_url(home_url('/blog-am-thanh/')); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#fbbf24] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0">
              <i class="ph-bold ph-speaker-high text-xl"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Blog về âm thanh</p>
              <p class="text-xs text-slate-400 group-hover:text-mofan-cyan">Tư vấn, đánh giá thiết bị âm thanh</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors"></i>
          </a>

          <a href="<?php echo esc_url(home_url('/kien-thuc-ky-thuat/')); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#fbbf24] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-green-500/10 text-green-400 flex items-center justify-center shrink-0">
              <i class="ph-bold ph-book-open text-xl"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Hướng dẫn kỹ thuật</p>
              <p class="text-xs text-slate-400 group-hover:text-mofan-cyan">Tài liệu, hướng dẫn vận hành kỹ thuật</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors"></i>
          </a>
        </div>
      </div>

      <!-- Drawer 3: Info -->
      <div x-show="activeDrawer === 'info'" x-cloak x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[85vh] rounded-t-[2.5rem] bg-white border-t border-slate-200 text-slate-800 flex flex-col shadow-2xl pb-20 overflow-hidden">

        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-slate-200 shrink-0 relative z-10 bg-white">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-mofan-cyan flex items-center gap-2">
            <i class="ph-fill ph-info text-lg"></i> Thông Tin Liên Hệ
          </h3>
          <button @click="activeDrawer = null"
            class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
            <i class="ph-bold ph-x"></i>
          </button>
        </div>
        <address class="overflow-y-auto px-6 py-5 space-y-6 mobile-scroll flex-1 text-left not-italic relative z-10">

          <!-- Company Branding & Socials -->
          <div class="flex flex-col items-center text-center space-y-4 pb-5 border-b border-white/10">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block">
              <img class="w-[180px] h-auto object-contain rounded shadow-sm"
                src="<?php echo esc_url(home_url('/wp-content/uploads/2026/06/logo-mofan.png')); ?>"
                alt="LED Mofan Logo" />
            </a>
            <p class="text-xs text-white/70 leading-relaxed max-w-xs">
              <?php _e('Công ty CP Công Nghệ Mofan Việt Nam – Đơn vị tiên phong cung cấp giải pháp màn hình LED và thiết bị hiển thị công nghệ cao.', 'ledmofan'); ?>
            </p>
            <div class="flex gap-2">
              <!-- Facebook SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://www.facebook.com/ledmofan" target="_blank" rel="noopener" aria-label="Facebook">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                  <path d="M9 8H7v3h2v9h3v-9h3l.5-3H12V6c0-.883.398-1.5 1.5-1.5H15V1h-2.5C9.945 1 9 2.557 9 4.833V8z" />
                </svg>
              </a>
              <!-- Twitter / X SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://x.com/MofanLed" target="_blank" rel="noopener" aria-label="X (Twitter)">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                  <path
                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                </svg>
              </a>
              <!-- Youtube SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://www.youtube.com/@ledmofan" target="_blank" rel="noopener" aria-label="YouTube">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                  <path
                    d="M23.498 6.163a3.003 3.003 0 00-2.11-2.11C19.517 3.545 12 3.545 12 3.545s-7.517 0-9.388.508a3.003 3.003 0 00-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 002.11 2.11c1.871.508 9.388.508 9.388.508s7.517 0 9.388-.508a3.003 3.003 0 002.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                </svg>
              </a>
              <!-- Linkedin SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://www.linkedin.com/in/ledmofan/" target="_blank" rel="noopener" aria-label="LinkedIn">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                  <path
                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                </svg>
              </a>
            </div>
          </div>

          <!-- Contacts Quick Grid -->
          <div class="grid grid-cols-2 gap-3">
            <a href="tel:0931056111"
              class="p-3 bg-white/5 border border-white/10 rounded-2xl flex flex-col items-center text-center">
              <i class="ph-fill ph-phone text-xl text-mofan-cyan mb-1"></i>
              <span class="text-[10px] text-slate-400 group-hover:text-mofan-cyan font-bold uppercase">Hotline Báo Giá</span>
              <span class="text-xs font-extrabold text-white">0931.056.111</span>
            </a>
            <a href="tel:02866728779"
              class="p-3 bg-white/5 border border-white/10 rounded-2xl flex flex-col items-center text-center">
              <i class="ph-fill ph-headset text-xl text-mofan-cyan mb-1"></i>
              <span class="text-[10px] text-slate-400 group-hover:text-mofan-cyan font-bold uppercase">CSKH & Kỹ Thuật</span>
              <span class="text-xs font-extrabold text-white">0286.672.8779</span>
            </a>
            <a href="mailto:contact@ledmofan.com"
              class="p-3 bg-white/5 border border-white/10 rounded-2xl flex flex-col items-center text-center col-span-2">
              <i class="ph-fill ph-envelope text-xl text-mofan-cyan mb-1"></i>
              <span class="text-[10px] text-slate-400 group-hover:text-mofan-cyan font-bold uppercase">Email Liên Hệ</span>
              <span class="text-xs font-semibold text-white">contact@ledmofan.com</span>
            </a>
          </div>

          <!-- Trụ sở & Chi nhánh -->
          <div class="space-y-4">

            <div>
              <h4 class="text-xs font-black uppercase text-mofan-cyan tracking-wide mb-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span> TRỤ SỞ & VP MIỀN BẮC
              </h4>
              <p class="text-xs text-white/80 pl-3 leading-relaxed mb-1.5"><strong>Trụ sở Hà Nội:</strong> Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì, Quận Nam Từ Liêm, TP. Hà Nội</p>
            </div>

            <div>
              <h4 class="text-xs font-black uppercase text-mofan-cyan tracking-wide mb-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span> CHI NHÁNH MIỀN NAM
              </h4>
              <p class="text-xs text-white/80 pl-3 leading-relaxed">Số 3/20 Đường số 3, Khu phố 3, Phường Hiệp Bình Phước, TP. Thủ Đức, TP. HCM</p>
            </div>

            <div>
              <h4 class="text-xs font-black uppercase text-mofan-cyan tracking-wide mb-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span> CHI NHÁNH MIỀN TRUNG
              </h4>
              <p class="text-xs text-white/80 pl-3 leading-relaxed">Số 88 Tây Sơn, P. Ngũ Hành Sơn, TP. Đà Nẵng</p>
            </div>

          </div>

          <div class="pt-4 border-t border-white/10 text-center flex flex-col gap-2.5">
            <a href="<?php echo esc_url($footer_contact_url); ?>"
               class="w-full py-2.5 bg-mofan-cyan hover:bg-[#259bb3] text-mofan-dark font-extrabold rounded-xl text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-md">
              <i class="ph-bold ph-envelope-simple text-sm"></i> Trang Liên Hệ & Báo Giá
            </a>
            <span class="text-[11px] text-slate-400 group-hover:text-mofan-cyan">LED Mofan – Giải Pháp Màn Hình LED Chuyên Nghiệp</span>
          </div>

        </address>
      </div>

      <!-- Drawer 4: Menu -->
      <div x-show="activeDrawer === 'menu'" x-cloak x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[85vh] rounded-t-[2.5rem] bg-white border-t border-slate-200 text-slate-800 flex flex-col shadow-2xl pb-20 overflow-hidden">

        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-slate-200 shrink-0 relative z-10 bg-white">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-mofan-cyan flex items-center gap-2">
            <i class="ph-fill ph-list text-lg"></i> Menu Điều Hướng
          </h3>
          <button @click="activeDrawer = null"
            class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
            <i class="ph-bold ph-x"></i>
          </button>
        </div>
        <div class="overflow-y-auto px-6 py-4 space-y-4 mobile-scroll flex-1 text-left relative z-10">

          <!-- Search Mobile -->
          <div class="pb-3 border-b border-white/10 mb-4">
            <form method="get" action="<?php echo esc_url(home_url('/')); ?>" class="relative">
              <input type="search" name="s" placeholder="Tìm kiếm sản phẩm, dịch vụ..."
                class="w-full rounded-xl pl-10 pr-4 py-2.5 text-[13px] text-white placeholder-white/60 bg-white/5 border border-white/15 focus:outline-none focus:border-[#fbbf24] focus:bg-white/10 transition-all" />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-hover:text-mofan-cyan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z" />
                </svg>
              </span>
            </form>
          </div>

          <!-- Primary Pages List with Accordions (Single-Open Mode) -->
          <div class="space-y-1.5 text-left" x-data="{ activeAccordion: null }">
            <?php if (ledmofan_header_menu_enabled('home')): ?><a
                href="<?php echo esc_url(ledmofan_header_menu_url('home')); ?>"
                class="block px-3 py-2.5 text-sm font-bold text-white/90 hover:bg-white/5 rounded-xl transition-all"><?php echo esc_html(ledmofan_header_menu_label('home')); ?></a><?php endif; ?>
            <?php
            foreach (['about', 'led', 'videowall'] as $mobile_menu_key) {
              ledmofan_render_mobile_header_menu($header_menu_configs[$mobile_menu_key] ?? [], $mobile_menu_key);
            }
            ?>
            <?php if (ledmofan_header_menu_enabled('led_trang_tri')): ?><a
                href="<?php echo esc_url(ledmofan_header_menu_url('led_trang_tri')); ?>"
                class="block px-3 py-2.5 text-sm font-bold text-white/90 hover:bg-white/5 rounded-xl transition-all"><?php echo esc_html(ledmofan_header_menu_label('led_trang_tri')); ?></a><?php endif; ?>
            <?php
            foreach (['solutions', 'audio', 'projects'] as $mobile_menu_key) {
              ledmofan_render_mobile_header_menu($header_menu_configs[$mobile_menu_key] ?? [], $mobile_menu_key);
            }
            ?>
            <?php if (ledmofan_header_menu_enabled('services')): ?><a
                href="<?php echo esc_url(ledmofan_header_menu_url('services')); ?>"
                class="block px-3 py-2.5 text-sm font-bold text-white/90 hover:bg-white/5 rounded-xl transition-all"><?php echo esc_html(ledmofan_header_menu_label('services')); ?></a><?php endif; ?>
          </div>

        </div>
      </div>

    </div>
  </div>

  <!-- Drum pattern auto-center script -->
  <script>
    (function () {
      function positionDrum() {
        var logo = document.getElementById('hdr-logo-el');
        var drum = document.getElementById('hdr-drum-stamp');
        var overlay = drum && drum.parentElement;
        if (!logo || !drum || !overlay) return;
        var lr = logo.getBoundingClientRect();
        var or2 = overlay.getBoundingClientRect();
        var cx = (lr.left + lr.width / 2) - or2.left;
        var cy = (lr.top + lr.height / 2) - or2.top;
        var size = 580;
        drum.style.left = (cx - size / 2) + 'px';
        drum.style.top = (cy - size / 2) + 'px';
        drum.style.width = size + 'px';
        drum.style.height = size + 'px';
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', positionDrum);
      } else {
        positionDrum();
      }
      window.addEventListener('resize', positionDrum);
      window.addEventListener('scroll', positionDrum);
    })();
  </script>
