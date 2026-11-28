<?php
/**
 * Article card — light UI.
 *
 * @var string $title
 * @var string $permalink
 * @var string $thumbnail
 * @var int    $image_id
 * @var string $date
 * @var string $category
 * @var string $excerpt
 * @var string $reading_time
 * @var bool   $featured     larger horizontal layout
 */

defined('ABSPATH') || exit;

$title     = $title ?? '';
$permalink = $permalink ?? '#';
$thumbnail = $thumbnail ?? '';
$image_id  = (int) ($image_id ?? 0);
$date      = $date ?? '';
$category  = wp_strip_all_tags($category ?? '');
$excerpt   = wp_strip_all_tags($excerpt ?? '');
$featured  = !empty($featured);
?>
<a href="<?php echo esc_url($permalink); ?>" class="group ui-zoom block h-full <?php echo $featured ? 'lg:grid lg:grid-cols-[1.25fr_1fr] lg:gap-10 lg:items-center' : ''; ?>">
  <div class="ui-media rounded-[22px] <?php echo $featured ? 'aspect-[16/10]' : 'aspect-[16/10]'; ?>">
    <?php
    if ($image_id) {
        echo wp_get_attachment_image($image_id, 'medium_large', false, ['sizes' => $featured ? '(max-width: 1024px) 100vw, 720px' : '(max-width: 768px) 100vw, 400px', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '']);
    } elseif ($thumbnail) {
        echo '<img src="' . esc_url($thumbnail) . '" alt="" loading="lazy" decoding="async">';
    } else {
        echo '<span class="absolute inset-0 grid place-items-center text-ui-muted"><i class="ph ph-article text-[40px]" aria-hidden="true"></i></span>';
    }
    ?>
  </div>
  <div class="<?php echo $featured ? 'mt-5 lg:mt-0' : 'mt-4'; ?> px-1">
    <p class="flex items-center gap-2 text-[13px] text-ui-muted">
      <?php if ($category): ?><span class="text-brand-600 font-medium"><?php echo esc_html($category); ?></span><span aria-hidden="true">·</span><?php endif; ?>
      <span><?php echo esc_html($date); ?></span>
    </p>
    <h3 class="mt-2 font-medium leading-snug text-ui-ink group-hover:text-brand-600 transition-colors duration-200 line-clamp-3 <?php echo $featured ? 'text-[clamp(1.4rem,1.1rem+1vw,2rem)] tracking-tight' : 'text-[17px]'; ?>"><?php echo esc_html(html_entity_decode($title, ENT_QUOTES, 'UTF-8')); ?></h3>
    <?php if ($excerpt && $featured): ?>
      <p class="mt-3 text-[15.5px] text-ui-muted line-clamp-3"><?php echo esc_html($excerpt); ?></p>
    <?php endif; ?>
  </div>
</a>
