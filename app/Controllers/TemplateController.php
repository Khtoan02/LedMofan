<?php
namespace LedMofan\Theme\Controllers;

use LedMofan\Theme\Core\Controller;

/**
 * Controller for LEDMofan page templates.
 *
 * Data rule: only real content — WordPress posts/pages/meta entered by the
 * LEDMofan team, or verified brand facts in app/Config/brand.php. No mock data.
 */
class TemplateController extends Controller {
    /** Post categories that hold LEDMofan project write-ups (live site: hang-muc-da-thi-cong). */
    const PROJECT_CATEGORIES = 'hang-muc-da-thi-cong,du-an,du-an-tieu-bieu-moi,projects,du-an-trong-nha,du-an-ngoai-troi';

    /** Post categories that hold LEDMofan articles. */
    const ARTICLE_CATEGORIES = ['tin-tuc', 'tin-tuc-su-kien', 'su-kien', 'su-kien-ledmofan', 'blog-man-hinh-led', 'blog-am-thanh', 'kien-thuc-ky-thuat', 'huong-dan-ky-thuat', 'bao-chi-noi-ve-ledmofan'];

    public function show() {
        $page = $this->currentPage(__('Trang', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'common/page'), ['page' => $page]);
    }

    public function about() {
        $page = $this->currentPage(__('Giới thiệu LEDMofan', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'pages/about'), [
            'page'     => $page,
            'projects' => $this->projectItems(6),
        ]);
    }

    public function services() {
        $page = $this->currentPage(__('Dịch vụ lắp đặt', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'pages/services'), [
            'page'     => $page,
            'projects' => $this->projectItems(3),
        ]);
    }

    public function contact() {
        $page = $this->currentPage(__('Liên hệ', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'pages/contact'), ['page' => $page]);
    }

    public function commitment() {
        $page = $this->currentPage(__('Cam kết chất lượng dịch vụ', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'pages/commitment'), ['page' => $page]);
    }

    public function careers() {
        $page = $this->currentPage(__('Tuyển dụng', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'pages/careers'), [
            'page' => $page,
            'jobs' => $this->jobs(),
        ]);
    }

    public function jobDetail() {
        $page = $this->currentPage(__('Chi tiết tuyển dụng', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'pages/job-detail'), [
            'page' => $page,
            'jobs' => $this->jobs(),
        ]);
    }

    public function blog() {
        $page = $this->currentPage(__('Tin tức', 'ledmofan'));
        $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
        $category_ids = $this->articleCategoryIds();

        $query = new \WP_Query([
            'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 13,
            'paged' => $paged, 'ignore_sticky_posts' => true,
            'category__in' => $category_ids ?: [0],
        ]);

        $categories = [];
        foreach ($category_ids as $id) {
            $term = get_term($id, 'category');
            if ($term && !is_wp_error($term) && $term->count > 0) {
                $categories[] = ['name' => $term->name, 'url' => get_category_link($term), 'count' => (int) $term->count];
            }
        }

        $this->render($this->resolveLayoutView($page['id'], 'pages/blog'), [
            'page'       => $page,
            'posts'      => $this->normalizePosts($query),
            'query'      => $query,
            'categories' => $categories,
            'paged'      => $paged,
        ]);
        wp_reset_postdata();
    }

    public function projects() {
        $page = $this->currentPage(__('Dự án đã thi công', 'ledmofan'));
        $this->render($this->resolveLayoutView($page['id'], 'pages/projects'), [
            'page'     => $page,
            'projects' => $this->projectItems(-1),
        ]);
    }

    public function buildingLed() {
        $page = $this->currentPage(__('LED trang trí toà nhà', 'ledmofan'));

        // Projects entered by the LEDMofan team in the page meta box (no fallback).
        $projects = [];
        if ($page['id'] > 0) {
            $json = get_post_meta($page['id'], '_building_led_projects', true);
            $decoded = $json ? json_decode($json, true) : [];
            $projects = is_array($decoded) ? array_values(array_filter($decoded, static function ($item) {
                return is_array($item) && !empty($item['title']) && !empty($item['image']);
            })) : [];
        }

        $this->render($this->resolveLayoutView($page['id'], 'pages/building-led'), [
            'page'     => $page,
            'projects' => $projects,
        ]);
    }

    /* ── data helpers ─────────────────────────────────────────── */

    /**
     * Real projects: project posts in the database, else the verified list from
     * ledmofan.com in brand.php. Same shape either way.
     */
    private function projectItems($limit = -1) {
        $query = new \WP_Query([
            'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $limit,
            'category_name' => self::PROJECT_CATEGORIES, 'ignore_sticky_posts' => true, 'no_found_rows' => true,
        ]);

        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $title = get_the_title();
            $items[] = [
                'title' => preg_replace('/^(Thi công|Lắp đặt)\s+màn hình LED\s+[^\s]+\s+(trong nhà|ngoài trời)\s+tại\s+/iu', '', $title),
                'full_title' => $title,
                'place' => (string) get_post_meta(get_the_ID(), '_project_location', true),
                'spec'  => ledmofan_ui_pitch($title) ? ledmofan_ui_pitch($title) . (stripos($title, 'ngoài trời') !== false ? ' ngoài trời' : ' trong nhà') : '',
                'size'  => (string) get_post_meta(get_the_ID(), '_project_size', true),
                'image' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
                'url'   => get_permalink(),
            ];
        }
        wp_reset_postdata();

        if ($items) {
            return $items;
        }

        $brand = ledmofan_brand('projects');
        $brand = array_map(static function ($project) {
            $project['url'] = ledmofan_url_for_slug($project['slug']);
            return $project;
        }, $brand);
        return $limit > 0 ? array_slice($brand, 0, $limit) : $brand;
    }

    private function jobs() {
        if (!post_type_exists('job')) {
            return [];
        }
        $query = new \WP_Query(['post_type' => 'job', 'post_status' => 'publish', 'posts_per_page' => -1, 'no_found_rows' => true]);
        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $id = get_the_ID();
            $items[] = [
                'title'      => get_the_title(),
                'url'        => get_permalink(),
                'department' => (string) get_post_meta($id, 'job_department', true),
                'location'   => (string) get_post_meta($id, 'job_location', true),
                'type'       => (string) get_post_meta($id, 'job_type', true),
                'salary'     => (string) get_post_meta($id, 'job_salary', true),
                'excerpt'    => wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 24, '…'),
            ];
        }
        wp_reset_postdata();
        return $items;
    }

    private function articleCategoryIds() {
        $ids = [];
        foreach (self::ARTICLE_CATEGORIES as $slug) {
            $term = get_category_by_slug($slug);
            if ($term) {
                $ids[] = (int) $term->term_id;
            }
        }
        return $ids;
    }

    private function normalizePosts(\WP_Query $query) {
        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $categories = get_the_category();
            $items[] = [
                'title'     => get_the_title(),
                'permalink' => get_permalink(),
                'image_id'  => (int) get_post_thumbnail_id(),
                'date'      => get_the_date('d/m/Y'),
                'category'  => $categories ? $categories[0]->name : '',
                'excerpt'   => wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 28, '…'),
            ];
        }
        wp_reset_postdata();
        return $items;
    }

    private function currentPage($fallback_title) {
        $post = get_queried_object();
        if ($post instanceof \WP_Post) {
            return [
                'id'        => (int) $post->ID,
                'title'     => get_the_title($post),
                'content'   => (string) $post->post_content,
                'excerpt'   => has_excerpt($post) ? get_the_excerpt($post) : '',
                'thumbnail' => get_the_post_thumbnail_url($post, 'full') ?: '',
            ];
        }
        return ['id' => 0, 'title' => $fallback_title, 'content' => '', 'excerpt' => '', 'thumbnail' => ''];
    }
}
