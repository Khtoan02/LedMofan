<?php
/**
 * Controller-owned catalog archive view.
 *
 * This is not a WooCommerce core template override. Actual overrides live in
 * the theme-level woocommerce/ directory.
 *
 * WooCommerce Shop Archive View
 *
 * @var string $title
 * @var string $header_type
 * @var string $footer_type
 */

$this->renderHeader($header_type ?? 'default');

$navigation_categories = $navigation_categories ?? [];
$shop_description = $shop_description ?? '';
$featured_projects = $featured_projects ?? [];
?>

<main class="relative bg-[#FAFAFA] pt-28 md:pt-64 pb-20 min-h-[70vh] overflow-hidden">

  <!-- Ambient Light glows (Theme design system) -->
  <div
    class="absolute top-20 left-10 w-[400px] h-[400px] bg-mofan-cyan/5 rounded-full blur-[120px] pointer-events-none z-0">
  </div>
  <div
    class="absolute top-1/2 right-10 w-[500px] h-[500px] bg-amber-500/5 rounded-full blur-[140px] pointer-events-none z-0">
  </div>

  <div class="max-w-[1440px] mx-auto px-4 lg:px-8 relative z-10">

    <!-- Catalog Archive Hero Header (LED Mofan Technical Brand Panel) -->
    <div class="mofan-brand-panel relative rounded-3xl p-6 md:p-10 lg:p-12 mb-8 overflow-hidden shadow-2xl bg-mofan-dark border border-white/10 text-white">
      <!-- Technical Grid Overlay -->
      <div class="absolute inset-0 mofan-tech-grid opacity-25 pointer-events-none"></div>

      <!-- Cyan and Green Ambient Glows -->
      <div class="absolute -top-20 -right-10 w-80 h-80 bg-mofan-cyan rounded-full opacity-[0.12] blur-[80px] pointer-events-none"></div>
      <div class="absolute -bottom-20 -left-10 w-64 h-64 bg-mofan-green rounded-full opacity-[0.10] blur-[70px] pointer-events-none"></div>

      <!-- Top specular hairline -->
      <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-mofan-cyan to-transparent"></div>

      <!-- Content Container -->
      <div class="relative z-10 max-w-4xl">
        <!-- Breadcrumb -->
        <nav
          class="text-[11px] md:text-xs text-slate-300 mb-5 flex flex-wrap items-center gap-2 font-medium uppercase tracking-wider">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-mofan-cyan transition-colors">Trang chủ</a>
          <i class="ph ph-caret-right text-[10px] text-mofan-cyan"></i>
          <span class="text-white font-bold"><?php echo esc_html($title); ?></span>
        </nav>

        <!-- Header Badge & Icon -->
        <div class="flex flex-wrap items-center gap-3 mb-5">
          <div
            class="w-10 h-10 md:w-11 md:h-11 rounded-xl flex items-center justify-center bg-mofan-cyan/15 border border-mofan-cyan/30 text-mofan-cyan shadow-sm shrink-0">
            <i class="ph-bold ph-storefront text-lg md:text-xl text-mofan-cyan"></i>
          </div>
          <div
            class="flex items-center gap-2 border border-mofan-cyan/30 bg-mofan-cyan/10 backdrop-blur-md rounded-full px-4 py-1.5 shadow-sm">
            <i class="ph-fill ph-sparkle text-mofan-green text-sm"></i>
            <span class="text-mofan-cyan text-[11px] md:text-xs font-extrabold uppercase tracking-[0.18em]">Sản phẩm chính hãng LED Mofan</span>
          </div>
        </div>

        <!-- H1 Title -->
        <h1
          class="font-heading font-black text-3xl md:text-5xl lg:text-6xl uppercase tracking-wider text-white mb-4 drop-shadow-md">
          <?php echo esc_html($title); ?>
        </h1>

        <p class="text-xs md:text-sm lg:text-base text-slate-300 leading-relaxed font-normal max-w-3xl">
          Khám phá danh sách sản phẩm màn hình LED, cabin LED và giải pháp trình chiếu chất lượng cao chính hãng từ LED Mofan.
        </p>

        <!-- Hairline divider -->
        <div class="w-full h-px bg-white/10 my-5"></div>
      </div>
    </div>

    <!-- Category Navigation Slider -->
    <?php if (!empty($navigation_categories)): ?>
        <div class="mb-8">
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="ph-bold ph-squares-four text-[#13B5EA]"></i>
            <span>Danh mục nổi bật</span>
          </h3>
          <div class="flex items-center gap-3 overflow-x-auto pb-3 scrollbar-thin scrollbar-thumb-slate-200">
            <?php foreach ($navigation_categories as $category): ?>
                <a href="<?php echo esc_url($category['url']); ?>"
                  class="flex-shrink-0 flex items-center gap-3 px-4 py-2.5 rounded-2xl border bg-white text-slate-700 border-slate-100 hover:border-slate-300 hover:shadow-md transition-all duration-200 shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan">
                  <img src="<?php echo esc_url($category['image']); ?>" alt="<?php echo esc_attr($category['name']); ?>"
                    class="w-8 h-8 rounded-lg object-cover bg-slate-50" width="32" height="32" loading="lazy" decoding="async" />
                  <span class="text-xs md:text-sm font-bold tracking-tight"><?php echo esc_html($category['name']); ?></span>
                </a>
            <?php endforeach; ?>
          </div>
        </div>
    <?php endif; ?>

    <!-- SECTION 2: Grid Layout - Content (2/3) & Sticky Sidebar (1/3) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- Left Column: Product List & SEO Content (2/3 - 8 Cols) -->
      <div class="lg:col-span-8 space-y-10">

        <!-- WooCommerce Product Loop Container -->
        <div class="woocommerce-content-container text-slate-800 relative z-20">
          <?php
          if (woocommerce_product_loop()) {
            echo '<div class="flex flex-col sm:flex-row sm:items-center justify-end mb-6 pb-4 border-b border-slate-200/60 wc-shop-header-wrapper">';
            do_action('woocommerce_before_shop_loop');
            echo '</div><div class="clear-both"></div>';

            woocommerce_product_loop_start();

            if (wc_get_loop_prop('total')) {
              while (have_posts()) {
                the_post();
                do_action('woocommerce_shop_loop');
                wc_get_template_part('content', 'product');
              }
            }

            woocommerce_product_loop_end();
            do_action('woocommerce_after_shop_loop');
          } else {
            do_action('woocommerce_no_products_found');
          }
          ?>
        </div>

        <!-- SEO Category Description at the Bottom (TGDD Style) -->
        <?php if (!empty($shop_description)): ?>
            <div class="seo-content-block bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8 relative"
              style="overflow-anchor: none;" x-data="{ expanded: false, showButton: false }"
              x-init="showButton = $refs.content.scrollHeight > 280">
              <div x-ref="content" :class="expanded ? '' : 'max-h-[280px] overflow-hidden'"
                class="prose prose-slate prose-sm text-gray-600 text-sm leading-relaxed max-w-none transition-all duration-300 relative">
                <?php echo apply_filters('the_content', $shop_description); ?>

                <!-- Fade overlay when not expanded -->
                <div x-show="showButton && !expanded"
                  class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent pointer-events-none z-10">
                </div>
              </div>

              <!-- Single Smart Toggle Button -->
              <div x-show="showButton"
                :class="expanded ? 'sticky bottom-6 z-[120] mt-8 pb-4 w-fit mx-auto' : 'text-center mt-4 border-t border-gray-100 pt-4'"
                class="transition-all duration-300">
                <button type="button"
                  aria-label="Thu gọn hoặc xem thêm nội dung"
                  @click="if (expanded) { expanded = false; window.scrollTo({ top: $refs.content.getBoundingClientRect().top + window.scrollY - 180, behavior: 'smooth' }); } else { const currentScroll = window.scrollY; expanded = true; $nextTick(function() { window.scrollTo(0, currentScroll); }); }"
                  :class="expanded ? 'inline-flex items-center gap-2 bg-[#13B5EA] hover:bg-[#259bb3] text-white font-extrabold px-6 py-3 rounded-full shadow-2xl text-[10.5px] uppercase tracking-wider transition-all duration-300 hover:-translate-y-0.5' : 'inline-flex items-center gap-1 text-xs font-bold text-[#13B5EA] hover:text-mofan-cyan transition-colors uppercase tracking-wider'">
                  <span x-text="expanded ? 'Thu gọn nội dung' : 'Xem thêm chi tiết'"></span>
                  <i class="ph-bold" :class="expanded ? 'ph-caret-up' : 'ph-caret-down'" aria-hidden="true"></i>
                </button>
              </div>
            </div>
        <?php endif; ?>

      </div>

      <!-- Right Column: Sticky Sidebar Widgets (1/3 - 4 Cols) -->
      <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-[120px] lg:self-start">

        <!-- Widget 1: Main Categories Links List -->
        <?php if (!empty($navigation_categories)): ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
              <h3 class="text-sm font-bold text-gray-900 pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
                <i class="ph-bold ph-tree-structure text-[#13B5EA]"></i>
                <span>Danh mục sản phẩm</span>
              </h3>
              <div class="flex flex-col gap-2">
                <?php foreach ($navigation_categories as $category): ?>
                    <a href="<?php echo esc_url($category['url']); ?>"
                      class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold border bg-white text-slate-700 border-slate-100 hover:border-slate-300 hover:bg-slate-50 transition-all duration-200">
                      <span><?php echo esc_html($category['name']); ?></span>
                      <i class="ph-bold ph-caret-right text-[10px]"></i>
                    </a>
                <?php endforeach; ?>
              </div>
            </div>
        <?php endif; ?>

        <!-- Widget 2: Hotline & Support commitments (Mofanled privileges - Premium Light Style) -->
        <div
          class="bg-gradient-to-br from-white to-cyan-50/20 border border-gray-100 rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.04)] relative overflow-hidden group">
          <div
            class="absolute right-0 bottom-0 translate-x-4 translate-y-4 opacity-[0.03] pointer-events-none transition-transform group-hover:scale-110 duration-500">
            <i class="ph-fill ph-shield-check text-[120px] text-mofan-cyan"></i>
          </div>

          <h3
            class="text-sm font-extrabold pb-3 border-b border-gray-100 mb-4 flex items-center gap-2.5 text-gray-900 uppercase tracking-wide">
            <div
              class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#13B5EA] to-cyan-600 flex items-center justify-center text-white shadow-md shadow-cyan-200">
              <i class="ph-bold ph-crown text-xs" aria-hidden="true"></i>
            </div>
            <span>Đặc quyền tại LED Mofan</span>
          </h3>
          <ul class="space-y-4 text-xs text-gray-600 font-medium relative z-10">
            <li class="flex items-start gap-3">
              <div
                class="mt-0.5 w-6 h-6 rounded-md bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0">
                <i class="ph-bold ph-shield-check text-sm" aria-hidden="true"></i>
              </div>
              <div>
                <span class="font-bold text-gray-900 block mb-0.5">Cam kết chính hãng</span>
                <span class="text-[11px] leading-relaxed text-gray-500">Màn hình LED nhập khẩu chính ngạch CO, CQ đầy
                  đủ.</span>
              </div>
            </li>
            <li class="flex items-start gap-3">
              <div class="mt-0.5 w-6 h-6 rounded-md bg-cyan-50 text-mofan-cyan flex items-center justify-center shrink-0">
                <i class="ph-bold ph-wrench text-sm" aria-hidden="true"></i>
              </div>
              <div>
                <span class="font-bold text-gray-900 block mb-0.5">Bảo hành 24-36 tháng</span>
                <span class="text-[11px] leading-relaxed text-gray-500">Bảo trì trọn đời, hỗ trợ kỹ thuật tận nơi
                  24/7.</span>
              </div>
            </li>
            <li class="flex items-start gap-3">
              <div class="mt-0.5 w-6 h-6 rounded-md bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
                <i class="ph-bold ph-truck text-sm" aria-hidden="true"></i>
              </div>
              <div>
                <span class="font-bold text-gray-900 block mb-0.5">Thi công nhanh chóng</span>
                <span class="text-[11px] leading-relaxed text-gray-500">Giao hàng toàn quốc, lắp đặt chuyên nghiệp toàn
                  diện.</span>
              </div>
            </li>
          </ul>
          <div
            class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between relative z-10 bg-gray-50/50 -mx-5 -mb-5 p-5 rounded-b-2xl">
            <div>
              <span class="text-[10px] text-gray-500 block uppercase font-bold tracking-wider mb-0.5">Tổng đài
                24/7</span>
              <a href="tel:0931056111"
                class="text-sm font-extrabold text-mofan-cyan hover:text-mofan-dark transition-colors">0931.056.111</a>
            </div>
            <a href="tel:0931056111"
              aria-label="Gọi hotline LED Mofan 0931.056.111"
              class="w-10 h-10 rounded-xl bg-mofan-cyan flex items-center justify-center text-mofan-dark hover:bg-[#259bb3] hover:shadow-lg hover:shadow-mofan-cyan/30 hover:-translate-y-0.5 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan">
              <i class="ph-bold ph-phone-call text-lg animate-pulse" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <!-- Widget 3: Dự án tiêu biểu mới -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
          <h3 class="text-sm font-bold text-gray-900 pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
            <i class="ph-bold ph-monitor text-[#13B5EA]" aria-hidden="true"></i>
            Dự án mới thi công
          </h3>
          <div class="space-y-4">
            <?php
            if ($featured_projects):
              foreach ($featured_projects as $project):
                ?>
                    <div class="flex items-center gap-3 group">
                      <a href="<?php echo esc_url($project['url']); ?>"
                        aria-label="<?php echo esc_attr($project['title']); ?>"
                        class="w-14 h-10 rounded overflow-hidden flex-shrink-0 bg-gray-50">
                        <?php if ($project['thumbnail']): ?><img src="<?php echo esc_url($project['thumbnail']); ?>" alt="<?php echo esc_attr($project['title']); ?>"
                              class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110" width="56" height="40" loading="lazy" decoding="async"><?php endif; ?>
                      </a>
                      <div class="min-w-0 flex-1">
                        <a href="<?php echo esc_url($project['url']); ?>"
                          class="text-[11px] font-bold text-gray-800 hover:text-[#13B5EA] transition-colors line-clamp-2 leading-tight">
                          <?php echo esc_html($project['title']); ?>
                        </a>
                      </div>
                    </div>
                    <?php
              endforeach;
            else:
              echo '<p class="text-xs text-gray-400">Không có dự án mới.</p>';
            endif;
            ?>
          </div>
        </div>

      </div>

    </div>

    <!-- WooCommerce after main content hooks -->
    <div class="mt-8">
      <?php do_action('woocommerce_after_main_content'); ?>
    </div>

  </div>
</main>

<?php
$this->renderFooter($footer_type ?? 'default');
?>