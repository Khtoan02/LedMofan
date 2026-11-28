<?php
/**
 * About LEDMofan — real story, mission and values (app/Config/brand.php).
 *
 * @var array $page
 * @var array $projects
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$brand = ledmofan_brand();
$img = get_template_directory_uri() . '/assets/images/real/';
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => sprintf(__('Thành lập từ năm %d', 'ledmofan'), $brand['founded']),
      'title'   => esc_html($brand['tagline']),
      'lead'    => $brand['description'],
      'crumbs'  => [[$page['title'] ?? __('Giới thiệu', 'ledmofan'), null]],
      'image'   => $img . 'du-an-fpt-soc-trang.webp',
      'image_alt' => __('Màn hình LED P3 trong nhà LEDMofan lắp đặt tại Trường FPT Sóc Trăng', 'ledmofan'),
  ]); ?>

  <!-- Story -->
  <section class="ui-section">
    <div class="ui-container grid lg:grid-cols-[1fr_1.1fr] gap-10 lg:gap-20 items-start">
      <div data-reveal class="lg:sticky lg:top-28">
        <p class="ui-eyebrow"><?php esc_html_e('Câu chuyện', 'ledmofan'); ?></p>
        <h2 class="ui-h2"><?php esc_html_e('Kiến tạo di sản bằng công nghệ hiển thị', 'ledmofan'); ?></h2>
      </div>
      <div class="grid gap-6" data-reveal-group>
        <?php foreach ($brand['story'] as $index => $paragraph): ?>
          <p class="<?php echo $index === 0 ? 'text-[clamp(1.25rem,1.1rem+.6vw,1.6rem)] leading-snug text-ui-ink font-medium tracking-tight' : 'text-[17px] leading-relaxed text-ui-body'; ?>"><?php echo esc_html($paragraph); ?></p>
        <?php endforeach; ?>
        <blockquote class="mt-2 rounded-[24px] bg-white p-6 sm:p-8 shadow-soft">
          <i class="ph ph-quotes text-[28px] text-brand-500" aria-hidden="true"></i>
          <p class="mt-3 text-[18px] sm:text-[20px] leading-snug font-medium text-ui-ink tracking-tight"><?php echo esc_html($brand['mission']); ?></p>
        </blockquote>
      </div>
    </div>
  </section>

  <!-- Ecosystem -->
  <section class="ui-section bg-white">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Hệ sinh thái', 'ledmofan'), __('Bốn giải pháp, một đầu mối', 'ledmofan')); ?>
      <?php ledmofan_ui_feature_grid($brand['ecosystem']); ?>
    </div>
  </section>

  <!-- Values -->
  <section class="ui-section">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Tuyên ngôn về chất lượng', 'ledmofan'), __('Ba giá trị cốt lõi', 'ledmofan')); ?>
      <ol class="grid md:grid-cols-3 gap-3 sm:gap-4" data-reveal-group>
        <?php foreach ($brand['values'] as $index => $value): ?>
          <li class="ui-card p-7 sm:p-9">
            <span class="text-[44px] font-semibold tracking-tight text-transparent bg-clip-text" style="background-image: var(--ui-brand-grad);"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
            <h3 class="ui-h3 mt-6"><?php echo esc_html($value['title']); ?></h3>
            <p class="mt-2 text-[15px] text-ui-muted leading-relaxed"><?php echo esc_html($value['text']); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- Process -->
  <section class="ui-section bg-white">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Quy trình', 'ledmofan'), __('Trăm nghe không bằng một thấy', 'ledmofan')); ?>
      <?php ledmofan_ui_process($brand['process']); ?>
    </div>
  </section>

  <?php ledmofan_ui_page_content($page ?? []); ?>

  <!-- Projects -->
  <?php if (!empty($projects)): ?>
  <section class="ui-section">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Dự án đã thi công', 'ledmofan'), __('Công trình thực tế', 'ledmofan'), __('Tất cả dự án', 'ledmofan'), ledmofan_url_for_slug($brand['projects_url_slug'])); ?>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-10" data-reveal-group>
        <?php foreach ($projects as $project) { ledmofan_ui_project_card($project, '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 410px'); } ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Offices -->
  <section class="ui-section !pt-0">
    <div class="ui-container grid md:grid-cols-2 gap-3 sm:gap-4" data-reveal-group>
      <?php foreach ($brand['offices'] as $office): ?>
        <div class="ui-card p-6 sm:p-8 flex gap-4">
          <span class="grid place-items-center w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 shrink-0"><i class="ph ph-map-pin text-[24px]" aria-hidden="true"></i></span>
          <div>
            <h3 class="text-[16px] font-semibold text-ui-ink"><?php echo esc_html($office['label']); ?></h3>
            <p class="mt-1 text-[15px] text-ui-muted"><?php echo esc_html($office['address']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php ledmofan_ui_cta(['title' => __('Khởi tạo không gian tương lai ngay hôm nay', 'ledmofan'), 'text' => __('Nhận tư vấn chuyên sâu cùng kỹ sư LEDMofan — khảo sát miễn phí.', 'ledmofan')]); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
