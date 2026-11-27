# Yahoo 360 — Hệ sinh thái Blog Cá nhân trên Saola Framework

Ứng dụng web blog cá nhân & mạng xã hội phong cách **Yahoo! 360°** (2005–2009) và **Yahoo! 360° Plus** (2008–2013), xây dựng trên **Laravel 13** và **Saola Framework** (Single-Source `.sao` SSR + Claim DOM Hydration SPA).

- **Tài liệu nghiên cứu lịch sử & ánh xạ tính năng:** [YAHOO_360_RESEARCH.md](docs/research/YAHOO_360_RESEARCH.md)

---

## Tính năng chính (MVP)

- **Tài khoản & Trang 360 cá nhân (`/u/{username}`):** Ảnh đại diện (tải lên tối đa 2 MB), tên hiển thị, khẩu hiệu, giới thiệu "About Me", nơi ở, ngày sinh, giới tính và bố cục 2 cột Web 2.0 đặc trưng.
- **Blast:** Dòng trạng thái nhanh (tối đa 150 ký tự) kèm biểu tượng cảm xúc và liên kết tùy chọn, hiển thị nổi bật trên trang cá nhân và bảng tin bạn bè.
- **Blog & Trình soạn thảo Rich-Text:** Soạn thảo trực quan (`contenteditable` với in đậm, nghiêng, gạch chân, gạch ngang, tiêu đề H2, trích dẫn, danh sách, chèn liên kết, chèn ảnh, chọn màu chữ), lọc HTML an toàn phía server (`mews/purifier`), gắn tâm trạng (`mood`), thẻ (`tags`), lượt xem theo phiên và **RSS 2.0** công khai (`/u/{username}/rss`).
- **Phân quyền bài viết nhất quán:** `public` (mọi người), `friends` (bạn bè đã chấp nhận), `private` (chỉ chủ blog) — áp dụng đồng bộ trên trang chi tiết, danh sách blog, trang cá nhân, bảng tin và RSS qua `PostPolicy` + scope `visibleTo(?User)`.
- **Bình luận:** Bật/tắt bình luận theo từng bài, giới hạn tần suất (10 bình luận/phút), tác giả bình luận hoặc chủ blog được xóa.
- **Bạn bè & Khách ghé thăm:** Gửi/chấp nhận/từ chối/hủy kết bạn (`/ban-be`), lưới 12 bạn bè trên trang 360, ghi nhận tự động tối đa 10 khách đã đăng nhập ghé thăm gần đây.
- **Lists (Danh sách sở thích):** Quản lý danh sách Sách, Phim, Âm nhạc, Sở thích khác tại `/cai-dat` và hiển thị bên cột trái trang 360.
- **6 Giao diện (Themes) bằng CSS Variables:** `classic` (tím/xanh cổ điển), `hong` (hồng pastel), `xanh-la` (xanh lá), `dem` (tối), cùng 2 theme Plus (`hoang-hon`, `bien`).

---

## Cài đặt & Chạy Local

Yêu cầu: **PHP 8.3+** (đã kiểm trên PHP 8.4.1), **Composer 2**, **Node.js 20+/22+**.

```bash
cd yahoo-360

# 1. Cài đặt thư viện backend & frontend
composer install
npm install

# 2. Tạo file cấu hình môi trường & SQLite database
cp .env.example .env
touch database/database.sqlite
php artisan key:generate

# 3. Liên kết thư mục lưu trữ ảnh đại diện & chạy migration + dữ liệu mẫu
php artisan storage:link
php artisan migrate:fresh --seed

# 4. Chạy dev server (Laravel :8360 + Vite watcher)
DEV_PORT=8360 npm run dev
```

Mở trình duyệt tại: `http://127.0.0.1:8360`

### Kiểm tra chất lượng & Build

```bash
npm run check       # Biên dịch toàn bộ .sao -> Blade & TS + kiểm tra tsc --noEmit
php artisan test    # Chạy toàn bộ Pest unit & feature tests
npm run test:unit   # Chạy Vitest unit tests phía client
npm run build       # Đóng gói production bundle (web)
```

---

## Tài khoản Demo (`DatabaseSeeder`)

Mật khẩu chung cho tất cả tài khoản demo: **`password123`**

| Username | Email | Vai trò / Ghi chú | Theme | Plus |
|---|---|---|---|---|
| `demo` | `demo@yahoo360.local` | Tài khoản chính (có bài public, friends, private, lists, visitors) | `classic` | Có |
| `hoa` | `hoa@yahoo360.local` | Bạn của `demo` | `hong` | Không |
| `minh` | `minh@yahoo360.local` | Bạn của `demo` | `xanh-la` | Không |
| `lan` | `lan@yahoo360.local` | Có lời mời kết bạn đang chờ gửi tới `demo` | `dem` | Không |

---

## Bảng Routes chính

| Method | Đường dẫn | Mô tả | Yêu cầu đăng nhập |
|---|---|---|---|
| `GET` | `/` | Trang giới thiệu (khách) / Bảng tin bạn bè & form Blast (đã đăng nhập) | Không |
| `GET/POST` | `/dang-ky` | Đăng ký tài khoản 360 mới | Khách |
| `GET/POST` | `/dang-nhap` | Đăng nhập bằng username hoặc email (route name `login`) | Khách |
| `POST` | `/dang-xuat` | Đăng xuất & hủy session | Có |
| `GET` | `/u/{username}` | Trang 360 cá nhân (Blast, About, bài viết, bạn bè, khách thăm, Lists) | Không |
| `GET` | `/u/{username}/blog` | Danh sách bài blog phân trang, lọc `?tag=` | Không |
| `GET` | `/u/{username}/blog/{id}-{slug}` | Chi tiết bài viết & bình luận | Theo `visibility` |
| `GET` | `/u/{username}/rss` | RSS 2.0 (chỉ bài `public`) | Không |
| `GET` | `/viet-bai` | Trình soạn thảo viết bài mới | Có |
| `POST` | `/blog` | Lưu bài viết mới | Có |
| `GET` | `/blog/{id}/sua` | Trình soạn thảo chỉnh sửa bài | Chủ bài |
| `PUT/DELETE` | `/blog/{id}` | Cập nhật hoặc xóa mềm bài viết | Chủ bài |
| `POST` | `/blog/{id}/binh-luan` | Thêm bình luận (giới hạn 10 lần/phút) | Có |
| `DELETE` | `/binh-luan/{id}` | Xóa bình luận | Tác giả / Chủ bài |
| `POST` | `/blast` | Cập nhật dòng trạng thái Blast | Có |
| `GET` | `/ban-be` | Quản lý danh sách bạn bè & lời mời kết bạn | Có |
| `POST` | `/ban-be/{username}` | Gửi lời mời kết bạn | Có |
| `POST` | `/ban-be/{id}/chap-nhan` | Chấp nhận lời mời kết bạn | Người nhận |
| `DELETE` | `/ban-be/{id}` | Từ chối / hủy lời mời / hủy kết bạn | Hai phía |
| `GET/PUT` | `/cai-dat` | Cập nhật hồ sơ, avatar, ảnh bìa, theme & Lists | Có |
| `GET/PUT` | `/cai-dat-blog` | Cài đặt trang blog cá nhân (tiêu đề, mô tả, chữ ký, bố cục 2–3 cột, font chữ, hoa văn nền, ẩn/hiện module, hộp tùy biến, hộp nhạc, mặc định viết bài & kích hoạt Plus) | Có |

---

## Mô hình dữ liệu

| Bảng | Mục đích |
|---|---|
| `users` | Tài khoản + trường mở rộng 360 (`username`, `display_name`, `avatar_path`, `tagline`, `about`, `location`, `birthday`, `gender`, `theme`, `is_plus`, `header_image_path`, `blog_title`, `blog_description`, `blog_signature`, `blog_layout`, `blog_font`, `blog_bg_pattern`, `posts_per_page`, `default_visibility`, `default_allow_comments`, `blog_modules`) |
| `blasts` | Trạng thái ngắn (`user_id`, `content`, `icon`, `link`) |
| `posts` | Bài viết blog (`user_id`, `title`, `slug`, `content_html`, `excerpt`, `visibility`, `mood`, `allow_comments`, `view_count`, `published_at`, `deleted_at`) |
| `tags`, `post_tag` | Thẻ phân loại bài viết nhiều-nhiều |
| `comments` | Bình luận bài viết (`post_id`, `user_id`, `content`, `deleted_at`) |
| `friendships` | Quan hệ bạn bè (`requester_id`, `addressee_id`, `status`: `pending` / `accepted`) |
| `profile_visits` | Lịch sử khách đã đăng nhập ghé thăm (`profile_user_id`, `visitor_id`, `visited_at`) |
| `user_lists` | Danh sách sở thích JSON theo loại (`books`, `movies`, `music`, `other`) |

---

## Chế độ Yahoo 360 Plus

Tài khoản có `is_plus = true` được mở khóa 2 giao diện nâng cao (`hoang-hon`, `bien`) và chức năng tải ảnh bìa đầu trang (`header_image_path`) trong `/cai-dat`. Quản trị viên bật/tắt trạng thái Plus qua Artisan CLI:

```bash
php artisan y360:plus <username> on
php artisan y360:plus <username> off
```

---

## Lộ trình Phase 2 (Backlog)

- **Album ảnh cá nhân:** Tải lên nhiều ảnh, chia theo album và nhúng trực tiếp vào bài viết.
- **Nhóm bạn bè (Friend Groups):** Phân nhóm Gia đình, Bạn thân, Danh sách hạn chế và phân quyền bài viết theo nhóm.
- **Lưu bút (Testimonials / Guestbook) & Thông báo:** Lời nhắn trên tường cá nhân và trung tâm thông báo khi có bình luận/lời mời kết bạn mới.
- **Quản trị qua `saola/admin`:** Quản lý bài viết, bình luận, người dùng và bật/tắt Plus từ giao diện backoffice.
- **Hạ tầng triển khai:** Tích hợp PostgreSQL, Redis và container dùng chung trong hệ sinh thái `saolabs`.
