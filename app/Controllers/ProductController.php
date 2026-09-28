<?php
namespace LedMofan\Theme\Controllers;

use LedMofan\Theme\Core\Controller;
use LedMofan\Theme\Repositories\CatalogRepository;

/**
 * Controller handling WooCommerce integrations (Products, Shop, and Catalog Category archives)
 */
class ProductController extends Controller {
    /**
     * Main Product Shop Page Listing
     */
    public function shop() {
        $catalog = new CatalogRepository();
        $this->render('catalog/archive', [
            'title'                 => woocommerce_page_title(false),
            'navigation_categories' => $catalog->topLevelCategories(),
            'shop_description'      => $catalog->shopDescription(),
            'featured_projects'     => $catalog->featuredProjects(),
            'header_type'           => 'default',
            'footer_type'           => 'default',
        ]);
    }

    /**
     * Single Product Details page
     */
    public function detail() {
        if ($this->dispatchContentLayout(get_queried_object_id())) {
            return;
        }

        $view = $this->resolveLayoutView(get_queried_object_id(), 'catalog/product');

        $this->render($view, [
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }
}
