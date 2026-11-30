@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Giới thiệu — ' . $__site['general']['website_name'])
    @section('meta:description', 'VN 360plus là nơi viết blog cá nhân và kết bạn, gợi lại thời Yahoo! 360plus.')
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-downloads'])>
            <section @class([$__VIEW_ID__ . '-scontent-11', 'y360-box', 'y360-legal'])>
                <div @class([$__VIEW_ID__ . '-scontent-111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-1111'])>Giới thiệu VN 360plus</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-112', 'y360-box-body'])>
                    <p @class([$__VIEW_ID__ . '-scontent-1121'])>VN 360plus (vn360plus.com) là nơi viết blog cá nhân và kết bạn, do <a @class([$__VIEW_ID__ . '-scontent-11211']) @attr(['href' => 'https://saolabs.org', 'target' => '_blank', 'rel' => 'noopener'])>SaoLabs</a> phát triển. Trang được làm để gợi lại thời Yahoo! 360° và 360plus: mỗi người một góc riêng, trang trí theo ý mình, ghé thăm nhau và để lại vài dòng lưu bút.</p>
                    @startMarker('reactive', 'scontent-112r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                    @if(count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-112r1k11'])><a @class([$__VIEW_ID__ . '-scontent-112r1k111', 'y360-btn']) @attr(['href' => '/dang-ky'])>Tạo blog của bạn</a></p>
                    @else
<p @class([$__VIEW_ID__ . '-scontent-112r1k21'])><a @class([$__VIEW_ID__ . '-scontent-112r1k211', 'y360-btn']) @attr(['href' => '/'.($authUser['username'])])>Vào blog của bạn</a></p>
@endif
@endMarker('reactive', 'scontent-112r1')
                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-scontent-12', 'y360-box', 'y360-legal'])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-1211'])>Có gì ở VN 360plus</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-box-body'])>
                    <h2 @class([$__VIEW_ID__ . '-scontent-1221'])>Blog của riêng bạn</h2>
                    <ul @class([$__VIEW_ID__ . '-scontent-1222'])>
                        <li @class([$__VIEW_ID__ . '-scontent-12221'])>Viết bài kèm ảnh, phân thư mục và thẻ, chọn ai được xem.</li>
                        <li @class([$__VIEW_ID__ . '-scontent-12222'])><a @class([$__VIEW_ID__ . '-scontent-122221']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a> có sẵn nhiều theme; muốn tự làm thì xem <a @class([$__VIEW_ID__ . '-scontent-122222']) @attr(['href' => '/huong-dan-css'])>hướng dẫn CSS</a>.</li>
                        <li @class([$__VIEW_ID__ . '-scontent-12223'])>Sắp xếp trang theo bố cục 2 hoặc 3 cột, thêm module tự thiết kế.</li>
                        <li @class([$__VIEW_ID__ . '-scontent-12224'])>Album ảnh, nhạc nền và xuất toàn bộ blog để tự giữ bản sao.</li>
                    </ul>
                    <h2 @class([$__VIEW_ID__ . '-scontent-1223'])>Bạn bè và cộng đồng</h2>
                    <ul @class([$__VIEW_ID__ . '-scontent-1224'])>
                        <li @class([$__VIEW_ID__ . '-scontent-12241'])>Câu blast bày tỏ tâm trạng, sổ lưu bút, lời giới thiệu và blog ưa thích.</li>
                        <li @class([$__VIEW_ID__ . '-scontent-12242'])>Kết bạn, nhắn tin, xem khách mới ghé blog.</li>
                        <li @class([$__VIEW_ID__ . '-scontent-12243'])><a @class([$__VIEW_ID__ . '-scontent-122431']) @attr(['href' => '/cong-dong'])>Mạng lưới blog</a>, <a @class([$__VIEW_ID__ . '-scontent-122432']) @attr(['href' => '/nhom'])>nhóm sở thích</a> và <a @class([$__VIEW_ID__ . '-scontent-122433']) @attr(['href' => '/danh-gia'])>đánh giá</a>.</li>
                    </ul>
                    <h2 @class([$__VIEW_ID__ . '-scontent-1225'])>Phần mềm đi cùng</h2>
                    <p @class([$__VIEW_ID__ . '-scontent-1226'])>Buzz! Messenger và Retro Browser đem cửa sổ chat và trình duyệt thời ấy trở lại máy tính: xem <a @class([$__VIEW_ID__ . '-scontent-12261']) @attr(['href' => '/tai-ve'])>trang Tải về</a>.</p>
                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-scontent-13', 'y360-box', 'y360-legal'])>
                <div @class([$__VIEW_ID__ . '-scontent-131', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-1311'])>Thông tin thêm</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-132', 'y360-box-body'])>
                    <p @class([$__VIEW_ID__ . '-scontent-1321'])>VN 360plus không thuộc, không liên kết và không được Yahoo bảo trợ. Tên và nhãn hiệu Yahoo! thuộc về chủ sở hữu của chúng.</p>
                    <p @class([$__VIEW_ID__ . '-scontent-1322'])>Xem <a @class([$__VIEW_ID__ . '-scontent-13221']) @attr(['href' => '/dieu-khoan'])>Điều khoản dịch vụ</a> và <a @class([$__VIEW_ID__ . '-scontent-13222']) @attr(['href' => '/chinh-sach-bao-mat'])>Chính sách bảo mật</a>.</p>
                    @startMarker('reactive', 'scontent-132r1', ['stateKey' => [], 'type' => 'if'])
                    @if($__site->contact->support_email !== '')
<p @class([$__VIEW_ID__ . '-scontent-132r1k11'])>Email hỗ trợ: <a @class([$__VIEW_ID__ . '-scontent-132r1k111']) @attr(['href' => 'mailto:'.($__site->contact->support_email)])>{{ $__site->contact->support_email }}</a></p>
                    @elseif($__site->contact->contact_email !== '')
<p @class([$__VIEW_ID__ . '-scontent-132r1k21'])>Email: <a @class([$__VIEW_ID__ . '-scontent-132r1k211']) @attr(['href' => 'mailto:'.($__site->contact->contact_email)])>{{ $__site->contact->contact_email }}</a></p>
@endif
@endMarker('reactive', 'scontent-132r1')
                </div>
            </section>
        </div>
    @endblock
