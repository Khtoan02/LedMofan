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

$base_classes = 'inline-flex items-center justify-center font-semibold rounded-lg text-sm transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent-cyan focus-visible:ring-offset-2';

$type_classes = [
    'primary'   => 'bg-gradient-to-r from-accent-cyan to-accent-green text-white shadow-glow-cyan hover:shadow-cyan-500/30 transform hover:-translate-y-0.5 px-6 py-3',
    'secondary' => 'bg-slate-800 text-white border border-slate-700 hover:bg-slate-700/80 px-6 py-3',
    'outline'   => 'bg-transparent text-slate-200 border border-white/10 hover:border-accent-cyan hover:text-accent-cyan px-6 py-3',
    'glow'      => 'bg-transparent text-accent-cyan border border-accent-cyan/30 hover:bg-accent-cyan/10 px-6 py-3 led-glowing'
];

$classes = $base_classes . ' ' . ($type_classes[$type] ?? $type_classes['primary']) . ' ' . $extra_class;
$rel = ($target === '_blank') ? 'rel="noopener noreferrer"' : '';
?>

<a href="<?php echo esc_url($url); ?>" 
   target="<?php echo esc_attr($target); ?>" 
   <?php echo $rel; ?>
   class="<?php echo esc_attr($classes); ?>">
  <?php echo esc_html($text); ?>
</a>
