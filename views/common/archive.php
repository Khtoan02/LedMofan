<?php
/**
 * Post archive / search results — light UI.
 *
 * @var array  $posts [{title,excerpt,permalink,date,thumbnail,category}]
 * @var string $title
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$posts = $posts ?? [];
$is_search = is_search();
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => $is_search ? __('Tìm kiếm', 'ledmofan') : __('Tin tức', 'ledmofan'),
      'title'   => esc_html(wp_strip_all_tags($title ?? '')),
      'crumbs'  => [[wp_strip_all_tags($title ?? ''), null]],
      'compact' => true,
  ]); ?>

  <section class="pb-[var(--ui-section)] pt-4">
    <div class="ui-container">
      <?php if ($is_search): ?>
        <form class="ui-search-box !h-14 mb-12 max-w-[640px] !shadow-none" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
          <i class="ph ph-magnifying-glass text-[20px] text-ui-muted" aria-hidden="true"></i>
          <label class="sr-only" for="archive-search"><?php esc_html_e('Tìm kiếm', 'ledmofan'); ?></label>
          <input id="archive-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>">
          <button class="ui-btn ui-btn--primary ui-btn--sm" type="submit"><?php esc_html_e('Tìm', 'ledmofan'); ?></button>
        </form>
      <?php endif; ?>

      <?php if ($posts): ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12" data-reveal-group>
          <?php foreach ($posts as $item) {
              $this->renderComponent('blog-card', [
                  'title' => $item['title'], 'permalink' => $item['permalink'], 'thumbnail' => $item['thumbnail'],
                  'image_id' => (int) get_post_thumbnail_id($item['id'] ?? 0), 'date' => $item['date'],
                  'category' => wp_strip_all_tags((string) ($item['category'] ?? '')),
              ]);
          } ?>
        </div>
        <?php ledmofan_ui_pagination(); ?>
      <?php else: ?>
        <div class="ui-card p-10 sm:p-14 text-center" data-reveal>
          <span class="grid place-items-center w-14 h-14 mx-auto rounded-2xl bg-brand-50 text-brand-600"><i class="ph ph-magnifying-glass text-[28px]" aria-hidden="true"></i></span>
          <h2 class="ui-h3 mt-6"><?php esc_html_e('Không tìm thấy kết quả phù hợp', 'ledmofan'); ?></h2>
          <p class="mt-2 text-[15px] text-ui-muted"><?php esc_html_e('Thử từ khoá khác hoặc liên hệ để được tư vấn trực tiếp.', 'ledmofan'); ?></p>
          <a class="ui-btn ui-btn--primary mt-8" href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>"><?php esc_html_e('Liên hệ tư vấn', 'ledmofan'); ?></a>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
