# Saola — Laravel SPA Starter & Reference Implementation

> Hệ sinh thái Web SPA đời mới trên nền tảng Laravel 13 bởi SaoLabs Team.
> Viết một lần chạy đa nền tảng, kiến trúc phân tầng sạch, SSR + CSR đồng bộ.

Repo `saola/` đóng vai trò là **ứng dụng tham chiếu (starter & reference app)** chính thức của toàn bộ hệ sinh thái Saola. Tại đây, các nhà phát triển vừa có thể **tra cứu tài liệu kỹ thuật chuyên sâu**, vừa có thể **trực tiếp trải nghiệm và kiểm chứng cách toàn bộ hệ thống vận hành**.

---

## 🌟 Tổng Quan Kiến Trúc

Saola hợp nhất sức mạnh cơ sở dữ liệu, ORM, bảo mật của **Laravel 13** với trải nghiệm siêu mượt mà của **Single Page Application (SPA)** hiện đại:

- **Single AST Pipeline** — Một file `.sao` duy nhất được biên dịch song song ra Blade template (cho lần nạp đầu SSR) và JavaScript/TypeScript component (cho mọi tương tác CSR phía trình duyệt).
- **Claim DOM Hydration** — Client runtime không hủy hoặc dựng lại DOM do máy chủ trả về mà *nhận (claim)* các node qua hệ thống marker ổn định, gắn kết state và event tức thì.
- **Multi-Context Architecture** — Phân tách tường minh giữa **Web** (giao diện người dùng), **Admin** (bảng quản trị backoffice) và **API** (RESTful JSON).
- **Clean Module Pattern** — Mỗi module độc lập (Model Authenticatable, Repository pattern kế thừa core `BaseRepository`, Service kế thừa `ModuleService`, Form Requests, Policies).
- **Hệ thống Đa Ngôn Ngữ (i18n)** — Mảng seed PHP kết hợp Database Text Resolver động, tối ưu băng thông với header `X-Saola-Language` và dirty form guard.
- **Admin Panel Dùng Chung** — Tích hợp sẵn `saola/admin` với ResourceStore, Shared Renderer, mutation `_api` có khóa lạc quan (revision) và chống trùng (requestId), hỗ trợ 2 theme Classic & Material.

### Năm Mảnh Ghép Cốt Lõi

| Gói | Nền tảng | Vai trò chính |
|---|---|---|
| **saola/core** | Composer (PHP) | Kernel hệ thống, `System::context()`, base controllers, Authenticatable model, Repository pattern, ViewStorageManager marker SSR. |
| **saola/compiler** | Composer (PHP) | Trình biên dịch `.sao` thuần PHP AST. Emit đồng thời Blade và TS/JS, hỗ trợ directive trên thẻ `#if`, `#for`... |
| **@saolabs/builder** | npm (CLI) | CLI `sao-compile`, quét view, sinh registry, điều phối đa theme và tích hợp Vite bundler. |
| **@saolabs/client** | npm (Browser) | SPA runtime: Application container, Router, ViewManager, reactive state proxy, PageCache LRU, i18n runtime. |
| **saola/admin** | Composer + Published | Backoffice SPA hoàn chỉnh: ResourceStore, menu/list/form schema, mutation `_api`, Media Library, Settings. |

---

## 🚀 Bắt Đầu Nhanh

Khởi động môi trường phát triển local:

```bash
# Cài đặt thư viện backend & frontend
composer install
npm install

# Khởi chạy toàn bộ hệ thống (Laravel dev server + Vite + view compiler watcher)
npm run dev
# Mặc định ứng dụng chạy tại: http://127.0.0.1:8080
```

Kiểm tra và biên dịch:

```bash
npm run check       # Biên dịch toàn bộ view .sao sang Blade & TS + kiểm tra TypeScript (tsc)
npm run build       # Đóng gói production bundle
composer test       # Chạy 65 PHP Pest tests
npm test -- --run   # Chạy Vitest unit tests
```

---

## 📚 Tra Cứu Tài Liệu (Documentation)

Bạn có thể tra cứu tài liệu theo hai cách:

### 1. Tra cứu trực tiếp trên giao diện Web (`/docs`)
Khi chạy `npm run dev`, hãy mở trình duyệt tới:
👉 **`http://127.0.0.1:8080/docs`**

Giao diện tài liệu trực tuyến cung cấp mục lục điều hướng đầy đủ, tô màu cú pháp và giải thích chi tiết:
- [Tổng quan & Hợp đồng Runtime](/docs)
- [Cài đặt & Route đầu tiên](/docs/getting-started)
- [Kiến trúc hệ sinh thái 4 tầng & 3 vòng đời](/docs/architecture)
- [Cấu trúc file .sao & cú pháp view](/docs/sao-file)
- [Tham chiếu Directive (@)](/docs/directives)
- [Directive viết trên thẻ (#)](/docs/tag-directives)
- [Reactivity, State & Computed](/docs/reactivity)
- [Vòng đời View, Hydration & Markers](/docs/lifecycle)
- [Router SPA & Bộ đệm PageCache](/docs/router)
- [Quản trị Admin Panel (saola/admin)](/docs/admin)
- [Mô đun User & Phân quyền chuẩn](/docs/user-module)
- [Hệ thống Đa ngôn ngữ (i18n)](/docs/language)

### 2. Tra cứu qua các file Markdown trong repo
Các tài liệu kỹ thuật chi tiết đặt trong thư mục `docs/`:
- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) — Tổng quan kiến trúc đa ngữ cảnh, request flow và vòng đời mã nguồn.
- [`docs/ADMIN.md`](docs/ADMIN.md) — Hướng dẫn chi tiết gói `saola/admin`, ResourceStore và published frontend.
- [`docs/USER_MODULE.md`](docs/USER_MODULE.md) — Chuẩn kiến trúc mô đun: Authenticatable model, Repository, Service, Policy.
- [`docs/LANGUAGE.md`](docs/LANGUAGE.md) — Hệ thống ngôn ngữ, DB resolver, lệnh sync/export/import.
- [`docs/SAO_FILE.md`](docs/SAO_FILE.md) — Cẩm nang viết cú pháp component `.sao`.
- [`docs/UPGRADE_2026-11-01.md`](docs/UPGRADE_2026-11-01.md) — Chi tiết lần nâng cấp kiến trúc và nghiệm thu toàn diện ngày 01/11/2026.

---

## 🎮 Xem Trực Tiếp Cách Hệ Thống Hoạt Động (Live Showcases)

Để quan sát trực tiếp các tính năng vận hành trên trình duyệt thực tế, bạn chỉ cần mở các đường dẫn sau:

| Trang thực nghiệm | Đường dẫn | Điểm nhấn kỹ thuật cần quan sát |
|---|---|---|
| **Showcase Tổng Hợp** | [`/examples`](http://127.0.0.1:8080/examples) | Hub tập hợp tất cả các bài toán thực tế quy mô lớn. |
| **Data Grid 3.800 dòng** | [`/examples/grid`](http://127.0.0.1:8080/examples/grid) | Tải 3.800 bản ghi, lọc server-side, phân trang, URL sync không reload. |
| **Kanban Kéo Thả** | [`/examples/board`](http://127.0.0.1:8080/examples/board) | Kéo thả thẻ giữa các danh sách `@foreach`, reconciliation với `@key`. |
| **Realtime Market Ticker** | [`/examples/market`](http://127.0.0.1:8080/examples/market) | Bảng giá và sổ lệnh biến động từng tick, biểu đồ Canvas thời gian thực. |
| **SSE Stream Sự Kiện** | [`/examples/stream`](http://127.0.0.1:8080/examples/stream) | Nhận sự kiện server-sent events liên tục, auto-reconnect khi rớt mạng. |
| **Đa Ngôn Ngữ & Guard** | [`/language-demo`](http://127.0.0.1:8080/language-demo) | Bấm đổi EN ↔ VI tức thì, tra cứu catalog động, chặn đổi khi form đang gõ dở. |
| **Hồ Sơ & Đổi Mật Khẩu** | [`/users/profile`](http://127.0.0.1:8080/users/profile) | Luồng User chuẩn: FormRequest, transaction rollback, xác minh mật khẩu cũ. |
| **Bảng Quản Trị Admin** | [`/admin/users`](http://127.0.0.1:8080/admin/users) | *(Bật `SAOLA_ADMIN_ENABLED=true` trong `.env`)* CRUD bảng User dùng chung. |
| **PageCache Workspace** | [`/todo-list`](http://127.0.0.1:8080/todo-list) | Quản lý todo; bấm sang trang khác rồi Back lại, dữ liệu giữ nguyên 100%. |
| **Hydration Trần (Ping)** | [`/ping`](http://127.0.0.1:8080/ping) | Fixture nhỏ nhất: mở DevTools Elements soi comment markers của server. |

---

## 📁 Cấu Trúc Dự Án

```
app/
├── Http/Controllers/          # Base controllers (WebController, AdminController, ApiController)
├── Modules/                   # Feature modules (auto-discovery)
│   ├── Home/                  # Home, About, Contact, Todo, Language Demo
│   ├── User/                  # User domain module (Web profile, Admin CRUD, API)
│   ├── Docs/                  # Hệ thống tài liệu web tĩnh
│   ├── Examples/              # Tuyển tập các bài toán ứng dụng thực tế
│   └── PWA/                   # Progressive Web App tích hợp
├── Providers/                 # ModuleServiceProvider, AppServiceProvider
config/                        # saola-admin.php, sao.php, auth.php
lang/{en,vi}/saola.php         # Mảng seed ngôn ngữ nguồn
resources/
├── saola/                     # Mã nguồn viết tay (AUTHORED)
│   ├── web/                   # Context Web (app logic, themes/default/views)
│   └── admin/                 # Context Admin (published bundle & classic/material themes)
├── views/                     # Mã sinh máy (GENERATED): Blade SSR templates
├── js/saola/                  # Mã sinh máy (GENERATED): TS/JS components & registry
tests/                         # Pest (PHP) & Vitest (TypeScript/JS) test suites
```

---

## 📜 Giấy Phép

Bản quyền thuộc về **SaoLabs Team**. Dự án mã nguồn mở phục vụ hệ sinh thái Saola.
