<?php
namespace LedMofan\Theme\Repositories;

use WP_Query;
use WP_Term;

/**
 * Read-only catalog queries shared by shop and product-category pages.
 */
class CatalogRepository {
    /**
     * The WordPress install is shared with other brands, so the catalog only
     * ever shows these LED Mofan root categories (and their children).
     */
    const ROOT_SLUGS = ['man-hinh-led', 'man-hinh-ghep', 'he-thong-am-thanh', 'he-thong-anh-sang'];

    /** Post categories that belong to LED Mofan. */
    const ARTICLE_SLUGS = 'tin-tuc,tin-tuc-su-kien,su-kien,blog-man-hinh-led,blog-am-thanh,kien-thuc-ky-thuat,huong-dan-ky-thuat,blog,news';

    public function topLevelCategories() {
        return $this->normalizeTerms(get_terms([
            'taxonomy' => 'product_cat', 'slug' => self::ROOT_SLUGS, 'hide_empty' => true,
            'orderby' => 'include',
        ]));
    }

    /** Term IDs of the Mofan roots, used to scope the shop query. */
    public static function rootTermIds() {
        $ids = get_terms(['taxonomy' => 'product_cat', 'slug' => self::ROOT_SLUGS, 'fields' => 'ids', 'hide_empty' => false]);
        return is_wp_error($ids) ? [] : array_map('intval', $ids);
    }

    public function categoryNavigation($term) {
        if (!$term instanceof WP_Term) {
            return [];
        }

        $children = get_terms([
            'taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => false,
        ]);
        $terms = !empty($children) && !is_wp_error($children) ? $children : get_terms([
            'taxonomy' => 'product_cat', 'parent' => $term->parent,
            'hide_empty' => false, 'exclude' => [$term->term_id],
        ]);

        return $this->normalizeTerms($terms);
    }

    public function breadcrumbs($term) {
        if (!$term instanceof WP_Term) {
            return [];
        }

        $items = [];
        foreach (array_reverse(get_ancestors($term->term_id, 'product_cat')) as $ancestorId) {
            $ancestor = get_term($ancestorId, 'product_cat');
            if ($ancestor instanceof WP_Term) {
                $items[] = ['name' => $ancestor->name, 'url' => get_term_link($ancestor)];
            }
        }
        return $items;
    }

    public function featuredProjects($limit = 3) {
        $category_slug = get_theme_mod('ledmofan_projects_cat_slug', 'du-an-tieu-bieu-moi') ?: 'du-an-tieu-bieu-moi';
        $items = $this->posts([
            'post_type' => ['post', 'page'], 'posts_per_page' => absint($limit),
            'category_name' => $category_slug, 'post_status' => 'publish',
        ], 'thumbnail');

        if (empty($items)) {
            $items = $this->posts([
                'post_type' => ['post', 'page'], 'posts_per_page' => absint($limit),
                'category_name' => 'projects,du-an,hang-muc-da-thi-cong', 'post_status' => 'publish',
            ], 'thumbnail');
        }
        return $items;
    }

    public function latestArticles($limit = 4) {
        $limit = max(1, absint($limit));

        // No fallback to "any post": other brands' articles live in the same database.
        return $this->posts([
            'post_type' => 'post', 'posts_per_page' => $limit,
            'category_name' => self::ARTICLE_SLUGS, 'post_status' => 'publish',
            'ignore_sticky_posts' => true,
        ], 'large');
    }

    public function shopDescription() {
        $shopId = wc_get_page_id('shop');
        $shop = $shopId > 0 ? get_post($shopId) : null;
        return $shop ? $shop->post_content : '';
    }

    public function categoryFaq($term) {
        if (!$term instanceof WP_Term) {
            return ['title' => '', 'intro' => '', 'items' => []];
        }

        $items = get_term_meta($term->term_id, 'product_cat_faq_items', true);
        if (!is_array($items)) {
            $items = [];
        }

        $faqItems = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $question = isset($item['question']) ? sanitize_text_field($item['question']) : '';
            $answer = isset($item['answer']) ? wp_kses_post($item['answer']) : '';

            if ($question === '' && $answer === '') {
                continue;
            }

            $faqItems[] = [
                'question' => $question,
                'answer' => $answer,
            ];
        }

        return [
            'title' => get_term_meta($term->term_id, 'product_cat_faq_title', true) ?: '',
            'intro' => get_term_meta($term->term_id, 'product_cat_faq_intro', true) ?: '',
            'items' => $faqItems,
        ];
    }

    private function normalizeTerms($terms) {
        if (empty($terms) || is_wp_error($terms)) {
            return [];
        }

        return array_map(function ($term) {
            $thumbnailId = get_term_meta($term->term_id, 'thumbnail_id', true);
            return [
                'id' => $term->term_id,
                'name' => $term->name,
                'url' => get_term_link($term),
                'image' => wp_get_attachment_image_url($thumbnailId, 'thumbnail')
                    ?: get_template_directory_uri() . '/assets/images/services-hero.webp',
            ];
        }, $terms);
    }

    private function posts($args, $imageSize) {
        $query = new WP_Query($args);
        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $items[] = [
                'id' => get_the_ID(), 'title' => get_the_title(), 'url' => get_permalink(),
                'date' => get_the_date('d/m/Y'),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), $imageSize) ?: '',
            ];
        }
        wp_reset_postdata();
        return $items;
    }
}
