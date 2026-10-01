<?php
/**
 * Reusable Button Component
 *
 * @var string $text
 * @var string $type
 * @var string $url
 * @var string $target
 * @var string $class
 */

$text        = $text ?? __('Nhấp vào đây', 'ledmofan');
$type        = $type ?? 'primary';
$url         = $url ?? '#';
$target      = $target ?? '_self';
$extra_class = $class ?? '';

$base_classes = 'inline-flex items-center justify-center font-semibold rounded-lg text-sm transition-all duration-200 focus:outline-none';

$type_classes = [
    'primary'   => 'bg-gradient-to-r from-mofan-cyan to-mofan-blue text-white shadow-md shadow-mofan-cyan/25 hover:opacity-95 transform hover:-translate-y-0.5 px-6 py-3',
    'secondary' => 'bg-slate-800 text-white border border-slate-700 hover:bg-slate-700/80 px-6 py-3',
    'outline'   => 'bg-transparent text-slate-700 border border-slate-300 hover:border-mofan-cyan hover:text-mofan-cyan px-6 py-3',
    'glow'      => 'bg-transparent text-mofan-cyan border border-mofan-cyan/40 hover:bg-cyan-50 px-6 py-3'
];

$classes = $base_classes . ' ' . ($type_classes[$type] ?? $type_classes['primary']) . ' ' . $extra_class;
?>

<a href="<?php echo esc_url($url); ?>" 
   target="<?php echo esc_attr($target); ?>" 
   class="<?php echo esc_attr($classes); ?>">
  <?php echo esc_html($text); ?>
</a>
