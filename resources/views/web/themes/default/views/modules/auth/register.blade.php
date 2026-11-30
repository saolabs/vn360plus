@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $oldName =  '', $oldUsername =  '', $oldEmail =  '', $googleLogin =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.auth.register_title') . ' — ' . $__site['general']['website_name'])
    @section('meta:description', 'Đăng ký miễn phí để có blog cá nhân của riêng bạn.')
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-community', 'y360-welcome'])>
            <div @class([$__VIEW_ID__ . '-scontent-11'])>
                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box', 'y360-auth'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])>
                        <span @class([$__VIEW_ID__ . '-scontent-11111'])>{{ trans('y360.auth.submit_register') }}</span>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1112r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                        @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-1112r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                            @startMarker('reactive', 'scontent-1112r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                            @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-1112r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-1112r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-1112r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-1112r1k11l1')
                        </div>
@endif
@endMarker('reactive', 'scontent-1112r1')
                        <form @class([$__VIEW_ID__ . '-scontent-11121']) @attr(['method' => 'post', 'action' => '/dang-ky'])>
                            <input @class([$__VIEW_ID__ . '-scontent-111211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-111212', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112121']) @attr(['for' => 'reg-name'])>{{ trans('y360.auth.name') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112122', 'y360-input']) @attr(['id' => 'reg-name', 'name' => 'name', 'type' => 'text', 'value' => $oldName, 'required' => true, 'maxlength' => '255', 'autocomplete' => 'name'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111213', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112131']) @attr(['for' => 'reg-username'])>{{ trans('y360.auth.username') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112132', 'y360-input']) @attr(['id' => 'reg-username', 'name' => 'username', 'type' => 'text', 'value' => $oldUsername, 'required' => true, 'minlength' => '3', 'maxlength' => '30', 'autocomplete' => 'username'])>
                                <small @class([$__VIEW_ID__ . '-scontent-1112133']) @attr(['style' => 'color:var(--y360-muted);'])>{{ trans('y360.auth.username_hint') }}</small>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111214', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112141']) @attr(['for' => 'reg-email'])>{{ trans('y360.auth.email') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112142', 'y360-input']) @attr(['id' => 'reg-email', 'name' => 'email', 'type' => 'email', 'value' => $oldEmail, 'required' => true, 'maxlength' => '255', 'autocomplete' => 'email'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111215', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112151']) @attr(['for' => 'reg-password'])>{{ trans('y360.auth.password') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112152', 'y360-input']) @attr(['id' => 'reg-password', 'name' => 'password', 'type' => 'password', 'required' => true, 'minlength' => '8', 'maxlength' => '255', 'autocomplete' => 'new-password'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111216', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112161']) @attr(['for' => 'reg-password-confirm'])>{{ trans('y360.auth.password_confirmation') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112162', 'y360-input']) @attr(['id' => 'reg-password-confirm', 'name' => 'password_confirmation', 'type' => 'password', 'required' => true, 'minlength' => '8', 'maxlength' => '255', 'autocomplete' => 'new-password'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111217', 'y360-auth-actions'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1112171', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.auth.submit_register') }}</button>
                                <span @class([$__VIEW_ID__ . '-scontent-1112172'])>{{ trans('y360.auth.has_account') }} <a @class([$__VIEW_ID__ . '-scontent-11121721']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.nav.login') }}</a></span>
                            </div>
                        </form>
                        @startMarker('reactive', 'scontent-1112r2', ['stateKey' => ['googleLogin'], 'type' => 'if'])
                        @if($googleLogin)
<div @class([$__VIEW_ID__ . '-scontent-1112r2k11'])>
                            <div @class([$__VIEW_ID__ . '-scontent-1112r2k111', 'y360-or'])>hoặc</div>
                            @startMarker('component', 'scontent-1112r2k11c1')
                            @include($__base__ . 'components.google-button', ['label'=> 'Đăng ký bằng Google'])
                            @endMarker('component', 'scontent-1112r2k11c1')
                        </div>
@endif
@endMarker('reactive', 'scontent-1112r2')
                        <p @class([$__VIEW_ID__ . '-scontent-11122', 'y360-agree'])>Khi tạo tài khoản, bạn đồng ý với <a @class([$__VIEW_ID__ . '-scontent-111221']) @attr(['href' => '/dieu-khoan'])>Điều khoản dịch vụ</a> và <a @class([$__VIEW_ID__ . '-scontent-111222']) @attr(['href' => '/chinh-sach-bao-mat'])>Chính sách bảo mật</a>.</p>
                    </div>
                </section>
            </div>
            <aside @class([$__VIEW_ID__ . '-scontent-12'])>
                @startMarker('component', 'scontent-12c1')
                @include($__base__ . 'components.auth-aside', ['showLogin'=> true])
                @endMarker('component', 'scontent-12c1')
            </aside>
        </div>
    @endblock
