@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $token =  '', $email =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Đặt mật khẩu mới — ' . $__site['general']['website_name'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-community', 'y360-welcome'])>
            <div @class([$__VIEW_ID__ . '-scontent-11'])>
                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box', 'y360-auth'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11111'])>Đặt mật khẩu mới</span></div>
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
                        <form @class([$__VIEW_ID__ . '-scontent-11121']) @attr(['method' => 'post', 'action' => '/dat-lai-mat-khau'])>
                            <input @class([$__VIEW_ID__ . '-scontent-111211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . '-scontent-111212']) @attr(['type' => 'hidden', 'name' => 'token', 'value' => $token])>
                            <div @class([$__VIEW_ID__ . '-scontent-111213', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112131']) @attr(['for' => 'reset-email'])>Email</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112132', 'y360-input']) @attr(['id' => 'reset-email', 'type' => 'email', 'name' => 'email', 'value' => $email, 'required' => true, 'autocomplete' => 'email'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111214', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112141']) @attr(['for' => 'reset-password'])>Mật khẩu mới (ít nhất 8 ký tự)</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112142', 'y360-input']) @attr(['id' => 'reset-password', 'type' => 'password', 'name' => 'password', 'required' => true, 'minlength' => '8', 'autocomplete' => 'new-password'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111215', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112151']) @attr(['for' => 'reset-password2'])>Nhập lại mật khẩu mới</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112152', 'y360-input']) @attr(['id' => 'reset-password2', 'type' => 'password', 'name' => 'password_confirmation', 'required' => true, 'minlength' => '8', 'autocomplete' => 'new-password'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111216', 'y360-auth-actions'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1112161', 'y360-btn']) @attr(['type' => 'submit'])>Lưu mật khẩu mới</button>
                                <a @class([$__VIEW_ID__ . '-scontent-1112162']) @attr(['href' => '/quen-mat-khau'])>Yêu cầu thư mới</a>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
            <aside @class([$__VIEW_ID__ . '-scontent-12'])>
                @startMarker('component', 'scontent-12c1')
                @include($__base__ . 'components.auth-aside', ['showLogin'=> false])
                @endMarker('component', 'scontent-12c1')
            </aside>
        </div>
    @endblock
