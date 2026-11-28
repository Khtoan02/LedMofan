# HƯỚNG DẪN QUY CHUẨN THIẾT KẾ HEADER LED MOFAN

Tài liệu này tổng hợp toàn bộ các quy chuẩn về thiết kế Header thương hiệu **LED Mofan**.

---

## 🎨 1. Bảng Màu Thương Hiệu (Brand Palette)

Header LED Mofan sử dụng hệ màu tối công nghệ cao kết hợp điểm nhấn Cyan & Green:

| Thành Phần | Token Tailwind | Giá trị Hex / Gradient |
| :--- | :--- | :--- |
| **Nền Shell Chính** | `bg-mofan-dark` | `#111B24` (Charcoal đậm công nghệ) |
| **Đường Accent Line** | `mofan-accent-line` | Gradient mảnh Cyan (`#2DAFC9`) sang Green (`#8CCA40`) |
| **Cyan Kỹ Thuật (Chính)**| `text-mofan-cyan` | `#2DAFC9` (CTA, Icon active, Hover) |
| **Green Hiệu Năng** | `text-mofan-green` | `#8CCA40` (Badge, trạng thái, highlight) |
| **Viền Phân Tách** | `border-white/10` | Đường kẻ mảnh 1px tinh tế |

---

## 📐 2. Nhận Diện Logo & Không Gian Kỹ Thuật

- **File Logo Chính**: `assets/images/ledmofanlogo.avif`
- **Kích thước hiển thị**: `180px - 220px`, tỷ lệ gốc, căn giữa thanh điều hướng
- **Định vị thẩm mỹ**: Hiện đại, tối giản, chuẩn xác. Tuyệt đối không sử dụng họa tiết phong kiến hoặc hoa văn trống đồng.

---

## 🗂️ 3. Mega Menu & Navigation

- **Font Chữ**:
  - Tiêu đề mục: `font-heading` (`Barlow Condensed`) - In hoa, dứt khoát, chuyên nghiệp.
  - Nội dung mô tả / menu con: `font-sans` (`Be Vietnam Pro`) - Rõ ràng, dễ đọc trên màn hình số.
- **Hiệu ứng Hover**: Chuyển màu `text-mofan-cyan` mượt mà với `transition-colors duration-200`.
- **Badge Danh mục**: Nền `bg-mofan-cyan/15`, viền `border-mofan-cyan/30`, chữ `text-mofan-cyan`.

---

## 📱 4. Mobile Bottom Navigation & Drawers

- **Thanh Bottom Bar cố định**: `bg-mofan-dark/95 backdrop-blur-md border-t border-white/10`
- **Icon Tabs (Phosphor Icons)**:
  - Tab Active: `text-mofan-cyan scale-105`
  - Tab Inactive: `text-white/70 hover:text-white`
- **Drawer Panels**: Mở từ dưới lên (`translate-y-full` -> `translate-y-0`) với nền `bg-mofan-dark` và lưới module kỹ thuật `mofan-tech-grid`.
