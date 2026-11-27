<?php

return array (
  'router' => 
  array (
    'meta' => 
    array (
      'title' => 'Router & PageCache - Điều hướng Client mượt mà | Saola Docs',
      'description' => 'Hệ thống điều hướng Router và bộ đệm trang PageCache của Saola: Chuyển trang tức thì không reload, giữ nguyên trạng thái view và quản lý history.',
      'keywords' => 'saola router, pagecache, dieu huong spa, client navigation, spa routing, history state',
    ),
    'hero' => 
    array (
      'kicker' => 'RUNTIME',
      'title' => 'Router & PageCache.',
      'desc' => 'Ba cửa vào đều đổ về một hàm xử lý route: nạp trang đầu, click link SPA và lịch sử browser. PageCache LRU và Layout Diffing đảm bảo chuyển trang mượt mà không re-render dư thừa.',
    ),
    'section1' => 
    array (
      'kicker' => 'Điều hướng và cache',
      'title' => 'Back không gọi lại API.',
      'desc' => 'Ba cửa vào đều đổ về một hàm xử lý route: khởi động lần đầu, chặn click trên thẻ liên kết, và sự kiện lịch sử trình duyệt. Việc đầu tiên router làm không phải render mà là hỏi PageCache.',
      'card1_title' => 'PageCache theo LRU',
      'card1_desc' => 'Khoá là request URI gồm path và query, không gồm fragment. Điều hướng <code>pop</code> mà có entry thì đi đường restore: gắn lại DOM, resume, xong — không render, không fetch.',
      'card2_title' => 'Diff chuỗi layout',
      'card2_desc' => 'Chuỗi layout mới được so với chuỗi đang mount. Phần trùng được giữ nguyên và không render lại, chỉ phần khác biệt bị thay.',
      'card3_title' => 'beforeEach · afterEach',
      'card3_desc' => 'Guard chạy sau khi match route và trước khi mount, đủ để chặn hoặc chuyển hướng.',
      'card4_title' => 'Bỏ qua chặn liên kết',
      'card4_desc' => '<code>target</code> khác <code>_self</code>, thuộc tính <code>download</code>, giao thức đặc biệt, hoặc <code>data-nav="disabled"</code> — router để trình duyệt tự xử lý. Mục lục bên trái trang này dùng đúng cách đó.',
    ),
    'section2' => 
    array (
      'kicker' => 'Điều khiển chương trình',
      'title' => 'Phương thức chính của <code>App.Router</code>',
      'desc' => 'Trong controller hoặc hàm tương tác, bạn có thể chủ động chuyển trang hoặc can thiệp luồng điều hướng:',
      'push' => 'Chuyển tới URL mới, đẩy vào lịch sử trình duyệt và kích hoạt tải/render view.',
      'replace' => 'Thay thế URL hiện tại trên thanh địa chỉ mà không tạo thêm bước lùi lịch sử (history entry).',
      'back' => 'Quay lại trang trước, tự động ưu tiên lấy view từ PageCache LRU.',
      'before_each' => 'Đăng ký navigation guard toàn cục, nhận <code>(to, from)</code>, trả về <code>false</code> để chặn hoặc URL để redirect.',
      'after_each' => 'Chạy sau khi trang đã mount/resume thành công (dùng để cuộn trang, gắn tracking hoặc đồng bộ highlight).',
      'current' => 'Trả về thông tin route hiện hành: <code>path</code>, <code>params</code>, <code>query</code>.',
    ),
    'note' => 'Ngoài Router, runtime của Saola cung cấp sẵn các dịch vụ dùng chung như <code>App.Event</code>, <code>App.Store</code>, <code>App.Storage</code>, <code>App.Http</code>, <code>App.Head</code>... Xem danh mục đầy đủ và hướng dẫn sử dụng chi tiết ở trang kế tiếp.',
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Dịch vụ phía client',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'status' => 
  array (
    'meta' => 
    array (
      'title' => 'Trạng thái Dự án & Giới hạn đã biết - Saola Docs',
      'description' => 'Báo cáo trạng thái triển khai thực tế của Saola Ecosystem: Tính năng đã hoàn thiện, giới hạn kỹ thuật đã biết và lộ trình nâng cấp tiếp theo.',
      'keywords' => 'saola status, trang thai du an, gioi han ky thuat, roadmap, saola ecosystem status',
    ),
    'hero' => 
    array (
      'kicker' => 'TRẠNG THÁI',
      'title' => 'Giới hạn đã biết.',
      'desc' => 'Dự án đang ở giai đoạn dựng nền. Trang này ghi thẳng cái gì chạy được và cái gì còn dở, để người đọc không mất thời gian tự phát hiện lại.',
    ),
    'section' => 
    array (
      'kicker' => 'Trung thực về hiện trạng',
      'title' => 'Cái gì đang chạy, cái gì còn dở.',
      'desc' => 'Dự án đang ở giai đoạn dựng nền. Những mục dưới đây là giới hạn đã biết, ghi ra để người đọc không mất thời gian tự phát hiện lại.',
      'completed_title' => 'Đang chạy đầy đủ',
      'item1' => 'SSR bằng Blade rồi hydrate, kèm layout chain và block outlet.',
      'item2' => 'Reactive theo vùng marker: điều kiện, vòng lặp, output, binding hai chiều.',
      'item3' => 'Reconciliation của foreach theo slot, có dọn element khi item rời danh sách.',
      'item4' => 'Điều hướng SPA, layout diff và PageCache cho back/forward.',
      'item5' => 'Vòng đời view đầy đủ với dọn tài nguyên theo ref-count.',
      'item6' => 'Bốn context với route, registry và bundle tách bạch.',
      'limits_title' => 'Giới hạn đã biết',
      'note' => 'Danh sách này lấy từ chính tài liệu contract và những gì kiểm chứng được khi chạy thật, không phải phỏng đoán. Mục nào sửa xong sẽ rời khỏi bảng.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Thư viện component',
      'button' => 'Đọc tiếp →',
    ),
    'limits' => 
    array (
      'l1_key' => '<code class="directive-token">foreach</code> đổi reference',
      'l1_desc' => 'Slot chỉ tái dùng khi reference item không đổi, nên refetch dựng lại hàng đó. Cách đi vòng: lặp trên id ổn định và truyền dữ liệu qua props.',
      'l2_key' => '<code class="directive-token">bind</code> lồng cấp',
      'l2_desc' => '<code>bind(a.b)</code> đọc được giá trị nhưng không ghi ngược và không nhận thay đổi — setter và subscription chỉ có ở tầng khoá phẳng.',
      'l3_key' => 'Khoảng trắng ở biên @ssr / @verbatim',
      'l3_desc' => 'Đầu ra JavaScript nay giữ nguyên thụt lề, xuống dòng và dòng trống đúng như Blade, nên <code>&lt;b&gt;a&lt;/b&gt; &lt;b&gt;b&lt;/b&gt;</code> ra giống nhau giữa SSR và render lại phía client. Còn lệch ở hai vùng biên: khối <code>@ssr</code> (server-only theo thiết kế) và <code>@verbatim</code> — cả hai được bóc khỏi luồng parse trước khi parser chạy.',
      'l4_key' => '<code>&lt;style scoped&gt;</code> ở màn hình đầu',
      'l4_desc' => 'Style scoped không nằm trong HTML server trả về; nó được inject khi client hydrate, dù element đã mang sẵn class scope. Phần trên màn hình đầu vì vậy nhấp nháy một nhịp trước khi có style. Dùng CSS global cho above-the-fold cho tới khi có asset manifest SSR.',
      'l5_key' => 'Dấu <code>&gt;</code> trong <code class="directive-token">class</code>',
      'l5_desc' => 'Biểu thức chứa dấu lớn hơn làm bộ phân tích đóng thẻ sớm ở đầu ra Blade. Viết lại bằng phép so sánh khác là qua.',
      'l6_key' => '<code class="directive-token">show</code> đụng Blade',
      'l6_desc' => 'Laravel đã có <code class="directive-token">show</code> nghĩa là kết thúc section rồi yield ngay, nên nó nuốt directive cùng tên của Saola và làm hỏng section stack của cả trang. Dùng <code class="directive-token">class</code> với class ẩn thay thế.',
      'l7_key' => '<code class="directive-token">computed</code> khi SSR',
      'l7_desc' => 'Directive này chỉ được emit ở đầu ra JavaScript; phía Blade không có khai báo nào nên biến undefined khi render server. Dùng biểu thức dẫn xuất thẳng trong template là qua.',
      'l8_key' => 'Modifier ở đầu ra Blade',
      'l8_desc' => 'Modifier của event chỉ được emit đúng ở phía JavaScript; phía Blade còn sinh thuộc tính thừa.',
      'l9_key' => '<code class="directive-token">yield</code> lồng trong thẻ inline',
      'l9_desc' => 'Chỉ nhận khi là con trực tiếp của element. Đặt trong <code>&lt;p&gt;&lt;span&gt;</code> thì nhánh Blade vẫn đúng còn nhánh JS sinh ra text thô <code>@yield(\'tên\')</code> — SSR hiện nội dung section, CSR hiện chính chuỗi directive.',
      'l10_key' => '<code class="directive-token">forelse</code> chưa được cài',
      'l10_desc' => 'Có trong tài liệu nhưng compiler không nhận: nó bị để nguyên thành text ở cả hai nhánh, và Blade nhận một chuỗi không phải PHP hợp lệ nên trang trả 500. Dùng <code class="directive-token">foreach</code> cộng một dòng rỗng có điều kiện.',
      'l11_key' => 'Tên block có dấu gạch ngang',
      'l11_desc' => '<code>@useBlock(\'lab-aside\')</code> được nhánh Blade nhận đúng nhưng nhánh JS bỏ qua, biến directive thành text thô — outlet biến mất khi CSR. Tên <code class="directive-token">yield</code> thì không sao. Đặt tên block không dấu gạch ngang.',
      'l12_key' => 'Dấu chấm trên state dạng mảng',
      'l12_desc' => '<code>row.id</code> biên dịch thành <code>$row-&gt;id</code> phía Blade, mà state khai báo trong <code class="directive-token">states</code> là mảng PHP — SSR nổ trong khi CSR vẫn chạy. Đọc bằng ngoặc vuông (<code>row[\'id\']</code>) thì đúng cả hai phía; hoặc để controller trả về object.',
      'l13_key' => '<code class="directive-token">yield</code> khi layout được tái dùng',
      'l13_desc' => 'Điều hướng SPA giữa hai trang cùng layout dựng thêm một cặp marker yield THỨ HAI cùng id thay vì claim cặp có sẵn, nên nội dung section của trang cũ nằm lại cạnh trang mới.',
      'l14_key' => 'Fragment chưa có marker',
      'l14_desc' => 'Compiler chưa emit marker cho fragment ở nhánh Blade, nên loại này chưa hydrate được. Marker component thì đã có id ổn định.',
      'l15_key' => 'Prefix API thống nhất',
      'l15_desc' => 'Context sở hữu prefix API; Laravel đăng ký các endpoint tại <code>/api/...</code>.',
    ),
  ),
  'build' => 
  array (
    'meta' => 
    array (
      'title' => 'Build, CLI và Cấu hình - Saola Docs',
      'description' => 'Hướng dẫn công cụ build và CLI của Saola: Lệnh sao-compile, chế độ watch, bundle context, tối ưu hóa CSS/JS và cấu hình saola.config.json.',
      'keywords' => 'saola build, saola cli, sao-compile, build pipeline, bundler, saola config',
    ),
    'hero' => 
    array (
      'kicker' => 'VẬN HÀNH',
      'title' => 'Build, CLI và cấu hình.',
      'desc' => 'Hai chặng tách rời: compile view rồi bundle. Cộng thêm bốn file cấu hình, bộ kiểm thử ba tầng và hạ tầng phát triển dựng bằng một lệnh.',
    ),
    'section1' => 
    array (
      'kicker' => 'Hai chặng, một lệnh',
      'title' => 'Compile view, rồi bundle.',
      'desc' => 'Chặng một biến <code>.sao</code> thành Blade và TypeScript. Chặng hai để Vite gói TypeScript đó thành bundle của từng context. Hai chặng tách rời nên sửa template không phải build lại toàn bộ.',
      'pipeline_title' => 'Đường đi của một file',
      'pipeline_map_comment' => '(bản đồ view: name -> component)',
      'pipeline_bundle_comment' => '(bundle context: Vite/Rollup)',
      'pipeline_desc' => 'Starter dùng theme mặc định tại <code>web/themes/default/views</code>, logic giữ ở <code>web/app</code>. Tên view theo thư mục <code>web.themes.default.views.*</code>, context web đặt base tương ứng; layout/module/component suy ra từ base.',
      'config_title' => 'File cấu hình',
    ),
    'section2' => 
    array (
      'kicker' => 'Kiểm thử và hạ tầng',
      'title' => 'Contract được kiểm bằng chính contract.',
      'card1_title' => 'Vitest trên jsdom',
      'card1_desc' => 'Test của runtime chạy trên DOM giả lập: reconciliation của foreach, claim marker khi hydrate, dọn tài nguyên khi destroy.',
      'card2_title' => 'Compile thật rồi assert DOM',
      'card2_desc' => 'Fixture <code>.sao</code> được compile bằng compiler thật, chạy trong jsdom rồi kiểm DOM đầu ra. Đây mới là nguồn chân lý thi hành của spec, không phải tài liệu.',
      'card3_title' => 'PHPUnit theo tầng',
      'card3_desc' => 'Bộ Unit và Feature tách riêng. Feature test gọi thẳng endpoint để kiểm hình dạng response và mã trạng thái.',
      'card4_tag' => 'Hạ tầng',
      'card4_title' => 'Docker Compose',
      'card4_desc' => 'PostgreSQL 15 và Redis 7 kèm hai giao diện quản trị, dựng bằng một lệnh cho môi trường phát triển.',
      'tip' => 'Fixture của test giữ nguyên <em>output thật của compiler</em>. Viết tay kỳ vọng sẽ làm test mù với chính khâu sinh code mà nó phải bảo vệ.',
    ),
    'commands' => 
    array (
      'sao_compile' => 'Compile view của một context; <code>all</code> cho mọi context',
      'sao_watch' => 'Watch mode lúc phát triển',
      'npm_build' => 'Compile view rồi vite build ra <code>public/static/saola/web/js</code>',
      'npm_dev' => 'Chạy song song artisan serve, vite và watcher của client',
    ),
    'pipeline_box_title' => 'một view, hai đầu ra',
    'configs' => 
    array (
      'sao_config' => 'Đường dẫn và khai báo context cho CLI compiler',
      'config_sao' => 'Cấu hình phía PHP: context, option, feature flag',
      'config_spa' => 'Cấu hình runtime SPA: mode, debug, router',
      'vite_config' => 'Entry, alias <code>@saola</code> <code>@compiled</code> <code>@views</code>, thư mục output',
    ),
    'pipeline_map_comment' => '(bản đồ view: name -> component)',
    'pipeline_bundle_comment' => '(bundle context: Vite/Rollup)',
  ),
  'client_services' => 
  array (
    'meta' => 
    array (
      'title' => 'Dịch vụ Phía Client - Saola Docs',
      'description' => 'Tập hợp các client service tích hợp trong Saola: HttpService, StorageService, EventBus, HeadService và cách sử dụng trong component.',
      'keywords' => 'saola client services, httpservice, storage, eventbus, headservice, client runtime services',
    ),
    'hero' => 
    array (
      'kicker' => 'RUNTIME',
      'title' => 'Dịch vụ phía client.',
      'desc' => 'Runtime gom mọi dịch vụ dùng chung vào một namespace <code>App</code>. Trong <code>&lt;script setup&gt;</code> của bất kỳ view nào cũng gọi thẳng được, không phải import.',
    ),
    'table' => 
    array (
      'kicker_badge' => 'BẢNG TRA',
      'kicker' => 'Có gì trong App',
      'title' => 'Mười ba dịch vụ, mỗi cái một việc.',
      'cat_comm' => 'giao tiếp',
      'cat_state' => 'state',
      'cat_storage' => 'lưu trữ',
      'cat_net' => 'mạng',
      'cat_nav' => 'điều hướng',
      'cat_view' => 'view',
      'cat_doc' => 'tài liệu',
      'cat_hydrate' => 'hydrate',
      'cat_util' => 'tiện ích',
      'event_desc' => 'Bus pub/sub. Kênh duy nhất để view con nói chuyện với view cha mà không cần tham chiếu lẫn nhau.',
      'store_desc' => 'Kho key-value reactive trong bộ nhớ, chia sẻ giữa các view. Khác state của view ở chỗ không chết theo view.',
      'storage_desc' => 'Bọc <code>localStorage</code>: có TTL, phát sự kiện khi đổi, xuất/nhập cả kho.',
      'http_desc' => 'HTTP client trên nền <code>fetch</code>.',
      'api_desc' => 'Lớp trên <code>App.Http</code>, biết prefix và quy ước response của context <code>api</code>.',
      'router_desc' => 'Điều hướng SPA: khớp path → component, đẩy history, giữ cache trang.',
      'view_desc' => 'Tra và dựng view theo đường dẫn, dùng khi cần mount thủ công.',
      'registry_desc' => 'Bản đồ đường dẫn view → factory, do compiler sinh lúc build.',
      'head_desc' => 'Nơi duy nhất được ghi vào <code>&lt;head&gt;</code>: title, meta, link. Tự hoàn tác tag của trang cũ khi chuyển trang.',
      'marker_desc' => 'Sổ đăng ký marker — các comment node đánh dấu vùng reactive để hydrate bám vào.',
      'helper_desc' => 'Bản JavaScript của các helper PHP, để cùng một biểu thức chạy giống nhau ở hai đầu.',
      'logger_desc' => 'Log theo cấp, tắt được ở production.',
      'devtools_desc' => 'Phát sự kiện nội bộ cho công cụ debug: state đổi, view mount, marker khớp.',
    ),
    'section2' => 
    array (
      'kicker_badge' => 'DÙNG THẬT',
      'kicker' => 'Con nói với cha',
      'title' => '<code>App.Event</code> là đường đi ngược duy nhất.',
      'desc' => 'Props chỉ chảy từ cha xuống con. Muốn con báo ngược lên, dùng bus — cha đăng ký lúc mount và huỷ đăng ký lúc destroy.',
      'note' => '<code>on()</code> trả về hàm huỷ đăng ký. Không gọi nó lúc destroy thì listener của view cũ vẫn sống sau khi chuyển trang — rò rỉ này rất khó truy vì trang trông vẫn chạy.',
    ),
    'comparison' => 
    array (
      'title' => 'Khi nào dùng cái nào',
      'item1_key' => 'Dữ liệu chỉ của một view',
      'item1_val' => '<code>@states</code> — chết theo view, đúng ý',
      'item2_key' => 'Dùng chung nhiều view, mất khi tải lại',
      'item2_val' => '<code>App.Store</code>',
      'item3_key' => 'Phải sống qua lần tải lại',
      'item3_val' => '<code>App.Storage</code>',
      'item4_key' => 'Báo một sự việc, không giữ giá trị',
      'item4_val' => '<code>App.Event</code>',
    ),
    'internal' => 
    array (
      'kicker_badge' => 'DỊCH VỤ NỘI BỘ',
      'kicker' => 'Không phơi ra App',
      'title' => 'Chạy ngầm, gọi qua cơ chế khác.',
      'desc' => 'Nhiều dịch vụ làm việc nặng nhưng cố tình không cho view gọi trực tiếp. Chúng sống qua lifecycle hooks, compiler sinh mã gọi, hoặc thẻ đặc biệt.',
      'asset' => '<code>AssetManager</code> nạp lười css/js',
      'block' => '<code>BlockManager</code> ghép slot của layout',
      'section' => '<code>SectionManager</code> gom nội dung theo tên',
      'dom' => '<code>DomService</code> vá DOM khi hydrate',
      'foreach' => '<code>ForeachSlotCache</code> tái sử dụng DOM lặp',
      'element' => '<code>ElementManager</code> bọc phần tử thật',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Build, CLI & cấu hình',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'runtime' => 
  array (
    'meta' => 
    array (
      'title' => 'Runtime, DOM Ownership & Lifecycle - Saola Docs',
      'description' => 'Nguyên lý Runtime của Saola: Chiếm quyền kiểm soát DOM đã SSR (DOM Ownership), tiến trình Hydration không render lại những gì đã có, và giải phóng bộ nhớ sạch.',
      'keywords' => 'saola runtime, dom ownership, hydration, client lifecycle, memory management',
    ),
    'hero' => 
    array (
      'kicker' => 'DOM ownership & lifecycle',
      'title' => 'Không render lại điều đã có.',
      'desc' => 'Hydration là một chế độ mount có kiểm chứng: nhận DOM server tạo, nối behavior và chỉ fallback ở vùng không khớp.',
    ),
    'phases' => 
    array (
      'ssr_title' => 'Blade gửi HTML có nội dung.',
      'ssr_desc' => 'Layout, block, include và children được đặt đúng vị trí. Boot payload mang view ID, route data và context cần cho client.',
      'reactive_title' => 'State chỉ đánh thức vùng phụ thuộc.',
      'reactive_desc' => 'Thay đổi được batch theo frame. Reactive node render lại giữa marker của chính nó rồi start children mới và cleanup cây cũ.',
      'cache_title' => 'Back không nhất thiết render lại.',
      'cache_desc' => 'View có thể pause, detach DOM vào PageCache, giữ state rồi resume cùng scroll position khi popstate quay lại.',
      'claim_title' => 'Runtime nhận lại DOM thay vì tạo bản sao.',
      'claim_desc' => 'Marker và stable identity được đối chiếu. State, event và subscriptions gắn đúng một lần; mismatch chỉ rerender cục bộ.',
    ),
    'lifecycle' => 
    array (
      'kicker' => 'Tài nguyên có điểm bắt đầu và kết thúc',
      'title' => 'Một state machine có thể quan sát.',
      'created' => 'Khai báo state, render factory và chain.',
      'active' => 'DOM mounted, event và subscription đang chạy.',
      'paused' => 'DOM detach, thay đổi được ghi dirty để resume.',
      'destroyed' => 'Abort event, unsubscribe, huỷ RAF và release DOM.',
    ),
    'contracts' => 
    array (
      'c1_title' => 'Mọi node có anchor',
      'c1_desc' => 'Wrapper, output, component và children đều render qua insertion point, tránh append mù vào container.',
      'c2_title' => 'Mỗi view cleanup phần mình',
      'c2_desc' => 'Child view, block content và resource scoped đều theo lifecycle của owner rõ ràng.',
      'c3_title' => 'Mismatch có phạm vi',
      'c3_desc' => 'Hydration cảnh báo và thay vùng sai thay vì buộc toàn bộ document render lại.',
      'c4_title' => 'Registry đi cùng request',
      'c4_desc' => 'Route component map được chọn theo context hiện hành, không bị static state của Octane worker làm lệch.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Vòng đời & marker',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'services' => 
  array (
    'meta' => 
    array (
      'title' => 'Service và Tầng Nghiệp vụ - Saola Docs',
      'description' => 'Thiết kế Service layer trong Saola: Đóng gói logic nghiệp vụ, tái sử dụng giữa Web và API Controller, quản lý dependency injection.',
      'keywords' => 'saola service, business logic, service layer, dependency injection laravel, service controller',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Service và tầng nghiệp vụ.',
      'desc' => 'Controller chỉ nhận request và trả response. Toàn bộ quy tắc nghiệp vụ nằm ở Service, và Service không bao giờ chạm thẳng vào bảng — nó đi qua Repository.',
    ),
    'section1' => 
    array (
      'kicker' => 'Bốn lớp, mỗi lớp một việc',
      'title' => 'Mỗi tầng chỉ biết tầng ngay dưới nó.',
      'desc' => 'Đường đi của một request luôn theo thứ tự này. Nhảy cóc một tầng là chỗ code bắt đầu rối: controller gọi thẳng model, hay service tự viết query.',
      'controller' => 'Nhận request, gọi service, trả response. Không chứa quy tắc nghiệp vụ.',
      'service' => 'Quy tắc nghiệp vụ, điều phối nhiều repository, phát sự kiện.',
      'repository' => 'Mọi truy vấn dữ liệu. Nơi duy nhất biết tới model.',
      'model' => 'Bảng, quan hệ, cast. Eloquent thuần cộng vài trait của core.',
    ),
    'section2' => 
    array (
      'kicker' => 'Interface trước, cài đặt sau',
      'title' => 'Module tự bind interface của mình.',
      'desc' => 'Controller nhận <code>UserServiceInterface</code> qua constructor, không nhận lớp cụ thể. Đổi cài đặt chỉ sửa một dòng ở provider, không đụng chỗ dùng.',
    ),
    'section3' => 
    array (
      'kicker' => 'Nơi nghiệp vụ sống',
      'title' => 'Service nhận repository, không nhận model.',
      'desc' => '<code>Saola\\Core\\Services\\Service</code> mang sẵn ba trait: <code>EventMethods</code> cho <code>on()</code>/<code>trigger()</code>, <code>MagicMethods</code> cho truy cập động, và <code>SmartInit</code> để khởi tạo phụ thuộc mà không phải viết constructor dài.',
      'note' => '<code>static::on()</code> đăng ký hook theo TÊN sự kiện chứ không theo instance — module khác nghe được <code>user.created</code> mà không cần biết <code>UserService</code> tồn tại. Đây là đường ghép nối giữa các module.',
      'built_in_title' => 'Service có sẵn trong core',
      'base_service' => 'Service kèm <code>CRUDMethods</code>, dùng khi module chỉ cần CRUD tiêu chuẩn.',
      'module_service' => 'Đọc registry module: slug, prefix, quyền, tiêu đề hiển thị.',
      'view_service' => 'Phân giải đường dẫn view theo context đang phục vụ.',
      'theme_service' => 'Chọn theme và đường dẫn asset tương ứng.',
      'note_return' => 'Service <strong>không</strong> trả về model thô cho tầng trên. Trả Mask hoặc mảng đã lọc — xem Mask &amp; collection.',
    ),
  ),
  'compiler' => 
  array (
    'meta' => 
    array (
      'title' => 'Saola Compiler - Một AST, Hai Output Đồng bộ',
      'description' => 'Khám phá trình biên dịch Saola: Phân tích cú pháp template .sao thành AST duy nhất và sinh mã Blade SSR và TypeScript CSR hoàn toàn đồng bộ.',
      'keywords' => 'saola compiler, ast, blade generator, typescript generator, ssr csr sync, single source',
    ),
    'hero' => 
    array (
      'kicker' => 'Source synchronization',
      'title' => 'Một AST.<br><em>Hai output đồng bộ.</em>',
      'desc' => 'Compiler không chỉ đổi syntax. Nó bảo toàn ý nghĩa của view giữa Blade SSR và JavaScript runtime.',
    ),
    'semantics' => 
    array (
      'kicker' => 'Những khái niệm dễ nhầm',
      'title' => 'Include tạo view.<br>Children tạo vị trí.',
      'include_title' => 'Chọn một view khác',
      'include_desc' => '<code class="directive-token">include</code> resolve component từ registry, tạo child ViewController và quản lý lifecycle riêng.',
      'include_li1' => 'Có identity của view',
      'include_li2' => 'Có data/props riêng',
      'include_li3' => 'Có thể lồng include',
      'children_title' => 'Chọn lúc nội dung được render',
      'children_desc' => '<code class="directive-token">children</code> là outlet lazy. Nội dung không bị append trực tiếp; nó chỉ render khi traversal gặp đúng directive.',
      'children_li1' => 'Giữ context của caller',
      'children_li2' => 'Đúng thứ tự DOM',
      'children_li3' => 'Hydrate và rerender cùng contract',
      'root_title' => 'View ngoài cùng vẫn là view',
      'root_desc' => 'AST gốc không tự trở thành children. Khi được route hoặc include resolve, nó là một view với wrapper và lifecycle rõ ràng.',
      'root_li1' => 'Route có thể mount trực tiếp',
      'root_li2' => 'Include có thể mount làm con',
      'root_li3' => 'Ownership không nhập nhằng',
    ),
    'directives' => 
    array (
      'kicker' => 'Cùng nghĩa ở cả hai phía',
      'title' => 'Template là contract,<br>không phải chuỗi HTML.',
      'extends' => 'Resolve layout chain',
      'block' => 'Đăng ký và mount nội dung vào outlet',
      'include' => 'Tạo child view theo registry hiện tại',
      'children' => 'Render lazy child content tại vị trí khai báo',
      'if_for' => 'Tạo vùng reactive có marker ổn định',
      'click_bind' => 'Nối event và state dependency',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Cấu trúc file .sao',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'core_kit' => 
  array (
    'meta' => 
    array (
      'title' => 'Hạ tầng Lõi (Core Kit) - Saola Docs',
      'description' => 'Hạ tầng nền tảng của Saola: Router, Service Container, Event Dispatcher, Middleware và hệ sinh thái các package cốt lõi.',
      'keywords' => 'saola core kit, ha tang loi, laravel core, service container, event dispatcher',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Hạ tầng lõi.',
      'desc' => 'Ngoài bốn tầng nghiệp vụ, core còn mang sẵn một bộ hạ tầng: view engine, cache, hàng đợi, mail, đa ngôn ngữ, HTTP client, file và tác vụ bất đồng bộ.',
    ),
    'engines' => 
    array (
      'kicker' => 'Nơi view được phân giải',
      'title' => 'Engine là phần chạy dưới mọi request.',
      'desc' => 'Đây là nhóm bạn hiếm khi gọi trực tiếp nhưng luôn phụ thuộc vào. <code>ViewContextManager</code> chính là thứ cấp bảng biến hệ thống, còn <code>ViewPathResolver</code> là thứ biến <code>__layout__ + \'docs\'</code> thành file thật.',
      'vc_manager' => 'Giữ cấu hình từng context và dựng bảng biến đường dẫn',
      'vc_registry' => 'Sổ context theo request — Octane không rò state sang request sau',
      'vp_resolver' => 'Biến biến đường dẫn thành file view thật',
      'view_engine' => 'Render view và quản lý vòng đời phía server',
      'view_data' => 'Gom dữ liệu đưa xuống view, gồm cả phần cho hydrate',
      'cache_engine' => 'Cache theo domain và key chuẩn hoá — nền cho <code>CacheAction</code> của repository',
      'shortcode' => 'Thẻ ngắn trong nội dung do người dùng nhập: <code>add</code>, <code>remove</code>, <code>apply</code>',
      'dcrypt' => 'Mã hoá/giải mã hai chiều cho dữ liệu cần giấu mà vẫn phải đọc lại',
      'jsondata' => 'Đọc ghi cấu trúc JSON như một kho dữ liệu nhỏ',
    ),
    'async' => 
    array (
      'kicker' => 'Việc chạy ngoài request',
      'title' => 'Hàng đợi, mail và tác vụ bất đồng bộ.',
      'queue' => '<code>add()</code> đẩy việc vào hàng đợi, <code>delay()</code> hoãn, <code>setTimeout()</code> giới hạn thời gian chạy, <code>enabled()</code> để tắt trong môi trường không có worker',
      'queue_work' => 'Đơn vị công việc mà worker nhặt lên xử lý',
      'email' => 'Dựng và gửi mail: <code>addAddress()</code> rồi gửi; <code>__call</code> chuyển tiếp sang message của mailer bên dưới',
      'mailer_job' => 'Gửi mail qua hàng đợi thay vì chặn request',
      'await' => 'Chờ kết quả bất đồng bộ trong luồng PHP đồng bộ',
      'promise' => 'Ghép nhiều tác vụ chạy song song rồi gom kết quả',
      'note' => '<code>Queue::enabled()</code> tồn tại để cùng một đoạn code chạy được ở máy dev không bật worker: hàng đợi tắt thì việc chạy đồng bộ ngay, không cần rẽ nhánh trong nghiệp vụ.',
    ),
    'outbound' => 
    array (
      'kicker' => 'Mạng, file, ngôn ngữ',
      'title' => 'Ba nhóm còn lại.',
      'http_client' => 'Gọi API bên ngoài; <code>HttpPromise</code> cho nhiều request song song',
      'base_api' => 'Lớp nền để bọc một API bên thứ ba thành service của dự án',
      'crawler' => 'Lấy và bóc tách nội dung trang ngoài',
      'file' => '<code>setPath</code>, <code>setContent</code>, <code>pull</code>, <code>push</code>, <code>update</code> — thao tác file theo đối tượng',
      'converter' => 'Chuyển định dạng và nhận dạng loại file',
      'uploaded' => 'File người dùng tải lên — đi cùng <code>ModelFileMethods</code> ở tầng model',
      'locale' => '<code>set</code>, <code>get</code>, <code>setDefault</code>, <code>setCurrent</code> — ngôn ngữ hiện hành của request',
      'locale_desc' => 'Chuỗi dạng <code>@text:admin.users.module.title</code> trong khai báo module đi qua đúng tầng <code>Locale</code> này — nhờ vậy tiêu đề module dịch được mà không phải viết code rẽ nhánh.',
      'note' => 'Trang này chỉ điểm mặt để bạn biết cái gì có sẵn. Cách dùng chi tiết của từng nhóm nằm trong <code>core/docs</code> và thư mục <code>examples</code>.',
    ),
  ),
  'getting_started' => 
  array (
    'meta' => 
    array (
      'title' => 'Bắt đầu với Saola - Hướng dẫn Từng bước từ Route đến SPA',
      'description' => 'Hướng dẫn cài đặt và thiết lập dự án Saola từ route đầu tiên: composer require, npm install, module, view .sao, biên dịch và kiểm tra.',
      'keywords' => 'bat dau saola, getting started saola, cai dat saola, saoc, npm saolabs builder, laravel spa tutorial',
    ),
    'hero' => 
    array (
      'kicker' => 'Từ route đầu tiên',
      'title' => 'Giữ cách Laravel nghĩ.<br><em>Thêm cách SPA chạy.</em>',
      'desc' => 'Bắt đầu từ module, route và controller quen thuộc; Saola thêm view source và pipeline biên dịch phía trên chúng.',
      'time' => '5 bước',
      'requires' => 'PHP 8.3+ và Node.js',
    ),
    'aside_title' => 'TRÊN TRANG NÀY',
    'steps' => 
    array (
      's0_kicker' => 'Hai trình quản lý gói',
      's0_title' => 'Compiler qua Composer, builder qua npm.',
      's0_desc' => 'Trình biên dịch là package PHP nên đi bằng Composer; lớp điều phối build là package Node nên đi bằng npm. Composer tạo <code>vendor/bin/saoc</code> và builder tự dò tới đó — không cần cấu hình gì thêm.',
      's0_tip' => 'Muốn trỏ tới bản khác thì đặt <code>SAOLA_PHP_COMPILER</code> (đường dẫn tới <code>saoc</code>) hoặc <code>SAOLA_PHP_BINARY</code> (chọn bản PHP).',
      's1_kicker' => 'Module first',
      's1_title' => 'Khai báo route trong context.',
      's1_desc' => 'Module giữ controller, service và route gần nhau. Context quyết định registry và asset bundle nào phục vụ request.',
      's2_kicker' => 'One source',
      's2_title' => 'Tạo view <code>.sao</code>.',
      's2_desc' => 'Template có thể extends layout, điền block, khai báo state và gắn event. Compiler dùng cùng nguồn để tạo Blade và JavaScript.',
      's3_kicker' => 'Dual output',
      's3_title' => 'Compile đúng context.',
      's3_desc' => 'Build tạo Blade view, JavaScript view registry và bundle client tương ứng. Watch mode giữ hai output đồng bộ trong lúc phát triển.',
      's4_kicker' => 'Both paths',
      's4_title' => 'Kiểm tra SSR lẫn SPA.',
      's4_desc' => 'Tải trực tiếp URL để xác nhận HTML đầu tiên, sau đó điều hướng nội bộ, tương tác state, back/forward và kiểm tra không có listener trùng.',
      'check1' => 'View có nội dung khi JavaScript chưa chạy',
      'check2' => 'Hydration không tạo DOM hoặc event lần hai',
      'check3' => 'Route context đúng với web/admin/mobile',
      'check4' => 'Rerender chỉ thay vùng reactive liên quan',
    ),
    'cta' => 
    array (
      'kicker' => 'Đừng chỉ đọc sơ đồ',
      'title' => 'Xem state và navigation<br>trên một view đang chạy.',
      'button' => 'Mở Todo demo ↗',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Kiến trúc hệ thống',
      'button' => 'Đọc tiếp →',
    ),
    'nav' => 
    array (
      'install' => '00 / Cài đặt',
      'module' => '01 / Module',
      'view' => '02 / View',
      'compile' => '03 / Compile',
      'verify' => '04 / Verify',
    ),
  ),
  'lifecycle' => 
  array (
    'meta' => 
    array (
      'title' => 'Vòng đời View và DOM Marker - Saola Docs',
      'description' => 'Tìm hiểu vòng đời view (View Lifecycle) và cơ chế DOM Marker trong Saola: init, mount, update, destroy và cách marker giữ vị trí cấu trúc DOM.',
      'keywords' => 'saola lifecycle, view lifecycle, dom marker, mount update destroy, marker hydration',
    ),
    'hero' => 
    array (
      'kicker' => 'RUNTIME',
      'title' => 'Vòng đời và marker.',
      'desc' => 'ViewController là một state machine bảy chuyển trạng thái. Marker comment là hợp đồng để client nhận lại DOM server đã render thay vì dựng lại từ đầu.',
    ),
    'section1' => 
    array (
      'kicker' => 'Trạng thái quan sát được',
      'title' => 'Bảy chuyển trạng thái, mỗi cái một cặp hook.',
      'desc' => 'ViewController là một state machine: <code>created → active ⇄ paused → destroyed</code>. Mỗi chuyển trạng thái bắn ra một cặp hook trước và sau, khai báo thẳng trong <code>&lt;script setup&gt;</code>.',
      'mounting' => 'DOM gắn vào tài liệu thật, style và script của view được acquire',
      'starting' => 'Subscribe reactive và gắn event; chạy sau render và commit data',
      'pausing' => 'Rời DOM để vào PageCache; state chuyển sang chế độ ghi dirty',
      'resuming' => 'Quay lại từ PageCache; flush dirty rồi gắn lại DOM',
      'stopping' => 'Huỷ subscribe, DOM vẫn còn nguyên',
      'unmounting' => 'Gỡ DOM khỏi tài liệu, release asset theo ref-count',
      'destroying' => 'Dọn toàn bộ: abort event, huỷ subscription, destroy con theo thứ tự ngược',
      'note' => '<strong>Cú pháp chuẩn:</strong> Các hook được khai báo trực tiếp dưới dạng <code>function</code> ở cấp ngoài cùng của <code>&lt;script setup lang="ts"&gt;</code> (ví dụ: <code>function started() &#123; ... &#125;</code>), không cần bọc trong <code>export default</code>.<br><br>Alias tương thích bản cũ vẫn chạy: <code>onMounted</code> ≈ <code>started</code>, <code>onPause</code> ≈ <code>paused</code>, <code>onResume</code> ≈ <code>resumed</code>, <code>onDeactivated</code> ≈ <code>stopped</code>, <code>onDestroy</code> ≈ <code>destroyed</code>. Hook async không chặn điều hướng nhưng promise bị reject vẫn được log.',
    ),
    'demo' => 
    array (
      'kicker' => 'State Machine trong thực tế',
      'title' => 'Quan sát Vòng đời View tương tác.',
      'desc' => 'View bạn đang đọc chính là một instance của <code>ViewController</code> đang ở trạng thái <code>active</code>. Khi bấm nút kích hoạt re-render, Element API chỉ cập nhật đúng node nội suy và kích hoạt micro-tick:',
      'card_tag' => 'Trạng thái View Instance Hiện Tại',
      'status' => 'Trạng thái: <code>active</code>',
      'status_sub' => '(DOM mounted &amp; subscribed)',
      'interactions_prefix' => 'Số lượt tương tác:',
      'interactions_suffix' => 'Vùng marker: <code>&lt;!--s:o:...-s--&gt;</code> được cập nhật tức thì.',
      'btn' => 'Bắn sự kiện update (+1)',
    ),
    'hydration' => 
    array (
      'kicker' => 'Nhận DOM thay vì dựng lại',
      'title' => 'Marker là hợp đồng giữa hai bên.',
      'desc' => 'Server bọc mỗi vùng động bằng comment marker; client tìm đúng cặp marker đó để claim. Format được định nghĩa ở đúng hai nơi và bắt buộc phải khớp: <code>MarkerRegistry</code> phía client và <code>ViewStorageManager</code> phía server.',
      'm_v' => 'Wrapper — biên của một view, id là <code>viewId</code>',
      'm_r' => 'Reactive — vùng if, foreach, switch',
      'm_o' => 'Output — giá trị nội suy',
      'm_b' => 'Block và BlockOutlet',
      'm_c' => 'Component, Fragment, Yield',
      'm_fe' => 'Marker của foreach, forelse, each',
      'order_title' => 'Thứ tự khi hydrate',
      'order_desc' => 'Khác CSR ở chỗ state được commit <em>trước</em> khi render, vì factory của vùng điều kiện phụ thuộc state — sai state thì sinh sai element và claim trượt DOM.',
      'step1' => '<code>commitData()</code> khôi phục state đúng bằng giá trị server.',
      'step2' => '<code>flushNow()</code> khi chưa subscribe — bỏ pending để không render lại phá DOM vừa claim.',
      'step3' => '<code>render()</code> tạo cây object và claim DOM, tuyệt đối không <code>appendChild</code>.',
      'step4' => 'Đổi <code>initMode</code> sang <code>create</code> — từ đây mọi re-render là CSR bình thường.',
      'step5' => '<code>start()</code> gắn subscription và event, rồi kích hoạt vùng.',
      'note' => 'Html claim bằng class <code>{viewId}-{hash}</code>, các element dạng marker claim bằng cặp comment. Không tìm thấy thì element tự tạo mới — hydration một phần vẫn chạy chứ không vỡ trang.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Router & PageCache',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'contexts' => 
  array (
    'meta' => 
    array (
      'title' => 'Context, Module và Controller - Saola Docs',
      'description' => 'Tổ chức ứng dụng với Context, Module và Controller trong Saola: Phân chia không gian route, cô lập asset bundles và module discovery.',
      'keywords' => 'saola context, module laravel, controller saola, module discovery, context registry',
    ),
    'hero' => 
    array (
      'kicker' => 'NỀN TẢNG',
      'title' => 'Context, module và controller.',
      'desc' => 'Context là biên giới thật giữa web, admin, api và mobile. Module là đơn vị tổ chức code tự khai báo route của mình. Controller biết mình đang phục vụ context nào.',
    ),
    'section1' => 
    array (
      'kicker' => 'Nhiều mặt tiền, một lõi',
      'title' => 'Context là biên giới thật, không phải thư mục.',
      'desc' => 'Mỗi context có prefix, middleware, permission, thư mục view, registry và bundle JavaScript riêng. Cùng một module có thể phục vụ cả ba mà không trộn route hay asset của nhau.',
      'web_desc' => 'Website công khai — SSR rồi hydrate thành SPA',
      'admin_desc' => 'Khu quản trị, middleware <code>auth</code> + <code>permission:admin</code>',
      'api_desc' => 'RESTful JSON, không render view',
      'mobile_desc' => 'Context thứ tư cho webview/PWA, cùng cơ chế',
      'reg_title' => 'Đăng ký context',
      'note' => 'Context không chỉ là namespace: <code>ViewContextService</code> giữ registry theo request. Worker sống lâu (Octane) không làm rò state của request trước sang request sau.',
    ),
    'section2' => 
    array (
      'kicker' => 'Đơn vị tổ chức code',
      'title' => 'Module tự khai báo, hệ thống tự tìm.',
      'desc' => 'Mỗi thư mục dưới <code>app/Modules/</code> có <code>ModuleServiceProvider.php</code> sẽ được nạp tự động — đệ quy, nên module lồng module vẫn chạy. Không có file danh sách nào phải sửa khi thêm module mới.',
      'card1_tag' => 'Cấu trúc',
      'card1_title' => 'Bên trong một module',
      'card1_desc1' => '<code>Http/Controllers/{Web,Admin,Api}</code> · <code>Http/Requests</code> · <code>Models</code> · <code>Repositories</code> · <code>Services</code> · <code>Masks</code>.',
      'card1_desc2' => 'Chỉ tạo thư mục nào thực sự cần — module chỉ có view như <code>Ping</code> thì chỉ có một controller.',
      'card2_tag' => 'Route',
      'card2_title' => 'Fluent API theo context',
      'card2_desc1' => '<code>module()</code> nhận slug, prefix và priority; <code>controller()</code>, <code>as()</code>, <code>title()</code> rồi <code>group()</code> khai báo từng verb.',
      'card2_desc2' => 'Route đăng ký trong <code>routes()</code> của module, không dồn vào <code>routes/web.php</code>.',
    ),
    'section3' => 
    array (
      'kicker' => 'Ba base, một hình dạng response',
      'title' => 'Controller biết mình đang ở context nào.',
      'web_desc' => '<code>response()</code> tự resolve blade path từ route name; request nào expect JSON thì trả JSON',
      'admin_desc' => 'Sẵn index · list · detail · create · edit · trash kèm validation',
      'api_desc' => 'Bộ <code>jsonSuccess/jsonError/jsonCreated/jsonNotFound/jsonConflict/jsonValidationError</code>',
      'shape_title' => 'Hình dạng response API',
      'note' => 'Cùng một controller phục vụ được cả SSR lẫn SPA: <code>response()</code> nhìn header <code>X-Sao-Response</code> và <code>X-Saola-View-Revision</code> do <code>HttpService</code> tự gắn để quyết định trả HTML hay JSON payload cho view runtime.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Nguồn context, App & theme',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'context_packages' => 
  array (
    'meta' => 
    array (
      'title' => 'Nguồn context, App và theme - Saola Docs',
      'description' => 'Tự viết context hoặc dùng gói có sẵn; tổ chức logic qua App, tách theme và kiểm tra SSR/hydration.',
    ),
    'hero' => 
    array (
      'kicker_badge' => 'CONTEXT',
      'kicker' => 'NGUỒN & GÓI',
      'title' => 'Nguồn context, App và theme.',
      'desc' => 'Tự viết web/admin hoặc cài gói cung cấp sẵn. Logic nằm trong app, giao diện nằm trong views hoặc themes.',
    ),
    'note1' => 'Hướng dẫn source mode dưới đây thuộc bộ core/client/builder/admin đang phát triển local, chưa phát hành đồng bộ lên registry. Starter đã chuyển view vào web/themes/default/views, giữ mapping tường minh, mode published và dependency đã ghim. Chỉ bật mode mới khi đã cài bộ phiên bản tương thích.',
    'h2_structure' => 'Tự viết context với cấu trúc tối thiểu.',
    'p_structure' => 'Chỉ cần compiler, client và builder; Laravel SSR dùng thêm core. Gói web/admin và context manifest là tùy chọn. Backend vẫn khai báo route, view context, dữ liệu và quyền của ứng dụng.',
    'p_env' => 'Chọn nguồn trong <code>.env</code>. Tên context tùy ý; ví dụ dưới dùng <code>studio</code>.',
    'mode_standalone' => 'Nguồn tự viết tại app/assets/views, không cần gói context.',
    'mode_theme' => 'App dùng chung, chọn views/assets từ themes/{name} lúc build.',
    'mode_package' => 'Nguồn từ gói Composer đã cài, kết hợp override của project.',
    'mode_published' => 'Giữ pipeline nguồn đã publish và mapping hiện có.',
    'mode_auto' => 'Giữ cấu hình/publication cũ; nếu chưa có thì khám phá gói hoặc cây nguồn local.',
    'p_env_rules' => 'Biến theo context thắng biến toàn cục. Biến môi trường của tiến trình thắng file .env. <code>standalone</code> là cách chọn nguồn context; xuất website tĩnh dùng lệnh <code>sao-dist</code> riêng.',
    'h2_app' => 'Đăng ký chức năng qua App.',
    'p_app1' => 'Bootstrap đăng ký bundle một lần. Service dùng chung cung cấp API; factory tạo form/controller mới cho mỗi view cần trạng thái riêng.',
    'p_app2' => 'View gọi <code>App.Demo.next(count)</code>. Gói admin cung cấp <code>App.Admin</code>; API của project tự đăng ký, chẳng hạn <code>App.Web</code>. Khai báo thêm interface <code>Application</code> và <code>ApplicationInterface</code> của client để TypeScript kiểm tra phương thức. Không import file triển khai của gói từ từng theme.',
    'p_app3' => 'Mỗi view hủy listener, request và controller do nó sở hữu trong lifecycle cleanup; khi pause cần ngừng tác vụ không nên tiếp tục trong cache. Hai form đang mở phải có draft và lỗi validation riêng.',
    'h2_theme' => 'Đổi theme, giữ nguyên logic.',
    'p_theme_detail' => 'Tên view theo thư mục: <code>studio.themes.paper.views.pages.home</code>. Context đặt base <code>studio.themes.paper.views</code> để suy ra layout/component/module; dùng <code>@extends(__layout__ + \'base\')</code> hoặc <code>@import(__component__ + \'card\')</code> thay vì prefix cố định. Standalone mặc định dùng <code>studio.views</code>; có thể khai namespace riêng nếu muốn. Đổi mode hoặc local theme cần compile, build lại Vite, cập nhật config cache và restart worker. Theme từ gói có registry chunk riêng và lựa chọn từ server theo request; đây là cơ chế khác với local theme chọn lúc build.',
    'h2_build' => 'Build và kiểm tra từ đầu đến cuối.',
    'p_build1' => 'Pipeline source mode hiện được kiểm với Vite. Context theo quy ước không bắt buộc sao.config.json. TypeScript có thể extends <code>resources/js/saola/tsconfig.contexts.json</code> được sinh sau lần compile đầu.',
    'p_build2' => 'Kiểm tra HTML server và client cùng theme, SSR node được claim, sự kiện hoạt động, form giữ draft khi lỗi và cleanup khi đổi trang. Builder chỉ dọn output do nó sở hữu; giữ nguyên nguồn tự viết khi chuyển mode. Project đã publish cần giữ các override có chủ đích trước khi chọn package mode để tránh che thay đổi từ gói.',
    'note2' => 'Gate phát triển <code>npm run test:context-sources</code> trong repository builder kiểm archive npm → compile → typecheck → Vite → SSR Laravel → hydrate → CSR trên jsdom. Cài sạch từ registry và kiểm trình duyệt thật vẫn là cổng nghiệm thu phát hành riêng.',
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Compiler & AST',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'admin' => 
  array (
    'meta' => 
    array (
      'title' => 'Quản Trị Admin Panel - Saola Docs',
      'description' => 'Tài liệu kiến trúc Saola Admin 0.1.0: gói saola/admin, ResourceStore, giao diện published, hợp đồng mutation _api, kiểm soát quyền và quản lý tài nguyên.',
      'keywords' => 'saola admin, quan tri saola, laravel admin spa, resource store, admin themes, saola admin contract',
    ),
    'hero' => 
    array (
      'kicker' => 'QUẢN TRỊ & BACKOFFICE',
      'title' => 'Quản trị Admin Panel.',
      'desc' => 'Gói <code>saola/admin</code> cung cấp nền tảng quản trị backoffice SPA đồng bộ hoàn toàn với backend Laravel: tự động dựng bảng dữ liệu, bộ lọc, form nhập liệu, thư viện media và quản lý ngôn ngữ.',
      'composer_pkg' => 'saola/admin',
      'frontend_style' => 'Published (classic, material)',
      'protocol' => '_api REST (Idempotent)',
    ),
    'demo_note' => '<strong>Thử nghiệm trực tiếp:</strong> Hệ thống admin hiện có sẵn tại <code>/admin/users</code> và <code>/admin/pwa</code>. Khi bật cờ <code>SAOLA_ADMIN_ENABLED=true</code> trong <code>.env</code>, bạn có thể đăng nhập và trải nghiệm toàn bộ bảng quản trị với hai chủ đề giao diện (Classic &amp; Material).',
    's1_kicker' => 'KIẾN TRÚC',
    's1_sub' => 'Thiết kế không ràng buộc & Renderer dùng chung',
    's1_title' => 'Mô hình ResourceStore & Đăng ký Module.',
    's1_desc' => 'Khác với các hệ thống admin truyền thống đòi hỏi sinh hàng loạt view CRUD cho từng model, <code>saola/admin</code> sử dụng cơ chế <strong>Shared Renderer</strong>. Module nghiệp vụ chỉ cần khai báo menu, schema danh sách (list columns) và form fields qua <code>ModuleServiceProvider</code>:',
    'theme1_title' => 'Classic Theme',
    'theme1_desc' => 'Giao diện bảng biểu hành chính chuẩn mực, tối ưu hóa hiển thị dữ liệu cô đọng, đường kẻ nét thanh, tải nhanh và tiết kiệm diện tích màn hình.',
    'theme2_title' => 'Material Theme',
    'theme2_desc' => 'Giao diện hiện đại theo phong cách Material Design với thẻ bo góc, đổ bóng mềm, avatar người dùng, trường nhập liệu nổi và hiệu ứng chuyển động mượt.',
    'cli_title' => 'Các lệnh quản trị và biên dịch:',
    's3_kicker' => 'GIAO THỨC MUTATION',
    's3_sub' => 'Idempotency & Concurrency Control',
    's3_title' => 'Hợp đồng API Đột biến Dữ liệu (_api).',
    's3_desc' => 'Mọi thao tác sửa đổi dữ liệu từ giao diện Admin được thực hiện qua kênh đồng bộ <code>_api</code> đảm bảo tính toàn vẹn tuyệt đối:',
    'api_post' => 'Tạo mới bản ghi. Client gửi kèm <code>requestId</code> (UUID v4) trong header/payload. Nếu gửi lặp do rớt mạng, server trả kết quả đã lưu mà không tạo trùng bản ghi.',
    'api_put' => 'Cập nhật bản ghi. Client bắt buộc gửi kèm mã <code>revision</code> hiện tại. Nếu bản ghi đã bị thay đổi bởi người khác, server phản hồi <code>409 Conflict</code>.',
    'api_bulk' => 'Thao tác hàng loạt (xóa, đổi trạng thái) có transaction bọc ngoài và ghi audit log chi tiết.',
    's4_kicker' => 'BẢO MẬT & CẤU HÌNH',
    's4_sub' => 'Đóng mở an toàn',
    's4_title' => 'Bảo mật & Kiểm soát Truy cập.',
    's4_desc' => 'Bảng quản trị tuân thủ nguyên tắc <em>Secure by Default</em> (Mặc định an toàn):',
    'sec_li1' => '<strong>Cờ toàn cục:</strong> Biến môi trường <code>SAOLA_ADMIN_ENABLED=false</code> mặc định ngăn chặn hoàn toàn việc mở panel trên môi trường production khi chưa hoàn tất cấu hình.',
    'sec_li2' => '<strong>Middleware cách ly:</strong> Lớp <code>EnsureAdminEnabled</code> khóa cứng mọi endpoint admin kể cả route PWA hay User khi cờ tắt.',
    'sec_li3' => '<strong>Phân quyền Gate:</strong> Bắt buộc vượt qua Gate <code>access-admin</code> của Laravel cùng các Policy chi tiết (<code>users.viewAny</code>, <code>users.create</code>, <code>users.update</code>...).',
    'next_title' => 'Trải nghiệm trực tiếp ngay bây giờ',
    'next_desc' => 'Khám phá cách hoạt động của Admin Panel và các mô đun tích hợp sẵn trong repo:',
    'btn_user_mod' => '← Mô đun User & Phân quyền',
    'btn_showcase' => 'Xem Showcase Ví Dụ Thực Tế →',
  ),
  'user_module' => 
  array (
    'meta' => 
    array (
      'title' => 'Mô Đun User & Kiến Trúc Chuẩn - Saola Docs',
      'description' => 'Kiến trúc mô đun chuẩn trong Saola: Authenticatable model, Repository pattern, Service layer, đa ngữ cảnh Web, Admin, API và kiểm soát phân quyền.',
      'keywords' => 'saola user module, authenticatable model, saola repository, module service, user policy, profile laravel spa',
    ),
    'hero' => 
    array (
      'kicker' => 'KIẾN TRÚC MÔ ĐUN CHUẨN',
      'title' => 'Mô đun User & Phân quyền.',
      'desc' => 'Mô đun User đại diện cho kiến trúc chuẩn mực của một tính năng nghiệp vụ trong Saola: một danh tính duy nhất chia sẻ an toàn qua ba ngữ cảnh Web, Admin và API.',
      'model_val' => 'Authenticatable (Core)',
      'data_val' => 'Repository & Service',
      'ctrl_val' => 'UserPolicy & FormRequest',
    ),
    'demo_note' => '<strong>Thử nghiệm trực tiếp:</strong> Bạn có thể truy cập trang <a href="/users/profile" style="text-decoration: underline; font-weight: bold;">Hồ Sơ Cá Nhân (/users/profile)</a> để kiểm tra luồng xem thông tin và đổi mật khẩu có xác thực mật khẩu cũ với SSR + CSR hydration mượt mà!',
    's1_kicker' => 'NGUYÊN TẮC CỐT LÕI',
    's1_sub' => 'Một model cho một danh tính',
    's1_title' => 'Một Model Duy Nhất Cho Mọi Ngữ Cảnh.',
    's1_desc' => 'Hệ thống không chia tách nhiều model như <code>AdminUser</code>, <code>ApiUser</code> hay <code>WebUser</code>. Toàn bộ hệ sinh thái chia sẻ một model cốt lõi duy nhất: <code>App\\Modules\\User\\Models\\User</code> kế thừa <code>Saola\\Core\\Models\\Authenticatable</code>:',
    's2_kicker' => 'LUỒNG DỮ LIỆU',
    's2_sub' => 'Phân tách trách nhiệm rõ ràng',
    's2_title' => 'Kiến trúc Controller → Service → Repository.',
    's2_desc' => 'Mọi nghiệp vụ và tương tác cơ sở dữ liệu đều tuân thủ luồng phân tầng nghiêm ngặt:',
    'repo_desc' => 'Kế thừa <code>Saola\\Core\\Database\\Repositories\\BaseRepository</code>. Quản lý CRUD, query scope, cache và transaction database.',
    'service_desc' => 'Kế thừa <code>Saola\\Core\\Services\\ModuleService</code>. Chứa logic nghiệp vụ: whitelist dữ liệu cá nhân, reset trạng thái xác thực email, kiểm tra mật khẩu hiện tại.',
    'formreq_desc' => 'Các lớp kiểm tra dữ liệu độc lập: <code>CreateUserRequest</code>, <code>UpdateUserRequest</code>, <code>UpdateProfileRequest</code>, <code>UpdatePasswordRequest</code>.',
    's3_kicker' => 'ĐA NGỮ CẢNH',
    's3_sub' => '3 Ngữ cảnh - 3 Trách nhiệm',
    's3_title' => 'Cách 3 Ngữ cảnh sử dụng Mô đun User.',
    'web_title' => 'Quản lý Hồ sơ (/users/profile)',
    'web_desc' => 'Người dùng tự xem và cập nhật họ tên, email của mình. Cập nhật mật khẩu tại <code>PUT /users/password</code> có xác minh mật khẩu cũ. Render SSR lần đầu, sau đó hydrate SPA không reload.',
    'admin_title' => 'Quản trị Viên (/admin/users)',
    'admin_desc' => 'Giao diện Shared Renderer: danh sách phân trang, tìm kiếm theo cột, tạo mới và chỉnh sửa qua kênh <code>_api</code> có <code>requestId</code> (chống gửi trùng) và <code>revision</code> (khóa lạc quan).',
    'next_title' => 'Khám phá tiếp',
    'btn_profile' => 'Xem Trang Hồ Sơ Thực Tế →',
    'btn_admin' => 'Quản trị Admin Panel →',
  ),
  'language' => 
  array (
    'meta' => 
    array (
      'title' => 'Hệ Thống Đa Ngôn Ngữ (i18n) - Saola Docs',
      'description' => 'Kiến trúc đa ngôn ngữ Saola: mảng seed PHP, dynamic database resolver, header X-Saola-Language, hàm trans/text và cơ chế đổi ngôn ngữ có dirty form guard.',
      'keywords' => 'saola i18n, saola ngon ngu, da ngon ngu laravel spa, trans helper, x-saola-language, dirty form guard',
    ),
    'hero' => 
    array (
      'kicker' => 'QUỐC TẾ HÓA & NGÔN NGỮ',
      'title' => 'Hệ thống Đa ngôn ngữ (i18n).',
      'desc' => 'Saola tích hợp hệ thống đa ngôn ngữ toàn diện từ máy chủ đến trình duyệt: biên dịch tĩnh key trong template, nạp từ điển động qua API và bảo vệ dữ liệu đang nhập khi chuyển đổi ngôn ngữ.',
      'seed_source' => 'lang/{locale}/*.php',
      'client_runtime' => 'trans() & App.Helper.text()',
      'network_opt' => 'Header X-Saola-Language',
    ),
    'demo_note' => '<strong>Xem trực tiếp cách hoạt động:</strong> Mở trang <a href="/language-demo" style="text-decoration: underline; font-weight: bold;">Trải nghiệm Đổi Ngôn Ngữ (/language-demo)</a> để thử nghiệm bấm chuyển giữa Tiếng Việt và Tiếng Anh, kiểm tra dirty-form guard khi đang gõ vào ô nháp!',
    's1_kicker' => 'NGUỒN KHAI BÁO',
    's1_sub' => 'PHP Mảng Seed & Cấu hình',
    's1_title' => 'Cấu trúc tệp ngôn ngữ nguồn.',
    's1_desc' => 'Dự án khai báo các bản dịch ban đầu dưới dạng mảng PHP đặt tại <code>lang/{locale}/saola.php</code>. Tên tệp không bị ép thành tiền tố của key; các key có thể ở cấp gốc hoặc lồng nhau tùy ý:',
    's2_kicker' => 'CÚ PHÁP BIỂU THỨC',
    's2_sub' => 'Sử dụng trong file .sao',
    's2_title' => 'Cú pháp dịch tự nhiên trong template.',
    's2_desc' => 'Trong tệp view <code>.sao</code>, bạn sử dụng cú pháp Laravel <code>__(\'key\')</code> hoặc <code>text(\'key\')</code> quen thuộc. Compiler <code>saola/compiler</code> sẽ tự động biên dịch thành hàm gọi tương ứng cho cả hai môi trường:',
    'ssr_desc' => 'Biên dịch thành <code>text(\'key\', $params, $default, $locale)</code> gọi qua Core Database TextResolver.',
    'csr_desc' => 'Biên dịch thành <code>App.Helper.text(\'key\', params, default)</code> tra cứu tức thì trong từ điển client.',
    's3_kicker' => 'TỐI ƯU BĂNG THÔNG',
    's3_sub' => 'Giảm tải truyền tải từ điển',
    's3_title' => 'Cơ chế X-Saola-Language Header.',
    's3_desc' => 'Để tối ưu hiệu năng và băng thông di động, runtime <code>@saolabs/client</code> tự động gắn header HTTP <code>X-Saola-Language</code> thông báo danh sách các catalog từ điển mà trình duyệt đã nạp và lưu trong bộ nhớ đệm:',
    's3_li1' => 'Server chỉ trả về các key mới hoặc thay đổi, bỏ qua toàn bộ phần từ điển client đã giữ.',
    's3_li2' => 'Hỗ trợ HTTP <code>ETag</code> và <code>304 Not Modified</code> trên endpoint <code>/system/languages/{scope}/{locale}</code>.',
    's4_kicker' => 'BẢO VỆ DỮ LIỆU',
    's4_sub' => 'Tránh mất dữ liệu form khi đổi ngôn ngữ',
    's4_title' => 'Dirty Form Guard khi đổi ngôn ngữ.',
    's4_desc' => 'Hàm <code>App.Helper.changeLanguage(locale, loader, guard)</code> nhận tham số kiểm tra form bẩn (dirty form guard). Nếu người dùng đang nhập dở dữ liệu vào form, quá trình chuyển đổi sẽ bị tạm chặn để hỏi ý kiến người dùng hoặc thông báo cảnh báo:',
    'next_title' => 'Khám phá tiếp',
    'btn_demo' => 'Trải nghiệm Đổi Ngôn Ngữ Thực Tế →',
    'btn_admin' => 'Quản trị Admin Panel →',
  ),
  'validator' => 
  array (
    'meta' => 
    array (
      'title' => 'Validator và Kiểm tra Dữ liệu vào - Saola Docs',
      'description' => 'Xác thực dữ liệu đầu vào mạnh mẽ với Validator trong Saola: Quy tắc xác thực, tùy biến thông báo lỗi và chuẩn hóa payload.',
      'keywords' => 'saola validator, xac thuc du lieu, request validation, form validation, laravel validation rules',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Validator và dữ liệu vào.',
      'desc' => 'Validator của Saola bọc quanh validator của Laravel nhưng biết tới repository, nên kiểm tra được cả những ràng buộc phải hỏi cơ sở dữ liệu mới trả lời được.',
    ),
    's1' => 
    array (
      'kicker' => 'Rule ở một chỗ',
      'title' => 'Một lớp cho một bộ ràng buộc.',
      'desc' => 'Constructor nhận <code>$request</code> và <code>$repository</code>. Nhờ vậy rule viết được điều kiện dựa trên dữ liệu đang có, không chỉ dựa trên payload.',
    ),
    's2' => 
    array (
      'kicker' => 'Ba bước dựng rule',
      'title' => 'Rule mặc định trước, rule riêng sau, rồi mở rộng.',
      'init' => 'Gắn request và repository vào validator',
      'default_rules' => 'Nạp ràng buộc chung của hệ thống',
      'extends' => 'Chỗ để module cắm thêm rule của riêng nó',
      'methods_title' => 'Method có sẵn',
      'add_rule' => 'Thêm rule lẻ vào bộ đang dựng',
      'check_unique' => 'Kiểm tra trùng qua repository, biết loại trừ chính bản ghi đang sửa',
      'check_ref' => 'Xác nhận khoá ngoại trỏ tới bản ghi có thật',
      'check_date' => 'Ràng buộc khoảng ngày dạng mảng',
      'parse_inputs' => 'Chuẩn hoá payload trước khi đưa vào rule',
      'note' => 'Validator có <code>__get</code> và <code>__call</code> chuyển tiếp thẳng sang <code>$request</code>, nên trong rule cứ viết <code>$this-&gt;email</code> hay <code>$this-&gt;input(\'email\')</code> như đang cầm request.',
    ),
    's3' => 
    array (
      'kicker' => 'Request hay Validator',
      'title' => 'FormRequest cho ràng buộc tĩnh, Validator cho ràng buộc cần dữ liệu.',
      'desc' => 'Module <code>User</code> có sẵn <code>CreateUserRequest</code> và <code>UpdateUserRequest</code> — dạng FormRequest quen thuộc của Laravel, hợp với ràng buộc không cần hỏi cơ sở dữ liệu. Khi rule phải tra bảng, hoặc phải dùng chung giữa nhiều context, đưa xuống Validator để service gọi lại được.',
      'note' => 'Đây mới là phần giới thiệu. Ví dụ chạy được của từng ràng buộc nằm trong <code>examples</code> của core.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Response & Thương lượng đầu ra',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'response' => 
  array (
    'meta' => 
    array (
      'title' => 'Response và Thương lượng Đầu ra - Saola Docs',
      'description' => 'Xử lý phản hồi và thương lượng nội dung (Content Negotiation) trong Saola: Tự động trả về HTML cho SSR hoặc JSON cho SPA và API.',
      'keywords' => 'saola response, content negotiation, ssr html, spa json, response factory',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Response và thương lượng đầu ra.',
      'desc' => 'Một controller phục vụ được cả trình duyệt lẫn API mà không rẽ nhánh: <code>$this-&gt;response()</code> tự quyết trả HTML hay JSON dựa trên chính request.',
    ),
    's1' => 
    array (
      'kicker' => 'Hai kiểu đầu ra',
      'title' => 'Controller không cần biết ai đang gọi.',
      'desc' => 'Đây là lý do gần như mọi controller trong dự án chỉ có một dòng thân hàm. Cùng route đó, trình duyệt nhận trang đã render sẵn, còn <code>fetch</code> nhận JSON.',
      'browser' => 'Accept là HTML → render Blade của route rồi trả trang',
      'api' => 'Accept là JSON, hoặc context <code>api</code> không có view → trả JSON',
    ),
    'demo' => 
    array (
      'kicker' => 'Content Negotiation trong thực tế',
      'title' => 'Mô phỏng cơ chế phản hồi theo ngữ cảnh gọi.',
      'desc' => 'Hãy bấm chuyển chế độ bên dưới để xem cách <code>$this->response($data)</code> tự động biến hoá payload phù hợp:',
      'btn_browser' => 'Trình duyệt (Initial Page Load / SSR)',
      'btn_spa' => 'SPA Client Fetch (Navigation)',
      'btn_api' => 'API Client / Mobile App (forceJson)',
      'headers_browser' => '[REQUEST HEADERS TỪ TRÌNH DUYỆT]',
      'res_browser' => '[RESPONSE TỪ SAOLA: 200 OK — Rendered HTML]',
      'sample_product' => 'Bàn phím cơ Saola Pro',
      'headers_spa' => '[REQUEST HEADERS TỪ SPA ROUTER]',
      'res_spa' => '[RESPONSE TỪ SAOLA: 200 OK — JSON Data + View metadata]',
      'headers_api' => '[REQUEST HEADERS TỪ API CLIENT]',
      'res_api' => '[RESPONSE TỪ SAOLA: 200 OK — Pure JSON Payload]',
      'sample_product_title' => 'Sản phẩm #42 - Saola Ecosystem',
    ),
    's2' => 
    array (
      'kicker' => 'View đến từ tên route',
      'title' => 'Không truyền đường dẫn thì nó tự tra.',
      'desc' => 'Khi không đưa <code>$bladePath</code>, <code>response()</code> hỏi <code>ViewContextManager::routeToViewPathConfig()</code> xem route tên đó ứng với view nào trong context hiện tại. Nhờ vậy một method phục vụ được nhiều route.',
      'note' => 'Vì view suy từ <strong>tên route</strong>, route có tham số (<code>/docs/{slug}</code>) sẽ không có view cố định — và router phía client cũng không dựng được bản đồ path → component cho nó. Đó là lý do tài liệu khai báo 16 route tĩnh thay vì một route tham số.',
    ),
    's3' => 
    array (
      'kicker' => 'Khi cần ép',
      'title' => 'Ba tham số, phần lớn thời gian chỉ dùng tham số đầu.',
      'p_data' => 'Dữ liệu đưa sang view, đồng thời là payload JSON',
      'p_blade' => 'Chỉ định view thay vì để tra theo route name',
      'p_status' => 'Mã HTTP, mặc định 200',
      'p_headers' => 'Header thêm vào response',
      'p_force_json' => 'Luôn trả JSON dù request muốn HTML',
      'p_force_view' => 'Luôn render view',
      'p_include_view' => 'Kèm thông tin view vào payload JSON — router client dùng để biết cần nạp component nào',
      'p_json_opt' => 'Cờ cho <code>json_encode</code>, mặc định <code>JSON_UNESCAPED_UNICODE</code>',
      'note_wants' => '<code>wantsJsonResponse()</code> là nơi quyết định, và <code>autoResponse()</code> dùng khi bạn muốn tự gọi lại logic thương lượng đó ở chỗ khác.',
      'note_model' => 'Đừng đẩy model thô vào <code>$data</code>: nó vừa là dữ liệu view vừa là payload JSON, nên mọi cột của bảng sẽ lộ ra API. Bọc <a href="/docs/mask">Mask</a> trước.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Hạ tầng lõi (Core Kit)',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'mask' => 
  array (
    'meta' => 
    array (
      'title' => 'Mask, Model và Collection - Saola Docs',
      'description' => 'Chuẩn hóa cấu trúc dữ liệu trả về với Mask trong Saola: Định dạng JSON an toàn, che giấu trường nhạy cảm, chuyển đổi Model và Collection.',
      'keywords' => 'saola mask, data mask, json resource, model collection mask, data transformation',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Mask, model và collection.',
      'desc' => 'Model quản lý cấu trúc bảng và truy vấn cơ sở dữ liệu. Mask là lớp mặt nạ đại diện (Proxy/Decorator) bọc ngoài Model để kiểm soát dữ liệu xuất ra ngoài, map các quan hệ sang Mask tương ứng và cung cấp các hàm tiện ích an toàn cho View.',
    ),
    's1' => 
    array (
      'kicker' => 'Model vs Mask',
      'title' => 'Mask là lớp mặt nạ đại diện bảo vệ Model.',
      'desc' => 'Trong kiến trúc Saola, Model không bao giờ được trả thô trực tiếp ra View hoặc API. Thay vào đó, <strong>Mask</strong> đóng vai trò là một Proxy an toàn bao bọc lấy Model:',
      'model_desc' => 'Tầng dữ liệu nội bộ. Quản lý schema bảng, fillable, hidden, relationships và query builder. Chỉ hoạt động trong tầng Backend / Repository.',
      'mask_desc' => 'Mặt nạ đại diện cho một bản ghi Model. Mở quyền gọi các method an toàn qua <code>allow()</code>, chuyển đổi quan hệ liên kết qua <code>map()</code>, và thêm trường dẫn xuất qua <code>onLoaded()</code>.',
      'collection_desc' => 'Tập hợp bọc danh sách nhiều Mask bản ghi, hỗ trợ duyệt mảng, phân trang và tương thích hoàn hảo với JSON Serialization.',
    ),
    's2' => 
    array (
      'kicker' => '4 Hook quan trọng',
      'title' => 'Chu kỳ khởi tạo và nạp dữ liệu của Mask.',
      'desc' => 'Khi một Model được nạp vào Mask, chu trình xử lý diễn ra theo 4 bước tuần tự:',
      'step1' => 'Chạy đầu tiên — nơi gọi <code>$this->allow(...)</code> để mở quyền truy cập method an toàn của Model, và <code>$this->map(...)</code> để định nghĩa Mask cho các quan hệ liên kết (Relations).',
      'step2' => 'Chạy trước khi nạp các quan hệ dữ liệu liên kết.',
      'step3' => 'Chạy sau khi dữ liệu Model và các relation đã được nạp xong — nơi tính toán trường dẫn xuất, format chuỗi, decode JSON metadata.',
      'step4' => 'Chốt lại đối tượng và khoá bảo vệ (Lock). Không cho phép thay đổi dữ liệu sau bước này.',
    ),
    's3' => 
    array (
      'kicker' => '03. VÍ DỤ THỰC TẾ',
      'sub' => 'Định nghĩa một Mask hoàn chỉnh',
      'title' => 'Cấu trúc của một lớp Mask trong Module.',
      'desc' => 'Dưới đây là ví dụ thực tế của <code>PostMask</code> xử lý quan hệ Category, Author, Tags, Metadata và các hàm tính toán nghiệp vụ:',
      'collection_title' => 'Khai báo MaskCollection cho danh sách',
      'collection_desc' => 'Khi truy vấn danh sách nhiều bài viết, <code>PostCollection</code> tự động quản lý từng phần tử dưới dạng <code>PostMask</code>:',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Form Request & Validation',
      'button' => 'Đọc tiếp →',
    ),
    'table' => 
    array (
      'model' => 'Tầng dữ liệu nội bộ. Quản lý schema bảng, fillable, hidden, relationships và query builder. Chỉ hoạt động trong tầng Backend / Repository.',
      'mask' => 'Mặt nạ đại diện cho một bản ghi Model. Mở quyền gọi các method an toàn qua <code>allow()</code>, chuyển đổi quan hệ liên kết qua <code>map()</code>, và thêm trường dẫn xuất qua <code>onLoaded()</code>.',
      'collection' => 'Tập hợp bọc danh sách nhiều Mask bản ghi, hỗ trợ duyệt mảng, phân trang và tương thích hoàn hảo với JSON Serialization.',
    ),
    'steps' => 
    array (
      'init' => 'Chạy đầu tiên — nơi gọi <code>$this->allow(...)</code> để mở quyền truy cập method an toàn của Model, và <code>$this->map(...)</code> để định nghĩa Mask cho các quan hệ liên kết (Relations).',
      'step1' => 'Bước 1',
      'before_load' => 'Chạy trước khi nạp các quan hệ dữ liệu liên kết.',
      'step2' => 'Bước 2',
      'on_loaded' => 'Chạy sau khi dữ liệu Model và các relation đã được nạp xong — nơi tính toán trường dẫn xuất, format chuỗi, decode JSON metadata.',
      'step3' => 'Bước 3',
      'on_completed' => 'Chốt lại đối tượng và khoá bảo vệ (Lock). Không cho phép thay đổi dữ liệu sau bước này.',
      'step4' => 'Bước 4',
    ),
    's4' => 
    array (
      'kicker' => '04. TÍCH HỢP REPOSITORY',
      'sub' => 'Chế độ mode(\'mask\')',
      'title' => 'Khai báo và kích hoạt Mask trong Repository.',
      'desc' => 'Repository quản lý việc chuyển đổi giữa Eloquent Model gốc và Mask thông qua thuộc tính <code>$maskClass</code> và phương thức <code>mode(\'mask\')</code>:',
      'controller_title' => 'Cách Controller truy vấn và trả về Mask',
      'controller_desc' => 'Trong Controller, chỉ cần kích hoạt <code>->mode(\'mask\')</code> để mọi kết quả trả về đều là Mask an toàn sẵn sàng đưa sang View:',
    ),
    's5' => 
    array (
      'kicker' => '05. TIÊU THỤ TRONG VIEW',
      'sub' => 'Sử dụng Mask trong file .sao',
      'title' => 'Truy cập thuộc tính, quan hệ và gọi method trên View.',
      'desc' => 'Do Mask hiện thực <code>ArrayAccess</code>, <code>Countable</code>, <code>IteratorAggregate</code> và <code>JsonSerializable</code>, template <code>.sao</code> có thể đọc dữ liệu và gọi hàm rất tự nhiên:',
      'null_safety' => '<strong>Null-Safety với EmptyMask & Nothing:</strong> Nếu quan hệ hoặc bản ghi không tồn tại (ví dụ <code>$post->author</code> là null), Mask tự động trả về <code>EmptyMask</code> hoặc <code>Nothing</code> thay vì <code>null</code>. Điều này giúp các biểu thức như <code>{{ post.author.name }}</code> trên template không bao giờ bị crash với lỗi <em>"Call to a member function on null"</em>.',
    ),
  ),
  'repository' => 
  array (
    'meta' => 
    array (
      'title' => 'Repository và Quản lý Dữ liệu - Saola Docs',
      'description' => 'Mô hình Repository trong Saola: Tách biệt truy vấn dữ liệu khỏi Controller, hỗ trợ Eloquent Model, phân trang và truy vấn tối ưu.',
      'keywords' => 'saola repository, quan ly du lieu, data repository pattern, eloquent repository, truy van du lieu',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Repository và Quản lý Dữ liệu.',
      'desc' => 'Repository là lớp trừu tượng trung gian duy nhất làm việc trực tiếp với Model. Đóng gói trọn vẹn CRUD, truy vấn nâng cao, tự động lọc theo HTTP Request, phân trang, caching, quản lý phân quyền chủ sở hữu và vòng đời dữ liệu.',
    ),
    's1' => 
    array (
      'kicker' => 'Một dòng khai báo',
      'title' => 'Kế thừa <code>BaseRepository</code>, liên kết Model.',
      'desc' => 'Không cần tự viết lại các câu lệnh SQL cơ bản hay query lặp đi lặp lại. Bạn chỉ cần kế thừa <code>BaseRepository</code> và chỉ định class Model tương ứng:',
    ),
    's2' => 
    array (
      'kicker' => 'Tổ hợp Trait module hóa',
      'title' => 'Mỗi nhóm hành vi được đóng gói trong một Trait riêng biệt.',
      'desc' => '<code>BaseRepository</code> được thiết kế theo mô hình composition (tổ hợp traits), giúp code rõ ràng, dễ bảo trì và cho phép ghi đè (override) từng phần mà không ảnh hưởng tới toàn bộ hệ thống:',
      't_get' => '<code>getAll</code>, <code>find</code>, <code>findBy</code>, <code>getBy</code>, <code>first</code>, <code>count</code>, <code>pluck</code>',
      't_crud' => '<code>create</code>, <code>update</code>, <code>save</code>, <code>delete</code>, <code>createMany</code>, <code>restore</code>, <code>forceDelete</code>',
      't_filter' => '<code>getResults($request)</code>, <code>countResults</code>, cấu hình <code>$searchable</code>, <code>$whereable</code>, <code>$sortable</code>',
      't_query' => 'Query builder: <code>where</code>, <code>join</code>, <code>select</code>, <code>groupBy</code>, <code>orderBy</code>, <code>with</code>',
      't_search' => 'Tìm kiếm full-text và từ khóa trên nhiều cột',
      't_owner' => 'Ràng buộc bản ghi tự động theo Actor/Chủ sở hữu (User ID)',
      't_cache' => 'Cache truy vấn thông minh với <code>cache($seconds)</code> và tự xóa cache khi ghi',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Mask, Model & Collection',
      'button' => 'Đọc tiếp →',
    ),
    'p1_desc' => 'Không cần tự viết lại các câu lệnh SQL cơ bản hay query lặp đi lặp lại. Bạn chỉ cần kế thừa <code>BaseRepository</code> và khai báo Model tương ứng:',
    'traits_desc' => '<code>BaseRepository</code> được thiết kế theo mô hình composition (tổ hợp traits), giúp code rõ ràng và chia tách trách nhiệm hoàn hảo:',
    'traits' => 
    array (
      'getting' => '<code>getAll</code>, <code>find</code>, <code>findBy</code>, <code>getBy</code>, <code>first</code>, <code>count</code> và <strong>Smart Get</strong> <code>get($params)</code>',
      'crud' => '<code>create</code>, <code>update</code>, <code>save</code>, <code>createMany</code>, <code>delete</code>, <code>restore</code>, <code>forceDelete</code>',
      'filter' => '<code>getResults($request)</code>, tự động phân trang, sắp xếp và lọc đa điều kiện theo HTTP Request',
      'query' => 'Query builder: <code>where</code>, <code>whereIn</code>, <code>whereNull</code>, <code>with</code>, <code>join</code>, <code>orderBy</code>, <code>groupBy</code>',
      'search' => 'Tìm kiếm full-text và từ khóa trên nhiều cột được cấu hình',
      'owner' => 'Ràng buộc bản ghi tự động theo Actor/Chủ sở hữu (Owner/Tenant)',
      'cache' => 'Cache truy vấn thông minh với <code>cache($key, $ttl)</code> và tự động dọn cache khi ghi',
      'data' => 'Chuẩn hoá kiểu dữ liệu, upload và xử lý file',
    ),
    's1_kicker' => '1. ĐỌC DỮ LIỆU',
    's1_sub' => 'GettingAction',
    's1_title' => 'Các phương thức truy vấn và tìm kiếm bản ghi.',
    's1_desc' => 'Cung cấp các hàm tiện ích lấy dữ liệu nhanh chóng và an toàn:',
    'getting_methods' => 
    array (
      'find' => 'Tìm 1 bản ghi theo Primary Key (trả về Model hoặc Mask)',
      'find_by' => 'Lấy bản ghi đầu tiên thỏa mãn <code>prop = val</code>',
      'get_by' => 'Lấy danh sách các bản ghi khớp giá trị',
      'get_all' => 'Lấy toàn bộ bản ghi trong bảng (hỗ trợ đa điều kiện)',
      'first' => 'Lấy bản ghi đầu tiên theo mảng điều kiện',
      'count' => 'Đếm tổng số lượng bản ghi khớp điều kiện',
    ),
    's2_kicker' => '2. SMART QUERY',
    's2_sub' => 'Phương thức get($params)',
    's2_title' => 'Truy vấn đa điều kiện cực mạnh chỉ với mảng tham số.',
    's2_desc' => 'Thay vì phải viết chuỗi lệnh <code>->where()->whereIn()->whereLike()->with()->paginate()</code> dài dòng, <code>get($params)</code> tự động phân tích mảng và thực hiện truy vấn tối ưu:',
    'directives_title' => 'Danh sách các chỉ thị <code>@</code> thông dụng trong <code>get($params)</code>:',
    'directives' => 
    array (
      'search' => 'Tìm kiếm từ khoá trên các cột searchable',
      'with' => 'Eager load quan hệ: <code>\'@with\' => [\'category\', \'author\']</code>',
      'with_count' => 'Đếm quan hệ: <code>\'@withCount\' => [\'comments\']</code>',
      'sort' => 'Sắp xếp: <code>\'@sortby\' => \'created_at-desc\'</code>',
      'paginate' => 'Bật phân trang: <code>\'@paginate\' => 15</code> (trả về LengthAwarePaginator)',
      'limit' => 'Giới hạn số lượng hoặc offset: <code>\'@limit\' => 10</code>, <code>\'@offset\' => 20</code>',
      'select' => 'Chọn các cột cụ thể: <code>\'@select\' => [\'id\', \'title\', \'created_at\']</code>',
      'trashed' => 'Lấy cả bản ghi đã xoá: <code>\'@trashed\' => true</code>',
    ),
    's3_kicker' => '3. MAGIC METHODS',
    's3_sub' => 'Truy vấn theo tên hàm',
    's3_title' => 'Gọi nhanh phương thức tìm kiếm động không cần khai báo.',
    's3_desc' => 'Hỗ trợ Magic Methods tự động ánh xạ tên cột thành câu lệnh tìm kiếm tương ứng:',
    's4_kicker' => '4. THAY ĐỔI DỮ LIỆU',
    's4_sub' => 'CRUDAction',
    's4_title' => 'Thêm, sửa, xoá và kiểm soát lỗi an toàn.',
    's4_desc' => 'Xử lý toàn bộ thao tác thay đổi dữ liệu kèm theo cơ chế bắt lỗi linh hoạt:',
    'crud_methods' => 
    array (
      'create' => 'Tạo mới 1 bản ghi. Tự động gọi qua <code>beforeCreate</code> và <code>afterCreate</code> hooks.',
      'update' => 'Cập nhật bản ghi theo ID kèm lifecycle hooks.',
      'save' => 'Cơ chế Upsert thông minh: Nếu có <code>id</code> thì update, không có thì create.',
      'create_many' => 'Tạo hàng loạt nhiều bản ghi trong database transaction.',
      'delete' => 'Xoá bản ghi (tự động dùng Soft Delete nếu Model có <code>SoftDeletes</code>).',
      'restore' => 'Khôi phục bản ghi đã xoá tạm hoặc xoá vĩnh viễn khỏi database.',
    ),
    'error_handling_note' => '<strong>Xử lý lỗi không ném Exception:</strong> Mặc định khi có lỗi, Repository sẽ ném exception. Bạn có thể gọi <code>$repo->disableThrowException()</code> để gom lỗi qua <code>$repo->getCrudErrorMessage()</code> hoặc <code>$repo->getCrudException()</code> — cực kỳ hữu ích khi xử lý import dữ liệu hàng loạt.',
    's5_kicker' => '5. BỘ LỌC REQUEST TỰ ĐỘNG',
    's5_sub' => 'FilterAction',
    's5_title' => 'Tự động chuyển HTTP Request thành SQL Query chuẩn.',
    's5_desc' => 'Chỉ cần cấu hình các thuộc tính bộ lọc trong Repository, hàm <code>getResults($request)</code> sẽ tự động xử lý request query string từ URL:',
    'controller_response_desc' => 'Trong Controller, bạn chỉ cần gọi <code>$this->response()</code> để phục vụ cả SSR HTML lẫn Client SPA JSON mà không cần viết lại câu truy vấn:',
    's6_kicker' => '6. VÒNG ĐỜI & HOOKS',
    's6_sub' => 'Lifecycle Hooks',
    's6_title' => 'Can thiệp và biến đổi dữ liệu trước/sau khi ghi.',
    's6_desc' => 'Thay vì viết logic rải rác trong Controller, hãy ghi đè các hàm hook ngay trong Repository để tập trung xử lý nghiệp vụ:',
    's7_kicker' => '7. RÀNG BUỘC CHỦ SỞ HỮU',
    's7_sub' => 'OwnerAction',
    's7_title' => 'Giới hạn phạm vi dữ liệu theo Actor và User ID.',
    's7_desc' => '<code>OwnerAction</code> tự động gán điều kiện <code>WHERE user_id = ?</code> vào tất cả các câu truy vấn và tự gán <code>user_id</code> khi tạo mới bản ghi:',
    's8_kicker' => '8. CACHING TỰ ĐỘNG',
    's8_sub' => 'CacheAction',
    's8_title' => 'Tăng tốc độ truy vấn với bộ nhớ đệm thông minh.',
    's8_desc' => 'Bật cache cho các truy vấn dữ liệu ít thay đổi chỉ với method <code>cache()</code>. Repository sẽ tự động xoá cache liên quan khi có thao tác create, update hoặc delete:',
    'security_note' => '<strong>Quy tắc bảo mật đầu ra:</strong> Repository trả về Model hoặc Collection. Hãy bọc dữ liệu qua <a href=":url">Mask</a> trước khi gửi về Client để kiểm soát danh sách các trường được phép hiển thị ra ngoài giao diện.',
    'crud_labels' => 
    array (
      'create' => 'Tạo mới',
      'update' => 'Cập nhật',
      'save' => 'Lưu đa năng',
      'create_many' => 'Tạo hàng loạt',
      'delete' => 'Xoá',
      'restore' => 'Xoá mềm/Khôi phục',
    ),
    'hero_desc' => 'Repository là lớp trừu tượng trung gian duy nhất làm việc trực tiếp với Model. Đóng gói trọn vẹn CRUD, truy vấn nâng cao, tự động lọc theo HTTP Request, phân trang, caching, quản lý phân quyền chủ sở hữu và vòng đời dữ liệu.',
    'cw' => 
    array (
      'smart_get' => 'Ví dụ truy vấn Smart Get',
      'magic_methods' => 'Ví dụ Magic Methods',
      'owner_action' => 'Sử dụng OwnerAction',
      'cache_action' => 'Sử dụng CacheAction',
    ),
  ),
  'architecture' => 
  array (
    'meta' => 
    array (
      'title' => 'Kiến trúc Hệ thống Saola - 4 Tầng & 3 Vòng đời',
      'description' => 'Chi tiết kiến trúc 4 tầng của Saola: Backend Laravel 13, Compiler PHP AST, Builder Node.js CLI, và Client Reactive SPA kết nối qua contract rõ ràng.',
      'keywords' => 'kien truc saola, saola architecture, laravel 13 spa, saola compiler, runtime contract, ast compiler',
    ),
    'hero' => 
    array (
      'kicker' => 'NỀN TẢNG',
      'title' => 'Kiến trúc hệ thống Saola.',
      'desc' => 'Saola hợp nhất sức mạnh backend Laravel 13 với trải nghiệm mượt mà của SPA hiện đại. Một mã nguồn <code>.sao</code> duy nhất được biên dịch song song cho cả SSR phía máy chủ và reactive runtime phía trình duyệt.',
      'backend' => 'Laravel 13 & saola/core',
      'compiler' => 'saola/compiler (PHP AST)',
      'builder' => '@saolabs/builder (CLI & Bundler)',
      'frontend' => '@saolabs/client (Reactive SPA)',
    ),
    's1' => 
    array (
      'kicker' => '01. TỔNG QUAN',
      'title' => 'Kiến trúc 4 tầng từ Server đến Client DOM.',
      'desc' => 'Hệ sinh thái Saola được thiết kế theo các tầng ranh giới rõ ràng, kết nối với nhau bằng các contract chặt chẽ được định nghĩa bằng spec:',
      'core_desc' => 'Thư viện lõi PHP trên nền Laravel: <code>System::context()</code> routing ủy quyền cho Registry (zero-static state), base controllers (Web, Admin, Api), auto-discovery module đệ quy, ViewContext phân cấp 3 tầng, Theme fallback engine và <code>ViewStorageManager</code> sinh marker SSR.',
      'compiler_desc' => 'Trình biên dịch file <code>.sao</code> thuần PHP dựa trên cây AST duy nhất. Phân tích cú pháp template, directive, script và style; emit đồng thời Blade template (SSR) và TypeScript/JavaScript component (CSR) bảo đảm đồng bộ ngữ nghĩa hoàn hảo.',
      'builder_desc' => 'Tầng điều phối build CLI (<code>sao-compile</code>). Đọc <code>sao.config.json</code>, quét view, gọi <code>vendor/bin/saoc</code>, sinh <code>registry.ts</code>, tự động tổng hợp entry <code>app.{ctx}.js</code> từ các bundle <code>bootstrap.ts</code> và tích hợp Vite.',
      'client_desc' => 'SPA runtime phía browser: Application container, Router hỗ trợ fallback từ theme về base, ViewManager, claim DOM Hydration không re-render, hệ thống Reactive State, PageCache và bộ client services (Http, Event, Store, Head…).',
      'sub' => 'Bốn tầng hệ sinh thái & Ba vòng đời',
      'core_title' => 'saola/core',
      'compiler_title' => 'saola/compiler',
      'builder_title' => '@saolabs/builder',
      'client_title' => '@saolabs/client',
      'lifecycles_sub' => 'Nguyên tắc cốt lõi: Phân định Ba Vòng Đời (Three Lifecycles)',
      'lifecycles_desc' => 'Mỗi thư mục trong dự án Saola tuân thủ nghiêm ngặt đúng một trong ba vòng đời, loại bỏ triệt để tình trạng mã viết tay bị lẫn vào mã máy sinh:',
      'lifecycles' => 
      array (
        'authored' => 
        array (
          'key' => 'Authored',
          'desc' => 'Mã nguồn do con người viết: đặt tại <code>resources/saola/</code> (và ngoại lệ duy nhất <code>resources/views/_system/</code> cho Blade hệ thống). Đây là nơi duy nhất lập trình viên mở ra để phát triển giao diện và logic client.',
          'badge' => 'con người',
        ),
        'generated' => 
        array (
          'key' => 'Generated',
          'desc' => 'Mã do máy sinh 100%: <code>resources/views/{web,admin}/</code> (Blade), <code>resources/js/saola/</code> (TypeScript/Registry), <code>public/static/saola/{ctx}/</code> (Bundle). Có thể xóa sạch bất kỳ lúc nào, chạy build là tái tạo lại nguyên vẹn.',
          'badge' => 'máy sinh',
        ),
        'installed' => 
        array (
          'key' => 'Installed',
          'desc' => 'Gói mở rộng/theme cài đặt độc lập: nằm tại <code>themes/{slug}/</code> ở gốc dự án. Tự chứa đầy đủ cấu hình, view và asset; thêm, đổi hoặc gỡ bỏ theme mà không cần build lại ứng dụng web.',
          'badge' => 'tự chứa',
        ),
      ),
    ),
    's2' => 
    array (
      'kicker' => '02. CẤU TRÚC THƯ MỤC',
      'title' => 'Cấu trúc thư mục chuẩn của ứng dụng Saola.',
      'sub' => 'Tổ chức toàn bộ dự án',
      'desc' => 'Dự án Saola tổ chức mã nguồn theo hướng tách biệt tuyệt đối giữa <strong>Backend Modules</strong>, <strong>Mã nguồn Authored (resources/saola/)</strong>, <strong>Gói Themes độc lập (themes/)</strong>, <strong>Mã nguồn Generated</strong> và <strong>Tệp tĩnh phục vụ client</strong>:',
      'cw_title' => 'Cấu trúc thư mục dự án Saola chuẩn xác',
    ),
    's3' => 
    array (
      'kicker' => '03. KIẾN TRÚC BACKEND & CONTEXT',
      'title' => 'Kiến trúc Backend: Module hóa đệ quy và Context-Aware.',
      'sub' => 'Module tự chứa & Controller theo Context',
      'desc' => 'Mỗi module trong Saola là một đơn vị kinh doanh tự chứa (Self-contained Business Domain). Trong tầng HTTP, các controller được <strong>phân tách tường minh theo từng Context</strong> (Admin, Api, Web) với namespace và base controller chuyên biệt:',
      'note' => '<strong>Linh hoạt theo nhu cầu:</strong> Cấu trúc trên là mô hình đầy đủ. Một module không nhất thiết phải tạo đủ 7 thư mục — các module chỉ có view (như <code>Ping</code>, <code>Docs</code>) hoặc chỉ có API (như <code>Roster</code>) chỉ cần khai báo controller và route tương ứng.',
      'asymmetry_sub' => 'Sự Bất Đối Xứng Của Bốn Context',
      'asymmetry_desc' => 'Context là khái niệm kiến trúc xuyên suốt cả backend và frontend. Tập backend-context và frontend-context giao nhau chứ không nhất thiết đối xứng hoàn toàn:',
      'contexts' => 
      array (
        'web' => 
        array (
          'desc' => 'Full-stack hoàn chỉnh: Backend route + Blade SSR + Hydration thành reactive SPA client. Khai báo đủ cả backend lẫn frontend views.',
          'badge' => 'prefix /',
        ),
        'admin' => 
        array (
          'desc' => 'Quản trị nghiệp vụ: Tích hợp sẵn workflow CRUD, middleware <code>auth</code>, kiểm tra quyền <code>permission:admin</code> và form validation.',
          'badge' => 'prefix /admin',
        ),
        'api' => 
        array (
          'desc' => 'Context chỉ-backend: Phục vụ RESTful JSON tốc độ cao qua <code>ApiResponse</code>, không render view, không sinh Blade hay bundle frontend.',
          'badge' => 'prefix /api',
        ),
        'mobile' => 
        array (
          'desc' => 'Context chỉ-frontend: Ứng dụng Webview/PWA chạy CSR thuần túy, không Blade template, không SSR boot, gọi API vào context <code>api</code>.',
          'badge' => 'CSR thuần',
        ),
      ),
      'zero_static_sub' => 'Kiến trúc Registry không giữ trạng thái tĩnh (Zero-Static State)',
      'zero_static_desc' => 'Class <code>System</code> hoạt động như một Façade thuần túy, hoàn toàn không lưu trữ bất kỳ trạng thái nào trong các static property (<code>getStaticProperties()</code> luôn rỗng). Toàn bộ trạng thái module, routes, menu và quyền được lưu trong <code>Registry</code> được quản lý bởi Service Container của Laravel:',
      'registry_items' => 
      array (
        'context' => 
        array (
          'desc' => 'Khởi tạo fluent context builder, đăng ký route và gán middleware riêng cho từng context.',
          'badge' => 'routing',
        ),
        'sub' => 
        array (
          'desc' => 'Tạo sub-module con phân cấp đệ quy, duy trì quan hệ cha-con (parent, depth) và kế thừa prefix đường dẫn.',
          'badge' => 'sub-module',
        ),
        'meta' => 
        array (
          'desc' => 'Gán nhãn hiển thị và tiêu đề trang phục vụ sinh menu hệ thống tự động qua <code>System::menu($context)</code>.',
          'badge' => 'metadata',
        ),
        'perm' => 
        array (
          'desc' => 'Gán quyền truy cập cho module hoặc route action; tổng hợp danh sách quyền qua <code>System::permissions($context)</code>.',
          'badge' => 'security',
        ),
      ),
      'routing_sub' => 'Đăng ký Route đa ngữ cảnh (Context-Aware Routing)',
      'routing_desc' => 'Routes không bị dồn vào một file <code>routes/web.php</code> khổng lồ. Thay vào đó, mỗi module tự quản lý routes của mình qua Fluent API của <code>System::context()</code> trong method <code>routes()</code>:',
    ),
    's4' => 
    array (
      'kicker' => '04. KIẾN TRÚC SAOLA VIEW & THEME',
      'title' => 'Tổ chức View theo Context, Hợp đồng Bundle & Themes.',
      'sub' => 'Bundle Contract & Theming Fallback',
      'desc' => 'Mã nguồn giao diện con người viết chỉ nằm tại <code>resources/saola/</code> và các gói theme độc lập tại <code>themes/</code>:',
      'bundle_sub' => 'Hợp đồng Bundle Phía Client (defineBundle Contract)',
      'bundle_desc' => 'Điểm cấu hình và mở rộng logic client duy nhất của ứng dụng là qua hợp đồng <code>defineBundle</code> trong các file <code>bootstrap.ts</code>. Lập trình viên không phải viết tay entry <code>app.js</code>; builder tự động gộp bundle chung và bundle context thành entry chuẩn:',
      'view_path_sub' => 'Cơ chế phân giải đường dẫn View (View Path Resolution)',
      'view_path_desc' => 'Saola sử dụng quy ước đường dẫn phân cấp dạng chấm (Dotted Path) và biến hệ thống <code>__layout__</code> để đảm bảo tính linh hoạt tối đa:',
      'view_path_items' => 
      array (
        'layout' => 
        array (
          'desc' => 'Tự động phân giải thành <code>web.layouts.base</code> khi ở context <code>web</code>, hoặc <code>admin.layouts.base</code> khi ở context <code>admin</code>.',
          'badge' => 'layout',
        ),
        'include' => 
        array (
          'desc' => 'Nạp một partial template tĩnh hoặc snippet dùng chung vào view.',
          'badge' => 'include',
        ),
        'controller' => 
        array (
          'desc' => 'Controller tự động trỏ đến file view <code>resources/saola/{context}/views/modules/user/profile.sao</code>.',
          'badge' => 'controller',
        ),
        'component_item' => 
        array (
          'desc' => 'Nhúng một component .sao con vào template hiện tại, hỗ trợ truyền props và slots <code>@children</code>.',
          'badge' => 'component',
        ),
      ),
      'precedence_sub' => 'Cơ chế Phân cấp View Context 3 Tầng (View Precedence)',
      'precedence_desc' => 'Mỗi context (web/admin/api…) quản lý cấu hình thư mục view hoàn toàn độc lập với nhau. Thứ tự ưu tiên xác định view được giải quyết theo 3 tầng:',
      'precedence_cards' => 
      array (
        't1' => 
        array (
          'tag' => 'Tầng 1 (Thấp nhất)',
          'title' => 'Core Defaults',
          'desc' => 'Được thiết lập bởi <code>ViewContextServiceProvider</code>, quy ước thư mục cơ sở <code>base = slug context</code> (ví dụ: <code>web</code>, <code>admin</code>).',
        ),
        't2' => 
        array (
          'tag' => 'Tầng 2 (Ứng dụng)',
          'title' => 'App Registration',
          'desc' => 'Khai báo tại <code>AppServiceProvider::configureViews()</code> chạy trong <code>$this->app->booted(...)</code>, ghi đè ở cấp worker không phụ thuộc thứ tự nạp package.',
        ),
        't3' => 
        array (
          'tag' => 'Tầng 3 (Cao nhất)',
          'title' => 'Theme (Per-request)',
          'desc' => 'Do <code>ThemeService</code> kích hoạt thông qua middleware <code>ApplyTheme</code> theo từng request, cho phép đổi giao diện động mà không ảnh hưởng request khác.',
        ),
      ),
      'fallback_sub' => 'Cơ chế Theme Fallback 4 Tầng Đồng Bộ (Zero-Rebuild Theming)',
      'fallback_desc' => 'Khi áp dụng Theme, theme không cần sao chép toàn bộ dự án mà <strong>chỉ cần chứa những view muốn thay đổi</strong>. Bốn tầng hệ thống đồng bộ tự động rơi về (fallback) view gốc của context:',
      'fallback_steps' => 
      array (
        's1' => 
        array (
          'title' => 'ThemeAwareViewFinder (SSR Engine)',
          'desc' => 'Khi render Blade phía máy chủ (<code>@extends</code>, <code>@include</code>, <code>view()</code>), finder tự động tìm view trong theme trước; nếu không có, tự động chuyển về view trong context base gốc.',
        ),
        's2' => 
        array (
          'title' => 'Component Resolution',
          'desc' => 'Hàm <code>resolveRouteComponent</code> và <code>resolveClientViewKey</code> xác định key component chuẩn xác gửi cho client, trỏ tới đúng view thực tế đang phục vụ.',
        ),
        's3' => 
        array (
          'title' => 'Global View Composer',
          'desc' => 'Composer <code>*</code> chuẩn hóa tên view một lần tập trung thay vì vá víu riêng lẻ tại từng điểm phát response.',
        ),
        's4' => 
        array (
          'title' => 'Client Runtime Fallback',
          'desc' => 'Cặp khóa <code>__view_fallback_from__</code> và <code>__view_fallback_to__</code> trong <code>systemData</code> cho phép router và ViewManager phía client biết view nào được thay thế để nạp bundle tương ứng.',
        ),
      ),
      'layout_sub' => 'Layout Composition: Block, Extend và Yield',
      'layout_desc' => 'Hệ thống kế thừa layout trong Saola mô phỏng cơ chế mạnh mẽ của Blade nhưng kết nối trực tiếp với Client SPA ViewManager:',
      'cw_title' => 'Tổ chức mã nguồn Authored và Gói Themes độc lập',
    ),
    's5' => 
    array (
      'kicker' => '05. PIPELINE & HYDRATION',
      'title' => 'Pipeline biên dịch 2 giai đoạn (Dual-Target Pipeline).',
      'sub' => 'Chu trình biên dịch & Thực thi',
      'desc' => 'Trình biên dịch Saola xử lý file <code>.sao</code> qua hai giai đoạn rõ ràng:',
      'stages' => 
      array (
        's1' => 
        array (
          'tag' => 'Giai đoạn 1',
          'title' => 'sao-compile (PHP CLI)',
          'desc' => 'Đọc file <code>.sao</code>, phân tích AST, sinh song song file <strong>Blade template</strong> cho server (tại <code>resources/views/{ctx}/</code> và <code>themes/{theme}/dist/views/</code>) và <strong>TypeScript view</strong> cho client (tại <code>resources/js/saola/{ctx}/</code>), tự động tạo <code>registry.ts</code> và entry <code>app.{ctx}.js</code>.',
        ),
        's2' => 
        array (
          'tag' => 'Giai đoạn 2',
          'title' => 'Vite Bundler',
          'desc' => 'Biên dịch TypeScript, nạp entry và đóng gói thành tệp bundle JavaScript tối ưu cho từng context tại <code>public/static/saola/{ctx}/js/app.{ctx}.js</code>.',
        ),
      ),
      'lifecycle_sub' => 'Vòng đời Request: Từ URL đến Tương tác Reactive',
      'lifecycle_steps' => 
      array (
        's1' => 
        array (
          'title' => 'Định tuyến & Phân giải Context (Server)',
          'desc' => 'Request đến, middleware <code>ApplyTheme</code> và context chạy trước. <code>System::context()</code> khớp đúng route trong module đã đăng ký mà không tải dư thừa các registry khác.',
        ),
        's2' => 
        array (
          'title' => 'Controller xử lý & Gắn kết View (Server)',
          'desc' => 'Controller thực hiện logic, nạp dữ liệu từ Service/Repository và tạo view response đóng gói kèm SSR boot payload.',
        ),
        's3' => 
        array (
          'title' => 'Blade Render HTML hoàn chỉnh (Server)',
          'desc' => 'Mọi layout, slot, block và component con được render thành HTML hoàn chỉnh kèm các comment marker động định danh chuẩn xác và injection của <code>$__helper</code>.',
        ),
        's4' => 
        array (
          'title' => 'Client Hydration & Claim DOM (Browser)',
          'desc' => 'Runtime <code>@saolabs/client</code> tiếp quản DOM hiện hữu qua các marker và dữ liệu từ SSR Boot script, kích hoạt event listener và reactive bindings mà <em>không hề render lại DOM có sẵn</em>.',
        ),
        's5' => 
        array (
          'title' => 'Chuyển sang chế độ SPA hoàn toàn (Browser)',
          'desc' => 'Các lần chuyển trang tiếp theo chỉ gọi API lấy delta data JSON, tái sử dụng layout chung (Layout Reuse) và chỉ cập nhật đúng vùng view con thay đổi.',
        ),
      ),
      'payload_sub' => 'Tối ưu hóa Boot Payload (window.APP_CONFIGS)',
      'payload_desc' => 'Payload khởi động SPA được tinh gọn triệt để (giảm hơn 62% kích thước truyền tải, từ 17.4KB xuống ~6.6KB), chỉ chứa các trường client thực sự sử dụng:',
      'payload_items' => 
      array (
        'routes' => 
        array (
          'desc' => 'Một danh sách route duy nhất thay vì tách <code>allRoutes</code> và <code>routes</code>, loại bỏ trùng lặp đăng ký trong Router client.',
          'badge' => 'tối ưu',
        ),
        'bundles' => 
        array (
          'desc' => 'Chỉ nạp bundle của active theme do server chỉ định, client không cần phỏng đoán hay nạp dư thừa asset.',
          'badge' => 'tối ưu',
        ),
        'csrf' => 
        array (
          'desc' => 'Được đọc trực tiếp từ <code>&lt;meta name="csrf-token"&gt;</code> tại <code>page.begin</code> thay vì nhồi nhét vào cấu hình JSON.',
          'badge' => 'tối ưu',
        ),
        'ssr_boot' => 
        array (
          'desc' => 'Xuất boot script định danh viewId và view path để client claim DOM và hydrate ngay lập tức.',
          'badge' => 'hydration',
        ),
      ),
      'octane_note' => '<strong>Octane Safe & Request Scoped:</strong> Trong các môi trường worker sống lâu (Laravel Octane, FrankenPHP, Swoole), Saola đảm bảo state được cô lập tuyệt đối theo từng request thông qua <code>ViewContextManager</code> và <code>ViewHelperService</code> (được nạp tự động qua View Composer vào mọi view), loại bỏ triệt để hiện tượng rò rỉ dữ liệu hoặc dùng lại helper cũ giữa các request.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Context, Module & Controller',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'sao_file' => 
  array (
    'meta' => 
    array (
      'title' => 'Cấu trúc File .sao - Single-File Component của Saola',
      'description' => 'Chi tiết cấu trúc file Single-File Component .sao trong Saola: Khai báo directive, @template, @script, @style và quy trình biên dịch.',
      'keywords' => 'file sao, single file component, sao syntax, template sao, script sao, style sao, saola sfc',
    ),
    'hero' => 
    array (
      'kicker' => 'VIẾT VIEW',
      'title' => 'Cấu trúc file .sao.',
      'desc' => 'Một file <code>.sao</code> là Single-File Component (SFC) gồm 4 phần theo đúng thứ tự: Khai báo đầu file, Template giao diện, Script setup xử lý logic và Style.',
    ),
    's1' => 
    array (
      'kicker' => 'Single-file component',
      'title' => 'Bốn phần, theo đúng thứ tự.',
      'desc' => 'Một file <code>.sao</code> tổ chức toàn bộ khai báo ở đầu file, template giao diện, logic <code>&lt;script setup&gt;</code> và <code>&lt;style&gt;</code> trong cùng một file duy nhất:',
      'p1_title' => 'Đầu file hoặc trong setup',
      'p2_title' => 'HTML + Directives',
      'p3_title' => 'Logic TypeScript / JavaScript',
      'p4_title' => 'CSS Scoped hoặc Global',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Toàn bộ Directive',
      'button' => 'Đọc tiếp →',
    ),
    'p1_desc' => '<code class="directive-token">import</code>&nbsp; <code class="directive-token">vars</code>&nbsp; <code class="directive-token">states</code>&nbsp; <code class="directive-token">props</code>&nbsp; <code class="directive-token">computed</code>&nbsp; <code class="directive-token">const</code>',
    'p1_note' => 'Viết ở đầu file, hoặc <strong>bên trong <code>&lt;script setup&gt;</code></strong>. Hai chỗ dùng chung một phạm vi; khai báo trong setup có thêm cú pháp TypeScript chuẩn.',
    'p2_desc' => '<code>&lt;template&gt;</code> hoặc <code>&lt;sao:blade&gt;</code> kích hoạt <em>modern syntax</em> (biểu thức JS, gọi helper không cần <code>$</code>). Thẻ <code>&lt;blade&gt;</code> giữ cú pháp PHP truyền thống.',
    'p3_sub' => 'Không cần export default',
    'p3_desc1' => '<strong>Cú pháp hiện đại:</strong> Khai báo function trực tiếp ở cấp ngoài cùng. Saola <strong>đã loại bỏ bắt buộc</strong> <code>export default { ... }</code> để viết mã tự nhiên và đồng nhất.',
    'p3_desc2' => 'Đây cũng là nơi đặt <code>import type</code> và khai báo có kiểu: <code>@state(count: number = 0)</code>.',
    'p4_desc' => '<code>&lt;style scoped&gt;</code> tự động cô lập CSS theo subtree của view; <code>&lt;style&gt;</code> thường phát ra CSS dùng chung.',
    'script_setup_title' => 'Chuẩn hóa Script Setup: Không cần export default',
    'script_setup_desc' => 'Trình biên dịch Saola hiện đại tối ưu hóa trải nghiệm viết mã tương tự Vue 3 Script Setup. So sánh giữa hai cách viết:',
    'script_setup_table' => 
    array (
      'fn' => 'Mới: <code>function handleSave() { ... }</code> &nbsp;—&nbsp; Cũ: <code>methods: { handleSave() { ... } }</code>',
      'state' => 'Mới: Đọc <code>count</code>, ghi <code>setCount(count + 1)</code> &nbsp;—&nbsp; Cũ: <code>this.count</code>',
      'lifecycle' => 'Mới: Viết thẳng <code>function mounted() { ... }</code> &nbsp;—&nbsp; Cũ: <code>mounted() { ... }</code> trong object',
      'vars' => 'Mới: <code>let timer = null; const id = 12;</code> độc lập, không bị wrap vào reactive state',
      'fn_key' => 'Khai báo hàm',
      'state_key' => 'Truy cập State',
      'lifecycle_key' => 'Vòng đời (Lifecycle)',
      'vars_key' => 'Biến cục bộ',
    ),
    'backward_compat' => '<strong>Khả năng tương thích ngược:</strong> Cú pháp cũ <code>export default { ... }</code> vẫn được hỗ trợ đầy đủ. Compiler tự động nhận diện và chuyển đổi tương thích.',
    'modern_vs_legacy_title' => 'Modern syntax so với legacy',
    'modern_vs_legacy_desc' => 'Thẻ bao bọc template quyết định phong cách cú pháp biểu thức:',
    'modern_table' => 
    array (
      'var' => 'Modern: <code>user.name</code> &nbsp;—&nbsp; Legacy: <code>$user->name</code>',
      'loop' => 'Modern: <code>items as item</code> &nbsp;—&nbsp; Legacy: <code>$items as $item</code>',
      'concat' => 'Modern: Template literal <code>`Hello ${name}`</code> &nbsp;—&nbsp; Legacy: <code>\'Hello \' . $name</code>',
      'ternary' => 'Modern: <code>item.isActive ? \'active\' : \'\'</code> &nbsp;—&nbsp; Legacy: Biểu thức PHP',
      'var_key' => 'Truy cập biến',
      'loop_key' => 'Vòng lặp',
      'concat_key' => 'Nối chuỗi',
      'ternary_key' => 'Toán tử điều kiện',
    ),
    'preprocessor_note' => '<strong>Cơ chế Preprocessor:</strong> Trình biên dịch Saola phân tích cú pháp theo 2 lượt: Lượt 1 thu gom khai báo directive và chuẩn hoá script setup, Lượt 2 phát sinh mã Blade SSR và TypeScript Runtime đồng bộ.',
    'full_source_title' => 'Mã nguồn mẫu hoàn chỉnh',
    'full_source_desc' => 'Dưới đây là một file <code>.sao</code> thực tế kết hợp hài hòa cả 4 phân vùng đã nêu trên:',
    'hero_desc' => 'Một file <code>.sao</code> là Single-File Component (SFC) gồm 4 phần theo đúng thứ tự: Khai báo đầu file, Template giao diện, Script setup xử lý logic và Style.',
    'full_example' => 
    array (
      'kicker' => 'VÍ DỤ TỔNG HỢP',
      'title' => 'Full Component',
      'likes' => 'Lượt thích',
      'close' => 'Đóng',
      'edit' => 'Chỉnh sửa',
    ),
  ),
  'system_vars' => 
  array (
    'meta' => 
    array (
      'title' => 'Biến Hệ thống - Saola Docs',
      'description' => 'Tra cứu các biến hệ thống có sẵn trong Saola: __context__, __module__, __view__, __layout__, __session__, __auth__, __locale__ và cách truy cập.',
      'keywords' => 'bien he thong saola, system vars, __context__, __layout__, __module__, global variables',
    ),
    'hero' => 
    array (
      'kicker' => 'THAM CHIẾU',
      'title' => 'Biến hệ thống.',
      'desc' => 'Hai nhóm biến khác hẳn nhau: nhóm đường dẫn do context cấp để bạn viết, và nhóm định danh do compiler sinh ra để runtime khớp DOM. Nhầm nhóm là nguồn của phần lớn lỗi khó hiểu.',
    ),
    's1' => 
    array (
      'kicker' => 'Context cấp, bạn dùng',
      'title' => 'Viết đường dẫn view mà không đóng đinh context.',
      'desc' => 'Mỗi context tự khai báo thư mục của mình, rồi <code>ViewContextManager</code> dựng bảng biến tương ứng. Cùng một dòng <code>@extends(__layout__ + \'base\')</code> trỏ tới <code>web.layouts.base</code> ở context web và <code>admin.layouts.base</code> ở context admin — bạn không phải viết hai bản.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Toàn bộ Directive',
      'button' => 'Đọc tiếp →',
    ),
    'hero_title' => 'Viết đường dẫn view mà không đóng đinh context.',
    'hero_desc' => 'Mỗi context tự khai báo thư mục của mình, rồi <code>ViewContextManager</code> dựng bảng biến tương ứng. Cùng một dòng <code>@extends(__layout__ + \'base\')</code> trỏ tới <code>web.layouts.base</code> ở context web và <code>admin.layouts.base</code> ở context admin — bạn không phải viết hai bản.',
    'vars' => 
    array (
      'base' => 'Gốc thư mục view của context đang phục vụ',
      'layout' => 'Thư mục layout — dùng với <code>@extends</code>',
      'module' => 'Thư mục module — nơi đặt trang của từng module',
      'component' => 'Component dùng lại — thường đi với <code>@import</code>',
      'partial' => 'Mảnh view nhỏ, không có vòng đời riêng',
      'template' => 'Template dùng chung nhiều nơi',
      'page' => 'Trang tĩnh của context',
      'system' => 'View của chính hệ thống, không đổi theo context',
    ),
    'usage_title' => 'Cách dùng',
    'note' => 'Giá trị đã có sẵn dấu chấm ở cuối (<code>web.layouts.</code>) nên nối trực tiếp: <code>__layout__ + \'docs\'</code>, đừng thêm dấu chấm nữa.',
    'change_dir' => 'Muốn đổi thư mục, khai báo <code>directories</code> lúc đăng ký context — bảng biến tự dựng lại theo, mọi view đang dùng biến vẫn đúng.',
    's1_kicker' => 'ĐƯỜNG DẪN',
    's1_sub' => 'Context cấp, bạn dùng',
    's2_kicker' => 'VÒNG LẶP',
    's2_sub' => 'Thứ duy nhất bạn viết',
    's2_title' => '<code>__loop</code> có mặt trong <code>@foreach</code>.',
    's2_desc' => 'Đây là biến duy nhất của nhóm này bạn gõ trực tiếp vào <code>.sao</code>. Compiler tự map sang <code>$loop</code> của Laravel ở nhánh Blade, nên đừng viết <code>$loop</code> — phía JavaScript không có biến đó.',
    's3_kicker' => 'ĐỊNH DANH',
    's3_sub' => 'Compiler sinh, bạn không gõ',
    's3_title' => 'Cùng một tên, hai dạng ở hai đầu ra.',
    's3_desc' => '<strong>Không biến nào dưới đây được viết trong <code>.sao</code>.</strong> Chúng chỉ xuất hiện trong file đã biên dịch, và tồn tại để hai nhánh nhận ra cùng một element. Dấu <code>$</code> là của PHP nên chỉ có ở nhánh Blade; nhánh JavaScript dùng đúng tên đó nhưng không có <code>$</code>.',
    's3_vars' => 
    array (
      'view_id' => 'Định danh một <em>instance</em> view lúc chạy (<code>v0</code>, <code>v1</code>…). Ghép với id element thành class <code>v0-e1</code> để hydrate tìm đúng node.',
      'view_path' => 'Đường dẫn view dạng chuỗi, ví dụ <code>web.modules.docs.mask</code>. Chỉ có ở nhánh JavaScript, dùng cho registry và ref-count asset.',
      'view_type' => 'Loại view: trang, layout hay component. Cũng chỉ có ở nhánh JavaScript.',
      'component_registry' => 'Bảng tên thẻ → đường dẫn, sinh từ <code>@import</code> để thẻ tuỳ chỉnh phân giải được.',
      'children_content' => 'Nội dung slot của component. Trong <code>.sao</code> bạn viết <code>@children</code>; đây là thứ nó biến thành.',
    ),
    'note_dollar' => 'Thấy <code>$</code> trong một file <code>.sao</code> thì chỉ có hai khả năng: đó là mẫu code minh hoạ đầu ra Blade, hoặc file dùng wrapper <code>&lt;blade&gt;</code> — dạng legacy được giữ nguyên cú pháp PHP. Template modern không có <code>$</code> ở đâu cả.',
    'note_instance' => '<code>__VIEW_ID__</code> là <strong>theo instance</strong>, cấp lúc chạy — nên không bao giờ bake được vào file CSS hay file tĩnh. Cần một định danh ổn định theo view thì dùng class scope mà compiler sinh cho <code>&lt;style scoped&gt;</code>, xem :link.',
    'link_directives' => 'tham chiếu directive',
  ),
  'reactivity' => 
  array (
    'meta' => 
    array (
      'title' => 'State và Element API - Hệ thống Phản ứng Saola',
      'description' => 'Cơ chế phản ứng (Reactivity) trong Saola: Khai báo @states, cập nhật trạng thái tự động, Element API và đồng bộ DOM hai chiều.',
      'keywords' => 'saola reactivity, state management, element api, states directive, phan ung du lieu',
    ),
    'hero' => 
    array (
      'kicker' => 'VIẾT VIEW',
      'title' => 'State và element API.',
      'desc' => 'State sống trong closure chứ không trong proxy, và mọi phụ thuộc do compiler tính sẵn. Output biên dịch chỉ gọi một tập method cố định trên ViewController.',
    ),
    's1' => 
    array (
      'kicker' => 'State và cập nhật',
      'title' => 'State sống trong closure, không trong proxy.',
      'desc' => 'Mỗi state được đăng ký vào StateManager và đồng thời là một biến trong closure của constructor. Render factory nằm cùng scope nên đọc thẳng biến — không có dependency tracking lúc chạy, mọi phụ thuộc do compiler tính sẵn thành <code>stateKeys</code>.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Vòng đời và Marker',
      'button' => 'Đọc tiếp →',
    ),
    's1_title' => 'State sống trong closure, không trong proxy.',
    's1_desc' => 'Mỗi state được đăng ký vào StateManager và đồng thời là một biến trong closure của constructor. Re-render chỉ chạy lại đúng phần phụ thuộc, không diff cả view.',
    'c1_title' => 'Hai đường ghi',
    'c1_desc' => '<code>setX(v)</code> là API cho người dùng, luôn hoạt động. <code>update$x(v)</code> chỉ chạy trước khi mounted và không kích hoạt subscriber — dùng để fill prop lúc khởi tạo.',
    'c2_title' => 'Gộp theo khung hình',
    'c2_desc' => 'Nhiều lần set trong cùng một tick gộp lại thành một lượt flush theo <code>requestAnimationFrame</code>. Ba phép gán liên tiếp chỉ re-render một lần.',
    'c3_title' => 'Sửa tại chỗ vẫn nhận',
    'c3_desc' => 'Gọi setter với cùng reference thì StateManager đối chiếu nội dung độ sâu một với bản chụp trước đó: mảng thêm phần tử hay object đổi thuộc tính vẫn bắn reactive.',
    'c4_title' => 'Memo và lười',
    'c4_desc' => 'Dep đổi thì đánh dấu bẩn, tính thật lúc đọc. Slot computed nằm chung bảng với state thường nên <code>computed</code> lồng nhau tự giải quyết đúng thứ tự.',
    'note_deep' => '<strong>Không phải deep reactivity.</strong> Đây là lựa chọn có chủ đích: không Proxy, không dep tracking lúc chạy. Mọi phụ thuộc do compiler suy ra lúc build, runtime chỉ giữ một mảng index.',
    'demo_kicker' => 'VÍ DỤ TRỰC QUAN',
    'demo_sub' => 'Thao tác State & Binding trực tiếp',
    'demo_title' => 'Ví dụ chạy thật: Bộ đếm & Liên kết hai chiều.',
    'demo_desc' => 'Widget bên dưới chạy trực tiếp trên Saola Runtime. Khi bấm nút hoặc nhập dữ liệu, runtime kích hoạt fine-grained reactivity và cập nhật DOM tức thì:',
    'demo_counter_label' => '1. State độc lập với Stepper',
    'demo_counter_dec' => 'Giảm',
    'demo_counter_inc' => 'Tăng',
    'demo_counter_reset' => '↺ Đặt lại',
    'demo_bind_label' => '2. Liên kết hai chiều với @bind',
    'demo_bind_ph' => 'Nhập tên...',
    'demo_greet' => 'Xin chào, :name! 👋',
    'runtime_title' => 'Compiler chỉ gọi mười mấy hàm.',
    'runtime_desc' => 'Output biên dịch không sinh chuỗi HTML. Nó gọi một tập method cố định trên ViewController, mỗi method trả về một element reactive hoặc một node DOM.',
    'methods' => 
    array (
      'wrapper' => 'Gốc của view, tạo cặp marker biên',
      'html' => 'Element DOM kèm config attrs · props · events',
      'text' => 'Text node tĩnh',
      'output' => 'Vùng giá trị reactive, escape hoặc raw',
      'reactive' => 'Vùng điều kiện hoặc lặp, nhận <code>render()</code> callback',
      'foreach' => 'Lặp có slot cache; nhận <code>keyFn</code> và <code>itemFn</code>',
      'include' => 'Tạo child view; <code>stateKeys</code> truyền vào để bind prop',
      'extend_view' => 'Trả về view cha thay cho element gốc',
      'block' => 'Đăng ký block cho layout cha điền',
      'section' => 'Section truyền thống kiểu Blade',
    ),
    'rules_title' => 'Ba quy tắc bắt buộc',
    'rule1' => 'Factory là lười — chỉ chạy trong <code>render()</code> hoặc re-render, không chạy trong constructor.',
    'rule2' => 'Điểm chèn tường minh — element không tự <code>appendChild</code>; vị trí do element cha cấp qua slot.',
    'rule3' => 'Vòng đời đầy đủ — mỗi element có <code>render · start · pause · resume · destroy</code>, và child kế thừa vòng đời của cha.',
    'foreach_constraint' => '<strong>Ràng buộc của <code class="directive-token">foreach</code>:</strong> slot chỉ được tái dùng khi reference của item không đổi. Thao tác mutable trên mảng (như sort hay reverse) phải tạo reference mới thì runtime mới nhận.',
    'demo' => 
    array (
      'source_label' => 'Mã nguồn .sao tương ứng',
    ),
  ),
  'helpers' => 
  array (
    'meta' => 
    array (
      'title' => 'Hàm Tiện ích trong Expression - Saola Docs',
      'description' => 'Danh sách hàm tiện ích (Helpers) dùng được trong biểu thức {{ }} của Saola: Xử lý chuỗi, định dạng ngày tháng, số, mảng và đối tượng đồng bộ hai môi trường.',
      'keywords' => 'saola helpers, ham tien ich, interpolation helpers, helper functions, format helpers',
    ),
    'hero' => 
    array (
      'kicker' => 'VIẾT VIEW',
      'title' => 'Hàm dùng được trong <code>&#123;&#123; &#125;&#125;</code>.',
      'desc' => 'Một biểu thức trong template chạy hai lần bằng hai bản cài đặt khác nhau: PHP lúc SSR, JavaScript lúc CSR. Trang này là bảng tra xem tên hàm nào thật sự có ở cả hai bên.',
    ),
    's1' => 
    array (
      'kicker' => 'Vì sao lại lệch được',
      'title' => 'Hai bản cài đặt, một cái tên.',
      'desc' => 'Compiler không kiểm tra hàm có tồn tại hay không. Gặp một lời gọi trong biểu thức, nó chỉ quyết định gắn tiền tố nào: tên nằm trong danh sách view thì thành <code>App.View.x()</code>, còn lại thành <code>App.Helper.x()</code>. Nhánh Blade thì để nguyên — PHP tự phân giải lúc render.',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Runtime & DOM Ownership',
      'button' => 'Đọc tiếp →',
    ),
    'kicker1' => 'CƠ CHẾ',
    'kicker1_sub' => 'Vì sao lại lệch được',
    'title1' => 'Hai bản cài đặt, một cái tên.',
    'desc1' => 'Compiler không kiểm tra hàm có tồn tại hay không. Gặp một lời gọi trong biểu thức, nó chỉ quyết định hàm đó thuộc nhóm an toàn hay rủi ro rồi phát ra code tương ứng.',
    'box_title' => 'hai đầu ra',
    'box_tag' => 'MỘT BIỂU THỨC',
    'consequence' => 'Hệ quả: một cái tên chỉ có ở một bên sẽ <strong>compile sạch, SSR ra HTML đúng, rồi nổ lúc hydrate</strong> (hoặc ngược lại: CSR chạy được mà tải thẳng URL thì 500).',
    'kicker2' => 'AN TOÀN',
    'kicker2_sub' => 'Dùng thoải mái',
    'title2' => '51 tên có mặt ở cả hai phía.',
    'desc2' => 'Đây là vùng dùng được mà không phải nghĩ. Phần lớn là hàm builtin của PHP đã được cài lại bằng JavaScript trong <code>HelperService</code>:',
    'kicker3' => 'LỆCH',
    'kicker3_sub' => 'Ba nhóm phải tránh',
    'title3' => 'Cái nào hỏng, hỏng ở đâu.',
    'g1_title' => 'SSR chạy · CSR nổ — 11 tên',
    'g1_desc' => 'Đây là hàm của Laravel, chỉ có nghĩa trên server. Compiler vẫn dịch thành <code>App.Helpers.tên()</code> ở phía JavaScript, và hàm đó không tồn tại:',
    'g1_workaround' => 'Cách đi vòng: đọc chúng trong controller rồi truyền xuống view qua data. Biểu thức trong template nên thuần tuý biểu diễn.',
    'g2_title' => 'CSR chạy · SSR nổ — 15 tên',
    'g2_desc' => 'Nhóm này ngược lại: <code>HelperService</code> có, PHP không. Chúng là method của Carbon (<code>$date->diffInDays()</code>) hay Str (<code>Str::slug()</code>) bị gõ nhầm thành hàm độc lập:',
    'g2_slug' => 'Core có <code>generate_slug</code>',
    'g2_truncate' => 'Phía PHP dùng <code>Str::limit</code>',
    'g3_title' => 'Nổ cả hai phía — 15 tên',
    'g3_desc' => 'Những tên này nằm trong danh sách <code>KNOWN</code> của compiler nhưng chưa từng được cài ở đâu cả:',
    'g3_workaround' => 'Thay thế: <code>isMobile()</code> dùng <code>is_mobile()</code> của core rồi truyền xuống qua data; <code>asset()</code> đổi thành biến hệ thống <code>__asset__</code>; các hàm auth đọc qua <code>$view.auth</code>.',
    'kicker4' => 'COLLECTION',
    'kicker4_sub' => 'Chuỗi method',
    'title4' => '<code>collect()</code> có ở cả hai phía.',
    'desc4' => 'Đây là cách gọn nhất để làm việc với danh sách mà không phải lo parity: <code>collect()</code> trả về collection của Laravel lúc SSR, và <code>Collect</code> của JavaScript lúc CSR. Cả hai dùng chung tên method:',
    'kicker5' => 'QUY TẮC',
    'kicker5_sub' => 'Giữ cho khỏi lệch',
    'title5' => 'Ba câu để không phải tra lại.',
    'rule1' => 'Biểu thức trong template chỉ đụng <em>biến</em> và danh sách 51 tên ở trên. Mọi thứ khác tính sẵn trong controller hoặc mask rồi truyền xuống.',
    'rule2' => 'Cần một hàm mới dùng được cả hai phía thì phải thêm ở <strong>hai</strong> chỗ: helper PHP trong module và method trên <code>App.Helpers</code>.',
    'rule3' => 'Nghi ngờ một tên thì thử tải thẳng URL (đường SSR) rồi điều hướng nội bộ tới đúng trang đó (đường CSR). Parity chỉ vỡ khi hai đường ra hai kết quả khác nhau.',
    'stats' => 
    array (
      'both' => 'CHẠY CẢ HAI',
      'disparity' => 'LỆCH',
    ),
    'g2_carbon_1' => 'Phía PHP là method của Carbon, không phải hàm toàn cục',
    'g2_carbon_2' => 'Cũng là method của Carbon',
    'g2_format_snake' => 'Core có bản snake_case: <code>format_date</code>, <code>format_number</code>, <code>format_currency</code>',
    'tag_datetime' => 'ngày giờ',
    'tag_format' => 'định dạng',
    'tag_string' => 'chuỗi',
  ),
  'tag_directives' => 
  array (
    'meta' => 
    array (
      'title' => 'Directive trên Thẻ (#) - Cú pháp Ngắn gọn | Saola Docs',
      'description' => 'Tìm hiểu cú pháp directive trên thẻ (#) của Saola: #if, #foreach, #await viết trực tiếp trên tag HTML, tinh gọn markup và tối ưu DOM marker.',
      'keywords' => 'tag directives saola, cu phap the hashtag, #if, #foreach, #await, tag syntax saola',
    ),
    'hero' => 
    array (
      'kicker' => 'CÚ PHÁP TRÊN THẺ',
      'title' => 'Directive trên thẻ (#).',
      'desc' => 'Cú pháp viết thuộc tính trực tiếp trên thẻ HTML: <code>#if</code>, <code>#switch</code>, <code>#foreach</code>... Compiler tự động hạ cú pháp về khối tương ứng trong bước tiền xử lý — gọn hơn hai dòng, cấu trúc template phẳng hơn mà không sinh thêm phụ tải runtime hay thay đổi hợp đồng marker.',
    ),
    's1' => 
    array (
      'kicker' => 'BẢN CHẤT',
      'sub' => 'Tiền xử lý & Hạ AST',
      'title' => 'Sugar syntax thuần — Bản chất là khối directive tương ứng.',
      'desc' => 'Viết <code>&lt;p #if="open"&gt;…&lt;/p&gt;</code> là cách viết khác của <code>@if(open) &lt;p&gt;…&lt;/p&gt; @endif</code>. Hàm tiền xử lý <code>Support\\Html::expandTagDirectives()</code> quét cây template và hạ toàn bộ thuộc tính <code>#</code> về các khối <code>@</code> tương ứng trước khi AST Parser và bộ dịch biểu thức chạy.',
      'cards' => 
      array (
        'no_runtime' => 
        array (
          'tag' => 'Không runtime mới',
          'title' => 'Hạ ở tầng mã nguồn',
          'desc' => 'Bộ hạ cú pháp phát ra đúng cấu trúc <code>@if</code>, <code>@switch</code>, <code>@foreach</code>. Compiler downstream không cần biết template ban đầu được viết theo kiểu nào.',
        ),
        'sync' => 
        array (
          'tag' => 'Đồng bộ 100%',
          'title' => 'Bảo toàn Marker & ID Parity',
          'desc' => 'Vì cùng hạ thành một cây khối trước khi sinh mã, cấu trúc comment marker (<code>&lt;!--s:r:...--&gt;</code>) và định danh DOM (<code>e1r1k11</code>) giữa Blade SSR và TypeScript Client luôn trùng khớp tuyệt đối.',
        ),
        'safe_expr' => 
        array (
          'tag' => 'Biểu thức an toàn',
          'title' => 'Tự động đổi biến state',
          'desc' => 'Biểu thức trong <code>#if="cond"</code> đi qua cùng bộ tiền xử lý như <code>@if</code>: tự động gắn <code>$cond</code> ở Blade SSR và giữ nguyên <code>cond</code> ở client reactive closure.',
        ),
        'typo_safe' => 
        array (
          'tag' => 'Tránh lỗi gõ nhầm',
          'title' => 'Tập đóng an toàn',
          'desc' => 'Chỉ 10 từ khoá được phép sau <code>#</code>. Gõ nhầm như <code>#fi="x"</code> sẽ báo lỗi biên dịch ngay lập tức, không bao giờ bị lọt thành thuộc tính HTML rác.',
        ),
      ),
      'compare_sub' => 'So sánh khi nào dùng cú pháp nào',
      'compare' => 
      array (
        'tag_syntax' => 
        array (
          'key' => 'Dùng cú pháp trên thẻ <code>#</code>',
          'desc' => 'Khi điều kiện hoặc vòng lặp áp dụng trọn vẹn cho <strong>đúng một phần tử HTML</strong> hoặc component (kể cả phần tử cha có cây con nhiều tầng). Giúp template phẳng, giảm thụt lề và bớt hai dòng đóng/mở.',
          'badge' => 'Khuyến nghị',
        ),
        'block_syntax' => 
        array (
          'key' => 'Dùng cú pháp khối <code>@</code>',
          'desc' => 'Bắt buộc khi cần bọc <strong>nhiều thẻ đồng cấp</strong> (sibling) mà không muốn thêm thẻ <code>&lt;div&gt;</code> bao ngoài thừa, khi bọc đoạn văn bản trần (raw text), hoặc khi vùng logic không trùng biên thẻ HTML.',
          'badge' => 'Khối rộng',
        ),
      ),
    ),
    's2' => 
    array (
      'kicker' => 'TẬP ĐÓNG',
      'sub' => 'Danh mục directive hỗ trợ',
      'title' => 'Mười chỉ thị duy nhất được phép sau dấu #.',
      'desc' => 'Ký hiệu <code>#</code> trên thẻ là một <strong>tập đóng tuyệt đối (closed set)</strong>. Mọi từ khoá lạ không nằm trong bảng dưới đây đều kích hoạt <code>CompileException</code>:',
      'items' => 
      array (
        'if' => 
        array (
          'desc' => 'Điều kiện rẽ nhánh đầu tiên. Bọc toàn bộ phần tử mang nó.',
          'badge' => 'rẽ nhánh',
        ),
        'elseif' => 
        array (
          'desc' => 'Nhánh rẽ tiếp theo. Bắt buộc đứng trên thẻ anh em (sibling) liền kề ngay sau <code>#if</code> hoặc <code>#elseif</code>.',
          'badge' => 'rẽ nhánh',
        ),
        'else' => 
        array (
          'desc' => 'Nhánh mặc định cuối cùng. Không nhận giá trị biểu thức. Bắt buộc là sibling liền kề.',
          'badge' => 'rẽ nhánh',
        ),
        'switch' => 
        array (
          'desc' => 'Rẽ nhánh đa trường hợp. <strong>Đặc thù:</strong> Bọc ruột container (thẻ cha vẫn render bình thường).',
          'badge' => 'chọn giá trị',
        ),
        'case' => 
        array (
          'desc' => 'Trường hợp cụ thể trong <code>#switch</code>, phải là con trực tiếp. Tự động chèn <code>@break</code>.',
          'badge' => 'chọn giá trị',
        ),
        'default' => 
        array (
          'desc' => 'Trường hợp mặc định trong <code>#switch</code>, không nhận giá trị. Tự động chèn <code>@break</code>.',
          'badge' => 'chọn giá trị',
        ),
        'foreach' => 
        array (
          'desc' => 'Vòng lặp duyệt mảng hoặc collection. Bọc toàn bộ thẻ mang nó.',
          'badge' => 'vòng lặp',
        ),
        'for' => 
        array (
          'desc' => 'Vòng lặp số đếm truyền thống. Bọc toàn bộ thẻ mang nó.',
          'badge' => 'vòng lặp',
        ),
        'while' => 
        array (
          'desc' => 'Vòng lặp theo điều kiện. Bọc toàn bộ thẻ mang nó.',
          'badge' => 'vòng lặp',
        ),
        'key' => 
        array (
          'desc' => 'Bổ trợ vòng lặp (đi kèm <code>#foreach</code>/<code>#for</code>), khai báo khoá định danh ổn định DOM slot.',
          'badge' => 'định danh',
        ),
      ),
      'note' => '<strong>Lưu ý về dấu <code>#</code> trong HTML và CSS:</strong> Compiler chỉ xử lý ký tự <code>#</code> khi nó xuất hiện ở vị trí <strong>tên thuộc tính</strong> bắt đầu bằng <code>#</code>. Các trường hợp như mã màu CSS (<code>style="color: #fff"</code>), liên kết neo (<code>href="#top"</code>), hay chuỗi văn bản bên trong biểu thức <code>{{ ... }}</code> đều được giữ nguyên 100%.',
    ),
    's3' => 
    array (
      'kicker' => 'RẼ NHÁNH',
      'sub' => '#if · #elseif · #else',
      'title' => 'Điều kiện linh hoạt từ thẻ đơn tới cả cây con.',
      'p1' => '<strong>1. Thẻ đơn giản:</strong> Bọc trọn một phần tử duy nhất.',
      'p2' => '<strong>2. Chuỗi rẽ nhánh anh em liền kề (Sibling Chaining):</strong> Các nhánh <code>#elseif</code> và <code>#else</code> phải là các thẻ anh em đứng kế tiếp nhau, chỉ được phép cách nhau bởi khoảng trắng hoặc comment.',
      'p3' => '<strong>3. Thẻ cha bao bọc cây con nhiều tầng:</strong> Khi gắn <code>#if</code> lên thẻ bao ngoài, compiler tìm đúng thẻ đóng của chính thẻ đó và bọc toàn bộ cây. Chỉ sinh <strong>một reactive scope duy nhất</strong> cho điều kiện ngoài cùng; các binding bên trong cây con vẫn giữ subscription độc lập mà không bị re-render thừa.',
    ),
    's4' => 
    array (
      'kicker' => 'SWITCH',
      'sub' => '#switch · #case · #default',
      'title' => 'Bọc ruột container và tự động ngắt break.',
      'desc' => '<code>#switch</code> có cơ chế hoạt động khác biệt so với <code>#if</code>: nó <strong>không bọc chính thẻ mang nó</strong> mà bọc <strong>phần ruột bên trong</strong>. Thẻ cha vẫn luôn render ra DOM bình thường, chỉ có các thẻ con bên trong được rẽ nhánh theo giá trị.',
      'after_lower' => 'Sau khi hạ cú pháp, compiler tự động phát <code>@break</code> sau mỗi nhánh, bạn không bao giờ phải viết <code>@break</code> bằng tay:',
      'note' => '<strong>Ràng buộc bắt buộc của #switch:</strong> Mọi thẻ con trực tiếp của thẻ mang <code>#switch</code> phải mang <code>#case</code> hoặc <code>#default</code>. Nếu để text node trần hoặc thẻ không điều kiện xen vào giữa các nhánh trong <code>#switch</code>, compiler sẽ báo lỗi biên dịch ngay để ngăn ngừa tình trạng lệch trạng thái SSR/CSR.',
    ),
    's5' => 
    array (
      'kicker' => 'VÒNG LẶP',
      'sub' => '#foreach · #for · #while và #key',
      'title' => 'Duyệt danh sách ngắn gọn trên thẻ lặp.',
      'desc' => 'Viết <code>#foreach</code> trực tiếp trên thẻ lặp (như <code>&lt;li&gt;</code>, <code>&lt;tr&gt;</code>, <code>&lt;div.card&gt;</code>). Đi kèm là <code>#key</code> để chỉ định thuộc tính định danh duy nhất cho từng phần tử trong danh sách:',
      'cards' => 
      array (
        'order' => 
        array (
          'tag' => 'Thứ tự tự do',
          'title' => '#key đi trước hoặc sau',
          'desc' => 'Bạn có thể viết <code>#key</code> trước hoặc sau <code>#foreach</code> trên cùng một thẻ: <code>&lt;tr #key="r.id" #foreach="rows as r"&gt;</code> đều hợp lệ.',
        ),
        'perf' => 
        array (
          'tag' => 'Hiệu năng DOM',
          'title' => 'ForeachSlotCache',
          'desc' => 'Khoá <code>#key</code> cho phép runtime giữ nguyên các node DOM cũ khi danh sách bị xáo trộn hoặc thêm mới, tránh tạo lại thẻ và giật giao diện.',
        ),
      ),
    ),
    's6' => 
    array (
      'kicker' => 'QUY TẮC',
      'sub' => 'Bốn bất biến cần ghi nhớ',
      'title' => 'Thiết kế an toàn, bắt lỗi sớm lúc compile.',
      'rules' => 
      array (
        'r1' => 
        array (
          'key' => '1. Một thẻ — Một directive điều khiển',
          'desc' => 'Không được kết hợp <code>#if</code> và <code>#foreach</code> trên cùng một thẻ. Saola chủ động cấm điều này để tránh bẫy thứ tự ưu tiên khó đoán. <em>Cách khắc phục:</em> Đưa <code>#if</code> xuống thẻ con hoặc lọc mảng trong controller/computed trước.',
          'badge' => 'bắt buộc',
        ),
        'r2' => 
        array (
          'key' => '2. Thẻ mang # phải có thẻ đóng tường minh',
          'desc' => 'Thẻ mang <code>#</code> không được bỏ lửng. Thẻ có con phải có thẻ đóng mở đầy đủ (<code>&lt;div&gt;...&lt;/div&gt;</code>); thẻ void element phải tự đóng (<code>&lt;img ... /&gt;</code>).',
          'badge' => 'cú pháp',
        ),
        'r3' => 
        array (
          'key' => '3. Chuỗi rẽ nhánh phải là sibling liền kề',
          'desc' => 'Không được chèn bất kỳ thẻ HTML nào khác vào giữa thẻ mang <code>#if</code> và <code>#elseif</code>/<code>#else</code>. Chúng phải đứng sát nhau trong cùng một thẻ cha.',
          'badge' => 'cấu trúc',
        ),
        'r4' => 
        array (
          'key' => '4. Không bắt chéo biên thẻ và biên khối',
          'desc' => 'Không được mở <code>@if</code> bên ngoài rồi đóng thẻ mang <code>#</code> bên trong hoặc ngược lại. Cấu trúc lồng nhau phải phân tầng rõ ràng.',
          'badge' => 'lồng nhau',
        ),
      ),
    ),
    's7' => 
    array (
      'kicker' => 'TRẢI NGHIỆM',
      'sub' => 'Tương tác & So sánh trực tiếp',
      'title' => 'Thử nghiệm thực tế trên Interactive Demo.',
      'desc' => 'Trang Lab đã có sẵn bài demo tương tác hai chiều kiểm tra tính tương đương của directive khối và directive trên thẻ. Bạn có thể bấm đổi trạng thái, tăng số đếm và so sánh song song mã nguồn của cả hai cách viết:',
      'demo_note' => '<strong>Demo Directive viết trên thẻ:</strong> Trải nghiệm bộ nút chuyển đổi <code>mode = a | b | x</code>, lặp bảng dữ liệu và xem cấu trúc mã nguồn đối đầu giữa cú pháp <code>@</code> và <code>#</code>.',
      'demo_btn' => 'Mở Demo tương tác ↗',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'State & reactivity',
      'button' => 'Đọc tiếp →',
    ),
  ),
  'directives' => 
  array (
    'meta' => 
    array (
      'title' => 'Toàn bộ Directive trong Saola - Hướng dẫn Chi tiết',
      'description' => 'Cẩm nang tra cứu toàn diện các directive trong Saola: Điều kiện @if, vòng lặp @foreach, event @click, binding @bind, layout @extends và @block.',
      'keywords' => 'saola directives, huong dan directive, if foreach bind click, blade directives, template syntax',
    ),
    'hero' => 
    array (
      'kicker' => 'THAM CHIẾU',
      'title' => 'Toàn bộ directive.',
      'desc' => 'Mỗi directive dưới đây có cú pháp, giải thích nó thật sự làm gì, một ví dụ chạy được và ghi chú khi có cạm bẫy. Trừ khi ghi khác, directive có mặt ở cả hai đầu ra: Blade cho SSR và JavaScript cho runtime.',
    ),
    'demo' => 
    array (
      'card_tag' => 'Ví dụ Trực quan: Thao tác @if, @click & @class',
      'title' => 'Trải nghiệm các directive cốt lõi trực tiếp',
      'desc' => 'Bấm thử các nút tab bên dưới để quan sát cách <code>@click</code>, <code>@class</code> và <code>@if</code> cùng nhau kiểm soát vùng hiển thị:',
      'btn_all' => 'Tất cả',
      'btn_ssr' => 'Nhóm Server (SSR)',
      'btn_csr' => 'Nhóm Client (SPA)',
      'msg_all' => '🌐 <strong>Tất cả Directive:</strong> Toàn bộ 43 directive có hiệu lực đồng bộ ở cả SSR (Server Blade) và CSR (Client SPA).',
      'msg_ssr' => '🖥️ <strong>Phía Server (Blade):</strong> <code>@extends</code>, <code>@block</code>, <code>@include</code> dựng sẵn khung HTML ban đầu chuẩn SEO và khả năng truy cập ngay khi chưa tải JS.',
      'msg_csr' => '⚡ <strong>Phía Client (Runtime):</strong> <code>@bind</code>, <code>@click</code>, <code>@class</code> tiếp quản DOM và cập nhật tức thì theo micro-tick mà không cần tải lại trang.',
    ),
    'toc' => 
    array (
      'decl' => 'Khai báo',
      'output' => 'Xuất giá trị',
      'flow' => 'Điều khiển luồng',
      'attrs' => 'Thuộc tính & binding',
      'events' => 'Sự kiện',
      'layout' => 'Layout & component',
      'assets' => 'Asset của trang',
      'utils' => 'Quyền, form & tiện ích',
      'magic' => 'Biến ma thuật',
    ),
    'next' => 
    array (
      'label' => 'Tiếp theo',
      'title' => 'Tag Directives',
      'button' => 'Đọc tiếp →',
    ),
    'toc_aria' => 'Nhóm directive',
    'sections' => 
    array (
      'khai_bao' => 
      array (
        'title' => 'Khai báo',
        'lead1' => 'Quyết định biến nào reactive, biến nào không. Giữ nguyên thứ tự bạn viết.',
        'lead2' => 'Viết được ở <strong>hai chỗ</strong>, cùng một phạm vi: ngoài <code>&lt;template&gt;</code> như trước, hoặc <strong>bên trong <code>&lt;script setup&gt;</code></strong> — chỗ sau cho phép chú kiểu TypeScript và dùng luôn <code>import type</code> ở ngay trên. Xem <a href=":setup_url">bản demo setup</a>.',
        'items' => 
        array (
          'vars' => 
          array (
            'kind' => 'Dữ liệu server',
            'sig' => '&#64;vars(tên_1, tên_2 = mặc_định, ...)',
            'desc' => 'Khai báo biến do controller truyền xuống view. <strong>Nên khai báo 1 lần duy nhất ở đầu view</strong> (ngay sau <code>&#64;import</code> nếu có). Có thể khai báo nhiều biến cùng lúc cách nhau bằng dấu phẩy (<code>,</code>) kèm giá trị mặc định. Biến server là dữ liệu tĩnh của lần render này, không có tính reactive.',
          ),
          'props' => 
          array (
            'kind' => 'Đầu vào component',
            'sig' => '&#64;props({ tên_1: mặc_định_1, tên_2: mặc_định_2, ... })',
            'desc' => 'Khai báo thuộc tính đầu vào của component. <strong>Nên khai báo 1 lần duy nhất ở đầu component</strong> dưới dạng một object chứa danh sách các prop và giá trị mặc định tương ứng. Props đóng vai trò là slot reactive: khi view cha đổi state truyền vào, runtime tự động đẩy giá trị mới vào <em>đúng instance con đang sống</em> mà không render lại view con.',
            'note' => 'Props khi truyền ở <code>&lt;component-tag&gt;</code> hoặc <code>&#64;include</code> tuân theo cú pháp object của Saola (<code>khoá: giá_trị</code>), đồng bộ với <code>&#64;props</code> và <code>&#64;states</code>.',
          ),
          'states' => 
          array (
            'kind' => 'Reactive',
            'sig' => '&#64;states({ key: giá_trị_khởi_tạo, ... })',
            'desc' => 'Khai báo khối state reactive cho view dưới dạng một object. <strong>Nên gom toàn bộ state của view vào 1 directive <code>&#64;states</code> duy nhất ở đầu file</strong>. Mỗi khoá sinh ra ba thứ: biến đọc được trong template/script, hàm setter <code>setTênKhoá()</code>, và slot theo dõi phản ứng trong StateManager.',
            'note' => 'Tên setter là <code>set</code> + tên khoá viết hoa chữ đầu: <code>count</code> → <code>setCount</code>, <code>isOpen</code> → <code>setIsOpen</code>. Gọi setter với cùng reference vẫn được nhận nếu nội dung tầng một đã đổi (ví dụ: <code>list.splice(i,1); setList(list)</code>).',
          ),
          'state' => 
          array (
            'kind' => 'Reactive',
            'sig' => '&#64;state(tên = giá_trị, ...)',
            'desc' => 'Khai báo state reactive theo cú pháp gán đơn lẻ hoặc nhiều biến cách nhau bởi dấu phẩy (<code>,</code>). Dùng khi view chỉ có một vài state đơn giản mà không muốn tạo cả khối object <code>&#64;states</code>.',
          ),
          'const' => 
          array (
            'kind' => 'Bất biến',
            'sig' => '&#64;const(TÊN = giá_trị, ...)',
            'desc' => 'Khai báo hằng số bất biến cho view. Có thể khai báo nhiều hằng số cùng lúc trên một directive bằng dấu phẩy (<code>,</code>). Dạng thứ hai là destructuring kiểu React: tạo một cặp state và setter độc lập.',
          ),
          'let' => 
          array (
            'kind' => 'Không reactive',
            'sig' => '&#64;let(tên = biểu_thức, ...)',
            'desc' => 'Biến cục bộ có thể gán lại nhưng <strong>không</strong> reactive (đổi giá trị không kích hoạt render lại). Có thể khai báo nhiều biến cùng lúc bằng dấu phẩy (<code>,</code>). Dùng cho giá trị dẫn xuất tính một lần lúc dựng view.',
          ),
          'await' => 
          array (
            'kind' => 'Async',
            'sig' => '&#64;await',
            'desc' => 'Đánh dấu view là bất đồng bộ. Compiler bật cờ <code>hasAwaitData</code> trong config, runtime nhờ đó biết view cần chờ dữ liệu trước khi commit state, và có thể render khối preload trong lúc chờ.',
          ),
          'fetch' => 
          array (
            'kind' => 'Nạp dữ liệu',
            'sig' => '&#64;fetch(\'/duong-dan\', \'GET\')',
            'desc' => 'Khai báo một lần nạp dữ liệu để runtime tự gọi khi view khởi động. Khác <code>&#64;await</code> ở chỗ <code>&#64;await</code> gọi lại <strong>chính URL của trang</strong> để lấy JSON, còn <code>&#64;fetch</code> trỏ tới một URL bạn chỉ định.',
            'note' => 'Cấu hình đi vào view dưới dạng <code>fetch: {url, method}</code> và bật cờ <code>hasFetchData</code>. Chỉ chạy phía client — SSR đã có sẵn dữ liệu từ controller.',
          ),
          'computed' => 
          array (
            'kind' => 'Dẫn xuất',
            'sig' => '&#64;computed(tên = biểu_thức)',
            'desc' => 'State dẫn xuất có memo hoá. Chỉ tính lại khi một trong các state phụ thuộc đổi, và tính <em>lười</em> — đánh dấu bẩn lúc dep đổi, tính thật lúc có người đọc. Dep đổi năm lần trong một batch thì chỉ tính một lần.',
          ),
        ),
      ),
      'xuat_gia_tri' => 
      array (
        'title' => 'Xuất giá trị',
        'lead' => 'In dữ liệu ra HTML an toàn hoặc thô.',
        'items' => 
        array (
          'escaped' => 
          array (
            'kind' => 'Escape',
            'sig' => '&#123;&#123; biểu_thức &#125;&#125;',
            'desc' => 'In giá trị dưới dạng text an toàn. Nội dung được đặt bằng text node nên không có đường nào để chuỗi biến thành HTML.',
            'note' => 'Biểu thức được phép, không chỉ tên biến. Compiler đọc biểu thức để suy ra danh sách state mà vùng này phụ thuộc.',
          ),
          'raw' => 
          array (
            'kind' => 'Raw HTML',
            'sig' => '&#123;!! biểu_thức !!&#125;',
            'desc' => 'In nguyên HTML, không escape. Chỉ dùng cho nội dung bạn tự sinh ra hoặc đã làm sạch — đây là đường duy nhất để chuỗi từ dữ liệu trở thành thẻ thật.',
          ),
          'comment' => 
          array (
            'kind' => 'Ghi chú',
            'sig' => '&#123;&#123;-- ghi chú --&#125;&#125;',
            'desc' => 'Ghi chú của template. Bị loại hoàn toàn khỏi cả hai đầu ra, khác với <code>&lt;!-- --&gt;</code> vốn đi thẳng vào HTML.',
          ),
        ),
      ),
      'dieu_khien' => 
      array (
        'title' => 'Điều khiển luồng',
        'lead' => 'Rẽ nhánh và lặp dữ liệu trên DOM.',
        'items' => 
        array (
          'tag_if' => 
          array (
            'kind' => 'Cách viết gọn',
            'sig' => '&lt;p #if="điều_kiện"&gt;…&lt;/p&gt;',
            'desc' => 'Khi khối chỉ bọc đúng <strong>một thẻ</strong>, viết directive thành thuộc tính của thẻ đó cho gọn. Compiler hạ nó về đúng khối tương ứng trước khi biên dịch, nên ngữ nghĩa, marker và cách hoạt động <em>y hệt</em> — chỉ là hai cách viết của cùng một thứ. Xem <a href="{{ site_url(\'examples/tag-directives\') }}">bản demo directive trên thẻ</a>.',
            'note' => 'Dùng dạng khối khi cần bọc <strong>nhiều thẻ</strong>, bọc chữ trần, hoặc bọc một vùng không trùng biên thẻ — dạng viết trên thẻ không làm được những việc đó.',
          ),
          'block_if' => 
          array (
            'kind' => 'Vùng reactive',
            'sig' => '',
            'desc' => 'Compiler đọc biểu thức điều kiện, rút ra danh sách state trong đó và gắn vào vùng. Không có dependency tracking lúc chạy — phụ thuộc được tính sẵn lúc biên dịch.',
            'note' => 'Đặt <code>&#64;if</code> bên trong <code>&#64;foreach</code> thì mỗi item có vùng marker riêng, nên đổi một item không đụng các item khác.',
          ),
          'foreach' => 
          array (
            'kind' => 'Vùng reactive',
            'sig' => '',
            'desc' => 'Lặp có <em>reconciliation</em>: runtime giữ một cache slot cho mỗi item. Khi danh sách đổi, item nào còn nguyên thì giữ nguyên DOM và mọi subscription của nó; item rời danh sách thì element bị destroy hẳn chứ không bỏ rơi.',
          ),
          'key' => 
          array (
            'kind' => 'Bổ trợ vòng lặp',
            'sig' => '&#64;key(biểu_thức)',
            'desc' => 'Đặt ngay dòng đầu thân vòng lặp. Nó cho cache biết lấy gì làm định danh của item. Không có <code>&#64;key</code> thì runtime dùng chính reference object làm khoá, và hậu tố id của marker rơi về chỉ số vòng lặp — phải khớp với phía SSR thì hydrate mới không lệch.',
          ),
          'forelse' => 
          array (
            'kind' => 'Vùng reactive',
            'sig' => '',
            'desc' => 'Như <code>&#64;foreach</code> nhưng có sẵn nhánh cho danh sách rỗng, khỏi phải viết thêm một <code>&#64;if</code> đếm phần tử.',
          ),
          'for_while' => 
          array (
            'kind' => 'Vùng reactive',
            'sig' => '',
            'desc' => 'Vòng lặp đếm và vòng lặp điều kiện. <code>&#64;while</code> có trần lặp ở runtime để một điều kiện sai không treo trình duyệt.',
          ),
          'switch_case' => 
          array (
            'kind' => 'Vùng reactive',
            'sig' => '',
            'desc' => 'Nhiều nhánh gói trong một vùng marker duy nhất. Nhớ <code>&#64;break</code> ở cuối mỗi <code>&#64;case</code>, đúng ngữ nghĩa switch chứ không phải if-else.',
          ),
          'continue_break' => 
          array (
            'kind' => 'Điều khiển',
            'sig' => '',
            'desc' => 'Bỏ qua vòng hiện tại hoặc thoát vòng lặp. Nhận điều kiện tuỳ chọn để khỏi bọc thêm một <code>&#64;if</code>.',
          ),
          'ssr_block' => 
          array (
            'kind' => 'Chỉ server',
            'sig' => '&#64;ssr … &#64;endssr',
            'desc' => 'Khối chỉ tồn tại ở đầu ra Blade. Compiler loại nó khỏi view JavaScript, nên nội dung bên trong xuất hiện trong HTML lần đầu rồi không bao giờ được runtime dựng lại. Hợp cho dữ liệu chỉ có ở server hoặc khối nặng không cần tương tác.',
            'note' => 'Bí danh: <code>&#64;serverSide</code> / <code>&#64;endServerSide</code>, <code>&#64;useSSR</code> / <code>&#64;enduseSSR</code>.',
          ),
          'csr_block' => 
          array (
            'kind' => 'Chỉ client',
            'sig' => '&#64;csr … &#64;endcsr',
            'desc' => 'Ảnh gương của <code>&#64;ssr</code>: khối chỉ tồn tại ở view JavaScript. Blade bỏ qua nó nên nội dung không có trong HTML lần đầu, chỉ xuất hiện sau khi runtime dựng. Hợp cho thứ chỉ có nghĩa khi đã có JS — nút phụ thuộc tương tác, widget của thư viện ngoài.',
            'note' => 'Bí danh: <code>&#64;clientSide</code> / <code>&#64;endClientSide</code>. Cặp <code>&#64;ssr</code>/<code>&#64;csr</code> là hai chỗ SSR và CSR được phép khác nhau <strong>có chủ đích</strong> — mọi khác biệt còn lại đều bị cổng parity coi là lỗi.',
          ),
        ),
      ),
      'thuoc_tinh' => 
      array (
        'title' => 'Thuộc tính & binding',
        'lead' => 'Gắn dữ liệu hai chiều và thuộc tính động.',
        'items' => 
        array (
          'attr' => 
          array (
            'kind' => 'attrs',
            'sig' => '&#64;attr({ tên: giá_trị, ... })',
            'desc' => 'Thuộc tính động. Giá trị <code>null</code>, <code>undefined</code> hoặc <code>false</code> làm runtime <em>gỡ hẳn</em> thuộc tính khỏi thẻ chứ không đặt chuỗi rỗng.',
          ),
          'class_dir' => 
          array (
            'kind' => 'classes',
            'sig' => '&#64;class({\'tĩnh\', \'có-điều-kiện\': biểu_thức})',
            'desc' => 'Trộn class tĩnh với class có điều kiện. Runtime chỉ bật tắt đúng những class có điều kiện, không ghi đè cả thuộc tính <code>class</code> — nên class do code khác thêm vào vẫn còn.',
          ),
          'style_dir' => 
          array (
            'kind' => 'styles',
            'sig' => '&#64;style({ \'thuộc-tính\': giá_trị })',
            'desc' => 'Inline style theo state, đặt qua <code>style.setProperty</code> nên chỉ những thuộc tính bạn liệt kê bị đụng tới.',
          ),
          'bind' => 
          array (
            'kind' => 'Hai chiều',
            'sig' => '&#64;bind(tên_state)',
            'desc' => 'Binding hai chiều. Runtime tự chọn cách đọc ghi theo loại input: <code>checked</code> cho checkbox, so khớp <code>value</code> cho radio, <code>valueAsNumber</code> cho number và range, còn lại là <code>value</code>. Với <code>&lt;select&gt;</code>, việc gán giá trị được hoãn một microtask vì <code>&lt;option&gt;</code> chưa kịp có mặt lúc thẻ vừa tạo.',
          ),
          'boolean_attr' => 
          array (
            'kind' => 'props',
            'sig' => '',
            'desc' => 'Gán thẳng vào <em>property</em> của element chứ không phải thuộc tính HTML — đúng cách trình duyệt đọc trạng thái các thẻ form.',
          ),
          'show_hide' => 
          array (
            'kind' => 'props',
            'sig' => '',
            'desc' => 'Bật tắt hiển thị mà giữ nguyên DOM và state bên trong — khác <code>&#64;if</code> vốn dựng lại nội dung mỗi lần bật.',
          ),
          'transition' => 
          array (
            'kind' => 'Hoạt ảnh',
            'sig' => '&#64;transition(\'tên\')',
            'desc' => 'Gắn tiền tố class enter/leave cho phần tử khi nó vào hoặc rời một vùng reactive. Bạn định nghĩa <code>.tên-enter-active</code>, <code>.tên-enter-from</code>, <code>.tên-leave-active</code>, <code>.tên-leave-to</code> trong CSS.',
          ),
        ),
      ),
      'su_kien' => 
      array (
        'title' => 'Sự kiện',
        'lead' => 'Lắng nghe tương tác người dùng trên trình duyệt.',
        'items' => 
        array (
          'click' => 
          array (
            'kind' => 'Gắn listener',
            'sig' => '',
            'desc' => 'Có hai dạng. Dạng thứ nhất là tên method: compiler ghi lại tên rồi runtime tra trên view instance và bind <code>this</code> về view. Dạng thứ hai là biểu thức, được gói thành closure ngay tại chỗ.',
          ),
          'modifiers' => 
          array (
            'kind' => '.prevent .stop .self .once',
            'sig' => '',
            'desc' => 'Nối sau tên sự kiện, ghép được nhiều cái. Runtime xử lý chúng trước khi gọi handler của bạn.',
          ),
        ),
      ),
      'layout' => 
      array (
        'title' => 'Layout & component',
        'lead' => 'Kế thừa giao diện, phân mảnh layout và nhúng component.',
        'items' => 
        array (
          'extends' => 
          array (
            'kind' => 'Layout',
            'sig' => '&#64;extends(__layout__ + "public")',
            'desc' => 'Khai báo layout cha. Hàm <code>render()</code> của trang sẽ trả về <em>view cha</em> thay vì cây element của chính nó — ViewManager nhìn kiểu trả về để rẽ nhánh. Layout lồng layout được, chuỗi phân giải đệ quy.',
          ),
          'block' => 
          array (
            'kind' => 'Layout',
            'sig' => '',
            'desc' => 'Trang <em>đăng ký</em> nội dung, layout <em>tạo chỗ trống</em>. BlockManager nối hai bên theo tên. Nhờ tách rời như vậy, nội dung block được dựng lười đúng vị trí outlet chứ không phải append mù vào cuối thẻ chứa.',
          ),
          'section' => 
          array (
            'kind' => 'Layout',
            'sig' => '',
            'desc' => 'Cơ chế section quen thuộc của Blade. Section có thể khai báo kiểu render dài hoặc có preloader riêng qua config sinh ra trong <code>__VIEW_CONFIG__</code>.',
          ),
          'import_dir' => 
          array (
            'kind' => 'Component',
            'sig' => '',
            'desc' => 'Nạp view khác vào phạm vi hiện tại và đăng ký nó vào registry component của file. Sau khi import, có thể dùng như thẻ tuỳ chỉnh trong template thay vì gọi <code>&#64;include</code> mỗi lần.',
            'note' => 'Thuộc tính không tiền tố là chuỗi tĩnh; thêm <code>:</code> trước tên để truyền biểu thức (<code>:value="count"</code>). Dạng <code>:</code> sinh ra đúng cùng một lời gọi như <code>&#64;include</code> với object props — kể cả stateKeys, nên prop vẫn được đẩy lại khi state đổi.',
          ),
          'import_view' => 
          array (
            'kind' => 'Trong script setup',
            'sig' => '&#64;importView(__base__ + \'components.card\' as Card)',
            'desc' => 'Bản dùng <strong>bên trong <code>&lt;script setup&gt;</code></strong> của <code>&#64;import</code>. Cùng kết quả: đăng ký component vào registry để dùng thẻ <code>&lt;Card /&gt;</code> trong template.',
            'note' => 'Đường dẫn nhận cả biến: khai <code>&#64;let(cardPath: string = __base__ + \'…\')</code> rồi <code>&#64;importView(cardPath as Card)</code>.',
          ),
          'import_include' => 
          array (
            'kind' => 'Include kèm props',
            'sig' => '&#64;importInclude(Card, [\'title\' =&gt; \'Xin chào\'])',
            'desc' => 'Chèn component đã <code>&#64;import</code> và truyền props cho nó. Thẻ <code>&lt;Card /&gt;</code> là dạng rút gọn không props; cần truyền dữ liệu động thì dùng dạng này hoặc <code>:prop="biểu_thức"</code> trên thẻ.',
            'note' => 'Attribute chuỗi trên thẻ component là <strong>tĩnh</strong>, không nội suy — <code>&lt;Card title="&#123;&#123; x &#125;&#125;"&gt;</code> không truyền giá trị của <code>x</code>.',
          ),
          'include' => 
          array (
            'kind' => 'Component',
            'sig' => '',
            'desc' => 'Tạo một view con thật: có ViewController riêng, state riêng, vòng đời riêng. Đây là khác biệt lớn với partial — view con sống độc lập, được start, pause, resume và destroy theo chính nó.',
            'note' => 'Props phải sống được qua SSR nên chỉ nhận giá trị tuần tự hoá được — không truyền được callback. Kênh từ con lên cha là bus sự kiện <code>App.Event</code>.',
          ),
          'children' => 
          array (
            'kind' => 'Slot',
            'sig' => '&#64;children',
            'desc' => 'Chỗ đặt nội dung mà bên gọi truyền vào giữa hai thẻ. Nội dung được render lười đúng tại vị trí khai báo và giữ nguyên context của bên gọi — biến trong đó vẫn là biến của view cha, không phải của component.',
          ),
          'exec' => 
          array (
            'kind' => 'Tiện ích',
            'sig' => '&#64;exec(biểu_thức)',
            'desc' => 'Chạy một biểu thức mà không in ra gì. Dùng để gán biến trung gian hoặc gọi hàm phụ ngay trong template.',
          ),
        ),
      ),
      'asset' => 
      array (
        'title' => 'Asset của trang',
        'lead1' => 'Quản lý stylesheet và script nạp thêm theo view.',
        'lead2' => 'Không bị nạp trùng: runtime nhớ thẻ nào đã nạp qua ID của nó. Dùng cho các trang cần thư viện lớn mà không muốn kéo cả bundle to (như Chart.js, Monaco editor, bản đồ).',
        'items' => 
        array (
          'asset' => 
          array (
            'kind' => 'Đường dẫn asset',
            'sig' => '&#64;asset(logo = \'images/logo.svg\')<br>&#64;assets({icon: \'images/icon.svg\', banner: \'images/b.png\'})',
            'desc' => 'Khai báo một biến trỏ tới file trong thư mục asset của context. Dùng như biến thường trong template: <code>&lt;img src="&#123;&#123; logo &#125;&#125;"&gt;</code>.',
            'note' => '<code>&#64;assets</code> là dạng nhiều biến của <code>&#64;asset</code>. Cả hai khai báo được bên trong <code>&lt;script setup&gt;</code>.',
          ),
          'add_css' => 
          array (
            'kind' => 'Asset',
            'sig' => '&#64;addCssLink($href, $attributes = [])',
            'desc' => 'Đăng ký một stylesheet. Thẻ được in trong <code>&lt;head&gt;</code>. Trùng thì chỉ ra một thẻ — khoá so trùng là <code>id</code> nếu bạn đưa vào, không thì chính <code>href</code>; nhờ vậy layout, trang và component cùng khai báo một file cũng chỉ tốn một <code>&lt;link&gt;</code>.',
            'note' => 'Đăng ký sau khi <code>&lt;head&gt;</code> đã render thì thẻ ra cuối <code>&lt;body&gt;</code> — vẫn hợp lệ và vẫn áp dụng, chỉ muộn hơn một nhịp. Đó là đường của chính layout, vì layout render sau trang con.',
          ),
          'add_script' => 
          array (
            'kind' => 'Asset',
            'sig' => '&#64;addScriptSrc($src, $attributes = [])',
            'desc' => 'Đăng ký một script ngoài. Thẻ được in ở cuối <code>&lt;body&gt;</code>, theo đúng thứ tự đăng ký, cùng cách so trùng như trên. Attribute cờ viết <code>true</code>.',
          ),
          'lifecycle' => 
          array (
            'kind' => 'SSR · hydrate · SPA',
            'sig' => '',
            'desc' => 'Thẻ do server in ra được runtime <strong>nhận nuôi</strong> (adopt) lúc hydrate chứ không chèn bản thứ hai. Sau đó nó đi theo vòng đời view, đếm tham chiếu:',
            'note' => '<code>&lt;script&gt;</code> thì <strong>giữ lại</strong>. Gỡ thẻ script không hoàn tác side effect của nó, còn chèn lại là chạy lần hai — nạp lại một thư viện là xoá sạch những gì đã đăng ký vào nó giữa hai lần.',
          ),
        ),
      ),
      'tien_ich' => 
      array (
        'title' => 'Quyền, form & tiện ích',
        'lead' => 'Kiểm tra quyền, CSRF và phương thức HTTP.',
        'items' => 
        array (
          'csrf_method' => 
          array (
            'kind' => 'Form',
            'sig' => '',
            'desc' => 'Chèn ô ẩn chứa token CSRF, và giả lập HTTP method cho form vốn chỉ gửi được GET với POST.',
          ),
          'auth_guest' => 
          array (
            'kind' => 'Quyền',
            'sig' => '',
            'desc' => 'Khối hiển thị theo trạng thái đăng nhập, xét ở phía server lúc render.',
          ),
          'can_cannot' => 
          array (
            'kind' => 'Quyền',
            'sig' => '&#64;can(\'quyền\', $model) … &#64;endcan',
            'desc' => 'Khối theo policy của Laravel. Cùng cách viết, cùng cách phân giải quyền.',
          ),
          'error' => 
          array (
            'kind' => 'Form',
            'sig' => '&#64;error(\'trường\') … &#64;enderror',
            'desc' => 'Hiện lỗi validation của một trường, với biến <code>$message</code> sẵn trong khối.',
          ),
          'has_section' => 
          array (
            'kind' => 'Layout',
            'sig' => '&#64;hasSection(\'tên\') … &#64;endhassection',
            'desc' => 'Kiểm tra một section đã được trang con định nghĩa chưa, để layout quyết định có dựng khung bao quanh hay không.',
          ),
          'verbatim' => 
          array (
            'kind' => 'Tiện ích',
            'sig' => '&#64;verbatim … &#64;endverbatim',
            'desc' => 'Xuất nguyên văn, không biên dịch gì bên trong. Cần khi bạn muốn in ra cú pháp của chính Saola hoặc của một template engine khác.',
          ),
        ),
      ),
      'magic' => 
      array (
        'title' => 'Biến ma thuật',
        'lead' => 'Có sẵn trong mọi view, do render context cấp. Dùng chúng thay vì viết cứng đường dẫn để view còn chuyển được giữa các context.',
        'items' => 
        array (
          'magic_list' => 
          array (
            'kind' => 'Toàn cục trong view',
            'sig' => '__DIR__ · __FILE__ · __layout__ · __component__ · __module__ · __context__',
            'table' => 
            array (
              'layout' => 'đường dẫn gốc tới thư mục layout của context hiện tại',
              'template' => 'đường dẫn gốc tới component dùng chung',
              'view_path' => 'đường dẫn dạng chấm của chính view này, ví dụ <code>web.modules.docs.index</code>',
              'view_id' => 'định danh instance, là tiền tố của mọi class và marker dùng để hydrate',
              'context' => 'context đang phục vụ request: web, admin, api hay mobile',
              'types' => 'đường dẫn gốc theo từng loại view',
              'system' => 'khối system data do render context truyền xuống',
            ),
          ),
        ),
      ),
    ),
    'items' => 
    array (
      'tag_if_name' => '#if <em>· viết thẳng trên thẻ</em>',
      'click_name' => '@click <em>và họ hàng</em>',
      'lifecycle_name' => 'Vòng đời',
      'magic_list_name' => 'Danh sách',
      'states_init_p' => 'Giá trị bạn viết ở đây là giá trị khởi tạo cho <em>cả</em> lần render server lẫn lần hydrate client.',
      'let_warn_note' => 'Nếu bạn muốn giá trị tự cập nhật theo state thì đừng dùng <code>@let</code> — viết thẳng biểu thức trong template hoặc dùng <code>@computed</code>, compiler sẽ tự động suy ra dependency graph.',
      'computed_warn_note' => '<strong>Hiện chỉ chạy phía client.</strong> Directive này không được emit ở đầu ra Blade nên biến bị undefined khi render server. Trang cần SSR thì viết thẳng biểu thức trong template.',
      'tag_if_sibling' => 'Chuỗi nhánh viết trên các thẻ <strong>sibling liền kề</strong>, chỉ được cách nhau bởi khoảng trắng:',
      'tag_if_switch' => '<code>#switch</code> là ngoại lệ duy nhất — nó bọc <strong>ruột</strong> thẻ, không bọc thẻ. Thẻ cha vẫn render bình thường, các con phải toàn là <code>#case</code>/<code>#default</code>. <code>@break</code> do compiler tự chèn:',
      'tag_if_loop' => 'Vòng lặp nhận kèm <code>#key</code>, thứ tự viết không quan trọng:',
      'tag_table' => 
      array (
        'col_tag' => 'Viết trên thẻ',
        'col_equiv' => 'Tương đương',
        'col_wraps' => 'Bọc gì',
        'entire_tag' => 'cả thẻ',
        'inner_tag' => '<strong>ruột</strong> thẻ',
        'child_tag' => 'cả thẻ con',
        'loop_companion' => 'bổ trợ cho vòng lặp',
      ),
      'tag_if_closed_set' => 'Tên sau <code>#</code> là <strong>tập đóng</strong> — gõ sai như <code>#fi="x"</code> cho lỗi biên dịch ngay, không âm thầm thành thuộc tính HTML. Dấu <code>#</code> ở chỗ khác vẫn bình thường: <code>style="color: #fff"</code> hay <code>href="#dau-trang"</code> không bị đụng tới.',
      'tag_if_single_rule' => 'Một thẻ chỉ mang <strong>một</strong> directive điều khiển (<code>#key</code> là ngoại lệ, nó đi kèm vòng lặp). <code>#if</code> và <code>#foreach</code> cùng thẻ cho lỗi biên dịch thay vì đoán thứ tự — muốn vừa lặp vừa lọc thì đưa <code>#if</code> xuống thẻ con, hoặc lọc mảng trước.',
      'tag_deep_link' => '📖 <strong>Xem tài liệu chuyên sâu:</strong> Cú pháp trên thẻ đã có trang tài liệu chi tiết riêng với đầy đủ quy tắc AST, 10 directive tập đóng, cơ chế switch/foreach và các bẫy cần tránh. Xem tại <a href=":url" style="font-weight: 600; text-decoration: underline;">Tài liệu Directive trên thẻ (#) →</a>',
      'foreach_slot_warn' => 'Slot chỉ được tái dùng khi khoá khớp <strong>và</strong> reference của item không đổi — vì output biên dịch đóng gói thẳng object item vào closure. Refetch từ server trả object mới sẽ dựng lại hàng đó. Muốn giữ state của view con qua mỗi lần đồng bộ thì lặp trên danh sách id ổn định rồi truyền xuống thay vì truyền cả object thay đổi.',
      'bind_nested_warn' => '<strong>Không dùng được trên state lồng nhau:</strong> <code>@bind(form.name)</code> đọc được giá trị ban đầu nhưng không ghi ngược và không nhận thay đổi, vì setter và subscription chỉ tồn tại ở tầng khoá gốc. Tách thành state phẳng như <code>userName</code>.',
      'show_hide_warn' => '<strong>Đang đụng directive cùng tên của Blade.</strong> Laravel hiểu <code>@show</code> là "kết thúc section rồi yield ngay", nên nó nuốt directive của Saola và làm hỏng section stack của cả trang. Tạm thời dùng <code>@class</code> với một class ẩn.',
      'click_event_p' => 'Biến <code>event</code> có sẵn trong biểu thức, truyền vào method thì nhận nguyên object sự kiện.',
      'modifier_warn' => 'Modifier hiện chỉ được emit đúng ở phía JavaScript; đầu ra Blade còn sinh thuộc tính thừa. Trang cần SSR sạch thì dùng <code>@submit(save(event))</code> rồi tự gọi <code>event.preventDefault()</code> trong method.',
      'import_alias_p' => 'Alias đặt bằng <code>as</code> còn dùng được ở chỗ khác cần đường dẫn view: <code>@extends</code> và <code>@include</code>. Nó là <em>điểm neo lúc biên dịch</em>, không phải biến — compiler thay alias bằng chính biểu thức đường dẫn trước khi sinh code, nên Blade và JS không thể trỏ hai nơi khác nhau.',
      'include_props_p' => 'Compiler đọc object props để suy ra view con phụ thuộc state nào của cha. Khi state đó đổi, runtime <em>đẩy props mới vào đúng instance đang sống</em> chứ không dựng lại view con — nên state nội bộ của nó, ví dụ một form đang mở dở, không bị thổi bay.',
      'asset_head_p1' => 'Trong <code>.sao</code> bạn <strong>không gọi hai directive này</strong> — cứ khai báo <code>&lt;link rel="stylesheet"&gt;</code> hoặc <code>&lt;script src&gt;</code> ở cuối file, ngoài <code>&lt;template&gt;</code>, compiler tự dịch sang chúng cho nhánh Blade và sang <code>styles</code>/<code>scripts</code> cho nhánh JavaScript. Chúng là API cho Blade viết tay: layout của bạn, partial hệ thống, hay gói mở rộng.',
      'asset_head_p2' => 'Điểm mấu chốt: hai directive này <em>đăng ký</em> chứ không in thẻ tại chỗ. In tại chỗ là cách cũ và nó hỏng thật — với trang <code>@extends</code>, phần nằm ngoài block được in TRƯỚC khi layout in <code>&lt;!DOCTYPE html&gt;</code>, mà doctype đứng sau nội dung thì trình duyệt bỏ luôn, cả trang rơi vào quirks mode.',
      'asset_prefix_p' => 'Giá trị được giải cùng một tiền tố ở cả hai phía — Blade gọi <code>asset()</code>, JavaScript gọi <code>App.Helper.asset()</code> — nên đường dẫn không bao giờ lệch giữa SSR và CSR. Viết tay chuỗi đường dẫn thì mất bảo chứng đó.',
      'asset_teardown_p' => 'Nên rời trang là CSS của trang đó biến khỏi <code>&lt;head&gt;</code>: hai trang dùng chung selector với CSS khác nhau không đè lên nhau. CSS mà nhiều view cùng khai báo chỉ đi khi view cuối rời đi.',
      'key_primitive_p' => 'Khoá còn giúp phân biệt các item trùng nhau trong danh sách nguyên thuỷ, ví dụ <code>[\'a\', \'b\', \'a\']</code>.',
      'class_gt_lt_warn' => 'Tránh dấu <code>&gt;</code> hoặc <code>&lt;</code> trong biểu thức: bộ phân tích thẻ ở đầu ra Blade đóng thẻ sớm tại đó. Viết <code>count !== 0</code> thay cho <code>count &gt; 0</code>.',
      'style_obj_warn' => '<strong>Dạng object của modern syntax hiện chưa ra đúng ở đầu ra JavaScript</strong> — nó rã thành các thuộc tính tĩnh rời rạc nên binding không chạy sau hydrate. Tạm thời dùng <code>@class</code> với vài class dựng sẵn.',
    ),
  ),
  'permission' => 
  array (
    'meta' => 
    array (
      'title' => 'Phân quyền (saola/permission) | Tài liệu Saola',
      'description' => 'Phân quyền RBAC tùy chọn cho Saola: Permission enum, ma trận route, sync DB, cache đa worker, #permission và canRoute().',
      'keywords' => 'saola, permission, rbac, authorization, laravel, canRoute, #permission',
    ),
    'hero' => 
    array (
      'kicker' => 'BẢO MẬT & RBAC',
      'title' => 'Phân quyền (saola/permission)',
      'desc' => 'Phân quyền backend tùy chọn cho Saola: kết hợp <code>Permission</code> enum trong <code>saola/core</code> với quản lý vai trò (Role), ma trận route, cache và <code>#permission</code> / <code>canRoute()</code>.',
    ),
    's1_kicker' => '01 / ENUM',
    's1_sub' => 'Bộ thao tác dùng chung',
    's1_title' => 'Tám thao tác chuẩn trong Permission enum',
    's1_desc' => 'Thay vì gõ chuỗi rời rạc dễ sai chính tả, toàn bộ hệ thống dùng chung <code>Saola\\Core\\Routing\\Permission</code> enum. Các khai báo bằng chuỗi như <code>permission(\'users.read\')</code> đều bị từ chối.',
    's1_note' => '<code>Permission::EXTRA</code> dùng cho các action đặc biệt trong cùng module (như export, gửi lại lời mời) — không thay cho quyền CRUD và không mở sang module khác.',
    's2_kicker' => '02 / ROUTING & MATRIX',
    's2_sub' => 'Khai báo trên cây module',
    's2_title' => 'Ma trận quyền theo context và module',
    's2_desc' => 'Gắn <code>->permission(...)</code> ở context, module hoặc action, kết hợp middleware <code>saola.permission.route</code>. Có thể bổ sung ô ngoài cây bằng <code>System::addPermission()</code>.',
    'rule_scope' => 'Mỗi ô quyền được định danh bởi bộ ba <strong>context + đường dẫn module + thao tác</strong>; cấp quyền ở module cha không tự mở sang submodule.',
    'rule_access' => '<code>ACCESS</code> ở context/module cha là điều kiện vào các route con, nhưng không tự cấp READ/CREATE/UPDATE.',
    'rule_registry' => '<code>PermissionRegistry::catalog()</code> và <code>matrix()</code> dựng sẵn danh sách ô quyền để Admin UI hiển thị ma trận.',
    's3_kicker' => '03 / CÀI ĐẶT & API',
    's3_sub' => 'Migration, Sync và HasRoles',
    's3_title' => 'Đồng bộ ma trận vào DB và gán vai trò',
    's3_desc' => 'Publish config (chọn <code>subject_key_type</code> phù hợp khóa User), chạy migration, đồng bộ ô quyền bằng <code>saola:permission:sync</code> và gắn trait <code>HasRoles</code> vào model <code>User</code>.',
    's4_kicker' => '04 / GIAO DIỆN & GATE',
    's4_sub' => 'SSR + CSR đồng bộ',
    's4_title' => 'Ẩn giao diện với #permission, canRoute() và Middleware',
    's4_desc' => 'Dùng <code>#permission="\'tên.route\'"</code> hoặc <code>canRoute(\'tên.route\')</code> trên cả Blade SSR lẫn JS CSR (whitelist qua <code>App.shared(\'permission\')</code>). Với route ngoài System, dùng <code>RequirePermission::using()</code> hoặc <code>Gate::authorize(\'saola.permission\', ...)</code>.',
    'next_label' => 'Đọc tiếp',
    'next_title' => 'Mô đun User & Phân quyền →',
  ),
  'common' => 
  array (
    'empty_toc' => 'Chưa có mục lục',
  ),
);
