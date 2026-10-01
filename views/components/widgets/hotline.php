<?php
/**
 * Reusable Sidebar Widget: Hotline Contact Info - LED Mofan Technical Standard
 */
?>
<div class="mofan-hotline-card relative rounded-2xl p-5 md:p-6 overflow-hidden shadow-md bg-gradient-to-br from-cyan-50/80 via-white to-slate-50 border border-slate-200 text-slate-800 group">
  <!-- Technical Grid Overlay -->
  <div class="absolute inset-0 mofan-tech-grid opacity-15 pointer-events-none"></div>

  <!-- Ambient Glows -->
  <div class="absolute -top-12 -right-8 w-48 h-48 bg-mofan-cyan rounded-full opacity-[0.08] blur-[50px] pointer-events-none"></div>
  <div class="absolute -bottom-12 -left-8 w-40 h-40 bg-mofan-green rounded-full opacity-[0.06] blur-[40px] pointer-events-none"></div>

  <!-- Top hairline -->
  <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-mofan-cyan to-transparent"></div>

  <div class="relative z-10 space-y-3.5">
    <div class="inline-flex items-center gap-1.5 bg-white/90 border border-cyan-200 text-mofan-cyan text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider shadow-xs">
      <span class="w-1.5 h-1.5 rounded-full bg-mofan-green animate-pulse"></span>
      <span>Hotline Tư Vấn 24/7</span>
    </div>
    
    <h3 class="text-sm font-black leading-tight uppercase font-heading text-slate-900 tracking-wide">
      Liên hệ tư vấn lắp đặt & báo giá
    </h3>
    
    <p class="text-xs text-slate-600 leading-relaxed font-normal">
      Nhận ngay dự toán tối ưu, bản vẽ kỹ thuật & khảo sát hiện trạng 3D hoàn toàn miễn phí.
    </p>
    
    <!-- Hairline Divider -->
    <div class="w-full h-px bg-slate-200 my-2"></div>
    
    <div class="flex items-center justify-between pt-1">
      <div class="flex flex-col">
        <span class="text-[10px] text-mofan-green uppercase font-extrabold tracking-wider">Hotline Báo Giá</span>
        <a href="tel:0931056111"
          class="text-base font-heading font-black text-slate-900 hover:text-mofan-cyan transition-colors tracking-wider">0931.056.111</a>
      </div>
      
      <a href="tel:0931056111"
        class="w-10 h-10 rounded-xl bg-mofan-cyan text-white flex items-center justify-center hover:bg-mofan-cyanDark hover:shadow-lg hover:shadow-mofan-cyan/30 hover:-translate-y-0.5 transition-all duration-300 shadow-sm"
        aria-label="Gọi hotline LED Mofan">
        <i class="ph-bold ph-phone-call text-base animate-pulse"></i>
      </a>
    </div>
  </div>
</div>
