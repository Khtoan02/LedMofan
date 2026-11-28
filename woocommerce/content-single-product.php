<?php
/**
 * Single product — light UI (LEDMofan).
 *
 * Shows only real product data: images, short description, attributes,
 * description, category FAQ. Price is shown only when the product has one.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

do_action('woocommerce_before_single_product');

if (post_password_required()) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}

$brand = ledmofan_brand();
$product_id = $product->get_id();
$title = get_the_title();
$terms = get_the_terms($product_id, 'product_cat');
$primary = ($terms && !is_wp_error($terms)) ? $terms[0] : null;
foreach ((array) $terms as $term) {
    if ($term instanceof WP_Term && $term->parent) { $primary = $term; break; }
}

// Gallery
$image_ids = array_values(array_filter(array_merge([(int) $product->get_image_id()], $product->get_gallery_image_ids())));
$images = array_map(static function ($id) use ($title) {
    return [
        'full'  => wp_get_attachment_image_url($id, 'full'),
        'large' => wp_get_attachment_image($id, 'large', false, ['class' => 'w-full h-full object-cover', 'alt' => $title, 'sizes' => '(max-width: 1024px) 100vw, 640px']),
        'thumb' => wp_get_attachment_image($id, 'thumbnail', false, ['class' => 'w-full h-full object-cover', 'alt' => '', 'loading' => 'lazy']),
    ];
}, $image_ids);

// Real specs: pitch from meta/title + visible product attributes.
$specs = [];
$pitch = ledmofan_ui_pitch($title, $product_id);
if ($pitch) {
    $specs[] = [__('Khoảng cách điểm ảnh', 'ledmofan'), $pitch];
}
foreach ($product->get_attributes() as $attribute) {
    if (!$attribute->get_visible()) continue;
    $values = $attribute->is_taxonomy()
        ? wc_get_product_terms($product_id, $attribute->get_name(), ['fields' => 'names'])
        : $attribute->get_options();
    if ($values) {
        $specs[] = [wc_attribute_label($attribute->get_name()), implode(', ', $values)];
    }
}

$has_price = $product->get_price() !== '' && (float) $product->get_price() > 0;
$faq = $primary ? (new \LedMofan\Theme\Repositories\CatalogRepository())->categoryFaq($primary) : ['items' => []];
$description = trim((string) $product->get_description());
$long_description = mb_strlen(wp_strip_all_tags($description)) > 1800;
$crumbs = [[__('Sản phẩm', 'ledmofan'), wc_get_page_permalink('shop')]];
if ($primary) {
    foreach (array_reverse(get_ancestors($primary->term_id, 'product_cat')) as $ancestor_id) {
        $ancestor = get_term($ancestor_id, 'product_cat');
        if ($ancestor && !is_wp_error($ancestor)) $crumbs[] = [$ancestor->name, get_term_link($ancestor)];
    }
    $crumbs[] = [$primary->name, get_term_link($primary)];
}
$crumbs[] = [$title, null];

$review_count = (int) get_comments(['post_id' => $product_id, 'status' => 'approve', 'type' => 'review', 'count' => true]);
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('ui-product', $product); ?>>

  <section class="ui-page-top">
    <div class="ui-container">
      <div class="pt-6 sm:pt-10"><?php ledmofan_ui_breadcrumbs($crumbs); ?></div>

      <div class="grid lg:grid-cols-[1.08fr_1fr] gap-8 lg:gap-14 items-start">
        <!-- Gallery -->
        <div class="lg:sticky lg:top-28" x-data="{ i: 0, n: <?php echo max(1, count($images)); ?> }" data-reveal="scale">
          <div class="relative ui-media aspect-square sm:aspect-[4/3.4] rounded-[24px] sm:rounded-4xl">
            <?php if ($images): foreach ($images as $index => $image): ?>
              <div class="absolute inset-0 transition-opacity duration-700 ease-out" :class="i === <?php echo $index; ?> ? 'opacity-100' : 'opacity-0 pointer-events-none'" <?php echo $index ? 'x-cloak' : ''; ?>>
                <?php echo $image['large']; // phpcs:ignore ?>
              </div>
            <?php endforeach; else: ?>
              <span class="absolute inset-0 grid place-items-center text-ui-muted"><i class="ph ph-monitor text-[56px]" aria-hidden="true"></i></span>
            <?php endif; ?>
            <?php if (count($images) > 1): ?>
              <div class="absolute inset-x-3 top-1/2 -translate-y-1/2 flex justify-between pointer-events-none">
                <button type="button" class="pointer-events-auto ui-icon-btn bg-white/85 backdrop-blur shadow-soft" @click="i = (i - 1 + n) % n" aria-label="<?php esc_attr_e('Ảnh trước', 'ledmofan'); ?>"><i class="ph ph-caret-left text-[18px]" aria-hidden="true"></i></button>
                <button type="button" class="pointer-events-auto ui-icon-btn bg-white/85 backdrop-blur shadow-soft" @click="i = (i + 1) % n" aria-label="<?php esc_attr_e('Ảnh sau', 'ledmofan'); ?>"><i class="ph ph-caret-right text-[18px]" aria-hidden="true"></i></button>
              </div>
            <?php endif; ?>
          </div>
          <?php if (count($images) > 1): ?>
            <div class="mt-3 grid grid-cols-5 gap-2">
              <?php foreach ($images as $index => $image): ?>
                <button type="button" class="ui-media aspect-square rounded-2xl ring-2 ring-offset-2 ring-offset-ui-bg transition-all duration-250" :class="i === <?php echo $index; ?> ? 'ring-brand-500' : 'ring-transparent opacity-70 hover:opacity-100'" @click="i = <?php echo $index; ?>" aria-label="<?php echo esc_attr(sprintf(__('Ảnh %d', 'ledmofan'), $index + 1)); ?>"><?php echo $image['thumb']; // phpcs:ignore ?></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Summary -->
        <div class="min-w-0" data-reveal-group>
          <?php if ($primary): ?><a href="<?php echo esc_url(get_term_link($primary)); ?>" class="ui-chip ui-chip--brand"><?php echo esc_html(ledmofan_ui_short_cat($primary->name)); ?></a><?php endif; ?>
          <h1 class="ui-display !text-[clamp(1.9rem,1.4rem+1.8vw,2.9rem)] mt-4"><?php echo esc_html($title); ?></h1>

          <?php if ($product->get_short_description()): ?>
            <div class="mt-5 text-[16.5px] leading-relaxed text-ui-body [&_ul]:mt-3 [&_ul]:grid [&_ul]:gap-1.5 [&_li]:pl-5 [&_li]:relative [&_li]:before:content-[''] [&_li]:before:absolute [&_li]:before:left-0 [&_li]:before:top-[.7em] [&_li]:before:w-1.5 [&_li]:before:h-1.5 [&_li]:before:rounded-full [&_li]:before:bg-brand-500"><?php echo apply_filters('woocommerce_short_description', $product->get_short_description()); // phpcs:ignore ?></div>
          <?php endif; ?>

          <?php if ($specs): ?>
            <dl class="mt-7 grid grid-cols-2 gap-2">
              <?php foreach (array_slice($specs, 0, 6) as [$label, $value]): ?>
                <div class="rounded-2xl bg-white px-4 py-3 shadow-[inset_0_0_0_1px_var(--ui-line)]"><dt class="text-[12.5px] text-ui-muted"><?php echo esc_html($label); ?></dt><dd class="mt-0.5 text-[15px] font-medium text-ui-ink"><?php echo esc_html($value); ?></dd></div>
              <?php endforeach; ?>
            </dl>
          <?php endif; ?>

          <div class="mt-8 ui-card p-5 sm:p-6">
            <?php if ($has_price): ?>
              <p class="text-[13px] text-ui-muted"><?php esc_html_e('Giá tham khảo', 'ledmofan'); ?></p>
              <div class="mt-1 text-[26px] font-semibold tracking-tight text-ui-ink [&_del]:text-[16px] [&_del]:text-ui-muted [&_del]:font-normal [&_del]:mr-2 [&_ins]:no-underline"><?php echo $product->get_price_html(); // phpcs:ignore ?></div>
              <p class="mt-1 text-[13px] text-ui-muted"><?php esc_html_e('Báo giá chính xác theo kích thước và cấu hình thực tế.', 'ledmofan'); ?></p>
            <?php else: ?>
              <p class="text-[17px] font-semibold text-ui-ink"><?php esc_html_e('Báo giá theo kích thước & cấu hình', 'ledmofan'); ?></p>
              <p class="mt-1 text-[14px] text-ui-muted"><?php esc_html_e('Kỹ sư LEDMofan tư vấn và gửi dự toán miễn phí.', 'ledmofan'); ?></p>
            <?php endif; ?>
            <div class="mt-5 grid sm:grid-cols-2 gap-2">
              <a href="#lien-he-form" class="ui-btn ui-btn--primary"><?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
              <a href="<?php echo esc_url($brand['hotline_tel']); ?>" class="ui-btn ui-btn--light"><i class="ph ph-phone" aria-hidden="true"></i><?php echo esc_html($brand['hotline']); ?></a>
            </div>
          </div>

          <ul class="mt-4 grid grid-cols-2 gap-2">
            <?php foreach ($brand['promises'] as $promise): ?>
              <li class="flex items-center gap-2.5 text-[13.5px] text-ui-body"><i class="ph <?php echo esc_attr($promise['icon']); ?> text-[18px] text-brand-600 shrink-0" aria-hidden="true"></i><?php echo esc_html($promise['title']); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Details -->
  <section class="ui-section" x-data="{ tab: 'desc' }">
    <div class="ui-container">
      <div class="flex gap-2 mb-8" role="tablist">
        <button type="button" role="tab" class="ui-pill" :class="tab === 'desc' && 'is-active'" @click="tab = 'desc'"><?php esc_html_e('Mô tả', 'ledmofan'); ?></button>
        <?php if ($specs): ?><button type="button" role="tab" class="ui-pill" :class="tab === 'specs' && 'is-active'" @click="tab = 'specs'"><?php esc_html_e('Thông số', 'ledmofan'); ?></button><?php endif; ?>
        <?php if (!empty($faq['items'])): ?><button type="button" role="tab" class="ui-pill" :class="tab === 'faq' && 'is-active'" @click="tab = 'faq'"><?php esc_html_e('Hỏi đáp', 'ledmofan'); ?></button><?php endif; ?>
      </div>

      <div class="grid lg:grid-cols-[minmax(0,1fr)_380px] gap-10 lg:gap-14 items-start">
        <div class="min-w-0">
          <div x-show="tab === 'desc'" x-transition.opacity.duration.400ms x-data="{ open: false }">
            <?php if ($description !== '' && $long_description): ?>
              <div class="relative overflow-hidden transition-[max-height] duration-700 ease-out" :class="open ? 'max-h-[99999px]' : 'max-h-[900px]'">
                <div class="ui-prose"><?php echo apply_filters('the_content', $description); // phpcs:ignore ?></div>
                <div class="absolute inset-x-0 bottom-0 h-36 bg-gradient-to-t from-ui-bg to-transparent pointer-events-none" x-show="!open"></div>
              </div>
              <button type="button" class="ui-btn ui-btn--light mt-6" @click="open = !open"><span x-text="open ? '<?php echo esc_js(__('Thu gọn', 'ledmofan')); ?>' : '<?php echo esc_js(__('Xem thêm', 'ledmofan')); ?>'"><?php esc_html_e('Xem thêm', 'ledmofan'); ?></span><i class="ph ph-caret-down transition-transform duration-450" :class="open && 'rotate-180'" aria-hidden="true"></i></button>
            <?php elseif ($description !== ''): ?>
              <div class="ui-prose"><?php echo apply_filters('the_content', $description); // phpcs:ignore ?></div>
            <?php else: ?>
              <p class="text-ui-muted"><?php esc_html_e('Mô tả chi tiết đang được cập nhật. Liên hệ để nhận tài liệu kỹ thuật.', 'ledmofan'); ?></p>
            <?php endif; ?>
          </div>

          <?php if ($specs): ?>
            <div x-show="tab === 'specs'" x-cloak x-transition.opacity.duration.400ms>
              <dl class="ui-card overflow-hidden divide-y divide-ui-line">
                <?php foreach ($specs as [$label, $value]): ?>
                  <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1.4fr)] gap-4 px-6 py-4"><dt class="text-[15px] text-ui-muted"><?php echo esc_html($label); ?></dt><dd class="text-[15px] font-medium text-ui-ink"><?php echo esc_html($value); ?></dd></div>
                <?php endforeach; ?>
              </dl>
            </div>
          <?php endif; ?>

          <?php if (!empty($faq['items'])): ?>
            <div x-show="tab === 'faq'" x-cloak x-transition.opacity.duration.400ms class="border-t border-ui-line">
              <?php foreach ($faq['items'] as $item): ?>
                <details class="ui-faq"><summary><?php echo esc_html($item['question']); ?><i class="ph ph-plus" aria-hidden="true"></i></summary><div class="ui-faq-body"><?php echo wp_kses_post($item['answer']); ?></div></details>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <aside class="lg:sticky lg:top-28"><?php ledmofan_contact_form(['title' => __('Nhận báo giá sản phẩm này', 'ledmofan'), 'demand' => stripos($title, 'ngoài trời') !== false ? 'led-ngoai-troi' : 'led-trong-nha']); ?></aside>
      </div>
    </div>
  </section>

  <?php if ($review_count > 0 && comments_open()): ?>
    <section class="ui-section bg-white"><div class="ui-container max-w-[880px]"><?php comments_template(); ?></div></section>
  <?php endif; ?>

  <?php
  remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
  do_action('woocommerce_after_single_product_summary');
  ?>
</div>

<?php do_action('woocommerce_after_single_product'); ?>
