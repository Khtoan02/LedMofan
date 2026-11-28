<?php
/**
 * Post category — light UI.
 *
 * @var array  $posts
 * @var string $category_name
 * @var string $description
 */

defined('ABSPATH') || exit;

$title = $category_name ?? '';
$lead = trim(wp_strip_all_tags((string) ($description ?? '')));
$this->renderHeader($header_type ?? 'default');
$posts = $posts ?? [];
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Chuyên mục', 'ledmofan'),
      'title'   => esc_html($title),
      'lead'    => $lead ? wp_trim_words($lead, 30, '…') : '',
      'crumbs'  => [[__('Tin tức', 'ledmofan'), ledmofan_managed_page_url('blog')], [$title, null]],
      'compact' => true,
  ]); ?>
  <section class="pb-[var(--ui-section)] pt-4">
    <div class="ui-container">
      <?php if ($posts): ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12" data-reveal-group>
          <?php foreach ($posts as $item) {
              $this->renderComponent('blog-card', [
                  'title' => $item['title'], 'permalink' => $item['permalink'], 'thumbnail' => $item['thumbnail'] ?? '',
                  'image_id' => (int) get_post_thumbnail_id($item['id'] ?? 0), 'date' => $item['date'] ?? '',
              ]);
          } ?>
        </div>
        <?php ledmofan_ui_pagination(); ?>
      <?php else: ?>
        <div class="ui-card p-10 text-center text-ui-muted" data-reveal><?php esc_html_e('Chuyên mục chưa có bài viết.', 'ledmofan'); ?></div>
      <?php endif; ?>
    </div>
  </section>
  <?php ledmofan_ui_cta(); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
