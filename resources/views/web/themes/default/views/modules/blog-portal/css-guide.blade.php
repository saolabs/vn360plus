@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $guideHtml =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Hướng dẫn thiết kế blog — ' . $__site['general']['website_name'])
    @section('meta:description', 'Cấu trúc trang blog, bộ chọn, thuộc tính được phép và ví dụ; tải tệp .md để nhờ AI viết CSS.')
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-111'])>Hướng dẫn thiết kế blog</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                <p @class([$__VIEW_ID__ . '-scontent-121', 'y360-guide-actions'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1211', 'y360-btn']) @attr(['href' => '/huong-dan-css/tai-ve', 'download' => 'huong-dan-css-blog.md'])>Tải tệp .md</a>
                    <button @class([$__VIEW_ID__ . '-scontent-1212', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'button', 'data-copy' => '#y360-guide'])>Sao chép toàn bộ</button>
                    <a @class([$__VIEW_ID__ . '-scontent-1213', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a>
                </p>
                <!-- Nội dung render từ resources/docs/huong-dan-css.md (HTML thô bị loại). -->
                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-prose', 'y360-guide']) @attr(['id' => 'y360-guide'])>@startMarker('output', 'scontent-122o1'){!! $guideHtml !!}@endMarker('output', 'scontent-122o1')</div>
            </div>
        </section>
    @endblock
