<?php
/**
 * Generic page — light UI.
 *
 * @var array $page {id,title,content,thumbnail}
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$wide = !empty($wide);
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'title'  => esc_html($page['title'] ?? ''),
      'crumbs' => [[$page['title'] ?? '', null]],
      'image'  => $wide ? ($page['thumbnail'] ?? '') : '',
      'compact' => true,
  ]); ?>

  <section class="pb-[var(--ui-section)] pt-6">
    <div class="ui-container">
      <?php if (!$wide && !empty($page['thumbnail'])): ?>
        <div class="ui-media rounded-[24px] sm:rounded-4xl aspect-[16/8] mb-12" data-reveal="scale"><img src="<?php echo esc_url($page['thumbnail']); ?>" alt="" fetchpriority="high"></div>
      <?php endif; ?>
      <?php if (ledmofan_is_legacy_content($page['content'] ?? '')): ?>
        <?php ledmofan_render_legacy_content($page['content']); ?>
      <?php elseif (trim(wp_strip_all_tags(strip_shortcodes((string) ($page['content'] ?? '')))) !== '' || has_shortcode((string) ($page['content'] ?? ''), 'contact-form-7')): ?>
        <div class="<?php echo $wide ? 'ui-prose max-w-none' : 'ui-card p-6 sm:p-12 ui-prose max-w-[880px] mx-auto'; ?>">
          <?php echo apply_filters('the_content', $page['content'] ?? ''); ?>
          <?php wp_link_pages(); ?>
        </div>
      <?php else: ?>
        <div class="ui-card p-10 sm:p-14 text-center max-w-[880px] mx-auto" data-reveal>
          <span class="grid place-items-center w-14 h-14 mx-auto rounded-2xl bg-brand-50 text-brand-600"><i class="ph ph-article text-[28px]" aria-hidden="true"></i></span>
          <h2 class="ui-h3 mt-6"><?php esc_html_e('Nội dung đang được cập nhật', 'ledmofan'); ?></h2>
          <p class="mt-2 text-[15px] text-ui-muted"><?php esc_html_e('Vui lòng quay lại sau hoặc liên hệ LEDMofan để được tư vấn trực tiếp.', 'ledmofan'); ?></p>
          <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a class="ui-btn ui-btn--light" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Về trang chủ', 'ledmofan'); ?></a>
            <a class="ui-btn ui-btn--primary" href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>"><?php esc_html_e('Liên hệ', 'ledmofan'); ?></a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
