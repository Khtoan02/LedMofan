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
      <div class="<?php echo $wide ? 'ui-prose max-w-none' : 'ui-card p-6 sm:p-12 ui-prose max-w-[880px] mx-auto'; ?>">
        <?php echo apply_filters('the_content', $page['content'] ?? ''); ?>
        <?php wp_link_pages(); ?>
      </div>
    </div>
  </section>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
