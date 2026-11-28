<?php
/**
 * Service quality commitment — built from LEDMofan's stated values and promises.
 *
 * @var array $page
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$brand = ledmofan_brand();
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Cam kết', 'ledmofan'),
      'title'   => esc_html($page['title'] ?? __('Cam kết chất lượng dịch vụ', 'ledmofan')),
      'lead'    => __('Sự hài lòng của bạn không phải là đích đến, mà là la bàn dẫn lối.', 'ledmofan'),
      'crumbs'  => [[$page['title'] ?? __('Cam kết chất lượng', 'ledmofan'), null]],
  ]); ?>

  <section class="pb-[var(--ui-section)] pt-6">
    <div class="ui-container"><?php ledmofan_ui_feature_grid($brand['promises']); ?></div>
  </section>

  <section class="ui-section bg-white">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Tuyên ngôn về chất lượng', 'ledmofan'), __('Điều LEDMofan giữ vững trong mọi dự án', 'ledmofan')); ?>
      <?php ledmofan_ui_feature_grid(array_map(static function ($value) { return ['icon' => 'ph-check-circle', 'title' => $value['title'], 'text' => $value['text']]; }, $brand['values']), 'md:grid-cols-3'); ?>
    </div>
  </section>

  <section class="ui-section">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Quy trình', 'ledmofan'), __('Minh bạch ở từng bước', 'ledmofan')); ?>
      <?php ledmofan_ui_process($brand['process']); ?>
    </div>
  </section>

  <?php ledmofan_ui_page_content($page ?? [], 'ui-section bg-white'); ?>
  <?php ledmofan_ui_cta(); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
