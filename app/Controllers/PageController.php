<?php
namespace LedMofan\Theme\Controllers;

use LedMofan\Theme\Core\Controller;

/**
 * Presents a regular WordPress page selected through the native hierarchy.
 */
class PageController extends Controller {
    /** Page slugs that mean "news listing" on LEDMofan sites. */
    const NEWS_SLUGS = ['tin-tuc', 'tin-tuc-su-kien', 'tin-tuc-va-su-kien', 'su-kien', 'blog', 'news'];

    public function show() {
        if ($this->dispatchContentLayout(get_queried_object_id())) {
            return;
        }

        $queried = get_queried_object();

        // A managed page (Giới thiệu, Liên hệ, Dịch vụ…) left on the default
        // template still gets its designed layout.
        $template = $queried instanceof \WP_Post ? (string) get_page_template_slug($queried) : '';
        // '' = default template; a template file from another theme is treated the same way.
        if ($queried instanceof \WP_Post && ($template === '' || !locate_template($template))) {
            $action = $this->managedActionFor($queried->post_name);
            if ($action) {
                (new TemplateController())->{$action}();
                return;
            }
        }

        // A news page created without picking the "Tin tức & Blog" template
        // (empty content, default template) still renders the article list.
        if ($queried instanceof \WP_Post
            && in_array($queried->post_name, self::NEWS_SLUGS, true)
            && trim(wp_strip_all_tags(strip_shortcodes($queried->post_content))) === '') {
            (new TemplateController())->blog();
            return;
        }

        $page = [
            'id'        => 0,
            'title'     => __('Trang chi tiết', 'ledmofan'),
            'content'   => '',
            'thumbnail' => '',
        ];

        while (have_posts()) {
            the_post();
            $page = [
                'id'        => get_the_ID(),
                'title'     => get_the_title(),
                'content'   => get_the_content(),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'full') ?: '',
            ];
        }

        $view = $this->resolveLayoutView($page['id'], 'common/page');

        $this->render($view, [
            'page'        => $page,
            'header_type' => 'default',
            'footer_type' => 'default',
        ]);
    }

    /**
     * Template action for a page slug: configured managed slugs (Appearance >
     * Trang LED Mofan) plus the slugs used on ledmofan.com.
     */
    private function managedActionFor($slug) {
        $actions = [
            'about' => 'about', 'building_led' => 'buildingLed', 'services' => 'services', 'projects' => 'projects',
            'commitment' => 'commitment', 'careers' => 'careers', 'job_detail' => 'jobDetail', 'contact' => 'contact',
        ];
        $aliases = [
            'about' => ['gioi-thieu', 've-chung-toi', 'gioi-thieu-ledmofan'],
            'services' => ['dich-vu', 'lap-dat-man-hinh-led', 'dich-vu-lap-dat'],
            'contact' => ['lien-he'],
            'commitment' => ['cam-ket-chat-luong-dich-vu', 'cam-ket-chat-luong'],
            'careers' => ['tuyen-dung'],
            'building_led' => ['led-trang-tri-toa-nha'],
            'projects' => ['du-an'],
        ];

        $config = require get_template_directory() . '/app/Config/pages.php';
        $overrides = get_option('ledmofan_managed_page_slugs', []);
        foreach ($actions as $key => $action) {
            $slugs = $aliases[$key] ?? [];
            if (!empty($config[$key]['slug'])) $slugs[] = $config[$key]['slug'];
            if (is_array($overrides) && !empty($overrides[$key])) $slugs[] = $overrides[$key];
            if (in_array($slug, $slugs, true)) {
                return $action;
            }
        }
        return null;
    }
}
