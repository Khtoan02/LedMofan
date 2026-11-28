<?php
/**
 * Pages managed by the theme (Giao diện > Trang LED Mofan).
 *
 * slug     — used only when the page has to be created.
 * aliases  — slugs already used on ledmofan.com; an existing page with one of
 *            these slugs is adopted as-is (its URL is never renamed).
 * template — page template applied on activation.
 */

defined('ABSPATH') || exit;

return [
    'home' => [
        'title'      => 'Trang chủ',
        'slug'       => 'trang-chu',
        'aliases'    => ['home'],
        'template'   => 'default',
        'front_page' => true,
        'note'       => 'Trang chủ tĩnh (giao diện front-page).',
    ],
    'about' => [
        'title'    => 'Giới thiệu',
        'slug'     => 'gioi-thieu',
        'aliases'  => ['gioi-thieu-ledmofan', 've-chung-toi', 'about-us'],
        'template' => 'page-templates/about.php',
    ],
    'services' => [
        'title'    => 'Dịch vụ lắp đặt',
        'slug'     => 'lap-dat-man-hinh-led',
        'aliases'  => ['dich-vu', 'dich-vu-lap-dat'],
        'template' => 'page-templates/services.php',
    ],
    'projects' => [
        'title'    => 'Dự án đã thi công',
        'slug'     => 'du-an',
        'aliases'  => ['du-an-da-thi-cong', 'cong-trinh'],
        'template' => 'page-templates/projects.php',
    ],
    'building_led' => [
        'title'    => 'LED trang trí toà nhà',
        'slug'     => 'led-trang-tri-toa-nha',
        'aliases'  => [],
        'template' => 'page-templates/building-led.php',
    ],
    'blog' => [
        'title'    => 'Tin tức',
        'slug'     => 'tin-tuc',
        'aliases'  => ['tin-tuc-su-kien', 'tin-tuc-va-su-kien', 'blog'],
        'template' => 'page-templates/blog.php',
    ],
    'commitment' => [
        'title'    => 'Cam kết chất lượng dịch vụ',
        'slug'     => 'cam-ket-chat-luong-dich-vu',
        'aliases'  => ['cam-ket-chat-luong', 'cam-ket'],
        'template' => 'page-templates/commitment.php',
    ],
    'careers' => [
        'title'    => 'Tuyển dụng',
        'slug'     => 'tuyen-dung',
        'aliases'  => [],
        'template' => 'page-templates/careers.php',
    ],
    'job_detail' => [
        'title'    => 'Chi tiết tuyển dụng',
        'slug'     => 'chi-tiet-tuyen-dung',
        'aliases'  => [],
        'template' => 'page-templates/job-detail.php',
    ],
    'contact' => [
        'title'    => 'Liên hệ',
        'slug'     => 'lien-he',
        'aliases'  => ['lien-he-ledmofan', 'contact'],
        'template' => 'page-templates/contact.php',
    ],
];
