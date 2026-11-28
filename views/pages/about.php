<?php
/**
 * About Page View Template
 * Formatted for LED Mofan Visual Brand
 *
 * @var array  $page
 * @var array  $values
 * @var string $header_type
 * @var string $footer_type
 */

$this->renderHeader($header_type ?? 'default');
?>

<!-- Premium About Page Wrapper (Light Theme with Brand Accents) -->
<main class="relative bg-mofan-light pt-28 md:pt-48 pb-24 overflow-hidden min-h-[80vh]">
  
  <!-- Glowing Background Orbs -->
  <div class="glow-cyan -top-20 -right-20 opacity-15"></div>
  <div class="glow-green bottom-10 left-10 opacity-10"></div>

  <div class="max-w-[1440px] mx-auto px-4 lg:px-8 relative z-10">

    <!-- Breadcrumbs -->
    <nav aria-label="Breadcrumb" class="gsap-reveal mb-6 text-xs font-semibold text-slate-400 uppercase tracking-widest flex items-center gap-2" data-direction="up" data-delay="0.1">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="text-slate-500 hover:text-mofan-cyan transition-colors">
        <?php _e('Trang chủ', 'ledmofan'); ?>
      </a>
      <span class="text-slate-400">/</span>
      <span class="text-slate-700"><?php echo esc_html($page['title']); ?></span>
    </nav>

    <!-- SECTION 1: LỜI MỞ ĐẦU & ĐỊNH VỊ THƯƠNG HIỆU -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center mb-20 border-b border-slate-200 pb-16">
      
      <!-- Left side: Narrative Text (span-7) -->
      <div class="lg:col-span-7 space-y-6 gsap-reveal" data-direction="up" data-delay="0.2">
        <div class="w-12 h-1 bg-gradient-to-r from-mofan-cyan to-mofan-green rounded-full"></div>
        <span class="block text-[11px] font-bold text-mofan-cyan uppercase tracking-widest font-mono"><?php _e('CÔNG TY CỔ PHẦN CÔNG NGHỆ MOFAN VIỆT NAM', 'ledmofan'); ?></span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-mofan-dark tracking-tight leading-tight">
          <?php _e('GIẢI PHÁP HIỂN THỊ HIỆN DIỆN TRONG KHÔNG GIAN THẬT', 'ledmofan'); ?>
        </h1>
        <div class="text-slate-600 text-sm leading-relaxed space-y-4 font-normal">
          <p>
            <?php _e('LED Mofan định vị thương hiệu dựa trên việc lấy công trình thực tế làm thước đo năng lực chuẩn xác nhất. Đối với khách hàng và đối tác B2B, hình ảnh chân thực của dự án sau khi hoàn thiện, sơ đồ kết cấu kỹ thuật mạch lạc và trách nhiệm dịch vụ tận nơi chính là giá trị cốt lõi mang lại sự yên tâm tuyệt đối.', 'ledmofan'); ?>
          </p>
          <p>
            <?php _e('Chúng tôi cung cấp hệ thống giải pháp hiển thị toàn diện bao gồm: Màn hình LED trong nhà độ nét cao, màn hình LED ngoài trời chống chịu thời tiết, màn hình ghép Videowall viền siêu mỏng và hệ thống điều khiển hình ảnh thông minh. Với 3 từ khóa thị giác xuyên suốt: RÕ NÉT – VỮNG CHẮC – CÓ CHIỀU SÂU, LED Mofan cam kết đồng hành cùng doanh nghiệp từ khâu khảo sát thực địa, dựng phối cảnh 3D đến lắp đặt hoàn thiện và hậu mãi dài lâu.', 'ledmofan'); ?>
          </p>
        </div>
      </div>

      <!-- Right side: Installation Image (span-5) -->
      <div class="lg:col-span-5 relative group gsap-reveal" data-direction="right" data-delay="0.3">
        <div class="absolute -inset-1 bg-gradient-to-r from-mofan-cyan to-mofan-green rounded-3xl blur opacity-25 group-hover:opacity-40 transition-opacity"></div>
        <div class="relative w-full rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 aspect-[4/3] sm:aspect-[16/10] shadow-lg">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-solution-led.webp'); ?>" 
               alt="<?php esc_attr_e('Công trình màn hình LED thực tế LED Mofan', 'ledmofan'); ?>" 
               class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-500"
               fetchpriority="high"
               decoding="async"
               width="800"
               height="500">
        </div>
      </div>

    </div>

    <!-- SECTION 2: NHỮNG CON SỐ BIẾT NÓI -->
    <div class="mb-20 border-b border-slate-200 pb-16">
      
      <!-- Title Block -->
      <div class="text-center max-w-3xl mx-auto mb-12 gsap-reveal" data-direction="up" data-delay="0.1">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-mofan-dark tracking-wide uppercase relative inline-block">
          <?php _e('NĂNG LỰC & KINH NGHIỆM THỰC TẾ', 'ledmofan'); ?>
          <div class="absolute left-1/2 -translate-x-1/2 -bottom-2 w-2/3 h-0.5 bg-gradient-to-r from-mofan-cyan to-mofan-green"></div>
        </h2>
        <p class="text-slate-600 text-sm mt-4 font-normal">
          <?php _e('LED Mofan tự hào cung cấp và lắp đặt hàng ngàn mét vuông màn hình LED chất lượng cao trên toàn quốc.', 'ledmofan'); ?>
        </p>
      </div>

      <!-- Stats 4 Columns Grid -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10 text-center">
        <!-- Stat 1 -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm transition-all duration-300 gsap-reveal hover:border-mofan-cyan/50" data-direction="up" data-delay="0.2">
          <div class="text-3xl sm:text-5xl font-black text-mofan-cyan mb-2 font-mono tracking-tight">1,200+</div>
          <div class="text-xs sm:text-sm text-slate-700 font-bold tracking-wide uppercase"><?php _e('Dự án hoàn thiện', 'ledmofan'); ?></div>
        </div>
        <!-- Stat 2 -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm transition-all duration-300 gsap-reveal hover:border-mofan-cyan/50" data-direction="up" data-delay="0.3">
          <div class="text-3xl sm:text-5xl font-black text-mofan-green mb-2 font-mono tracking-tight">99.8%</div>
          <div class="text-xs sm:text-sm text-slate-700 font-bold tracking-wide uppercase"><?php _e('Độ ổn định vận hành', 'ledmofan'); ?></div>
        </div>
        <!-- Stat 3 -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm transition-all duration-300 gsap-reveal hover:border-mofan-cyan/50" data-direction="up" data-delay="0.4">
          <div class="text-3xl sm:text-5xl font-black text-mofan-cyan mb-2 font-mono tracking-tight">63</div>
          <div class="text-xs sm:text-sm text-slate-700 font-bold tracking-wide uppercase"><?php _e('Tỉnh thành phục vụ', 'ledmofan'); ?></div>
        </div>
        <!-- Stat 4 -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm transition-all duration-300 gsap-reveal hover:border-mofan-cyan/50" data-direction="up" data-delay="0.5">
          <div class="text-3xl sm:text-5xl font-black text-mofan-green mb-2 font-mono tracking-tight">24/7</div>
          <div class="text-xs sm:text-sm text-slate-700 font-bold tracking-wide uppercase"><?php _e('Hỗ trợ kỹ thuật tận nơi', 'ledmofan'); ?></div>
        </div>
      </div>

      <!-- Partner Logos Box -->
      <div class="gsap-reveal" data-direction="up" data-delay="0.3">
        <div class="p-8 sm:p-12 rounded-3xl bg-white border border-slate-200/80 shadow-md relative overflow-hidden">
          <div class="text-center text-xs font-bold uppercase tracking-wider text-slate-400 mb-6 font-mono">
            <?php _e('Đối tác công nghệ & Khách hàng tin cậy', 'ledmofan'); ?>
          </div>
          <div class="relative z-10 flex flex-wrap items-center justify-around gap-8 md:gap-12">
            <div class="h-10 w-32 flex items-center justify-center filter grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vingroup-logo.svg" alt="Vingroup" class="max-h-full max-w-full object-contain" width="128" height="40" loading="lazy" decoding="async">
            </div>
            <div class="h-10 w-28 flex items-center justify-center filter grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/viettel-logo.svg" alt="Viettel" class="max-h-full max-w-full object-contain" width="112" height="40" loading="lazy" decoding="async">
            </div>
            <div class="h-10 w-32 flex items-center justify-center filter grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vietinbank-logo.png" alt="VietinBank" class="max-h-full max-w-full object-contain" width="128" height="40" loading="lazy" decoding="async">
            </div>
            <div class="h-10 w-20 flex items-center justify-center filter grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/fpt-logo.svg" alt="FPT" class="max-h-full max-w-full object-contain" width="80" height="40" loading="lazy" decoding="async">
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- SECTION 3: SỨ MỆNH & TRIẾT LÝ PHÁT TRIỂN -->
    <div class="mb-20 border-b border-slate-200 pb-16">
      
      <!-- Title Block -->
      <div class="text-center max-w-3xl mx-auto mb-12 gsap-reveal" data-direction="up" data-delay="0.1">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-mofan-dark tracking-wide uppercase relative inline-block">
          <?php _e('SỨ MỆNH & CAM KẾT CHẤT LƯỢNG', 'ledmofan'); ?>
          <div class="absolute left-1/2 -translate-x-1/2 -bottom-2 w-2/3 h-0.5 bg-gradient-to-r from-mofan-cyan to-mofan-green"></div>
        </h2>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left: Text column (span-7) -->
        <div class="lg:col-span-7 space-y-8 gsap-reveal" data-direction="left" data-delay="0.2">
          
          <!-- Sứ mệnh với Khách hàng -->
          <div class="space-y-3">
            <h3 class="text-lg font-bold text-mofan-cyan uppercase tracking-wide flex items-center gap-2">
              <span class="w-1.5 h-6 bg-mofan-cyan rounded-full"></span>
              <?php _e('Sứ mệnh với Khách hàng & Đối tác', 'ledmofan'); ?>
            </h3>
            <p class="text-slate-600 text-sm leading-relaxed pl-3.5 border-l-2 border-mofan-cyan/30">
              <?php _e('LED Mofan cung cấp giải pháp hiển thị đúng cự ly nhìn, chuẩn kỹ thuật cabinet và tối ưu mức đầu tư cho từng công trình. Mọi thông số về độ sáng, tần số quét, độ sâu màu và nguồn gốc xuất xứ CO/CQ đều được xác thực minh bạch.', 'ledmofan'); ?>
            </p>
          </div>

          <!-- Sứ mệnh với Kỹ thuật & Chất lượng -->
          <div class="space-y-3">
            <h3 class="text-lg font-bold text-mofan-green uppercase tracking-wide flex items-center gap-2">
              <span class="w-1.5 h-6 bg-mofan-green rounded-full"></span>
              <?php _e('Chuẩn mực Kỹ thuật & Dịch vụ Hậu mãi', 'ledmofan'); ?>
            </h3>
            <p class="text-slate-600 text-sm leading-relaxed pl-3.5 border-l-2 border-mofan-green/30">
              <?php _e('Chúng tôi coi dịch vụ sau bán hàng là trọng tâm uy tín của thương hiệu. Đội ngũ kỹ sư Mofan túc trực 24/7 để hỗ trợ xử lý sự cố, bảo dưỡng định kỳ và đảm bảo hệ thống màn hình hoạt động trơn tru trong mọi sự kiện quan trọng.', 'ledmofan'); ?>
            </p>
          </div>

        </div>

        <!-- Right: Modern Visual Grid (span-5) -->
        <div class="lg:col-span-5 flex justify-center gsap-reveal" data-direction="right" data-delay="0.3">
          <div class="w-full max-w-sm rounded-2xl bg-mofan-dark p-6 text-white border border-white/10 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
              <span class="text-xs font-mono text-mofan-green uppercase tracking-wider">TIÊU CHUẨN THI CÔNG</span>
              <span class="text-xs font-mono text-mofan-cyan">ISO 9001</span>
            </div>
            <ul class="space-y-3 text-xs text-slate-300">
              <li class="flex items-center gap-2">
                <i class="ph-bold ph-check-circle text-mofan-green text-base shrink-0" aria-hidden="true"></i>
                <span>Module nhập khẩu chính ngạch 100% kèm CO, CQ</span>
              </li>
              <li class="flex items-center gap-2">
                <i class="ph-bold ph-check-circle text-mofan-green text-base shrink-0" aria-hidden="true"></i>
                <span>Cabinet nhôm đúc liền khối, sai số ghép nối &le; 0.1mm</span>
              </li>
              <li class="flex items-center gap-2">
                <i class="ph-bold ph-check-circle text-mofan-green text-base shrink-0" aria-hidden="true"></i>
                <span>Tần số quét chuẩn 3840Hz chống sọc khi ghi hình</span>
              </li>
              <li class="flex items-center gap-2">
                <i class="ph-bold ph-check-circle text-mofan-green text-base shrink-0" aria-hidden="true"></i>
                <span>Bảo hành chính hãng tận nơi từ 24 - 36 tháng</span>
              </li>
            </ul>
          </div>
        </div>
      </div>

    </div>

    <!-- SECTION 4: CÁC GIẢI PHÁP LẮP ĐẶT TIÊU BIỂU -->
    <div class="mb-20 border-b border-slate-200 pb-16">
      
      <!-- Title Block -->
      <div class="text-center max-w-3xl mx-auto mb-16 gsap-reveal" data-direction="up" data-delay="0.1">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-mofan-dark tracking-wide uppercase relative inline-block">
          <?php _e('GIẢI PHÁP HIỂN THỊ CHUYÊN BIỆT', 'ledmofan'); ?>
          <div class="absolute left-1/2 -translate-x-1/2 -bottom-2 w-2/3 h-0.5 bg-gradient-to-r from-mofan-cyan to-mofan-green"></div>
        </h2>
        <p class="text-slate-600 text-sm mt-4 font-normal">
          <?php _e('Tối ưu hóa khả năng hiển thị cho từng không gian kiến trúc và mục đích ứng dụng.', 'ledmofan'); ?>
        </p>
      </div>

      <!-- Solutions Grid -->
      <div class="space-y-16">
        
        <!-- Segment 1: Trong nhà -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div class="lg:col-span-5 relative group gsap-reveal" data-direction="right" data-delay="0.2">
            <div class="relative rounded-xl overflow-hidden border border-slate-200 aspect-[16/10] shadow-md bg-slate-900">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services-indoor.webp'); ?>" alt="Màn hình LED lắp trong nhà" class="w-full h-full object-cover" width="600" height="375" loading="lazy" decoding="async">
            </div>
          </div>
          <div class="lg:col-span-7 space-y-4 gsap-reveal pl-0 lg:pl-6" data-direction="left" data-delay="0.3">
            <span class="text-xs font-bold text-mofan-cyan uppercase tracking-wider font-mono">01. INDOOR SOLUTIONS</span>
            <h3 class="text-2xl font-extrabold text-mofan-dark"><?php _e('Màn hình LED lắp trong nhà (P0.9 - P3)', 'ledmofan'); ?></h3>
            <p class="text-slate-600 text-sm leading-relaxed font-normal">
              <?php _e('Giải pháp màn hình LED trong nhà của LED Mofan đem lại chất lượng hiển thị chân thực với dải màu rộng, độ tương phản cao và góc nhìn lên tới 160 độ. Thích hợp cho phòng họp hội đồng, phòng điều hành trung tâm, khán phòng tiệc cưới và showroom trưng bày sản phẩm.', 'ledmofan'); ?>
            </p>
            <div class="pt-2">
              <a href="<?php echo esc_url(home_url('/man-hinh-led-trong-nha/')); ?>" class="inline-flex items-center justify-center gap-1.5 px-6 py-2.5 rounded-full bg-mofan-cyan hover:bg-[#259bb3] text-white text-xs font-bold uppercase tracking-wider transition-all duration-300 shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan focus-visible:ring-offset-2">
                <?php _e('Xem chi tiết giải pháp', 'ledmofan'); ?> <i class="ph-bold ph-caret-double-right" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Segment 2: Ngoài trời -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div class="lg:col-span-7 space-y-4 gsap-reveal pr-0 lg:pr-6 order-2 lg:order-1" data-direction="right" data-delay="0.3">
            <span class="text-xs font-bold text-mofan-green uppercase tracking-wider font-mono">02. OUTDOOR SOLUTIONS</span>
            <h3 class="text-2xl font-extrabold text-mofan-dark"><?php _e('Màn hình LED lắp ngoài trời (P2.5 - P10)', 'ledmofan'); ?></h3>
            <p class="text-slate-600 text-sm leading-relaxed font-normal">
              <?php _e('Hệ thống màn hình LED ngoài trời của Mofan đạt chuẩn kháng nước kháng bụi IP65/IP66, độ sáng lên tới 7,500 nits giúp nội dung hiển thị rõ ràng ngay cả dưới ánh nắng chói chang. Thiết kế cabinet nhôm đúc tản nhiệt tự nhiên, vận hành bền bỉ 24/7.', 'ledmofan'); ?>
            </p>
            <div class="pt-2">
              <a href="<?php echo esc_url(home_url('/man-hinh-led-ngoai-troi/')); ?>" class="inline-flex items-center justify-center gap-1.5 px-6 py-2.5 rounded-full bg-mofan-green hover:bg-[#7ab133] text-white text-xs font-bold uppercase tracking-wider transition-all duration-300 shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-green focus-visible:ring-offset-2">
                <?php _e('Xem chi tiết giải pháp', 'ledmofan'); ?> <i class="ph-bold ph-caret-double-right" aria-hidden="true"></i>
              </a>
            </div>
          </div>
          <div class="lg:col-span-5 relative group gsap-reveal order-1 lg:order-2" data-direction="left" data-delay="0.2">
            <div class="relative rounded-xl overflow-hidden border border-slate-200 aspect-[16/10] shadow-md bg-slate-900">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services-outdoor.webp'); ?>" alt="Màn hình LED lắp ngoài trời" class="w-full h-full object-cover" width="600" height="375" loading="lazy" decoding="async">
            </div>
          </div>
        </div>

      </div>

    </div>

    <!-- SECTION 5: CALL TO ACTION (CTA) -->
    <div class="gsap-reveal" data-direction="up" data-delay="0.2">
      <div class="relative rounded-3xl overflow-hidden bg-mofan-dark border border-white/10 p-8 sm:p-12 text-center max-w-4xl mx-auto shadow-2xl">
        <div class="absolute inset-0 mofan-module-grid opacity-10"></div>
        <div class="relative z-10 space-y-6">
          <span class="text-xs font-bold text-mofan-green uppercase tracking-widest font-mono"><?php _e('KHẢO SÁT & BÁO GIÁ DỰ ÁN', 'ledmofan'); ?></span>
          <h3 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight uppercase">
            <?php _e('Bạn đang tìm kiếm giải pháp màn hình LED chuẩn kỹ thuật?', 'ledmofan'); ?>
          </h3>
          <p class="text-slate-300 text-xs max-w-xl mx-auto leading-relaxed font-normal">
            <?php _e('LED Mofan hỗ trợ khảo sát thực địa tận nơi và lên thiết kế bản vẽ kỹ thuật chi tiết hoàn toàn miễn phí. Đội ngũ kỹ sư sẽ tư vấn cấu hình tối ưu nhất cho không gian và ngân sách của bạn.', 'ledmofan'); ?>
          </p>
          <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
            <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-mofan-cyan to-mofan-green hover:opacity-90 text-white font-extrabold text-xs uppercase px-8 py-4 rounded-full tracking-wider shadow-lg transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan focus-visible:ring-offset-2">
              <?php _e('Yêu cầu báo giá nhanh', 'ledmofan'); ?>
              <i class="ph-bold ph-arrow-right text-[11px]" aria-hidden="true"></i>
            </a>
            <a href="tel:0931056111" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-white/20 hover:border-white/50 text-white font-bold text-xs uppercase px-8 py-4 rounded-full tracking-wider transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-green focus-visible:ring-offset-2">
              <i class="ph-fill ph-phone-call text-[13px] text-mofan-green" aria-hidden="true"></i>
              <span>Hotline: 0931.056.111</span>
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<?php
$this->renderFooter($footer_type ?? 'default');
?>
