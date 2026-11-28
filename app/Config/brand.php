<?php
/**
 * LEDMofan brand facts — single source of truth for every template.
 *
 * Source: https://ledmofan.com (read 2026-11-29). Only facts stated on the
 * official site are recorded here. Items marked "confirm" conflict between
 * pages of the official site and should be confirmed by LEDMofan.
 */

defined('ABSPATH') || exit;

$img = get_template_directory_uri() . '/assets/images/real/';

return [
    'name'        => 'LEDMofan',
    'legal_name'  => 'Công ty Cổ phần Công nghệ Mofan Việt Nam',
    'tagline'     => 'Tầm Nhìn Vượt Giới Hạn, Hiển Thị Đỉnh Cao',
    'founded'     => 2019,
    'description' => 'Công ty cổ phần công nghệ Mofan Việt Nam chuyên cung cấp, thi công lắp đặt các giải pháp màn hình LED, màn hình ghép LCD với công nghệ hiển thị đỉnh cao và nghệ thuật thị giác.',
    'tax_id'      => '0315989267',
    'tax_issuer'  => 'Sở KHĐT TP. Hồ Chí Minh',

    'hotline'     => '0931 056 111',
    'hotline_tel' => 'tel:0931056111',
    'email'       => 'kinhdoanh@ledmofan.com',
    'zalo'        => 'https://zalo.me/0931056111',
    'facebook'    => 'https://www.facebook.com/ledmofan',
    'map'         => 'https://g.page/ledmofan?gm',
    'moit'        => 'http://online.gov.vn/Home/WebDetails/69188',

    // confirm: the site footer shows "257/20/5 Bình Thành, Phường Bình Tân"
    'offices' => [
        ['label' => 'Trụ sở chính TP. Hồ Chí Minh', 'address' => '257/77 Bình Thành, Phường Bình Hưng Hoà B, Quận Bình Tân, TP. Hồ Chí Minh'],
        ['label' => 'Văn phòng Hà Nội', 'address' => 'Số 126 Hoàng Quốc Việt, Cầu Giấy, Hà Nội'],
    ],

    // Official site: "Bảo hành uy tín ... lên đến 36 tháng" (project pages say 12–24 — confirm)
    'promises' => [
        ['icon' => 'ph-seal-check',   'title' => 'Chính hãng CO/CQ',      'text' => 'Linh kiện chính hãng 100%, đủ CO/CQ chứng minh nguồn gốc.'],
        ['icon' => 'ph-shield-check', 'title' => 'Bảo hành đến 36 tháng', 'text' => 'Chính sách bảo hành dài hạn, xử lý tận nơi.'],
        ['icon' => 'ph-headset',      'title' => 'Hỗ trợ 24/7',           'text' => 'Đường dây nóng kỹ thuật luôn sẵn sàng.'],
        ['icon' => 'ph-map-trifold',  'title' => 'Khảo sát miễn phí',     'text' => 'Kỹ sư khảo sát và tư vấn tận nơi.'],
    ],

    // "Vì sao nên chọn LEDMofan?" — homepage of the official site
    'reasons' => [
        ['icon' => 'ph-heart',          'title' => 'Sự hài lòng của khách hàng', 'text' => 'Sự hài lòng của bạn không phải là đích đến, mà là la bàn dẫn lối.'],
        ['icon' => 'ph-seal-check',     'title' => 'Sản phẩm chính hãng',        'text' => 'Linh kiện chính hãng 100%, có đầy đủ CO/CQ.'],
        ['icon' => 'ph-tag',            'title' => 'Giá cả cạnh tranh',          'text' => 'Nhập khẩu và phân phối trực tiếp, không qua trung gian.'],
        ['icon' => 'ph-shield-check',   'title' => 'Bảo hành uy tín',            'text' => 'Bảo hành lên đến 36 tháng, hỗ trợ khách hàng 24/7.'],
        ['icon' => 'ph-hard-hat',       'title' => 'Kỹ sư giàu kinh nghiệm',     'text' => 'Đội ngũ kỹ sư dự án đồng hành từ khảo sát đến bàn giao.'],
    ],

    // "Quy trình cung cấp dịch vụ tại LEDMofan"
    'process' => [
        ['title' => 'Tiếp nhận thông tin', 'text' => 'Lắng nghe nhu cầu và không gian lắp đặt.'],
        ['title' => 'Khảo sát và tư vấn',  'text' => 'Kỹ sư khảo sát thực tế, đề xuất cấu hình.'],
        ['title' => 'Ký hợp đồng',         'text' => 'Báo giá minh bạch, thống nhất tiến độ.'],
        ['title' => 'Thi công & lắp đặt',  'text' => 'Đội kỹ thuật thi công trọn gói.'],
        ['title' => 'Hoàn thiện & bàn giao', 'text' => 'Nghiệm thu, hướng dẫn vận hành, bảo hành.'],
    ],

    // "Tuyên ngôn về chất lượng" — about page
    'values' => [
        ['title' => 'Tâm phục vụ', 'text' => 'Sự hài lòng của bạn không phải là đích đến, mà là la bàn dẫn lối.'],
        ['title' => 'Minh bạch',   'text' => 'Sử dụng linh kiện chính hãng 100%, có đầy đủ CO/CQ chứng minh nguồn gốc.'],
        ['title' => 'Giá trị thực', 'text' => 'Nhập khẩu và phân phối trực tiếp, mang đến mức giá tốt nhất cho khách hàng.'],
    ],

    'mission' => 'Sứ mệnh của chúng tôi là xóa nhòa ranh giới giữa thực tại và kỹ thuật số.',
    'story'   => [
        'Ánh sáng và màu sắc không chỉ để nhìn ngắm, mà là chất xúc tác mạnh mẽ nhất để chạm đến cảm xúc con người.',
        'LEDMofan không chỉ cung cấp thiết bị — chúng tôi thiết kế một hệ sinh thái trải nghiệm toàn diện: màn hình, âm thanh và ánh sáng.',
        'Từ những dự án đầu tiên năm 2019, LEDMofan đã trở thành tổng thầu công nghệ hiển thị, thắp sáng hàng ngàn không gian trên toàn quốc.',
    ],

    // Ecosystem of solutions (about page)
    'ecosystem' => [
        ['icon' => 'ph-monitor',     'title' => 'Màn hình LED',       'text' => 'Trong nhà, ngoài trời, từ P0.9 đến P10.'],
        ['icon' => 'ph-squares-four', 'title' => 'Màn hình ghép',     'text' => 'Màn hình ghép LCD viền siêu mỏng.'],
        ['icon' => 'ph-speaker-hifi', 'title' => 'Âm thanh chuyên nghiệp', 'text' => 'TD Classic, DBacoustic.'],
        ['icon' => 'ph-lightbulb',   'title' => 'Ánh sáng nghệ thuật', 'text' => 'Đèn sân khấu, moving head, laser.'],
    ],

    // Real projects (official site, "Dự án đã thi công"). Specs read from the project photos/pages.
    'projects' => [
        ['title' => 'Trường Đại học FPT Quy Nhơn',            'place' => 'Quy Nhơn',   'spec' => 'P3 trong nhà',  'size' => '3456 × 2112 mm', 'image' => $img . 'du-an-fpt-quy-nhon.webp',  'slug' => 'man-hinh-led-p3-trong-nha-tai-dai-hoc-fpt-quy-nhon'],
        ['title' => 'Công ty Cổ phần Đạm Phú Mỹ',              'place' => 'Phú Mỹ',     'spec' => 'P3 ngoài trời', 'size' => '8320 × 800 mm',  'image' => $img . 'du-an-dam-phu-my.webp',    'slug' => 'man-hinh-led-p3-ngoai-troi-tai-cong-ty-co-phan-dam-phu-my'],
        ['title' => 'Công ty Thực phẩm Bùi Văn Ngọ',           'place' => 'TP. Hồ Chí Minh', 'spec' => 'P2.5 trong nhà', 'size' => '5120 × 2880 mm', 'image' => $img . 'du-an-bui-van-ngo.webp', 'slug' => 'thi-cong-man-hinh-led-p2-5-trong-nha-tai-cong-ty-bui-van-ngo'],
        ['title' => 'Trường FPT Polytechnic Đắk Lắk',          'place' => 'Đắk Lắk',    'spec' => 'P2.5 trong nhà', 'size' => '4480 × 2560 mm', 'image' => $img . 'du-an-fpt-dak-lak.webp', 'slug' => 'thi-cong-man-hinh-led-p2-5-trong-nha-tai-truong-fpt-polytechnic-dak-lak'],
        ['title' => 'Trường FPT Sóc Trăng',                    'place' => 'Sóc Trăng',  'spec' => 'P3 trong nhà',  'size' => '6336 × 2880 mm', 'image' => $img . 'du-an-fpt-soc-trang.webp', 'slug' => 'thi-cong-man-hinh-led-p3-trong-nha-tai-truong-fpt-soc-trang'],
        ['title' => 'UBND xã Năm Căn',                         'place' => 'Cà Mau',     'spec' => 'P2 trong nhà',  'size' => '4800 × 2560 mm', 'image' => $img . 'du-an-nam-can.webp',      'slug' => 'man-hinh-led-p2-trong-nha-tai-ubnd-xa-nam-can'],
        ['title' => '1001 Carpets Xuân Diệu',                  'place' => 'Hà Nội',     'spec' => 'P3 ngoài trời', 'size' => '2240 × 1280 mm', 'image' => $img . 'du-an-1001-carpets.webp', 'slug' => 'man-hinh-led-p3-ngoai-troi-tai-1001-carpets-ha-noi'],
        ['title' => 'UBND xã Châu Phú',                        'place' => 'An Giang',   'spec' => 'P2.5 trong nhà', 'size' => '4800 × 3200 mm', 'image' => $img . 'du-an-chau-phu.webp',    'slug' => 'led-p2-5-trong-nha-tai-ubnd-xa-chau-phu-an-giang'],
    ],
    'projects_url_slug' => 'hang-muc-da-thi-cong',

    // Applications (official menu "Ứng dụng") with real installation photos
    'applications' => [
        ['title' => 'Hội trường', 'image' => $img . 'ung-dung-hoi-truong.webp', 'slug' => 'man-hinh-led-hoi-truong'],
        ['title' => 'Phòng họp',  'image' => $img . 'ung-dung-phong-hop.webp',  'slug' => 'man-hinh-led-phong-hop'],
        ['title' => 'Trường học', 'image' => $img . 'ung-dung-truong-hoc.webp', 'slug' => 'man-hinh-led-truong-hoc'],
        ['title' => 'Sân khấu',   'image' => $img . 'ung-dung-san-khau.webp',   'slug' => 'man-hinh-led-san-khau-tiec-cuoi'],
        ['title' => 'Ngoài trời & quảng cáo', 'image' => $img . 'ngoai-troi-p10.webp', 'slug' => 'man-hinh-led-ngoai-troi'],
    ],

    // Product families (official menu)
    'families' => [
        ['title' => 'Màn hình LED trong nhà',  'range' => 'P0.9 – P3', 'image' => $img . 'ung-dung-phong-hop-p09.webp', 'slug' => 'man-hinh-led-trong-nha'],
        ['title' => 'Màn hình LED ngoài trời', 'range' => 'P2.5 – P10', 'image' => $img . 'ngoai-troi-p3.webp',          'slug' => 'man-hinh-led-ngoai-troi'],
    ],
];
