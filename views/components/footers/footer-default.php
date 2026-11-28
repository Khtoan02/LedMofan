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
<footer id="site-footer" class="ui-footer" aria-labelledby="footer-heading">
  <h2 id="footer-heading" class="sr-only"><?php esc_html_e('Thông tin LEDMofan', 'ledmofan'); ?></h2>
  <div class="ui-container">

    <div class="ui-footer-grid">
      <!-- Brand -->
      <div class="ui-footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex" aria-label="LEDMofan">
          <img src="<?php echo esc_url($footer_logo); ?>" alt="LEDMofan" width="148" height="36" loading="lazy" class="h-9 w-auto">
        </a>
        <p class="mt-5 text-[14.5px] leading-relaxed text-ui-muted max-w-[300px]"><?php esc_html_e('Cung cấp, thi công lắp đặt màn hình LED và màn hình ghép trọn gói trên toàn quốc.', 'ledmofan'); ?></p>
        <div class="mt-6 flex items-center gap-2">
          <a href="<?php echo esc_url($brand['facebook']); ?>" target="_blank" rel="noopener" class="ui-footer-social" aria-label="Facebook"><i class="ph ph-facebook-logo" aria-hidden="true"></i></a>
          <a href="<?php echo esc_url($brand['zalo']); ?>" target="_blank" rel="noopener" class="ui-footer-social !w-auto px-3.5 text-[12.5px] font-semibold" aria-label="Zalo">Zalo</a>
          <a href="<?php echo esc_url($brand['map']); ?>" target="_blank" rel="noopener" class="ui-footer-social" aria-label="<?php esc_attr_e('Google Maps', 'ledmofan'); ?>"><i class="ph ph-map-trifold" aria-hidden="true"></i></a>
        </div>
      </div>

      <!-- Links -->
      <?php foreach ($columns as $title => $links): ?>
        <nav aria-label="<?php echo esc_attr($title); ?>">
          <p class="ui-footer-title"><?php echo esc_html($title); ?></p>
          <ul class="grid gap-3">
            <?php foreach ($links as [$label, $url]): ?>
              <li><a class="ui-footer-link" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endforeach; ?>

      <!-- Contact -->
      <div class="ui-footer-contact-col">
        <p class="ui-footer-title"><?php esc_html_e('Liên hệ', 'ledmofan'); ?></p>
        <a href="<?php echo esc_url($brand['hotline_tel']); ?>" class="block text-[22px] font-semibold tracking-tight text-ui-ink hover:text-brand-600 transition-colors"><?php echo esc_html($brand['hotline']); ?></a>
        <p class="text-[12.5px] text-ui-muted mt-0.5"><?php esc_html_e('Hotline tư vấn 24/7', 'ledmofan'); ?></p>
        <a href="mailto:<?php echo esc_attr($brand['email']); ?>" class="ui-footer-link block mt-4"><?php echo esc_html($brand['email']); ?></a>
        <ul class="mt-5 grid gap-4">
          <?php foreach ($brand['offices'] as $office): ?>
            <li>
              <p class="text-[12.5px] font-medium text-ui-ink"><?php echo esc_html($office['label']); ?></p>
              <a class="ui-footer-link !text-[14px] block mt-1 leading-snug" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode($office['address']); ?>"><?php echo esc_html($office['address']); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="ui-footer-bottom">
      <p>© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html($brand['legal_name']); ?></p>
      <p><?php echo esc_html(sprintf(__('MST %1$s · Cấp bởi %2$s', 'ledmofan'), $brand['tax_id'], $brand['tax_issuer'])); ?></p>
    </div>
  </div>

  <p class="ui-footer-wordmark" aria-hidden="true">LEDMofan</p>
</footer>

<!-- Floating contact buttons (desktop; mobile uses the quick bar) -->
<div class="ui-float" aria-label="<?php esc_attr_e('Liên hệ nhanh', 'ledmofan'); ?>">
  <a href="<?php echo esc_url($brand['zalo']); ?>" target="_blank" rel="noopener" class="ui-float-zalo" aria-label="<?php esc_attr_e('Chat Zalo với LEDMofan', 'ledmofan'); ?>">
    <span>Zalo</span>
  </a>
  <a href="<?php echo esc_url($brand['hotline_tel']); ?>" class="ui-float-call">
    <span class="ui-float-call-icon"><i class="ph ph-phone" aria-hidden="true"></i></span>
    <span class="ui-float-call-text"><span><?php esc_html_e('Liên hệ ngay', 'ledmofan'); ?></span><strong><?php echo esc_html($brand['hotline']); ?></strong></span>
  </a>
</div>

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
