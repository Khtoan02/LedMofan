<?php
/**
 * Sidebar widget: recent projects (only LED Mofan project categories).
 */

defined('ABSPATH') || exit;

$projects_query = new WP_Query([
    'post_type'           => 'post',
    'posts_per_page'      => 3,
    'category_name'       => 'du-an-tieu-bieu-moi,projects,du-an,hang-muc-da-thi-cong,du-an-trong-nha,du-an-ngoai-troi',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
]);

if (!$projects_query->have_posts()) {
    return;
}
?>
<div class="ui-card p-6">
  <h3 class="text-[15px] font-semibold text-ui-ink mb-4"><?php esc_html_e('Dự án mới thi công', 'ledmofan'); ?></h3>
  <ul class="grid gap-4">
    <?php while ($projects_query->have_posts()): $projects_query->the_post(); ?>
      <li>
        <a href="<?php the_permalink(); ?>" class="group ui-zoom flex items-center gap-3">
          <span class="ui-media w-16 h-16 rounded-2xl shrink-0"><?php if (has_post_thumbnail()) the_post_thumbnail('thumbnail', ['loading' => 'lazy', 'alt' => '']); ?></span>
          <span class="text-[14px] font-medium leading-snug text-ui-ink line-clamp-2 group-hover:text-brand-600 transition-colors"><?php the_title(); ?></span>
        </a>
      </li>
    <?php endwhile; wp_reset_postdata(); ?>
  </ul>
</div>
