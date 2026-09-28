# LED Mofan Visual Standard

Tài liệu quy chuẩn visual cho hệ thống theme `ledmofan`. Khi thiết kế section, component hoặc page mới, tuân thủ nghiêm ngặt hệ token và quy tắc dưới đây.

## Brand Palette & Design Tokens

| Vai trò | Token Tailwind | CSS variable | Hex | Cách dùng |
| --- | --- | --- | --- | --- |
| Nền tối chủ đạo | `mofan-dark`, `brand-dark` | `--mofan-dark` | `#111B24` | Header, Footer, Hero Shell, CTA Panel, Nền tương phản cao |
| Cyan kỹ thuật | `mofan-cyan`, `brand-cyan` | `--mofan-cyan` | `#2DAFC9` | Primary CTA, Icon, Active state, Đường dẫn thị giác |
| Xanh lá hiệu năng | `mofan-green`, `brand-green` | `--mofan-green` | `#8CCA40` | Accent phụ, Status badge, Tiêu chí kiểm định, Highlight |
| Đỏ cảnh báo / Micro | `mofan-red`, `brand-red` | `--mofan-red` | `#C93345` | Badge sale số lượng ít, Hot deal, Notification |
| Nền sáng ứng dụng | `mofan-surface`, `brand-surface` | `--mofan-surface` | `#F6F8F7` | Nền trang tổng thể, section sản phẩm / bài viết sáng |
| Mực chữ tối | `mofan-ink`, `brand-text` | `--mofan-ink` | `#111B24` | Heading/body chữ trên nền sáng |
| Chữ phụ mờ | `mofan-muted`, `brand-muted` | `--mofan-muted` | `#64748B` | Mô tả phụ, meta thời gian, thông số phụ |

## Typography

- **Heading & Chỉ số kỹ thuật:** `font-heading` (`Barlow Condensed`, sans-serif) - Tracking rộng, đậm, kỹ thuật.
- **Body & Giao diện:** `font-sans` (`Be Vietnam Pro`, sans-serif) - Dễ đọc, hiện đại, tối ưu màn hình số.

## Utility Classes

- `mofan-brand-shell`: Nền tối kỹ thuật `#111B24` với đường viền tinh tế, dùng cho Header và Footer.
- `mofan-brand-panel`: Nền tối sâu với gradient vi lượng Cyan & Green cho Hero, Báo giá, và CTA Section.
- `mofan-brand-panel-soft`: Biến thể panel dịu hơn cho sidebar hoặc card công nghệ.
- `mofan-accent-line`: Dải gradient vi lượng mảnh (Cyan -> Green) phân tách cấu trúc.
- `mofan-tech-grid`: Lưới module kỹ thuật mờ ảo tạo chiều sâu không gian hiển thị LED.

## Core Rules

1. **Không sử dụng hoa văn truyền thống, trống đồng Đông Sơn hay màu đỏ cung đình cũ.** Định vị LED Mofan là thương hiệu công nghệ module hiện đại, chuẩn xác, vững chắc.
2. **Nền tối chủ đạo:** Sử dụng `#111B24` kết hợp điểm nhấn Cyan (`#2DAFC9`) và Green (`#8CCA40`).
3. **Card nội dung trên nền sáng:** Sử dụng nền trắng tinh khôi bo tròn `rounded-2xl` hoặc `rounded-3xl`, viền mảnh `border-slate-200/80`, đổ bóng mềm.
4. **Tỷ lệ hình ảnh:** Tối ưu tỷ lệ 16:9 cho hình ảnh bài viết và hình ảnh module màn hình LED thực tế.
5. **Đường viền & Góc bo:** Sử dụng bán kính bo góc hiện đại `rounded-2xl`, nút bấm bo tròn tinh tế hoặc `rounded-xl`.

## Component Recipes

### Technical Panel (Dark Hero / CTA)
```html
<section class="relative rounded-3xl mofan-brand-panel border border-white/10 text-white overflow-hidden p-8 lg:p-12">
  <div class="absolute inset-0 mofan-tech-grid opacity-30 pointer-events-none"></div>
  <div class="relative z-10">
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-mofan-cyan/15 text-mofan-cyan border border-mofan-cyan/30">
      GIẢI PHÁP MODULE CHUẨN KỸ THUẬT
    </span>
    <h2 class="font-heading text-3xl lg:text-5xl font-black uppercase tracking-tight mt-3 text-white">
      Màn Hình LED Mofan
    </h2>
  </div>
</section>
```

### White Content Card
```html
<article class="rounded-2xl border border-slate-200/80 bg-white shadow-sm hover:shadow-md transition-all duration-300 p-6">
  <!-- Content -->
</article>
```
