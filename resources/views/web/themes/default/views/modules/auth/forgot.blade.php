@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Quên mật khẩu — ' . $__site['general']['website_name'])
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box']) @attr(['style' => 'max-width:460px;margin:16px auto;'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-111'])>Quên mật khẩu</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-12r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-12r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-12r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-12r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-12r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-12r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-12r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-12r1')
                <p @class([$__VIEW_ID__ . '-scontent-121'])>Nhập email bạn đã đăng ký, chúng tôi gửi liên kết để đặt mật khẩu mới.</p>
                <form @class([$__VIEW_ID__ . '-scontent-122']) @attr(['method' => 'post', 'action' => '/quen-mat-khau'])>
                    <input @class([$__VIEW_ID__ . '-scontent-1221']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <div @class([$__VIEW_ID__ . '-scontent-1222', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12221']) @attr(['for' => 'forgot-email'])>Email</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12222', 'y360-input']) @attr(['id' => 'forgot-email', 'type' => 'email', 'name' => 'email', 'required' => true, 'autocomplete' => 'email'])>
                    </div>
                    <button @class([$__VIEW_ID__ . '-scontent-1223', 'y360-btn']) @attr(['type' => 'submit'])>Gửi liên kết</button>
                    <a @class([$__VIEW_ID__ . '-scontent-1224']) @attr(['href' => '/dang-nhap', 'style' => 'margin-left:10px;'])>Quay lại đăng nhập</a>
                </form>
            </div>
        </section>
    @endblock
