<?php
/**
 * Shared presentation helpers for the light UI. Every template uses these so
 * spacing under the floating header, page heroes and CTAs stay identical.
 */

defined('ABSPATH') || exit;

const LEDMOFAN_HOTLINE = '0931 056 111';
const LEDMOFAN_HOTLINE_TEL = 'tel:0931056111';
const LEDMOFAN_ZALO = 'https://zalo.me/0931056111';

/** Brand facts from app/Config/brand.php (real data from ledmofan.com). */
function ledmofan_brand($key = null) {
    static $brand = null;
    if ($brand === null) {
        $brand = require get_template_directory() . '/app/Config/brand.php';
    }
    return $key === null ? $brand : ($brand[$key] ?? null);
}

/**
 * URL for a slug used on ledmofan.com: product category, page or post when it
 * exists here, otherwise the same path (valid once deployed to the live site).
 */
function ledmofan_url_for_slug($slug) {
    $slug = trim((string) $slug, '/');
    if ($slug === '') {
        return home_url('/');
    }
    if (taxonomy_exists('product_cat')) {
        $term = get_term_by('slug', $slug, 'product_cat');
        if ($term) {
            $link = get_term_link($term);
            if (!is_wp_error($link)) {
                return $link;
            }
        }
    }
    $category = get_category_by_slug($slug);
    if ($category) {
        return get_category_link($category->term_id);
    }
    $page = get_page_by_path($slug);
    if ($page) {
        return get_permalink($page);
    }
    $post = get_posts(['name' => $slug, 'post_type' => 'post', 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => true]);
    if ($post) {
        return get_permalink($post[0]);
    }
    return home_url('/' . $slug . '/');
}

/**
 * Breadcrumb trail. $items: [[label, url|null], ...] — "Trang chủ" is prepended.
 */
function ledmofan_ui_breadcrumbs(array $items, $tone = 'light') {
    $items = array_merge([[__('Trang chủ', 'ledmofan'), home_url('/')]], $items);
    $muted = $tone === 'dark' ? 'text-white/60 hover:text-white' : 'text-ui-muted hover:text-ui-ink';
    $current = $tone === 'dark' ? 'text-white' : 'text-ui-ink';

    echo '<nav aria-label="' . esc_attr__('Đường dẫn', 'ledmofan') . '" class="mb-6"><ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px]">';
    $last = count($items) - 1;
    foreach ($items as $index => $item) {
        [$label, $url] = array_pad($item, 2, null);
        echo '<li class="flex items-center gap-2 min-w-0">';
        if ($index < $last && $url) {
            echo '<a class="' . $muted . ' transition-colors duration-200" href="' . esc_url($url) . '">' . esc_html(wp_strip_all_tags($label)) . '</a>';
            echo '<i class="ph ph-caret-right text-[10px] ' . ($tone === 'dark' ? 'text-white/40' : 'text-ui-muted/60') . '" aria-hidden="true"></i>';
        } else {
            echo '<span class="' . $current . ' truncate max-w-[60vw]" aria-current="page">' . esc_html(wp_strip_all_tags($label)) . '</span>';
        }
        echo '</li>';
    }
    echo '</ol></nav>';
}

/**
 * Page hero. Two looks:
 *  - plain: text on the page background (archives, legal, blog)
 *  - media: rounded image card like the homepage hero (marketing pages)
 *
 * @param array $args eyebrow, title, lead, crumbs, image, image_alt, actions[[label,url,style]], align, meta(html)
 */
function ledmofan_ui_page_hero(array $args) {
    $args = wp_parse_args($args, [
        'eyebrow' => '', 'title' => '', 'lead' => '', 'crumbs' => [], 'image' => '',
        'image_alt' => '', 'actions' => [], 'meta' => '', 'compact' => false,
    ]);
    $has_media = $args['image'] !== '';

    echo '<section class="ui-page-top">';
    echo '<div class="ui-container">';

    if ($has_media) {
        echo '<div class="relative overflow-hidden rounded-[28px] sm:rounded-4xl bg-ui-night isolate ' . ($args['compact'] ? 'min-h-[340px] sm:min-h-[400px]' : 'min-h-[440px] sm:min-h-[520px]') . ' flex items-end">';
        echo '<img src="' . esc_url($args['image']) . '" alt="' . esc_attr($args['image_alt']) . '" class="absolute inset-0 w-full h-full object-cover -z-10" fetchpriority="high" decoding="async" sizes="(max-width: 1360px) 100vw, 1280px">';
        echo '<div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(10,15,26,.8)_0%,rgba(10,15,26,.35)_60%,rgba(10,15,26,.1)_100%),linear-gradient(0deg,rgba(10,15,26,.65)_0%,rgba(10,15,26,0)_50%)]"></div>';
        echo '<div class="w-full p-6 sm:p-10 lg:p-14"><div class="max-w-[720px]" data-reveal-group>';
        if ($args['crumbs']) {
            ledmofan_ui_breadcrumbs($args['crumbs'], 'dark');
        }
        if ($args['eyebrow']) {
            echo '<span class="ui-chip ui-chip--glass mb-5"><span class="w-1.5 h-1.5 rounded-full bg-leaf"></span>' . esc_html($args['eyebrow']) . '</span>';
        }
        echo '<h1 class="ui-display !text-white !text-[clamp(2.25rem,1.5rem+3vw,4rem)]">' . wp_kses_post($args['title']) . '</h1>';
        if ($args['lead']) {
            echo '<p class="mt-5 text-[16px] sm:text-[18px] leading-relaxed text-white/75 max-w-[560px]">' . esc_html($args['lead']) . '</p>';
        }
        ledmofan_ui_actions($args['actions'], true);
        echo $args['meta'];
        echo '</div></div></div>';
    } else {
        echo '<div class="' . ($args['compact'] ? 'pt-6 pb-2' : 'pt-8 sm:pt-12 pb-4 sm:pb-6') . '" data-reveal-group>';
        if ($args['crumbs']) {
            ledmofan_ui_breadcrumbs($args['crumbs']);
        }
        if ($args['eyebrow']) {
            echo '<p class="ui-eyebrow">' . esc_html($args['eyebrow']) . '</p>';
        }
        echo '<h1 class="ui-display !text-[clamp(2.25rem,1.5rem+3vw,4rem)] max-w-[900px]">' . wp_kses_post($args['title']) . '</h1>';
        if ($args['lead']) {
            echo '<p class="ui-lead mt-5 max-w-[640px]">' . esc_html($args['lead']) . '</p>';
        }
        ledmofan_ui_actions($args['actions'], false);
        echo $args['meta'];
        echo '</div>';
    }

    echo '</div></section>';
}

/** Button row. $actions: [[label, url, 'primary'|'light'|'glass'|'dark']] */
function ledmofan_ui_actions(array $actions, $on_dark = false) {
    if (!$actions) {
        return;
    }
    echo '<div class="mt-8 flex flex-wrap gap-3">';
    foreach ($actions as $action) {
        [$label, $url, $style] = array_pad($action, 3, 'primary');
        $class = [
            'primary' => 'ui-btn ui-btn--primary',
            'light'   => 'ui-btn ui-btn--light',
            'glass'   => 'ui-btn ui-btn--glass',
            'dark'    => 'ui-btn',
        ][$style] ?? 'ui-btn ui-btn--primary';
        $arrow = $style === 'primary' ? '<i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i>' : '';
        echo '<a class="' . $class . '" href="' . esc_url($url) . '">' . esc_html($label) . $arrow . '</a>';
    }
    echo '</div>';
}

/** Section heading with optional "see all" link. */
function ledmofan_ui_section_head($eyebrow, $title, $link_label = '', $link_url = '', $id = '') {
    echo '<div class="ui-section-head" data-reveal><div>';
    if ($eyebrow) {
        echo '<p class="ui-eyebrow">' . esc_html($eyebrow) . '</p>';
    }
    echo '<h2 class="ui-h2"' . ($id ? ' id="' . esc_attr($id) . '"' : '') . '>' . esc_html($title) . '</h2></div>';
    if ($link_label && $link_url) {
        echo '<a href="' . esc_url($link_url) . '" class="ui-link hidden sm:inline-flex">' . esc_html($link_label) . '<i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>';
    }
    echo '</div>';
}

/** Gradient call-to-action band used at the end of every page. */
function ledmofan_ui_cta(array $args = []) {
    $args = wp_parse_args($args, [
        'title' => __('Cần tư vấn cấu hình màn hình?', 'ledmofan'),
        'text'  => __('Khảo sát thực tế, thiết kế giải pháp 3D và lập dự toán tối ưu trong 2 giờ.', 'ledmofan'),
        'class' => 'pb-[var(--ui-section)]',
    ]);
    ?>
    <section class="<?php echo esc_attr($args['class']); ?>">
      <div class="ui-container">
        <div class="relative overflow-hidden rounded-[28px] sm:rounded-4xl px-6 py-12 sm:px-14 sm:py-16 text-white" style="background: var(--ui-brand-grad);" data-reveal="scale">
          <div class="absolute -right-24 -top-24 w-[420px] h-[420px] rounded-full bg-white/15 blur-3xl" aria-hidden="true"></div>
          <div class="relative grid lg:grid-cols-[1.3fr_1fr] gap-8 items-end">
            <div>
              <h2 class="ui-h2 !text-white"><?php echo esc_html($args['title']); ?></h2>
              <p class="mt-4 text-[16px] sm:text-[18px] text-white/85 max-w-[520px]"><?php echo esc_html($args['text']); ?></p>
            </div>
            <div class="flex flex-wrap gap-3 lg:justify-end">
              <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="ui-btn ui-btn--light !shadow-none"><?php esc_html_e('Nhận báo giá', 'ledmofan'); ?><i class="ph ph-arrow-right ui-btn-arrow" aria-hidden="true"></i></a>
              <a href="<?php echo esc_url(LEDMOFAN_HOTLINE_TEL); ?>" class="ui-btn"><i class="ph ph-phone" aria-hidden="true"></i><?php echo esc_html(LEDMOFAN_HOTLINE); ?></a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/** Pixel pitch read from real data only: product meta, else the product title. */
function ledmofan_ui_pitch($title, $post_id = 0) {
    if ($post_id) {
        foreach (['_led_pitch', '_product_pitch'] as $key) {
            $value = trim((string) get_post_meta($post_id, $key, true));
            if ($value !== '') {
                return $value;
            }
        }
    }
    return preg_match('/\bP\s?(\d+(?:[.,]\d+)?)/i', (string) $title, $m) ? 'P' . str_replace(',', '.', $m[1]) : '';
}

/** Short reading-friendly category label ("Màn hình LED Trong Nhà" → "LED Trong Nhà"). */
function ledmofan_ui_short_cat($name) {
    $name = html_entity_decode((string) $name, ENT_QUOTES, 'UTF-8');
    return trim(preg_replace('/^Màn hình\s+/iu', '', $name));
}

/** Pagination in the light style. */
function ledmofan_ui_pagination($query = null) {
    $links = paginate_links([
        'total'     => $query ? (int) $query->max_num_pages : (int) $GLOBALS['wp_query']->max_num_pages,
        'current'   => max(1, (int) get_query_var('paged'), (int) get_query_var('page')),
        'type'      => 'array',
        'prev_text' => '<i class="ph ph-arrow-left" aria-hidden="true"></i><span class="sr-only">' . esc_html__('Trang trước', 'ledmofan') . '</span>',
        'next_text' => '<span class="sr-only">' . esc_html__('Trang sau', 'ledmofan') . '</span><i class="ph ph-arrow-right" aria-hidden="true"></i>',
    ]);
    if (!$links) {
        return;
    }
    echo '<nav class="ui-pagination mt-14" aria-label="' . esc_attr__('Phân trang', 'ledmofan') . '">';
    foreach ($links as $link) {
        echo $link;
    }
    echo '</nav>';
}

/** Real project card (data from app/Config/brand.php). */
function ledmofan_ui_project_card(array $project, $sizes = '(max-width: 640px) 82vw, (max-width: 1024px) 46vw, 410px', $eager = false) {
    $url = !empty($project['url']) ? $project['url'] : ledmofan_url_for_slug($project['slug'] ?? '');
    $small = str_replace('.webp', '-640.webp', $project['image']);
    ?>
    <a href="<?php echo esc_url($url); ?>" class="group ui-zoom block">
      <div class="ui-media aspect-[16/11] rounded-[22px]">
        <img src="<?php echo esc_url($project['image']); ?>" srcset="<?php echo esc_url($small); ?> 640w, <?php echo esc_url($project['image']); ?> 1600w"
             sizes="<?php echo esc_attr($sizes); ?>" alt="<?php echo esc_attr(sprintf(__('Màn hình LED %1$s tại %2$s', 'ledmofan'), $project['spec'], $project['title'])); ?>" loading="<?php echo $eager ? 'eager' : 'lazy'; ?>" decoding="async">
        <?php if (!empty($project['spec'])): ?><span class="ui-chip absolute top-3 left-3 !h-7 !bg-white/90 backdrop-blur"><?php echo esc_html($project['spec']); ?></span><?php endif; ?>
      </div>
      <div class="mt-4 px-1">
        <h3 class="text-[16.5px] font-medium leading-snug text-ui-ink group-hover:text-brand-600 transition-colors duration-200"><?php echo esc_html($project['title']); ?></h3>
        <?php $meta = array_filter([(string) ($project['place'] ?? ''), (string) ($project['size'] ?? '')]); ?>
        <?php if ($meta): ?>
          <p class="mt-1 flex flex-wrap items-center gap-x-2 text-[13.5px] text-ui-muted">
            <?php if (!empty($project['place'])): ?><span class="inline-flex items-center gap-1"><i class="ph ph-map-pin" aria-hidden="true"></i><?php echo esc_html($project['place']); ?></span><?php endif; ?>
            <?php if (count($meta) > 1): ?><span aria-hidden="true">·</span><?php endif; ?>
            <?php if (!empty($project['size'])): ?><span><?php echo esc_html($project['size']); ?></span><?php endif; ?>
          </p>
        <?php endif; ?>
      </div>
    </a>
    <?php
}

/** Numbered 5-step process. */
function ledmofan_ui_process(array $steps) {
    $cols = count($steps) === 5 ? 'lg:grid-cols-5' : 'lg:grid-cols-3';
    echo '<ol class="grid sm:grid-cols-2 ' . $cols . ' gap-3 sm:gap-4" data-reveal-group>';
    foreach ($steps as $index => $step) {
        echo '<li class="ui-card p-6 lg:p-7 flex flex-col">';
        echo '<span class="text-[13px] font-semibold text-brand-600">' . esc_html(sprintf('%02d', $index + 1)) . '</span>';
        echo '<span class="mt-6 lg:mt-10 text-[17px] font-semibold tracking-tight text-ui-ink">' . esc_html($step['title']) . '</span>';
        echo '<span class="mt-1.5 text-[14px] text-ui-muted leading-relaxed">' . esc_html($step['text']) . '</span>';
        echo '</li>';
    }
    echo '</ol>';
}

/** Content typed in the WordPress editor for a template page (shown only when present). */
function ledmofan_ui_page_content(array $page, $class = 'ui-section') {
    $content = trim((string) ($page['content'] ?? ''));
    // Designed templates already present this information; skip hand-built legacy layouts.
    if ($content === '' || wp_strip_all_tags($content) === '' || ledmofan_is_legacy_content($content)) {
        return;
    }
    echo '<section class="' . esc_attr($class) . '"><div class="ui-container"><div class="ui-prose max-w-[820px] mx-auto" data-reveal>';
    echo apply_filters('the_content', $content);
    echo '</div></div></section>';
}

/** Icon + title + text tiles. $items: [{icon,title,text}] */
function ledmofan_ui_feature_grid(array $items, $cols = 'sm:grid-cols-2 lg:grid-cols-4') {
    echo '<ul class="grid grid-cols-1 ' . esc_attr($cols) . ' gap-3 sm:gap-4" data-reveal-group>';
    foreach ($items as $item) {
        echo '<li class="ui-card p-6 sm:p-7">';
        if (!empty($item['icon'])) {
            echo '<span class="grid place-items-center w-12 h-12 rounded-2xl bg-brand-50 text-brand-600"><i class="ph ' . esc_attr($item['icon']) . ' text-[24px]" aria-hidden="true"></i></span>';
        }
        echo '<h3 class="ui-h3 mt-6 !text-[18px]">' . esc_html($item['title']) . '</h3>';
        echo '<p class="mt-2 text-[14.5px] text-ui-muted leading-relaxed">' . esc_html($item['text']) . '</p>';
        echo '</li>';
    }
    echo '</ul>';
}

/**
 * Hand-built legacy content (inline <style>, dozens of style="" attributes or
 * Flatsome builder shortcodes) carries its own design and must not be wrapped
 * in the theme's card/prose styles.
 */
function ledmofan_is_legacy_content($html) {
    $html = (string) $html;
    if ($html === '') {
        return false;
    }
    return stripos($html, '<style') !== false
        || substr_count($html, 'style="') >= 12
        || preg_match('/\[(?:ux_[a-z_]+|section|row|col|col_inner|row_inner|text_box|featured_box)\b/i', $html);
}

/** Remove page-builder (Flatsome) shortcode tags that this theme does not provide, keeping their inner content. */
function ledmofan_strip_builder_shortcodes($html) {
    $tags = 'ux_[a-z_]+|section|row|row_inner|col|col_inner|col_grid|gap|divider|title|text_box|featured_box|message_box|scroll_to|ux_stack|accordion|accordion-item|tabgroup|tab|button|follow|share|team_member|map|blog_posts|ux_products';
    return preg_replace('/\[\/?(?:' . $tags . ')\b[^\]]*\]/i', '', (string) $html);
}

/** Render legacy content as-is inside the page width, with only safe layout resets. */
function ledmofan_render_legacy_content($html) {
    // wpautop would wrap lines of inline <style>/<script> in <p>, breaking them.
    $had_autop = has_filter('the_content', 'wpautop');
    if ($had_autop !== false) {
        remove_filter('the_content', 'wpautop', $had_autop);
    }
    echo '<div class="ui-legacy">' . apply_filters('the_content', ledmofan_strip_builder_shortcodes($html)) . '</div>';
    if ($had_autop !== false) {
        add_filter('the_content', 'wpautop', $had_autop);
    }
}
