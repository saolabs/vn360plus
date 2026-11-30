@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Quên mật khẩu — ' . $__site['general']['website_name'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-community', 'y360-welcome'])>
            <div @class([$__VIEW_ID__ . '-scontent-11'])>
                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box', 'y360-auth'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11111'])>Quên mật khẩu</span></div>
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
                        <p @class([$__VIEW_ID__ . '-scontent-11121'])>Nhập email bạn đã đăng ký, chúng tôi gửi liên kết để đặt mật khẩu mới.</p>
                        <form @class([$__VIEW_ID__ . '-scontent-11122']) @attr(['method' => 'post', 'action' => '/quen-mat-khau'])>
                            <input @class([$__VIEW_ID__ . '-scontent-111221']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-111222', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1112221']) @attr(['for' => 'forgot-email'])>Email</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1112222', 'y360-input']) @attr(['id' => 'forgot-email', 'type' => 'email', 'name' => 'email', 'required' => true, 'autocomplete' => 'email'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-111223', 'y360-auth-actions'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1112231', 'y360-btn']) @attr(['type' => 'submit'])>Gửi liên kết</button>
                                <a @class([$__VIEW_ID__ . '-scontent-1112232']) @attr(['href' => '/dang-nhap'])>Quay lại đăng nhập</a>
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
