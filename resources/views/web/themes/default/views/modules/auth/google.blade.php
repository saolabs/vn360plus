@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $oldName =  '', $oldUsername =  '', $googleEmail =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Hoàn tất đăng ký — ' . $__site['general']['website_name'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-community', 'y360-welcome'])>
            <div @class([$__VIEW_ID__ . '-scontent-11'])>
                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box', 'y360-auth'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])>
                        <span @class([$__VIEW_ID__ . '-scontent-11111'])>Hoàn tất đăng ký</span>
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
                        <p @class([$__VIEW_ID__ . '-scontent-11121'])>Google đã xác minh <strong @class([$__VIEW_ID__ . '-scontent-111211'])>@startMarker('output', 'scontent-111211o1'){{ $googleEmail }}@endMarker('output', 'scontent-111211o1')</strong>. Đặt tên, tên đăng nhập và mật khẩu để tạo blog.</p>
                        <form @class([$__VIEW_ID__ . '-scontent-11122']) @attr(['method' => 'post', 'action' => '/dang-ky-google'])>
                            <input @class([$__VIEW_ID__ . '-scontent-111221']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-111222', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112221']) @attr(['for' => 'reg-name'])>{{ trans('y360.auth.name') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112222', 'y360-input']) @attr(['id' => 'reg-name', 'name' => 'name', 'type' => 'text', 'value' => $oldName, 'required' => true, 'maxlength' => '255', 'autocomplete' => 'name'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111223', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112231']) @attr(['for' => 'reg-username'])>{{ trans('y360.auth.username') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112232', 'y360-input']) @attr(['id' => 'reg-username', 'name' => 'username', 'type' => 'text', 'value' => $oldUsername, 'required' => true, 'minlength' => '3', 'maxlength' => '30', 'autocomplete' => 'username'])>
                                <small @class([$__VIEW_ID__ . '-scontent-1112233']) @attr(['style' => 'color:var(--y360-muted);'])>{{ trans('y360.auth.username_hint') }}</small>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111224', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112241']) @attr(['for' => 'reg-password'])>{{ trans('y360.auth.password') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112242', 'y360-input']) @attr(['id' => 'reg-password', 'name' => 'password', 'type' => 'password', 'required' => true, 'minlength' => '8', 'maxlength' => '255', 'autocomplete' => 'new-password'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111225', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112251']) @attr(['for' => 'reg-password-confirm'])>{{ trans('y360.auth.password_confirmation') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112252', 'y360-input']) @attr(['id' => 'reg-password-confirm', 'name' => 'password_confirmation', 'type' => 'password', 'required' => true, 'minlength' => '8', 'maxlength' => '255', 'autocomplete' => 'new-password'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111226', 'y360-auth-actions'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1112261', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.auth.submit_register') }}</button>
                                <span @class([$__VIEW_ID__ . '-scontent-1112262'])>{{ trans('y360.auth.has_account') }} <a @class([$__VIEW_ID__ . '-scontent-11122621']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.nav.login') }}</a></span>
                            </div>
                        </form>
                        <p @class([$__VIEW_ID__ . '-scontent-11123', 'y360-agree'])>Khi tạo tài khoản, bạn đồng ý với <a @class([$__VIEW_ID__ . '-scontent-111231']) @attr(['href' => '/dieu-khoan'])>Điều khoản dịch vụ</a> và <a @class([$__VIEW_ID__ . '-scontent-111232']) @attr(['href' => '/chinh-sach-bao-mat'])>Chính sách bảo mật</a>.</p>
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
