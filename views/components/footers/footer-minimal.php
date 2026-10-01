<?php
$custom_logo_id = get_theme_mod('custom_logo');
$footer_logo    = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : get_template_directory_uri() . '/assets/images/logo-mofan.png';
?>
<!-- Minimal Footer Module (LED Mofan Clean Light Theme) -->
<footer class="bg-slate-50 text-slate-600 border-t-2 border-mofan-cyan py-8 text-xs font-sans z-10 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
      
      <!-- Left: Logo & Copyright -->
      <div class="flex items-center gap-3">
        <a class="inline-block" href="<?php echo esc_url(home_url('/')); ?>">
          <img class="h-8 w-auto object-contain transition-all duration-300" 
               src="<?php echo esc_url($footer_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> Logo" />
        </a>
        <span class="text-slate-300">|</span>
        <p class="text-slate-500">&copy; <?php echo date('Y'); ?> LED Mofan. All Rights Reserved.</p>
      </div>

      <!-- Right: Creator badge link -->
      <div class="flex items-center gap-4">
        <span class="text-slate-500">Designed by <a href="https://facebook.com/khanhtoan678" target="_blank" class="text-mofan-cyan hover:underline font-semibold">Khánh Toàn</a></span>
        <span class="text-slate-300">|</span>
        <div class="flex gap-4">
          <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="text-slate-600 hover:text-mofan-cyan transition-colors"><?php _e('Trợ giúp', 'ledmofan'); ?></a>
          <a href="<?php echo esc_url(ledmofan_managed_page_url('commitment')); ?>" class="text-slate-600 hover:text-mofan-cyan transition-colors"><?php _e('Bảo mật & Cam kết', 'ledmofan'); ?></a>
        </div>
      </div>

    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
