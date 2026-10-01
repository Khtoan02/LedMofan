<?php
/**
 * LED Mofan Executive Brand Footer Template
 * Designed following LEDMofan Visual Brand Specification - Clean Light Theme
 */

$custom_logo_id = get_theme_mod('custom_logo');
$footer_logo    = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : get_template_directory_uri() . '/assets/images/logo-mofan.png';
?>
<!-- LED Mofan Brand Footer - Clean Light Mode -->
<footer class="relative overflow-hidden text-slate-700 pt-0 pb-0 leading-relaxed font-sans z-10 bg-slate-50 border-t border-slate-200">
  
  <!-- Subtle Cyan to Green Technical Accent Line -->
  <div class="absolute top-0 left-0 w-full h-[3px] z-20 mofan-accent-line"></div>

  <div class="max-w-[1440px] mx-auto px-4 lg:px-8 relative z-10">

    <!-- COMPANY INFO & BRANCHES GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10 py-10 lg:py-14 border-b border-slate-200">

      <!-- Column 1: Company Profile & Contacts -->
      <div class="space-y-4 relative">
        <div class="relative inline-block my-1">
          <a class="relative z-10 inline-block" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <img class="w-[200px] max-w-full h-auto object-contain transition-all duration-300 hover:scale-[1.02] rounded" 
                 src="<?php echo esc_url($footer_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" />
          </a>
        </div>

        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal relative z-10">
          <?php _e('Công ty CP Công Nghệ Mofan Việt Nam – Đơn vị chuyên sâu cung cấp, tư vấn và lắp đặt giải pháp màn hình LED và thiết bị hiển thị công nghệ cao trong không gian thực tế.', 'ledmofan'); ?>
        </p>

        <ul class="space-y-3.5 relative z-10 text-slate-700">
          <li class="flex items-start gap-3 text-sm">
            <i class="ph-bold ph-phone-call text-mofan-cyan text-xl shrink-0 mt-0.5"></i>
            <div>
              <span class="block text-[11px] text-mofan-green uppercase font-extrabold tracking-wider"><?php _e('Hotline Báo Giá', 'ledmofan'); ?></span>
              <a class="text-slate-900 font-extrabold text-base lg:text-lg hover:text-mofan-cyan transition-colors tracking-wide" href="tel:0931056111">0931.056.111</a>
            </div>
          </li>
          <li class="flex items-start gap-3 text-sm">
            <i class="ph-bold ph-headset text-mofan-cyan text-xl shrink-0 mt-0.5"></i>
            <div>
              <span class="block text-[11px] text-mofan-green uppercase font-extrabold tracking-wider"><?php _e('Kỹ thuật & CSKH', 'ledmofan'); ?></span>
              <div class="flex items-center gap-1.5 font-bold text-slate-800">
                <a class="hover:text-mofan-cyan transition-colors" href="tel:02866728779">0286.672.8779</a>
                <span class="text-slate-400">&bull;</span>
                <a class="hover:text-mofan-cyan transition-colors" href="tel:0931056111">0931.056.111</a>
              </div>
            </div>
          </li>
          <li class="flex items-center gap-3 text-sm">
            <i class="ph-bold ph-envelope-simple text-mofan-cyan text-xl shrink-0"></i>
            <a class="text-slate-700 hover:text-mofan-cyan transition-colors font-medium text-xs sm:text-sm" href="mailto:contact@ledmofan.com">contact@ledmofan.com</a>
          </li>
          <li class="flex items-center gap-3 text-sm">
            <i class="ph-bold ph-globe text-mofan-cyan text-xl shrink-0"></i>
            <a class="text-slate-700 hover:text-mofan-cyan transition-colors font-medium text-xs sm:text-sm" href="https://ledmofan.com" target="_blank" rel="noopener">www.ledmofan.com</a>
          </li>
        </ul>

        <!-- Social Media Icons (Phosphor Icons) -->
        <div class="flex gap-2.5 pt-2 relative z-10">
          <a class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-mofan-cyan hover:border-mofan-cyan hover:text-white transition-all shadow-sm"
             href="https://www.facebook.com/ledmofan" target="_blank" rel="noopener" aria-label="Facebook">
            <i class="ph-bold ph-facebook-logo text-lg"></i>
          </a>
          <a class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-mofan-cyan hover:border-mofan-cyan hover:text-white transition-all shadow-sm"
             href="https://www.youtube.com/@ledmofan" target="_blank" rel="noopener" aria-label="YouTube">
            <i class="ph-bold ph-youtube-logo text-lg"></i>
          </a>
          <a class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-mofan-cyan hover:border-mofan-cyan hover:text-white transition-all shadow-sm"
             href="https://zalo.me/0931056111" target="_blank" rel="noopener" aria-label="Zalo">
            <i class="ph-bold ph-chat-circle-dots text-lg"></i>
          </a>
        </div>
      </div>

      <!-- Column 2: Northern HQ & Offices -->
      <div class="space-y-4">
        <h4 class="text-slate-900 text-base lg:text-lg font-bold uppercase tracking-wider mb-5 flex items-center gap-2">
          <i class="ph-bold ph-buildings text-mofan-cyan text-xl"></i>
          <?php _e('Trụ sở & VP Miền Bắc', 'ledmofan'); ?>
        </h4>
        
        <div class="space-y-4">
          <div>
            <div class="flex items-center gap-2 text-mofan-green font-bold text-xs uppercase tracking-wider mb-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span>
              <span><?php _e('TRỤ SỞ HÀ NỘI', 'ledmofan'); ?></span>
            </div>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal pl-3.5 border-l-2 border-mofan-cyan/40">
              <?php _e('Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì, Quận Nam Từ Liêm, TP. Hà Nội', 'ledmofan'); ?>
            </p>
          </div>

          <div>
            <div class="flex items-center gap-2 text-mofan-green font-bold text-xs uppercase tracking-wider mb-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span>
              <span><?php _e('HỖ TRỢ DỰ ÁN & BÁO GIÁ', 'ledmofan'); ?></span>
            </div>
            <div class="pl-3.5 border-l-2 border-mofan-cyan/40 space-y-1">
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                <?php _e('Tư vấn kỹ thuật, khảo sát mặt bằng và lập dự toán 24/7.', 'ledmofan'); ?>
              </p>
              <div class="text-xs text-mofan-cyan font-semibold pt-0.5">
                <span><?php _e('Hotline:', 'ledmofan'); ?></span> 
                <a class="text-slate-900 font-bold hover:text-mofan-cyan transition-colors" href="tel:0931056111">0931.056.111</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Column 3: Branch Network -->
      <div class="space-y-4">
        <h4 class="text-slate-900 text-base lg:text-lg font-bold uppercase tracking-wider mb-5 flex items-center gap-2">
          <i class="ph-bold ph-map-pin text-mofan-cyan text-xl"></i>
          <?php _e('Chi nhánh & Kho Miền Nam', 'ledmofan'); ?>
        </h4>
        
        <div class="space-y-4">
          <div>
            <div class="flex items-center gap-2 text-mofan-green font-bold text-xs uppercase tracking-wider mb-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span>
              <span><?php _e('VP TP. HỒ CHÍ MINH', 'ledmofan'); ?></span>
            </div>
            <div class="pl-3.5 border-l-2 border-mofan-cyan/40 space-y-1">
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                <?php _e('Số 3/20 Đường số 3, Khu phố 3, Phường Hiệp Bình Phước, TP. Thủ Đức, TP. HCM', 'ledmofan'); ?>
              </p>
              <div class="text-xs text-mofan-cyan font-semibold pt-0.5">
                <span><?php _e('Liên hệ:', 'ledmofan'); ?></span> 
                <a class="text-slate-900 font-bold hover:text-mofan-cyan transition-colors" href="tel:02866728779">0286.672.8779</a> - 
                <a class="text-slate-900 font-bold hover:text-mofan-cyan transition-colors" href="tel:0931056111">0931.056.111</a>
              </div>
            </div>
          </div>

          <div>
            <div class="flex items-center gap-2 text-mofan-green font-bold text-xs uppercase tracking-wider mb-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-mofan-green"></span>
              <span><?php _e('MẠNG LƯỚI THI CÔNG TOÀN QUỐC', 'ledmofan'); ?></span>
            </div>
            <div class="pl-3.5 border-l-2 border-mofan-cyan/40 space-y-1">
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                <?php _e('Đội ngũ kỹ sư sẵn sàng lắp đặt, chuyển giao công nghệ và bảo trì tận nơi tại 63 tỉnh thành.', 'ledmofan'); ?>
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Column 4: Quick links & Certification -->
      <div class="space-y-4">
        <h4 class="text-slate-900 text-base lg:text-lg font-bold uppercase tracking-wider mb-5 flex items-center gap-2">
          <i class="ph-bold ph-info text-mofan-cyan text-xl"></i>
          <?php _e('Về LED Mofan', 'ledmofan'); ?>
        </h4>
        
        <ul class="space-y-3">
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-600 hover:text-mofan-cyan transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('about')); ?>">
              <i class="ph-bold ph-caret-right text-mofan-cyan text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Giới thiệu năng lực LED Mofan', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-600 hover:text-mofan-cyan transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('projects')); ?>">
              <i class="ph-bold ph-caret-right text-mofan-cyan text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Dự án công trình thực tế', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-600 hover:text-mofan-cyan transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('services')); ?>">
              <i class="ph-bold ph-caret-right text-mofan-cyan text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Dịch vụ & Quy trình thi công', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-600 hover:text-mofan-cyan transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('commitment')); ?>">
              <i class="ph-bold ph-caret-right text-mofan-cyan text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Cam kết tiêu chuẩn chất lượng', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-600 hover:text-mofan-cyan transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>">
              <i class="ph-bold ph-caret-right text-mofan-cyan text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Liên hệ khảo sát & Báo giá', 'ledmofan'); ?></span>
            </a>
          </li>
        </ul>

        <!-- DMCA Certification Status -->
        <div class="pt-4">
          <a class="inline-block hover:opacity-85 transition-opacity" 
             href="https://www.dmca.com/Protection/Status.aspx?refurl=https://ledmofan.com/" 
             target="_blank" rel="nofollow noopener noreferrer">
            <img class="h-9 w-auto" src="<?php echo get_template_directory_uri(); ?>/assets/images/dmca-badge.png" alt="DMCA.com Protection Status" />
          </a>
        </div>
      </div>

    </div>
  </div>

  <!-- COPYRIGHT BOTTOM STRIP -->
  <div class="relative bg-slate-100 border-t border-slate-200 py-4 text-center text-xs text-slate-500 z-10">
    <div class="max-w-[1440px] mx-auto px-4 lg:px-8">
      <p class="font-normal">Copyright <?php echo date('Y'); ?> © <strong class="text-slate-800 font-semibold">LED MOFAN VIET NAM</strong>. All Rights Reserved. <?php _e('Giải pháp hiển thị cho mọi không gian.', 'ledmofan'); ?></p>
    </div>
  </div>

</footer>

<!-- JSON-LD LocalBusiness Schema for Search Engines (SEO E-E-A-T) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "LED MOFAN",
  "image": "<?php echo esc_url($footer_logo); ?>",
  "@id": "<?php echo esc_url(home_url('/#organization')); ?>",
  "url": "<?php echo esc_url(home_url('/')); ?>",
  "telephone": "0931056111",
  "priceRange": "$$",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì",
    "addressLocality": "Nam Từ Liêm, Hà Nội",
    "addressCountry": "VN"
  },
  "email": "contact@ledmofan.com",
  "sameAs": [
    "https://www.facebook.com/ledmofan",
    "https://www.youtube.com/@ledmofan"
  ],
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "telephone": "+84-931056111",
      "contactType": "sales",
      "areaServed": "VN",
      "availableLanguage": ["Vietnamese", "English"]
    },
    {
      "@type": "ContactPoint",
      "telephone": "+84-2866728779",
      "contactType": "customer service",
      "areaServed": "VN",
      "availableLanguage": ["Vietnamese", "English"]
    }
  ]
}
</script>

<?php wp_footer(); ?>
</body>
</html>
