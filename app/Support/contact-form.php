<?php
/**
 * Quote / contact form: every submission is stored as a private "lead" post in
 * wp-admin (so nothing is lost if mail fails) and emailed to the sales inbox.
 */

defined('ABSPATH') || exit;

const LEDMOFAN_LEAD_TYPE = 'ledmofan_lead';

add_action('init', function () {
    register_post_type(LEDMOFAN_LEAD_TYPE, [
        'labels' => [
            'name'          => __('Yêu cầu tư vấn', 'ledmofan'),
            'singular_name' => __('Yêu cầu tư vấn', 'ledmofan'),
            'menu_name'     => __('Yêu cầu tư vấn', 'ledmofan'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-email-alt',
        'menu_position'       => 26,
        'supports'            => ['title', 'editor'],
        'capability_type'     => 'post',
        'capabilities'        => ['create_posts' => 'do_not_allow'],
        'map_meta_cap'        => true,
        'exclude_from_search' => true,
    ]);
});

/** Demand options shown in the form. */
function ledmofan_contact_demands() {
    return [
        'led-trong-nha'  => __('Màn hình LED trong nhà', 'ledmofan'),
        'led-ngoai-troi' => __('Màn hình LED ngoài trời', 'ledmofan'),
        'man-hinh-ghep'  => __('Màn hình ghép', 'ledmofan'),
        'toa-nha'        => __('LED trang trí toà nhà', 'ledmofan'),
        'am-thanh'       => __('Âm thanh / ánh sáng', 'ledmofan'),
        'khac'           => __('Khác', 'ledmofan'),
    ];
}

function ledmofan_handle_contact_form() {
    $back = wp_get_referer() ?: home_url('/');
    $back = remove_query_arg(['lien-he'], $back);

    if (!isset($_POST['ledmofan_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ledmofan_contact_nonce'])), 'ledmofan_contact')) {
        wp_safe_redirect(add_query_arg('lien-he', 'loi', $back) . '#lien-he-form');
        exit;
    }

    // Honeypot: real visitors never fill this field.
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('lien-he', 'da-gui', $back) . '#lien-he-form');
        exit;
    }

    $name    = sanitize_text_field(wp_unslash($_POST['contact_name'] ?? ''));
    $phone   = preg_replace('/[^0-9+ ]/', '', (string) wp_unslash($_POST['contact_phone'] ?? ''));
    $demand  = sanitize_key(wp_unslash($_POST['contact_demand'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['contact_message'] ?? ''));
    $source  = esc_url_raw(wp_unslash($_POST['contact_source'] ?? $back));

    if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 9) {
        wp_safe_redirect(add_query_arg('lien-he', 'thieu', $back) . '#lien-he-form');
        exit;
    }

    $demands = ledmofan_contact_demands();
    $demand_label = $demands[$demand] ?? '';
    $body = implode("\n", array_filter([
        __('Họ tên', 'ledmofan') . ': ' . $name,
        __('Điện thoại', 'ledmofan') . ': ' . $phone,
        $demand_label ? __('Nhu cầu', 'ledmofan') . ': ' . $demand_label : '',
        $message ? __('Nội dung', 'ledmofan') . ":\n" . $message : '',
        __('Trang gửi', 'ledmofan') . ': ' . $source,
        __('Thời gian', 'ledmofan') . ': ' . wp_date('d/m/Y H:i'),
    ]));

    wp_insert_post([
        'post_type'    => LEDMOFAN_LEAD_TYPE,
        'post_status'  => 'private',
        'post_title'   => sprintf('%s — %s', $name, $phone),
        'post_content' => $body,
    ]);

    $to = function_exists('ledmofan_brand') ? ledmofan_brand('email') : get_option('admin_email');
    wp_mail($to, sprintf(__('[LEDMofan] Yêu cầu tư vấn từ %s', 'ledmofan'), $name), $body);

    wp_safe_redirect(add_query_arg('lien-he', 'da-gui', $back) . '#lien-he-form');
    exit;
}
add_action('admin_post_nopriv_ledmofan_contact', 'ledmofan_handle_contact_form');
add_action('admin_post_ledmofan_contact', 'ledmofan_handle_contact_form');

/** The form itself (used on Contact, Services and product pages). */
function ledmofan_contact_form($args = []) {
    $args = wp_parse_args($args, ['title' => __('Nhận tư vấn & báo giá', 'ledmofan'), 'text' => __('Kỹ sư LEDMofan sẽ gọi lại cho bạn trong thời gian sớm nhất.', 'ledmofan'), 'demand' => '']);
    $status = isset($_GET['lien-he']) ? sanitize_key(wp_unslash($_GET['lien-he'])) : '';
    ?>
    <div id="lien-he-form" class="ui-card p-6 sm:p-8 scroll-mt-28">
      <h2 class="ui-h3 !text-[22px]"><?php echo esc_html($args['title']); ?></h2>
      <p class="mt-2 text-[15px] text-ui-muted"><?php echo esc_html($args['text']); ?></p>

      <?php if ($status === 'da-gui'): ?>
        <div class="mt-6 flex gap-3 rounded-2xl bg-brand-50 p-4 text-[15px] text-ui-ink" role="status">
          <i class="ph ph-check-circle text-[22px] text-brand-600" aria-hidden="true"></i>
          <span><?php esc_html_e('Cảm ơn bạn! LEDMofan đã nhận được yêu cầu và sẽ liên hệ lại sớm.', 'ledmofan'); ?></span>
        </div>
      <?php elseif ($status === 'thieu' || $status === 'loi'): ?>
        <div class="mt-6 rounded-2xl bg-red-50 p-4 text-[15px] text-red-700" role="alert">
          <?php echo esc_html($status === 'thieu' ? __('Vui lòng nhập họ tên và số điện thoại hợp lệ.', 'ledmofan') : __('Phiên gửi đã hết hạn, vui lòng thử lại.', 'ledmofan')); ?>
        </div>
      <?php endif; ?>

      <form class="mt-6 grid gap-4" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="ledmofan_contact">
        <input type="hidden" name="contact_source" value="<?php echo esc_attr((is_ssl() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '')); ?>">
        <?php wp_nonce_field('ledmofan_contact', 'ledmofan_contact_nonce'); ?>
        <div class="hidden" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="grid sm:grid-cols-2 gap-4">
          <label class="ui-field"><span class="ui-label"><?php esc_html_e('Họ và tên', 'ledmofan'); ?></span>
            <input class="ui-input" type="text" name="contact_name" autocomplete="name" required></label>
          <label class="ui-field"><span class="ui-label"><?php esc_html_e('Số điện thoại', 'ledmofan'); ?></span>
            <input class="ui-input" type="tel" name="contact_phone" autocomplete="tel" inputmode="tel" required pattern="[0-9+ ]{9,15}"></label>
        </div>
        <label class="ui-field"><span class="ui-label"><?php esc_html_e('Nhu cầu', 'ledmofan'); ?></span>
          <select class="ui-select" name="contact_demand">
            <?php foreach (ledmofan_contact_demands() as $value => $label): ?>
              <option value="<?php echo esc_attr($value); ?>" <?php selected($args['demand'], $value); ?>><?php echo esc_html($label); ?></option>
            <?php endforeach; ?>
          </select></label>
        <label class="ui-field"><span class="ui-label"><?php esc_html_e('Mô tả ngắn (không bắt buộc)', 'ledmofan'); ?></span>
          <textarea class="ui-textarea" name="contact_message" rows="4" placeholder="<?php esc_attr_e('Ví dụ: Hội trường 200 chỗ, cần màn hình khoảng 5m × 3m…', 'ledmofan'); ?>"></textarea></label>
        <button type="submit" class="ui-btn ui-btn--primary w-full sm:w-auto sm:justify-self-start"><?php esc_html_e('Gửi yêu cầu', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></button>
      </form>
    </div>
    <?php
}
