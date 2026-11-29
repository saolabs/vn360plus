# VN 360plus — Hệ sinh thái Blog Cá nhân trên Saola Framework

Ứng dụng web blog cá nhân & mạng xã hội phong cách **Yahoo! 360°** (2005–2009) và **Yahoo! 360° Plus** (2008–2013), xây dựng trên **Laravel 13** và **Saola Framework** (Single-Source `.sao` SSR + Claim DOM Hydration SPA).

- **Tài liệu nghiên cứu lịch sử & ánh xạ tính năng:** [YAHOO_360_RESEARCH.md](docs/research/YAHOO_360_RESEARCH.md)

---

## Tính năng chính (Yahoo! 360° & 360° Plus Architecture)

- **Tách biệt Platform Shell & User Blog Canvas:** Toàn bộ điều hướng hệ thống, xác thực và thanh công cụ bảo vệ (`.platform-shell`, `.platform-protected-island`) được cô lập hoàn toàn khỏi vùng trang trí của chủ blog (`#blog-canvas`) bằng **AST Selector Prefixing + CSS `@scope` (Donut Scoping)**.
- **Cổng thông tin đa cột 5 mẫu & Kéo thả Bố trí (`PortalLayoutEditor`):** Hỗ trợ đầy đủ 5 cấu trúc 2–3 cột (`2col_narrow_wide`, `2col_wide_narrow`, `3col_narrow_wide_narrow`, `3col_narrow_narrow_wide`, `3col_wide_narrow_narrow`) lưu trong `layout_schema` JSON kèm lịch sử hoàn tác (`layout_revisions`). Chế độ **Bố trí** cho phép kéo thả trực tiếp thanh tiêu đề `.ycntmod .rctop`, có Drag Shim, điều hướng bàn phím/di động, công tắc ẩn tiêu đề (`hide_title`), tạo tối đa **10 module Tự Thiết Kế** (`custom_rich`) và gắn đường dẫn blog tùy biến `/{slug}`.
- **Visual Theme Editor (22 Theme) & Custom CSS Sandbox (`CssAstSanitizer`):**
  - **Tầng 1 (Visual Editor + Live Preview):** 22 bộ theme dựng sẵn kèm bảng màu Design Tokens, độ mờ hộp (`backdrop-filter`, opacity), ảnh nền cố định/cuộn, bộ chọn con trỏ chuột an toàn nội bộ (tải ảnh con trỏ ≤ 32×32px).
  - **Tầng 2 (AST CSS Sandbox):** Bộ tách từ & AST parser chuẩn loại bỏ comment/Unicode escape, chặn `@import`, `@font-face`, selector đọc thuộc tính nhạy cảm (`[value^=...]`), `expression()`, `z-index > 50`, `position` và giới hạn mọi `url(...)` về kho ảnh nội bộ.
- **Trình soạn thảo Khối JSON AST (`BlockEditor`) & Chế độ HTML:** Lưu bài viết và nội dung module tự thiết kế dưới dạng JSON AST (render thoát chuỗi `e()` tuyệt đối an toàn XSS/mXSS), hỗ trợ **Highlight this blog entry**, **Thư mục phân loại (Folders)**, lọc theo tháng/thẻ/từ khóa, **RSS 2.0** và kiểm duyệt tệp tải lên bằng **magic bytes** kèm lưu `width`/`height` chống CLS.
- **Trình phát nhạc nền bền vững hậu-Flash (`PersistentAudioDock`):** Hoạt động xuyên suốt khi chuyển trang con (`/{slug}`, `/blog`, `/guestbook`, `/profile`) qua mô hình **Opt-In Ambient Dock** + **Media Session API** + Web Audio API equalizer, hỗ trợ 4 nguồn hợp pháp (tải file MP3/OGG/WAV, Spotify Embed, SoundCloud Widget, YouTube IFrame API ≥ 220×200px).
- **Mạng xã hội 360° Plus:** **Blast 6 sắc thái** (`spoken`, `yell`, `whisper`, `thought`, `for_sale`, `quote`), **Sổ lưu bút** (`/{slug}/guestbook` có tin nhắn riêng tư), **Blog yêu thích**, **Bộ đếm Pageviews & người đang trực tuyến**, nút **Báo cáo vi phạm** trong vùng bảo vệ và công cụ **Export toàn bộ Blog (.ZIP)** (JSON + HTML + Markdown + CSS).

---

## Cài đặt & Chạy Local

Yêu cầu: **PHP 8.3+** (đã kiểm trên PHP 8.4.1), **Composer 2**, **Node.js 20+/22+**, **PostgreSQL** (extension `pdo_pgsql`).

Tạo trước một user và hai database trong PostgreSQL: `vn360plus` (chạy) và `vn360plus_testing` (test), rồi điền `DB_PORT`, `DB_PASSWORD` trong `.env` (mẫu dùng cổng 5433).

```bash
cd vn360plus

# 1. Cài đặt thư viện backend & frontend
composer install
npm install

# 2. Tạo file cấu hình môi trường, rồi điền thông tin PostgreSQL
cp .env.example .env
php artisan key:generate

# 3. Liên kết thư mục lưu trữ ảnh đại diện & chạy migration + dữ liệu mẫu
php artisan storage:link
php artisan migrate:fresh --seed
php artisan admin:lang:sync          # nhãn khu quản trị
php artisan y360:role demo admin     # cấp quyền quản trị cho một tài khoản

# 4. Chạy dev server (Laravel :8360 + Vite watcher)
DEV_PORT=8360 npm run dev
```

Mở trình duyệt tại: `http://127.0.0.1:8360`

### Kiểm tra chất lượng & Build

```bash
npm run check       # Biên dịch toàn bộ .sao -> Blade & TS + kiểm tra tsc --noEmit
php artisan test    # Chạy toàn bộ Pest unit & feature tests
npm run test:unit   # Chạy Vitest unit tests phía client
npm run build:all   # Đóng gói production bundle (web + admin)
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

Ngoài bốn tài khoản trên, `CommunityDemoSeeder` thêm 10 blogger hư cấu (`thanhtung`, `banhmi`, `codedem`, `mocmien`, `nangchieu`, `phimcu`, `giotsuong`, `sanco`, `guitarmoc`, `ongnoi`), cùng mật khẩu, kèm ảnh đại diện vẽ tại chỗ. Nạp riêng:

```bash
php artisan db:seed --class=CommunityDemoSeeder
```

### Blogger nổi bật

Blog biên tập viên chọn (`y360:featured` hoặc Admin → Trang Cộng đồng) đứng trước. Các chỗ còn lại dành cho blogger đạt **đủ** tiêu chí trong 30 ngày: từ 2 bài công khai, 3 lượt người khác bình luận, 100 lượt xem (tối đa 100 mỗi bài, không tính tác giả tự xem), có ảnh đại diện và câu giới thiệu. Các mức chỉnh ở `config/yahoo360.php` (khóa `featured`).

---

## Khu quản trị (`/admin`)

| Vai trò | Được làm |
|---|---|
| Quản trị | Mọi màn: nội dung, người dùng, media, ngôn ngữ, thiết lập Website và Hệ thống |
| Biên tập viên | Bài viết, bình luận, báo cáo blog, trang Cộng đồng |

```bash
php artisan y360:role <username> admin    # hoặc editor, none (gỡ quyền); chạy lại sau khi thêm quyền mới
```

- Bài **riêng tư** và bình luận trong đó không hiện ở khu quản trị.
- Bài và bình luận chỉ được gỡ vào thùng rác và khôi phục, không sửa nội dung.
- Thiết lập đã nối ra website: tên, mô tả, bản quyền, logo, favicon, SEO, PWA, **Mã nhúng**, chế độ bảo trì; thông tin doanh nghiệp, liên hệ, mạng xã hội và chính sách ở chân trang; múi giờ, định dạng ngày giờ khi hiển thị; số mục mỗi trang cho bảng tin bạn bè (số bài mỗi trang của blog do chủ blog chọn).
- Mã nhúng chạy nguyên văn trên trang web, chỉ cấp quyền thiết lập hệ thống cho người tin cậy.
- Tắt khu quản trị bằng `SAOLA_ADMIN_ENABLED=false`. Bảng vai trò khai ở `app/Support/Staff.php`.
- Đổi mật khẩu các tài khoản demo trước khi đưa lên mạng: mật khẩu đó nằm công khai trong README này.

---

## Kho giao diện, hướng dẫn CSS và chat

- `/kho-giao-dien`: mẫu ở `resources/themes-gallery/*.css`; thêm tệp mới là có thêm mẫu. `?mode=preview&theme=<mã>` trên một blog là xem thử, không lưu (`theme=draft`: CSS vừa dán).
- `/huong-dan-css`: nội dung ở `resources/docs/huong-dan-css.md`, tải được để đưa cho AI.
- Chat giữa bạn bè cho Buzz! Messenger: [docs/CHAT_API.md](docs/CHAT_API.md). Gồm API và socket (Laravel Reverb, cổng 8361).

Lần đầu cài: đặt `BROADCAST_CONNECTION=reverb` và tự sinh ba giá trị `REVERB_APP_ID`, `REVERB_APP_KEY`, `REVERB_APP_SECRET` trong `.env`. `npm run dev` chạy kèm socket (`npm run dev:socket` nếu chỉ cần socket). Trên máy chủ thật: giữ `php artisan reverb:start` bằng supervisor, đưa ra ngoài qua proxy `wss` (khi đó `REVERB_HOST`/`REVERB_PORT=443`/`REVERB_SCHEME=https`), và `php artisan reverb:restart` sau mỗi lần deploy.

---

## Kết nối bạn bè và mật khẩu

- Thông báo (`/thong-bao`): bình luận, trả lời bình luận, trả lời Blast, lưu bút, lời mời và đồng ý kết bạn. Suy ra từ dữ liệu sẵn có, chỉ lưu mốc đã xem.
- Trả lời Blast (`/blast/{id}`), thanh mặt cười ở các ô bình luận, lưu bút, trả lời và trình soạn bài.
- Nhóm bạn (Gia đình, Bạn thân) và quyền xem bài theo nhóm; sổ đen ở `/ban-be`.
- Quên mật khẩu (`/quen-mat-khau`) và đổi mật khẩu ở Tùy chọn. Máy phát triển dùng `MAIL_MAILER=log` (thư nằm trong `storage/logs`); chạy thật cần cấu hình SMTP và đặt đúng `APP_URL`.

## Bài viết và ảnh

- Video: link YouTube đứng riêng một dòng trong bài thành khung xem (`youtube-nocookie.com`); video giới thiệu đặt ở Tùy chọn, hiện ở trang hồ sơ.
- Trích dẫn: nút trên bài công khai của người khác, mở trình soạn có sẵn đoạn trích; nguồn lưu ở `posts.quoted_post_id`.
- Ảnh: mỗi ảnh có trang riêng và lời bình; quyền xem đặt theo album. Quyền này chỉ chặn hiển thị, ai có địa chỉ tệp trong `/storage` vẫn mở được.
- Thống kê blog: hôm nay, hôm qua, tổng lượt ghé, bài viết, lời bình, hình ảnh.

## Cộng đồng mở rộng

- Nhóm sở thích (`/nhom`): ai cũng đọc được, thành viên đăng chủ đề và trả lời; chủ nhóm và biên tập viên xóa được.
- Lời giới thiệu từ bạn bè ở trang hồ sơ, hiện sau khi chủ hồ sơ duyệt.
- Đánh giá (`/danh-gia`): phim, sách, nhạc, quán, sản phẩm, chấm 1–5 sao.
- Trạng thái trực tuyến (hoạt động trong 5 phút), chỉ bạn bè thấy, tắt được ở Tùy chọn.
- Mặt cười Yahoo! Messenger: gõ mã (`:)`, `=))`) hoặc chọn từ bảng. Ảnh và bảng mã (`resources/saola/web/app/services/emoticons.json`) lấy từ buzz-messenger; đây là hình của Yahoo, cân nhắc bản quyền trước khi công khai.
- Ảnh trang chủ trong `public/static/saola/decor/classic/` lấy từ bản lưu 2011 của vn.360plus.yahoo.com trên Wayback Machine; cũng là hình của Yahoo.

## Bảng Routes chính

| Method | Đường dẫn | Mô tả | Yêu cầu đăng nhập |
|---|---|---|---|
| `GET` | `/` | Trang giới thiệu (khách) / Bảng tin bạn bè & form Blast (đã đăng nhập) | Không |
| `GET` | `/cong-dong` | Trang Cộng đồng (cũng là trang chủ của khách): Blog mỗi ngày, Blogger nổi bật, Bài mới nhất, Biên tập viên, Chủ đề nóng, tìm kiếm | Không |
| `GET/POST` | `/dang-ky` | Đăng ký tài khoản 360 mới | Khách |
| `GET/POST` | `/dang-nhap` | Đăng nhập bằng username hoặc email (route name `login`) | Khách |
| `POST` | `/dang-xuat` | Đăng xuất & hủy session | Có |
| `GET` | `/{username}` | Trang 360° Plus đa cột cá nhân (hỗ trợ cả custom blog slug) | Không |
| `GET` | `/{username}/theme.css` | CSS Design Tokens + Custom CSS đã làm sạch AST & cô lập `@scope` | Không |
| `GET` | `/{username}/album` | Album ảnh, lọc `?album=` | Không |
| `POST/DELETE` | `/cai-dat-blog/album` · `/{id}` | Tải tối đa 10 ảnh (5MB/ảnh) · xóa ảnh | Chủ blog |
| `GET/POST` | `/{username}/guestbook` | Sổ lưu bút của blog (công khai & riêng tư) | POST: Có |
| `GET` | `/{username}/profile` | Trang Hồ sơ 360° & danh sách Blog yêu thích | Không |
| `GET` | `/{username}/blog` | Danh sách bài blog phân trang, lọc `?tag=`, `?folder=`, `?month=`, `?q=` | Không |
| `GET` | `/{username}/blog/{id}-{slug}` | Chi tiết bài viết (JSON AST / HTML sạch) & bình luận | Theo `visibility` |
| `GET` | `/{username}/rss` | RSS 2.0 (chỉ bài `public`) | Không |
| `POST/DELETE` | `/{username}/yeu-thich` | Thêm / bỏ Blog yêu thích | Có |
| `POST` | `/{username}/bao-cao` | Báo cáo vi phạm nằm trong vùng bảo vệ nền tảng | Không |
| `GET/PUT` | `/cai-dat-blog` | Blog Studio 6 tab (Thông tin, URL slug, Bố cục, 22 Theme, Custom CSS, Nhạc nền, Thư mục, Export) | Có |
| `PUT` | `/cai-dat-blog/layout` · `POST .../undo` | Lưu bố cục 5 mẫu & kéo thả module; hoàn tác revision trước | Có |
| `PUT` | `/cai-dat-blog/theme` | Lưu Visual Theme, Design Tokens & lọc AST Custom CSS | Có |
| `POST/PUT/DELETE` | `/cai-dat-blog/modules` | Thêm/sửa/ẩn/xóa tối đa 10 module Tự Thiết Kế (`custom_rich`) | Có |
| `POST/DELETE` | `/cai-dat-blog/folders` | Quản lý thư mục bài viết | Có |
| `PUT` | `/cai-dat-blog/audio` | Cấu hình trình phát nhạc 4 nguồn (Upload, Spotify, SoundCloud, YouTube) | Có |
| `POST` | `/cai-dat-blog/media` | Tải ảnh/âm thanh/con trỏ kiểm định bằng magic bytes | Có |
| `GET` | `/cai-dat-blog/export` | Tải gói sao lưu toàn bộ blog `.ZIP` (JSON/HTML/Markdown/CSS) | Có |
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
| `blogs`, `blog_modules`, `blog_themes` | Thực thể Blog Portal đa cột, `layout_preset` (5 mẫu), `layout_schema`, `audio_config`, danh sách module (`hide_title`, JSON AST), `design_tokens`, `raw_custom_css`, `sanitized_css` |
| `folders`, `guestbook_entries`, `favorite_blogs`, `layout_revisions`, `media_assets`, `blog_reports` | Thư mục bài viết, Sổ lưu bút, Blog yêu thích, lịch sử hoàn tác bố cục, metadata ảnh/âm thanh (`width`, `height`, magic bytes MIME) và báo cáo vi phạm |
| `blasts` | Trạng thái ngắn (`user_id`, `content`, `icon`, `mood_type`, `link`) |
| `posts` | Bài viết blog (`user_id`, `folder_id`, `title`, `slug`, `content_html`, `content_blocks`, `excerpt`, `visibility`, `mood`, `allow_comments`, `is_highlighted`, `view_count`, `published_at`, `deleted_at`) |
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

## Biên tập trang Cộng đồng

```bash
php artisan y360:featured <username> on        # chọn blogger nổi bật (off để bỏ)
php artisan y360:notice "Tiêu đề" --body="Nội dung" --url=/duong-dan   # đăng thông báo
php artisan y360:notice                        # liệt kê
php artisan y360:notice --delete=<id>          # xóa
```

---

## Lộ trình Phase 2 (Backlog)

- **Album ảnh (phần còn lại):** Bình luận trên ảnh, quyền xem theo album, chèn ảnh album vào bài viết.
- **Nhóm bạn bè (Friend Groups):** Phân nhóm Gia đình, Bạn thân, Danh sách hạn chế và phân quyền bài viết theo nhóm.
- **Lưu bút (Testimonials / Guestbook) & Thông báo:** Lời nhắn trên tường cá nhân và trung tâm thông báo khi có bình luận/lời mời kết bạn mới.
- **Quản trị qua `saola/admin`:** Quản lý bài viết, bình luận, người dùng và bật/tắt Plus từ giao diện backoffice.
- **Hạ tầng triển khai:** Tích hợp PostgreSQL, Redis và container dùng chung trong hệ sinh thái `saolabs`.

## Triển khai

`npm run deploy` (script `scripts/deploy.sh` chỉ giữ trên máy người triển khai, không có trong git) đưa commit đã push lên máy chủ trong `.deploy.env` (mẫu: `.deploy.env.example`): chạy test, build, sao lưu, rsync, migrate, khởi động lại Reverb và kiểm tra. `.env` production chỉ nằm trên máy chủ.
