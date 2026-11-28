<?php
/**
 * Privileges Card Component - LED Mofan Technical Standard
 *
 * Usage:
 * get_template_part('views/components/privileges-card', null, [
 *     'title'         => 'Đặc Quyền Dịch Vụ',
 *     'subtitle'      => 'Dẫn đầu thị trường',
 *     'commitments'   => ['Hàng chính hãng 100% (CO/CQ)', 'Nguồn gốc xuất xứ rõ ràng', 'Giá cạnh tranh nhất thị trường'],
 *     'perks'         => ['Bảo hành chính hãng 24 – 36 tháng', 'Tư vấn kỹ thuật MIỄN PHÍ 24/7', 'Khảo sát hiện trạng & vẽ 3D miễn phí'],
 *     'package_title' => 'Trọn bộ thiết bị',
 *     'package_desc'  => 'Module LED nhập khẩu cao cấp, Video Processor chuyên dụng, Khung nhôm định hình, Nguồn & cáp tín hiệu đồng bộ.'
 * ]);
 *
 * @var array $args Passed arguments
 */

$title         = $args['title'] ?? __('Đặc Quyền Dịch Vụ', 'ledmofan');
$subtitle      = $args['subtitle'] ?? __('Chuẩn kỹ thuật module – Dịch vụ chuyên nghiệp', 'ledmofan');
$commitments   = $args['commitments'] ?? [
    __('Hàng chính hãng 100% (CO/CQ chuẩn quốc tế)', 'ledmofan'),
    __('Nguồn gốc xuất xứ module minh bạch', 'ledmofan'),
    __('Báo giá kỹ thuật chuẩn xác, không chi phí ẩn', 'ledmofan'),
];
$perks         = $args['perks'] ?? [
    __('Bảo hành chính hãng 24 – 36 tháng tận nơi', 'ledmofan'),
    __('Tư vấn giải pháp kỹ thuật 24/7', 'ledmofan'),
    __('Khảo sát hiện trạng & phối cảnh 3D miễn phí', 'ledmofan'),
];
$package_title = $args['package_title'] ?? __('Trọn bộ thiết bị bàn giao', 'ledmofan');
$package_desc  = $args['package_desc'] ?? __('Module LED nhập khẩu chính hãng, Bộ xử lý hình ảnh Video Processor chuyên dụng, Khung nhôm định hình chịu lực, Bộ nguồn và cáp tín hiệu đồng bộ.', 'ledmofan');
$class         = $args['class'] ?? '';
?>

<!-- PRIVILEGES CARD — LED Mofan Executive Dark & Cyan Grid -->
<div class="mofan-privileges-card relative rounded-2xl p-5 md:p-6 lg:p-7 mb-6 overflow-hidden bg-mofan-dark border border-white/10 text-white shadow-xl <?php echo esc_attr($class); ?>">
    <!-- Technical Grid Pattern -->
    <div class="absolute inset-0 mofan-tech-grid opacity-25 pointer-events-none"></div>

    <!-- Cyan/Green Ambient Glow -->
    <div class="absolute -top-16 -right-10 w-56 h-56 bg-mofan-cyan rounded-full opacity-[0.10] blur-[60px] pointer-events-none"></div>
    <div class="absolute -bottom-16 -left-10 w-44 h-44 bg-mofan-green rounded-full opacity-[0.08] blur-[50px] pointer-events-none"></div>

    <!-- Top specular hairline -->
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-mofan-cyan to-transparent"></div>

    <!-- Header -->
    <div class="flex items-center gap-3.5 mb-4 relative z-10">
        <div class="w-11 h-11 md:w-12 md:h-12 rounded-xl flex items-center justify-center bg-mofan-cyan/15 border border-mofan-cyan/30 text-mofan-cyan shadow-sm shrink-0">
            <i class="ph-bold ph-certificate text-2xl text-mofan-cyan" aria-hidden="true"></i>
        </div>
        <div>
            <h3 class="font-heading font-black text-lg md:text-xl tracking-wider uppercase text-white"><?php echo esc_html($title); ?></h3>
            <?php if (!empty($subtitle)): ?>
                <p class="text-xs text-mofan-cyan font-medium mt-0.5 tracking-wide"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="w-full h-px bg-white/10 mb-5 relative z-10"></div>

    <!-- 2 Columns -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6 relative z-10">
        <!-- Cam kết chất lượng -->
        <?php if (!empty($commitments)): ?>
        <div>
            <h4 class="text-xs lg:text-sm font-bold text-mofan-cyan uppercase tracking-wider mb-3 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-mofan-cyan"></span>
                <span><?php _e('Cam kết tiêu chuẩn', 'ledmofan'); ?></span>
            </h4>
            <ul class="space-y-2.5">
                <?php foreach ($commitments as $item): ?>
                    <li class="flex items-start gap-2.5 text-slate-200 hover:text-white transition-colors">
                        <i class="ph-bold ph-check-circle text-mofan-green text-base mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                        <span class="text-sm leading-snug font-medium"><?php echo esc_html($item); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Chính sách & Đặc quyền -->
        <?php if (!empty($perks)): ?>
        <div class="md:pl-6 md:border-l md:border-white/10">
            <h4 class="text-xs lg:text-sm font-bold text-mofan-cyan uppercase tracking-wider mb-3 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-mofan-green"></span>
                <span><?php _e('Đặc quyền khách hàng', 'ledmofan'); ?></span>
            </h4>
            <ul class="space-y-2.5">
                <?php foreach ($perks as $item): ?>
                    <li class="flex items-start gap-2.5 text-slate-200 hover:text-white transition-colors">
                        <i class="ph-bold ph-shield-check text-mofan-cyan text-base mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                        <span class="text-sm leading-snug font-medium"><?php echo esc_html($item); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>

    <!-- Trọn bộ thiết bị -->
    <?php if (!empty($package_title) || !empty($package_desc)): ?>
    <div class="mt-5 pt-4 border-t border-white/10 relative z-10">
        <?php if (!empty($package_title)): ?>
        <h4 class="text-xs lg:text-sm font-bold text-slate-300 uppercase tracking-wider mb-2 flex items-center gap-2">
            <i class="ph-bold ph-package text-mofan-cyan text-base" aria-hidden="true"></i>
            <span><?php echo esc_html($package_title); ?></span>
        </h4>
        <?php endif; ?>
        <?php if (!empty($package_desc)): ?>
        <div class="rounded-xl p-3 lg:p-3.5 border border-white/10 bg-white/5">
            <p class="text-xs lg:text-sm text-slate-300 leading-relaxed font-normal">
                <?php echo esc_html($package_desc); ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
