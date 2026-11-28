<?php
/**
 * Homepage — light UI (2026).
 *
 * @var array $categories  [{name,url,count,image}]
 * @var array $products    [{title,url,image,pitch,category}]
 * @var array $articles    [{title,url,image,date}]
 * @var array $urls
 */

defined('ABSPATH') || exit;

$this->renderHeader('default');

$img = get_template_directory_uri() . '/assets/images/';
$hotline_tel = 'tel:0931056111';

/** Attachment image with srcset, or nothing. */
$attachment = static function ($id, $size, $class, $sizes, $alt = '') {
    if (!$id) {
        return '';
    }
    return wp_get_attachment_image($id, $size, false, array_filter([
        'class'    => $class,
        'sizes'    => $sizes,
        'loading'  => 'lazy',
        'decoding' => 'async',
        'alt'      => $alt ?: null,
    ]));
};

$lines = [
    [
        'title' => __('Màn hình LED', 'ledmofan'),
        'text'  => __('Trong nhà, ngoài trời, cong, trong suốt.', 'ledmofan'),
        'image' => 'product-led-module.webp',
        'url'   => $urls['led'],
        'big'   => true,
    ],
    [
        'title' => __('Màn hình ghép', 'ledmofan'),
        'text'  => __('Viền siêu mỏng cho phòng điều hành.', 'ledmofan'),
        'image' => 'product-videowall.webp',
        'url'   => $urls['videowall'],
    ],
    [
        'title' => __('Âm thanh hội trường', 'ledmofan'),
        'text'  => __('Loa line array, mixer, micro.', 'ledmofan'),
        'image' => 'product-speaker.webp',
        'url'   => $urls['audio'],
    ],
];

$solutions = [
    ['title' => __('Hội trường', 'ledmofan'),          'image' => 'services-audio.webp',          'url' => $urls['indoor'],  'span' => 'lg:col-span-2 lg:row-span-2', 'big' => true, 'sizes' => '(max-width: 1024px) 100vw, 640px'],
    ['title' => __('Phòng họp', 'ledmofan'),           'image' => 'services-hero.webp',           'url' => $urls['indoor'],  'span' => ''],
    ['title' => __('Sảnh & toà nhà', 'ledmofan'),       'image' => 'services-indoor.webp',         'url' => $urls['curved'],  'span' => ''],
    ['title' => __('Trung tâm điều hành', 'ledmofan'), 'image' => 'home-solution-videowall.webp', 'url' => $urls['videowall'], 'span' => ''],
    ['title' => __('Quảng cáo ngoài trời', 'ledmofan'), 'image' => 'services-outdoor.webp',        'url' => $urls['ads'],     'span' => ''],
    ['title' => __('Sân khấu & sự kiện', 'ledmofan'),  'image' => 'home-solution-audio.webp',     'url' => $urls['studio'],  'span' => 'col-span-2 lg:col-span-4', 'sizes' => '(max-width: 1360px) 100vw, 1280px', 'position' => 'object-[50%_30%]'],
];

$projects = [
    ['title' => __('Màn hình LED hội trường', 'ledmofan'), 'image' => 'man-hinh-led-hoi-truong.avif'],
    ['title' => __('Màn hình LED P2 trong nhà', 'ledmofan'), 'image' => 'man-hinh-led-p2.avif'],
    ['title' => __('Màn hình LED sân khấu', 'ledmofan'),    'image' => 'man-hinh-led-san-khau.avif'],
    ['title' => __('Công trình LED trong nhà', 'ledmofan'), 'image' => 'real-ledmofan-hero.avif'],
];

$promises = [
    ['icon' => 'ph-seal-check',      'title' => __('Chính hãng CO/CQ', 'ledmofan'),     'text' => __('Nhập khẩu chính ngạch, đủ chứng từ.', 'ledmofan')],
    ['icon' => 'ph-cube',            'title' => __('Thiết kế 3D trước', 'ledmofan'),     'text' => __('Xem trước giải pháp trong không gian thật.', 'ledmofan')],
    ['icon' => 'ph-shield-check',    'title' => __('Bảo hành 24–36 tháng', 'ledmofan'),  'text' => __('Bảo hành tận nơi trên toàn quốc.', 'ledmofan')],
    ['icon' => 'ph-headset',         'title' => __('Kỹ thuật 24/7', 'ledmofan'),         'text' => __('Hỗ trợ vận hành mọi lúc.', 'ledmofan')],
];
?>

<main id="primary" class="overflow-x-clip">

  <!-- ═══ HERO ═══ -->
  <section class="pt-[88px] sm:pt-[96px]" aria-labelledby="hero-title">
    <div class="ui-container">
      <div class="relative overflow-hidden rounded-[28px] sm:rounded-4xl bg-ui-night h-[min(78svh,680px)] min-h-[520px] isolate">
        <img src="<?php echo esc_url($img . 'hero-led-mofan-1600.webp'); ?>"
             srcset="<?php echo esc_url($img . 'hero-led-mofan-960.webp'); ?> 960w, <?php echo esc_url($img . 'hero-led-mofan-1600.webp'); ?> 1600w, <?php echo esc_url($img . 'hero-led-mofan.webp'); ?> 2560w"
             sizes="(max-width: 1360px) 100vw, 1280px"
             width="2560" height="1429" alt="<?php esc_attr_e('Màn hình LED cong trình chiếu trong hội trường', 'ledmofan'); ?>"
             fetchpriority="high" decoding="async"
             class="ui-hero-img absolute inset-0 w-full h-full object-cover object-[72%_50%] -z-10">
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(10,15,26,.78)_0%,rgba(10,15,26,.35)_55%,rgba(10,15,26,0)_80%),linear-gradient(0deg,rgba(10,15,26,.7)_0%,rgba(10,15,26,0)_45%)]"></div>

        <div class="h-full flex flex-col justify-end p-6 sm:p-10 lg:p-14">
          <div class="max-w-[780px]" data-reveal-group>
            <span class="ui-chip ui-chip--glass mb-5"><span class="w-1.5 h-1.5 rounded-full bg-leaf"></span><?php esc_html_e('Cung cấp & lắp đặt toàn quốc', 'ledmofan'); ?></span>
            <h1 id="hero-title" class="ui-display !text-white">
              <?php esc_html_e('Màn hình LED', 'ledmofan'); ?><br>
              <span class="text-white/70"><?php esc_html_e('cho không gian thật.', 'ledmofan'); ?></span>
            </h1>
            <p class="mt-5 text-[16px] sm:text-[18px] leading-relaxed text-white/75 max-w-[520px]">
              <?php esc_html_e('Tư vấn, thiết kế 3D và thi công trọn gói màn hình LED, màn hình ghép.', 'ledmofan'); ?>
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
              <a href="<?php echo esc_url($urls['contact']); ?>" class="ui-btn ui-btn--primary">
                <?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i>
              </a>
              <a href="<?php echo esc_url($urls['led']); ?>" class="ui-btn ui-btn--glass"><?php esc_html_e('Xem sản phẩm', 'ledmofan'); ?></a>
            </div>
          </div>
        </div>
      </div>

      <!-- Trust strip -->
      <ul class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-3" data-reveal-group>
        <?php foreach ($promises as $promise): ?>
          <li class="ui-card !shadow-none flex items-center gap-3 px-4 sm:px-5 h-[68px]">
            <span class="grid place-items-center w-9 h-9 rounded-xl bg-brand-50 text-brand-600 shrink-0"><i class="ph <?php echo esc_attr($promise['icon']); ?> text-[20px]" aria-hidden="true"></i></span>
            <span class="text-[14px] sm:text-[15px] font-medium text-ui-ink leading-tight"><?php echo esc_html($promise['title']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ═══ CATEGORIES ═══ -->
  <?php if ($categories): ?>
  <section class="ui-section" aria-labelledby="cat-title">
    <div class="ui-container">
      <div class="ui-section-head" data-reveal>
        <div>
          <p class="ui-eyebrow"><?php esc_html_e('Danh mục', 'ledmofan'); ?></p>
          <h2 id="cat-title" class="ui-h2"><?php esc_html_e('Chọn theo loại màn hình', 'ledmofan'); ?></h2>
        </div>
        <a href="<?php echo esc_url($urls['led']); ?>" class="ui-link hidden sm:inline-flex"><?php esc_html_e('Tất cả sản phẩm', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
      </div>

      <div class="ui-scroller auto-cols-[44%] sm:auto-cols-[30%] lg:grid-flow-row lg:grid-cols-6 lg:overflow-visible lg:p-0 lg:m-0" data-reveal-group>
        <?php foreach ($categories as $category): ?>
          <a href="<?php echo esc_url($category['url']); ?>" class="group ui-zoom block">
            <div class="ui-media aspect-square rounded-[22px]">
              <?php if ($category['image']): ?>
                <?php echo $attachment($category['image'], 'medium_large', '', '(max-width: 640px) 44vw, (max-width: 1024px) 30vw, 200px', $category['name']); ?>
              <?php else: ?>
                <img src="<?php echo esc_url($category['asset']); ?>" alt="<?php echo esc_attr($category['name']); ?>" sizes="(max-width: 640px) 44vw, (max-width: 1024px) 30vw, 200px" loading="lazy" decoding="async">
              <?php endif; ?>
            </div>
            <div class="mt-3 px-1">
              <h3 class="text-[15px] font-medium text-ui-ink group-hover:text-brand-600 transition-colors duration-200"><?php echo esc_html($category['name']); ?></h3>
              <p class="text-[13px] text-ui-muted mt-0.5"><?php echo esc_html(sprintf(_n('%d sản phẩm', '%d sản phẩm', $category['count'], 'ledmofan'), $category['count'])); ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ═══ PRODUCT LINES (studio renders) ═══ -->
  <section class="ui-section !pt-0" aria-labelledby="lines-title">
    <div class="ui-container">
      <h2 id="lines-title" class="sr-only"><?php esc_html_e('Dòng sản phẩm chính', 'ledmofan'); ?></h2>
      <div class="grid lg:grid-cols-2 gap-4" data-reveal-group>
        <?php foreach ($lines as $index => $line): ?>
          <a href="<?php echo esc_url($line['url']); ?>"
             class="group ui-zoom ui-card ui-card--hover overflow-hidden flex <?php echo !empty($line['big']) ? 'lg:row-span-2 flex-col' : 'flex-row items-center'; ?>">
            <div class="p-6 sm:p-8 <?php echo !empty($line['big']) ? '' : 'flex-1'; ?>">
              <h3 class="ui-h3 <?php echo !empty($line['big']) ? '!text-[clamp(1.5rem,1.2rem+1vw,2rem)]' : ''; ?>"><?php echo esc_html($line['title']); ?></h3>
              <p class="mt-2 text-[15px] text-ui-muted"><?php echo esc_html($line['text']); ?></p>
              <span class="ui-link mt-5 !text-[14px]"><?php esc_html_e('Khám phá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></span>
            </div>
            <div class="ui-media !bg-transparent <?php echo !empty($line['big']) ? 'flex-1 min-h-[280px] lg:min-h-[420px]' : 'w-[42%] sm:w-[46%] self-stretch'; ?>">
              <img src="<?php echo esc_url($img . $line['image']); ?>" alt="<?php echo esc_attr($line['title']); ?>"
                   sizes="<?php echo !empty($line['big']) ? '(max-width: 1024px) 100vw, 620px' : '(max-width: 1024px) 46vw, 290px'; ?>"
                   loading="lazy" decoding="async" class="!object-contain p-4 sm:p-6 mix-blend-multiply">
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═══ FEATURED PRODUCTS ═══ -->
  <?php if ($products): ?>
  <section class="ui-section bg-white" aria-labelledby="products-title">
    <div class="ui-container">
      <div class="ui-section-head" data-reveal>
        <div>
          <p class="ui-eyebrow"><?php esc_html_e('Nổi bật', 'ledmofan'); ?></p>
          <h2 id="products-title" class="ui-h2"><?php esc_html_e('Sản phẩm được chọn nhiều', 'ledmofan'); ?></h2>
        </div>
        <a href="<?php echo esc_url($urls['led']); ?>" class="ui-link hidden sm:inline-flex"><?php esc_html_e('Xem tất cả', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
      </div>

      <div class="ui-scroller auto-cols-[78%] sm:auto-cols-[44%] lg:grid-flow-row lg:grid-cols-4 lg:overflow-visible lg:p-0 lg:m-0 lg:gap-x-5 lg:gap-y-10" data-reveal-group>
        <?php foreach ($products as $product): ?>
          <a href="<?php echo esc_url($product['url']); ?>" class="group ui-zoom block">
            <div class="ui-media aspect-[4/3.4] rounded-[22px]">
              <?php echo $attachment($product['image'], 'medium_large', '', '(max-width: 640px) 78vw, (max-width: 1024px) 44vw, 300px', $product['title']); ?>
              <?php if ($product['pitch']): ?>
                <span class="ui-chip absolute top-3 left-3 !h-7 !bg-white/90 backdrop-blur"><?php echo esc_html($product['pitch']); ?></span>
              <?php endif; ?>
            </div>
            <div class="mt-4 px-1">
              <?php if ($product['category']): ?>
                <p class="text-[12.5px] text-ui-muted"><?php echo esc_html($product['category']); ?></p>
              <?php endif; ?>
              <h3 class="mt-1 text-[16px] leading-snug font-medium text-ui-ink line-clamp-2 min-h-[2.75em] group-hover:text-brand-600 transition-colors duration-200"><?php echo esc_html($product['title']); ?></h3>
              <span class="mt-3 inline-flex items-center gap-1.5 text-[14px] font-medium text-brand-600"><?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow transition-transform duration-450 ease-out group-hover:translate-x-1" aria-hidden="true"></i></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ═══ SOLUTIONS (bento) ═══ -->
  <section class="ui-section" aria-labelledby="solutions-title">
    <div class="ui-container">
      <div class="ui-section-head" data-reveal>
        <div>
          <p class="ui-eyebrow"><?php esc_html_e('Giải pháp', 'ledmofan'); ?></p>
          <h2 id="solutions-title" class="ui-h2"><?php esc_html_e('Đúng màn hình cho từng không gian', 'ledmofan'); ?></h2>
        </div>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 auto-rows-[180px] sm:auto-rows-[220px] lg:auto-rows-[250px] gap-3 sm:gap-4" data-reveal-group="scale">
        <?php foreach ($solutions as $index => $solution): ?>
          <a href="<?php echo esc_url($solution['url']); ?>"
             class="group ui-zoom relative overflow-hidden rounded-[22px] sm:rounded-3xl bg-ui-night <?php echo esc_attr($solution['span']); ?> <?php echo $index === 0 ? 'col-span-2 row-span-2' : ''; ?>">
            <div class="ui-media absolute inset-0 !bg-ui-night">
              <img src="<?php echo esc_url($img . $solution['image']); ?>" alt="" loading="lazy" decoding="async" class="<?php echo esc_attr($solution['position'] ?? ''); ?>"
                   sizes="<?php echo esc_attr($solution['sizes'] ?? '(max-width: 1024px) 50vw, 320px'); ?>">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6 flex items-end justify-between gap-3">
              <h3 class="text-white font-medium <?php echo !empty($solution['big']) ? 'text-[22px] sm:text-[28px] tracking-tight' : 'text-[15px] sm:text-[18px]'; ?>"><?php echo esc_html($solution['title']); ?></h3>
              <span class="hidden sm:grid place-items-center w-10 h-10 rounded-full bg-white/15 backdrop-blur text-white shrink-0 transition-all duration-450 ease-out group-hover:bg-white group-hover:text-ui-ink">
                <i class="ph ph-arrow-up-right text-[18px]" aria-hidden="true"></i>
              </span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═══ REAL PROJECTS ═══ -->
  <section class="ui-section bg-white" aria-labelledby="projects-title">
    <div class="ui-container">
      <div class="ui-section-head" data-reveal>
        <div>
          <p class="ui-eyebrow"><?php esc_html_e('Công trình', 'ledmofan'); ?></p>
          <h2 id="projects-title" class="ui-h2"><?php esc_html_e('Dự án Mofan đã thi công', 'ledmofan'); ?></h2>
        </div>
        <a href="<?php echo esc_url($urls['projects']); ?>" class="ui-link hidden sm:inline-flex"><?php esc_html_e('Tất cả dự án', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
      </div>

      <div class="ui-scroller auto-cols-[80%] sm:auto-cols-[46%] lg:grid-flow-row lg:grid-cols-4 lg:overflow-visible lg:p-0 lg:m-0" data-reveal-group>
        <?php foreach ($projects as $project): ?>
          <a href="<?php echo esc_url($urls['projects']); ?>" class="group ui-zoom block">
            <div class="ui-media aspect-[4/5] rounded-[22px]">
              <img src="<?php echo esc_url($img . $project['image']); ?>" alt="<?php echo esc_attr($project['title']); ?>" width="800" height="800" loading="lazy" decoding="async">
            </div>
            <h3 class="mt-3 px-1 text-[15px] font-medium text-ui-ink"><?php echo esc_html($project['title']); ?></h3>
          </a>
        <?php endforeach; ?>
      </div>
      <a href="<?php echo esc_url($urls['projects']); ?>" class="ui-link mt-6 sm:hidden"><?php esc_html_e('Tất cả dự án', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
    </div>
  </section>

  <!-- ═══ WHY MOFAN ═══ -->
  <section class="ui-section" aria-labelledby="why-title">
    <div class="ui-container">
      <div class="grid lg:grid-cols-[1fr_1.4fr] gap-10 lg:gap-20 items-start">
        <div data-reveal class="lg:sticky lg:top-28">
          <p class="ui-eyebrow"><?php esc_html_e('Vì sao chọn Mofan', 'ledmofan'); ?></p>
          <h2 id="why-title" class="ui-h2"><?php esc_html_e('Một đầu mối, từ khảo sát đến bảo hành.', 'ledmofan'); ?></h2>
          <a href="<?php echo esc_url($urls['about']); ?>" class="ui-btn ui-btn--light mt-8"><?php esc_html_e('Về LED Mofan', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
        </div>
        <ul class="grid grid-cols-2 gap-3 sm:gap-4" data-reveal-group>
          <?php foreach ($promises as $promise): ?>
            <li class="ui-card p-5 sm:p-8">
              <span class="grid place-items-center w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-brand-50 text-brand-600"><i class="ph <?php echo esc_attr($promise['icon']); ?> text-[24px] sm:text-[26px]" aria-hidden="true"></i></span>
              <h3 class="ui-h3 mt-5 sm:mt-6 !text-[16px] sm:!text-[20px]"><?php echo esc_html($promise['title']); ?></h3>
              <p class="mt-2 text-[13.5px] sm:text-[15px] text-ui-muted"><?php echo esc_html($promise['text']); ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <!-- ═══ ARTICLES (only LED Mofan categories) ═══ -->
  <?php if ($articles): ?>
  <section class="ui-section !pt-0" aria-labelledby="news-title">
    <div class="ui-container">
      <div class="ui-section-head" data-reveal>
        <div>
          <p class="ui-eyebrow"><?php esc_html_e('Tin tức', 'ledmofan'); ?></p>
          <h2 id="news-title" class="ui-h2"><?php esc_html_e('Kiến thức & cập nhật', 'ledmofan'); ?></h2>
        </div>
        <a href="<?php echo esc_url($urls['blog']); ?>" class="ui-link hidden sm:inline-flex"><?php esc_html_e('Xem tất cả', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
      </div>
      <div class="grid md:grid-cols-3 gap-6" data-reveal-group>
        <?php foreach ($articles as $article): ?>
          <a href="<?php echo esc_url($article['url']); ?>" class="group ui-zoom block">
            <div class="ui-media aspect-[16/10] rounded-[22px]"><?php echo $attachment($article['image'], 'medium_large', '', '(max-width: 768px) 100vw, 400px'); ?></div>
            <p class="mt-4 text-[13px] text-ui-muted"><?php echo esc_html($article['date']); ?></p>
            <h3 class="mt-1 text-[17px] font-medium leading-snug text-ui-ink line-clamp-2 group-hover:text-brand-600 transition-colors duration-200"><?php echo esc_html($article['title']); ?></h3>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ═══ CTA ═══ -->
  <section class="pb-[var(--ui-section)]" aria-labelledby="cta-title">
    <div class="ui-container">
      <div class="relative overflow-hidden rounded-[28px] sm:rounded-4xl px-6 py-12 sm:px-14 sm:py-16 text-white" style="background: var(--ui-brand-grad);" data-reveal="scale">
        <div class="absolute -right-24 -top-24 w-[420px] h-[420px] rounded-full bg-white/15 blur-3xl" aria-hidden="true"></div>
        <div class="relative grid lg:grid-cols-[1.3fr_1fr] gap-8 items-end">
          <div>
            <h2 id="cta-title" class="ui-h2 !text-white"><?php esc_html_e('Cần tư vấn cấu hình màn hình?', 'ledmofan'); ?></h2>
            <p class="mt-4 text-[16px] sm:text-[18px] text-white/85 max-w-[520px]"><?php esc_html_e('Khảo sát thực tế, thiết kế giải pháp 3D và lập dự toán tối ưu trong 2 giờ.', 'ledmofan'); ?></p>
          </div>
          <div class="flex flex-wrap gap-3 lg:justify-end">
            <a href="<?php echo esc_url($urls['contact']); ?>" class="ui-btn ui-btn--light !shadow-none"><?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
            <a href="<?php echo esc_url($hotline_tel); ?>" class="ui-btn"><i class="ph ph-phone" aria-hidden="true"></i>0931.056.111</a>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php $this->renderFooter($footer_type ?? 'default'); ?>
