<?php
/**
 * Service Quality Commitment View Template
 *
 * @var array  $page
 * @var string $header_type
 * @var string $footer_type
 */

$this->renderHeader($header_type ?? 'default');
?>

<!-- Premium Commitment Page Wrapper (Light Theme with Brand Accents) -->
<main class="relative bg-[#FAFAFA] pt-28 md:pt-64 pb-24 overflow-hidden min-h-[80vh]">
  
  <!-- Glowing Background Orbs -->
  <div class="glow-green -top-20 -right-20 opacity-10"></div>
  <div class="glow-cyan bottom-10 left-10 opacity-5"></div>

  <!-- Dong Son drum watermark -->

  <div class="max-w-[1440px] mx-auto px-4 lg:px-8 relative z-10">

    <!-- Breadcrumbs -->
    <nav aria-label="Breadcrumb" class="gsap-reveal mb-6 text-xs font-semibold text-slate-400 uppercase tracking-widest flex items-center gap-2" data-direction="up" data-delay="0.1">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="text-slate-500 hover:text-accent-green transition-colors">
        <?php _e('Trang chủ', 'ledmofan'); ?>
      </a>
      <span class="text-slate-400">/</span>
      <span class="text-slate-650"><?php echo esc_html($page['title']); ?></span>
    </nav>

    <!-- SECTION 1: HERO TITLE & INTRODUCTION -->
    <div class="max-w-3xl mx-auto text-center mb-16 space-y-6 gsap-reveal" data-direction="up" data-delay="0.2">
      <div class="w-16 h-1 bg-gradient-to-r from-accent-cyan to-accent-green rounded-full mx-auto"></div>
      <span class="block text-xs font-bold text-accent-cyan uppercase tracking-widest font-mono"><?php _e('GIÁ TRỊ NIỀM TIN', 'ledmofan'); ?></span>
      <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight uppercase">
        <?php echo esc_html($page['title']); ?>
      </h1>
      <div class="text-slate-650 text-sm sm:text-base leading-relaxed space-y-4 font-light">
        <p>
          <?php _e('Công ty Cổ phần Công nghệ Mofan Việt Nam vinh dự được đồng hành và cung cấp giải pháp hiển thị cho quý khách hàng, cơ quan và doanh nghiệp. Chúng tôi cam kết mang lại giải pháp tối ưu với ba tiêu chí cốt lõi: Tận Tâm, Nhanh Chóng và Trọn Vẹn.', 'ledmofan'); ?>
        </p>
        <p>
          <?php _e('Chúng tôi luôn đặt niềm tin và sự hài lòng của khách hàng lên hàng đầu. Với năng lực kỹ thuật và quy trình thi công chuẩn mực, LED Mofan cam kết đáp ứng và vượt trên kỳ vọng của đối tác.', 'ledmofan'); ?>
        </p>
      </div>
    </div>

    <!-- SECTION 2: 3 TIÊU CHÍ LỚN (3T GRID) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">
      
      <!-- Tiêu chí 1: Tận Tâm -->
      <div class="p-8 sm:p-10 rounded-3xl glass-card border border-slate-200 bg-white/70 shadow-lg hover:shadow-xl hover:border-accent-cyan/30 transition-all duration-355 flex flex-col justify-between gsap-reveal" data-direction="up" data-delay="0.2">
        <div class="space-y-6">
          <div class="w-16 h-16 rounded-2xl bg-accent-cyan/10 flex items-center justify-center border border-accent-cyan/20 text-accent-cyan">
            <i class="ph-fill ph-hand-heart text-3xl"></i>
          </div>
          <div>
            <span class="block text-xs font-bold text-accent-cyan font-mono uppercase tracking-wider mb-1">01. DEDICATION</span>
            <h2 class="text-2xl font-black text-slate-900 tracking-wide"><?php _e('Tận Tâm', 'ledmofan'); ?></h2>
          </div>
          <div class="space-y-5 text-sm text-slate-650 leading-relaxed font-light">
            <div class="space-y-2">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-accent-cyan rounded-full"></span>
                <?php _e('Tâm huyết', 'ledmofan'); ?>
              </h3>
              <p class="pl-3.5 text-xs text-slate-500">
                <?php _e('Chúng tôi có đội ngũ nhân viên nhiệt tình và tâm huyết với công việc, đảm bảo sự hài lòng và tin tưởng của khách hàng.', 'ledmofan'); ?>
              </p>
            </div>
            <div class="space-y-2">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-accent-cyan rounded-full"></span>
                <?php _e('Hỗ trợ', 'ledmofan'); ?>
              </h3>
              <p class="pl-3.5 text-xs text-slate-500">
                <?php _e('Chúng tôi sẵn sàng lắng nghe và hỗ trợ khách hàng trong mọi thời điểm, đem đến trải nghiệm dịch vụ tốt nhất cho khách hàng.', 'ledmofan'); ?>
              </p>
            </div>
          </div>
        </div>
        <div class="pt-8 border-t border-slate-100 mt-8">
          <span class="text-xs font-semibold text-accent-cyan uppercase tracking-wider flex items-center gap-1.5">
            <?php _e('Lấy khách hàng làm trọng tâm', 'ledmofan'); ?>
          </span>
        </div>
      </div>

      <!-- Tiêu chí 2: Nhanh Chóng -->
      <div class="p-8 sm:p-10 rounded-3xl glass-card border border-slate-200 bg-white/70 shadow-lg hover:shadow-xl hover:border-accent-green/30 transition-all duration-355 flex flex-col justify-between gsap-reveal" data-direction="up" data-delay="0.3">
        <div class="space-y-6">
          <div class="w-16 h-16 rounded-2xl bg-accent-green/10 flex items-center justify-center border border-accent-green/20 text-accent-green">
            <i class="ph-fill ph-lightning text-3xl"></i>
          </div>
          <div>
            <span class="block text-xs font-bold text-accent-green font-mono uppercase tracking-wider mb-1">02. VELOCITY</span>
            <h2 class="text-2xl font-black text-slate-900 tracking-wide"><?php _e('Nhanh Chóng', 'ledmofan'); ?></h2>
          </div>
          <div class="space-y-5 text-sm text-slate-650 leading-relaxed font-light">
            <div class="space-y-2">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-accent-green rounded-full"></span>
                <?php _e('Phản hồi nhanh', 'ledmofan'); ?>
              </h3>
              <p class="pl-3.5 text-xs text-slate-500">
                <?php _e('Chúng tôi cam kết đáp ứng nhu cầu và yêu cầu của khách hàng trong thời gian ngắn nhất, đảm bảo thời gian phản hồi và xử lý yêu cầu của khách hàng nhanh chóng và hiệu quả.', 'ledmofan'); ?>
              </p>
            </div>
            <div class="space-y-2">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-accent-green rounded-full"></span>
                <?php _e('Phục vụ 24/7', 'ledmofan'); ?>
              </h3>
              <p class="pl-3.5 text-xs text-slate-500">
                <?php _e('Chúng tôi sẵn sàng phục vụ khách hàng bất kỳ lúc nào trong ngày, đem đến sự tiện lợi và thoải mái cho khách hàng.', 'ledmofan'); ?>
              </p>
            </div>
          </div>
        </div>
        <div class="pt-8 border-t border-slate-100 mt-8">
          <span class="text-xs font-semibold text-accent-green uppercase tracking-wider flex items-center gap-1.5">
            <?php _e('Đáp ứng tức thì 24/7', 'ledmofan'); ?>
          </span>
        </div>
      </div>

      <!-- Tiêu chí 3: Trọn Vẹn -->
      <div class="p-8 sm:p-10 rounded-3xl glass-card border border-slate-200 bg-white/70 shadow-lg hover:shadow-xl hover:border-green-500/30 transition-all duration-355 flex flex-col justify-between gsap-reveal" data-direction="up" data-delay="0.4">
        <div class="space-y-6">
          <div class="w-16 h-16 rounded-2xl bg-green-500/10 flex items-center justify-center border border-green-500/20 text-green-500">
            <i class="ph-fill ph-circle-wavy-check text-3xl"></i>
          </div>
          <div>
            <span class="block text-xs font-bold text-green-500 font-mono uppercase tracking-wider mb-1">03. INTEGRITY</span>
            <h2 class="text-2xl font-black text-slate-900 tracking-wide"><?php _e('Trọn Vẹn', 'ledmofan'); ?></h2>
          </div>
          <div class="space-y-5 text-sm text-slate-650 leading-relaxed font-light">
            <div class="space-y-2">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                <?php _e('Đầy đủ', 'ledmofan'); ?>
              </h3>
              <p class="pl-3.5 text-xs text-slate-500">
                <?php _e('Chúng tôi cam kết đem đến cho khách hàng những dịch vụ và sản phẩm đầy đủ và chính xác, đảm bảo mọi thủ tục trong hợp đồng được thực hiện đầy đủ.', 'ledmofan'); ?>
              </p>
            </div>
            <div class="space-y-2">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                <?php _e('Chất lượng', 'ledmofan'); ?>
              </h3>
              <p class="pl-3.5 text-xs text-slate-500">
                <?php _e('Chúng tôi đảm bảo mọi quy trình và tiêu chuẩn được thực hiện theo đúng hợp đồng, đem đến sự hài lòng và tin tưởng cho khách hàng về chất lượng dịch vụ và sản phẩm.', 'ledmofan'); ?>
              </p>
            </div>
          </div>
        </div>
        <div class="pt-8 border-t border-slate-100 mt-8">
          <span class="text-xs font-semibold text-green-500 uppercase tracking-wider flex items-center gap-1.5">
            <?php _e('Chuẩn mực chất lượng CO/CQ', 'ledmofan'); ?>
          </span>
        </div>
      </div>

    </div>

    <!-- SECTION 3: BOTTOM SLOGAN & PARTNERSHIP -->
    <div class="max-w-4xl mx-auto border-t border-slate-200 pt-16 flex flex-col md:flex-row items-center gap-12 gsap-reveal" data-direction="up" data-delay="0.2">
      <div class="md:w-1/2 space-y-4">
        <h3 class="text-2xl font-extrabold text-slate-900 leading-tight">
          <?php _e('Đối tác tin cậy - Đồng hành bền vững', 'ledmofan'); ?>
        </h3>
        <p class="text-slate-650 text-sm leading-relaxed font-light">
          <?php _e('Với đội ngũ kỹ sư giàu kinh nghiệm, LED Mofan tự hào mang đến cho khách hàng các giải pháp màn hình LED và thiết bị hiển thị chất lượng, đáp ứng trọn vẹn mọi yêu cầu kỹ thuật khắt khe.', 'ledmofan'); ?>
        </p>
      </div>
      <div class="md:w-1/2 p-8 rounded-3xl bg-mofan-dark text-white space-y-6 relative overflow-hidden shadow-xl border border-white/10">
        <div class="absolute inset-0 mofan-module-grid opacity-10"></div>
        <div class="relative z-10 space-y-3">
          <span class="text-xs font-bold text-mofan-green uppercase tracking-widest font-mono"><?php _e('KẾT NỐI NGAY', 'ledmofan'); ?></span>
          <p class="text-xs text-slate-300 font-light leading-relaxed">
            <?php _e('Hãy để LED Mofan trở thành đối tác tin cậy của quý khách hàng và cùng nhau xây dựng giải pháp hiển thị thành công, bền vững.', 'ledmofan'); ?>
          </p>
          <div class="flex flex-wrap items-center gap-4 pt-3">
            <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="inline-flex items-center gap-1.5 px-6 py-3 rounded-full bg-gradient-to-r from-mofan-cyan to-mofan-green text-white font-extrabold text-xs uppercase tracking-wider transition-all duration-300 shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan focus-visible:ring-offset-2">
              <?php _e('Liên hệ ngay', 'ledmofan'); ?>
              <i class="ph-bold ph-arrow-right text-[10px]" aria-hidden="true"></i>
            </a>
            <a href="tel:0931056111" class="inline-flex items-center gap-2 text-white font-bold text-xs uppercase hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-green focus-visible:ring-offset-2 rounded-lg px-2 py-1">
              <i class="ph-fill ph-phone-call text-[13px] text-mofan-green" aria-hidden="true"></i>
              <span>0931.056.111</span>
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
