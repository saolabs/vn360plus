@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $token =  '', $email =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Đặt mật khẩu mới — ' . $__site['general']['website_name'])
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box']) @attr(['style' => 'max-width:460px;margin:16px auto;'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-111'])>Đặt mật khẩu mới</span></div>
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
                <form @class([$__VIEW_ID__ . '-scontent-121']) @attr(['method' => 'post', 'action' => '/dat-lai-mat-khau'])>
                    <input @class([$__VIEW_ID__ . '-scontent-1211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-scontent-1212']) @attr(['type' => 'hidden', 'name' => 'token', 'value' => $token])>
                    <div @class([$__VIEW_ID__ . '-scontent-1213', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12131']) @attr(['for' => 'reset-email'])>Email</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12132', 'y360-input']) @attr(['id' => 'reset-email', 'type' => 'email', 'name' => 'email', 'value' => $email, 'required' => true, 'autocomplete' => 'email'])>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1214', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12141']) @attr(['for' => 'reset-password'])>Mật khẩu mới (ít nhất 8 ký tự)</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12142', 'y360-input']) @attr(['id' => 'reset-password', 'type' => 'password', 'name' => 'password', 'required' => true, 'minlength' => '8', 'autocomplete' => 'new-password'])>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1215', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12151']) @attr(['for' => 'reset-password2'])>Nhập lại mật khẩu mới</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12152', 'y360-input']) @attr(['id' => 'reset-password2', 'type' => 'password', 'name' => 'password_confirmation', 'required' => true, 'minlength' => '8', 'autocomplete' => 'new-password'])>
                    </div>
                    <button @class([$__VIEW_ID__ . '-scontent-1216', 'y360-btn']) @attr(['type' => 'submit'])>Lưu mật khẩu mới</button>
                    <a @class([$__VIEW_ID__ . '-scontent-1217']) @attr(['href' => '/quen-mat-khau', 'style' => 'margin-left:10px;'])>Yêu cầu thư mới</a>
                </form>
            </div>
        </section>
    @endblock
