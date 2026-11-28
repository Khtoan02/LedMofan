<?php
/**
 * Sub-category tile — light UI.
 *
 * @var string $title
 * @var string $permalink
 * @var string $thumbnail
 * @var int    $count
 */

defined('ABSPATH') || exit;

$title     = ledmofan_ui_short_cat($title ?? '');
$permalink = $permalink ?? '#';
$thumbnail = $thumbnail ?? '';
$count     = (int) ($count ?? 0);
?>
<a href="<?php echo esc_url($permalink); ?>" class="group ui-zoom block">
  <div class="ui-media aspect-square rounded-[22px]">
    <?php if ($thumbnail): ?>
      <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy" decoding="async">
    <?php else: ?>
      <span class="absolute inset-0 grid place-items-center text-ui-muted"><i class="ph ph-squares-four text-[36px]" aria-hidden="true"></i></span>
    <?php endif; ?>
  </div>
  <div class="mt-3 px-1">
    <h3 class="text-[15px] font-medium text-ui-ink group-hover:text-brand-600 transition-colors duration-200"><?php echo esc_html($title); ?></h3>
    <p class="text-[13px] text-ui-muted mt-0.5"><?php echo esc_html(sprintf(__('%d sản phẩm', 'ledmofan'), $count)); ?></p>
  </div>
</a>
