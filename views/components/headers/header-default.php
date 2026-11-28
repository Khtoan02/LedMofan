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
      --mofan-dark: #0A192F;
      --mofan-dark-deep: #060F1E;
      --mofan-cyan: #13B5EA;
      --mofan-cyan-light: #42D0F5;
      --mofan-cyan-dark: #0C8BA8;
      --mofan-green: #8DC63F;
      --mofan-green-soft: #F0F9E8;
      --mofan-surface: #F6F8F7;
      --mofan-ink: #0F1720;
      --mofan-muted: #64748B;
      --mofan-gradient-shell: #FFFFFF;
      --mofan-gradient-panel: linear-gradient(135deg, #0E294A 0%, #0A192F 100%);
      --mofan-gradient-line: linear-gradient(90deg, #13B5EA 0%, #8DC63F 100%);
    }

    /* Core Critical Header Styles */
    .site-header {
      position: fixed;
      top: 0;
      left: 0;
      z-index: 200;
      width: 100%;
    }
    .mofan-brand-shell {
      background: #FFFFFF !important;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    .mofan-accent-line {
      background: var(--mofan-gradient-line) !important;
    }
        /* Instant Desktop Hover for Dropdowns & Mega Menus (Zero-delay Fallback) */
    @media (min-width: 1024px) {
      .group\/navitem:hover > div[x-show],
      .group\/navitem:focus-within > div[x-show] {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
        transform: translate(-50%, 0) !important;
      }
      .group\/navitem:hover > div.mega-menu-wrapper,
      .group\/navitem:focus-within > div.mega-menu-wrapper {
        display: flex !important;
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
        transform: translate(-50%, 0) !important;
      }
      .group\/navitem:hover > [x-cloak],
      .group\/navitem:focus-within > [x-cloak] {
        display: block !important;
      }
      .group\/navitem:hover > div.mega-menu-wrapper[x-cloak],
      .group\/navitem:focus-within > div.mega-menu-wrapper[x-cloak] {
        display: flex !important;
      }
      /* Hover chevron indicator animation */
      .group\/navitem:hover > a svg:last-child {
        transform: rotate(180deg);
        color: #13B5EA !important;
      }
      .group\/navitem:hover > a span:last-child {
        width: 100% !important;
      }
    }

    .hdr-logo img, #hdr-logo-el img {
      height: 72px !important;
      max-height: 76px !important;
      width: auto !important;
      object-fit: contain;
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

    /* Prevent home-critical.css from applying transform: translate(-50%, -50%) which misaligns the drum stamp on homepage */
    .hdr-logo-ds {
      transform: none !important;
    }

    php-block {
      display: none !important;
    }

    /* Custom Scrollbar Mobile */
    .mobile-scroll::-webkit-scrollbar {
      width: 4px;
    }

    .mobile-scroll::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.2);
      border-radius: 99px;
    }
  </style>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <!-- Skip to Content Link (Accessibility - WCAG 2.2 AA) -->
  <a href="#primary" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[9999] focus:px-5 focus:py-3 focus:bg-[#13B5EA] focus:text-[#0A192F] focus:font-black focus:rounded-xl focus:shadow-2xl focus:outline-none focus:ring-4 focus:ring-white">
    <?php esc_html_e('Chuyển đến nội dung chính', 'ledmofan'); ?>
  </a>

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
  $logo = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : get_template_directory_uri() . '/assets/images/ledmofanlogo.avif';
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

  <!-- ═══════════════════════════════════════════════════════════
     SITE HEADER – LED Mofan Brand Navigation
     ═══════════════════════════════════════════════════════════ -->
  <header id="site-header" x-data="{ mobile: false, scrolled: false }" @scroll.window="scrolled = (window.scrollY > 80)"
    class="site-header fixed top-0 left-0 z-[200] w-full transition-transform duration-500 ease-out"
    :class="scrolled ? 'translate-y-[-1px] is-scrolled' : ''">

    <div class="mofan-desktop-navigation hidden lg:block">

      <!-- ══ Sắc nét Technical Accent Line ══ -->
      <div class="h-[3px] w-full relative z-20 mofan-accent-line"></div>

      <!-- ══ KHỐI NỀN TRẮNG HIỆN ĐẠI (WHITE HEADER WRAPPER) ══ -->
      <div class="w-full relative bg-white border-b border-slate-200/90 shadow-sm">

        <!-- ══ BREAKING NEWS TICKER (Top Header Bar) ══ -->
        <?php
        $ticker_posts_query = new WP_Query([
            'post_type'           => 'post',
            'posts_per_page'      => 6,
            'post_status'         => 'publish',
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
        ]);
        $ticker_items = [];
        if ($ticker_posts_query->have_posts()) {
            while ($ticker_posts_query->have_posts()) {
                $ticker_posts_query->the_post();
                $cats = get_the_category();
                $cat_name = !empty($cats) ? $cats[0]->name : __('Tin mới', 'ledmofan');
                $ticker_items[] = [
                    'title'     => get_the_title(),
                    'permalink' => get_permalink(),
                    'category'  => $cat_name,
                ];
            }
            wp_reset_postdata();
        }

        if (empty($ticker_items)) {
            $ticker_items = [
                ['title' => __('Lắp đặt màn hình LED P1.5 trong nhà cự ly nét cao cấp', 'ledmofan'), 'permalink' => ledmofan_managed_page_url('projects'), 'category' => __('Dự án', 'ledmofan')],
                ['title' => __('LED Mofan cung cấp giải pháp hiển thị và màn hình ghép chính hãng', 'ledmofan'), 'permalink' => ledmofan_managed_page_url('blog'), 'category' => __('Tin tức', 'ledmofan')],
                ['title' => __('Tuyển dụng Kỹ sư lắp đặt & vận hành màn hình LED chuyên nghiệp', 'ledmofan'), 'permalink' => ledmofan_managed_page_url('careers'), 'category' => __('Tuyển dụng', 'ledmofan')],
            ];
        }

        $display_ticker = $ticker_items;
        if (count($display_ticker) < 6) {
            $display_ticker = array_merge($display_ticker, $display_ticker);
            if (count($display_ticker) < 6) {
                $display_ticker = array_merge($display_ticker, $display_ticker);
            }
        }
        ?>
        <div class="w-full relative z-10 py-1.5 border-b border-slate-100 bg-slate-50" x-show="!scrolled"
          x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 max-h-10"
          x-transition:leave-end="opacity-0 max-h-0">
          <div
            class="max-w-[1440px] mx-auto px-4 lg:px-8 flex items-center justify-between gap-4 text-[11px] text-slate-600 font-medium">
            <div class="flex items-center gap-2 shrink-0 text-slate-500">
              <i class="ph-bold ph-calendar text-[11px]"></i>
              <span><?php echo date_i18n('l, d/m/Y'); ?></span>
            </div>
            <div class="flex-1 overflow-hidden relative flex items-center gap-3">
              <span
                class="bg-mofan-cyan/10 text-mofan-cyan px-2 py-0.5 rounded text-[8px] font-extrabold uppercase tracking-wider shrink-0 border border-mofan-cyan/25">Tin
                Mới</span>
              <div class="relative w-full overflow-hidden h-4">
                <div class="absolute whitespace-nowrap animate-marquee flex gap-12 text-slate-600">
                  <?php foreach ($display_ticker as $item): ?>
                    <a href="<?php echo esc_url($item['permalink']); ?>" class="hover:text-[#13B5EA] transition-colors inline-flex items-center gap-1.5">
                      <span>🔥 <strong class="text-slate-900 font-bold">[<?php echo esc_html($item['category']); ?>]</strong> <?php echo esc_html($item['title']); ?></span>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            <a href="tel:0931056111" aria-label="<?php esc_attr_e('Gọi hotline LED Mofan 0931.056.111', 'ledmofan'); ?>"
              class="shrink-0 text-mofan-cyan hover:text-mofan-green flex items-center gap-1.5 font-bold text-[10px] uppercase tracking-wider">
              <i class="ph-fill ph-phone-call text-[11px]" aria-hidden="true"></i> 0931.056.111
            </a>
          </div>
        </div>

        <!-- ── TOP BAR: Logo & Search ── -->
        <div id="hdr-top" class="w-full relative transition-all duration-300 ease-out py-3.5 lg:py-5"
          :class="scrolled ? 'lg:!py-0 lg:!h-0 lg:!opacity-0 lg:!pointer-events-none overflow-hidden !py-2' : 'py-3.5 lg:py-5'">

          <div
            class="max-w-[1440px] mx-auto px-4 lg:px-8 flex items-center justify-between gap-6 lg:gap-12 relative z-10">

            <!-- Logo -->
            <div class="hdr-logo" id="hdr-logo-el">
              <a href="<?php echo esc_url(home_url('/')); ?>" class="hdr-logo-link" aria-label="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>">
                <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" width="210" height="78" fetchpriority="high" class="h-[68px] sm:h-[74px] lg:h-[78px] w-auto object-contain" />
              </a>
            </div>

            <!-- SEARCH BAR (Sleek Glassmorphism) -->
            <div class="hidden md:block flex-1 max-w-2xl">
              <form method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search" aria-label="<?php esc_attr_e('Tìm kiếm trang web', 'ledmofan'); ?>" class="relative group">
                <label for="header-search-input" class="sr-only"><?php esc_html_e('Tìm sản phẩm, module LED, màn hình ghép, giải pháp...', 'ledmofan'); ?></label>
                <input type="search" id="header-search-input" name="s"
                  placeholder="<?php esc_attr_e('Tìm sản phẩm, module LED, màn hình ghép, giải pháp...', 'ledmofan'); ?>"
                  class="w-full rounded-full pl-13 pr-12 py-3.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none transition-all duration-300 bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-mofan-cyan focus:ring-2 focus:ring-mofan-cyan/20 shadow-inner"
                  style="background: #F8FAFC;" />
                <span
                  class="absolute left-4.5 top-1/2 -translate-y-1/2 text-slate-500 group-hover:text-mofan-cyan transition-colors pointer-events-none">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z" />
                  </svg>
                </span>
                <span
                  class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] text-slate-400 border border-slate-200 bg-white rounded px-1.5 py-0.5 font-sans pointer-events-none group-focus-within:hidden">⌘K</span>
              </form>
            </div>

            <!-- HOTLINES -->
            <div class="hidden lg:flex items-center gap-6 ml-auto text-slate-800 flex-shrink-0">
              <!-- Kỹ thuật -->
              <a href="tel:02866728779" class="flex items-center gap-3 group" aria-label="<?php esc_attr_e('Hotline Kỹ thuật & CSKH 0286.672.8779', 'ledmofan'); ?>">
                <div
                  class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300 bg-slate-50 border border-slate-200 group-hover:bg-mofan-cyan group-hover:border-mofan-cyan group-hover:scale-105 shadow-sm">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-600 group-hover:text-white"
                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                  </svg>
                </div>
                <div class="leading-tight">
                  <span class="block text-[9px] font-bold uppercase tracking-widest text-slate-500">Kỹ thuật & CSKH</span>
                  <span
                    class="block text-[15px] lg:text-[16px] font-black tracking-wide font-display text-slate-800 group-hover:text-mofan-green transition-colors">0286.672.8779</span>
                </div>
              </a>

              <div class="w-[1px] h-8 bg-slate-200"></div>

              <!-- Báo giá -->
              <a href="tel:0931056111" class="flex items-center gap-3 group" aria-label="<?php esc_attr_e('Hotline báo giá LED Mofan 0931.056.111', 'ledmofan'); ?>">
                <div
                  class="w-10 h-10 rounded-full flex items-center justify-center relative transition-all duration-300 bg-mofan-green/15 border border-mofan-green/40 group-hover:bg-mofan-green group-hover:border-mofan-green group-hover:scale-105 shadow-sm">
                  <span class="absolute inset-0 rounded-full animate-ping opacity-30 bg-mofan-green"></span>
                  <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 text-mofan-green relative z-10 group-hover:text-white" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.802-5.127-4.106-6.93-6.93l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25z" />
                  </svg>
                </div>
                <div class="leading-tight">
                  <span class="block text-[9px] font-bold uppercase tracking-widest text-mofan-green">Hotline báo giá</span>
                  <span
                    class="block text-[16px] lg:text-[17px] font-black tracking-wide text-slate-900 group-hover:text-mofan-green font-display transition-colors">0931.056.111</span>
                </div>
              </a>
            </div>

            <!-- Mobile Toggle (Hidden in favor of bottom navigation bar) -->
            <button @click="mobile = !mobile" class="hidden">
              <svg x-show="!mobile" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
              </svg>
              <svg x-show="mobile" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
              </svg>
            </button>

          </div>
        </div>

        <!-- ── NAV BAR: BẮT ĐẦU TỪ TRÁI, GAP CỐ ĐỊNH CHUẨN PIXEL-PERFECT ── -->
        <nav id="hdr-nav" class="hidden lg:block w-full transition-all duration-300 relative z-20 pt-1 pb-3"
          :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-md !py-0 border-b border-slate-200' : 'bg-white border-t border-slate-100 border-b border-slate-200/90 py-3 lg:py-3.5 shadow-sm'">

          <div class="max-w-[1440px] mx-auto px-4 lg:px-8 flex items-center justify-start w-full relative">

            <!-- Compact Logo (Sticky mode) -->
            <div
              class="flex-shrink-0 transition-all duration-500 ease-in-out relative w-0 opacity-0 mr-0 pointer-events-none overflow-hidden"
              :class="scrolled ? '!w-[115px] xl:!w-[125px] !opacity-100 !mr-5 lg:!mr-8 !pointer-events-auto' : 'w-0 opacity-0 mr-0 pointer-events-none'">
              <div class="hdr-logo-ds"></div>
              <a href="<?php echo esc_url(home_url('/')); ?>" :tabindex="scrolled ? 0 : -1" class="block relative z-10">
                <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" width="125" height="28" loading="lazy" class="h-7 w-auto object-contain rounded" />
              </a>
            </div>

            <!-- ── NAV LINKS CONTAINER (Dàn đều cân bằng 2 bên lề) ── -->
            <div class="flex flex-1 items-center justify-between w-full transition-all duration-300">

              <!-- TRANG CHỦ -->
              <a href="<?php echo esc_url(home_url('/')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                  stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <?php echo esc_html(ledmofan_header_menu_label('home')); ?>
                <span
                  class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-[#13B5EA] transition-all duration-300 group-hover:w-full"></span>
              </a>

              <!-- GIỚI THIỆU (DROPDOWN) -->
              <div class="relative group/navitem" x-data="ledmofanNavMenu('about')" @mouseenter="openMenu()"
                @mouseleave="scheduleClose()">
                <a href="<?php echo esc_url(ledmofan_header_menu_url('about')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                  class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                  <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                  </svg>
                  <?php echo esc_html(ledmofan_header_menu_label('about')); ?>
                  <svg class="w-3 h-3 text-slate-400 group-hover:text-mofan-cyan transition-transform"
                    :class="open ? 'rotate-180 text-[#13B5EA]' : 'group-hover:text-[#13B5EA]'" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                  <span
                    class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] bg-[#13B5EA] transition-all duration-300"
                    :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Dropdown Menu -->
                <div x-show="open" x-cloak @click.away="open = false"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                  class="absolute top-full left-1/2 -translate-x-1/2 translate-y-[15px] w-64 bg-white rounded-2xl shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] border border-slate-100/50 p-3 z-[150]">

                  <!-- Indicator arrow pointing up -->
                  <div
                    class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white rotate-45 border-l border-t border-slate-100/50">
                  </div>

                  <div class="relative z-10 flex flex-col space-y-1">
                    <a href="<?php echo esc_url($about_url); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-cyan-50 text-[#13B5EA] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Giới thiệu chung</div>
                    </a>

                    <a href="<?php echo esc_url(home_url('/cam-ket-chat-luong/')); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-cyan-50 text-mofan-cyan flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Cam kết chất lượng</div>
                    </a>

                    <a href="<?php echo esc_url(home_url('/tuyen-dung/')); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Tuyển dụng</div>
                    </a>

                    <a href="<?php echo esc_url(home_url('/su-kien/')); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-green-50 text-mofan-green flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Sự kiện</div>
                    </a>
                  </div>
                </div>
              </div>

              <!-- ── MÀN HÌNH LED (MEGA MENU TẠP CHÍ + ẢNH MỚI) ── -->
              <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('led')" @mouseenter="openMenu()"
                @mouseleave="scheduleClose()">
                <a href="<?php echo esc_url(ledmofan_header_menu_url('led')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                  class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                  <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125z" />
                  </svg>
                  <?php echo esc_html(ledmofan_header_menu_label('led')); ?>
                  <svg class="w-3 h-3 text-slate-400 group-hover:text-mofan-cyan transition-transform"
                    :class="open ? 'rotate-180 text-[#13B5EA]' : 'group-hover:text-[#13B5EA]'" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                  <span
                    class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] bg-[#13B5EA] transition-all duration-300"
                    :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Menu Nội Dung + Ảnh Dự Án Lớn -->
                <div x-show="open" x-cloak @click.away="open = false"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                  class="mega-menu-wrapper">
                  <?php get_template_part('views/components/headers/mega/led'); ?>
                </div>
              </div>

              <!-- ── MÀN HÌNH GHÉP (MINI MEGA MENU) ── -->
              <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('videowall')" @mouseenter="openMenu()"
                @mouseleave="scheduleClose()">
                <a href="<?php echo esc_url(ledmofan_header_menu_url('videowall')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                  class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                  <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 002.25-2.25V6a2.25 2.25 0 00-2.25-2.25H6A2.25 2.25 0 003.75 6v2.25A2.25 2.25 0 006 10.5zm0 9.75h2.25A2.25 2.25 0 0010.5 18v-2.25a2.25 2.25 0 00-2.25-2.25H6a2.25 2.25 0 00-2.25 2.25V18A2.25 2.25 0 006 20.25zm9.75-9.75H18a2.25 2.25 0 002.25-2.25V6A2.25 2.25 0 0018 3.75h-2.25A2.25 2.25 0 0013.5 6v2.25a2.25 2.25 0 002.25 2.25z" />
                  </svg>
                  <?php echo esc_html(ledmofan_header_menu_label('videowall')); ?>
                  <svg class="w-3 h-3 text-slate-400 group-hover:text-mofan-cyan transition-transform"
                    :class="open ? 'rotate-180 text-[#13B5EA]' : 'group-hover:text-[#13B5EA]'" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                  <span
                    class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] bg-[#13B5EA] transition-all duration-300"
                    :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Menu Nội Dung + Ảnh Dự Án Lớn -->
                <div x-show="open" x-cloak @click.away="open = false"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                  class="mega-menu-wrapper mega-sm">
                  <?php get_template_part('views/components/headers/mega/videowall'); ?>
                </div>
              </div>

              <!-- ── LED TRANG TRÍ TÒA NHÀ ── -->
              <?php if (ledmofan_header_menu_enabled('led_trang_tri')): ?>
              <a href="<?php echo esc_url(ledmofan_header_menu_url('led_trang_tri')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                  stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                </svg>
                <?php echo esc_html(ledmofan_header_menu_label('led_trang_tri')); ?>
                <span
                  class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-[#13B5EA] transition-all duration-300 group-hover:w-full"></span>
              </a>
              <?php endif; ?>

              <!-- ── GIẢI PHÁP (GRID LƯỚI HÌNH ẢNH CỰC ĐỈNH) ── -->
              <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('solutions')" @mouseenter="openMenu()"
                @mouseleave="scheduleClose()">
                <a href="<?php echo esc_url(ledmofan_header_menu_url('solutions')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                  class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                  <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.82 1.508-2.316a7.5 7.5 0 10-7.516 0c.85.496 1.508 1.333 1.508 2.316V18" />
                  </svg>
                  <?php echo esc_html(ledmofan_header_menu_label('solutions')); ?>
                  <svg class="w-3 h-3 text-slate-400 group-hover:text-mofan-cyan transition-transform"
                    :class="open ? 'rotate-180 text-[#13B5EA]' : 'group-hover:text-[#13B5EA]'" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                  <span
                    class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] bg-[#13B5EA] transition-all duration-300"
                    :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Menu Nội Dung + Ảnh Dự Án Lớn -->
                <div x-show="open" x-cloak @click.away="open = false"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                  class="mega-menu-wrapper">
                  <?php get_template_part('views/components/headers/mega/solutions'); ?>
                </div>
              </div>

              <!-- ── ÂM THANH (BỔ SUNG VISUAL CARD BÊN PHẢI) ── -->
              <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('audio')" @mouseenter="openMenu()"
                @mouseleave="scheduleClose()">
                <a href="<?php echo esc_url(ledmofan_header_menu_url('audio')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                  class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                  <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                  </svg>
                  <?php echo esc_html(ledmofan_header_menu_label('audio')); ?>
                  <svg class="w-3 h-3 text-slate-400 group-hover:text-mofan-cyan transition-transform"
                    :class="open ? 'rotate-180 text-[#13B5EA]' : 'group-hover:text-[#13B5EA]'" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                  <span
                    class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] bg-[#13B5EA] transition-all duration-300"
                    :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Menu Nội Dung + Ảnh Dự Án Lớn -->
                <div x-show="open" x-cloak @click.away="open = false"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                  class="mega-menu-wrapper">
                  <?php get_template_part('views/components/headers/mega/audio'); ?>
                </div>
              </div>

              <!-- ── DỰ ÁN (CHUYỂN THÀNH MỘT LIST & ẢNH ĐẠI DIỆN LỚN) ── -->
              <div class="navitem-relative group/navitem" x-data="ledmofanNavMenu('projects')" @mouseenter="openMenu()"
                @mouseleave="scheduleClose()">
                <a href="<?php echo esc_url(ledmofan_header_menu_url('projects')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                  class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                  <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                  </svg>
                  <?php echo esc_html(ledmofan_header_menu_label('projects')); ?>
                  <svg class="w-3 h-3 text-slate-400 group-hover:text-mofan-cyan transition-transform"
                    :class="open ? 'rotate-180 text-[#13B5EA]' : 'group-hover:text-[#13B5EA]'" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                  <span
                    class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] bg-[#13B5EA] transition-all duration-300"
                    :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Menu Nội Dung + Ảnh Dự Án Lớn -->
                <div x-show="open" x-cloak @click.away="open = false"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                  class="mega-menu-wrapper mega-md">
                  <?php get_template_part('views/components/headers/mega/projects'); ?>
                </div>
              </div>

              <!-- DỊCH VỤ -->
              <a href="<?php echo esc_url($services_url); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                  stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.827M11.42 15.17l2.492-3.396M11.42 15.17l-3.396 2.492m0-5.888l5.888-5.888a2.652 2.652 0 00-3.75-3.75l-5.888 5.888m7.5 7.5l-3.396 2.492m-5.888-5.888L2.25 17.25A2.652 2.652 0 006 21l5.827-5.877" />
                </svg>
                <?php echo esc_html(ledmofan_header_menu_label('services')); ?>
                <span
                  class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-[#13B5EA] transition-all duration-300 group-hover:w-full"></span>
              </a>

              <!-- ── TIN TỨC & BLOG (Dropdown Drop) ── -->
              <div class="inline-block group/navitem relative" x-data="ledmofanNavMenu('news')" @mouseenter="openMenu()"
                @mouseleave="scheduleClose()">
                <a href="<?php echo esc_url(ledmofan_header_menu_url('news')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                  class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                  <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                  </svg>
                  <?php echo esc_html(ledmofan_header_menu_label('news')); ?>
                  <svg class="w-3 h-3 text-slate-400 group-hover:text-mofan-cyan transition-transform"
                    :class="open ? 'rotate-180 text-[#13B5EA]' : 'group-hover:text-[#13B5EA]'" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                  <span
                    class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] bg-[#13B5EA] transition-all duration-300"
                    :class="open ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <div x-show="open" x-cloak @click.away="open = false"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
                  class="absolute top-full left-1/2 -translate-x-1/2 translate-y-[15px] w-64 bg-white rounded-2xl shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] border border-slate-100/50 p-3 z-[150]">

                  <!-- Indicator arrow pointing up -->
                  <div
                    class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white rotate-45 border-l border-t border-slate-100/50">
                  </div>

                  <div class="relative z-10 flex flex-col space-y-1">
                    <a href="<?php echo esc_url($led_url); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-cyan-50 text-[#13B5EA] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Blog về màn hình LED</div>
                    </a>

                    <a href="<?php echo esc_url($audio_url); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-cyan-50 text-mofan-cyan flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Blog về âm thanh</div>
                    </a>

                    <a href="<?php echo esc_url($tech_url); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Hướng dẫn kỹ thuật</div>
                    </a>

                    <a href="<?php echo esc_url($news_url); ?>"
                      class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/link">
                      <div
                        class="w-8 h-8 rounded-lg bg-green-50 text-mofan-green flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                        </svg>
                      </div>
                      <div
                        class="text-[13.5px] font-bold text-slate-700 group-hover/link:text-[#13B5EA] transition-colors whitespace-nowrap">
                        Tin Tức</div>
                    </a>
                  </div>
                </div>
              </div>



              <a href="<?php echo esc_url(ledmofan_header_menu_url('contact')); ?>" :class="scrolled ? 'py-4' : 'py-2'"
                class="group relative font-display font-medium text-slate-800 font-semibold flex items-center gap-1.5 transition-colors hover:text-[#13B5EA] whitespace-nowrap text-[15px] xl:text-[16px] tracking-tight font-bold">
                <svg class="w-4 h-4 text-slate-500 group-hover:text-mofan-cyan transition-colors shrink-0" fill="none"
                  stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                <?php echo esc_html(ledmofan_header_menu_label('contact')); ?>
                <span
                  class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-[#13B5EA] transition-all duration-300 group-hover:w-full"></span>
              </a>

            </div> <!-- KẾT THÚC CỤM MENU FLEXBOX -->
          </div>
        </nav>


      </div> <!-- End Monolithic Wrapper -->
    </div> <!-- End Desktop Header Wrapper -->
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
        class="mofan-mobile-bottom-bar fixed bottom-0 left-0 right-0 z-[210] bg-mofan-dark/95 backdrop-blur-md border-t border-white/10 shadow-[0_-5px_25px_rgba(0,0,0,0.4)]"
        style="padding-bottom: env(safe-area-inset-bottom);">
        <div class="flex justify-around items-center h-16 px-2">

          <!-- Tab 1: Trang chủ -->
          <a href="<?php echo esc_url(home_url('/')); ?>"
            class="flex items-center justify-center w-16 h-full transition-all duration-200"
            :class="activeDrawer === null && (window.location.pathname === '/' || window.location.pathname === '/index.php') ? 'text-mofan-cyan scale-105' : 'text-white/70 hover:text-white'">
            <i class="text-[26px]"
              :class="activeDrawer === null && (window.location.pathname === '/' || window.location.pathname === '/index.php') ? 'ph-fill ph-house' : 'ph-bold ph-house'"></i>
          </a>

          <!-- Tab 2: Sản phẩm -->
          <button aria-label="Sản phẩm" @click="activeDrawer = activeDrawer === 'products' ? null : 'products'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'products' ? 'text-mofan-cyan scale-105' : 'text-white/70 hover:text-white'">
            <i class="text-[26px]"
              :class="activeDrawer === 'products' ? 'ph-fill ph-package' : 'ph-bold ph-package'"></i>
          </button>

          <!-- Tab 3: Blog -->
          <button aria-label="Blog" @click="activeDrawer = activeDrawer === 'blog' ? null : 'blog'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'blog' ? 'text-mofan-cyan scale-105' : 'text-white/70 hover:text-white'">
            <i class="text-[26px]"
              :class="activeDrawer === 'blog' ? 'ph-fill ph-newspaper' : 'ph-bold ph-newspaper'"></i>
          </button>

          <!-- Tab 4: Info -->
          <button aria-label="Thông tin" @click="activeDrawer = activeDrawer === 'info' ? null : 'info'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'info' ? 'text-mofan-cyan scale-105' : 'text-white/70 hover:text-white'">
            <i class="text-[26px]" :class="activeDrawer === 'info' ? 'ph-fill ph-info' : 'ph-bold ph-info'"></i>
          </button>

          <!-- Tab 5: Menu -->
          <button aria-label="Menu" @click="activeDrawer = activeDrawer === 'menu' ? null : 'menu'"
            class="flex items-center justify-center w-16 h-full transition-all duration-200 outline-none"
            :class="activeDrawer === 'menu' ? 'text-mofan-cyan scale-105' : 'text-white/70 hover:text-white'">
            <i class="text-[26px]" :class="activeDrawer === 'menu' ? 'ph-fill ph-list' : 'ph-bold ph-list'"></i>
          </button>

        </div>
      </nav>

      <!-- Drawer 1: Sản phẩm -->
      <div x-show="activeDrawer === 'products'" x-cloak x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Danh Mục Sản Phẩm', 'ledmofan'); ?>"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[80vh] rounded-t-[2.5rem] mofan-brand-panel border-t border-white/20 text-white flex flex-col shadow-2xl pb-20 overflow-hidden">

        <!-- Ambient tech background glow -->
        <div class="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(circle_at_80%_80%,rgba(19,181,234,0.12),transparent_60%),radial-gradient(circle_at_20%_20%,rgba(141,198,63,0.08),transparent_60%)]"></div>

        <div class="w-12 h-1.5 bg-white/20 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-white/10 shrink-0 relative z-10">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-[#13B5EA] flex items-center gap-2">
            <i class="ph-fill ph-package text-lg" aria-hidden="true"></i> <?php esc_html_e('Danh Mục Sản Phẩm', 'ledmofan'); ?>
          </h3>
          <button @click="activeDrawer = null" aria-label="<?php esc_attr_e('Đóng danh mục sản phẩm', 'ledmofan'); ?>"
            class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
            <i class="ph-bold ph-x" aria-hidden="true"></i>
          </button>
        </div>
        <div class="overflow-y-auto px-6 py-4 space-y-4 mobile-scroll flex-1 text-left relative z-10">

          <!-- LED TRONG NHÀ -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-[#13B5EA]/90 mb-2 border-b border-white/5 pb-1">
              Màn Hình LED Trong Nhà</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="<?php echo esc_url(home_url('/man-hinh-led-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Tất
                cả trong nhà</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p0-9-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P0.9</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p1-25-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P1.25</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p1-53-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P1.53</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p1-8-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P1.8</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p2-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P2</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p2-5-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P2.5</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p3-trong-nha/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P3</a>
            </div>
          </div>

          <!-- LED NGOÀI TRỜI -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-[#13B5EA]/90 mb-2 border-b border-white/5 pb-1">
              Màn Hình LED Ngoài Trời</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="<?php echo esc_url(home_url('/man-hinh-led-ngoai-troi/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Tất
                cả ngoài trời</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p2-5-ngoai-troi/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P2.5</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p3-ngoai-troi/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P3</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p4-ngoai-troi/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P4</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p5-ngoai-troi/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P5</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-led-p10-ngoai-troi/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">LED
                P10</a>
            </div>
          </div>

          <!-- MÀN HÌNH GHÉP LCD -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-[#13B5EA]/90 mb-2 border-b border-white/5 pb-1">
              Màn Hình Ghép LCD</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="<?php echo esc_url(home_url('/man-hinh-ghep/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Tất
                cả màn ghép</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-ghep-boe/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Màn
                ghép BOE</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-ghep-orion/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Màn
                ghép Orion</a>
              <a href="<?php echo esc_url(home_url('/man-hinh-ghep-vestel/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Màn
                ghép Vestel</a>
            </div>
          </div>

          <!-- ÂM THANH & ÁNH SÁNG -->
          <div>
            <h4
              class="text-[12px] font-black uppercase tracking-wider text-[#13B5EA]/90 mb-2 border-b border-white/5 pb-1">
              Âm Thanh | Ánh Sáng</h4>
            <div class="grid grid-cols-2 gap-2">
              <a href="<?php echo esc_url(home_url('/am-thanh/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Tất
                cả âm thanh</a>
              <a href="<?php echo esc_url(home_url('/dbacoustic-loa/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Loa
                DBacoustic</a>
              <a href="<?php echo esc_url(home_url('/dbacoustic-amply/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Amply
                DBacoustic</a>
              <a href="<?php echo esc_url(home_url('/dbacoustic-micro/')); ?>"
                class="block p-3 bg-white/5 border border-white/10 rounded-xl text-center text-xs font-semibold hover:bg-white/10 hover:border-[#13B5EA] transition-all">Micro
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
        role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Tin Tức & Blog', 'ledmofan'); ?>"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[80vh] rounded-t-[2.5rem] mofan-brand-panel border-t border-white/20 text-white flex flex-col shadow-2xl pb-20 overflow-hidden">

        <!-- Ambient tech background glow -->
        <div class="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(circle_at_80%_80%,rgba(19,181,234,0.12),transparent_60%),radial-gradient(circle_at_20%_20%,rgba(141,198,63,0.08),transparent_60%)]"></div>

        <div class="w-12 h-1.5 bg-white/20 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-white/10 shrink-0 relative z-10">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-[#13B5EA] flex items-center gap-2">
            <i class="ph-fill ph-article text-lg" aria-hidden="true"></i> <?php esc_html_e('Tin Tức & Blog', 'ledmofan'); ?>
          </h3>
          <button @click="activeDrawer = null" aria-label="<?php esc_attr_e('Đóng tin tức', 'ledmofan'); ?>"
            class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
            <i class="ph-bold ph-x" aria-hidden="true"></i>
          </button>
        </div>
        <div class="overflow-y-auto px-6 py-5 space-y-3 mobile-scroll flex-1 text-left relative z-10">
          <a href="<?php echo esc_url($footer_news_url); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#13B5EA] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-[#13B5EA] flex items-center justify-center shrink-0">
              <i class="ph-bold ph-newspaper text-xl" aria-hidden="true"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Xem tất cả Tin Tức & Blog</p>
              <p class="text-xs text-white/50">Cập nhật xu hướng & dự án nổi bật</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors" aria-hidden="true"></i>
          </a>

          <a href="<?php echo esc_url(home_url('/blog-man-hinh-led/')); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#13B5EA] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-mofan-cyan/10 text-cyan-400 flex items-center justify-center shrink-0">
              <i class="ph-bold ph-monitor text-xl" aria-hidden="true"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Blog về màn hình LED</p>
              <p class="text-xs text-white/50">Kiến thức chuyên sâu về màn hình LED</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors" aria-hidden="true"></i>
          </a>

          <a href="<?php echo esc_url(home_url('/blog-am-thanh/')); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#13B5EA] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0">
              <i class="ph-bold ph-speaker-high text-xl" aria-hidden="true"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Blog về âm thanh</p>
              <p class="text-xs text-white/50">Tư vấn, đánh giá thiết bị âm thanh</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors" aria-hidden="true"></i>
          </a>

          <a href="<?php echo esc_url(home_url('/kien-thuc-ky-thuat/')); ?>"
            class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 hover:border-[#13B5EA] transition-all group">
            <div class="w-10 h-10 rounded-xl bg-green-500/10 text-green-400 flex items-center justify-center shrink-0">
              <i class="ph-bold ph-book-open text-xl" aria-hidden="true"></i>
            </div>
            <div class="flex-1 text-left">
              <p class="font-bold text-sm">Hướng dẫn kỹ thuật</p>
              <p class="text-xs text-white/50">Tài liệu, hướng dẫn vận hành kỹ thuật</p>
            </div>
            <i class="ph-bold ph-caret-right text-white/30 group-hover:text-white transition-colors" aria-hidden="true"></i>
          </a>
        </div>
      </div>

      <!-- Drawer 3: Info -->
      <div x-show="activeDrawer === 'info'" x-cloak x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Thông Tin Liên Hệ', 'ledmofan'); ?>"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[85vh] rounded-t-[2.5rem] mofan-brand-panel border-t border-white/20 text-white flex flex-col shadow-2xl pb-20 overflow-hidden">

        <!-- Ambient tech background glow -->
        <div class="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(circle_at_80%_80%,rgba(19,181,234,0.12),transparent_60%),radial-gradient(circle_at_20%_20%,rgba(141,198,63,0.08),transparent_60%)]"></div>

        <div class="w-12 h-1.5 bg-white/20 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-white/10 shrink-0 relative z-10">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-[#13B5EA] flex items-center gap-2">
            <i class="ph-fill ph-info text-lg" aria-hidden="true"></i> <?php esc_html_e('Thông Tin Liên Hệ', 'ledmofan'); ?>
          </h3>
          <button @click="activeDrawer = null" aria-label="<?php esc_attr_e('Đóng thông tin liên hệ', 'ledmofan'); ?>"
            class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
            <i class="ph-bold ph-x" aria-hidden="true"></i>
          </button>
        </div>
        <address class="overflow-y-auto px-6 py-5 space-y-6 mobile-scroll flex-1 text-left not-italic relative z-10">

          <!-- Company Branding & Socials -->
          <div class="flex flex-col items-center text-center space-y-4 pb-5 border-b border-white/10">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block" aria-label="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>">
              <img class="w-[180px] h-auto object-contain rounded shadow-sm"
                src="<?php echo esc_url($logo); ?>" width="180" height="66" loading="lazy"
                alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" />
            </a>
            <p class="text-xs text-white/70 leading-relaxed max-w-xs">
              <?php _e('Công ty CP Công Nghệ Mofan Việt Nam – Đơn vị tiên phong cung cấp giải pháp màn hình LED và thiết bị hiển thị công nghệ cao.', 'ledmofan'); ?>
            </p>
            <div class="flex gap-2">
              <!-- Facebook SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://www.facebook.com/ledmofan" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M9 8H7v3h2v9h3v-9h3l.5-3H12V6c0-.883.398-1.5 1.5-1.5H15V1h-2.5C9.945 1 9 2.557 9 4.833V8z" />
                </svg>
              </a>
              <!-- Twitter / X SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://x.com/MofanLed" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path
                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                </svg>
              </a>
              <!-- Youtube SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://www.youtube.com/@ledmofan" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path
                    d="M23.498 6.163a3.003 3.003 0 00-2.11-2.11C19.517 3.545 12 3.545 12 3.545s-7.517 0-9.388.508a3.003 3.003 0 00-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 002.11 2.11c1.871.508 9.388.508 9.388.508s7.517 0 9.388-.508a3.003 3.003 0 002.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                </svg>
              </a>
              <!-- Linkedin SVG -->
              <a class="w-9 h-9 rounded bg-white/10 border border-white/15 flex items-center justify-center text-slate-300 hover:bg-mofan-cyan hover:text-mofan-dark transition-all"
                href="https://www.linkedin.com/in/ledmofan/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path
                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                </svg>
              </a>
            </div>
          </div>

          <!-- Contacts Quick Grid -->
          <div class="grid grid-cols-2 gap-3">
            <a href="tel:0931056111" aria-label="<?php esc_attr_e('Gọi hotline báo giá 0931.056.111', 'ledmofan'); ?>"
              class="p-3 bg-white/5 border border-white/10 rounded-2xl flex flex-col items-center text-center">
              <i class="ph-fill ph-phone text-xl text-mofan-cyan mb-1" aria-hidden="true"></i>
              <span class="text-[10px] text-white/50 font-bold uppercase">Hotline Báo Giá</span>
              <span class="text-xs font-extrabold text-white">0931.056.111</span>
            </a>
            <a href="tel:02866728779" aria-label="<?php esc_attr_e('Gọi CSKH và kỹ thuật 0286.672.8779', 'ledmofan'); ?>"
              class="p-3 bg-white/5 border border-white/10 rounded-2xl flex flex-col items-center text-center">
              <i class="ph-fill ph-headset text-xl text-mofan-cyan mb-1" aria-hidden="true"></i>
              <span class="text-[10px] text-white/50 font-bold uppercase">CSKH & Kỹ Thuật</span>
              <span class="text-xs font-extrabold text-white">0286.672.8779</span>
            </a>
            <a href="mailto:contact@ledmofan.com" aria-label="<?php esc_attr_e('Gửi email tới contact@ledmofan.com', 'ledmofan'); ?>"
              class="p-3 bg-white/5 border border-white/10 rounded-2xl flex flex-col items-center text-center col-span-2">
              <i class="ph-fill ph-envelope text-xl text-mofan-cyan mb-1" aria-hidden="true"></i>
              <span class="text-[10px] text-white/50 font-bold uppercase">Email Liên Hệ</span>
              <span class="text-xs font-semibold text-white">contact@ledmofan.com</span>
            </a>
          </div>

          <!-- Trụ sở & Chi nhánh -->
          <div class="space-y-4">

            <div>
              <h4 class="text-xs font-black uppercase text-mofan-cyan tracking-wide mb-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span> TRỤ SỞ & VP MIỀN BẮC
              </h4>
              <p class="text-xs text-slate-300 pl-3 leading-relaxed mb-1.5"><strong>Trụ sở Hà Nội:</strong> Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì, Quận Nam Từ Liêm, TP. Hà Nội</p>
            </div>

            <div>
              <h4 class="text-xs font-black uppercase text-mofan-cyan tracking-wide mb-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span> CHI NHÁNH MIỀN NAM
              </h4>
              <p class="text-xs text-slate-300 pl-3 leading-relaxed">Số 3/20 Đường số 3, Khu phố 3, Phường Hiệp Bình Phước, TP. Thủ Đức, TP. HCM</p>
            </div>

            <div>
              <h4 class="text-xs font-black uppercase text-mofan-cyan tracking-wide mb-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span> CHI NHÁNH MIỀN TRUNG
              </h4>
              <p class="text-xs text-slate-300 pl-3 leading-relaxed">Số 88 Tây Sơn, P. Ngũ Hành Sơn, TP. Đà Nẵng</p>
            </div>

          </div>

          <div class="pt-4 border-t border-white/10 text-center flex flex-col gap-2.5">
            <a href="<?php echo esc_url($footer_contact_url); ?>"
               class="w-full py-2.5 bg-mofan-cyan hover:bg-[#259bb3] text-mofan-dark font-extrabold rounded-xl text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-md">
              <i class="ph-bold ph-envelope-simple text-sm" aria-hidden="true"></i> Trang Liên Hệ & Báo Giá
            </a>
            <span class="text-[11px] text-white/50">LED Mofan – Giải Pháp Màn Hình LED Chuyên Nghiệp</span>
          </div>

        </address>
      </div>

      <!-- Drawer 4: Menu -->
      <div x-show="activeDrawer === 'menu'" x-cloak x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Menu Điều Hướng', 'ledmofan'); ?>"
        class="fixed bottom-0 left-0 right-0 z-[200] max-h-[85vh] rounded-t-[2.5rem] mofan-brand-panel border-t border-white/20 text-white flex flex-col shadow-2xl pb-20 overflow-hidden">

        <!-- Ambient tech background glow -->
        <div class="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(circle_at_80%_80%,rgba(19,181,234,0.12),transparent_60%),radial-gradient(circle_at_20%_20%,rgba(141,198,63,0.08),transparent_60%)]"></div>

        <div class="w-12 h-1.5 bg-white/20 rounded-full mx-auto my-3 shrink-0 cursor-pointer relative z-10"
          @click="activeDrawer = null"></div>
        <div class="px-6 pb-4 flex items-center justify-between border-b border-white/10 shrink-0 relative z-10">
          <h3 class="text-base font-extrabold uppercase tracking-wider text-[#13B5EA] flex items-center gap-2">
            <i class="ph-fill ph-list text-lg" aria-hidden="true"></i> <?php esc_html_e('Menu Điều Hướng', 'ledmofan'); ?>
          </h3>
          <button @click="activeDrawer = null" aria-label="<?php esc_attr_e('Đóng menu điều hướng', 'ledmofan'); ?>"
            class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
            <i class="ph-bold ph-x" aria-hidden="true"></i>
          </button>
        </div>
        <div class="overflow-y-auto px-6 py-4 space-y-4 mobile-scroll flex-1 text-left relative z-10">

          <!-- Search Mobile -->
          <div class="pb-3 border-b border-white/10 mb-4">
            <form method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search" aria-label="<?php esc_attr_e('Tìm kiếm nhanh', 'ledmofan'); ?>" class="relative">
              <label for="mobile-search-input" class="sr-only"><?php esc_html_e('Tìm kiếm sản phẩm, dịch vụ...', 'ledmofan'); ?></label>
              <input type="search" id="mobile-search-input" name="s" placeholder="<?php esc_attr_e('Tìm kiếm sản phẩm, dịch vụ...', 'ledmofan'); ?>"
                class="w-full rounded-xl pl-10 pr-4 py-2.5 text-[13px] text-white placeholder-white/60 bg-white/5 border border-white/15 focus:outline-none focus:border-[#13B5EA] focus:bg-white/10 transition-all" />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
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
