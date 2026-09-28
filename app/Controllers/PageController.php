<?php
namespace LedMofan\Theme\Controllers;

use LedMofan\Theme\Core\Controller;

/**
 * Presents a regular WordPress page selected through the native hierarchy.
 */
class PageController extends Controller {
    public function show() {
        if ($this->dispatchContentLayout(get_queried_object_id())) {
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
