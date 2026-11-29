@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $oldLogin =  '', $googleLogin =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.auth.login_title') . ' — ' . $__site['general']['website_name'])
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box']) @attr(['style' => 'max-width:460px;margin:16px auto;'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-111'])>{{ trans('y360.auth.submit_login') }}</span>
            </div>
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
                <form @class([$__VIEW_ID__ . '-scontent-121']) @attr(['method' => 'post', 'action' => '/dang-nhap'])>
                    <input @class([$__VIEW_ID__ . '-scontent-1211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <div @class([$__VIEW_ID__ . '-scontent-1212', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12121']) @attr(['for' => 'login-field'])>{{ trans('y360.auth.login_label') }}</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12122', 'y360-input']) @attr(['id' => 'login-field', 'name' => 'login', 'type' => 'text', 'value' => $oldLogin, 'required' => true, 'autocomplete' => 'username'])>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1213', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12131']) @attr(['for' => 'password-field'])>{{ trans('y360.auth.password') }}</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12132', 'y360-input']) @attr(['id' => 'password-field', 'name' => 'password', 'type' => 'password', 'required' => true, 'autocomplete' => 'current-password'])>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1214', 'y360-field', 'y360-remember'])>
                        <input @class([$__VIEW_ID__ . '-scontent-12141']) @attr(['id' => 'remember-field', 'type' => 'checkbox', 'name' => 'remember', 'value' => '1'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12142']) @attr(['for' => 'remember-field'])>{{ trans('y360.auth.remember') }}</label>
                        <a @class([$__VIEW_ID__ . '-scontent-12143']) @attr(['href' => '/quen-mat-khau'])>Quên mật khẩu?</a>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1215']) @attr(['style' => 'display:flex;align-items:center;justify-content:space-between;gap:12px;'])>
                        <button @class([$__VIEW_ID__ . '-scontent-12151', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.auth.submit_login') }}</button>
                        <span @class([$__VIEW_ID__ . '-scontent-12152'])>{{ trans('y360.auth.no_account') }} <a @class([$__VIEW_ID__ . '-scontent-121521']) @attr(['href' => '/dang-ky'])>{{ trans('y360.nav.register') }}</a></span>
                    </div>
                </form>
                @startMarker('reactive', 'scontent-12r2', ['stateKey' => ['googleLogin'], 'type' => 'if'])
                @if($googleLogin)
<div @class([$__VIEW_ID__ . '-scontent-12r2k11'])>
                    <div @class([$__VIEW_ID__ . '-scontent-12r2k111', 'y360-or'])>hoặc</div>
                    @startMarker('component', 'scontent-12r2k11c1')
                    @include($__base__ . 'components.google-button', ['label'=> 'Đăng nhập bằng Google'])
                    @endMarker('component', 'scontent-12r2k11c1')
                    <p @class([$__VIEW_ID__ . '-scontent-12r2k112', 'y360-agree'])>Khi tiếp tục bằng Google, bạn đồng ý với <a @class([$__VIEW_ID__ . '-scontent-12r2k1121']) @attr(['href' => '/dieu-khoan'])>Điều khoản dịch vụ</a> và <a @class([$__VIEW_ID__ . '-scontent-12r2k1122']) @attr(['href' => '/chinh-sach-bao-mat'])>Chính sách bảo mật</a>.</p>
                </div>
@endif
@endMarker('reactive', 'scontent-12r2')
            </div>
        </section>
    @endblock
