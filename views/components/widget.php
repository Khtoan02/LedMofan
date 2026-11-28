<?php
/**
 * Sidebar widget shell — light UI.
 *
 * @var string $title
 * @var string $content  trusted HTML
 */

defined('ABSPATH') || exit;
?>
<div class="ui-card p-6">
  <?php if (!empty($title)): ?>
    <h3 class="text-[15px] font-semibold text-ui-ink mb-4"><?php echo esc_html($title); ?></h3>
  <?php endif; ?>
  <div class="text-[14.5px] text-ui-body leading-relaxed space-y-3"><?php echo $content ?? ''; ?></div>
</div>
