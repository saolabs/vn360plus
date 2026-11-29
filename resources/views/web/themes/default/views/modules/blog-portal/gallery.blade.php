@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $hasBlog =  false, $themes =  [], $draftCss =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Kho giao diện blog — ' . $__site['general']['website_name'])
    @section('meta:description', 'Mẫu giao diện cho blog: xem trước, sao chép CSS và thử ngay trên blog của bạn.')
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-111'])>Kho giao diện blog</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                <p @class([$__VIEW_ID__ . '-scontent-121'])>Xem trước mẫu trên blog thật, sao chép CSS rồi dán vào <a @class([$__VIEW_ID__ . '-scontent-1211']) @attr(['href' => '/cai-dat-blog#tab-css'])>Thiết kế → Custom CSS</a>. Muốn tự viết CSS hoặc nhờ AI: đọc <a @class([$__VIEW_ID__ . '-scontent-1212']) @attr(['href' => '/huong-dan-css'])>Hướng dẫn thiết kế blog</a>.</p>
            </div>
        </section>

        <div @class([$__VIEW_ID__ . '-scontent-2', 'y360-gallery'])>
            @startMarker('reactive', 'scontent-2l1', ['stateKey' => ['themes'], 'type' => 'foreach'])
            @foreach($themes as $t)
<article @class([$__VIEW_ID__ . "-scontent-2l11-{$t['slug']}", 'y360-box', 'y360-theme-card'])>
                <div @class([$__VIEW_ID__ . "-scontent-2l111-{$t['slug']}", 'y360-theme-mock']) @attr(['style' => 'background-color:'.($t['bg']).';', 'aria-hidden' => 'true'])>
                    <img @class([$__VIEW_ID__ . "-scontent-2l1111-{$t['slug']}", 'y360-theme-mock-head']) @attr(['src' => '/static/saola/decor/bia-'.($t['slug']).'.svg', 'alt' => '', 'loading' => 'lazy'])>
                    <span @class([$__VIEW_ID__ . "-scontent-2l1112-{$t['slug']}", 'y360-theme-mock-side'])><i @class([$__VIEW_ID__ . "-scontent-2l11121-{$t['slug']}"]) @attr(['style' => 'background-color:'.($t['bar']).';'])></i></span>
                    <span @class([$__VIEW_ID__ . "-scontent-2l1113-{$t['slug']}", 'y360-theme-mock-main'])><i @class([$__VIEW_ID__ . "-scontent-2l11131-{$t['slug']}"]) @attr(['style' => 'background-color:'.($t['bar']).';'])></i><b @class([$__VIEW_ID__ . "-scontent-2l11132-{$t['slug']}"]) @attr(['style' => 'background-color:'.($t['link']).';'])></b><b @class([$__VIEW_ID__ . "-scontent-2l11133-{$t['slug']}"])></b><b @class([$__VIEW_ID__ . "-scontent-2l11134-{$t['slug']}"])></b></span>
                    <span @class([$__VIEW_ID__ . "-scontent-2l1114-{$t['slug']}", 'y360-theme-mock-side'])><i @class([$__VIEW_ID__ . "-scontent-2l11141-{$t['slug']}"]) @attr(['style' => 'background-color:'.($t['bar']).';'])></i></span>
                </div>
                <div @class([$__VIEW_ID__ . "-scontent-2l112-{$t['slug']}", 'y360-box-body'])>
                    <h2 @class([$__VIEW_ID__ . "-scontent-2l1121-{$t['slug']}"])>@startMarker('output', "scontent-2l1121o1-{$t['slug']}"){{ $t['name'] }}@endMarker('output', "scontent-2l1121o1-{$t['slug']}")</h2>
                    <p @class([$__VIEW_ID__ . "-scontent-2l1122-{$t['slug']}"])>@startMarker('output', "scontent-2l1122o1-{$t['slug']}"){{ $t['desc'] }}@endMarker('output', "scontent-2l1122o1-{$t['slug']}")</p>
                    <div @class([$__VIEW_ID__ . "-scontent-2l1123-{$t['slug']}", 'y360-theme-actions'])>
                        @startMarker('reactive', "scontent-2l1123r1-{$t['slug']}", ['stateKey' => [], 'type' => 'if'])
                        @if($t['mine_url'] !== '')
<a @class([$__VIEW_ID__ . "-scontent-2l1123r1k11-{$t['slug']}", 'y360-btn']) @attr(['href' => $t['mine_url']])>Thử trên blog của tôi</a>
@endif
@endMarker('reactive', "scontent-2l1123r1-{$t['slug']}")
                        @startMarker('reactive', "scontent-2l1123r2-{$t['slug']}", ['stateKey' => [], 'type' => 'if'])
                        @if($t['sample_url'] !== '')
<a @class([$__VIEW_ID__ . "-scontent-2l1123r2k11-{$t['slug']}", 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $t['sample_url']])>Xem trước</a>
@endif
@endMarker('reactive', "scontent-2l1123r2-{$t['slug']}")
                        <button @class([$__VIEW_ID__ . "-scontent-2l11231-{$t['slug']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'button', 'data-copy' => '#css-'.($t['slug'])])>Sao chép CSS</button>
                    </div>
                    <details @class([$__VIEW_ID__ . "-scontent-2l1124-{$t['slug']}"])>
                        <summary @class([$__VIEW_ID__ . "-scontent-2l11241-{$t['slug']}"])>Xem mã CSS</summary>
                        <textarea @class([$__VIEW_ID__ . "-scontent-2l11242-{$t['slug']}", 'y360-textarea', 'y360-code']) @attr(['id' => 'css-'.($t['slug']), 'rows' => '10', 'readonly' => true, 'aria-label' => 'CSS của mẫu '.($t['name'])])>{{ $t['css'] }}</textarea>
                    </details>
                </div>
            </article>
@endforeach
@endMarker('reactive', 'scontent-2l1')
        </div>

        <section @class([$__VIEW_ID__ . '-scontent-3', 'y360-box']) @attr(['id' => 'thu-css'])>
            <div @class([$__VIEW_ID__ . '-scontent-31', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-311'])>Xem thử CSS của bạn</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-32', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-32r1', ['stateKey' => ['hasBlog'], 'type' => 'if'])
                @if(!$hasBlog)
<p @class([$__VIEW_ID__ . '-scontent-32r1k11'])><a @class([$__VIEW_ID__ . '-scontent-32r1k111']) @attr(['href' => '/dang-nhap'])>Đăng nhập</a> để thử CSS trên blog của bạn.</p>
@endif
@endMarker('reactive', 'scontent-32r1')
                @startMarker('reactive', 'scontent-32r2', ['stateKey' => ['hasBlog'], 'type' => 'if'])
                @if($hasBlog)
<form @class([$__VIEW_ID__ . '-scontent-32r2k11']) @attr(['method' => 'post', 'action' => '/kho-giao-dien/xem-thu'])>
                    <input @class([$__VIEW_ID__ . '-scontent-32r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <p @class([$__VIEW_ID__ . '-scontent-32r2k112'])>Dán CSS tự viết hoặc do AI viết. Bạn thấy kết quả trên blog của mình, chưa lưu gì.</p>
                    <textarea @class([$__VIEW_ID__ . '-scontent-32r2k113', 'y360-textarea', 'y360-code']) @attr(['name' => 'css', 'rows' => '10', 'maxlength' => '32768', 'required' => true, 'aria-label' => 'CSS muốn xem thử'])>{{ $draftCss }}</textarea>
                    <p @class([$__VIEW_ID__ . '-scontent-32r2k114'])><button @class([$__VIEW_ID__ . '-scontent-32r2k1141', 'y360-btn']) @attr(['type' => 'submit'])>Xem thử trên blog của tôi</button></p>
                </form>
@endif
@endMarker('reactive', 'scontent-32r2')
            </div>
        </section>
    @endblock
