<?php $__helper->addStyle('.user-panel.s51a67a5f { max-width: 960px; margin: 32px auto; padding: 24px; background: white; color: #17202a; border: 1px solid #dbe3e9; border-radius: 16px; font: 16px/1.6 system-ui; }
    .user-panel label.s51a67a5f { display: grid; gap: 6px; margin: 16px 0; }
    .user-panel input.s51a67a5f { padding: 10px; border: 1px solid #b6c1cc; border-radius: 6px; color: #17202a; background: white; }
    .user-panel button.s51a67a5f { padding: 10px 18px; border-radius: 6px; background: #164e63; color: white; cursor: pointer; }
    .user-panel a.s51a67a5f { color: #155e75; text-decoration: underline; }
    .user-panel table.s51a67a5f { width: 100%; text-align: left; border-collapse: collapse; }
    .user-panel th.s51a67a5f, .user-panel td.s51a67a5f { padding: 12px 8px; border-bottom: 1px solid #dbe3e9; }
    .user-panel [role=alert].s51a67a5f { color: #9f1239; }
    .user-panel nav.s51a67a5f { display: flex; gap: 24px; margin: 20px 0; }'); ?>
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($user =  ['id'=> 0, 'name'=> '', 'email'=> ''], $profileUrl = '', $passwordUrl = '', $csrf = '', $notice = '', $formErrors =  [])
@useState($error, '')
@useState($busy, false)
@await
@extends($__layout__ . 'public')
    @section('meta:title', trans('site.profile.title'))
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 's51a67a5f', 'user-panel'])>
            @startMarker('reactive', 'scontent-1l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
            @foreach($formErrors as $formError)
<p @class([$__VIEW_ID__ . "-scontent-1l11-{$loop->index}", 's51a67a5f']) @attr(['role' => 'alert'])>@startMarker('output', "scontent-1l11o1-{$loop->index}"){{ $formError }}@endMarker('output', "scontent-1l11o1-{$loop->index}")</p>
@endforeach
@endMarker('reactive', 'scontent-1l1')
            <h1 @class([$__VIEW_ID__ . '-scontent-11', 's51a67a5f'])>{{ trans('site.profile.heading') }}</h1>
            @startMarker('reactive', 'scontent-1r2', ['stateKey' => ['notice'], 'type' => 'if'])
            @if($notice !== '')
<p @class([$__VIEW_ID__ . '-scontent-1r2k11', 's51a67a5f']) @attr(['role' => 'status'])>@startMarker('output', 'scontent-1r2k11o1'){{ $notice }}@endMarker('output', 'scontent-1r2k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1r2')
            @startMarker('reactive', 'scontent-1r3', ['stateKey' => ['error'], 'type' => 'if'])
            @if($error !== '')
<p @class([$__VIEW_ID__ . '-scontent-1r3k11', 's51a67a5f']) @attr(['role' => 'alert'])>@startMarker('output', 'scontent-1r3k11o1'){{ $error }}@endMarker('output', 'scontent-1r3k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1r3')

            <form @class([$__VIEW_ID__ . '-scontent-12', 's51a67a5f']) @attr(['method' => 'post', 'action' => $profileUrl])>
                <input @class([$__VIEW_ID__ . '-scontent-121', 's51a67a5f']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrf])>
                <input @class([$__VIEW_ID__ . '-scontent-122', 's51a67a5f']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                <label @class([$__VIEW_ID__ . '-scontent-123', 's51a67a5f'])>{{ trans('site.profile.name') }}<input @class([$__VIEW_ID__ . '-scontent-1231', 's51a67a5f']) @attr(['name' => 'name', 'value' => $user['name'], 'required' => true, 'maxlength' => '255', 'autocomplete' => 'name'])></label>
                <label @class([$__VIEW_ID__ . '-scontent-124', 's51a67a5f'])>{{ trans('site.profile.email') }}<input @class([$__VIEW_ID__ . '-scontent-1241', 's51a67a5f']) @attr(['name' => 'email', 'type' => 'email', 'value' => $user['email'], 'required' => true, 'maxlength' => '255', 'autocomplete' => 'email'])></label>
                <button @class([$__VIEW_ID__ . '-scontent-125', 's51a67a5f']) @attr(['type' => 'submit']) @disabled($busy)>{{ trans('site.profile.save_profile') }}</button>
            </form>
            <h2 @class([$__VIEW_ID__ . '-scontent-13', 's51a67a5f'])>{{ trans('site.profile.change_password') }}</h2>
            <form @class([$__VIEW_ID__ . '-scontent-14', 's51a67a5f']) @attr(['method' => 'post', 'action' => $passwordUrl])>
                <input @class([$__VIEW_ID__ . '-scontent-141', 's51a67a5f']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrf])>
                <input @class([$__VIEW_ID__ . '-scontent-142', 's51a67a5f']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                <label @class([$__VIEW_ID__ . '-scontent-143', 's51a67a5f'])>{{ trans('site.profile.current_password') }}<input @class([$__VIEW_ID__ . '-scontent-1431', 's51a67a5f']) @attr(['type' => 'password', 'name' => 'current_password', 'required' => true, 'autocomplete' => 'current-password'])></label>
                <label @class([$__VIEW_ID__ . '-scontent-144', 's51a67a5f'])>{{ trans('site.profile.new_password') }}<input @class([$__VIEW_ID__ . '-scontent-1441', 's51a67a5f']) @attr(['type' => 'password', 'name' => 'password', 'required' => true, 'minlength' => '12', 'maxlength' => '255', 'autocomplete' => 'new-password'])></label>
                <label @class([$__VIEW_ID__ . '-scontent-145', 's51a67a5f'])>{{ trans('site.profile.confirm_password') }}<input @class([$__VIEW_ID__ . '-scontent-1451', 's51a67a5f']) @attr(['type' => 'password', 'name' => 'password_confirmation', 'required' => true, 'autocomplete' => 'new-password'])></label>
                <button @class([$__VIEW_ID__ . '-scontent-146', 's51a67a5f']) @attr(['type' => 'submit']) @disabled($busy)>{{ trans('site.profile.save_password') }}</button>
            </form>
        </section>
    @endblock
