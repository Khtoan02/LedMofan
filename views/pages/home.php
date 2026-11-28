<?php
/**
 * Homepage — light UI, real LEDMofan content (app/Config/brand.php).
 *
 * @var array $products  [{title,url,image,pitch,category}]
 * @var array $articles  [{title,url,image,date}]
 * @var array $urls
 */

defined('ABSPATH') || exit;

$this->renderHeader('default');

$brand = ledmofan_brand();
$projects = $brand['projects'];
$slides = array_slice($projects, 0, 4);
$projects_url = ledmofan_url_for_slug($brand['projects_url_slug']);

$lines = [
    ['icon' => 'ph-squares-four', 'title' => __('Màn hình ghép', 'ledmofan'),          'text' => __('Màn hình ghép LCD viền siêu mỏng.', 'ledmofan'), 'url' => $urls['videowall']],
    ['icon' => 'ph-buildings',    'title' => __('LED trang trí toà nhà', 'ledmofan'),  'text' => __('Chiếu sáng mặt dựng, biểu tượng công trình.', 'ledmofan'), 'url' => ledmofan_managed_page_url('building_led')],
    ['icon' => 'ph-speaker-hifi', 'title' => __('Âm thanh', 'ledmofan'),               'text' => __('TD Classic, DBacoustic cho hội trường, sân khấu.', 'ledmofan'), 'url' => ledmofan_url_for_slug('am-thanh')],
];
?>

<main id="primary" class="overflow-x-clip">

  <!-- ═══ HERO: real installations, cross-fading ═══ -->
  <section class="ui-page-top" aria-labelledby="hero-title">
    <div class="ui-container">
      <div class="relative overflow-hidden rounded-[28px] sm:rounded-4xl bg-ui-night h-[min(78svh,680px)] min-h-[540px] isolate"
           x-data="{ i: 0, n: <?php echo count($slides); ?>, t: null,
                     go(k) { this.i = (k + this.n) % this.n; this.play(); },
                     play() { clearInterval(this.t); if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.t = setInterval(() => this.i = (this.i + 1) % this.n, 5600); } }"
           x-init="play()" @mouseenter="clearInterval(t)" @mouseleave="play()">

        <?php foreach ($slides as $index => $slide): ?>
          <figure class="ui-slide absolute inset-0 -z-10 m-0 <?php echo $index === 0 ? 'is-active' : ''; ?>" :class="i === <?php echo $index; ?> && 'is-active'">
            <img src="<?php echo esc_url($slide['image']); ?>"
                 srcset="<?php echo esc_url(str_replace('.webp', '-640.webp', $slide['image'])); ?> 640w, <?php echo esc_url($slide['image']); ?> 1600w"
                 sizes="(max-width: 1360px) 100vw, 1280px" width="1600" height="661"
                 alt="<?php echo esc_attr(sprintf(__('Màn hình LED %1$s tại %2$s', 'ledmofan'), $slide['spec'], $slide['title'])); ?>"
                 <?php echo $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async"
                 class="w-full h-full object-cover">
          </figure>
        <?php endforeach; ?>
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(10,15,26,.82)_0%,rgba(10,15,26,.4)_55%,rgba(10,15,26,.05)_85%),linear-gradient(0deg,rgba(10,15,26,.75)_0%,rgba(10,15,26,0)_50%)]"></div>

        <div class="h-full flex flex-col justify-end p-6 sm:p-10 lg:p-14">
          <div class="max-w-[760px]" data-reveal-group>
            <span class="ui-chip ui-chip--glass mb-5"><span class="w-1.5 h-1.5 rounded-full bg-leaf"></span><?php esc_html_e('Cung cấp & lắp đặt màn hình LED', 'ledmofan'); ?></span>
            <h1 id="hero-title" class="ui-display !text-white">
              <?php esc_html_e('Tầm nhìn vượt giới hạn,', 'ledmofan'); ?><br>
              <span class="text-white/70"><?php esc_html_e('hiển thị đỉnh cao.', 'ledmofan'); ?></span>
            </h1>
            <p class="mt-5 text-[16px] sm:text-[18px] leading-relaxed text-white/75 max-w-[540px]">
              <?php esc_html_e('LEDMofan cung cấp, thi công lắp đặt màn hình LED và màn hình ghép trọn gói trên toàn quốc.', 'ledmofan'); ?>
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
              <a href="<?php echo esc_url($urls['contact']); ?>" class="ui-btn ui-btn--primary"><?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
              <a href="<?php echo esc_url($projects_url); ?>" class="ui-btn ui-btn--glass"><?php esc_html_e('Xem dự án', 'ledmofan'); ?></a>
            </div>
          </div>

          <div class="mt-8 lg:mt-0 lg:absolute lg:right-10 lg:bottom-10 flex items-center gap-3 min-w-0">
            <div class="ui-chip ui-chip--glass !h-auto !py-2 !px-4 min-w-0 max-w-full">
              <?php foreach ($slides as $index => $slide): ?>
                <span x-show="i === <?php echo $index; ?>" <?php echo $index ? 'x-cloak' : ''; ?> class="block min-w-0 truncate">
                  <span class="text-white"><?php echo esc_html($slide['title']); ?></span><span class="text-white/60"> · <?php echo esc_html($slide['spec']); ?></span>
                </span>
              <?php endforeach; ?>
            </div>
            <div class="flex gap-1.5 shrink-0" aria-label="<?php esc_attr_e('Chọn ảnh dự án', 'ledmofan'); ?>">
              <?php foreach ($slides as $index => $slide): ?>
                <button type="button" class="ui-dot <?php echo $index === 0 ? 'is-active' : ''; ?>" :class="i === <?php echo $index; ?> && 'is-active'" @click="go(<?php echo $index; ?>)" aria-label="<?php echo esc_attr($slide['title']); ?>"></button>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <ul class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-3" data-reveal-group>
        <?php foreach ($brand['promises'] as $promise): ?>
          <li class="ui-card !shadow-none flex items-center gap-3 px-4 sm:px-5 h-[68px]">
            <span class="grid place-items-center w-9 h-9 rounded-xl bg-brand-50 text-brand-600 shrink-0"><i class="ph <?php echo esc_attr($promise['icon']); ?> text-[20px]" aria-hidden="true"></i></span>
            <span class="text-[14px] sm:text-[15px] font-medium text-ui-ink leading-tight"><?php echo esc_html($promise['title']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ═══ PRODUCT FAMILIES ═══ -->
  <section class="ui-section" aria-labelledby="families-title">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Sản phẩm', 'ledmofan'), __('Màn hình LED cho mọi không gian', 'ledmofan'), __('Tất cả sản phẩm', 'ledmofan'), $urls['led'], 'families-title'); ?>

      <div class="grid md:grid-cols-2 gap-4" data-reveal-group>
        <?php foreach ($brand['families'] as $family): ?>
          <a href="<?php echo esc_url(ledmofan_url_for_slug($family['slug'])); ?>" class="group ui-zoom relative block overflow-hidden rounded-[24px] sm:rounded-[28px] bg-ui-night aspect-[4/3.4] sm:aspect-[16/12]">
            <div class="ui-media absolute inset-0 !bg-ui-night">
              <img src="<?php echo esc_url($family['image']); ?>" srcset="<?php echo esc_url(str_replace('.webp', '-640.webp', $family['image'])); ?> 640w, <?php echo esc_url($family['image']); ?> 1600w" sizes="(max-width: 768px) 100vw, 640px" alt="<?php echo esc_attr($family['title']); ?>" loading="lazy" decoding="async">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 flex items-end justify-between gap-4">
              <div>
                <p class="text-[13px] text-white/70"><?php echo esc_html($family['range']); ?></p>
                <h3 class="mt-1 text-white text-[22px] sm:text-[28px] font-semibold tracking-tight"><?php echo esc_html($family['title']); ?></h3>
              </div>
              <span class="grid place-items-center w-11 h-11 rounded-full bg-white/15 backdrop-blur text-white shrink-0 transition-all duration-450 ease-out group-hover:bg-white group-hover:text-ui-ink"><i class="ph ph-arrow-up-right text-[18px]" aria-hidden="true"></i></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="grid sm:grid-cols-3 gap-4 mt-4" data-reveal-group>
        <?php foreach ($lines as $line): ?>
          <a href="<?php echo esc_url($line['url']); ?>" class="group ui-card ui-card--hover flex items-center gap-4 p-5 sm:p-6 min-w-0">
            <span class="grid place-items-center w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 shrink-0"><i class="ph <?php echo esc_attr($line['icon']); ?> text-[24px]" aria-hidden="true"></i></span>
            <span class="min-w-0 flex-1">
              <span class="block text-[16px] font-semibold text-ui-ink"><?php echo esc_html($line['title']); ?></span>
              <span class="block mt-0.5 text-[13.5px] text-ui-muted truncate"><?php echo esc_html($line['text']); ?></span>
            </span>
            <i class="ph ph-arrow-right text-[18px] text-ui-muted transition-transform duration-450 ease-out group-hover:translate-x-1 group-hover:text-brand-600" aria-hidden="true"></i>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═══ APPLICATIONS (bento, real photos) ═══ -->
  <section class="ui-section !pt-0" aria-labelledby="apps-title">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Ứng dụng', 'ledmofan'), __('Đúng màn hình cho từng không gian', 'ledmofan'), '', '', 'apps-title'); ?>
      <div class="grid grid-cols-2 lg:grid-cols-4 auto-rows-[170px] sm:auto-rows-[220px] lg:auto-rows-[250px] gap-3 sm:gap-4" data-reveal-group="scale">
        <?php foreach ($brand['applications'] as $index => $app):
          $span = $index === 0 ? 'col-span-2 row-span-2' : '';
          ?>
          <a href="<?php echo esc_url(ledmofan_url_for_slug($app['slug'])); ?>" class="group ui-zoom relative overflow-hidden rounded-[22px] sm:rounded-3xl bg-ui-night <?php echo esc_attr($span); ?>">
            <div class="ui-media absolute inset-0 !bg-ui-night">
              <img src="<?php echo esc_url($app['image']); ?>" alt="<?php echo esc_attr(sprintf(__('Màn hình LED %s', 'ledmofan'), $app['title'])); ?>" loading="lazy" decoding="async">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/5 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6 flex items-end justify-between gap-3">
              <h3 class="text-white font-medium <?php echo $index === 0 ? 'text-[22px] sm:text-[28px] tracking-tight' : 'text-[15px] sm:text-[18px]'; ?>"><?php echo esc_html($app['title']); ?></h3>
              <span class="hidden sm:grid place-items-center w-10 h-10 rounded-full bg-white/15 backdrop-blur text-white shrink-0 transition-all duration-450 ease-out group-hover:bg-white group-hover:text-ui-ink"><i class="ph ph-arrow-up-right text-[18px]" aria-hidden="true"></i></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═══ PROJECTS (real) ═══ -->
  <section class="ui-section bg-white" aria-labelledby="projects-title">
    <div class="ui-container">
      <div x-data="{ at: 0, max: 1, sync() { const t = $refs.track; this.at = t.scrollLeft; this.max = t.scrollWidth - t.clientWidth; }, go(d) { const t = $refs.track; t.scrollBy({ left: d * t.clientWidth * .9, behavior: 'smooth' }); } }" x-init="$nextTick(() => sync())" @resize.window.debounce.150ms="sync()">
      <div class="ui-section-head" data-reveal>
        <div>
          <p class="ui-eyebrow"><?php esc_html_e('Dự án đã thi công', 'ledmofan'); ?></p>
          <h2 id="projects-title" class="ui-h2"><?php esc_html_e('Công trình LEDMofan trên toàn quốc', 'ledmofan'); ?></h2>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <a href="<?php echo esc_url($projects_url); ?>" class="ui-link hidden sm:inline-flex mr-3"><?php esc_html_e('Tất cả dự án', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
          <button type="button" class="ui-icon-btn bg-white shadow-soft hidden sm:inline-grid disabled:opacity-40 disabled:cursor-default" :disabled="at <= 4" @click="go(-1)" aria-label="<?php esc_attr_e('Dự án trước', 'ledmofan'); ?>"><i class="ph ph-arrow-left text-[18px]" aria-hidden="true"></i></button>
          <button type="button" class="ui-icon-btn bg-white shadow-soft hidden sm:inline-grid disabled:opacity-40 disabled:cursor-default" :disabled="at >= max - 4" @click="go(1)" aria-label="<?php esc_attr_e('Dự án tiếp theo', 'ledmofan'); ?>"><i class="ph ph-arrow-right text-[18px]" aria-hidden="true"></i></button>
        </div>
      </div>
      <div class="ui-scroller auto-cols-[82%] sm:auto-cols-[46%] lg:auto-cols-[31.5%] !gap-4 lg:!gap-6" x-ref="track" @scroll.passive.debounce.60ms="sync()" data-reveal-group>
        <?php foreach ($projects as $index => $project) { ledmofan_ui_project_card($project, '(max-width: 640px) 82vw, (max-width: 1024px) 46vw, 410px', $index < 3); } ?>
      </div>
      </div>
      <a href="<?php echo esc_url($projects_url); ?>" class="ui-link mt-6 sm:hidden"><?php esc_html_e('Tất cả dự án', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
    </div>
  </section>

  <!-- ═══ FEATURED PRODUCTS ═══ -->
  <?php if ($products): ?>
  <section class="ui-section" aria-labelledby="products-title">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Nổi bật', 'ledmofan'), __('Sản phẩm được chọn nhiều', 'ledmofan'), __('Xem tất cả', 'ledmofan'), $urls['led'], 'products-title'); ?>
      <div class="ui-scroller auto-cols-[78%] sm:auto-cols-[44%] lg:grid-flow-row lg:grid-cols-4 lg:overflow-visible lg:p-0 lg:m-0 lg:gap-x-5 lg:gap-y-10" data-reveal-group>
        <?php foreach (array_slice($products, 0, 8) as $product) {
            $this->renderComponent('product-card', [
                'title' => $product['title'], 'permalink' => $product['url'], 'image_id' => $product['image'],
                'category' => $product['category'], 'pitch' => $product['pitch'],
            ]);
        } ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ═══ PROCESS ═══ -->
  <section class="ui-section bg-white" aria-labelledby="process-title">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Quy trình', 'ledmofan'), __('5 bước từ ý tưởng đến bàn giao', 'ledmofan'), '', '', 'process-title'); ?>
      <?php ledmofan_ui_process($brand['process']); ?>
    </div>
  </section>

  <!-- ═══ ABOUT + REASONS ═══ -->
  <section class="ui-section" aria-labelledby="why-title">
    <div class="ui-container grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
      <div class="relative" data-reveal="scale">
        <div class="ui-media aspect-square rounded-[28px] sm:rounded-4xl">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/real/gioi-thieu-p2.webp'); ?>" alt="<?php esc_attr_e('Màn hình LED P2 do LEDMofan lắp đặt', 'ledmofan'); ?>" loading="lazy" decoding="async">
        </div>
        <div class="absolute left-4 bottom-4 sm:left-6 sm:bottom-6 ui-glass rounded-2xl px-5 py-4 shadow-soft">
          <p class="text-[30px] sm:text-[36px] font-semibold tracking-tight text-ui-ink leading-none"><?php echo esc_html((string) $brand['founded']); ?></p>
          <p class="mt-1 text-[13px] text-ui-muted"><?php esc_html_e('Năm thành lập', 'ledmofan'); ?></p>
        </div>
      </div>
      <div>
        <div data-reveal>
          <p class="ui-eyebrow"><?php esc_html_e('Về LEDMofan', 'ledmofan'); ?></p>
          <h2 id="why-title" class="ui-h2"><?php esc_html_e('Vì sao nên chọn LEDMofan?', 'ledmofan'); ?></h2>
          <p class="ui-lead mt-4"><?php echo esc_html($brand['mission']); ?></p>
        </div>
        <ul class="mt-8 grid" data-reveal-group>
          <?php foreach ($brand['reasons'] as $reason): ?>
            <li class="flex gap-4 py-4 border-b border-ui-line last:border-0">
              <span class="grid place-items-center w-10 h-10 rounded-xl bg-brand-50 text-brand-600 shrink-0"><i class="ph <?php echo esc_attr($reason['icon']); ?> text-[20px]" aria-hidden="true"></i></span>
              <span>
                <span class="block text-[16px] font-semibold text-ui-ink"><?php echo esc_html($reason['title']); ?></span>
                <span class="block mt-0.5 text-[14.5px] text-ui-muted"><?php echo esc_html($reason['text']); ?></span>
              </span>
            </li>
          <?php endforeach; ?>
        </ul>
        <a href="<?php echo esc_url($urls['about']); ?>" class="ui-btn ui-btn--light mt-6" data-reveal><?php esc_html_e('Câu chuyện LEDMofan', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <!-- ═══ ARTICLES (only LEDMofan categories) ═══ -->
  <?php if ($articles): ?>
  <section class="ui-section !pt-0" aria-labelledby="news-title">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Tin tức', 'ledmofan'), __('Kiến thức & cập nhật', 'ledmofan'), __('Xem tất cả', 'ledmofan'), $urls['blog'], 'news-title'); ?>
      <div class="grid md:grid-cols-3 gap-6" data-reveal-group>
        <?php foreach ($articles as $article) {
            $this->renderComponent('blog-card', ['title' => $article['title'], 'permalink' => $article['url'], 'image_id' => $article['image'], 'date' => $article['date']]);
        } ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php ledmofan_ui_cta(['title' => __('Chúng tôi có thể giúp gì cho bạn?', 'ledmofan'), 'text' => __('Hãy cho chúng tôi biết không gian và nhu cầu của bạn — kỹ sư LEDMofan sẽ khảo sát và tư vấn miễn phí.', 'ledmofan')]); ?>

</main>

<?php $this->renderFooter($footer_type ?? 'default'); ?>
