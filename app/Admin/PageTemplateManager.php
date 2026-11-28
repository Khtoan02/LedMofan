<?php
namespace LedMofan\Theme\Admin;

use LedMofan\Theme\Core\LayoutRegistry;

/**
 * Giao diện > Trang LED Mofan — status board that creates/activates every page
 * the theme needs, one by one or all at once.
 *
 * Safe for a live site:
 *  - an existing page (tracked ID, front page, template, slug or a known alias)
 *    is adopted and keeps its URL; nothing is renamed;
 *  - templates from a previous theme are replaced without validation errors;
 *  - the managed page always wins a layout that another page also claims;
 *  - titles and content typed by editors are never changed.
 */
class PageTemplateManager {
    const MENU_SLUG    = 'ledmofan-pages';
    const ACTION       = 'ledmofan_activate_pages';
    const NONCE        = 'ledmofan_activate_pages_nonce';
    const SLUGS_OPTION = 'ledmofan_managed_page_slugs';
    const IDS_OPTION   = 'ledmofan_managed_page_ids';

    public function register() {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_action('admin_post_' . self::ACTION, [$this, 'handleRequest']);
        add_action('admin_notices', [$this, 'renderPendingNotice']);
    }

    public function addMenuPage() {
        add_theme_page(
            __('Kích hoạt trang LED Mofan', 'ledmofan'),
            __('Trang LED Mofan', 'ledmofan'),
            'edit_theme_options',
            self::MENU_SLUG,
            [$this, 'renderPage']
        );
    }

    /* ── Screen ─────────────────────────────────────────────── */

    public function renderPage() {
        if (!current_user_can('edit_theme_options')) {
            wp_die(esc_html__('Bạn không có quyền quản lý các trang của theme.', 'ledmofan'));
        }

        $pages = $this->definitions();
        $states = [];
        foreach ($pages as $key => $definition) {
            $states[$key] = $this->state($key, $definition);
        }
        $pending = count(array_filter($states, static function ($s) { return $s['status'] !== 'active'; }));
        $badges = [
            'active'   => ['#008a20', '#edfaef', __('Đang hoạt động', 'ledmofan')],
            'template' => ['#996800', '#fcf9e8', __('Chưa gán mẫu', 'ledmofan')],
            'draft'    => ['#996800', '#fcf9e8', __('Chưa xuất bản', 'ledmofan')],
            'front'    => ['#996800', '#fcf9e8', __('Chưa đặt làm trang chủ', 'ledmofan')],
            'missing'  => ['#50575e', '#f0f0f1', __('Chưa có trang', 'ledmofan')],
        ];
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline"><?php esc_html_e('Trang LED Mofan', 'ledmofan'); ?></h1>
            <p style="max-width: 820px; font-size: 14px;">
                <?php esc_html_e('Các trang dưới đây cần có để giao diện LED Mofan hoạt động đầy đủ. "Kích hoạt" sẽ tạo trang nếu chưa có, hoặc dùng lại trang sẵn có (giữ nguyên đường dẫn, tiêu đề và nội dung) rồi gán đúng mẫu giao diện.', 'ledmofan'); ?>
            </p>

            <?php $this->renderResultNotice(); ?>

            <div style="display: flex; align-items: center; gap: 12px; margin: 18px 0 14px;">
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>">
                    <input type="hidden" name="operation" value="activate_all">
                    <?php wp_nonce_field(self::ACTION, self::NONCE); ?>
                    <button type="submit" class="button button-primary button-hero" <?php disabled($pending, 0); ?>>
                        <?php echo esc_html($pending ? sprintf(__('Kích hoạt tất cả (%d trang)', 'ledmofan'), $pending) : __('Tất cả trang đã hoạt động', 'ledmofan')); ?>
                    </button>
                </form>
                <span style="color: #646970;"><?php echo esc_html(sprintf(__('%1$d/%2$d trang đang hoạt động', 'ledmofan'), count($pages) - $pending, count($pages))); ?></span>
            </div>

            <table class="widefat striped" style="max-width: 1180px;">
                <thead>
                    <tr>
                        <th style="width: 26%;"><?php esc_html_e('Trang', 'ledmofan'); ?></th>
                        <th style="width: 30%;"><?php esc_html_e('Đường dẫn', 'ledmofan'); ?></th>
                        <th><?php esc_html_e('Mẫu giao diện', 'ledmofan'); ?></th>
                        <th style="width: 15%;"><?php esc_html_e('Trạng thái', 'ledmofan'); ?></th>
                        <th style="width: 120px;"></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pages as $key => $definition):
                    $state = $states[$key];
                    [$color, $bg, $label] = $badges[$state['status']];
                    $page = $state['page'];
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo esc_html($page ? get_the_title($page) : $definition['title']); ?></strong>
                            <?php if ($page): ?>
                                <div class="row-actions visible">
                                    <a href="<?php echo esc_url(get_permalink($page)); ?>" target="_blank"><?php esc_html_e('Xem', 'ledmofan'); ?></a> |
                                    <a href="<?php echo esc_url(get_edit_post_link($page->ID, 'raw')); ?>"><?php esc_html_e('Sửa nội dung', 'ledmofan'); ?></a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($page): ?>
                                <code>/<?php echo esc_html($page->post_name); ?>/</code>
                                <?php if ($state['adopted_by']): ?><div style="color: #646970; font-size: 12px; margin-top: 4px;"><?php echo esc_html($state['adopted_by']); ?></div><?php endif; ?>
                            <?php else: ?>
                                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="slug-<?php echo esc_attr($key); ?>" style="display: flex; align-items: center; gap: 2px;">
                                    <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>">
                                    <input type="hidden" name="operation" value="activate_one">
                                    <input type="hidden" name="page_key" value="<?php echo esc_attr($key); ?>">
                                    <?php wp_nonce_field(self::ACTION, self::NONCE); ?>
                                    <code>/</code><input type="text" name="slug" value="<?php echo esc_attr($definition['slug']); ?>" style="width: 220px;" aria-label="<?php esc_attr_e('Slug cho trang mới', 'ledmofan'); ?>"><code>/</code>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td>
                            <code><?php echo esc_html($definition['template'] === 'default' ? 'front-page.php' : basename($definition['template'])); ?></code>
                            <?php if ($page && $state['current_template'] !== $definition['template'] && $state['current_template'] !== 'default'): ?>
                                <div style="color: #996800; font-size: 12px; margin-top: 4px;"><?php echo esc_html(sprintf(__('Đang dùng: %s', 'ledmofan'), $state['current_template'])); ?></div>
                            <?php endif; ?>
                        </td>
                        <td><span style="display: inline-block; padding: 3px 10px; border-radius: 999px; font-weight: 600; font-size: 12px; color: <?php echo esc_attr($color); ?>; background: <?php echo esc_attr($bg); ?>;"><?php echo esc_html($label); ?></span></td>
                        <td>
                            <?php if ($state['status'] !== 'active'): ?>
                                <?php if ($page): ?>
                                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                        <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>">
                                        <input type="hidden" name="operation" value="activate_one">
                                        <input type="hidden" name="page_key" value="<?php echo esc_attr($key); ?>">
                                        <?php wp_nonce_field(self::ACTION, self::NONCE); ?>
                                        <button type="submit" class="button"><?php esc_html_e('Kích hoạt', 'ledmofan'); ?></button>
                                    </form>
                                <?php else: ?>
                                    <button type="submit" class="button" form="slug-<?php echo esc_attr($key); ?>"><?php esc_html_e('Tạo trang', 'ledmofan'); ?></button>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="dashicons dashicons-yes-alt" style="color: #008a20;" aria-label="<?php esc_attr_e('Đã hoạt động', 'ledmofan'); ?>"></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <p style="color: #646970; max-width: 820px; margin-top: 16px;">
                <?php esc_html_e('Trang trùng mẫu (ví dụ một trang cũ cũng dùng mẫu "Giới thiệu") sẽ được trả về mẫu mặc định; nội dung của nó không bị xoá. Trang đang được chọn làm "Trang bài viết" trong Cài đặt > Đọc sẽ được bỏ chọn để mẫu Tin tức hiển thị đúng.', 'ledmofan'); ?>
            </p>
        </div>
        <?php
    }

    /** Reminder on Dashboard, Pages and Themes while some pages are not active. */
    public function renderPendingNotice() {
        if (!current_user_can('edit_theme_options')) {
            return;
        }
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        if (!$screen || !in_array($screen->id, ['dashboard', 'themes', 'edit-page'], true)) {
            return;
        }
        $pending = 0;
        foreach ($this->definitions() as $key => $definition) {
            if ($this->state($key, $definition)['status'] !== 'active') {
                $pending++;
            }
        }
        if (!$pending) {
            return;
        }
        printf(
            '<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s <a class="button button-primary" style="margin-left: 8px;" href="%3$s">%4$s</a></p></div>',
            esc_html__('Theme LED Mofan:', 'ledmofan'),
            esc_html(sprintf(__('%d trang chưa được kích hoạt nên một số mục trên website chưa hiển thị đúng.', 'ledmofan'), $pending)),
            esc_url(admin_url('themes.php?page=' . self::MENU_SLUG)),
            esc_html__('Kích hoạt trang', 'ledmofan')
        );
    }

    /* ── Actions ────────────────────────────────────────────── */

    public function handleRequest() {
        if (!current_user_can('edit_theme_options')) {
            wp_die(esc_html__('Bạn không có quyền thực hiện thao tác này.', 'ledmofan'));
        }
        check_admin_referer(self::ACTION, self::NONCE);

        $operation = sanitize_key(wp_unslash($_POST['operation'] ?? 'activate_all'));
        $definitions = $this->definitions();
        $keys = array_keys($definitions);

        if ($operation === 'activate_one') {
            $key = sanitize_key(wp_unslash($_POST['page_key'] ?? ''));
            if (!isset($definitions[$key])) {
                $this->redirect(['ledmofan_error' => 'unknown']);
            }
            if (!empty($_POST['slug'])) {
                $slug = sanitize_title(wp_unslash($_POST['slug']));
                if ($slug !== '') {
                    $definitions[$key]['slug'] = $slug;
                }
            }
            $keys = [$key];
        }

        $report = ['created' => [], 'activated' => [], 'errors' => [], 'released' => []];
        foreach ($keys as $key) {
            $result = $this->activate($key, $definitions[$key], $report['released']);
            if (is_wp_error($result)) {
                $report['errors'][] = $definitions[$key]['title'] . ': ' . $result->get_error_message();
            } else {
                $report[$result][] = $definitions[$key]['title'];
            }
        }

        set_transient('ledmofan_pages_report_' . get_current_user_id(), $report, 5 * MINUTE_IN_SECONDS);
        flush_rewrite_rules(false);
        if (function_exists('ledmofan_page_cache_flush')) {
            ledmofan_page_cache_flush();
        }
        if (function_exists('rocket_clean_domain')) {
            rocket_clean_domain(); // WP Rocket: pages changed template, drop cached HTML
        }
        $this->redirect(['ledmofan_done' => 1]);
    }

    /**
     * Create or adopt one page and assign its template.
     *
     * @return string|\WP_Error 'created' | 'activated'
     */
    private function activate($key, array $definition, array &$released) {
        $template = $definition['template'];
        if ($template !== 'default' && !file_exists(get_template_directory() . '/' . $template)) {
            return new \WP_Error('missing_template', __('thiếu file mẫu giao diện.', 'ledmofan'));
        }

        $page = $this->findPage($key, $definition)['page'];
        $action = 'activated';

        if (!$page) {
            $taken = get_page_by_path($definition['slug'], OBJECT, 'page');
            if ($taken) {
                return new \WP_Error('slug_taken', sprintf(__('đường dẫn /%s/ đã thuộc về trang khác.', 'ledmofan'), $definition['slug']));
            }
            $page_id = wp_insert_post([
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => $definition['title'],
                'post_name'    => $definition['slug'],
                'post_content' => '',
            ], true);
            if (is_wp_error($page_id)) {
                return $page_id;
            }
            $page = get_post($page_id);
            $action = 'created';
        }

        // Assign the template before any wp_update_post(): a template left by a
        // previous theme would otherwise make WordPress reject the update.
        update_post_meta($page->ID, '_wp_page_template', $template);

        if ($page->post_status !== 'publish') {
            wp_update_post(['ID' => $page->ID, 'post_status' => 'publish']);
        }

        // The managed page owns its layout: release it from any other content.
        $layout = $template !== 'default' ? LayoutRegistry::forPageTemplate($template) : null;
        if ($layout) {
            update_post_meta($page->ID, LayoutRegistry::META_KEY, $layout);
            foreach (get_posts(['post_type' => 'any', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'post__not_in' => [$page->ID], 'meta_key' => LayoutRegistry::META_KEY, 'meta_value' => $layout]) as $other) {
                delete_post_meta($other, LayoutRegistry::META_KEY);
            }
            foreach (get_posts(['post_type' => 'page', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'post__not_in' => [$page->ID], 'meta_key' => '_wp_page_template', 'meta_value' => $template]) as $other) {
                update_post_meta($other, '_wp_page_template', 'default');
                $released[] = get_the_title($other);
            }
        }

        if (!empty($definition['front_page'])) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page->ID);
        }

        // A page used as "Posts page" ignores its template; the blog template lists posts itself.
        if ($key === 'blog' && (int) get_option('page_for_posts') === (int) $page->ID) {
            update_option('page_for_posts', 0);
        }

        $ids = $this->managedIds();
        $ids[$key] = (int) $page->ID;
        update_option(self::IDS_OPTION, $ids, false);

        $slugs = get_option(self::SLUGS_OPTION, []);
        $slugs = is_array($slugs) ? $slugs : [];
        $slugs[$key] = get_post_field('post_name', $page->ID);
        update_option(self::SLUGS_OPTION, $slugs, false);

        return $action;
    }

    /* ── Lookup ─────────────────────────────────────────────── */

    /**
     * Find the page that should serve a managed key, without creating anything.
     *
     * @return array{page: \WP_Post|null, by: string}
     */
    private function findPage($key, array $definition) {
        $usable = static function ($post) {
            return $post instanceof \WP_Post && $post->post_type === 'page' && $post->post_status !== 'trash';
        };

        $ids = $this->managedIds();
        if (!empty($ids[$key]) && $usable($candidate = get_post($ids[$key]))) {
            return ['page' => $candidate, 'by' => ''];
        }

        if (!empty($definition['front_page']) && get_option('show_on_front') === 'page' && $usable($candidate = get_post((int) get_option('page_on_front')))) {
            return ['page' => $candidate, 'by' => __('Trang chủ hiện tại của website', 'ledmofan')];
        }

        if ($definition['template'] !== 'default') {
            $assigned = get_posts(['post_type' => 'page', 'post_status' => ['publish', 'draft', 'pending', 'private', 'future'], 'posts_per_page' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'meta_key' => '_wp_page_template', 'meta_value' => $definition['template']]);
            if ($assigned) {
                return ['page' => $assigned[0], 'by' => ''];
            }
        }

        foreach (array_merge([$definition['slug']], $definition['aliases'] ?? []) as $index => $slug) {
            $candidate = get_page_by_path($slug, OBJECT, 'page');
            if ($usable($candidate)) {
                return ['page' => $candidate, 'by' => $index ? __('Dùng lại trang sẵn có', 'ledmofan') : ''];
            }
        }

        return ['page' => null, 'by' => ''];
    }

    private function state($key, array $definition) {
        $found = $this->findPage($key, $definition);
        $page = $found['page'];
        if (!$page) {
            return ['status' => 'missing', 'page' => null, 'current_template' => '', 'adopted_by' => ''];
        }

        $current = get_post_meta($page->ID, '_wp_page_template', true) ?: 'default';
        $status = 'active';
        if ($page->post_status !== 'publish') {
            $status = 'draft';
        } elseif ($current !== $definition['template']) {
            $status = 'template';
        } elseif (!empty($definition['front_page']) && (get_option('show_on_front') !== 'page' || (int) get_option('page_on_front') !== (int) $page->ID)) {
            $status = 'front';
        }

        return ['status' => $status, 'page' => $page, 'current_template' => $current, 'adopted_by' => $found['by']];
    }

    private function definitions() {
        $pages = apply_filters('ledmofan_managed_pages', require get_template_directory() . '/app/Config/pages.php');
        $slugs = get_option(self::SLUGS_OPTION, []);
        foreach ($pages as $key => &$definition) {
            $definition['aliases'] = $definition['aliases'] ?? [];
            if (is_array($slugs) && !empty($slugs[$key]) && is_string($slugs[$key]) && $slugs[$key] !== $definition['slug']) {
                // A slug adopted on this site comes first; the default stays as an alias.
                array_unshift($definition['aliases'], $definition['slug']);
                $definition['slug'] = sanitize_title($slugs[$key]);
            }
        }
        unset($definition);
        return $pages;
    }

    private function managedIds() {
        $ids = get_option(self::IDS_OPTION, []);
        return is_array($ids) ? array_map('absint', $ids) : [];
    }

    private function redirect(array $args) {
        $args['page'] = self::MENU_SLUG;
        wp_safe_redirect(add_query_arg($args, admin_url('themes.php')));
        exit;
    }

    private function renderResultNotice() {
        if (empty($_GET['ledmofan_done'])) {
            return;
        }
        $report = get_transient('ledmofan_pages_report_' . get_current_user_id());
        delete_transient('ledmofan_pages_report_' . get_current_user_id());
        if (!is_array($report)) {
            return;
        }
        $lines = [];
        if ($report['created']) $lines[] = sprintf(__('Đã tạo: %s.', 'ledmofan'), implode(', ', $report['created']));
        if ($report['activated']) $lines[] = sprintf(__('Đã kích hoạt: %s.', 'ledmofan'), implode(', ', $report['activated']));
        if ($report['released']) $lines[] = sprintf(__('Trả về mẫu mặc định (trang trùng mẫu): %s.', 'ledmofan'), implode(', ', array_unique($report['released'])));
        foreach ($report['errors'] as $error) $lines[] = sprintf(__('Lỗi — %s', 'ledmofan'), $error);
        $class = $report['errors'] ? 'notice-warning' : 'notice-success';
        echo '<div class="notice ' . esc_attr($class) . ' is-dismissible"><p>' . implode('<br>', array_map('esc_html', $lines)) . '</p></div>';
    }
}
