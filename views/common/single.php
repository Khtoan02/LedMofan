<?php
/**
 * Article — light UI. Also used by single-editorial (no sidebar).
 *
 * @var array $post {id,title,content,excerpt,date,author,categories[{name,link}],thumbnail}
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');

$post_id = (int) ($post['id'] ?? 0);
$editorial = !empty($editorial);
$categories = $post['categories'] ?? [];
$crumbs = [[__('Tin tức', 'ledmofan'), ledmofan_managed_page_url('blog')]];
if ($categories) {
    $crumbs[] = [$categories[0]['name'], $categories[0]['link']];
}
$crumbs[] = [$post['title'], null];

$words = count(preg_split('/\s+/u', trim(wp_strip_all_tags((string) $post['content'])), -1, PREG_SPLIT_NO_EMPTY));
$minutes = max(1, (int) ceil($words / 220));

// FAQ from post meta only.
$faq_items = $post_id ? get_post_meta($post_id, 'post_faq_items', true) : [];
$faq_items = is_array($faq_items) ? array_values(array_filter($faq_items, static function ($item) { return !empty($item['question']); })) : [];

// Related: same category, LEDMofan posts only.
$related = [];
if ($post_id && $categories) {
    $cat_ids = wp_get_post_categories($post_id);
    $related_query = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => [$post_id], 'category__in' => $cat_ids, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
    while ($related_query->have_posts()) {
        $related_query->the_post();
        $related[] = ['title' => get_the_title(), 'permalink' => get_permalink(), 'image_id' => (int) get_post_thumbnail_id(), 'date' => get_the_date('d/m/Y')];
    }
    wp_reset_postdata();
}

$meta = '<p class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-[14px] text-ui-muted">'
    . '<span>' . esc_html($post['date'] ?? '') . '</span><span aria-hidden="true">·</span>'
    . '<span>' . esc_html(sprintf(__('%d phút đọc', 'ledmofan'), $minutes)) . '</span></p>';
?>
<main id="primary" class="overflow-x-clip">
  <article>
    <?php ledmofan_ui_page_hero([
        'eyebrow' => $categories[0]['name'] ?? '',
        'title'   => esc_html($post['title']),
        'crumbs'  => $crumbs,
        'meta'    => $meta,
        'compact' => true,
    ]); ?>

    <?php if (!empty($post['thumbnail'])): ?>
      <div class="ui-container mt-4">
        <div class="ui-media rounded-[24px] sm:rounded-4xl aspect-[16/8.5]" data-reveal="scale">
          <?php echo $post_id && has_post_thumbnail($post_id)
              ? get_the_post_thumbnail($post_id, 'full', ['sizes' => '(max-width: 1360px) 100vw, 1280px', 'fetchpriority' => 'high', 'alt' => esc_attr($post['title'])])
              : '<img src="' . esc_url($post['thumbnail']) . '" alt="" fetchpriority="high">'; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="ui-container py-[calc(var(--ui-section)*.7)]">
      <div class="<?php echo $editorial ? 'max-w-[760px] mx-auto' : 'grid lg:grid-cols-[minmax(0,1fr)_320px] gap-12 lg:gap-16 items-start'; ?>">
        <div class="min-w-0 <?php echo $editorial ? '' : 'max-w-[760px]'; ?>">
          <?php if (!empty($post['excerpt']) && has_excerpt($post_id)): ?>
            <p class="text-[clamp(1.15rem,1.05rem+.4vw,1.35rem)] leading-relaxed text-ui-ink font-medium mb-8"><?php echo esc_html($post['excerpt']); ?></p>
          <?php endif; ?>
          <div class="ui-prose"><?php echo apply_filters('the_content', $post['content']); ?></div>

          <?php if ($faq_items): ?>
            <section class="mt-16">
              <h2 class="ui-h2 !text-[clamp(1.5rem,1.3rem+.8vw,2rem)]"><?php echo esc_html(get_post_meta($post_id, 'post_faq_title', true) ?: __('Câu hỏi thường gặp', 'ledmofan')); ?></h2>
              <div class="mt-6 border-t border-ui-line">
                <?php foreach ($faq_items as $item): ?>
                  <details class="ui-faq"><summary><?php echo esc_html($item['question']); ?><i class="ph ph-plus" aria-hidden="true"></i></summary><div class="ui-faq-body"><?php echo wp_kses_post($item['answer'] ?? ''); ?></div></details>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endif; ?>

          <div class="mt-12 pt-8 border-t border-ui-line flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2"><?php foreach ($categories as $category): ?><a class="ui-chip hover:text-ui-ink" href="<?php echo esc_url($category['link']); ?>"><?php echo esc_html($category['name']); ?></a><?php endforeach; ?></div>
            <a class="ui-link !text-[14px]" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode(get_permalink($post_id)); ?>"><i class="ph ph-facebook-logo" aria-hidden="true"></i><?php esc_html_e('Chia sẻ', 'ledmofan'); ?></a>
          </div>
        </div>

        <?php if (!$editorial): ?>
          <aside class="grid gap-4 lg:sticky lg:top-28">
            <?php $this->renderComponent('widgets/hotline'); ?>
            <?php $this->renderComponent('widgets/recent-projects'); ?>
          </aside>
        <?php endif; ?>
      </div>
    </div>
  </article>

  <?php if ($related): ?>
    <section class="ui-section bg-white">
      <div class="ui-container">
        <?php ledmofan_ui_section_head(__('Đọc tiếp', 'ledmofan'), __('Bài viết liên quan', 'ledmofan')); ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12" data-reveal-group>
          <?php foreach ($related as $item) { $this->renderComponent('blog-card', $item); } ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php ledmofan_ui_cta(['class' => 'py-[var(--ui-section)]']); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
