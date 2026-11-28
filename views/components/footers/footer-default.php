<?php
/**
 * LEDMofan — footer: rounded light card, same language as the header.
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
  <div class="ui-container pb-5 sm:pb-6">
    <div class="ui-footer-card">

      <!-- Top: brand + call to action -->
      <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8 pb-10 sm:pb-12 border-b border-ui-line">
        <div class="max-w-[520px]">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex" aria-label="LEDMofan">
            <img src="<?php echo esc_url($footer_logo); ?>" alt="LEDMofan" width="164" height="40" loading="lazy" class="h-10 w-auto">
          </a>
          <p class="mt-5 text-[clamp(1.25rem,1.1rem+.6vw,1.6rem)] leading-snug font-medium tracking-tight text-ui-ink"><?php echo esc_html($brand['tagline']); ?>.</p>
          <p class="mt-3 text-[15px] leading-relaxed text-ui-muted"><?php echo esc_html($brand['description']); ?></p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
          <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="ui-btn ui-btn--primary"><?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
          <a href="<?php echo esc_url($brand['hotline_tel']); ?>" class="ui-btn ui-btn--light"><i class="ph ph-phone" aria-hidden="true"></i><?php echo esc_html($brand['hotline']); ?></a>
        </div>
      </div>

      <!-- Middle: contact + links -->
      <div class="grid gap-10 lg:gap-12 lg:grid-cols-[1.25fr_2fr] py-10 sm:py-12">
        <div class="grid gap-3 content-start">
          <a href="mailto:<?php echo esc_attr($brand['email']); ?>" class="ui-footer-contact"><i class="ph ph-envelope-simple" aria-hidden="true"></i><span><span class="ui-footer-label"><?php esc_html_e('Email', 'ledmofan'); ?></span><?php echo esc_html($brand['email']); ?></span></a>
          <a href="<?php echo esc_url($brand['hotline_tel']); ?>" class="ui-footer-contact"><i class="ph ph-headset" aria-hidden="true"></i><span><span class="ui-footer-label"><?php esc_html_e('Hotline 24/7', 'ledmofan'); ?></span><?php echo esc_html($brand['hotline']); ?></span></a>
          <?php foreach ($brand['offices'] as $office): ?>
            <a href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode($office['address']); ?>" target="_blank" rel="noopener" class="ui-footer-contact"><i class="ph ph-map-pin" aria-hidden="true"></i><span><span class="ui-footer-label"><?php echo esc_html($office['label']); ?></span><?php echo esc_html($office['address']); ?></span></a>
          <?php endforeach; ?>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-8">
          <?php foreach ($columns as $title => $links): ?>
            <nav aria-label="<?php echo esc_attr($title); ?>">
              <p class="ui-footer-title"><?php echo esc_html($title); ?></p>
              <ul class="grid gap-2.5">
                <?php foreach ($links as [$label, $url]): ?>
                  <li><a class="ui-footer-link" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
                <?php endforeach; ?>
              </ul>
            </nav>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Bottom -->
      <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-5 pt-6 border-t border-ui-line text-[13px] text-ui-muted">
        <p>© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html($brand['legal_name']); ?> · <?php echo esc_html(sprintf(__('MST %1$s, cấp bởi %2$s', 'ledmofan'), $brand['tax_id'], $brand['tax_issuer'])); ?></p>
        <div class="flex items-center gap-2">
          <a href="<?php echo esc_url($brand['facebook']); ?>" target="_blank" rel="noopener" class="ui-footer-social" aria-label="Facebook"><i class="ph ph-facebook-logo" aria-hidden="true"></i></a>
          <a href="<?php echo esc_url($brand['zalo']); ?>" target="_blank" rel="noopener" class="ui-footer-social !w-auto px-3.5 text-[12.5px] font-semibold" aria-label="Zalo">Zalo</a>
          <a href="<?php echo esc_url($brand['map']); ?>" target="_blank" rel="noopener" class="ui-footer-social" aria-label="<?php esc_attr_e('Bản đồ', 'ledmofan'); ?>"><i class="ph ph-map-trifold" aria-hidden="true"></i></a>
        </div>
      </div>

      <p class="ui-footer-wordmark" aria-hidden="true">LEDMofan</p>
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
