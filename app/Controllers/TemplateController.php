<?php
namespace LedMofan\Theme\Controllers;

use LedMofan\Theme\Core\Controller;

/**
 * Controller for LED Mofan custom page templates.
 *
 * Generic WordPress pages are handled by PageController. This controller owns
 * only the explicitly selected marketing, blog, project and career templates.
 */
class TemplateController extends Controller {
    /**
     * Show single static page
     */
    public function show() {
        global $post;
        
        $page_data = [];
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                $page_data = [
                    'id'        => get_the_ID(),
                    'title'     => get_the_title(),
                    'content'   => get_the_content(),
                    'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'full') ?: ''
                ];
            }
        } else {
            $page_data = [
                'id'        => 0,
                'title'     => __('Trang Chi Tiết', 'ledmofan'),
                'content'   => __('Nội dung đang được cập nhật...', 'ledmofan'),
                'thumbnail' => ''
            ];
        }

        $this->render($this->resolveLayoutView($page_data['id'], 'common/page'), [
            'page'        => $page_data,
            'header_type' => 'default', // Standard solid header
            'footer_type' => 'default'
        ]);
    }

    /**
     * About Page Template handler
     */
    public function about() {
        global $post;
        
        $page_data = $this->get_current_page_data(__('Giới thiệu về LED Mofan', 'ledmofan'));
        
        // Mock about stats & values
        $values = [
            [
                'title' => __('Chất lượng hàng đầu', 'ledmofan'),
                'desc'  => __('Cam kết linh kiện chính hãng CO/CQ đầy đủ, kiểm định nghiêm ngặt.', 'ledmofan')
            ],
            [
                'title' => __('Giải pháp tối ưu', 'ledmofan'),
                'desc'  => __('Tư vấn thiết kế bản vẽ kỹ thuật chi tiết phù hợp với ngân sách của bạn.', 'ledmofan')
            ],
            [
                'title' => __('Dịch vụ tận tâm', 'ledmofan'),
                'desc'  => __('Hỗ trợ kỹ thuật 24/7, xử lý sự cố nhanh chóng, bảo hành vàng lên tới 3 năm.', 'ledmofan')
            ]
        ];

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/about'), [
            'page'        => $page_data,
            'values'      => $values,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    /**
     * Services Page Template handler
     */
    public function services() {
        $page_data = $this->get_current_page_data(__('Dịch vụ chuyên nghiệp', 'ledmofan'));

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/services'), [
            'page'        => $page_data,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    /**
     * Contact Page Template handler
     */
    public function contact() {
        $page_data = $this->get_current_page_data(__('Liên hệ LED Mofan', 'ledmofan'));

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/contact'), [
            'page'        => $page_data,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    /**
     * Service Quality Commitment Page Template handler
     */
    public function commitment() {
        $page_data = $this->get_current_page_data(__('Cam kết chất lượng', 'ledmofan'));

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/commitment'), [
            'page'        => $page_data,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    /**
     * Careers Page Template handler
     */
    public function careers() {
        $page_data = $this->get_current_page_data(__('Tuyển dụng LED Mofan', 'ledmofan'));

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/careers'), [
            'page'        => $page_data,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    /**
     * Job Detail Page Template handler
     */
    public function jobDetail() {
        $page_data = $this->get_current_page_data(__('Chi tiết tuyển dụng', 'ledmofan'));

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/job-detail'), [
            'page'        => $page_data,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    /**
     * Helper to query posts by category slug
     */
    private function get_posts_by_category($slug, $count = 4) {
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => $count,
            'category_name'  => $slug,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC'
        ];
        
        $query = new \WP_Query($args);
        $posts = [];
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $categories = get_the_category();
                $cat_names = [];
                if (!empty($categories)) {
                    foreach ($categories as $cat) {
                        $cat_names[] = $cat->name;
                    }
                }
                $content = trim(wp_strip_all_tags(strip_shortcodes(get_the_content())));
                $words = $content === ''
                    ? 0
                    : count(preg_split('/\s+/u', $content, -1, PREG_SPLIT_NO_EMPTY));
                $reading_time_min = (int) ceil($words / 200);
                $reading_time = max(1, $reading_time_min) . ' ' . __('phút đọc', 'ledmofan');
                $thumbnail_id = get_post_thumbnail_id(get_the_ID());
                $thumbnail_alt = $thumbnail_id
                    ? trim((string) get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true))
                    : '';

                $excerpt = trim((string) get_the_excerpt());
                if ($excerpt === '') {
                    $excerpt = wp_trim_words($content, 32, '…');
                }

                $posts[] = [
                    'id'           => get_the_ID(),
                    'title'        => get_the_title(),
                    'excerpt'      => $excerpt,
                    'permalink'    => get_permalink(),
                    'date'         => get_the_date(),
                    'author'       => get_the_author(),
                    'thumbnail'    => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
                    'thumbnail_alt' => $thumbnail_alt ?: get_the_title(),
                    'thumbnail_srcset' => $thumbnail_id ? (wp_get_attachment_image_srcset($thumbnail_id, 'large') ?: '') : '',
                    'category'     => implode(', ', $cat_names) ?: __('Tin tức', 'ledmofan'),
                    'reading_time' => $reading_time
                ];
            }
            wp_reset_postdata();
        }
        return $posts;
    }

    /**
     * News & Blog Page Template handler
     */
    public function blog() {
        $page_data = $this->get_current_page_data(__('Tin tức & Blog LED Mofan', 'ledmofan'));
        
        $categories_slugs = [
            'press'    => get_theme_mod('ledmofan_blog_cat_press', 'bao-chi-noi-ve-ledmofan'),
            'audio'    => get_theme_mod('ledmofan_blog_cat_audio', 'blog-am-thanh'),
            'led'      => get_theme_mod('ledmofan_blog_cat_led', 'blog-man-hinh-led'),
            'tech'     => get_theme_mod('ledmofan_blog_cat_tech', 'huong-dan-ky-thuat'),
            'events'   => get_theme_mod('ledmofan_blog_cat_events', 'su-kien-ledmofan'),
            'news'     => get_theme_mod('ledmofan_blog_cat_news', 'tin-tuc'),
            'jobs'     => get_theme_mod('ledmofan_blog_cat_jobs', 'tuyen-dung'),
            'projects' => get_theme_mod('ledmofan_blog_cat_projects', 'du-an')
        ];
        
        $sections = [];
        foreach ($categories_slugs as $key => $slug) {
            $sections[$key] = [];
        }

        // Mock data for each section — fills in any section that has no real posts
        $mock_sections = [
                'press' => [
                    [
                        'id' => 301,
                        'title' => __('Lắp đặt màn hình LED ngoài trời - Giải pháp quảng cáo thu lợi tiền tỷ', 'ledmofan'),
                        'excerpt' => __('Báo Thái Nguyên đánh giá cao năng lực thi công màn hình LED quảng cáo ngoài trời của LED Mofan, mang lại hiệu quả truyền thông tối ưu và độ bền thách thức thời tiết.', 'ledmofan'),
                        'permalink' => '#', 'date' => '05/06/2026', 'author' => 'Báo Thái Nguyên', 'category' => __('Báo chí nói về LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 302,
                        'title' => __('LED MOFAN - Đơn vị cung cấp màn hình LED quảng cáo hàng đầu Việt Nam', 'ledmofan'),
                        'excerpt' => __('Trang tin công nghệ TechZ đưa tin về các giải pháp hiển thị và hệ thống điều khiển màn hình LED thông minh do LED Mofan cung cấp với công nghệ quét 3840Hz siêu mịn.', 'ledmofan'),
                        'permalink' => '#', 'date' => '01/06/2026', 'author' => 'Tech Z', 'category' => __('Báo chí nói về LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3021,
                        'title' => __('Màn hình LED hội trường - Công nghệ đột phá trong trải nghiệm sự kiện hội nghị', 'ledmofan'),
                        'excerpt' => __('Báo Tuyên Quang nhận định giải pháp LED hội trường của LED Mofan giúp hiện đại hóa công sở, nâng cao hiệu quả làm việc và hội thảo đa phương tiện.', 'ledmofan'),
                        'permalink' => '#', 'date' => '28/05/2026', 'author' => 'Báo Tuyên Quang', 'category' => __('Báo chí nói về LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ],
                    [
                        'id' => 3022,
                        'title' => __('LED MOFAN - Đơn vị thi công màn hình LED uy tín, hỗ trợ bảo hành vàng 24 tháng', 'ledmofan'),
                        'excerpt' => __('Việt Stock nhận định sự chuyên nghiệp trong khâu lắp đặt và hỗ trợ phản tốc trong 2h là lý do LED Mofan được các doanh nghiệp tài chính tin chọn.', 'ledmofan'),
                        'permalink' => '#', 'date' => '24/05/2026', 'author' => 'Việt Stock', 'category' => __('Báo chí nói về LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '3 phút đọc'
                    ],
                    [
                        'id' => 3023,
                        'title' => __('LED MOFAN được vinh danh Thương hiệu AV Pro Xuất sắc nhất năm 2025', 'ledmofan'),
                        'excerpt' => __('VnExpress đưa tin về lễ trao giải thương hiệu AV Pro hàng đầu Việt Nam, khẳng định vị thế dẫn đầu của LED Mofan trong lĩnh vực hiển thị thông minh.', 'ledmofan'),
                        'permalink' => '#', 'date' => '19/05/2026', 'author' => 'VnExpress', 'category' => __('Báo chí nói về LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3024,
                        'title' => __('Đánh giá dịch vụ bảo hành vàng 24 tháng tại LED Mofan từ góc nhìn khách hàng', 'ledmofan'),
                        'excerpt' => __('Báo điện tử Dân Trí thực hiện khảo sát độc lập về dịch vụ hậu mãi, bảo trì định kỳ 6 tháng 1 lần của LED Mofan và nhận được phản hồi tích cực.', 'ledmofan'),
                        'permalink' => '#', 'date' => '12/05/2026', 'author' => 'Dân Trí', 'category' => __('Báo chí nói về LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ]
                ],
                'audio' => [
                    [
                        'id' => 303,
                        'title' => __('Cách chọn công suất loa Line Array phù hợp cho hội trường từ 200 - 500 khách', 'ledmofan'),
                        'excerpt' => __('Hướng dẫn tính toán công suất RMS, độ nhạy loa và số lượng loa Line Array cần thiết để âm thanh bao phủ đều toàn bộ không gian hội trường lớn.', 'ledmofan'),
                        'permalink' => '#', 'date' => '04/06/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog âm thanh', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1470229722913-7c090bf8c04c?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '7 phút đọc'
                    ],
                    [
                        'id' => 304,
                        'title' => __('Vang số và Mixer chuyên dụng: Thiết bị nào tốt hơn cho phòng họp cao cấp?', 'ledmofan'),
                        'excerpt' => __('So sánh chi tiết khả năng xử lý feedback, căn chỉnh EQ tự động của vang số thông minh so với sự linh hoạt của mixer analog truyền thống.', 'ledmofan'),
                        'permalink' => '#', 'date' => '29/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog âm thanh', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3041,
                        'title' => __('Căn chỉnh pha (Phase Alignment) hệ thống loa Subwoofer và loa Full-range', 'ledmofan'),
                        'excerpt' => __('Bí quyết triệt tiêu sự lệch pha tần số thấp tại điểm giao thoa (Crossover) để mang lại âm bass lực, rõ ràng và uy lực.', 'ledmofan'),
                        'permalink' => '#', 'date' => '22/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog âm thanh', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ],
                    [
                        'id' => 3042,
                        'title' => __('Giải pháp Micro cổ ngỗng không dây UHF tích hợp hệ thống họp trực tuyến', 'ledmofan'),
                        'excerpt' => __('Tìm hiểu về công nghệ tự động quét tần số sạch, chống trùng kênh và mã hóa bảo mật tín hiệu họp tối tân của LED Mofan.', 'ledmofan'),
                        'permalink' => '#', 'date' => '15/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog âm thanh', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3043,
                        'title' => __('Kinh nghiệm bố trí hệ thống loa âm trần cho văn phòng thông minh chuẩn thẩm mỹ', 'ledmofan'),
                        'excerpt' => __('Hướng dẫn đi dây, tính toán khoảng cách lắp loa âm trần để âm thanh phủ đều không gây ù tai hay chồng chéo pha giữa các khu vực.', 'ledmofan'),
                        'permalink' => '#', 'date' => '08/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog âm thanh', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1484755560693-a4074577af3a?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3044,
                        'title' => __('Lựa chọn amply công suất hay cục đẩy công suất lớn cho hội trường: Phân tích kỹ thuật', 'ledmofan'),
                        'excerpt' => __('Khảo sát sự khác biệt về mạch lọc âm, độ méo tiếng THD và khả năng kéo loa trở kháng thấp của cục đẩy so với amply tích hợp.', 'ledmofan'),
                        'permalink' => '#', 'date' => '02/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog âm thanh', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ],
                    [
                        'id' => 3045,
                        'title' => __('Phương pháp tối ưu hệ thống micro không dây chống nhiễu sóng trong tòa nhà văn phòng', 'ledmofan'),
                        'excerpt' => __('Bí quyết định hướng anten thu phát sóng và thiết lập dải tần UHF phù hợp tránh xa các nguồn nhiễu wifi và sóng vô tuyến nội bộ.', 'ledmofan'),
                        'permalink' => '#', 'date' => '25/04/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog âm thanh', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd6a?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ]
                ],
                'led' => [
                    [
                        'id' => 305,
                        'title' => __('Màn hình LED COB là gì? Tại sao đây là tương lai của hiển thị độ nét cao?', 'ledmofan'),
                        'excerpt' => __('Công nghệ đóng gói trực tiếp Chip-on-Board (COB) giúp tăng khả năng bảo vệ bóng LED gấp 10 lần, tăng độ tương phản và chống lóa mắt vượt trội.', 'ledmofan'),
                        'permalink' => '#', 'date' => '06/06/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ],
                    [
                        'id' => 306,
                        'title' => __('LED viền mỏng 0.9mm: Giải pháp tối ưu thay thế màn hình ghép LCD', 'ledmofan'),
                        'excerpt' => __('Màn hình LED Pitch siêu nhỏ (Fine Pitch) P0.9 mang lại trải nghiệm không viền ghép tuyệt đối, loại bỏ sọc đen cho phòng điều hành.', 'ledmofan'),
                        'permalink' => '#', 'date' => '03/06/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3061,
                        'title' => __('Màn hình LED trong suốt (Transparent LED) - Xu hướng cho showroom và mặt kính lớn', 'ledmofan'),
                        'excerpt' => __('Với độ xuyên thấu ánh sáng lên đến 80%, màn hình LED dán kính giúp cửa hàng trưng bày thu hút sự chú ý mà không che khuất không gian bên trong.', 'ledmofan'),
                        'permalink' => '#', 'date' => '27/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3062,
                        'title' => __('Công nghệ màn hình LED tương tác sàn (Interactive LED Floor) trong quảng cáo', 'ledmofan'),
                        'excerpt' => __('Màn hình LED sàn chịu lực cao tích hợp cảm biến chuyển động mang lại trải nghiệm trò chơi, sự kiện độc đáo và sống động cho người dùng.', 'ledmofan'),
                        'permalink' => '#', 'date' => '21/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1492619375914-88005aa9e8fb?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3063,
                        'title' => __('So sánh chip LED SMD và chip LED GOB: Đâu là giải pháp tối ưu cho ngoài trời?', 'ledmofan'),
                        'excerpt' => __('Phân tích chuyên sâu về tính chống nước, chống va đập vật lý và hiệu suất phát quang của hai dòng đóng gói chip LED phổ biến nhất hiện nay.', 'ledmofan'),
                        'permalink' => '#', 'date' => '14/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ],
                    [
                        'id' => 3064,
                        'title' => __('Màn hình LED cong (Curved LED screen): Giải pháp thẩm mỹ đỉnh cao cho góc tòa nhà', 'ledmofan'),
                        'excerpt' => __('Cách ghép nối các cabinet LED uốn cong linh hoạt tạo góc bo tròn 90 độ mượt mà, tạo góc nhìn 3D ấn tượng không vết ghép nối.', 'ledmofan'),
                        'permalink' => '#', 'date' => '07/05/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1527689368864-3a821dbccc34?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3065,
                        'title' => __('Tìm hiểu về công nghệ hiển thị HDR trên hệ thống module LED cao cấp', 'ledmofan'),
                        'excerpt' => __('Lợi ích từ việc tăng dải tương phản động rộng (HDR) giúp các mảng màu đen sâu thẳm, màu sáng rực rỡ, chân thực tuyệt đối.', 'ledmofan'),
                        'permalink' => '#', 'date' => '29/04/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3066,
                        'title' => __('Quy trình thiết kế hệ thống khung giàn thép lực treo màn hình LED tải trọng nặng', 'ledmofan'),
                        'excerpt' => __('Tính toán hệ số an toàn lực kéo, tải trọng tĩnh và động khi treo hệ thống cabin LED nhôm đúc nặng hàng tấn lên trần hội trường.', 'ledmofan'),
                        'permalink' => '#', 'date' => '22/04/2026', 'author' => 'Khánh Toàn', 'category' => __('Blog màn hình LED', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ]
                ],
                'tech' => [
                    [
                        'id' => 307,
                        'title' => __('Hướng dẫn cấu hình card nhận NovaStar MRV300 chi tiết từ A-Z', 'ledmofan'),
                        'excerpt' => __('Từng bước hướng dẫn đấu nối cáp tín hiệu mạng Cat6, thiết lập sơ đồ kết nối (Screen Connection) và nạp file cấu hình .rcfgx qua NovaLCT.', 'ledmofan'),
                        'permalink' => '#', 'date' => '05/06/2026', 'author' => 'Kỹ thuật LED Mofan', 'category' => __('Hướng dẫn kỹ thuật', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '8 phút đọc'
                    ],
                    [
                        'id' => 308,
                        'title' => __('Cách khắc phục lỗi màn hình LED bị nháy hình hoặc sọc ngang đỏ', 'ledmofan'),
                        'excerpt' => __('Chẩn đoán nguyên nhân nhanh chóng: từ lỏng cáp dẹt 16-pin, hỏng IC điều khiển cho đến sự cố sụt áp nguồn 5V tổ ong.', 'ledmofan'),
                        'permalink' => '#', 'date' => '30/05/2026', 'author' => 'Kỹ thuật LED Mofan', 'category' => __('Hướng dẫn kỹ thuật', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3081,
                        'title' => __('Tính toán phụ tải nguồn điện và thiết kế tủ điện điều khiển màn hình LED', 'ledmofan'),
                        'excerpt' => __('Công thức tính toán dòng khởi động, chọn Aptomat (MCB), khởi động từ và thiết bị bảo vệ quá áp chống sét cho màn hình công suất lớn.', 'ledmofan'),
                        'permalink' => '#', 'date' => '25/05/2026', 'author' => 'Kỹ thuật LED Mofan', 'category' => __('Hướng dẫn kỹ thuật', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1470229722913-7c090bf8c04c?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ],
                    [
                        'id' => 3082,
                        'title' => __('Hướng dẫn bảo dưỡng định kỳ và vệ sinh tấm Module LED bằng máy xịt cồn chuyên dụng', 'ledmofan'),
                        'excerpt' => __('Bảo dưỡng an toàn: cách khử tĩnh điện, xịt rửa bụi bẩn bám trên linh kiện và làm khô bo mạch tránh cháy chập chéo.', 'ledmofan'),
                        'permalink' => '#', 'date' => '19/05/2026', 'author' => 'Kỹ thuật LED Mofan', 'category' => __('Hướng dẫn kỹ thuật', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3083,
                        'title' => __('Hướng dẫn cấu hình thiết bị xử lý hình ảnh (Video Processor) LVP615 chuyên hội trường', 'ledmofan'),
                        'excerpt' => __('Cách chuyển đổi các cổng tín hiệu đầu vào HDMI, DVI, VGA, cấu hình tỉ lệ scaling hình ảnh không bị méo tỉ lệ màn hình.', 'ledmofan'),
                        'permalink' => '#', 'date' => '10/05/2026', 'author' => 'Kỹ thuật LED Mofan', 'category' => __('Hướng dẫn kỹ thuật', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '7 phút đọc'
                    ],
                    [
                        'id' => 3084,
                        'title' => __('Cách khắc phục hiện tượng mất đồng bộ hình ảnh giữa các card nhận NovaStar', 'ledmofan'),
                        'excerpt' => __('Phương pháp thiết lập tần số quét dọc (Vertical Sync) và khóa đồng bộ pha tần số giúp các module LED sáng đều tăm tắp.', 'ledmofan'),
                        'permalink' => '#', 'date' => '03/05/2026', 'author' => 'Kỹ thuật LED Mofan', 'category' => __('Hướng dẫn kỹ thuật', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3085,
                        'title' => __('Các thông số quan trọng cần lưu ý khi setup cấu hình phần mềm điều khiển LedStudio', 'ledmofan'),
                        'excerpt' => __('Hướng dẫn điều chỉnh độ xám (Gray Scale), thiết lập tần số quét dòng (Scan Rate) để quay phim qua điện thoại không bị sọc nhiễu.', 'ledmofan'),
                        'permalink' => '#', 'date' => '24/04/2026', 'author' => 'Kỹ thuật LED Mofan', 'category' => __('Hướng dẫn kỹ thuật', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ]
                ],
                'events' => [
                    [
                        'id' => 309,
                        'title' => __('LED Mofan ra mắt dòng sản phẩm LED dán kính siêu mỏng tại Triển lãm Vietbuild 2026', 'ledmofan'),
                        'excerpt' => __('Sự kiện thu hút hàng trăm chủ đầu tư showroom, nhà hàng tiệc cưới quan tâm đến giải pháp màn hình trong suốt thẩm mỹ cao.', 'ledmofan'),
                        'permalink' => '#', 'date' => '02/06/2026', 'author' => 'Sự kiện LED Mofan', 'category' => __('Sự kiện LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '3 phút đọc'
                    ],
                    [
                        'id' => 3091,
                        'title' => __('Hội thảo đào tạo kỹ thuật cân chỉnh màu màn hình LED cùng chuyên gia NovaStar', 'ledmofan'),
                        'excerpt' => __('Chương trình nâng cao tay nghề cho đội ngũ kỹ sư LED Mofan, cập nhật phần mềm hiệu chỉnh điểm ảnh thế hệ mới nhất.', 'ledmofan'),
                        'permalink' => '#', 'date' => '26/05/2026', 'author' => 'Sự kiện LED Mofan', 'category' => __('Sự kiện LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3092,
                        'title' => __('LED Mofan đồng hành tài trợ hệ thống hiển thị sân khấu tại Giải thể thao Sinh viên toàn quốc', 'ledmofan'),
                        'excerpt' => __('Đồng hành cùng giới trẻ, LED Mofan tài trợ 100m² màn hình LED P3.91 ngoài trời siêu sáng phục vụ lễ khai mạc hoành tráng.', 'ledmofan'),
                        'permalink' => '#', 'date' => '18/05/2026', 'author' => 'Sự kiện LED Mofan', 'category' => __('Sự kiện LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3093,
                        'title' => __('LED Mofan tổ chức chương trình dã ngoại thường niên thắt chặt tình đoàn kết', 'ledmofan'),
                        'excerpt' => __('Hoạt động thường niên xây dựng văn hóa doanh nghiệp lành mạnh, năng động, mang lại động lực bứt phá kế hoạch kinh doanh 2026.', 'ledmofan'),
                        'permalink' => '#', 'date' => '11/05/2026', 'author' => 'Sự kiện LED Mofan', 'category' => __('Sự kiện LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '3 phút đọc'
                    ],
                    [
                        'id' => 3094,
                        'title' => __('Ký kết thỏa thuận hợp tác nghiên cứu và chuyển giao công nghệ cùng ĐH Bách Khoa', 'ledmofan'),
                        'excerpt' => __('Lễ ký kết mở ra cơ hội nghiên cứu phát triển các giải pháp phần mềm quản lý và giám sát lỗi bóng LED tự động thông minh.', 'ledmofan'),
                        'permalink' => '#', 'date' => '04/05/2026', 'author' => 'Sự kiện LED Mofan', 'category' => __('Sự kiện LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3095,
                        'title' => __('LED Mofan chính thức cán mốc dự án lắp đặt thứ 500 thành công trên toàn quốc', 'ledmofan'),
                        'excerpt' => __('Cột mốc đáng tự hào đánh dấu sự tin tưởng tuyệt đối của hàng trăm cơ quan nhà nước, doanh nghiệp lớn dành cho LED Mofan.', 'ledmofan'),
                        'permalink' => '#', 'date' => '27/04/2026', 'author' => 'Sự kiện LED Mofan', 'category' => __('Sự kiện LED Mofan', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1529070538774-1843cb3265df?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ]
                ],
                'news' => [
                    [
                        'id' => 310,
                        'title' => __('Chia sẻ kinh nghiệm vàng để tính khoảng cách nhìn tối ưu của màn hình LED hội trường', 'ledmofan'),
                        'excerpt' => __('Công thức đơn giản và chính xác dựa trên pixel pitch: Khoảng cách tối thiểu = Pixel Pitch x 1000 (mm) giúp tránh mỏi mắt người họp.', 'ledmofan'),
                        'permalink' => '#', 'date' => '06/06/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3101,
                        'title' => __('Lựa chọn bóng LED SMD hay bóng LED COB cho phòng điều khiển giám sát 24/7?', 'ledmofan'),
                        'excerpt' => __('Phân tích chuyên sâu từ các chuyên gia LED Mofan giúp doanh nghiệp tối ưu chi phí đầu tư ban đầu và giảm thiểu tối đa tỷ lệ bóng hỏng.', 'ledmofan'),
                        'permalink' => '#', 'date' => '02/06/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ],
                    [
                        'id' => 3102,
                        'title' => __('Kinh nghiệm thực tế lắp đặt màn hình LED ngoài trời chống chói dưới ánh nắng gắt', 'ledmofan'),
                        'excerpt' => __('Các biện pháp kỹ thuật thiết yếu: Chọn bóng LED độ sáng trên 5500 nits, dán kính lọc sắc và tích hợp cảm biến ánh sáng tự động.', 'ledmofan'),
                        'permalink' => '#', 'date' => '28/05/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3103,
                        'title' => __('Bảo quản màn hình LED hội trường vào mùa nồm ẩm tránh chập bo mạch điều khiển', 'ledmofan'),
                        'excerpt' => __('Bật màn hình LED chạy test sấy khô ít nhất 30 phút mỗi ngày và duy trì độ ẩm phòng họp dưới 60% bằng máy hút ẩm chuyên dụng.', 'ledmofan'),
                        'permalink' => '#', 'date' => '20/05/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3104,
                        'title' => __('Chia sẻ kinh nghiệm chọn mua màn hình LED cũ: Làm sao để không bị lừa?', 'ledmofan'),
                        'excerpt' => __('Các bước kiểm tra số giờ hoạt động trong card nhận, độ suy hao ánh sáng của bóng và nguồn cấp điện cũ tránh tiền mất tật mang.', 'ledmofan'),
                        'permalink' => '#', 'date' => '13/05/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3105,
                        'title' => __('Doanh nghiệp nên thuê hay mua đứt màn hình LED cho các chiến dịch sự kiện ngắn ngày?', 'ledmofan'),
                        'excerpt' => __('Bài toán chi phí khấu hao thiết bị chi tiết giúp bộ phận Marketing đưa ra quyết định thông thái và tiết kiệm ngân sách nhất.', 'ledmofan'),
                        'permalink' => '#', 'date' => '05/05/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3106,
                        'title' => __('Kinh nghiệm thương lượng giá lắp đặt và tối ưu hồ sơ thầu màn hình LED dự án lớn', 'ledmofan'),
                        'excerpt' => __('Bí quyết chuẩn bị hồ sơ năng lực thi công, các chứng chỉ chất lượng CO/CQ chính hãng và cam kết bảo hành thuyết phục chủ đầu tư.', 'ledmofan'),
                        'permalink' => '#', 'date' => '28/04/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3107,
                        'title' => __('Xu hướng tích hợp âm thanh hội thảo thông minh và màn hình ghép trong năm 2026', 'ledmofan'),
                        'excerpt' => __('Tìm hiểu giải pháp phòng họp không giấy tờ hiện đại, tương thích hoàn hảo các nền tảng họp trực tuyến Zoom, Microsoft Teams.', 'ledmofan'),
                        'permalink' => '#', 'date' => '21/04/2026', 'author' => 'Ban chuyên gia', 'category' => __('Chia sẻ kinh nghiệm', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ]
                ],
                'jobs' => [
                    [
                        'id' => 311,
                        'title' => __('Tuyển dụng Kỹ sư lắp đặt màn hình LED & Âm thanh ánh sáng làm việc tại HN & HCM', 'ledmofan'),
                        'excerpt' => __('LED Mofan tuyển dụng 5 vị trí kỹ sư hiện trường, lắp đặt cấu hình card NovaStar, vận hành âm thanh sự kiện hội trường lớn.', 'ledmofan'),
                        'permalink' => '#', 'date' => '06/06/2026', 'author' => 'Phòng Nhân Sự', 'category' => __('Tuyển dụng', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3111,
                        'title' => __('Tuyển dụng Nhân viên Kinh doanh giải pháp AV Pro - Thu nhập up to 30 triệu đồng', 'ledmofan'),
                        'excerpt' => __('Tìm kiếm chiến binh mở rộng thị trường màn hình ghép LCD, màn hình quảng cáo, âm thanh hội nghị cơ quan doanh nghiệp.', 'ledmofan'),
                        'permalink' => '#', 'date' => '01/06/2026', 'author' => 'Phòng Nhân Sự', 'category' => __('Tuyển dụng', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '3 phút đọc'
                    ],
                    [
                        'id' => 3112,
                        'title' => __('Tuyển dụng Nhân viên Kỹ thuật sửa chữa phần cứng điện tử bo mạch LED', 'ledmofan'),
                        'excerpt' => __('Tuyển kỹ thuật viên có khả năng hàn chip LED, sửa bo mạch nguồn, card nhận NovaStar làm việc tại trung tâm bảo hành HN.', 'ledmofan'),
                        'permalink' => '#', 'date' => '25/05/2026', 'author' => 'Phòng Nhân Sự', 'category' => __('Tuyển dụng', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3113,
                        'title' => __('Tuyển dụng Chuyên viên Content Marketing mảng công nghệ LED & AV Pro', 'ledmofan'),
                        'excerpt' => __('Chịu trách nhiệm biên tập các cẩm nang hướng dẫn kỹ thuật, viết bài chia sẻ kinh nghiệm lắp đặt màn hình LED trên LED Mofan Journal.', 'ledmofan'),
                        'permalink' => '#', 'date' => '18/05/2026', 'author' => 'Phòng Nhân Sự', 'category' => __('Tuyển dụng', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1432821596592-e2c18b78144f?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '3 phút đọc'
                    ],
                    [
                        'id' => 3114,
                        'title' => __('Tuyển dụng Thực tập sinh Kỹ thuật Điện - Điện tử (Có hỗ trợ phụ cấp và đào tạo)', 'ledmofan'),
                        'excerpt' => __('Chương trình đào tạo thực tế 3 tháng cấu hình phần mềm NovaLCT, đấu nối cáp tín hiệu mạng và bảo trì tấm module LED.', 'ledmofan'),
                        'permalink' => '#', 'date' => '10/05/2026', 'author' => 'Phòng Nhân Sự', 'category' => __('Tuyển dụng', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '3 phút đọc'
                    ]
                ],
                'projects' => [
                    [
                        'id' => 3201,
                        'title' => __('Lắp đặt màn hình LED P3 trong nhà tại Phố Xanh Building', 'ledmofan'),
                        'excerpt' => __('Thi công lắp đặt màn hình LED P3 trong nhà độ sắc nét cao phục vụ hội thảo và trình chiếu nội dung truyền thông.', 'ledmofan'),
                        'permalink' => '#', 'date' => '15/06/2026', 'author' => 'Đội kỹ thuật', 'category' => __('Dự án', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '4 phút đọc'
                    ],
                    [
                        'id' => 3202,
                        'title' => __('Lắp đặt màn hình LED P1.5 tại CT Cổ Phần Đầu Tư FORTUNE', 'ledmofan'),
                        'excerpt' => __('Giải pháp hiển thị cực nét với pixel pitch siêu nhỏ P1.5, phục vụ họp trực tuyến và trưng bày sản phẩm.', 'ledmofan'),
                        'permalink' => '#', 'date' => '10/06/2026', 'author' => 'Đội kỹ thuật', 'category' => __('Dự án', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3203,
                        'title' => __('Lắp đặt màn hình LED P3.91 ngoài trời tại Trường THPT FPT Tây Hà Nội', 'ledmofan'),
                        'excerpt' => __('Màn hình LED ngoài trời chịu nước bụi IP65, độ sáng >5500 nits, phục vụ hoạt động chào cờ và thể thao.', 'ledmofan'),
                        'permalink' => '#', 'date' => '05/06/2026', 'author' => 'Đội kỹ thuật', 'category' => __('Dự án', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '5 phút đọc'
                    ],
                    [
                        'id' => 3204,
                        'title' => __('Hệ thống âm thanh hội trường tại Trung tâm Hội nghị Quốc gia', 'ledmofan'),
                        'excerpt' => __('Đường bộ toàn diện hệ thống âm thanh loa Array phối hợp với đèn Moving Head, đèn Par LED cao cấp.', 'ledmofan'),
                        'permalink' => '#', 'date' => '01/06/2026', 'author' => 'Đội kỹ thuật', 'category' => __('Dự án', 'ledmofan'),
                        'thumbnail' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?q=80&w=800&auto=format&fit=crop',
                        'reading_time' => '6 phút đọc'
                    ]
                ]
            ];

        $sections = [];
        foreach ($categories_slugs as $key => $slug) {
            $real_posts = $this->get_posts_by_category($slug, 6);
            if (!empty($real_posts)) {
                $sections[$key] = $real_posts;
            } else {
                $sections[$key] = $mock_sections[$key] ?? [];
            }
        }

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/blog'), [
            'page'             => $page_data,
            'sections'         => $sections,
            'categories_slugs' => $categories_slugs,
            'header_type'      => 'default',
            'footer_type'      => 'default'
        ]);
    }

    /**
     * Projects List Page Template handler
     */
    public function projects() {
        $page_data = $this->get_current_page_data(__('Dự án tiêu biểu LED Mofan', 'ledmofan'));

        $projects_cat_slug = get_theme_mod('ledmofan_projects_cat_slug', 'du-an') ?: 'du-an';

        // Query standard WP posts belonging to project category or custom query
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => -1, // get all projects
            'category_name'  => $projects_cat_slug,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC'
        ];

        $query = new \WP_Query($args);
        
        // If category doesn't exist, search generally or fall back
        if (!$query->have_posts()) {
            $args['category_name'] = 'projects';
            $query = new \WP_Query($args);
        }

        $projects = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $categories = get_the_category();
                $cat_name = !empty($categories) ? $categories[0]->name : __('Dự án', 'ledmofan');
                
                $tech_specs = get_post_meta(get_the_ID(), '_project_tech_specs', true);
                if (empty($tech_specs)) {
                    $tech_specs = 'LED P3.0 | 4K UHD';
                }

                $projects[] = [
                    'id'         => get_the_ID(),
                    'title'      => get_the_title(),
                    'category'   => $cat_name,
                    'excerpt'    => get_the_excerpt(),
                    'permalink'  => get_permalink(),
                    'thumbnail'  => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
                    'tech_specs' => $tech_specs,
                    'year'       => get_the_date('Y'),
                    'client'     => get_post_meta(get_the_ID(), '_project_client', true) ?: __('Chủ đầu tư LED Mofan', 'ledmofan')
                ];
            }
            wp_reset_postdata();
        }

        // If no projects exist in the database, fall back to the premium mock projects list
        if (empty($projects)) {
            $projects = [
                [
                    'id'         => 201,
                    'title'      => __('Lắp đặt màn hình LED P3 trong nhà tại Phố Xanh Building', 'ledmofan'),
                    'category'   => __('Dự án trong nhà', 'ledmofan'),
                    'excerpt'    => __('Thi công lắp đặt màn hình LED P3 trong nhà độ sắc nét cao phục vụ hội thảo và trình chiếu nội dung truyền thông cho Phố Xanh Building.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'LED P3.0 | 1800Hz | 35m²',
                    'year'       => '2026',
                    'client'     => 'Phố Xanh Building'
                ],
                [
                    'id'         => 202,
                    'title'      => __('Lắp đặt màn hình LED P1.5 trong nhà tại CT Cổ Phần Đầu Tư FORTUNE', 'ledmofan'),
                    'category'   => __('Dự án trong nhà', 'ledmofan'),
                    'excerpt'    => __('Giải pháp hiển thị cực nét với pixel pitch siêu nhỏ P1.5, phục vụ họp trực tuyến và trưng bày sản phẩm sang trọng tại văn phòng Fortune.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'LED P1.53 | COB | 18m²',
                    'year'       => '2026',
                    'client'     => 'CT Cổ Phần Đầu Tư FORTUNE'
                ],
                [
                    'id'         => 203,
                    'title'      => __('Lắp đặt màn hình LED P3.91 cho Trường THPT FPT Tây Hà Nội', 'ledmofan'),
                    'category'   => __('Dự án ngoài trời', 'ledmofan'),
                    'excerpt'    => __('Màn hình LED ngoài trời chịu nước bụi IP65, độ sáng >5500 nits, phục vụ các hoạt động chào cờ, thể thao ngoài trời của nhà trường.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'LED P3.91 Outdoor | IP65 | 50m²',
                    'year'       => '2026',
                    'client'     => 'Trường THPT FPT Tây Hà Nội'
                ],
                [
                    'id'         => 204,
                    'title'      => __('Lắp đặt màn hình LED P3 trong nhà tại thôn Ngọc – Hưng Yên', 'ledmofan'),
                    'category'   => __('Dự án trong nhà', 'ledmofan'),
                    'excerpt'    => __('Lắp đặt màn hình LED P3 phục vụ các sự kiện, đại hội chính trị xã hội và văn nghệ quần chúng tại Nhà văn hóa thôn Ngọc.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'LED P3.0 | 3840Hz | 24m²',
                    'year'       => '2026',
                    'client'     => 'Nhà văn hóa thôn Ngọc – Hưng Yên'
                ],
                [
                    'id'         => 205,
                    'title'      => __('Lắp đặt màn hình LED P2 trong nhà tại Học Viện Kỹ Thuật Mật Mã', 'ledmofan'),
                    'category'   => __('Dự án trong nhà', 'ledmofan'),
                    'excerpt'    => __('Hệ thống màn hình LED phòng họp trực tuyến độ nét cao, tương thích trực tiếp các thiết bị truyền hình hội nghị chuyên dụng.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'LED P2.0 | High Refresh | 15m²',
                    'year'       => '2026',
                    'client'     => 'Học Viện Kỹ Thuật Mật Mã'
                ],
                [
                    'id'         => 206,
                    'title'      => __('Lắp đặt màn hình LED P2 trong nhà tại Công Ty TNHH MTV Cao Su 75', 'ledmofan'),
                    'category'   => __('Dự án trong nhà', 'ledmofan'),
                    'excerpt'    => __('Trang bị màn hình LED P2 cho hội trường lớn phục vụ hội nghị tổng kết, giao ban định kỳ của ban lãnh đạo và đối tác.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1492619375914-88005aa9e8fb?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'LED P2.0 | Ultra Flat | 28m²',
                    'year'       => '2026',
                    'client'     => 'Công Ty TNHH MTV Cao Su 75'
                ],
                [
                    'id'         => 207,
                    'title'      => __('Hệ thống âm thanh hội trường & Ánh sáng sân khấu tại Trung tâm Hội nghị Quốc gia', 'ledmofan'),
                    'category'   => __('Âm thanh & Ánh sáng', 'ledmofan'),
                    'excerpt'    => __('Đồng bộ toàn diện hệ thống âm thanh loa Array từ các hãng danh tiếng châu Âu phối hợp với đèn Moving Head, đèn Par LED cao cấp.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'Loa Array | Mixer Midas | 24 Cặp',
                    'year'       => '2025',
                    'client'     => 'Trung tâm Hội nghị Quốc gia'
                ],
                [
                    'id'         => 208,
                    'title'      => __('Lắp đặt màn hình ghép LCD 3x2 tại Tổng Cục Kỹ Thuật – Bộ Quốc Phòng', 'ledmofan'),
                    'category'   => __('Màn hình Ghép', 'ledmofan'),
                    'excerpt'    => __('Hệ thống màn hình ghép Video Wall LG viền ghép siêu mỏng 0.88mm hoạt động 24/7 phục vụ giám sát và chỉ huy tác chiến.', 'ledmofan'),
                    'permalink'  => '#',
                    'thumbnail'  => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=800&auto=format&fit=crop',
                    'tech_specs' => 'LCD 55" | Bezel 0.88mm | 3x2 Matrix',
                    'year'       => '2025',
                    'client'     => 'Tổng Cục Kỹ Thuật – Bộ Quốc Phòng'
                ]
            ];
        }

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/projects'), [
            'page'        => $page_data,
            'projects'    => $projects,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    public function buildingLed() {
        $page_data = $this->get_current_page_data(__('LED trang trí tòa nhà LED Mofan', 'ledmofan'));

        // Query actual products
        $products = [];
        if (class_exists('LedMofan\Theme\Models\LedScreenModel')) {
            $products = \LedMofan\Theme\Models\LedScreenModel::get_products(8);
        }

        // Fetch custom building LED projects uploaded via admin metabox
        $projects = [];
        if ($page_data['id'] > 0) {
            $custom_projects_json = get_post_meta($page_data['id'], '_building_led_projects', true);
            if (!empty($custom_projects_json)) {
                $projects = json_decode($custom_projects_json, true);
            }
        }

        // If no custom projects are configured, fallback to default mock projects (diverse ratios for Masonry)
        if (empty($projects) || !is_array($projects)) {
            $projects = [
                [
                    'title'      => __('Chiếu sáng mỹ thuật tòa nhà Geleximco Building Láng Hạ', 'ledmofan'),
                    'client'     => __('Tập đoàn Geleximco', 'ledmofan'),
                    'tech_specs' => 'LED Linear RGB | DMX512',
                    'year'       => '2026',
                    'image'      => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=800&auto=format&fit=crop',
                ],
                [
                    'title'      => __('Thi công màn hình LED lưới ngoài trời tại Vietcombank Tower TP.HCM', 'ledmofan'),
                    'client'     => __('Vietcombank', 'ledmofan'),
                    'tech_specs' => 'LED Mesh P16-32 | 8000 nits',
                    'year'       => '2026',
                    'image'      => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop',
                ],
                [
                    'title'      => __('Hệ thống LED viền chạy hiệu ứng tòa nhà VPBank Tower Hà Nội', 'ledmofan'),
                    'client'     => __('VPBank', 'ledmofan'),
                    'tech_specs' => 'LED Linear DMX | IP68',
                    'year'       => '2026',
                    'image'      => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=800&auto=format&fit=crop',
                ],
                [
                    'title'      => __('LED trang trí kiến trúc mặt dựng tòa nhà Discovery Complex', 'ledmofan'),
                    'client'     => __('Kinh Đô TCI Group', 'ledmofan'),
                    'tech_specs' => 'LED Pixel Dot 50mm | RGB',
                    'year'       => '2025',
                    'image'      => 'https://images.unsplash.com/photo-1507608869274-d3177c8bb4c7?q=80&w=800&auto=format&fit=crop',
                ],
                [
                    'title'      => __('Lắp đặt LED chiếu rọi mặt dựng Landmark 81', 'ledmofan'),
                    'client'     => __('Vingroup', 'ledmofan'),
                    'tech_specs' => 'LED Wall Washer 48W | RGBW',
                    'year'       => '2026',
                    'image'      => 'https://images.unsplash.com/photo-1565814636199-ae8133055c1c?q=80&w=800&auto=format&fit=crop',
                ]
            ];
        }

        $this->render($this->resolveLayoutView($page_data['id'], 'pages/building-led'), [
            'page'        => $page_data,
            'products'    => $products,
            'projects'    => $projects,
            'header_type' => 'default',
            'footer_type' => 'default'
        ]);
    }

    /**
     * Private helper to fetch active page content or return fallback
     */
    private function get_current_page_data($fallback_title) {
        $page_data = [];
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                $page_data = [
                    'id'        => get_the_ID(),
                    'title'     => get_the_title(),
                    'content'   => get_the_content(),
                    'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'full') ?: ''
                ];
            }
        } else {
            $page_data = [
                'id'        => 0,
                'title'     => $fallback_title,
                'content'   => __('Nội dung đang được soạn thảo...', 'ledmofan'),
                'thumbnail' => ''
            ];
        }
        return $page_data;
    }
}
