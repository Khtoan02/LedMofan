<?php
/**
 * Clean & Modern 404 Page for LED Mofan
 */
defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
?>

<main id="primary" class="bg-mofan-surface min-h-[70vh] flex flex-col justify-center items-center pt-36 sm:pt-44 lg:pt-52 pb-20 px-4 sm:px-6">
  <div class="max-w-xl w-full mx-auto text-center">
    
    <!-- Technical Module Shape Badge -->
    <div class="relative w-24 h-24 sm:w-28 sm:h-28 mx-auto mb-6 flex items-center justify-center rounded-3xl bg-mofan-dark border border-mofan-cyan/30 shadow-lg overflow-hidden group">
      <div class="absolute inset-0 mofan-tech-grid opacity-20 pointer-events-none"></div>
      
      <!-- 404 Badge Text -->
      <span class="relative z-10 font-heading text-3xl sm:text-4xl font-black text-mofan-cyan tracking-wider">404</span>
    </div>

    <!-- Title & Short Description -->
    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-mofan-dark tracking-tight mb-3">
      <?php esc_html_e('Không tìm thấy trang', 'ledmofan'); ?>
    </h1>
    <p class="text-sm sm:text-base text-slate-500 leading-relaxed max-w-md mx-auto mb-8 font-normal">
      <?php esc_html_e('Rất tiếc! Trang bạn đang tìm kiếm không tồn tại hoặc đã được di chuyển sang địa chỉ khác.', 'ledmofan'); ?>
    </p>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 max-w-sm mx-auto">
      <a href="<?php echo esc_url(home_url('/')); ?>"
         class="w-full sm:w-auto flex-1 bg-mofan-cyan hover:bg-[#259bb3] text-mofan-dark font-extrabold px-6 py-3 rounded-xl flex items-center justify-center gap-2 transition-all duration-300 text-xs uppercase tracking-wider shadow-md hover:-translate-y-0.5 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan focus-visible:ring-offset-2">
        <i class="ph-bold ph-house text-base" aria-hidden="true"></i>
        <span>Quay về trang chủ</span>
      </a>

      <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>"
         class="w-full sm:w-auto flex-1 bg-white hover:bg-slate-100 text-slate-800 border border-slate-200 font-bold px-6 py-3 rounded-xl flex items-center justify-center gap-2 transition-all duration-300 text-xs uppercase tracking-wider hover:-translate-y-0.5 whitespace-nowrap shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan focus-visible:ring-offset-2">
        <i class="ph-bold ph-headset text-base text-mofan-cyan" aria-hidden="true"></i>
        <span>Liên hệ hỗ trợ</span>
      </a>
    </div>

  </div>
</main>

<?php $this->renderFooter($footer_type ?? 'default'); ?>
