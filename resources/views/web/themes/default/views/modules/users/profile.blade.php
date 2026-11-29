<?php $__helper->addStyle('.user-panel.s5fc86222 { max-width: 560px; margin: 0 auto; }
    .user-panel label.s5fc86222 { display: grid; gap: 4px; margin: 10px 0; }'); ?>
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($user =  ['id'=> 0, 'name'=> '', 'email'=> ''], $profileUrl = '', $passwordUrl = '', $csrf = '', $notice = '', $formErrors =  [], $authUser =  [])
@useState($error, '')
@useState($busy, false)
@await
@extends($__layout__ . 'y360', [ 'authUser'=> $authUser, 'csrfToken'=> $csrf ])
    @section('meta:title', trans('site.profile.title'))
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 's5fc86222', 'y360-box', 'y360-box-body', 'user-panel'])>
            @startMarker('reactive', 'scontent-1l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
            @foreach($formErrors as $formError)
<p @class([$__VIEW_ID__ . "-scontent-1l11-{$loop->index}", 's5fc86222']) @attr(['role' => 'alert'])>@startMarker('output', "scontent-1l11o1-{$loop->index}"){{ $formError }}@endMarker('output', "scontent-1l11o1-{$loop->index}")</p>
@endforeach
@endMarker('reactive', 'scontent-1l1')
            <h1 @class([$__VIEW_ID__ . '-scontent-11', 's5fc86222'])>{{ trans('site.profile.heading') }}</h1>
            @startMarker('reactive', 'scontent-1r2', ['stateKey' => ['notice'], 'type' => 'if'])
            @if($notice !== '')
<p @class([$__VIEW_ID__ . '-scontent-1r2k11', 's5fc86222']) @attr(['role' => 'status'])>@startMarker('output', 'scontent-1r2k11o1'){{ $notice }}@endMarker('output', 'scontent-1r2k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1r2')
            @startMarker('reactive', 'scontent-1r3', ['stateKey' => ['error'], 'type' => 'if'])
            @if($error !== '')
<p @class([$__VIEW_ID__ . '-scontent-1r3k11', 's5fc86222']) @attr(['role' => 'alert'])>@startMarker('output', 'scontent-1r3k11o1'){{ $error }}@endMarker('output', 'scontent-1r3k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1r3')

            <form @class([$__VIEW_ID__ . '-scontent-12', 's5fc86222']) @attr(['method' => 'post', 'action' => $profileUrl])>
                <input @class([$__VIEW_ID__ . '-scontent-121', 's5fc86222']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrf])>
                <input @class([$__VIEW_ID__ . '-scontent-122', 's5fc86222']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                <label @class([$__VIEW_ID__ . '-scontent-123', 's5fc86222'])>{{ trans('site.profile.name') }}<input @class([$__VIEW_ID__ . '-scontent-1231', 's5fc86222', 'y360-input']) @attr(['name' => 'name', 'value' => $user['name'], 'required' => true, 'maxlength' => '255', 'autocomplete' => 'name'])></label>
                <label @class([$__VIEW_ID__ . '-scontent-124', 's5fc86222'])>{{ trans('site.profile.email') }}<input @class([$__VIEW_ID__ . '-scontent-1241', 's5fc86222', 'y360-input']) @attr(['name' => 'email', 'type' => 'email', 'value' => $user['email'], 'required' => true, 'maxlength' => '255', 'autocomplete' => 'email'])></label>
                <button @class([$__VIEW_ID__ . '-scontent-125', 's5fc86222', 'y360-btn']) @attr(['type' => 'submit']) @disabled($busy)>{{ trans('site.profile.save_profile') }}</button>
            </form>
            <h2 @class([$__VIEW_ID__ . '-scontent-13', 's5fc86222'])>{{ trans('site.profile.change_password') }}</h2>
            <form @class([$__VIEW_ID__ . '-scontent-14', 's5fc86222']) @attr(['method' => 'post', 'action' => $passwordUrl])>
                <input @class([$__VIEW_ID__ . '-scontent-141', 's5fc86222']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrf])>
                <input @class([$__VIEW_ID__ . '-scontent-142', 's5fc86222']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                <label @class([$__VIEW_ID__ . '-scontent-143', 's5fc86222'])>{{ trans('site.profile.current_password') }}<input @class([$__VIEW_ID__ . '-scontent-1431', 's5fc86222', 'y360-input']) @attr(['type' => 'password', 'name' => 'current_password', 'required' => true, 'autocomplete' => 'current-password'])></label>
                <label @class([$__VIEW_ID__ . '-scontent-144', 's5fc86222'])>{{ trans('site.profile.new_password') }}<input @class([$__VIEW_ID__ . '-scontent-1441', 's5fc86222', 'y360-input']) @attr(['type' => 'password', 'name' => 'password', 'required' => true, 'minlength' => '12', 'maxlength' => '255', 'autocomplete' => 'new-password'])></label>
                <label @class([$__VIEW_ID__ . '-scontent-145', 's5fc86222'])>{{ trans('site.profile.confirm_password') }}<input @class([$__VIEW_ID__ . '-scontent-1451', 's5fc86222', 'y360-input']) @attr(['type' => 'password', 'name' => 'password_confirmation', 'required' => true, 'autocomplete' => 'new-password'])></label>
                <button @class([$__VIEW_ID__ . '-scontent-146', 's5fc86222', 'y360-btn']) @attr(['type' => 'submit']) @disabled($busy)>{{ trans('site.profile.save_password') }}</button>
            </form>
        </section>
    @endblock
