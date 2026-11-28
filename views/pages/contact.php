<?php
/**
 * Contact — real offices and channels + working quote form.
 *
 * @var array $page
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$brand = ledmofan_brand();
$channels = [
    ['icon' => 'ph-phone',            'label' => __('Hotline 24/7', 'ledmofan'), 'value' => $brand['hotline'], 'url' => $brand['hotline_tel']],
    ['icon' => 'ph-envelope-simple',  'label' => __('Email', 'ledmofan'),        'value' => $brand['email'],   'url' => 'mailto:' . $brand['email']],
    ['icon' => 'ph-chat-circle-dots', 'label' => 'Zalo',                         'value' => $brand['hotline'], 'url' => $brand['zalo']],
    ['icon' => 'ph-facebook-logo',    'label' => 'Facebook',                     'value' => 'facebook.com/ledmofan', 'url' => $brand['facebook']],
];
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Liên hệ', 'ledmofan'),
      'title'   => esc_html__('Chúng tôi có thể giúp gì cho bạn?', 'ledmofan'),
      'lead'    => __('Hãy cho chúng tôi biết không gian và nhu cầu của bạn. Kỹ sư LEDMofan sẽ khảo sát và tư vấn miễn phí.', 'ledmofan'),
      'crumbs'  => [[$page['title'] ?? __('Liên hệ', 'ledmofan'), null]],
  ]); ?>

  <section class="pb-[var(--ui-section)] pt-6">
    <div class="ui-container grid lg:grid-cols-[1fr_1.15fr] gap-6 lg:gap-10 items-start">
      <div class="grid gap-4">
        <ul class="grid sm:grid-cols-2 gap-3" data-reveal-group>
          <?php foreach ($channels as $channel): ?>
            <li>
              <a href="<?php echo esc_url($channel['url']); ?>" <?php echo strpos($channel['url'], 'http') === 0 ? 'target="_blank" rel="noopener"' : ''; ?> class="group ui-card ui-card--hover flex items-center gap-4 p-5 h-full">
                <span class="grid place-items-center w-11 h-11 rounded-2xl bg-brand-50 text-brand-600 shrink-0"><i class="ph <?php echo esc_attr($channel['icon']); ?> text-[22px]" aria-hidden="true"></i></span>
                <span class="min-w-0">
                  <span class="block text-[13px] text-ui-muted"><?php echo esc_html($channel['label']); ?></span>
                  <span class="block text-[15.5px] font-medium text-ui-ink truncate group-hover:text-brand-600 transition-colors"><?php echo esc_html($channel['value']); ?></span>
                </span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>

        <?php foreach ($brand['offices'] as $office): ?>
          <div class="ui-card p-6 flex gap-4" data-reveal>
            <span class="grid place-items-center w-11 h-11 rounded-2xl bg-brand-50 text-brand-600 shrink-0"><i class="ph ph-map-pin text-[22px]" aria-hidden="true"></i></span>
            <div>
              <h2 class="text-[16px] font-semibold text-ui-ink"><?php echo esc_html($office['label']); ?></h2>
              <p class="mt-1 text-[15px] text-ui-muted"><?php echo esc_html($office['address']); ?></p>
              <a class="ui-link mt-3 !text-[14px]" href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode($office['address']); ?>" target="_blank" rel="noopener"><?php esc_html_e('Chỉ đường', 'ledmofan'); ?><i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>
            </div>
          </div>
        <?php endforeach; ?>

        <p class="px-1 text-[13px] text-ui-muted" data-reveal><?php echo esc_html($brand['legal_name']); ?> · <?php echo esc_html(sprintf(__('MST %s', 'ledmofan'), $brand['tax_id'])); ?></p>
      </div>

      <div data-reveal="scale"><?php ledmofan_contact_form(); ?></div>
    </div>
  </section>

  <?php ledmofan_ui_page_content($page ?? [], 'ui-section bg-white'); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
