<?php
/**
 * Common Blog Category Archive View - Premium Luxury Journal Layout (TGDD & Apple Style)
 *
 * @var string $category_name
 * @var string $description
 * @var array  $posts
 * @var string $header_type
 * @var string $footer_type
 */

$this->renderHeader($header_type ?? 'default');

// Query child categories for sub-navigation
$current_cat_id = get_queried_object_id();
$exclude_ids = [];
$uncat = get_category_by_slug('uncategorized');
if ($uncat) $exclude_ids[] = $uncat->term_id;
$chua_phan_loai = get_category_by_slug('chua-phan-loai');
if ($chua_phan_loai) $exclude_ids[] = $chua_phan_loai->term_id;

$child_cats = get_categories([
    'parent'     => $current_cat_id,
    'hide_empty' => false,
    'exclude'    => $exclude_ids,
]);

// Split posts into Featured and List
$current_page = max(1, get_query_var('paged'));
if ($current_page === 1) {
    $featured_post = !empty($posts) ? $posts[0] : null;
    $list_posts = !empty($posts) ? array_slice($posts, 1) : [];
} else {
    $featured_post = null;
    $list_posts = $posts;
}

// Sidebar query for popular posts (recent posts)
$popular_posts_query = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => 4,
    'post__not_in'   => $featured_post ? [$featured_post['id']] : [],
]);
$popular_posts = [];
if ($popular_posts_query->have_posts()) {
    while ($popular_posts_query->have_posts()) {
        $popular_posts_query->the_post();
        $popular_posts[] = [
            'id'        => get_the_ID(),
            'title'     => get_the_title(),
            'permalink' => get_permalink(),
            'date'      => get_the_date('d/m/Y'),
            'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail') ?: '',
            'category'  => strip_tags(get_the_category_list(', ')) ?: __('Tin tức', 'ledmofan')
        ];
    }
    wp_reset_postdata();
}
?>

<main class="relative bg-[#FAFAFA] pt-28 md:pt-64 pb-24 overflow-hidden min-h-[95vh]">
  
  <!-- Glowing Premium Orbs (Background Art) -->
  <div class="absolute top-12 left-1/4 w-[500px] h-[500px] bg-accent-cyan/5 filter blur-[120px] rounded-full pointer-events-none z-0"></div>
  <div class="absolute top-[600px] right-1/4 w-[600px] h-[600px] bg-accent-green/5 filter blur-[140px] rounded-full pointer-events-none z-0"></div>

  <div class="max-w-[1440px] mx-auto px-4 lg:px-8 relative z-10 space-y-10">
    
    <!-- Breadcrumbs Section -->
    <nav aria-label="Breadcrumb" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="text-slate-500 hover:text-accent-cyan transition-colors"><?php _e('Trang chủ', 'ledmofan'); ?></a>
      <span class="text-slate-300">/</span>
      <a href="<?php echo esc_url(ledmofan_managed_page_url('blog')); ?>" class="text-slate-500 hover:text-accent-cyan transition-colors"><?php _e('Tin tức & Blog', 'ledmofan'); ?></a>
      <span class="text-slate-350">/</span>
      <span class="text-slate-800 font-extrabold"><?php echo esc_html($category_name); ?></span>
    </nav>

    <!-- ============================================== -->
    <!-- HERO HEADER: LUXURY BRAND PROFILE (Privileges Card Style) -->
    <!-- ============================================== -->
    <div class="mofan-brand-panel relative rounded-3xl p-6 md:p-10 lg:p-12 mb-8 overflow-hidden shadow-2xl bg-mofan-dark border border-white/10 text-white">
      <!-- Technical Grid Overlay -->
      <div class="absolute inset-0 mofan-tech-grid opacity-25 pointer-events-none"></div>

      <!-- Cyan and Green Ambient Glows -->
      <div class="absolute -top-20 -right-10 w-80 h-80 bg-mofan-cyan rounded-full opacity-[0.12] blur-[80px] pointer-events-none"></div>
      <div class="absolute -bottom-20 -left-10 w-64 h-64 bg-mofan-green rounded-full opacity-[0.10] blur-[70px] pointer-events-none"></div>

      <!-- Top specular hairline -->
      <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-mofan-cyan to-transparent"></div>

      <div class="relative z-10 max-w-4xl space-y-4">
        <!-- Top Badge Bar -->
        <div class="flex flex-wrap items-center gap-3">
          <div class="w-9 h-9 md:w-10 md:h-10 rounded-xl flex items-center justify-center bg-mofan-cyan/15 border border-mofan-cyan/30 text-mofan-cyan shadow-sm shrink-0">
            <i class="ph-bold ph-newspaper text-lg text-mofan-cyan"></i>
          </div>
          <div class="flex items-center gap-2 border border-mofan-cyan/30 bg-mofan-cyan/10 rounded-lg px-3 py-1 shadow-sm">
            <span class="h-2 w-2 rounded-full bg-mofan-cyan animate-pulse"></span>
            <span class="text-[11px] font-black text-mofan-cyan uppercase tracking-widest"><?php _e('Chuyên mục bài viết', 'ledmofan'); ?></span>
          </div>
          <span class="text-white/20 hidden sm:inline">|</span>
          <div class="border border-white/20 bg-white/10 px-3 py-1 rounded-lg backdrop-blur text-[11px] font-bold text-white/95 font-mono shadow-sm">
            <i class="ph-bold ph-article text-mofan-green mr-1"></i>
            <?php echo sprintf(__('%d bài viết đã xuất bản', 'ledmofan'), $GLOBALS['wp_query']->found_posts); ?>
          </div>
        </div>

        <div class="w-full h-px bg-white/10 my-2"></div>
        
        <h1 class="font-heading font-black text-3xl md:text-5xl lg:text-6xl uppercase tracking-wider text-white drop-shadow-md">
          <?php echo esc_html($category_name); ?>
        </h1>
        
        <?php if (!empty($description)): ?>
          <p class="text-slate-300 text-xs md:text-sm lg:text-base leading-relaxed font-normal max-w-3xl pt-1"><?php echo esc_html($description); ?></p>
        <?php else: ?>
          <p class="text-slate-300/90 text-xs md:text-sm lg:text-base leading-relaxed font-normal max-w-3xl pt-1"><?php echo sprintf(__('Tổng hợp các tin tức, bài viết chia sẻ kinh nghiệm lắp đặt và các giải pháp trình chiếu màn hình hiển thị tối tân nhất liên quan đến %s.', 'ledmofan'), esc_html($category_name)); ?></p>
        <?php endif; ?>
      </div>
    </div>

    <!-- ============================================== -->
    <!-- SUB-NAV / INTERACTIVE TAB BAR (Child Categories) -->
    <!-- ============================================== -->
    <?php if (!empty($child_cats)): ?>
    <div class="w-full border-b border-slate-200/80 pb-1 flex items-center justify-between gap-4 overflow-x-auto scrollbar-none">
      <div class="flex items-center gap-3">
        <?php foreach ($child_cats as $child_cat): 
          $cat_link = get_category_link($child_cat->term_id);
        ?>
          <a href="<?php echo esc_url($cat_link); ?>" 
             class="group flex items-center gap-2 text-xs font-bold px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-650 hover:bg-slate-50 hover:text-accent-cyan hover:border-accent-cyan hover:shadow-lg hover:shadow-accent-cyan/5 transition-all duration-300 whitespace-nowrap">
            <i class="ph-bold ph-caret-right text-slate-400 group-hover:text-accent-cyan text-xs transition-colors"></i>
            <?php echo esc_html($child_cat->name); ?>
          </a>
        <?php endforeach; ?>
      </div>
      
      <span class="inline-block text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono"><?php _e('Chuyên mục con', 'ledmofan'); ?></span>
    </div>
    <?php endif; ?>

    <!-- ============================================== -->
    <!-- MAIN GRID SECTION (2 COLUMNS: CONTENT VS SIDEBAR) -->
    <!-- ============================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      
      <!-- LEFT CONTENT COLUMN (8 cols - min-w-0) -->
      <div class="lg:col-span-8 min-w-0 space-y-10">
        
        <!-- Featured Spotlight Big Post -->
        <?php if ($featured_post): ?>
          <div class="group relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm hover:shadow-lg transition-all duration-500">
            <div class="grid grid-cols-1 md:grid-cols-12 items-stretch">
              
              <!-- Left: Big image -->
              <div class="md:col-span-7 relative min-h-[240px] md:min-h-[360px] overflow-hidden bg-slate-50">
                <?php if (!empty($featured_post['thumbnail'])): ?>
                  <img src="<?php echo esc_url($featured_post['thumbnail']); ?>" 
                       alt="<?php echo esc_attr($featured_post['title']); ?>" 
                       class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-103"
                       width="600"
                       height="360"
                       fetchpriority="high"
                       decoding="async" />
                <?php else: ?>
                  <div class="absolute inset-0 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                    <i class="ph-bold ph-image text-slate-350 text-5xl"></i>
                  </div>
                <?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                
                <span class="absolute top-5 left-5 px-3 py-1 bg-accent-cyan text-white text-[9px] font-black uppercase tracking-widest rounded-md shadow-md">
                  <?php _e('BÀI VIẾT TIÊU ĐIỂM', 'ledmofan'); ?>
                </span>
              </div>

              <!-- Right: Info -->
              <div class="md:col-span-5 p-6 md:p-8 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                  <div class="flex items-center gap-2 text-[9px] font-bold text-slate-400 font-mono uppercase tracking-wider">
                    <span><?php echo esc_html($featured_post['date']); ?></span>
                    <span>•</span>
                    <span><?php echo esc_html($featured_post['author']); ?></span>
                  </div>

                  <h2 class="text-lg md:text-xl font-extrabold text-slate-900 leading-snug group-hover:text-accent-cyan transition-colors duration-300">
                    <a href="<?php echo esc_url($featured_post['permalink']); ?>">
                      <?php echo esc_html($featured_post['title']); ?>
                    </a>
                  </h2>

                  <div class="w-6 h-0.5 bg-accent-cyan group-hover:w-full transition-all duration-500"></div>

                  <p class="text-slate-500 text-xs leading-relaxed font-light line-clamp-4">
                    <?php echo esc_html($featured_post['excerpt']); ?>
                  </p>
                </div>

                <div>
                  <a href="<?php echo esc_url($featured_post['permalink']); ?>" 
                     class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-widest text-accent-cyan hover:text-slate-800 transition-colors">
                    <?php _e('Xem chi tiết', 'ledmofan'); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="3.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                  </a>
                </div>
              </div>
              
            </div>
          </div>
        <?php endif; ?>

        <!-- Grid of standard posts -->
        <div class="space-y-6">
          <div class="relative pb-2 border-b border-slate-200/80">
            <h3 class="text-[11px] font-black uppercase tracking-widest text-slate-900 flex items-center gap-2">
              <span class="w-2.5 h-[2px] bg-accent-cyan"></span>
              <?php _e('Các tin bài viết khác', 'ledmofan'); ?>
            </h3>
          </div>

          <?php if (!empty($list_posts) || (!empty($posts) && count($posts) === 1)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <?php 
              $display_posts = !empty($list_posts) ? $list_posts : $posts;
              foreach ($display_posts as $post_item): 
              ?>
                <?php $this->renderComponent('blog-card', $post_item); ?>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center space-y-4 shadow-sm">
              <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center mx-auto text-slate-450 border border-slate-100">
                <i class="ph-bold ph-newspaper-clipping text-2xl"></i>
              </div>
              <h4 class="text-sm font-bold text-slate-800"><?php _e('Chuyên mục đang cập nhật', 'ledmofan'); ?></h4>
              <p class="text-slate-500 text-xs max-w-sm mx-auto font-light leading-relaxed">
                <?php _e('Nội dung chi tiết của chuyên mục này đang được ban biên tập LED Mofan hoàn thiện và bổ sung.', 'ledmofan'); ?>
              </p>
            </div>
          <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php
        global $wp_query;
        $total_pages = $wp_query->max_num_pages;
        if ($total_pages > 1) {
            $current_page = max(1, get_query_var('paged'));
            $pages = paginate_links([
                'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                'format'    => '?paged=%#%',
                'current'   => $current_page,
                'total'     => $total_pages,
                'type'      => 'array',
                'prev_next' => true,
                'prev_text' => '<i class="ph-bold ph-caret-left mr-1"></i> ' . __('Trang trước', 'ledmofan'),
                'next_text' => __('Trang sau', 'ledmofan') . ' <i class="ph-bold ph-caret-right ml-1"></i>',
            ]);
            if (is_array($pages)) {
                echo '<nav aria-label="Pagination" class="flex flex-wrap justify-center items-center gap-2 pt-10 border-t border-slate-200/60 mt-12">';
                foreach ($pages as $page) {
                    if (strpos($page, 'current') !== false) {
                        $page = str_replace('page-numbers current', 'px-4 py-2.5 rounded-xl bg-accent-cyan text-white font-bold text-xs shadow-md shadow-accent-cyan/20 border border-accent-cyan select-none', $page);
                    } elseif (strpos($page, 'dots') !== false) {
                        $page = str_replace('page-numbers dots', 'px-3 py-2 text-slate-400 font-bold text-xs select-none', $page);
                    } elseif (strpos($page, 'prev') !== false) {
                        $page = str_replace(['prev page-numbers', 'page-numbers prev'], 'inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-accent-cyan hover:border-accent-cyan hover:shadow-lg hover:shadow-accent-cyan/5 font-bold text-xs transition-all duration-300 mr-2', $page);
                    } elseif (strpos($page, 'next') !== false) {
                        $page = str_replace(['next page-numbers', 'page-numbers next'], 'inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-accent-cyan hover:border-accent-cyan hover:shadow-lg hover:shadow-accent-cyan/5 font-bold text-xs transition-all duration-300 ml-2', $page);
                    } else {
                        $page = str_replace('page-numbers', 'px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-accent-cyan hover:border-accent-cyan hover:shadow-lg hover:shadow-accent-cyan/5 font-bold text-xs transition-all duration-300', $page);
                    }
                    echo $page;
                }
                echo '</nav>';
            }
        }
        ?>

      </div>

      <!-- RIGHT SIDEBAR COLUMN (4 cols - min-w-0 - sticky) -->
      <div class="lg:col-span-4 min-w-0 space-y-6 lg:sticky lg:top-[120px] lg:self-start">
        
        <!-- Sibling Categories Widget (Same Level) -->
        <?php
        $current_cat = get_queried_object();
        $parent_id = ($current_cat && isset($current_cat->parent)) ? $current_cat->parent : 0;
        
        $sibling_cats = get_categories([
            'parent'     => $parent_id,
            'hide_empty' => false,
            'exclude'    => $exclude_ids,
        ]);

        if (count($sibling_cats) > 1):
        ?>
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-4">
          <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest border-b border-slate-100 pb-3 flex items-center gap-2">
            <i class="ph-bold ph-circles-three text-accent-cyan text-sm"></i>
            <?php 
            if ($parent_id > 0) {
                $parent_cat = get_term($parent_id, 'category');
                echo sprintf(__('Chuyên mục cùng cấp (%s)', 'ledmofan'), $parent_cat ? $parent_cat->name : '');
            } else {
                _e('Chuyên mục cùng cấp', 'ledmofan');
            }
            ?>
          </h3>
          <div class="flex flex-col gap-2">
            <?php foreach ($sibling_cats as $sub_cat): 
              $is_active = ($current_cat && $current_cat->term_id === $sub_cat->term_id);
            ?>
              <a href="<?php echo esc_url(get_category_link($sub_cat->term_id)); ?>" 
                 class="flex items-center justify-between text-xs font-bold px-4 py-2.5 rounded-xl transition-all duration-300 <?php echo $is_active ? 'bg-accent-cyan text-white shadow-lg shadow-accent-cyan/10 border border-accent-cyan' : 'bg-slate-50 text-slate-650 hover:bg-slate-100 hover:text-slate-900 border border-slate-200/60'; ?>">
                <span class="truncate"><?php echo esc_html($sub_cat->name); ?></span>
                <span class="text-[10px] font-mono opacity-80 px-2 py-0.5 rounded <?php echo $is_active ? 'bg-white/25 text-white' : 'bg-black/5 text-slate-550'; ?>"><?php echo esc_html($sub_cat->count); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
        
        <!-- Popular Articles Widget (Trending style) -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-5">
          <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest border-b border-slate-100 pb-3 flex items-center gap-2">
            <i class="ph-bold ph-trend-up text-accent-cyan text-sm"></i>
            <?php _e('Xem nhiều nhất', 'ledmofan'); ?>
          </h3>
          
          <div class="space-y-4">
            <?php 
            $count = 0;
            if (!empty($popular_posts)):
              foreach ($popular_posts as $pp):
                $count++;
            ?>
              <div class="flex items-start gap-4 group">
                <span class="text-3xl font-black text-slate-150 font-mono leading-none tracking-tight group-hover:text-accent-cyan/30 transition-colors shrink-0">
                  0<?php echo $count; ?>
                </span>
                <div class="space-y-1">
                  <span class="text-[8px] font-bold text-accent-cyan uppercase tracking-wider font-mono"><?php echo esc_html($pp['category']); ?></span>
                  <h4 class="text-xs font-bold text-slate-800 leading-snug group-hover:text-accent-cyan transition-colors line-clamp-2">
                    <a href="<?php echo esc_url($pp['permalink']); ?>"><?php echo esc_html($pp['title']); ?></a>
                  </h4>
                  <span class="block text-[9px] text-slate-400 font-mono"><?php echo esc_html($pp['date']); ?></span>
                </div>
              </div>
            <?php 
              endforeach;
            else:
            ?>
              <p class="text-xs text-slate-400 font-light"><?php _e('Đang cập nhật các bài viết xem nhiều...', 'ledmofan'); ?></p>
            <?php endif; ?>
          </div>
        </div>

        <!-- Premium Solution Consultation Widget Banner -->
        <div class="relative rounded-3xl overflow-hidden border border-cyan-950 bg-gradient-to-br from-[#0C8BA8] to-[#0A192F] text-white p-6 shadow-md group/banner flex flex-col justify-between min-h-[220px]">
          <!-- Pattern overlay -->
          <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,_var(--tw-gradient-stops))] from-accent-green/20 via-transparent to-transparent pointer-events-none"></div>
          
          <div class="space-y-2.5 relative z-10">
            <span class="inline-block text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded bg-accent-green text-slate-950 w-max mb-1">Hỗ trợ kỹ thuật</span>
            <h4 class="text-sm font-bold text-white leading-snug"><?php _e('Tư vấn giải pháp hiển thị và âm thanh chuyên nghiệp', 'ledmofan'); ?></h4>
            <p class="text-white/70 text-[10px] leading-relaxed font-light"><?php _e('Nhận khảo sát dự án và thiết kế bản vẽ kỹ thuật 2D/3D miễn phí từ đội ngũ chuyên gia LED Mofan.', 'ledmofan'); ?></p>
          </div>
          
          <div class="pt-4 relative z-10">
            <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>"
               class="inline-flex items-center justify-center gap-2 bg-white hover:bg-accent-green hover:text-slate-950 text-slate-900 font-black text-[10px] uppercase tracking-wider px-5 py-2.5 rounded-xl transition-all duration-300 w-full text-center">
              <?php _e('Yêu cầu báo giá ngay', 'ledmofan'); ?>
              <i class="ph-bold ph-arrow-right"></i>
            </a>
          </div>
        </div>

      </div>

    </div>

  </div>
</main>

<?php
$this->renderFooter($footer_type ?? 'default');
?>
