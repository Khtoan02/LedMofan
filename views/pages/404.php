<?php
/**
 * 404 — light UI.
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
?>
<main id="primary" class="overflow-x-clip">
  <section class="ui-page-top pb-[var(--ui-section)]">
    <div class="ui-container">
      <div class="ui-card text-center px-6 py-16 sm:py-24" data-reveal="scale">
        <p class="text-[clamp(5rem,3rem+8vw,9rem)] font-semibold leading-none tracking-tighter text-transparent bg-clip-text" style="background-image: var(--ui-brand-grad);">404</p>
        <h1 class="ui-h2 mt-6"><?php esc_html_e('Không tìm thấy trang', 'ledmofan'); ?></h1>
        <p class="ui-lead mt-3 max-w-md mx-auto"><?php esc_html_e('Trang có thể đã được đổi địa chỉ. Hãy thử tìm kiếm hoặc quay về trang chủ.', 'ledmofan'); ?></p>
        <form class="ui-search-box !h-14 mx-auto mt-8 max-w-[520px] !shadow-none !bg-ui-bg" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
          <i class="ph ph-magnifying-glass text-[20px] text-ui-muted" aria-hidden="true"></i>
          <label class="sr-only" for="nf-search"><?php esc_html_e('Tìm kiếm', 'ledmofan'); ?></label>
          <input id="nf-search" type="search" name="s" placeholder="<?php esc_attr_e('Tìm sản phẩm, dự án…', 'ledmofan'); ?>">
          <button class="ui-btn ui-btn--primary ui-btn--sm" type="submit"><?php esc_html_e('Tìm', 'ledmofan'); ?></button>
        </form>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="ui-btn ui-btn--light"><?php esc_html_e('Về trang chủ', 'ledmofan'); ?></a>
          <a href="<?php echo esc_url(ledmofan_managed_page_url('contact')); ?>" class="ui-btn"><?php esc_html_e('Liên hệ', 'ledmofan'); ?></a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
