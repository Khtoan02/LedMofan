<?php
$custom_logo_id = get_theme_mod('custom_logo');
$footer_logo    = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : get_template_directory_uri() . '/assets/images/ledmofanlogo.avif';
?>
<!-- Minimal Footer Module (LED Mofan Dark Theme) -->
<footer class="bg-mofan-dark text-slate-400 border-t-2 border-mofan-cyan py-8 text-xs font-sans z-10 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
      
      <!-- Left: Logo & Copyright -->
      <div class="flex items-center gap-3">
        <a class="inline-block" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
          <img class="h-8 w-auto object-contain transition-all duration-300" width="125" height="32" loading="lazy"
               src="<?php echo esc_url($footer_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> Logo" />
        </a>
        <span class="text-slate-600">|</span>
        <p>&copy; <?php echo date('Y'); ?> LED Mofan. All Rights Reserved.</p>
      </div>

      <!-- Right: Creator badge link -->
      <div class="flex items-center gap-4">
        <span>Designed by <a href="https://facebook.com/khanhtoan678" target="_blank" rel="noopener noreferrer" class="text-slate-300 hover:text-mofan-cyan underline">Khánh Toàn</a></span>
        <span class="text-slate-600">|</span>
        <div class="flex gap-4">
          <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="hover:text-slate-200 transition-colors"><?php _e('Trợ giúp', 'ledmofan'); ?></a>
          <a href="<?php echo esc_url(ledmofan_managed_page_url('commitment')); ?>" class="hover:text-slate-200 transition-colors"><?php _e('Bảo mật & Cam kết', 'ledmofan'); ?></a>
        </div>
      </div>

    </div>
  </div>
</footer>
