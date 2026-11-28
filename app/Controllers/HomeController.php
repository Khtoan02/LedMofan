<?php
namespace LedMofan\Theme\Controllers;

use LedMofan\Theme\Core\Controller;
use LedMofan\Theme\Repositories\HomeRepository;

/**
 * Homepage: gathers data once, the view only renders it.
 */
class HomeController extends Controller {
    public function index() {
        $repository = new HomeRepository();
        $menus = function_exists('ledmofan_header_menu_settings') ? ledmofan_header_menu_settings() : [];

        $this->render('pages/home', [
            'categories'   => $repository->categories(),
            'products'     => $repository->featuredProducts(8),
            'articles'     => $repository->latestArticles(3),
            'urls'         => [
                'led'        => $repository->categoryUrl('man-hinh-led', $menus['led']['url'] ?? ''),
                'indoor'     => $repository->categoryUrl('man-hinh-led-trong-nha'),
                'outdoor'    => $repository->categoryUrl('man-hinh-led-ngoai-troi'),
                'ads'        => $repository->categoryUrl('man-hinh-led-quang-cao'),
                'studio'     => $repository->categoryUrl('man-hinh-led-studio'),
                'curved'     => $repository->categoryUrl('man-hinh-led-cong'),
                'audio'      => $repository->categoryUrl('he-thong-am-thanh', $menus['audio']['url'] ?? ''),
                'videowall'  => $menus['videowall']['url'] ?? home_url('/man-hinh-ghep/'),
                'projects'   => ledmofan_managed_page_url('projects'),
                'contact'    => ledmofan_managed_page_url('contact'),
                'about'      => ledmofan_managed_page_url('about'),
                'blog'       => ledmofan_managed_page_url('blog'),
            ],
            'footer_type'  => 'default',
        ]);
    }
}
