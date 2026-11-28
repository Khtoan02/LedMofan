<?php
/**
 * News & knowledge — LEDMofan article categories only.
 *
 * @var array    $page
 * @var array    $posts
 * @var WP_Query $query
 * @var array    $categories
 * @var int      $paged
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$posts = $posts ?? [];
$featured = ($paged ?? 1) === 1 && $posts ? array_shift($posts) : null;
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Tin tức', 'ledmofan'),
      'title'   => esc_html__('Tin tức & kiến thức màn hình LED', 'ledmofan'),
      'lead'    => __('Cập nhật công nghệ hiển thị, kinh nghiệm lựa chọn và dự án mới của LEDMofan.', 'ledmofan'),
      'crumbs'  => [[$page['title'] ?? __('Tin tức', 'ledmofan'), null]],
  ]); ?>

  <section class="pb-[var(--ui-section)]">
    <div class="ui-container">
      <?php if (!empty($categories)): ?>
        <nav class="ui-scroller !grid-flow-col !auto-cols-max !gap-2 mb-10" aria-label="<?php esc_attr_e('Chuyên mục', 'ledmofan'); ?>" data-reveal>
          <span class="ui-pill is-active"><?php esc_html_e('Tất cả', 'ledmofan'); ?></span>
          <?php foreach ($categories as $category): ?><a class="ui-pill" href="<?php echo esc_url($category['url']); ?>"><?php echo esc_html($category['name']); ?></a><?php endforeach; ?>
        </nav>
      <?php endif; ?>

      <?php if ($featured): ?>
        <div class="mb-14" data-reveal><?php $this->renderComponent('blog-card', $featured + ['featured' => true]); ?></div>
      <?php endif; ?>

      <?php if ($posts): ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12" data-reveal-group>
          <?php foreach ($posts as $item) { $this->renderComponent('blog-card', $item); } ?>
        </div>
      <?php elseif (!$featured): ?>
        <div class="ui-card p-10 sm:p-14 text-center" data-reveal>
          <span class="grid place-items-center w-14 h-14 mx-auto rounded-2xl bg-brand-50 text-brand-600"><i class="ph ph-article text-[28px]" aria-hidden="true"></i></span>
          <h2 class="ui-h3 mt-6"><?php esc_html_e('Bài viết đang được cập nhật', 'ledmofan'); ?></h2>
          <p class="mt-2 text-[15px] text-ui-muted"><?php esc_html_e('Quay lại sau để đọc những chia sẻ mới nhất từ LEDMofan.', 'ledmofan'); ?></p>
        </div>
      <?php endif; ?>

      <?php if (isset($query)) ledmofan_ui_pagination($query); ?>
    </div>
  </section>

  <?php ledmofan_ui_cta(); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
