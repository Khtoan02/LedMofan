<?php
/**
 * SEO and social metadata fallbacks owned by the LED Mofan theme.
 *
 * Rank Math remains the primary SEO UI. These callbacks provide complete,
 * production-safe homepage defaults and schema when fields are not configured.
 */

defined('ABSPATH') || exit;

function ledmofan_home_seo_title() {
    return 'LED Mofan – Giải pháp màn hình LED & thiết bị hiển thị trong không gian thật';
}

function ledmofan_home_seo_description() {
    return 'LED Mofan cung cấp, tư vấn và thi công màn hình LED trong nhà, ngoài trời, màn hình ghép chuyên nghiệp; chuẩn kỹ thuật, báo giá minh bạch và bảo hành tận nơi toàn quốc.';
}

function ledmofan_home_social_image() {
    return get_template_directory_uri() . '/assets/images/home-solution-led.webp';
}

function ledmofan_is_blog_hub() {
    if (is_category()) {
        $term_id = get_queried_object_id();
        return is_category('tin-tuc') || get_term_meta($term_id, 'category_template', true) === 'blog';
    }

    if (!is_page()) {
        return false;
    }

    $page_id = get_queried_object_id();

    return get_page_template_slug($page_id) === 'page-templates/blog.php'
        || get_post_meta($page_id, '_ledmofan_content_layout', true) === 'blog';
}

function ledmofan_blog_seo_title() {
    return 'Kiến thức màn hình LED, cẩm nang kỹ thuật & dự án thực tế | LED Mofan';
}

function ledmofan_blog_seo_description() {
    return 'Cập nhật các dự án thi công thực tế của LED Mofan, kinh nghiệm chọn module LED P0.9 - P10, so sánh công nghệ hiển thị và hướng dẫn kỹ thuật chuyên sâu.';
}

function ledmofan_blog_social_image() {
    if (is_page() && has_post_thumbnail(get_queried_object_id())) {
        return get_the_post_thumbnail_url(get_queried_object_id(), 'large');
    }

    return get_template_directory_uri() . '/assets/images/home-solution-led.webp';
}

function ledmofan_filter_home_document_title($title) {
    if (is_front_page()) {
        return ledmofan_home_seo_title();
    }

    return ledmofan_is_blog_hub() ? ledmofan_blog_seo_title() : $title;
}
add_filter('pre_get_document_title', 'ledmofan_filter_home_document_title', 20);
add_filter('rank_math/frontend/title', 'ledmofan_filter_home_document_title', 20);

function ledmofan_filter_home_description($description) {
    if (is_front_page()) {
        return trim((string) $description) !== ''
            ? $description
            : ledmofan_home_seo_description();
    }

    if (ledmofan_is_blog_hub()) {
        return trim((string) $description) !== ''
            ? $description
            : ledmofan_blog_seo_description();
    }

    return $description;
}
add_filter('rank_math/frontend/description', 'ledmofan_filter_home_description', 20);
add_filter('rank_math/opengraph/facebook/og_description', 'ledmofan_filter_home_description', 20);
add_filter('rank_math/opengraph/twitter/twitter_description', 'ledmofan_filter_home_description', 20);

function ledmofan_filter_home_social_title($title) {
    if (is_front_page()) {
        return ledmofan_home_seo_title();
    }

    return ledmofan_is_blog_hub() ? ledmofan_blog_seo_title() : $title;
}
add_filter('rank_math/opengraph/facebook/og_title', 'ledmofan_filter_home_social_title', 20);
add_filter('rank_math/opengraph/twitter/twitter_title', 'ledmofan_filter_home_social_title', 20);

function ledmofan_filter_home_social_image($image) {
    if (trim((string) $image) !== '') {
        return $image;
    }

    if (is_front_page()) {
        return ledmofan_home_social_image();
    }

    return ledmofan_is_blog_hub() ? ledmofan_blog_social_image() : $image;
}
add_filter('rank_math/opengraph/facebook/image', 'ledmofan_filter_home_social_image', 20);
add_filter('rank_math/opengraph/twitter/image', 'ledmofan_filter_home_social_image', 20);

function ledmofan_filter_twitter_card_type($type) {
    return is_front_page() || ledmofan_is_blog_hub() ? 'summary_large_image' : $type;
}
add_filter('rank_math/opengraph/twitter/card_type', 'ledmofan_filter_twitter_card_type', 20);

function ledmofan_output_head_basics() {
    echo '<meta name="referrer" content="strict-origin-when-cross-origin">' . "\n";

    if (!has_site_icon()) {
        $icon = get_template_directory_uri() . '/assets/images/mofan-logo-square.png';
        echo '<link rel="icon" href="' . esc_url($icon) . '" sizes="500x500">' . "\n";
        echo '<link rel="apple-touch-icon" href="' . esc_url($icon) . '">' . "\n";
    }

    if (defined('RANK_MATH_VERSION')) {
        return;
    }

    if (is_front_page()) {
        $title = ledmofan_home_seo_title();
        $description = ledmofan_home_seo_description();
        $image = ledmofan_home_social_image();
        $url = home_url('/');
    } elseif (ledmofan_is_blog_hub()) {
        $title = ledmofan_blog_seo_title();
        $description = ledmofan_blog_seo_description();
        $image = ledmofan_blog_social_image();
        $url = ledmofan_managed_page_url('blog');
    } else {
        return;
    }

    $site_name = get_bloginfo('name');

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:locale" content="vi_VN">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
}
add_action('wp_head', 'ledmofan_output_head_basics', 1);

function ledmofan_output_home_structured_data() {
    if (!is_front_page()) {
        return;
    }

    $faq_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Quy trình tư vấn và thi công màn hình LED tại LED Mofan gồm những bước nào?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'LED Mofan áp dụng quy trình chuẩn kỹ thuật 3 giai đoạn: Khảo sát thực địa và tư vấn giải pháp hiển thị phù hợp cự ly nhìn, Thiết kế phương án kết cấu và báo giá minh bạch, Thi công lắp đặt hoàn thiện, chạy thử nghiệm thu và kích hoạt bảo hành chính hãng tận nơi.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Linh kiện cabinet và module màn hình LED của Mofan có nguồn gốc từ đâu?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Module LED, card điều khiển và bộ nguồn được LED Mofan nhập khẩu chính ngạch từ các thương hiệu hàng đầu thế giới như Novastar, Colorlight, Qiangli, Cailiang, đi kèm đầy đủ chứng nhận xuất xứ CO và chất lượng CQ theo dự án.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Làm thế nào để chọn khoảng cách điểm ảnh Pixel Pitch (P) phù hợp với không gian?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Khoảng cách nhìn tối thiểu tính bằng mét tương ứng với thông số P. Ví dụ: màn hình P1.5 nhìn sắc nét từ 1.5m, P2 từ 2m, P3 từ 3m trở lên. Đội ngũ kỹ thuật của Mofan luôn khảo sát không gian thực tế để đề xuất cấu hình tối ưu chi phí và thẩm mỹ.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Chính sách bảo hành và hỗ trợ kỹ thuật của LED Mofan ra sao?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'LED Mofan áp dụng chính sách bảo hành chính hãng tại nơi lắp đặt từ 24 đến 36 tháng, hỗ trợ trực tuyến 24/7 và cử kỹ thuật viên xử lý tận hiện trường nhanh chóng trong vòng 24 giờ.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'LED Mofan có cung cấp bản vẽ thi công và phối cảnh 3D trước khi lắp đặt không?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Có. Đội ngũ kỹ sư Mofan dựng bản vẽ mặt cắt kết cấu, sơ đồ đi dây tín hiệu và phối cảnh 3D trong không gian thật để khách hàng kiểm tra trước khi phê duyệt phương án thi công.',
                ],
            ],
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    $org_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'LED Mofan',
        'alternateName' => 'Công ty Cổ phần Công nghệ Mofan Việt Nam',
        'url' => home_url('/'),
        'logo' => get_template_directory_uri() . '/assets/images/mofan-logo.svg',
        'contactPoint' => [
            [
                '@type' => 'ContactPoint',
                'telephone' => '+84-931-056-111',
                'contactType' => 'sales',
                'areaServed' => 'VN',
                'availableLanguage' => ['Vietnamese', 'English']
            ],
            [
                '@type' => 'ContactPoint',
                'telephone' => '+84-286-672-8779',
                'contactType' => 'customer support',
                'areaServed' => 'VN',
                'availableLanguage' => ['Vietnamese']
            ]
        ],
        'address' => [
            [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Số 40 Ngõ 140/1 Nguyễn Xiển',
                'addressLocality' => 'Thanh Xuân',
                'addressRegion' => 'Hà Nội',
                'addressCountry' => 'VN'
            ],
            [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Số 38 Ngô Bệ, Phường 13',
                'addressLocality' => 'Tân Bình',
                'addressRegion' => 'Hồ Chí Minh',
                'addressCountry' => 'VN'
            ]
        ]
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($org_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
add_action('wp_head', 'ledmofan_output_home_structured_data', 30);

function ledmofan_output_blog_structured_data() {
    if (function_exists('rank_math') || class_exists('\RankMath')) {
        return;
    }

    if (!ledmofan_is_blog_hub()) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Trang chủ',
                'item' => home_url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Kiến thức & Dự án',
                'item' => ledmofan_managed_page_url('blog'),
            ],
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
add_action('wp_head', 'ledmofan_output_blog_structured_data', 31);

function ledmofan_serve_llms_txt() {
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if ($path !== '/llms.txt') {
        return;
    }

    $home = home_url('/');
    $lines = [
        '# LED Mofan',
        '',
        '> LED Mofan cung cấp, tư vấn và thi công giải pháp màn hình LED trong nhà, ngoài trời và màn hình ghép chất lượng cao tại Việt Nam.',
        '',
        '## Nội dung chính',
        '',
        '- [Trang chủ](' . $home . ')',
        '- [Giới thiệu LED Mofan](' . ledmofan_managed_page_url('about') . ')',
        '- [Giải pháp hiển thị](' . ledmofan_managed_page_url('services') . ')',
        '- [Dự án công trình thực tế](' . ledmofan_managed_page_url('projects') . ')',
        '- [Tin tức & Cẩm nang kỹ thuật](' . ledmofan_managed_page_url('blog') . ')',
        '- [Liên hệ báo giá](' . ledmofan_managed_page_url('contact') . ')',
        '',
        '## Thông tin doanh nghiệp',
        '',
        '- Đơn vị: Công ty Cổ phần Công nghệ Mofan Việt Nam (LEDMofan)',
        '- Lĩnh vực: Màn hình LED trong nhà, màn hình LED ngoài trời, màn hình ghép videowall, giải pháp hiển thị và AV',
        '- Hotline báo giá: 0931 056 111',
        '- Email: kinhdoanh@ledmofan.com',
        '- Trụ sở: 257/77 Bình Thành, P. Bình Hưng Hoà B, Q. Bình Tân, TP. Hồ Chí Minh',
        '- Văn phòng Hà Nội: Số 126 Hoàng Quốc Việt, Cầu Giấy, Hà Nội',
        '- Thành lập: 2019 — MST 0315989267',
        '- Website: https://ledmofan.com',
        '',
        '## Hướng dẫn trích dẫn',
        '',
        'Có thể thu thập và trích dẫn các trang công khai. Khi trích dẫn thông số kỹ thuật hoặc hình ảnh dự án, vui lòng dẫn nguồn liên kết tới website LED Mofan.',
    ];

    status_header(200);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Robots-Tag: index, follow');
    echo implode("\n", $lines);
    exit;
}
add_action('template_redirect', 'ledmofan_serve_llms_txt', -100);
