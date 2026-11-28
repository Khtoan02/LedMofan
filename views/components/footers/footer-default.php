<?php
/**
 * LED Mofan — footer (2026 light UI, dark base).
 */

defined('ABSPATH') || exit;

// The site_logo option is shared by every theme on this install, so use the brand file.
$footer_logo = get_template_directory_uri() . '/assets/images/ledmofan-logo-480.webp';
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
    ],
    __('Công ty', 'ledmofan') => [
        [__('Giới thiệu', 'ledmofan'), ledmofan_managed_page_url('about')],
        [__('Dự án', 'ledmofan'), ledmofan_managed_page_url('projects')],
        [__('Dịch vụ', 'ledmofan'), ledmofan_managed_page_url('services')],
        [__('Cam kết chất lượng', 'ledmofan'), ledmofan_managed_page_url('commitment')],
        [__('Tuyển dụng', 'ledmofan'), ledmofan_managed_page_url('careers')],
    ],
    __('Hỗ trợ', 'ledmofan') => [
        [__('Tin tức & kiến thức', 'ledmofan'), ledmofan_managed_page_url('blog')],
        [__('Liên hệ', 'ledmofan'), ledmofan_managed_page_url('contact')],
    ],
];
?>
<footer id="site-footer" class="ui-footer">
  <div class="ui-container pt-16 sm:pt-20 pb-10">
    <div class="grid gap-12 lg:grid-cols-[1.3fr_2fr]">

      <div class="max-w-[380px]">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center rounded-2xl bg-white px-4 py-3" aria-label="LED Mofan">
          <img src="<?php echo esc_url($footer_logo); ?>" alt="LED Mofan" width="148" height="36" loading="lazy" class="h-9 w-auto">
        </a>
        <p class="mt-6 text-[15px] leading-relaxed"><?php esc_html_e('Công ty CP Công Nghệ Mofan Việt Nam — tư vấn, thiết kế và thi công màn hình LED, màn hình ghép trên toàn quốc.', 'ledmofan'); ?></p>

        <div class="mt-8 grid gap-3 text-[15px]">
          <a href="tel:0931056111" class="flex items-center gap-3 text-white"><i class="ph ph-phone text-[18px] text-brand-400" aria-hidden="true"></i>0931.056.111</a>
          <a href="tel:02866728779" class="flex items-center gap-3"><i class="ph ph-headset text-[18px] text-brand-400" aria-hidden="true"></i>0286.672.8779</a>
          <a href="mailto:contact@ledmofan.com" class="flex items-center gap-3"><i class="ph ph-envelope-simple text-[18px] text-brand-400" aria-hidden="true"></i>contact@ledmofan.com</a>
          <p class="flex items-start gap-3"><i class="ph ph-map-pin text-[18px] text-brand-400 mt-0.5" aria-hidden="true"></i><?php esc_html_e('Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì, Quận Nam Từ Liêm, TP. Hà Nội', 'ledmofan'); ?></p>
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

    <div class="mt-16 pt-8 border-t border-white/10 flex flex-col-reverse sm:flex-row gap-6 sm:items-center sm:justify-between text-[13px]">
      <p>© <?php echo esc_html(wp_date('Y')); ?> LED Mofan Việt Nam.</p>
      <div class="flex items-center gap-2">
        <a href="https://www.facebook.com/ledmofan" target="_blank" rel="noopener" class="grid place-items-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/15" aria-label="Facebook"><i class="ph ph-facebook-logo text-[18px]" aria-hidden="true"></i></a>
        <a href="https://www.youtube.com/@ledmofan" target="_blank" rel="noopener" class="grid place-items-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/15" aria-label="YouTube"><i class="ph ph-youtube-logo text-[18px]" aria-hidden="true"></i></a>
        <a href="https://zalo.me/0931056111" target="_blank" rel="noopener" class="grid place-items-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/15 text-[12px] font-semibold" aria-label="Zalo">Zalo</a>
      </div>
    </div>
  </div>
</footer>

<script type="application/ld+json">
<?php echo wp_json_encode([
    '@context'  => 'https://schema.org',
    '@type'     => 'LocalBusiness',
    '@id'       => home_url('/#organization'),
    'name'      => 'LED MOFAN',
    'image'     => $footer_logo,
    'url'       => home_url('/'),
    'telephone' => '0931056111',
    'email'     => 'contact@ledmofan.com',
    'priceRange' => '$$',
    'address'   => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Số 40, Ngõ 14 Phố Mễ Trì Hạ, Phường Mễ Trì',
        'addressLocality' => 'Nam Từ Liêm, Hà Nội',
        'addressCountry' => 'VN',
    ],
    'sameAs' => ['https://www.facebook.com/ledmofan', 'https://www.youtube.com/@ledmofan'],
    'contactPoint' => [
        ['@type' => 'ContactPoint', 'telephone' => '+84-931056111', 'contactType' => 'sales', 'areaServed' => 'VN', 'availableLanguage' => ['Vietnamese', 'English']],
        ['@type' => 'ContactPoint', 'telephone' => '+84-2866728779', 'contactType' => 'customer service', 'areaServed' => 'VN', 'availableLanguage' => ['Vietnamese', 'English']],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>

<?php wp_footer(); ?>
</body>
</html>
