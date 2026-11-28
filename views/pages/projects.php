<?php
/**
 * Projects — real installations (project posts, else verified list from ledmofan.com).
 *
 * @var array $page
 * @var array $projects
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$projects = $projects ?? [];
$filters = [
    'all'     => __('Tất cả', 'ledmofan'),
    'indoor'  => __('Trong nhà', 'ledmofan'),
    'outdoor' => __('Ngoài trời', 'ledmofan'),
];
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Dự án đã thi công', 'ledmofan'),
      'title'   => esc_html__('Công trình LEDMofan trên toàn quốc', 'ledmofan'),
      'lead'    => __('Trường học, cơ quan, doanh nghiệp và mặt tiền thương mại — mỗi điểm ảnh là một lời cam kết về sự tận tâm.', 'ledmofan'),
      'crumbs'  => [[$page['title'] ?? __('Dự án', 'ledmofan'), null]],
  ]); ?>

  <section class="pb-[var(--ui-section)]" x-data="{ f: 'all' }">
    <div class="ui-container">
      <div class="flex flex-wrap gap-2 mb-8 sm:mb-10" role="tablist" data-reveal>
        <?php foreach ($filters as $key => $label): ?>
          <button type="button" class="ui-pill" :class="f === '<?php echo esc_attr($key); ?>' && 'is-active'" @click="f = '<?php echo esc_attr($key); ?>'"><?php echo esc_html($label); ?></button>
        <?php endforeach; ?>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-10" data-reveal-group>
        <?php foreach ($projects as $index => $project):
          $kind = stripos($project['spec'] ?? '', 'ngoài trời') !== false ? 'outdoor' : 'indoor';
          ?>
          <div x-show="f === 'all' || f === '<?php echo esc_attr($kind); ?>'" x-transition.opacity.duration.400ms>
            <?php ledmofan_ui_project_card($project, '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 410px', $index < 3); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php ledmofan_ui_page_content($page ?? [], 'ui-section bg-white'); ?>
  <?php ledmofan_ui_cta(['title' => __('Dự án tiếp theo có thể là của bạn', 'ledmofan')]); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
