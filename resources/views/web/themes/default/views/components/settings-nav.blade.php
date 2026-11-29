@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($username =  '', $home =  '', $current =  '')
@wrapper
<!-- Cột trái trang thiết lập như bản gốc: khung "cơ bản" xanh ngọc, khung "nâng cao" xám. -->
    <nav @class([$__VIEW_ID__ . '-e1', 'y360-setnav']) @attr(['aria-label' => 'Thiết lập'])>
        <div @class([$__VIEW_ID__ . '-e11'])>
            <strong @class([$__VIEW_ID__ . '-e111'])>Thiết lập cơ bản</strong>
            <a @class([$__VIEW_ID__ . '-e112']) @attr(['href' => '/cai-dat', 'aria-current'=> $current === 'profile' ? 'page' : 'false'])>Thông tin riêng</a>
            <a @class([$__VIEW_ID__ . '-e113']) @attr(['href' => '/cai-dat#doi-mat-khau'])>Đổi mật khẩu</a>
            <a @class([$__VIEW_ID__ . '-e114']) @attr(['href' => '/cai-dat-blog', 'aria-current'=> $current === 'blog' ? 'page' : 'false'])>Thiết lập blog</a>
            <a @class([$__VIEW_ID__ . '-e115']) @attr(['href' => '/'.($username)])>Tạo blast</a>
        </div>
        <div @class([$__VIEW_ID__ . '-e12'])>
            <strong @class([$__VIEW_ID__ . '-e121'])>Nâng cao</strong>
            <a @class([$__VIEW_ID__ . '-e122']) @attr(['href' => '/'.($home).'?edit_layout=1'])>Bố trí trang</a>
            <a @class([$__VIEW_ID__ . '-e123']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a>
            <a @class([$__VIEW_ID__ . '-e124']) @attr(['href' => '/'.($username).'/blog'])>Bài viết của tôi</a>
            <a @class([$__VIEW_ID__ . '-e125']) @attr(['href' => '/cai-dat-blog/quan-ly-album', 'aria-current'=> $current === 'albums' ? 'page' : 'false'])>Quản lý album</a>
            <a @class([$__VIEW_ID__ . '-e126']) @attr(['href' => '/ban-be'])>Sổ bạn bè, sổ đen</a>
        </div>
    </nav>
@endWrapper
