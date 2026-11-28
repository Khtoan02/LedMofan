<?php
namespace LedMofan\Theme\Repositories;

use WP_Query;
use WP_Term;

/**
 * Read-only data for the homepage. Views receive plain arrays only.
 */
class HomeRepository {
    /** Product categories shown as tiles, in display order. */
    /**
     * Tiles in display order => art-directed theme image used until the
     * category gets its own thumbnail in WooCommerce (which always wins).
     */
    const CATEGORY_SLUGS = [
        'man-hinh-led-trong-nha'     => 'showcase-led.webp',
        'man-hinh-led-ngoai-troi'    => 'services-outdoor.webp',
        'man-hinh-led-film-dan-kinh' => 'home-solution-led.webp',
        'man-hinh-led-cong'          => 'services-indoor.webp',
        'man-hinh-led-studio'        => 'home-solution-audio.webp',
        'man-hinh-led-quang-cao'     => 'category-ads.webp',
    ];

    /** Post categories that belong to LED Mofan (the database is shared). */
    const ARTICLE_CATEGORY_SLUGS = [
        'tin-tuc', 'tin-tuc-su-kien', 'su-kien', 'blog-man-hinh-led', 'blog-am-thanh',
        'kien-thuc-ky-thuat', 'huong-dan-ky-thuat', 'du-an', 'du-an-trong-nha', 'du-an-ngoai-troi',
    ];

    public function categories() {
        if (!taxonomy_exists('product_cat')) {
            return [];
        }

        $items = [];
        foreach (self::CATEGORY_SLUGS as $slug => $asset) {
            $term = get_term_by('slug', $slug, 'product_cat');
            if (!$term instanceof WP_Term) {
                continue;
            }

            $link = get_term_link($term);
            if (is_wp_error($link)) {
                continue;
            }

            $items[] = [
                'name'  => $this->shortCategoryName($term->name),
                'url'   => $link,
                'count' => (int) $term->count,
                'image' => (int) get_term_meta($term->term_id, 'thumbnail_id', true),
                'asset' => get_template_directory_uri() . '/assets/images/' . $asset,
            ];
        }

        return $items;
    }

    public function categoryUrl($slug, $fallback = '') {
        $term = get_term_by('slug', $slug, 'product_cat');
        if ($term instanceof WP_Term) {
            $link = get_term_link($term);
            if (!is_wp_error($link)) {
                return $link;
            }
        }
        return $fallback ?: home_url('/');
    }

    /**
     * Featured products first, then most recently updated, within LED categories.
     */
    public function featuredProducts($limit = 8) {
        if (!post_type_exists('product')) {
            return [];
        }

        $tax = [[
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => ['man-hinh-led'],
            'include_children' => true,
        ]];

        $featured = get_posts([
            'post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids',
            'posts_per_page' => $limit, 'no_found_rows' => true,
            'orderby' => ['menu_order' => 'ASC', 'modified' => 'DESC'],
            'tax_query' => array_merge(['relation' => 'AND'], $tax, [[
                'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'featured',
            ]]),
        ]);

        $ids = $featured;
        if (count($ids) < $limit) {
            $ids = array_merge($ids, get_posts([
                'post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids',
                'posts_per_page' => $limit - count($ids), 'no_found_rows' => true,
                'post__not_in' => $ids ?: [0],
                'orderby' => ['menu_order' => 'ASC', 'modified' => 'DESC'],
                'meta_query' => [['key' => '_thumbnail_id', 'compare' => 'EXISTS']],
                'tax_query' => $tax,
            ]));
        }

        $items = [];
        foreach ($ids as $id) {
            $terms = get_the_terms($id, 'product_cat');
            $category = '';
            if (is_array($terms)) {
                foreach ($terms as $term) {
                    if ($term->slug !== 'man-hinh-led') {
                        $category = $this->shortCategoryName($term->name);
                        break;
                    }
                }
            }

            $title = html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8');
            $items[] = [
                'title'    => $title,
                'url'      => get_permalink($id),
                'image'    => (int) get_post_thumbnail_id($id),
                'pitch'    => preg_match('/\bP\s?(\d+(?:[.,]\d+)?)/i', $title, $m) ? 'P' . str_replace(',', '.', $m[1]) : '',
                'category' => $category,
            ];
        }

        return $items;
    }

    public function latestArticles($limit = 3) {
        $ids = [];
        foreach (self::ARTICLE_CATEGORY_SLUGS as $slug) {
            $term = get_category_by_slug($slug);
            if ($term) {
                $ids[] = (int) $term->term_id;
            }
        }
        if (!$ids) {
            return [];
        }

        $query = new WP_Query([
            'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $limit,
            'category__in' => $ids, 'ignore_sticky_posts' => true, 'no_found_rows' => true,
        ]);

        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $items[] = [
                'title' => get_the_title(),
                'url'   => get_permalink(),
                'image' => (int) get_post_thumbnail_id(),
                'date'  => get_the_date('d/m/Y'),
            ];
        }
        wp_reset_postdata();

        return $items;
    }

    private function shortCategoryName($name) {
        $name = html_entity_decode($name, ENT_QUOTES, 'UTF-8');
        return trim(preg_replace('/^Màn hình\s+/iu', '', $name));
    }
}
