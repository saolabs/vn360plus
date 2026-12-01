# API chat của vn360plus (cho Buzz! Messenger)

Chat chỉ giữa hai tài khoản **đang là bạn bè**. Mọi yêu cầu và phản hồi là JSON, gửi kèm `Accept: application/json`. Kết quả nằm trong khóa `data`.

## Trạng thái

| Phần | Trạng thái |
|---|---|
| Đăng nhập, bạn bè, lịch sử, gửi tin, BUZZ, đã đọc | Đã có |
| Socket đẩy tin | Đã có (Laravel Reverb). Nếu máy chủ tắt socket, `GET /api/chat/me` trả `socket: null`: lấy tin mới bằng `?after=<id>` |

## Xác thực

`POST /api/chat/token`

```json
{ "login": "username hoặc email", "password": "…", "device": "Buzz! trên MacBook" }
```

Trả `201`: `data.token`, `data.expires_at` (90 ngày), `data.me`. Gửi mã ở mọi yêu cầu sau: `Authorization: Bearer <token>`. Đăng nhập lại với cùng `device` sẽ thu hồi mã cũ. Sai quá 5 lần trong một phút bị chặn (422). Ứng dụng chỉ lưu mã, không lưu mật khẩu.

`DELETE /api/chat/token` — đăng xuất thiết bị này.

## Đường dẫn

| Method | Đường dẫn | Việc |
|---|---|---|
| GET | `/api/chat/me` | Thông tin của mình, tên kênh và cấu hình socket |
| GET | `/api/chat/friends` | Bạn bè, kèm `id`, `online` (hoạt động trong 5 phút), `unread`, `last_message`; người vừa nhắn đứng trước |
| GET | `/api/chat/friends/{username}/messages` | 50 tin mới nhất. `?before=<id>` lấy cũ hơn, `?after=<id>` lấy mới hơn |
| POST | `/api/chat/friends/{username}/messages` | Gửi tin |
| POST | `/api/chat/friends/{username}/read` | `{ "up_to": 123 }` đánh dấu đã đọc |

Gửi tin:

```json
{ "type": "text", "body": "Chào bạn :D", "client_id": "uuid-do-app-sinh" }
```

`type` là `text` (mặc định, `body` tối đa 2000 ký tự), `buzz` (không cần `body`) hoặc `audible` (âm thanh vui, `body` là mã: `yodel`, `hello`, `buzz`; mã lạ bị từ chối 422). Gửi lại cùng `client_id` trả đúng tin cũ, không tạo tin trùng.

Gửi ảnh: cùng đường dẫn, dạng `multipart/form-data` với `type=image`, tệp `image` và `client_id`. Nhận PNG/JPEG/GIF/WebP, tối đa 5 MB và 24 triệu điểm ảnh (ảnh động 2 MB); ứng dụng phải kiểm tra và thu nhỏ (cạnh 1920, WebP) trước khi gửi, máy chủ kiểm tra lại. Mỗi người tối đa 10 ảnh mỗi phút, 100 ảnh mỗi ngày (429).

Tin `image` có thêm `image: { "url", "width", "height" }`, còn `body` là `[Hình ảnh]` cho ứng dụng cũ. `GET /api/chat/images/<id tin>` trả ảnh, kèm mã đăng nhập; chỉ hai người trong cuộc khi còn là bạn mới xem được (404). Trang web dùng `/tin-nhan/du-lieu/images/<id>`.

Một tin:

```json
{ "id": 12, "from": "demo", "to": "hoa", "type": "text", "body": "…", "client_id": "…", "sent_at": "2026-11-28T10:00:00+07:00", "read_at": null }
```

Tin `audible` nhận về có thêm `sound: { "id": "yodel", "name": "Yahoo!", "url": "…/static/saola/sounds/yodel.mp3" }`, còn `body` là `♪ Yahoo!` để ứng dụng cũ vẫn hiện được. Tệp chỉ có một bản trên máy chủ, không ai phải tải lên; ứng dụng có sẵn âm thanh cùng `id` thì phát bản của mình, không thì dùng `url`.

`body` là chữ thuần: ứng dụng tự thoát khi hiển thị.

## Socket

Giao thức Pusher (Laravel Reverb). Dùng `pusher-js` hoặc WebSocket thuần.

1. `GET /api/chat/me` → `data.socket` (`key`, `host`, `port`, `scheme`, `auth_endpoint`) và `data.channel`.
2. Mở `ws://<host>:<port>/app/<key>?protocol=7&client=buzz&version=1` (`wss` khi `scheme` là `https`). Sự kiện đầu `pusher:connection_established`, trong `data` (chuỗi JSON) có `socket_id`.
3. Xin chữ ký: `POST <auth_endpoint>` với header `Authorization: Bearer <token>`, thân `{ "socket_id": "…", "channel_name": "private-chat.<id>" }` → `{ "auth": "…" }`. Chỉ ký được kênh của chính mình (403 cho kênh người khác).
4. Gửi `{ "event": "pusher:subscribe", "data": { "channel": "private-chat.<id>", "auth": "…" } }`, chờ `pusher_internal:subscription_succeeded`.
5. Nhận `message.sent`; `data` là chuỗi JSON `{ "message": { … } }`. Người gửi cũng nhận, để các thiết bị khác của họ đồng bộ: nhận diện bằng `id` hoặc `client_id`.
6. Trả `pusher:pong` khi nhận `pusher:ping`; im lặng quá `activity_timeout` giây thì tự gửi `pusher:ping`.
7. Mất kết nối: nối lại, ký lại, rồi gọi `?after=<id cuối>` cho từng bạn để lấy tin bị lỡ.

## Lỗi

| Mã | Nghĩa |
|---|---|
| 401 | Thiếu hoặc sai mã |
| 403 | Mã không có quyền chat |
| 404 | Không phải bạn bè (hoặc không có người này) |
| 422 | Dữ liệu không hợp lệ, hoặc đăng nhập sai |
| 429 | Gửi quá nhanh |

Giới hạn mỗi phút, tính riêng cho từng việc và dùng chung giữa ứng dụng với trang web `/tin-nhan`: danh sách bạn 120, đọc tin 240, gửi 60, đánh dấu đã đọc 120.

## Trang web

`/tin-nhan` dùng cùng dữ liệu qua `/tin-nhan/du-lieu/friends…` (phiên đăng nhập + CSRF, cùng định dạng). Quy ước chung để hai bên hiển thị giống nhau:

- `type: "buzz"` hiện chữ `BUZZ!!!` và rung cửa sổ.
- `type: "audible"` phát âm thanh một lần khi tin đến, bấm vào tin để nghe lại. Danh sách ở `resources/saola/web/app/services/audibles.json`.
- Mặt cười gửi dạng mã Yahoo! Messenger trong `body` (`:)`, `:))`…); mỗi bên tự đổi thành ảnh.
- Chỉ gọi `read` khi cửa sổ đang được người dùng sử dụng.
