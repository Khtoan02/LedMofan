<?php
/**
 * LED Mofan Executive Brand Footer Template
 * Designed following LEDMofan Visual Brand Specification
 */

$custom_logo_id = get_theme_mod('custom_logo');
$footer_logo    = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : get_template_directory_uri() . '/assets/images/ledmofanlogo.avif';
?>
<!-- LED Mofan Brand Footer -->
<footer id="site-footer" class="relative overflow-hidden text-slate-300 font-sans z-10 bg-[#070E18] border-t border-slate-800/80">
  
  <!-- Subtle High-tech Gradient Accent Line (Cyan to Green) -->
  <div class="w-full h-[2.5px] bg-gradient-to-r from-transparent via-[#13B5EA] to-[#8DC63F]"></div>

  <!-- Ambient High-tech Glow Background -->
  <div class="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(circle_at_15%_10%,rgba(19,181,234,0.08),transparent_40%),radial-gradient(circle_at_85%_20%,rgba(141,198,63,0.06),transparent_40%)]"></div>

  <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

    <!-- MAIN FOOTER 4-COLUMN GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 py-12 lg:py-16 border-b border-white/[0.08]">

      <!-- Column 1: Company Profile & Direct Contacts (Span 4 cols) -->
      <div class="lg:col-span-4 space-y-5">
        <div class="relative inline-block">
          <a class="relative z-10 inline-block transition-transform duration-200 hover:scale-[1.02]" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <img class="w-[210px] max-w-full h-auto object-contain filter drop-shadow" 
                 width="210" height="78" loading="lazy"
                 src="<?php echo esc_url($footer_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" />
          </a>
        </div>

        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
          <?php _e('Công ty CP Công Nghệ Mofan Việt Nam – Đơn vị hàng đầu chuyên nhập khẩu chính ngạch, tư vấn thiết kế 3D và thi công trọn gói hệ thống màn hình LED, màn hình ghép chuyên dụng trên toàn quốc.', 'ledmofan'); ?>
        </p>

        <!-- Executive Hotline Highlight Card -->
        <div class="p-3.5 rounded-xl bg-gradient-to-r from-[#13B5EA]/10 to-[#8DC63F]/10 border border-[#13B5EA]/20 flex items-center gap-3.5 shadow-sm">
          <div class="w-11 h-11 rounded-lg bg-[#13B5EA] flex items-center justify-center text-white shrink-0 shadow-lg shadow-[#13B5EA]/25">
            <i class="ph-bold ph-phone-call text-xl" aria-hidden="true"></i>
          </div>
          <div>
            <span class="block text-[11px] uppercase tracking-wider font-extrabold text-[#8DC63F]"><?php _e('Hotline Báo Giá 24/7', 'ledmofan'); ?></span>
            <a class="text-white hover:text-[#13B5EA] font-black text-lg lg:text-xl tracking-wide transition-colors" href="tel:0931056111" aria-label="<?php esc_attr_e('Gọi hotline báo giá 0931.056.111', 'ledmofan'); ?>">0931.056.111</a>
          </div>
        </div>

        <!-- Contact List -->
        <ul class="space-y-3 text-slate-300 text-sm">
          <li class="flex items-start gap-3">
            <div class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-[#13B5EA] shrink-0 mt-0.5">
              <i class="ph-bold ph-headset text-sm" aria-hidden="true"></i>
            </div>
            <div>
              <span class="block text-[11px] text-slate-400 font-semibold uppercase tracking-wider"><?php _e('Kỹ thuật & CSKH', 'ledmofan'); ?></span>
              <div class="flex items-center gap-2 font-bold text-white text-xs sm:text-sm mt-0.5">
                <a class="hover:text-[#13B5EA] transition-colors" href="tel:02866728779" aria-label="<?php esc_attr_e('Gọi CSKH 0286.672.8779', 'ledmofan'); ?>">0286.672.8779</a>
                <span class="text-white/30">•</span>
                <a class="hover:text-[#13B5EA] transition-colors" href="tel:0931056111" aria-label="<?php esc_attr_e('Gọi hotline 0931.056.111', 'ledmofan'); ?>">0931.056.111</a>
              </div>
            </div>
          </li>
          <li class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-[#13B5EA] shrink-0">
              <i class="ph-bold ph-envelope-simple text-sm" aria-hidden="true"></i>
            </div>
            <a class="text-slate-300 hover:text-[#13B5EA] transition-colors font-medium text-xs sm:text-sm" href="mailto:contact@ledmofan.com">contact@ledmofan.com</a>
          </li>
          <li class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-[#13B5EA] shrink-0">
              <i class="ph-bold ph-globe text-sm" aria-hidden="true"></i>
            </div>
            <a class="text-slate-300 hover:text-[#13B5EA] transition-colors font-medium text-xs sm:text-sm" href="<?php echo esc_url(home_url('/')); ?>">www.ledmofan.com</a>
          </li>
        </ul>

        <!-- Social Media Icons (Phosphor Icons) -->
        <div class="flex gap-2.5 pt-1">
          <a class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#13B5EA] hover:border-[#13B5EA] transition-all shadow-sm"
             href="https://www.facebook.com/ledmofan" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <i class="ph-bold ph-facebook-logo text-lg" aria-hidden="true"></i>
          </a>
          <a class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#13B5EA] hover:border-[#13B5EA] transition-all shadow-sm"
             href="https://www.youtube.com/@ledmofan" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
            <i class="ph-bold ph-youtube-logo text-lg" aria-hidden="true"></i>
          </a>
          <a class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#8DC63F] hover:border-[#8DC63F] transition-all shadow-sm"
             href="https://zalo.me/0931056111" target="_blank" rel="noopener noreferrer" aria-label="Zalo">
            <i class="ph-bold ph-chat-circle-dots text-lg" aria-hidden="true"></i>
          </a>
        </div>
      </div>

      <!-- Column 2: Northern HQ & Offices (Span 3 cols) -->
      <div class="lg:col-span-3 space-y-4">
        <h4 class="text-white text-sm sm:text-base font-bold uppercase tracking-wider mb-4 flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-[#13B5EA] shadow-[0_0_8px_#13B5EA]"></span>
          <i class="ph-bold ph-buildings text-[#13B5EA] text-lg"></i>
          <?php _e('Trụ sở Miền Bắc', 'ledmofan'); ?>
        </h4>
        
        <div class="space-y-3.5">
          <!-- Card: Trụ Sở Hà Nội -->
          <div class="p-3.5 rounded-xl bg-white/[0.03] border border-white/[0.08] hover:border-[#13B5EA]/30 transition-all space-y-1.5">
            <div class="flex items-center gap-2 text-[#8DC63F] font-bold text-xs uppercase tracking-wider">
              <span class="w-1.5 h-1.5 rounded-full bg-[#8DC63F]"></span>
              <span><?php _e('TRỤ SỞ CHÍNH HÀ NỘI', 'ledmofan'); ?></span>
            </div>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
              <?php _e('Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì, Quận Nam Từ Liêm, TP. Hà Nội', 'ledmofan'); ?>
            </p>
          </div>

          <!-- Card: Dự Án & Đấu Thầu -->
          <div class="p-3.5 rounded-xl bg-white/[0.03] border border-white/[0.08] hover:border-[#13B5EA]/30 transition-all space-y-1.5">
            <div class="flex items-center gap-2 text-[#8DC63F] font-bold text-xs uppercase tracking-wider">
              <span class="w-1.5 h-1.5 rounded-full bg-[#8DC63F]"></span>
              <span><?php _e('DỰ ÁN & ĐẤU THẦU MIỀN BẮC', 'ledmofan'); ?></span>
            </div>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
              <?php _e('Khảo sát thực tế, thiết kế giải pháp 3D và lập dự toán tối ưu trong 2 giờ.', 'ledmofan'); ?>
            </p>
            <div class="text-xs text-[#13B5EA] font-semibold pt-1">
              <span class="text-slate-400"><?php _e('Hotline dự án:', 'ledmofan'); ?></span> 
              <a class="text-white hover:text-[#13B5EA] transition-colors font-bold ml-1" href="tel:0931056111">0931.056.111</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Column 3: Southern Branch & Nationwide Network (Span 3 cols) -->
      <div class="lg:col-span-3 space-y-4">
        <h4 class="text-white text-sm sm:text-base font-bold uppercase tracking-wider mb-4 flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-[#8DC63F] shadow-[0_0_8px_#8DC63F]"></span>
          <i class="ph-bold ph-map-pin text-[#8DC63F] text-lg"></i>
          <?php _e('Chi nhánh Miền Nam', 'ledmofan'); ?>
        </h4>
        
        <div class="space-y-3.5">
          <!-- Card: VP TP.HCM -->
          <div class="p-3.5 rounded-xl bg-white/[0.03] border border-white/[0.08] hover:border-[#8DC63F]/30 transition-all space-y-1.5">
            <div class="flex items-center gap-2 text-[#8DC63F] font-bold text-xs uppercase tracking-wider">
              <span class="w-1.5 h-1.5 rounded-full bg-[#8DC63F]"></span>
              <span><?php _e('VP & KHO HÀNG TP.HCM', 'ledmofan'); ?></span>
            </div>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
              <?php _e('Số 3/20 Đường số 3, KP. 3, Phường Hiệp Bình Phước, TP. Thủ Đức, TP. HCM', 'ledmofan'); ?>
            </p>
            <div class="text-xs text-[#13B5EA] font-semibold pt-1">
              <span class="text-slate-400"><?php _e('Liên hệ:', 'ledmofan'); ?></span> 
              <a class="text-white hover:text-[#13B5EA] transition-colors font-bold ml-1" href="tel:02866728779">0286.672.8779</a>
              <span class="mx-1 text-slate-500">•</span>
              <a class="text-white hover:text-[#13B5EA] transition-colors font-bold" href="tel:0931056111">0931.056.111</a>
            </div>
          </div>

          <!-- Card: Mạng Lưới Toàn Quốc -->
          <div class="p-3.5 rounded-xl bg-white/[0.03] border border-white/[0.08] hover:border-[#8DC63F]/30 transition-all space-y-1.5">
            <div class="flex items-center gap-2 text-[#8DC63F] font-bold text-xs uppercase tracking-wider">
              <span class="w-1.5 h-1.5 rounded-full bg-[#8DC63F]"></span>
              <span><?php _e('THI CÔNG 63 TỈNH THÀNH', 'ledmofan'); ?></span>
            </div>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
              <?php _e('Đội ngũ kỹ sư cơ động sẵn sàng vận chuyển, lắp ráp và bảo trì tận nơi trên toàn quốc.', 'ledmofan'); ?>
            </p>
          </div>
        </div>
      </div>

      <!-- Column 4: Quick links & Certification (Span 2 cols) -->
      <div class="lg:col-span-2 space-y-4">
        <h4 class="text-white text-sm sm:text-base font-bold uppercase tracking-wider mb-4 flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-[#13B5EA] shadow-[0_0_8px_#13B5EA]"></span>
          <i class="ph-bold ph-info text-[#13B5EA] text-lg"></i>
          <?php _e('Về LED Mofan', 'ledmofan'); ?>
        </h4>
        
        <ul class="space-y-2.5">
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-300 hover:text-[#13B5EA] transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('about')); ?>">
              <i class="ph-bold ph-caret-right text-[#13B5EA] text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Giới thiệu năng lực', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-300 hover:text-[#13B5EA] transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('projects')); ?>">
              <i class="ph-bold ph-caret-right text-[#13B5EA] text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Dự án công trình', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-300 hover:text-[#13B5EA] transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('services')); ?>">
              <i class="ph-bold ph-caret-right text-[#13B5EA] text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Dịch vụ & Quy trình', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-300 hover:text-[#13B5EA] transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('building_led')); ?>">
              <i class="ph-bold ph-caret-right text-[#13B5EA] text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('LED trang trí tòa nhà', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-300 hover:text-[#13B5EA] transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('commitment')); ?>">
              <i class="ph-bold ph-caret-right text-[#13B5EA] text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Cam kết tiêu chuẩn', 'ledmofan'); ?></span>
            </a>
          </li>
          <li>
            <a class="group flex items-center gap-2 text-xs sm:text-sm text-slate-300 hover:text-[#13B5EA] transition-colors font-medium" 
               href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>">
              <i class="ph-bold ph-caret-right text-[#13B5EA] text-xs transition-transform group-hover:translate-x-1"></i>
              <span><?php _e('Liên hệ & Báo giá', 'ledmofan'); ?></span>
            </a>
          </li>
        </ul>

        <!-- Trust & Certification Badges -->
        <div class="pt-2 space-y-2">
          <a class="inline-block hover:opacity-90 transition-opacity" 
             href="https://www.dmca.com/Protection/Status.aspx?refurl=https://ledmofan.com/" 
             target="_blank" rel="nofollow noopener noreferrer" aria-label="DMCA Protected">
            <img class="h-8 w-auto" width="121" height="32" loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/images/dmca-badge.png" alt="DMCA.com Protection Status" />
          </a>
          <div class="flex items-center gap-1.5 text-[11px] text-[#8DC63F] font-semibold">
            <i class="ph-bold ph-shield-check text-sm text-[#8DC63F]" aria-hidden="true"></i>
            <span><?php _e('100% CO/CQ Chính Hãng', 'ledmofan'); ?></span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- COPYRIGHT BOTTOM STRIP -->
  <div class="relative bg-[#040810] border-t border-white/[0.08] py-4 text-xs text-slate-400 z-10">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-left">
      <p class="font-normal text-slate-400">
        Copyright <?php echo date('Y'); ?> © <strong class="text-white font-semibold">LED MOFAN VIET NAM</strong>. All Rights Reserved. <?php _e('Giải pháp hiển thị cho mọi không gian.', 'ledmofan'); ?>
      </p>
      <div class="flex items-center gap-4 text-[11px] text-slate-400">
        <span class="hover:text-slate-300 transition-colors">Bảo hành 24-36 tháng</span>
        <span>•</span>
        <span class="hover:text-slate-300 transition-colors">Hỗ trợ kỹ thuật 24/7</span>
        <span>•</span>
        <span class="hover:text-slate-300 transition-colors">Phân phối toàn quốc</span>
      </div>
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
