<?php
/**
 * LED Mofan — footer (2026 light UI, dark base).
 */

defined('ABSPATH') || exit;

// The site_logo option is shared by every theme on this install, so use the brand file.
$footer_logo = get_template_directory_uri() . '/assets/images/ledmofan-logo-480.webp';
$brand = ledmofan_brand();
$menus = function_exists('ledmofan_header_menu_settings') ? ledmofan_header_menu_settings() : [];
$menu_url = static function ($key, $fallback = '/') use ($menus) {
    return $menus[$key]['url'] ?? home_url($fallback);
};

$columns = [
    __('Sản phẩm', 'ledmofan') => [
        [__('Màn hình LED', 'ledmofan'), $menu_url('led', '/man-hinh-led/')],
        [__('Màn hình ghép', 'ledmofan'), $menu_url('videowall', '/man-hinh-ghep/')],
        [__('LED trang trí toà nhà', 'ledmofan'), ledmofan_managed_page_url('building_led')],
        [__('Âm thanh', 'ledmofan'), $menu_url('audio', '/am-thanh/')],
        [__('Dự án đã thi công', 'ledmofan'), ledmofan_url_for_slug('hang-muc-da-thi-cong')],
    ],
    __('Công ty', 'ledmofan') => [
        [__('Giới thiệu', 'ledmofan'), ledmofan_managed_page_url('about')],
                [__('Dịch vụ lắp đặt', 'ledmofan'), ledmofan_managed_page_url('services')],
        [__('Tin tức', 'ledmofan'), ledmofan_managed_page_url('blog')],
        [__('Cam kết chất lượng', 'ledmofan'), ledmofan_managed_page_url('commitment')],
        [__('Tuyển dụng', 'ledmofan'), ledmofan_managed_page_url('careers')],
    ],
    __('Hỗ trợ', 'ledmofan') => [
        [__('Chính sách bảo hành', 'ledmofan'), ledmofan_url_for_slug('chinh-sach-bao-hanh')],
        [__('Chính sách bán hàng', 'ledmofan'), ledmofan_url_for_slug('chinh-sach-ban-hang')],
        [__('Phương thức thanh toán', 'ledmofan'), ledmofan_url_for_slug('phuong-thuc-thanh-toan')],
        [__('Bảo mật thông tin', 'ledmofan'), ledmofan_url_for_slug('chinh-sach-bao-mat')],
        [__('Liên hệ', 'ledmofan'), ledmofan_managed_page_url('contact')],
    ],
];
?>
<footer id="site-footer" class="ui-footer">
  <div class="ui-container pt-16 sm:pt-20 pb-10">
    <div class="grid gap-12 lg:grid-cols-[1.3fr_2fr]">

      <div class="max-w-[420px]">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center rounded-2xl bg-white px-4 py-3" aria-label="LEDMofan">
          <img src="<?php echo esc_url($footer_logo); ?>" alt="LEDMofan" width="148" height="36" loading="lazy" class="h-9 w-auto">
        </a>
        <p class="mt-6 text-[15px] leading-relaxed"><?php echo esc_html($brand['description']); ?></p>

        <div class="mt-8 grid gap-3 text-[15px]">
          <a href="<?php echo esc_url($brand['hotline_tel']); ?>" class="flex items-center gap-3 text-white"><i class="ph ph-phone text-[18px] text-brand-400" aria-hidden="true"></i><?php echo esc_html($brand['hotline']); ?><span class="text-white/50 text-[13px]">· 24/7</span></a>
          <a href="mailto:<?php echo esc_attr($brand['email']); ?>" class="flex items-center gap-3"><i class="ph ph-envelope-simple text-[18px] text-brand-400" aria-hidden="true"></i><?php echo esc_html($brand['email']); ?></a>
          <?php foreach ($brand['offices'] as $office): ?>
            <p class="flex items-start gap-3"><i class="ph ph-map-pin text-[18px] text-brand-400 mt-0.5" aria-hidden="true"></i><span><span class="block text-white/90"><?php echo esc_html($office['label']); ?></span><?php echo esc_html($office['address']); ?></span></p>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 gap-10">
        <?php foreach ($columns as $title => $links): ?>
          <nav aria-label="<?php echo esc_attr($title); ?>">
            <p class="ui-footer-title"><?php echo esc_html($title); ?></p>
            <ul class="grid gap-3 text-[15px]">
              <?php foreach ($links as [$label, $url]): ?>
                <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </nav>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="mt-16 pt-8 border-t border-white/10 flex flex-col-reverse lg:flex-row gap-6 lg:items-center lg:justify-between text-[13px]">
      <div class="grid gap-1">
        <p>© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html($brand['legal_name']); ?>.</p>
        <p class="text-white/45"><?php echo esc_html(sprintf(__('MST: %1$s — Cấp bởi %2$s', 'ledmofan'), $brand['tax_id'], $brand['tax_issuer'])); ?></p>
      </div>
      <div class="flex items-center gap-2">
        <a href="<?php echo esc_url($brand['facebook']); ?>" target="_blank" rel="noopener" class="grid place-items-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/15" aria-label="Facebook"><i class="ph ph-facebook-logo text-[18px]" aria-hidden="true"></i></a>
        <a href="<?php echo esc_url($brand['zalo']); ?>" target="_blank" rel="noopener" class="grid place-items-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/15 text-[12px] font-semibold" aria-label="Zalo">Zalo</a>
        <a href="<?php echo esc_url($brand['map']); ?>" target="_blank" rel="noopener" class="grid place-items-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/15" aria-label="<?php esc_attr_e('Bản đồ', 'ledmofan'); ?>"><i class="ph ph-map-trifold text-[18px]" aria-hidden="true"></i></a>
      </div>
    </div>
  </div>
</footer>

<script type="application/ld+json">
<?php echo wp_json_encode([
    '@context'  => 'https://schema.org',
    '@type'     => 'LocalBusiness',
    '@id'       => home_url('/#organization'),
    'name'      => $brand['name'],
    'legalName' => $brand['legal_name'],
    'foundingDate' => (string) $brand['founded'],
    'taxID'     => $brand['tax_id'],
    'image'     => $footer_logo,
    'logo'      => $footer_logo,
    'url'       => home_url('/'),
    'telephone' => '+84931056111',
    'email'     => $brand['email'],
    'address'   => [
        '@type' => 'PostalAddress',
        'streetAddress' => '257/77 Bình Thành, Phường Bình Hưng Hoà B',
        'addressLocality' => 'Quận Bình Tân',
        'addressRegion' => 'TP. Hồ Chí Minh',
        'addressCountry' => 'VN',
    ],
    'sameAs' => [$brand['facebook'], $brand['map']],
    'contactPoint' => [
        ['@type' => 'ContactPoint', 'telephone' => '+84931056111', 'contactType' => 'sales', 'areaServed' => 'VN', 'availableLanguage' => ['Vietnamese'], 'hoursAvailable' => 'Mo-Su 00:00-23:59'],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>

<?php wp_footer(); ?>
</body>
</html>
