<?php
/**
 * Job detail — a "job" post (or a page using this layout).
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$brand = ledmofan_brand();
$post_id = get_queried_object_id();
$meta = [
    ['ph-buildings', __('Phòng ban', 'ledmofan'), get_post_meta($post_id, 'job_department', true)],
    ['ph-map-pin',   __('Địa điểm', 'ledmofan'),  get_post_meta($post_id, 'job_location', true)],
    ['ph-clock',     __('Hình thức', 'ledmofan'), get_post_meta($post_id, 'job_type', true)],
    ['ph-wallet',    __('Mức lương', 'ledmofan'), get_post_meta($post_id, 'job_salary', true)],
];
$meta = array_filter($meta, static function ($item) { return trim((string) $item[2]) !== ''; });
$content = $post_id ? apply_filters('the_content', get_post_field('post_content', $post_id)) : '';
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Tuyển dụng', 'ledmofan'),
      'title'   => esc_html(get_the_title($post_id)),
      'crumbs'  => [[__('Tuyển dụng', 'ledmofan'), ledmofan_managed_page_url('careers')], [get_the_title($post_id), null]],
  ]); ?>

  <section class="pb-[var(--ui-section)] pt-4">
    <div class="ui-container grid lg:grid-cols-[1fr_360px] gap-8 lg:gap-14 items-start">
      <article class="ui-card p-6 sm:p-10">
        <?php if ($content): ?><div class="ui-prose"><?php echo $content; ?></div>
        <?php else: ?><p class="text-ui-muted"><?php esc_html_e('Mô tả công việc đang được cập nhật.', 'ledmofan'); ?></p><?php endif; ?>
      </article>
      <aside class="grid gap-4 lg:sticky lg:top-28">
        <?php if ($meta): ?>
          <ul class="ui-card p-6 grid gap-4">
            <?php foreach ($meta as [$icon, $label, $value]): ?>
              <li class="flex gap-3"><i class="ph <?php echo esc_attr($icon); ?> text-[20px] text-brand-600" aria-hidden="true"></i><span><span class="block text-[13px] text-ui-muted"><?php echo esc_html($label); ?></span><span class="block text-[15px] font-medium text-ui-ink"><?php echo esc_html($value); ?></span></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <a href="mailto:<?php echo esc_attr($brand['email']); ?>?subject=<?php echo rawurlencode(sprintf(__('Ứng tuyển: %s', 'ledmofan'), get_the_title($post_id))); ?>" class="ui-btn ui-btn--primary w-full"><?php esc_html_e('Ứng tuyển ngay', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
        <a href="<?php echo esc_url($brand['hotline_tel']); ?>" class="ui-btn ui-btn--light w-full"><i class="ph ph-phone" aria-hidden="true"></i><?php echo esc_html($brand['hotline']); ?></a>
      </aside>
    </div>
  </section>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
