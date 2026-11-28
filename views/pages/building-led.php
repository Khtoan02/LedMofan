<?php
/**
 * LED trang trí toà nhà — architectural LED lighting.
 *
 * @var array $page
 * @var array $projects  entered in the page meta box: [{title,client,tech_specs,year,image}]
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
$brand = ledmofan_brand();
$theme_img = get_template_directory_uri() . '/assets/images/';
$projects = $projects ?? [];

// Products in the building-LED category, when the catalog has one.
$products = [];
$term = taxonomy_exists('product_cat') ? get_term_by('slug', 'led-trang-tri-toa-nha', 'product_cat') : null;
if ($term) {
    $products = get_posts(['post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 8, 'fields' => 'ids', 'no_found_rows' => true,
        'tax_query' => [['taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $term->term_id]]]);
}

$features = [
    ['icon' => 'ph-lightbulb-filament', 'title' => __('LED thanh kiến trúc', 'ledmofan'), 'text' => __('Viền sáng mặt dựng, đường nét công trình.', 'ledmofan')],
    ['icon' => 'ph-dots-nine',          'title' => __('LED điểm', 'ledmofan'),           'text' => __('Hiệu ứng điểm ảnh trên mặt kính và mặt dựng.', 'ledmofan')],
    ['icon' => 'ph-sliders',            'title' => __('Điều khiển DMX', 'ledmofan'),     'text' => __('Lập trình kịch bản ánh sáng theo sự kiện.', 'ledmofan')],
    ['icon' => 'ph-cloud-rain',         'title' => __('Ngoài trời bền bỉ', 'ledmofan'),  'text' => __('Thiết bị chuyên dụng cho môi trường ngoài trời.', 'ledmofan')],
];
?>
<main id="primary" class="overflow-x-clip">
  <?php ledmofan_ui_page_hero([
      'eyebrow' => __('Chiếu sáng kiến trúc', 'ledmofan'),
      'title'   => esc_html($page['title'] ?? __('LED trang trí toà nhà', 'ledmofan')),
      'lead'    => __('Giải pháp LED thanh, LED điểm cho mặt dựng toà nhà — tư vấn, cung cấp và thi công trọn gói.', 'ledmofan'),
      'crumbs'  => [[$page['title'] ?? __('LED trang trí toà nhà', 'ledmofan'), null]],
      'image'   => $page['thumbnail'] ?: $theme_img . 'real/du-an-dam-phu-my.webp',
      'image_alt' => __('LED trang trí mặt dựng toà nhà', 'ledmofan'),
      'actions' => [[__('Nhận báo giá', 'ledmofan'), ledmofan_managed_page_url('contact'), 'primary']],
  ]); ?>

  <section class="ui-section">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Giải pháp', 'ledmofan'), __('Ánh sáng làm nên biểu tượng công trình', 'ledmofan')); ?>
      <?php ledmofan_ui_feature_grid($features); ?>
      <div class="mt-8 flex flex-wrap gap-2" data-reveal>
        <?php foreach ($brand['building_lines'] as $line): ?><span class="ui-chip"><?php echo esc_html($line); ?></span><?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php if ($products): ?>
  <section class="ui-section bg-white">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Sản phẩm', 'ledmofan'), __('Thiết bị LED trang trí', 'ledmofan'), __('Xem tất cả', 'ledmofan'), get_term_link($term)); ?>
      <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-x-4 sm:gap-x-5 gap-y-10" data-reveal-group>
        <?php foreach ($products as $product_id) {
            $this->renderComponent('product-card', ['title' => get_the_title($product_id), 'permalink' => get_permalink($product_id), 'image_id' => (int) get_post_thumbnail_id($product_id), 'post_id' => $product_id]);
        } ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($projects): ?>
  <section class="ui-section <?php echo $products ? '' : 'bg-white'; ?>">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Dự án', 'ledmofan'), __('Công trình đã thực hiện', 'ledmofan')); ?>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-10" data-reveal-group>
        <?php foreach ($projects as $project): ?>
          <figure class="group ui-zoom m-0">
            <div class="ui-media aspect-[4/3] rounded-[22px]"><img src="<?php echo esc_url($project['image']); ?>" alt="<?php echo esc_attr($project['title']); ?>" loading="lazy" decoding="async"></div>
            <figcaption class="mt-4 px-1">
              <h3 class="text-[16.5px] font-medium text-ui-ink"><?php echo esc_html($project['title']); ?></h3>
              <p class="mt-1 text-[13.5px] text-ui-muted"><?php echo esc_html(implode(' · ', array_filter([$project['client'] ?? '', $project['tech_specs'] ?? '', $project['year'] ?? '']))); ?></p>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="ui-section <?php echo ($products xor $projects) ? 'bg-white' : ''; ?>">
    <div class="ui-container">
      <?php ledmofan_ui_section_head(__('Quy trình', 'ledmofan'), __('Từ ý tưởng đến công trình sáng đèn', 'ledmofan')); ?>
      <?php ledmofan_ui_process($brand['process']); ?>
    </div>
  </section>

  <?php ledmofan_ui_page_content($page ?? [], 'ui-section bg-white'); ?>
  <?php ledmofan_ui_cta(['title' => __('Cần phương án chiếu sáng cho công trình?', 'ledmofan')]); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
