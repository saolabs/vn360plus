@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($showLogin =  false)
@wrapper
<!-- Cột phụ của đăng nhập/đăng ký: cùng ô chào với trang chủ. -->
    <section @class([$__VIEW_ID__ . '-e1', 'y360-box'])>
        <div @class([$__VIEW_ID__ . '-e11', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-e111'])>Hãy cùng blog thật vui!</span></div>
        <div @class([$__VIEW_ID__ . '-e12', 'y360-box-body', 'y360-hero-join'])>
            <img @class([$__VIEW_ID__ . '-e121']) @attr(['src' => '/static/saola/decor/classic/joinus.jpg', 'alt' => '', 'width' => '96', 'height' => '96'])>
            <span @class([$__VIEW_ID__ . '-e122'])>Nhiều tính năng tùy chỉnh hấp dẫn<br @class([$__VIEW_ID__ . '-e1221'])>Kết nối với nhiều bạn bè hơn<br @class([$__VIEW_ID__ . '-e1222'])>Thêm nhiều module thú vị vào trang</span>
            @startMarker('reactive', 'e12r1', ['stateKey' => ['showLogin'], 'type' => 'if'])
            @if($showLogin)
<a @class([$__VIEW_ID__ . '-e12r1k11', 'y360-btn']) @attr(['href' => '/dang-nhap'])>Đăng nhập</a>
            @else
<a @class([$__VIEW_ID__ . '-e12r1k21', 'y360-btn']) @attr(['href' => '/dang-ky'])>Đăng ký!</a>
@endif
@endMarker('reactive', 'e12r1')
        </div>
    </section>
@endWrapper
