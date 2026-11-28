<?php
/**
 * Product card — light UI. Shows only real data (no placeholder specs).
 *
 * @var string $title
 * @var string $permalink
 * @var string $thumbnail   image URL (optional)
 * @var int    $image_id    attachment ID (preferred, gives srcset)
 * @var string $category
 * @var string $pitch       optional, e.g. "P2.5"
 * @var string $price       optional HTML; omitted when empty or "Liên hệ"
 * @var int    $post_id     optional, used to read real specs
 */

defined('ABSPATH') || exit;

$title     = $title ?? '';
$permalink = $permalink ?? '#';
$category  = isset($category) ? ledmofan_ui_short_cat(wp_strip_all_tags($category)) : '';
$pitch     = $pitch ?? ledmofan_ui_pitch($title, $post_id ?? 0);
$image_id  = (int) ($image_id ?? 0);
$thumbnail = $thumbnail ?? '';
$sizes     = $sizes ?? '(max-width: 640px) 78vw, (max-width: 1024px) 44vw, 300px';
?>
<a href="<?php echo esc_url($permalink); ?>" class="group ui-zoom block h-full">
  <div class="ui-media aspect-[4/3.4] rounded-[22px]">
    <?php
    if ($image_id) {
        echo wp_get_attachment_image($image_id, 'medium_large', false, ['sizes' => $sizes, 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $title]);
    } elseif ($thumbnail) {
        echo '<img src="' . esc_url($thumbnail) . '" alt="' . esc_attr($title) . '" loading="lazy" decoding="async">';
    } else {
        echo '<span class="absolute inset-0 grid place-items-center text-ui-muted"><i class="ph ph-monitor text-[40px]" aria-hidden="true"></i></span>';
    }
    ?>
    <?php if ($pitch): ?>
      <span class="ui-chip absolute top-3 left-3 !h-7 !bg-white/90 backdrop-blur"><?php echo esc_html($pitch); ?></span>
    <?php endif; ?>
  </div>
  <div class="mt-4 px-1">
    <?php if ($category): ?><p class="text-[12.5px] text-ui-muted"><?php echo esc_html($category); ?></p><?php endif; ?>
    <h3 class="mt-1 text-[16px] leading-snug font-medium text-ui-ink line-clamp-2 min-h-[2.75em] group-hover:text-brand-600 transition-colors duration-200"><?php echo esc_html(html_entity_decode($title, ENT_QUOTES, 'UTF-8')); ?></h3>
    <span class="mt-3 inline-flex items-center gap-1.5 text-[14px] font-medium text-brand-600">
      <?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right transition-transform duration-450 ease-out group-hover:translate-x-1" aria-hidden="true"></i>
    </span>
  </div>
</a>
