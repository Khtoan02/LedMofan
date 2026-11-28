<?php
/**
 * Careers — open positions from the "Tuyển dụng" post type.
 *
 * @var array $page
 * @var array $jobs
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$brand = ledmofan_brand();
$jobs = $jobs ?? [];
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Tuyển dụng', 'ledmofan'),
      'title'   => esc_html__('Cùng LEDMofan thắp sáng những không gian mới', 'ledmofan'),
      'lead'    => __('Gia nhập đội ngũ kỹ sư và chuyên viên đồng hành cùng khách hàng từ khảo sát đến bàn giao.', 'ledmofan'),
      'crumbs'  => [[$page['title'] ?? __('Tuyển dụng', 'ledmofan'), null]],
  ]); ?>

  <section class="pb-[var(--ui-section)] pt-6">
    <div class="ui-container">
      <?php if ($jobs): ?>
        <ul class="grid gap-3" data-reveal-group>
          <?php foreach ($jobs as $job): ?>
            <li>
              <a href="<?php echo esc_url($job['url']); ?>" class="group ui-card ui-card--hover flex flex-col sm:flex-row sm:items-center gap-4 p-6 sm:p-7">
                <div class="flex-1 min-w-0">
                  <?php if ($job['department']): ?><p class="text-[13px] text-brand-600 font-medium"><?php echo esc_html($job['department']); ?></p><?php endif; ?>
                  <h2 class="mt-1 text-[19px] font-semibold tracking-tight text-ui-ink group-hover:text-brand-600 transition-colors"><?php echo esc_html($job['title']); ?></h2>
                  <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-[14px] text-ui-muted">
                    <?php if ($job['location']): ?><span class="inline-flex items-center gap-1.5"><i class="ph ph-map-pin" aria-hidden="true"></i><?php echo esc_html($job['location']); ?></span><?php endif; ?>
                    <?php if ($job['type']): ?><span class="inline-flex items-center gap-1.5"><i class="ph ph-clock" aria-hidden="true"></i><?php echo esc_html($job['type']); ?></span><?php endif; ?>
                    <?php if ($job['salary']): ?><span class="inline-flex items-center gap-1.5"><i class="ph ph-wallet" aria-hidden="true"></i><?php echo esc_html($job['salary']); ?></span><?php endif; ?>
                  </p>
                </div>
                <span class="ui-btn ui-btn--light ui-btn--sm shrink-0"><?php esc_html_e('Xem chi tiết', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <div class="ui-card p-10 sm:p-14 text-center" data-reveal>
          <span class="grid place-items-center w-14 h-14 mx-auto rounded-2xl bg-brand-50 text-brand-600"><i class="ph ph-briefcase text-[28px]" aria-hidden="true"></i></span>
          <h2 class="ui-h3 mt-6"><?php esc_html_e('Hiện chưa có vị trí đang tuyển', 'ledmofan'); ?></h2>
          <p class="mt-2 text-[15px] text-ui-muted max-w-md mx-auto"><?php esc_html_e('Bạn vẫn có thể gửi hồ sơ để LEDMofan liên hệ khi có vị trí phù hợp.', 'ledmofan'); ?></p>
          <a href="mailto:<?php echo esc_attr($brand['email']); ?>?subject=<?php echo rawurlencode(__('Ứng tuyển LEDMofan', 'ledmofan')); ?>" class="ui-btn ui-btn--primary mt-8"><?php esc_html_e('Gửi hồ sơ', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <?php ledmofan_ui_page_content($page ?? [], 'ui-section bg-white'); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
