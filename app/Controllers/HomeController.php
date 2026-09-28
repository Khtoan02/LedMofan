<?php
namespace LedMofan\Theme\Controllers;

use LedMofan\Theme\Core\Controller;
use LedMofan\Theme\Models\PostModel;
use LedMofan\Theme\Models\LedScreenModel;

/**
 * Controller handling Homepage routing and data queries
 */
class HomeController extends Controller {
    /**
     * Index action for Homepage
     */
    public function index() {
        // Fetch 3 latest posts
        $posts = PostModel::get_latest_posts(3);
        
        // Fetch 4 featured LED screen products
        $products = LedScreenModel::get_products(4);

        // Render homepage with custom configurations
        $this->render('pages/home', [
            'title'             => __('Mofan LED - Màn hình LED trình chiếu thông minh', 'ledmofan'),
            'tagline'           => __('Giải pháp hiển thị kỹ thuật số đỉnh cao, thiết kế & thi công chuyên nghiệp.', 'ledmofan'),
            'designer'          => 'Khánh Toàn',
            'designer_contact'  => 'https://facebook.com/khanhtoan678',
            'products'          => $products,
            'posts'             => $posts,
            'header_type'       => 'default', // Can change to 'default' or custom header layout
            'footer_type'       => 'default'       // Can change to 'minimal' or custom footer layout
        ]);
    }
}
