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

        // A news page created without picking the "Tin tức & Blog" template
        // (empty content, default template) still renders the article list.
        $queried = get_queried_object();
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
}
