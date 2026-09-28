<?php
namespace LedMofan\Theme\Admin;

/**
 * A purpose-built editor for the structured LED Mofan header menus.
 */
class HeaderMenuManager {
    const MENU_SLUG = 'ledmofan-header-menu';
    const ACTION = 'ledmofan_save_header_menu';
    const EXPORT_ACTION = 'ledmofan_export_header_menu';
    const NONCE = 'ledmofan_header_menu_nonce';

    public function register() {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_action('admin_post_' . self::ACTION, [$this, 'handleRequest']);
        add_action('admin_post_' . self::EXPORT_ACTION, [$this, 'handleExport']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    public function addMenuPage() {
        add_theme_page(
            __('Header LED Mofan', 'ledmofan'),
            __('Header LED Mofan', 'ledmofan'),
            'edit_theme_options',
            self::MENU_SLUG,
            [$this, 'renderPage']
        );
    }

    public function enqueueAssets($hook) {
        if ($hook !== 'appearance_page_' . self::MENU_SLUG) {
            return;
        }

        $css = get_template_directory() . '/assets/admin/header-menu.css';
        $js = get_template_directory() . '/assets/admin/header-menu.js';
        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');
        wp_enqueue_style('ledmofan-header-menu-admin', get_template_directory_uri() . '/assets/admin/header-menu.css', [], filemtime($css));
        wp_enqueue_script('ledmofan-header-menu-admin', get_template_directory_uri() . '/assets/admin/header-menu.js', ['jquery', 'jquery-ui-sortable'], filemtime($js), true);
    }

    public function handleRequest() {
        if (!current_user_can('edit_theme_options')) {
            wp_die(esc_html__('Bạn không có quyền chỉnh sửa Header LED Mofan.', 'ledmofan'));
        }
        check_admin_referer(self::ACTION, self::NONCE);

        $operation = sanitize_key(wp_unslash($_POST['operation'] ?? 'save'));
        if ($operation === 'reset') {
            delete_option(LEDMOFAN_HEADER_MENU_OPTION);
            $status = 'reset';
        } elseif ($operation === 'import') {
            $json = $this->readImportJson();
            $decoded = json_decode($json, true);
            $imported = is_array($decoded['menus'] ?? null) ? $decoded['menus'] : $decoded;
            if (!is_array($imported) || json_last_error() !== JSON_ERROR_NONE) {
                $this->redirectWithStatus('import_error');
            }
            update_option(LEDMOFAN_HEADER_MENU_OPTION, $this->sanitizeSettings($imported), false);
            $status = 'imported';
        } else {
            $raw = isset($_POST['menus']) && is_array($_POST['menus']) ? wp_unslash($_POST['menus']) : [];
            update_option(LEDMOFAN_HEADER_MENU_OPTION, $this->sanitizeSettings($raw), false);
            $status = 'saved';
        }

        if (function_exists('ledmofan_page_cache_flush')) {
            ledmofan_page_cache_flush();
        }

        $this->redirectWithStatus($status);
    }

    public function handleExport() {
        if (!current_user_can('edit_theme_options')) {
            wp_die(esc_html__('Bạn không có quyền xuất cấu hình Header.', 'ledmofan'));
        }
        check_admin_referer(self::EXPORT_ACTION);

        $payload = [
            'schema' => 'ledmofan-header-menu-v1',
            'exported_at' => current_time('c'),
            'menus' => ledmofan_header_menu_settings(),
        ];
        nocache_headers();
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="ledmofan-header-menu-' . gmdate('Y-m-d') . '.json"');
        echo wp_json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function readImportJson() {
        if (!empty($_FILES['menu_json_file']['tmp_name']) && is_uploaded_file($_FILES['menu_json_file']['tmp_name'])) {
            if ((int) ($_FILES['menu_json_file']['size'] ?? 0) > 2 * MB_IN_BYTES) {
                return '';
            }
            return (string) file_get_contents($_FILES['menu_json_file']['tmp_name']);
        }
        return isset($_POST['bulk_json']) ? (string) wp_unslash($_POST['bulk_json']) : '';
    }

    private function redirectWithStatus($status) {
        wp_safe_redirect(add_query_arg(['page' => self::MENU_SLUG, 'ledmofan_status' => sanitize_key($status)], admin_url('themes.php')));
        exit;
    }

    private function sanitizeSettings(array $raw) {
        $clean = [];
        foreach (ledmofan_header_menu_defaults() as $key => $default) {
            if (!isset($raw[$key]) || !is_array($raw[$key])) {
                $clean[$key] = $default;
                continue;
            }
            $menu = $raw[$key];
            $kind = $default['kind'];
            $label = sanitize_text_field($menu['label'] ?? $default['label']);
            $clean[$key] = [
                'label' => $label !== '' ? $label : $default['label'],
                'enabled' => array_key_exists('enabled', $menu) ? !empty($menu['enabled']) : !empty($default['enabled']),
                'kind' => $kind,
            ];

            $url = esc_url_raw($menu['url'] ?? ($default['url'] ?? ''));
            if ($url !== '') {
                $clean[$key]['url'] = $url;
            }

            if ($kind === 'link') {
                continue;
            }

            if ($kind === 'dropdown') {
                $clean[$key]['items'] = array_key_exists('items', $menu)
                    ? $this->sanitizeItems($menu['items'], true)
                    : $default['items'];
                continue;
            }

            $columns = [];
            foreach (array_slice(is_array($menu['columns'] ?? null) ? $menu['columns'] : [], 0, 3) as $column) {
                if (!is_array($column)) {
                    continue;
                }
                $columns[] = [
                    'title' => sanitize_text_field($column['title'] ?? ''),
                    'icon' => $this->sanitizeChoice($column['icon'] ?? 'monitor', ledmofan_header_menu_icon_choices(), 'monitor'),
                    'tone' => $this->sanitizeChoice($column['tone'] ?? 'red', ledmofan_header_menu_tone_choices(), 'red'),
                    'item_columns' => (int) ($column['item_columns'] ?? 1) === 2 ? 2 : 1,
                    'items' => $this->sanitizeItems($column['items'] ?? [], false),
                ];
            }
            $clean[$key]['columns'] = $columns ?: $default['columns'];

            $visual = array_merge($default['visual'] ?? [], is_array($menu['visual'] ?? null) ? $menu['visual'] : []);
            $clean[$key]['visual'] = [
                'image' => esc_url_raw($visual['image'] ?? ''),
                'fallback' => esc_url_raw($visual['fallback'] ?? ''),
                'alt' => sanitize_text_field($visual['alt'] ?? ''),
                'badge' => sanitize_text_field($visual['badge'] ?? ''),
                'title' => sanitize_text_field($visual['title'] ?? ''),
                'cta' => sanitize_text_field($visual['cta'] ?? ''),
                'url' => esc_url_raw($visual['url'] ?? ''),
            ];
        }
        return $clean;
    }

    private function sanitizeItems($items, $dropdown) {
        $clean = [];
        foreach (array_slice(is_array($items) ? $items : [], 0, 40) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $label = sanitize_text_field($item['label'] ?? '');
            $url = esc_url_raw($item['url'] ?? '');
            if ($label === '' || $url === '') {
                continue;
            }
            $entry = ['label' => $label, 'url' => $url];
            if ($dropdown) {
                $entry['icon'] = $this->sanitizeChoice($item['icon'] ?? 'info', ledmofan_header_menu_icon_choices(), 'info');
                $entry['tone'] = $this->sanitizeChoice($item['tone'] ?? 'red', ledmofan_header_menu_tone_choices(), 'red');
            } else {
                $badge_label = sanitize_text_field($item['badge']['label'] ?? '');
                if ($badge_label !== '') {
                    $entry['badge'] = [
                        'label' => $badge_label,
                        'tone' => $this->sanitizeChoice($item['badge']['tone'] ?? 'red', ledmofan_header_menu_tone_choices(), 'red'),
                    ];
                }
            }
            $clean[] = $entry;
        }
        return $clean;
    }

    private function sanitizeChoice($value, array $choices, $fallback) {
        $value = sanitize_key($value);
        return in_array($value, $choices, true) ? $value : $fallback;
    }

    public function renderPage() {
        if (!current_user_can('edit_theme_options')) {
            return;
        }
        $menus = ledmofan_header_menu_settings();
        ?>
        <div class="wrap ledmofan-header-admin">
            <div class="ledmofan-admin-hero">
                <div>
                    <span class="ledmofan-admin-kicker">LED MOFAN THEME</span>
                    <h1><?php esc_html_e('Quản lý Header & Mega Menu', 'ledmofan'); ?></h1>
                    <p><?php esc_html_e('Chỉnh đúng cấu trúc giao diện đang dùng, không phụ thuộc trình quản lý Menu mặc định của WordPress.', 'ledmofan'); ?></p>
                </div>
                <a class="button button-secondary" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener"><?php esc_html_e('Xem ngoài trang ↗', 'ledmofan'); ?></a>
            </div>

            <?php $this->renderNotice(); ?>

            <form method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="ledmofan-header-menu-form">
                <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>">
                <?php wp_nonce_field(self::ACTION, self::NONCE); ?>

                <?php $this->renderBulkTools($menus); ?>

                <div class="mofan-menu-workspace">
                    <nav class="mofan-menu-tabs" aria-label="<?php esc_attr_e('Các nhóm menu', 'ledmofan'); ?>">
                        <?php $first = true; foreach ($menus as $key => $menu) : ?>
                            <button type="button" class="mofan-menu-tab<?php echo $first ? ' is-active' : ''; ?>" data-menu-tab="<?php echo esc_attr($key); ?>">
                                <span class="ledmofan-status-dot<?php echo !empty($menu['enabled']) ? ' is-on' : ''; ?>"></span>
                                <span><?php echo esc_html($menu['label']); ?></span>
                                <small><?php echo esc_html($menu['kind'] === 'mega' ? 'Mega Menu' : ($menu['kind'] === 'dropdown' ? 'Dropdown' : 'Liên kết')); ?></small>
                            </button>
                        <?php $first = false; endforeach; ?>
                    </nav>

                    <div class="mofan-menu-editor">
                        <div class="ledmofan-live-preview" aria-live="polite">
                            <div class="ledmofan-preview-toolbar"><div><span>LIVE PREVIEW</span><strong><?php esc_html_e('Xem trước Header', 'ledmofan'); ?></strong></div><small><?php esc_html_e('Thay đổi ngay khi nhập liệu', 'ledmofan'); ?></small></div>
                            <div class="ledmofan-preview-stage">
                                <div class="ledmofan-preview-brand">LED Mofan</div>
                                <div class="ledmofan-preview-nav" data-preview-nav></div>
                                <div class="ledmofan-preview-dropdown" data-preview-dropdown></div>
                            </div>
                        </div>
                        <?php $first = true; foreach ($menus as $key => $menu) : ?>
                            <section class="mofan-menu-panel<?php echo $first ? ' is-active' : ''; ?>" data-menu-panel="<?php echo esc_attr($key); ?>" data-menu-kind="<?php echo esc_attr($menu['kind']); ?>">
                                <?php $this->renderMenuPanel($key, $menu); ?>
                            </section>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>

                <datalist id="ledmofan-link-suggestions"><?php $this->renderLinkSuggestions(); ?></datalist>
                <?php $this->renderTemplates(); ?>

                <div class="ledmofan-save-bar">
                    <span><?php esc_html_e('Thay đổi chỉ áp dụng sau khi bấm lưu.', 'ledmofan'); ?></span>
                    <div>
                        <button type="submit" name="operation" value="reset" class="button button-link-delete ledmofan-reset-button"><?php esc_html_e('Khôi phục mặc định', 'ledmofan'); ?></button>
                        <button type="submit" name="operation" value="save" class="button button-primary button-hero"><?php esc_html_e('Lưu cấu hình Header', 'ledmofan'); ?></button>
                    </div>
                </div>
            </form>
        </div>
        <?php
    }

    private function renderBulkTools(array $menus) {
        $payload = ['schema' => 'ledmofan-header-menu-v1', 'menus' => $menus];
        $export_url = wp_nonce_url(admin_url('admin-post.php?action=' . self::EXPORT_ACTION), self::EXPORT_ACTION);
        ?>
        <details class="ledmofan-bulk-tools">
            <summary><span>⇄</span><div><strong><?php esc_html_e('Nhập / xuất hàng loạt', 'ledmofan'); ?></strong><small><?php esc_html_e('Tải file JSON làm mẫu, chỉnh sửa rồi nhập lại một lần.', 'ledmofan'); ?></small></div></summary>
            <div class="ledmofan-bulk-content">
                <div class="ledmofan-bulk-guide">
                    <h3><?php esc_html_e('Quy trình đề xuất', 'ledmofan'); ?></h3>
                    <ol><li><?php esc_html_e('Tải cấu hình hiện tại xuống.', 'ledmofan'); ?></li><li><?php esc_html_e('Chỉnh file bằng VS Code hoặc trình soạn thảo văn bản.', 'ledmofan'); ?></li><li><?php esc_html_e('Tải file lên hoặc dán JSON vào ô bên cạnh.', 'ledmofan'); ?></li></ol>
                    <a href="<?php echo esc_url($export_url); ?>" class="button button-secondary">↓ <?php esc_html_e('Tải JSON hiện tại', 'ledmofan'); ?></a>
                    <label class="ledmofan-file-field"><span><?php esc_html_e('Hoặc chọn file JSON đã soạn', 'ledmofan'); ?></span><input type="file" name="menu_json_file" accept="application/json,.json"></label>
                </div>
                <div class="ledmofan-json-editor">
                    <label for="ledmofan-bulk-json"><?php esc_html_e('JSON cấu hình', 'ledmofan'); ?></label>
                    <textarea id="ledmofan-bulk-json" name="bulk_json" spellcheck="false"><?php echo esc_textarea(wp_json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)); ?></textarea>
                    <div><button type="button" class="button ledmofan-copy-json"><?php esc_html_e('Tạo & sao chép từ form', 'ledmofan'); ?></button><button type="submit" name="operation" value="import" class="button button-primary"><?php esc_html_e('Nhập toàn bộ cấu hình', 'ledmofan'); ?></button></div>
                </div>
            </div>
        </details>
        <?php
    }

    private function renderNotice() {
        $status = sanitize_key($_GET['ledmofan_status'] ?? '');
        if ($status === 'saved') {
            echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__('Đã lưu cấu hình Header và làm mới cache.', 'ledmofan') . '</strong></p></div>';
        } elseif ($status === 'reset') {
            echo '<div class="notice notice-info is-dismissible"><p><strong>' . esc_html__('Đã khôi phục toàn bộ menu mặc định của theme.', 'ledmofan') . '</strong></p></div>';
        } elseif ($status === 'imported') {
            echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__('Đã nhập cấu hình JSON và làm mới Header.', 'ledmofan') . '</strong></p></div>';
        } elseif ($status === 'import_error') {
            echo '<div class="notice notice-error is-dismissible"><p><strong>' . esc_html__('Không thể nhập: file JSON không hợp lệ hoặc vượt quá 2MB.', 'ledmofan') . '</strong></p></div>';
        }
    }

    private function renderMenuPanel($key, array $menu) {
        ?>
        <header class="ledmofan-panel-header">
            <div>
                <span class="ledmofan-type-pill"><?php echo esc_html($menu['kind'] === 'mega' ? 'Mega Menu' : ($menu['kind'] === 'dropdown' ? 'Dropdown' : 'Liên kết')); ?></span>
                <h2><?php echo esc_html($menu['label']); ?></h2>
            </div>
            <label class="ledmofan-switch">
                <input type="checkbox" name="menus[<?php echo esc_attr($key); ?>][enabled]" value="1" <?php checked(!empty($menu['enabled'])); ?>>
                <span></span><b><?php esc_html_e('Hiển thị trên Header', 'ledmofan'); ?></b>
            </label>
        </header>

        <div class="ledmofan-card ledmofan-general-card">
            <label class="ledmofan-field ledmofan-field-wide">
                <span><?php esc_html_e('Tên hiển thị trên thanh menu', 'ledmofan'); ?></span>
                <input type="text" name="menus[<?php echo esc_attr($key); ?>][label]" value="<?php echo esc_attr($menu['label']); ?>" required>
            </label>
                <label class="ledmofan-field ledmofan-field-wide" style="margin-top:14px">
                    <span><?php esc_html_e('Liên kết đích', 'ledmofan'); ?></span>
                    <input type="url" list="ledmofan-link-suggestions" name="menus[<?php echo esc_attr($key); ?>][url]" value="<?php echo esc_attr($menu['url'] ?? ''); ?>" <?php echo $menu['kind'] === 'link' ? 'required' : ''; ?>>
                </label>
        </div>

        <?php if ($menu['kind'] === 'link') { return; } ?>

        <?php if ($menu['kind'] === 'dropdown') : ?>
            <div class="ledmofan-section-title"><div><h3><?php esc_html_e('Các mục Dropdown', 'ledmofan'); ?></h3><p><?php esc_html_e('Kéo biểu tượng bên trái để thay đổi thứ tự.', 'ledmofan'); ?></p></div></div>
            <?php $prefix = 'menus[' . $key . '][items]'; ?>
            <div class="ledmofan-items ledmofan-sortable" id="items-<?php echo esc_attr($key); ?>">
                <?php foreach ($menu['items'] ?? [] as $index => $item) { $this->renderItem($prefix, $index, $item, true); } ?>
            </div>
            <button type="button" class="button ledmofan-add-item" data-template="dropdown" data-target="#items-<?php echo esc_attr($key); ?>" data-prefix="<?php echo esc_attr($prefix); ?>">＋ <?php esc_html_e('Thêm mục Dropdown', 'ledmofan'); ?></button>
        <?php else : ?>
            <div class="ledmofan-section-title"><div><h3><?php esc_html_e('Nhóm và liên kết', 'ledmofan'); ?></h3><p><?php esc_html_e('Mỗi khối bên dưới tương ứng một cột trong Mega Menu.', 'ledmofan'); ?></p></div></div>
            <div class="ledmofan-columns">
                <?php foreach ($menu['columns'] ?? [] as $column_index => $column) : $prefix = 'menus[' . $key . '][columns][' . $column_index . '][items]'; ?>
                    <article class="ledmofan-column-card">
                        <div class="ledmofan-column-head">
                            <label class="ledmofan-field"><span><?php esc_html_e('Tên nhóm', 'ledmofan'); ?></span><input type="text" name="menus[<?php echo esc_attr($key); ?>][columns][<?php echo esc_attr($column_index); ?>][title]" value="<?php echo esc_attr($column['title']); ?>" required></label>
                            <?php $this->renderSelect('menus[' . $key . '][columns][' . $column_index . '][icon]', __('Icon', 'ledmofan'), ledmofan_header_menu_icon_choices(), $column['icon']); ?>
                            <?php $this->renderSelect('menus[' . $key . '][columns][' . $column_index . '][tone]', __('Màu', 'ledmofan'), ledmofan_header_menu_tone_choices(), $column['tone']); ?>
                            <?php $this->renderSelect('menus[' . $key . '][columns][' . $column_index . '][item_columns]', __('Chia danh sách', 'ledmofan'), ['1' => '1 cột', '2' => '2 cột'], (string) ($column['item_columns'] ?? 1), true); ?>
                        </div>
                        <div class="ledmofan-items ledmofan-sortable" id="items-<?php echo esc_attr($key . '-' . $column_index); ?>">
                            <?php foreach ($column['items'] ?? [] as $index => $item) { $this->renderItem($prefix, $index, $item, false); } ?>
                        </div>
                        <button type="button" class="button ledmofan-add-item" data-template="mega" data-target="#items-<?php echo esc_attr($key . '-' . $column_index); ?>" data-prefix="<?php echo esc_attr($prefix); ?>">＋ <?php esc_html_e('Thêm liên kết', 'ledmofan'); ?></button>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php $this->renderVisual($key, $menu['visual'] ?? []); ?>
        <?php endif;
    }

    private function renderItem($prefix, $index, array $item, $dropdown) {
        ?>
        <div class="ledmofan-item-row">
            <button type="button" class="ledmofan-drag" aria-label="<?php esc_attr_e('Kéo để sắp xếp', 'ledmofan'); ?>">⋮⋮</button>
            <label class="ledmofan-field"><span><?php esc_html_e('Tên mục', 'ledmofan'); ?></span><input type="text" name="<?php echo esc_attr($prefix . '[' . $index . '][label]'); ?>" value="<?php echo esc_attr($item['label'] ?? ''); ?>" required></label>
            <label class="ledmofan-field ledmofan-url-field"><span><?php esc_html_e('Liên kết', 'ledmofan'); ?></span><input type="url" list="ledmofan-link-suggestions" name="<?php echo esc_attr($prefix . '[' . $index . '][url]'); ?>" value="<?php echo esc_attr($item['url'] ?? ''); ?>" placeholder="https://..." required></label>
            <?php if ($dropdown) : ?>
                <?php $this->renderSelect($prefix . '[' . $index . '][icon]', __('Icon', 'ledmofan'), ledmofan_header_menu_icon_choices(), $item['icon'] ?? 'info'); ?>
                <?php $this->renderSelect($prefix . '[' . $index . '][tone]', __('Màu', 'ledmofan'), ledmofan_header_menu_tone_choices(), $item['tone'] ?? 'red'); ?>
            <?php else : ?>
                <label class="ledmofan-field ledmofan-badge-field"><span><?php esc_html_e('Badge', 'ledmofan'); ?></span><input type="text" name="<?php echo esc_attr($prefix . '[' . $index . '][badge][label]'); ?>" value="<?php echo esc_attr($item['badge']['label'] ?? ''); ?>" placeholder="HOT"></label>
                <?php $this->renderSelect($prefix . '[' . $index . '][badge][tone]', __('Màu badge', 'ledmofan'), ledmofan_header_menu_tone_choices(), $item['badge']['tone'] ?? 'red'); ?>
            <?php endif; ?>
            <button type="button" class="ledmofan-remove-item" aria-label="<?php esc_attr_e('Xóa mục', 'ledmofan'); ?>">×</button>
        </div>
        <?php
    }

    private function renderSelect($name, $label, array $choices, $current, $associative = false) {
        echo '<label class="ledmofan-field ledmofan-select-field"><span>' . esc_html($label) . '</span><select name="' . esc_attr($name) . '">';
        foreach ($choices as $value => $text) {
            if (!$associative && is_int($value)) {
                $value = $text;
                $text = ucfirst($text);
            }
            echo '<option value="' . esc_attr($value) . '" ' . selected((string) $current, (string) $value, false) . '>' . esc_html($text) . '</option>';
        }
        echo '</select></label>';
    }

    private function renderVisual($key, array $visual) {
        ?>
        <div class="ledmofan-section-title"><div><h3><?php esc_html_e('Thẻ hình ảnh nổi bật', 'ledmofan'); ?></h3><p><?php esc_html_e('Ảnh chỉ tải khi người xem mở menu.', 'ledmofan'); ?></p></div></div>
        <div class="ledmofan-card ledmofan-visual-card">
            <div class="ledmofan-media-preview"><?php if (!empty($visual['image'])) : ?><img src="<?php echo esc_url($visual['image']); ?>" alt=""><?php endif; ?></div>
            <div class="ledmofan-visual-fields">
                <label class="ledmofan-field ledmofan-field-wide"><span><?php esc_html_e('Ảnh nổi bật', 'ledmofan'); ?></span><span class="ledmofan-media-control"><input type="url" class="ledmofan-media-url" name="menus[<?php echo esc_attr($key); ?>][visual][image]" value="<?php echo esc_attr($visual['image'] ?? ''); ?>"><button type="button" class="button ledmofan-select-media"><?php esc_html_e('Chọn ảnh', 'ledmofan'); ?></button></span></label>
                <label class="ledmofan-field"><span><?php esc_html_e('Nhãn nhỏ', 'ledmofan'); ?></span><input type="text" name="menus[<?php echo esc_attr($key); ?>][visual][badge]" value="<?php echo esc_attr($visual['badge'] ?? ''); ?>"></label>
                <label class="ledmofan-field ledmofan-field-wide"><span><?php esc_html_e('Tiêu đề nổi bật', 'ledmofan'); ?></span><input type="text" name="menus[<?php echo esc_attr($key); ?>][visual][title]" value="<?php echo esc_attr($visual['title'] ?? ''); ?>"></label>
                <label class="ledmofan-field"><span>CTA</span><input type="text" name="menus[<?php echo esc_attr($key); ?>][visual][cta]" value="<?php echo esc_attr($visual['cta'] ?? ''); ?>"></label>
                <label class="ledmofan-field ledmofan-field-wide"><span><?php esc_html_e('Liên kết thẻ', 'ledmofan'); ?></span><input type="url" list="ledmofan-link-suggestions" name="menus[<?php echo esc_attr($key); ?>][visual][url]" value="<?php echo esc_attr($visual['url'] ?? ''); ?>"></label>
                <label class="ledmofan-field ledmofan-field-wide"><span><?php esc_html_e('Mô tả ảnh (alt)', 'ledmofan'); ?></span><input type="text" name="menus[<?php echo esc_attr($key); ?>][visual][alt]" value="<?php echo esc_attr($visual['alt'] ?? ''); ?>"></label>
                <input type="hidden" name="menus[<?php echo esc_attr($key); ?>][visual][fallback]" value="<?php echo esc_attr($visual['fallback'] ?? ''); ?>">
            </div>
        </div>
        <?php
    }

    private function renderLinkSuggestions() {
        $posts = get_posts(['post_type' => ['page', 'post', 'product'], 'post_status' => 'publish', 'numberposts' => 100, 'orderby' => 'modified', 'order' => 'DESC']);
        foreach ($posts as $post) {
            echo '<option value="' . esc_url(get_permalink($post)) . '">' . esc_html(get_the_title($post)) . '</option>';
        }
    }

    private function renderTemplates() {
        ?>
        <script type="text/html" id="tmpl-mofan-dropdown-item">
            <div class="ledmofan-item-row"><button type="button" class="ledmofan-drag">⋮⋮</button><label class="ledmofan-field"><span>Tên mục</span><input type="text" name="__PREFIX__[__INDEX__][label]" required></label><label class="ledmofan-field ledmofan-url-field"><span>Liên kết</span><input type="url" list="ledmofan-link-suggestions" name="__PREFIX__[__INDEX__][url]" placeholder="https://..." required></label><label class="ledmofan-field ledmofan-select-field"><span>Icon</span><select name="__PREFIX__[__INDEX__][icon]"><?php foreach (ledmofan_header_menu_icon_choices() as $icon) echo '<option value="' . esc_attr($icon) . '">' . esc_html(ucfirst($icon)) . '</option>'; ?></select></label><label class="ledmofan-field ledmofan-select-field"><span>Màu</span><select name="__PREFIX__[__INDEX__][tone]"><option value="red">Red</option><option value="gold">Gold</option><option value="slate">Slate</option></select></label><button type="button" class="ledmofan-remove-item">×</button></div>
        </script>
        <script type="text/html" id="tmpl-mofan-mega-item">
            <div class="ledmofan-item-row"><button type="button" class="ledmofan-drag">⋮⋮</button><label class="ledmofan-field"><span>Tên mục</span><input type="text" name="__PREFIX__[__INDEX__][label]" required></label><label class="ledmofan-field ledmofan-url-field"><span>Liên kết</span><input type="url" list="ledmofan-link-suggestions" name="__PREFIX__[__INDEX__][url]" placeholder="https://..." required></label><label class="ledmofan-field ledmofan-badge-field"><span>Badge</span><input type="text" name="__PREFIX__[__INDEX__][badge][label]" placeholder="HOT"></label><label class="ledmofan-field ledmofan-select-field"><span>Màu badge</span><select name="__PREFIX__[__INDEX__][badge][tone]"><option value="red">Red</option><option value="gold">Gold</option><option value="slate">Slate</option></select></label><button type="button" class="ledmofan-remove-item">×</button></div>
        </script>
        <?php
    }
}
