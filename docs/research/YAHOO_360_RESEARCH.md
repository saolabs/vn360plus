# Nghiên cứu Yahoo! 360° và Yahoo! 360° Plus

Tài liệu tổng hợp lịch sử, kiến trúc tính năng và cơ chế tương tác của **Yahoo! 360°** (2005–2009) và **Yahoo! 360° Plus** (2008–2012/2013) để làm cơ sở thiết kế ứng dụng web blog cá nhân **Yahoo 360** trên nền tảng **Saola Framework**.

---

## 1. Bối cảnh lịch sử & Các cột mốc chính

| Thời điểm | Sự kiện | Ghi chú nguồn |
|---|---|---|
| **29/03/2005** | Yahoo! chính thức ra mắt **Yahoo! 360°** dưới dạng thử nghiệm giới hạn lời mời (invitation-only beta), tích hợp Yahoo! ID để cạnh tranh với MySpace, Friendster, Xanga và Blogger. | Wikipedia (*Yahoo! 360°*) |
| **2006 – 2008** | Yahoo! 360° bùng nổ mạnh mẽ tại Việt Nam, trở thành nền tảng blog và mạng xã hội phổ biến nhất đối với thế hệ 8x – 9x đời đầu; trong khi ở Mỹ dịch vụ vẫn giữ trạng thái beta và tăng trưởng chậm. | Dân Trí, VnExpress, CNET |
| **10/2007** | Yahoo! ngừng đầu tư phát triển tính năng mới cho Yahoo! 360° trên quy mô toàn cầu. | Wikipedia, CNET, VietnamNet |
| **05/2008** | Yahoo! giới thiệu **Yahoo! 360° Plus** dành riêng cho thị trường Việt Nam nhằm thay thế dần Yahoo! 360° đã cũ kỹ và thường xuyên lỗi. | Wikipedia (*Yahoo! 360° Plus*), Tuổi Trẻ |
| **06/2009** | Yahoo! Việt Nam tung bản nâng cấp lớn cho 360° Plus (nâng giới hạn lên 1.000 bạn bè, tùy biến CSS/HTML 3 cột, hẹn giờ đăng bài, upload ảnh trực tiếp). | VietnamPlus, Dân Trí, Tiền Phong |
| **13/07/2009** | **Yahoo! 360° chính thức đóng cửa** trên toàn cầu. Người dùng được khuyến khích chuyển sang Yahoo! Profiles / Yahoo! Pulse hoặc các nền tảng khác (Blogger/Blogspot, Multiply, WordPress). | CNET, VnEconomy, Wikipedia |
| **19/08/2009** | Hết hạn gia hạn hỗ trợ "chuyển nhà" tại Việt Nam từ Yahoo! 360° sang **Yahoo! 360° Plus**. | Wikipedia, VnEconomy |
| **06/2012** | Yahoo! thay thế giao diện 360° Plus bằng nền tảng **Yahoo! Blog** chuẩn hóa, trong bối cảnh cạnh tranh gay gắt từ Facebook và Zing Me. | VietnamNet, Wikipedia |
| **06/12/2012** | Yahoo! thông báo ngừng hoàn toàn dịch vụ blog tại Việt Nam. | Tuổi Trẻ, VnEconomy |
| **17/01/2013** | **Yahoo! Blog (kế thừa 360° Plus) chính thức ngừng hoạt động vĩnh viễn** tại Việt Nam; cung cấp cổng sao lưu tạm (`download.blog.yahoo.com`) để xuất bài viết, bình luận và ảnh. | VietnamNet, Tuổi Trẻ, Wikipedia |

> **Lưu ý về tên gọi "Plus":** Yahoo! 360° toàn cầu không có gói trả phí "Plus". Tên gọi **Yahoo! 360° Plus** là dịch vụ kế nhiệm miễn phí được Yahoo! phát triển riêng cho Việt Nam (2008–2012) với nhiều nâng cấp so với bản 360° gốc. Trong ứng dụng xây dựng mới, chế độ **Plus** được thiết kế mở rộng tùy chọn (mở khóa theme nâng cao và ảnh bìa header) như một tính năng tôn vinh cả hai giai đoạn.

---

## 2. Phân tích tính năng cốt lõi của Yahoo! 360° & 360° Plus

### 2.1. Trang cá nhân 360° (Profile / Home Page)
- **Bố cục đặc trưng:** Thiết kế dạng portal Web 2.0 (2 cột trên 360° gốc, mở rộng 3 cột trên 360° Plus) gồm các module xếp chồng theo khối có khung viền rõ ràng.
- **Thông tin cá nhân & "About Me":** Ảnh đại diện (avatar), biệt danh/tên hiển thị, dòng giới thiệu ngắn (tagline), mô tả bản thân, nơi ở, ngày sinh, giới tính, sở thích.
- **Tùy biến giao diện (Themes & Skins):** Điểm tự hào lớn nhất của blogger thời 360° — chọn theme có sẵn (nền, bảng màu, font chữ) hoặc chèn CSS/HTML tùy chỉnh trên 360° Plus.

### 2.2. Blast (Dòng trạng thái nhanh)
- Hiển thị nổi bật ngay đầu trang cá nhân 360°, hoạt động như tiền thân của microblogging / status.
- Gồm **một câu ngắn** (suy nghĩ tức thời, trích dẫn, tâm trạng) kèm **biểu tượng cảm xúc (emoticon)** và tùy chọn gắn liên kết.
- Cập nhật tức thì mà không cần viết một bài blog dài.

### 2.3. Blog (Entries)
- **Soạn thảo:** Viết nhật ký/bài luận có định dạng văn bản giàu nội dung (in đậm, nghiêng, gạch chân, liên kết, trích dẫn, chèn ảnh), gắn **tâm trạng (Mood)** và **thẻ/danh mục (Tags)**. 360° Plus bổ sung đặt lịch đăng bài (quá khứ/tương lai).
- **Quyền riêng tư theo từng bài viết:**
  - Công khai (**Public** / Everyone)
  - Chỉ bạn bè (**Friends** / Friends List)
  - Mạng lưới bạn bè (**Friends of Friends / Network** — trên 360° gốc)
  - Chỉ mình tôi (**Private** / Show to Just Me)
- **Bình luận (Comments):** Bạn bè/người xem để lại nhận xét dưới bài viết; chủ blog có thể bật/tắt bình luận hoặc xóa bình luận không mong muốn. 360° Plus hỗ trợ HTML trong bình luận và kiểm soát spam chặt hơn.
- **RSS:** Mỗi blog công khai cung cấp nguồn cấp RSS để theo dõi bài viết mới qua trình đọc feed.

### 2.4. Bạn bè & Tương tác xã hội (Friends, Updates, Visitors, Testimonials)
- **Kết bạn & Danh sách bạn bè:** Gửi lời mời kết bạn, chấp nhận hoặc từ chối/hủy kết bạn; hiển thị lưới avatar bạn bè trên trang cá nhân. 360° Plus mở rộng giới hạn lên tới **1.000 bạn bè** và phân nhóm bạn bè (Gia đình, Bạn thân, Danh sách chặn).
- **Cập nhật từ bạn bè (Friend Updates Feed):** Trang chủ khi đăng nhập hiển thị luồng hoạt động mới nhất của bạn bè (bài blog mới, Blast mới, cập nhật danh sách/ảnh).
- **Khách ghé thăm (Recent Visitors / Visitor Stats):** Thống kê và hiển thị danh sách những người dùng gần đây vừa ghé thăm trang 360° của mình — một nét văn hóa đặc trưng tạo cảm giác "có người qua nhà chơi".
- **Testimonials / Guestbook:** Bạn bè viết lời nhắn công khai hoặc lưu bút trên trang cá nhân của nhau.

### 2.5. Lists (Danh sách sở thích)
- Các module nhỏ bên thanh bên cho phép liệt kê sở thích cá nhân theo nhóm: **Sách yêu thích (Books)**, **Phim (Movies)**, **Âm nhạc (Music)**, hoặc danh sách tùy chọn (**Other**).

### 2.6. Hệ sinh thái tích hợp (Yahoo! Messenger, Photos/Flickr, Groups)
- **Yahoo! Messenger:** Hiển thị trạng thái online/offline và đồng bộ avatar với Yahoo! Messenger.
- **Photo Albums:** 360° gốc tích hợp Yahoo! Photos / Flickr để nhúng album ảnh; 360° Plus cho phép tải ảnh trực tiếp từ máy tính vào album.
- **Groups:** Cộng đồng dạng diễn đàn nhỏ theo sở thích chung.

---

## 3. Tính năng gốc → Ánh xạ sang ứng dụng Yahoo 360 (Saola)

| Tính năng gốc (Yahoo! 360° / 360° Plus) | Ánh xạ trong ứng dụng Saola | Phân loại |
|---|---|---|
| Tài khoản Yahoo! ID & trang `/u/{username}` | Đăng ký/đăng nhập session (`Auth`), trang cá nhân `/u/{username}`, đổi avatar & thông tin cá nhân | **MVP** |
| **Blast** (status ngắn + emoticon + link) | Module `Blast` (`blasts`), biểu mẫu cập nhật nhanh trên Trang chủ & hiển thị đầu trang 360° | **MVP** |
| **Blog** (soạn thảo rich-text, mood, tags, RSS) | Module `Blog` (`posts`, `tags`, `post_tag`), trình soạn thảo contenteditable + lọc HTML server-side (`HTMLPurifier`), RSS 2.0 | **MVP** |
| Phân quyền bài viết (Public / Friends / Private) | `PostPolicy` & scope `visibleTo(?User $viewer)` nhất quán trên profile, danh sách blog, feed và RSS | **MVP** |
| Bình luận bài viết (Comments) | Module `Comments` (`comments`), tắt/bật theo bài, chống spam bằng rate limit, chủ bài/tác giả xóa | **MVP** |
| Bạn bè (gửi lời mời, chấp nhận, hủy, lưới bạn bè) | Module `Friends` (`friendships`), lưới 12 bạn bè trên trang 360° và trang `/ban-be` | **MVP** |
| Khách ghé thăm gần đây (Recent Visitors) | Module `Visitors` (`profile_visits`), ghi nhận khách đã đăng nhập ghé trang `/u/{username}` (tối đa 10 người gần nhất) | **MVP** |
| Lists (Sách, Phim, Nhạc, Khác) | Module `Lists` (`user_lists`), chỉnh sửa trong `/cai-dat` và hiển thị ở cột trái trang 360° | **MVP** |
| Friend Updates (Bảng tin bạn bè) | Trang chủ `/` khi đăng nhập hiển thị Blast và bài viết mới hợp lệ của bạn bè | **MVP** |
| Themes / Giao diện tùy biến (Classic & bảng màu) | Bộ CSS variables (`classic`, `hong`, `xanh-la`, `dem`) áp dụng theo chủ trang 360° | **MVP** |
| Chế độ **Plus** (theme nâng cao + ảnh bìa header) | Cột `is_plus`, theme `hoang-hon`, `bien`, ảnh bìa header và lệnh CLI `php artisan y360:plus` | **Phase 2 / Tùy chọn** |
| Album ảnh (Yahoo! Photos / Flickr) | Upload & quản lý album ảnh riêng | **Phase 2** |
| Phân nhóm bạn bè & quyền "Friends of Friends" | Bảng `friend_groups`, mở rộng scope `visibleTo` cho từng nhóm | **Phase 2** |
| Lưu bút (Testimonials / Guestbook) & Thông báo | Bảng lời nhắn trên tường cá nhân, trung tâm thông báo thời gian thực | **Phase 2** |
| Quản trị nội dung qua `saola/admin` | Bảng điều khiển quản trị thành viên, bài viết, báo cáo vi phạm | **Phase 2** |
| Tích hợp Yahoo! Messenger / Chat trực tuyến | Trạng thái online Y!M thời gian thực và khung chat | **Out of scope** |
| Tùy biến CSS/JS tự do từ người dùng | Cho phép người dùng chèn mã CSS/HTML tự do (rủi ro bảo mật XSS/layout) | **Out of scope** |

---

## 4. Nguồn tham khảo

> *Ghi chú truy cập: Các liên kết thu thập qua công cụ tìm kiếm web trả về URL chuyển hướng của Grounding API; tên miền gốc được đối chiếu từ kết quả tìm kiếm tổng hợp.*

1. Wikipedia (EN): *Yahoo! 360°* — lịch sử ra mắt (29/03/2005), ngừng phát triển (10/2007), đóng cửa (13/07/2009), các tính năng Blog, Blast, Lists, Flickr, Yahoo! Messenger, Testimonials, Groups. (`wikipedia.org`)
2. Wikipedia (VI): *Yahoo! 360°* & *Yahoo! 360° Plus* — bối cảnh tại Việt Nam, ra mắt 360° Plus (05/2008), gia hạn chuyển nhà (19/08/2009), chuyển đổi sang Yahoo! Blog (06/2012), đóng cửa (17/01/2013). (`wikipedia.org`)
3. CNET, VnEconomy, VietnamNet, Tuổi Trẻ, Dân Trí, VietnamPlus, Tiền Phong, Kênh 14, VnExpress — các bài viết về quá trình đóng cửa Yahoo! 360°, nâng cấp 1.000 bạn bè & CSS 3 cột của Yahoo! 360° Plus (06/2009) và đóng cửa Yahoo! Blog tại Việt Nam (06/12/2012 – 17/01/2013).
