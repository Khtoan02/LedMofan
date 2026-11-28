<?php
/**
 * Sidebar widget: quote / hotline — light UI.
 */

defined('ABSPATH') || exit;
?>
<div class="relative overflow-hidden rounded-[24px] p-6 text-white" style="background: var(--ui-brand-grad);">
  <div class="absolute -right-16 -top-16 w-48 h-48 rounded-full bg-white/20 blur-2xl" aria-hidden="true"></div>
  <div class="relative">
    <p class="text-[13px] text-white/80"><?php esc_html_e('Tư vấn & báo giá', 'ledmofan'); ?></p>
    <p class="mt-1 text-[20px] font-semibold tracking-tight leading-snug"><?php esc_html_e('Nhận dự toán và bản vẽ 3D miễn phí', 'ledmofan'); ?></p>
    <div class="mt-5 grid gap-2">
      <a href="<?php echo esc_url(LEDMOFAN_HOTLINE_TEL); ?>" class="ui-btn ui-btn--light !shadow-none w-full"><i class="ph ph-phone" aria-hidden="true"></i><?php echo esc_html(LEDMOFAN_HOTLINE); ?></a>
      <a href="<?php echo esc_url(LEDMOFAN_ZALO); ?>" target="_blank" rel="noopener" class="ui-btn ui-btn--glass w-full"><?php esc_html_e('Chat Zalo', 'ledmofan'); ?></a>
    </div>
  </div>
</div>
