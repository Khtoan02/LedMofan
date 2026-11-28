<?php
/**
 * Contact Page View Template
 *
 * @var array  $page
 * @var string $header_type
 * @var string $footer_type
 */

$this->renderHeader($header_type ?? 'default');
?>

<!-- Premium Contact Page Wrapper (Light Theme) -->
<main class="relative bg-mofan-light pt-28 md:pt-48 pb-24 overflow-hidden min-h-[80vh]">
  
  <!-- Glowing Background Orbs -->
  <div class="glow-cyan top-0 left-1/4 opacity-15"></div>
  <div class="glow-green bottom-0 right-1/4 opacity-10"></div>

  <div class="max-w-[1440px] mx-auto px-4 lg:px-8 relative z-10">

    <!-- Breadcrumbs -->
    <nav aria-label="Breadcrumb" class="mb-6 text-xs font-semibold text-slate-400 uppercase tracking-widest flex items-center gap-2">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="text-slate-500 hover:text-mofan-cyan transition-colors">
        <?php _e('Trang chủ', 'ledmofan'); ?>
      </a>
      <span class="text-slate-400">/</span>
      <span class="text-slate-700"><?php echo esc_html($page['title']); ?></span>
    </nav>

    <!-- Header block -->
    <div class="max-w-3xl mb-16 space-y-4">
      <div class="w-12 h-1 bg-gradient-to-r from-mofan-cyan to-mofan-green rounded-full"></div>
      <span class="block text-[11px] font-bold text-mofan-cyan uppercase tracking-widest font-mono"><?php _e('KẾT NỐI VỚI LED MOFAN', 'ledmofan'); ?></span>
      <h1 class="text-3xl sm:text-5xl font-extrabold text-mofan-dark tracking-tight leading-tight uppercase">
        <?php echo esc_html($page['title']); ?>
      </h1>
      <p class="text-slate-600 text-sm leading-relaxed font-normal">
        <?php _e('Quý khách hàng cần tư vấn kỹ thuật màn hình LED, yêu cầu bản vẽ phối cảnh 3D hoặc nhận báo giá dự toán thi công nhanh chóng, vui lòng gửi thông tin theo biểu mẫu hoặc liên hệ trực tiếp với hệ thống văn phòng LED Mofan.', 'ledmofan'); ?>
      </p>
    </div>

    <!-- Contact Split Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-20">
      
      <!-- Left side: Office Address Cards (span-7) -->
      <div class="lg:col-span-7 space-y-6">
        
        <h3 class="text-lg font-extrabold text-mofan-dark flex items-center gap-2 mb-4">
          <i class="ph-fill ph-map-pin text-mofan-cyan text-xl" aria-hidden="true"></i>
          <?php _e('Hệ thống văn phòng & Chi nhánh', 'ledmofan'); ?>
        </h3>

        <!-- HN HQ Card -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm space-y-3 hover:border-mofan-cyan/40 transition-colors">
          <div class="flex justify-between items-center border-b border-slate-100 pb-2">
            <span class="text-xs font-extrabold text-mofan-cyan uppercase tracking-widest"><?php _e('Trụ sở & VP Hà Nội', 'ledmofan'); ?></span>
            <span class="text-[9px] bg-cyan-50 text-mofan-cyan font-bold px-2 py-0.5 rounded border border-mofan-cyan/20 uppercase font-mono">Headquarters</span>
          </div>
          <ul class="space-y-2 text-xs text-slate-600">
            <li class="flex items-start gap-2.5">
              <i class="ph-fill ph-map-pin text-mofan-cyan mt-0.5 shrink-0 text-sm" aria-hidden="true"></i>
              <span><?php _e('Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì, Quận Nam Từ Liêm, TP. Hà Nội', 'ledmofan'); ?></span>
            </li>
            <li class="flex items-start gap-2.5">
              <i class="ph-fill ph-phone-call text-mofan-cyan mt-0.5 shrink-0 text-sm" aria-hidden="true"></i>
              <span>Hotline Báo giá: <a href="tel:0931056111" class="text-mofan-dark font-bold hover:text-mofan-cyan transition-colors">0931.056.111</a></span>
            </li>
            <li class="flex items-start gap-2.5">
              <i class="ph-fill ph-envelope text-mofan-cyan mt-0.5 shrink-0 text-sm" aria-hidden="true"></i>
              <span>Email: <a href="mailto:contact@ledmofan.com" class="text-slate-700 hover:text-mofan-cyan transition-colors">contact@ledmofan.com</a></span>
            </li>
          </ul>
        </div>

        <!-- HCMC CN Card -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm space-y-3 hover:border-mofan-cyan/40 transition-colors">
          <div class="flex justify-between items-center border-b border-slate-100 pb-2">
            <span class="text-xs font-extrabold text-mofan-green uppercase tracking-widest"><?php _e('Văn phòng TP. Hồ Chí Minh', 'ledmofan'); ?></span>
            <span class="text-[9px] bg-green-50 text-mofan-green font-bold px-2 py-0.5 rounded border border-mofan-green/20 uppercase font-mono">South Branch</span>
          </div>
          <ul class="space-y-2 text-xs text-slate-600">
            <li class="flex items-start gap-2.5">
              <i class="ph-fill ph-map-pin text-mofan-green mt-0.5 shrink-0 text-sm" aria-hidden="true"></i>
              <span><?php _e('Số 3/20 Đường số 3, Khu phố 3, Phường Hiệp Bình Phước, TP. Thủ Đức, TP. HCM', 'ledmofan'); ?></span>
            </li>
            <li class="flex items-start gap-2.5">
              <i class="ph-fill ph-phone-call text-mofan-green mt-0.5 shrink-0 text-sm" aria-hidden="true"></i>
              <span>Điện thoại: <a href="tel:02866728779" class="text-mofan-dark font-bold hover:text-mofan-green transition-colors">0286.672.8779</a> - Hotline: <a href="tel:0931056111" class="text-mofan-dark font-bold hover:text-mofan-green transition-colors">0931.056.111</a></span>
            </li>
          </ul>
        </div>

        <!-- Online Support Box -->
        <div class="p-6 rounded-2xl bg-mofan-dark text-white border border-white/10 shadow-md">
          <div class="flex items-center gap-3 mb-2">
            <i class="ph-fill ph-clock text-mofan-green text-xl" aria-hidden="true"></i>
            <h4 class="text-sm font-bold uppercase tracking-wider"><?php _e('Thời gian làm việc & Tiếp nhận dự án', 'ledmofan'); ?></h4>
          </div>
          <p class="text-xs text-slate-300 leading-relaxed font-light">
            <?php _e('Thứ Hai - Thứ Bảy: 8:00 - 18:00. Kỹ sư trực tuyến 24/7 giải quyết các sự cố gấp cho các chương trình, hội nghị và sự kiện.', 'ledmofan'); ?>
          </p>
        </div>

      </div>

      <!-- Right side: Fast Inquiry Form (span-5) -->
      <div class="lg:col-span-5">
        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-xl space-y-6">
          <div class="space-y-2 border-b border-slate-100 pb-4">
            <h3 class="text-xl font-black text-mofan-dark uppercase tracking-tight"><?php _e('Yêu cầu báo giá nhanh', 'ledmofan'); ?></h3>
            <p class="text-xs text-slate-500 font-normal">
              <?php _e('Hãy điền nhu cầu của bạn, kỹ sư tư vấn LED Mofan sẽ liên hệ phản hồi dự toán trong 15 phút.', 'ledmofan'); ?>
            </p>
          </div>

          <form action="#" method="POST" class="space-y-4">
            <div class="space-y-1">
              <label for="contact_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?php _e('Họ và tên của bạn *', 'ledmofan'); ?></label>
              <input type="text" id="contact_name" name="contact_name" autocomplete="name" required placeholder="<?php _e('Nguyễn Văn A', 'ledmofan'); ?>" 
                     class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-mofan-cyan focus:ring-1 focus:ring-mofan-cyan transition-colors bg-slate-50/50">
            </div>

            <div class="space-y-1">
              <label for="contact_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?php _e('Số điện thoại / Zalo *', 'ledmofan'); ?></label>
              <input type="tel" id="contact_phone" name="contact_phone" autocomplete="tel" required placeholder="<?php _e('Ví dụ: 0931056111', 'ledmofan'); ?>" 
                     class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-mofan-cyan focus:ring-1 focus:ring-mofan-cyan transition-colors bg-slate-50/50">
            </div>

            <div class="space-y-1">
              <label for="contact_demand" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?php _e('Nhu cầu lắp đặt', 'ledmofan'); ?></label>
              <select id="contact_demand" name="contact_demand" class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-mofan-cyan focus:ring-1 focus:ring-mofan-cyan transition-colors bg-slate-50/50">
                <option value="indoor"><?php _e('Màn hình LED trong nhà (P0.9 - P3)', 'ledmofan'); ?></option>
                <option value="outdoor"><?php _e('Màn hình LED ngoài trời (P2.5 - P10)', 'ledmofan'); ?></option>
                <option value="meeting"><?php _e('Màn hình LED phòng họp / hội trường', 'ledmofan'); ?></option>
                <option value="videowall"><?php _e('Màn hình ghép Videowall', 'ledmofan'); ?></option>
                <option value="building"><?php _e('LED trang trí tòa nhà', 'ledmofan'); ?></option>
              </select>
            </div>

            <div class="space-y-1">
              <label for="contact_message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider"><?php _e('Kích thước dự kiến hoặc ghi chú', 'ledmofan'); ?></label>
              <textarea id="contact_message" name="contact_message" rows="3" placeholder="<?php _e('Ví dụ: Cần lắp màn hình P2 kích thước 3m x 2m cho hội trường tại Hà Nội...', 'ledmofan'); ?>" 
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-mofan-cyan focus:ring-1 focus:ring-mofan-cyan transition-colors bg-slate-50/50"></textarea>
            </div>

            <button type="submit" class="w-full py-4 rounded-xl bg-gradient-to-r from-mofan-cyan to-mofan-green hover:opacity-90 text-white font-extrabold text-xs uppercase tracking-wider shadow-lg transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan focus-visible:ring-offset-2">
              <?php _e('Gửi yêu cầu khảo sát & Báo giá', 'ledmofan'); ?>
            </button>
          </form>
        </div>
      </div>

    </div>

  </div>
</main>

<?php
$this->renderFooter($footer_type ?? 'default');
?>
