<?php
/**
 * Blog Article Card Component
 *
 * @var string $title
 * @var string $excerpt
 * @var string $date
 * @var string $permalink
 * @var string $thumbnail
 * @var string $author
 * @var string $category
 * @var string $reading_time
 */

$title        = $title ?? __('Bài viết LED Mofan', 'ledmofan');
$category     = wp_strip_all_tags($category ?? __('Tin tức', 'ledmofan'));
$permalink    = $permalink ?? '#';
$thumbnail    = $thumbnail ?? '';
$author       = $author ?? __('Ban biên tập', 'ledmofan');
$date         = $date ?? date_i18n('d/m/Y');
$excerpt      = $excerpt ?? '';
$reading_time = $reading_time ?? '';
$theme_uri    = get_template_directory_uri();

if ($reading_time === '') {
    $word_count = str_word_count(wp_strip_all_tags($excerpt));
    $reading_time = max(2, (int) ceil(max(1, $word_count) / 120)) . ' ' . __('phút đọc', 'ledmofan');
}

$excerpt = $excerpt ?: __('Góc nhìn biên tập từ LED Mofan Journal.', 'ledmofan');
$insight_chips = [__('Phân tích', 'ledmofan'), __('Ứng dụng', 'ledmofan'), __('Checklist', 'ledmofan')];
?>

<article class="group relative mx-auto flex w-full max-w-[430px] min-h-[390px] md:min-h-[420px] flex-col overflow-hidden rounded-[1.35rem] md:rounded-[1.75rem] border border-white/80 bg-white/85 shadow-[0_18px_55px_rgba(15,23,42,0.08)] backdrop-blur-xl transition-all duration-500 hover:-translate-y-1 hover:border-white hover:bg-white hover:shadow-[0_28px_70px_rgba(15,23,42,0.13)]">
  <div class="pointer-events-none absolute -inset-px rounded-[1.35rem] md:rounded-[1.75rem] bg-gradient-to-br from-[#8DC63F]/15 via-transparent to-[#13B5EA]/20 opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
  <div class="pointer-events-none absolute -right-24 -top-24 h-56 w-56 rounded-full bg-[#13B5EA]/10 blur-3xl"></div>

  <div class="relative">
    <div data-news-card-image class="relative aspect-[16/10] overflow-hidden bg-slate-950 shadow-inner">
      <?php if (!empty($thumbnail)): ?>
        <img
          src="<?php echo esc_url($thumbnail); ?>"
          alt="<?php echo esc_attr($title); ?>"
          width="430"
          height="268"
          class="absolute inset-0 h-full w-full object-cover object-center brightness-[1.02] contrast-[1.03] saturate-[1.1] transition-transform duration-700 group-hover:scale-105"
          loading="lazy"
          decoding="async"
          onerror="this.onerror=null; this.src='<?php echo esc_url(get_template_directory_uri() . '/assets/images/services-hero.webp'); ?>';"
        />
      <?php else: ?>
        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#0A192F] via-[#0E294A] to-[#13B5EA]/40">
          <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-[#13B5EA] backdrop-blur">
            <i class="ph-bold ph-newspaper-clipping text-3xl" aria-hidden="true"></i>
          </div>
        </div>
      <?php endif; ?>
      <div class="absolute inset-0 bg-gradient-to-t from-black/18 via-black/0 to-black/8"></div>
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_18%_16%,rgba(19,181,234,0.12),transparent_34%)]"></div>
      <a href="<?php echo esc_url($permalink); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr($title); ?>"></a>

      <div class="absolute left-3 top-3 right-3 z-20 flex items-start justify-between gap-2">
        <span class="max-w-[78%] truncate rounded-full bg-mofan-cyan px-2.5 py-1 text-[8px] font-black uppercase tracking-wider text-mofan-dark shadow-sm md:text-[9px]">
          <?php echo esc_html($category); ?>
        </span>
        <a href="<?php echo esc_url($permalink); ?>" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/80 bg-white/95 text-slate-800 shadow-md transition-all hover:bg-mofan-cyan hover:text-mofan-dark" aria-label="<?php echo esc_attr($title); ?>">
          <i class="ph-bold ph-arrow-up-right text-sm" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div>

  <div class="relative flex flex-1 flex-col p-4 md:p-5">
    <div class="relative z-10 flex flex-wrap items-center gap-1.5">
      <span class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-slate-50 px-2 py-1 text-[8px] font-bold uppercase tracking-wider text-slate-600">
        <i class="ph-bold ph-calendar-blank text-mofan-cyan" aria-hidden="true"></i>
        <?php echo esc_html($date); ?>
      </span>
      <span class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-slate-50 px-2 py-1 text-[8px] font-bold uppercase tracking-wider text-slate-600">
        <i class="ph-bold ph-clock text-mofan-cyan" aria-hidden="true"></i>
        <?php echo esc_html($reading_time); ?>
      </span>
    </div>

    <h3 class="relative z-10 mt-3 line-clamp-3 text-base font-black leading-tight text-slate-900 transition-colors duration-300 group-hover:text-mofan-cyan md:text-[19px]">
      <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
    </h3>

    <p class="relative z-10 mt-2 line-clamp-2 text-[12px] font-medium leading-relaxed text-slate-500">
      <?php echo esc_html($excerpt); ?>
    </p>

    <div class="relative z-10 mt-3 flex flex-wrap gap-1.5">
      <?php foreach ($insight_chips as $chip): ?>
        <span class="rounded-full border border-slate-200/80 bg-slate-50/90 px-2 py-1 text-[8px] font-bold uppercase tracking-wider text-slate-500">
          <?php echo esc_html($chip); ?>
        </span>
      <?php endforeach; ?>
    </div>

    <a href="<?php echo esc_url($permalink); ?>" class="relative z-10 mt-auto flex items-center justify-between gap-4 border-t border-slate-200/70 pt-3 text-[10px] font-black uppercase tracking-wider text-mofan-cyan transition-colors hover:text-mofan-dark">
      <span><?php _e('Đọc bài viết', 'ledmofan'); ?></span>
      <span class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-700 transition-all group-hover:border-mofan-cyan group-hover:bg-mofan-cyan group-hover:text-mofan-dark group-hover:shadow-md">
        <i class="ph-bold ph-arrow-up-right text-sm transition-transform duration-300 group-hover:rotate-12"></i>
      </span>
    </a>
  </div>
</article>
