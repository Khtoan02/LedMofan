<?php
/**
 * Installation service — real steps, warranty policy and commitments from ledmofan.com.
 *
 * @var array $page
 * @var array $projects
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$brand = ledmofan_brand();
$warranty = $brand['warranty'];
$img = get_template_directory_uri() . '/assets/images/real/';
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Dịch vụ lắp đặt', 'ledmofan'),
      'title'   => esc_html__('Lắp đặt màn hình LED uy tín, chuyên nghiệp', 'ledmofan'),
      'lead'    => __('Từ khảo sát, tư vấn đến thi công và bảo trì — một đội kỹ sư đồng hành suốt vòng đời màn hình.', 'ledmofan'),
      'crumbs'  => [[$page['title'] ?? __('Dịch vụ', 'ledmofan'), null]],
      'image'   => $img . 'du-an-bui-van-ngo.webp',
      'image_alt' => __('Màn hình LED P2.5 trong nhà LEDMofan lắp đặt tại Công ty Bùi Văn Ngọ', 'ledmofan'),
      'actions' => [[__('Đặt lịch khảo sát', 'ledmofan'), '#lien-he-form', 'primary'], [$brand['hotline'], $brand['hotline_tel'], 'glass']],
      'compact' => true,
  ]); ?>

  <section class="ui-section">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Quy trình', 'ledmofan'), __('06 bước lắp đặt màn hình LED tại LEDMofan', 'ledmofan')); ?>
      <?php ledmofan_ui_process($brand['install_steps']); ?>
    </div>
  </section>

  <section class="ui-section bg-white">
    <div class="ui-container grid lg:grid-cols-2 gap-10 lg:gap-16 items-start">
      <div data-reveal>
        <p class="ui-eyebrow"><?php esc_html_e('Chính sách bảo hành', 'ledmofan'); ?></p>
        <h2 class="ui-h2"><?php esc_html_e('Bảo hành 18–36 tháng, có mặt trong 36 giờ', 'ledmofan'); ?></h2>
        <p class="ui-lead mt-4"><?php echo esc_html($warranty['term']); ?> <?php echo esc_html($warranty['response']); ?></p>
        <a href="<?php echo esc_url(ledmofan_url_for_slug('chinh-sach-bao-hanh')); ?>" class="ui-btn ui-btn--light mt-8"><?php esc_html_e('Xem chính sách đầy đủ', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
      </div>
      <div class="grid sm:grid-cols-2 gap-3 sm:gap-4" data-reveal-group>
        <div class="ui-card !bg-ui-bg !shadow-none p-6">
          <p class="flex items-center gap-2 text-[15px] font-semibold text-ui-ink"><i class="ph ph-check-circle text-[20px] text-brand-600" aria-hidden="true"></i><?php esc_html_e('Được bảo hành', 'ledmofan'); ?></p>
          <ul class="mt-4 grid gap-2.5 text-[14.5px] text-ui-body"><?php foreach ($warranty['covered'] as $item) echo '<li>' . esc_html($item) . '</li>'; ?></ul>
        </div>
        <div class="ui-card !bg-ui-bg !shadow-none p-6">
          <p class="flex items-center gap-2 text-[15px] font-semibold text-ui-ink"><i class="ph ph-x-circle text-[20px] text-ui-muted" aria-hidden="true"></i><?php esc_html_e('Không áp dụng', 'ledmofan'); ?></p>
          <ul class="mt-4 grid gap-2.5 text-[14.5px] text-ui-body"><?php foreach ($warranty['excluded'] as $item) echo '<li>' . esc_html($item) . '</li>'; ?></ul>
        </div>
      </div>
    </div>
  </section>

  <section class="ui-section">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Cam kết', 'ledmofan'), __('Vì sao nên chọn LEDMofan?', 'ledmofan')); ?>
      <?php ledmofan_ui_feature_grid($brand['reasons'], 'sm:grid-cols-2 lg:grid-cols-5'); ?>
    </div>
  </section>

  <?php if (!empty($projects)): ?>
  <section class="ui-section bg-white">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Hình ảnh thi công', 'ledmofan'), __('Công trình LEDMofan đã lắp đặt', 'ledmofan'), __('Tất cả dự án', 'ledmofan'), ledmofan_url_for_slug($brand['projects_url_slug'])); ?>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-10" data-reveal-group>
        <?php foreach ($projects as $project) { ledmofan_ui_project_card($project, '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 410px'); } ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php ledmofan_ui_page_content($page ?? []); ?>

  <section class="pb-[var(--ui-section)] <?php echo empty($page['content']) ? 'pt-[var(--ui-section)]' : ''; ?>">
    <div class="ui-container grid lg:grid-cols-[1fr_1.15fr] gap-8 lg:gap-14 items-center">
      <div data-reveal>
        <p class="ui-eyebrow"><?php esc_html_e('Khảo sát miễn phí', 'ledmofan'); ?></p>
        <h2 class="ui-h2"><?php esc_html_e('Đặt lịch khảo sát tận nơi', 'ledmofan'); ?></h2>
        <p class="ui-lead mt-4"><?php esc_html_e('Để lại thông tin, kỹ sư LEDMofan sẽ liên hệ để khảo sát mặt bằng và tư vấn cấu hình phù hợp.', 'ledmofan'); ?></p>
      </div>
      <div data-reveal="scale"><?php ledmofan_contact_form(['title' => __('Đăng ký khảo sát', 'ledmofan')]); ?></div>
    </div>
  </section>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
