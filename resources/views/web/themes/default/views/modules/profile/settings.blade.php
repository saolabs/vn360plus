@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $profile =  [], $themes =  [], $lists =  [], $googleLogin =  false, $googleLinked =  false, $interests =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.profile.settings_title'))
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-settings', 'y360-classic', 'y360-classic-green'])>
        @startMarker('component', 'scontent-1c1')
        @include($__base__ . 'components.settings-nav', ['username'=> $authUser['username'] ?? '', 'home'=> $authUser['username'] ?? '', 'current'=> 'profile'])
        @endMarker('component', 'scontent-1c1')
        <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-settings-main'])>
        <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-11111'])>@startMarker('output', 'scontent-11111o1'){{ trans('y360.profile.settings_title') }}@endMarker('output', 'scontent-11111o1')</span>
                @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['profile'], 'type' => 'if'])
                @if($profile['is_plus'])
<span @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-badge'])>@startMarker('output', 'scontent-1111r1k11o1'){{ trans('y360.profile.plus_badge') }}@endMarker('output', 'scontent-1111r1k11o1')</span>
@endif
@endMarker('reactive', 'scontent-1111r1')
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

                <form @class([$__VIEW_ID__ . '-scontent-11121']) @attr(['method' => 'post', 'action' => '/cai-dat', 'enctype' => 'multipart/form-data'])>
                    <input @class([$__VIEW_ID__ . '-scontent-111211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-scontent-111212']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>

                    <div @class([$__VIEW_ID__ . '-scontent-111213', 'y360-grid'])>
                        <div @class([$__VIEW_ID__ . '-scontent-1112131'])>
                            <div @class([$__VIEW_ID__ . '-scontent-11121311', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213111'])>Ảnh đại diện hiện tại</label>
                                <img @class([$__VIEW_ID__ . '-scontent-111213112', 'y360-avatar']) @attr(['src' => $profile['avatar_url'], 'alt' => ''])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11121312', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213121']) @attr(['for' => 'settings-avatar'])>@startMarker('output', 'scontent-111213121o1'){{ trans('y360.profile.avatar_label') }}@endMarker('output', 'scontent-111213121o1')</label>
                                <input @class([$__VIEW_ID__ . '-scontent-111213122', 'y360-input']) @attr(['id' => 'settings-avatar', 'type' => 'file', 'name' => 'avatar', 'accept' => 'image/*'])>
                            </div>
                            <fieldset @class([$__VIEW_ID__ . '-scontent-11121313', 'y360-field', 'y360-avatar-slots'])>
                                <legend @class([$__VIEW_ID__ . '-scontent-111213131'])>Ảnh hiển thị khác (tối đa 3, mỗi ảnh 2 MB)</legend>
                                @startMarker('reactive', 'scontent-11121313l1', ['stateKey' => ['profile'], 'type' => 'foreach'])
                                @foreach($profile['extra_avatars'] ?? [] as $slot)
<div @class([$__VIEW_ID__ . "-scontent-11121313l11-{$slot['slot']}", 'y360-avatar-slot'])>
                                    @startMarker('reactive', "scontent-11121313l11r1-{$slot['slot']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($slot['url'] !== '')
<img @class([$__VIEW_ID__ . "-scontent-11121313l11r1k11-{$slot['slot']}"]) @attr(['src' => $slot['url'], 'alt' => 'Ảnh hiển thị '.($slot['slot'] + 2)])>
@endif
@endMarker('reactive', "scontent-11121313l11r1-{$slot['slot']}")
                                    <input @class([$__VIEW_ID__ . "-scontent-11121313l111-{$slot['slot']}", 'y360-input']) @attr(['type' => 'file', 'name' => 'extra_avatars['.($slot['slot']).']', 'accept' => 'image/*', 'aria-label' => 'Ảnh hiển thị '.($slot['slot'] + 2)])>
                                    @startMarker('reactive', "scontent-11121313l11r2-{$slot['slot']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($slot['url'] !== '')
<label @class([$__VIEW_ID__ . "-scontent-11121313l11r2k11-{$slot['slot']}"])><input @class([$__VIEW_ID__ . "-scontent-11121313l11r2k111-{$slot['slot']}"]) @attr(['type' => 'radio', 'name' => 'main_avatar', 'value' => $slot['slot']])> Đặt làm ảnh chính</label>
@endif
@endMarker('reactive', "scontent-11121313l11r2-{$slot['slot']}")
                                    @startMarker('reactive', "scontent-11121313l11r3-{$slot['slot']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($slot['url'] !== '')
<label @class([$__VIEW_ID__ . "-scontent-11121313l11r3k11-{$slot['slot']}"])><input @class([$__VIEW_ID__ . "-scontent-11121313l11r3k111-{$slot['slot']}"]) @attr(['type' => 'checkbox', 'name' => 'remove_avatars['.($slot['slot']).']', 'value' => '1'])> Gỡ ảnh</label>
@endif
@endMarker('reactive', "scontent-11121313l11r3-{$slot['slot']}")
                                </div>
@endforeach
@endMarker('reactive', 'scontent-11121313l1')
                            </fieldset>
                            <div @class([$__VIEW_ID__ . '-scontent-11121314', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213141']) @attr(['for' => 'settings-theme'])>@startMarker('output', 'scontent-111213141o1'){{ trans('y360.profile.theme_label') }}@endMarker('output', 'scontent-111213141o1')</label>
                                <select @class([$__VIEW_ID__ . '-scontent-111213142', 'y360-select']) @attr(['id' => 'settings-theme', 'name' => 'theme'])>
                                    @startMarker('reactive', 'scontent-111213142l1', ['stateKey' => ['themes'], 'type' => 'foreach'])
                                    @foreach($themes as $item)
<option @class([$__VIEW_ID__ . "-scontent-111213142l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($profile['theme'] === $item['key']) @disabled($item['locked'])>@startMarker('output', "scontent-111213142l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-111213142l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-111213142l1')
                                </select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11121315', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213151']) @attr(['for' => 'settings-header'])>@startMarker('output', 'scontent-111213151o1'){{ trans('y360.profile.header_image_label') }}@endMarker('output', 'scontent-111213151o1')</label>
                                <input @class([$__VIEW_ID__ . '-scontent-111213152', 'y360-input']) @attr(['id' => 'settings-header', 'type' => 'file', 'name' => 'header_image', 'accept' => 'image/*'])>
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-1112132'])>
                            <div @class([$__VIEW_ID__ . '-scontent-11121321', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213211']) @attr(['for' => 'settings-display-name'])>Tên hiển thị</label>
                                <input @class([$__VIEW_ID__ . '-scontent-111213212', 'y360-input']) @attr(['id' => 'settings-display-name', 'type' => 'text', 'name' => 'display_name', 'value' => $profile['display_name'], 'required' => true, 'maxlength' => '80'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11121322', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213221']) @attr(['for' => 'settings-tagline'])>Khẩu hiệu (Tagline)</label>
                                <input @class([$__VIEW_ID__ . '-scontent-111213222', 'y360-input']) @attr(['id' => 'settings-tagline', 'type' => 'text', 'name' => 'tagline', 'value' => $profile['tagline'], 'maxlength' => '160'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11121323', 'y360-field'])>
                                <input @class([$__VIEW_ID__ . '-scontent-111213231']) @attr(['type' => 'hidden', 'name' => 'show_online', 'value' => '0'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213232']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;font-weight:400;'])><input @class([$__VIEW_ID__ . '-scontent-1112132321']) @attr(['type' => 'checkbox', 'name' => 'show_online', 'value' => '1']) @checked($profile['show_online'])> Cho bạn bè thấy khi tôi đang trực tuyến</label>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11121324', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213241']) @attr(['for' => 'settings-video'])>Video giới thiệu (link YouTube, hiện ở trang hồ sơ)</label>
                                <input @class([$__VIEW_ID__ . '-scontent-111213242', 'y360-input']) @attr(['id' => 'settings-video', 'type' => 'url', 'name' => 'intro_video', 'value' => $profile['intro_video'], 'maxlength' => '200', 'placeholder' => 'https://www.youtube.com/watch?v=…'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11121325', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111213251']) @attr(['for' => 'settings-about'])>@startMarker('output', 'scontent-111213251o1'){{ trans('y360.profile.about_me') }}@endMarker('output', 'scontent-111213251o1')</label>
                                <textarea @class([$__VIEW_ID__ . '-scontent-111213252', 'y360-textarea']) @attr(['id' => 'settings-about', 'name' => 'about', 'rows' => '4', 'maxlength' => '3000'])>{{ $profile['about'] }}</textarea>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11121326']) @attr(['style' => 'display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111213261', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112132611']) @attr(['for' => 'settings-location'])>@startMarker('output', 'scontent-1112132611o1'){{ trans('y360.profile.location') }}@endMarker('output', 'scontent-1112132611o1')</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112132612', 'y360-input']) @attr(['id' => 'settings-location', 'type' => 'text', 'name' => 'location', 'value' => $profile['location'], 'maxlength' => '100'])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111213262', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112132621']) @attr(['for' => 'settings-birthday'])>@startMarker('output', 'scontent-1112132621o1'){{ trans('y360.profile.birthday') }}@endMarker('output', 'scontent-1112132621o1')</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112132622', 'y360-input']) @attr(['id' => 'settings-birthday', 'type' => 'date', 'name' => 'birthday', 'value' => $profile['birthday']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111213263', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112132631']) @attr(['for' => 'settings-gender'])>@startMarker('output', 'scontent-1112132631o1'){{ trans('y360.profile.gender') }}@endMarker('output', 'scontent-1112132631o1')</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112132632', 'y360-select']) @attr(['id' => 'settings-gender', 'name' => 'gender'])>
                                        <option @class([$__VIEW_ID__ . '-scontent-11121326321']) @attr(['value' => '']) @selected($profile['gender'] === '')>-- Chọn --</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11121326322']) @attr(['value' => 'nam']) @selected($profile['gender'] === 'nam')>Nam</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11121326323']) @attr(['value' => 'nu']) @selected($profile['gender'] === 'nu')>Nữ</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11121326324']) @attr(['value' => 'khac']) @selected($profile['gender'] === 'khac')>Khác</option>
                                    </select>
                                </div>
                            </div>

                            <fieldset @class([$__VIEW_ID__ . '-scontent-11121327', 'y360-field', 'y360-interest-picker'])>
                                <legend @class([$__VIEW_ID__ . '-scontent-111213271'])>Sở thích (chọn tối đa 10)</legend>
                                <input @class([$__VIEW_ID__ . '-scontent-111213272']) @attr(['type' => 'hidden', 'name' => 'has_interests', 'value' => '1'])>
                                @startMarker('reactive', 'scontent-11121327l1', ['stateKey' => ['interests'], 'type' => 'foreach'])
                                @foreach($interests as $interest)
<label @class([$__VIEW_ID__ . "-scontent-11121327l11-{$interest['id']}"])><input @class([$__VIEW_ID__ . "-scontent-11121327l111-{$interest['id']}"]) @attr(['type' => 'checkbox', 'name' => 'interests[]', 'value' => $interest['name']]) @checked($interest['checked'])> @startMarker('output', "scontent-11121327l11o1-{$interest['id']}"){{ $interest['name'] }}@endMarker('output', "scontent-11121327l11o1-{$interest['id']}")</label>
@endforeach
@endMarker('reactive', 'scontent-11121327l1')
                            </fieldset>

                            <h3 @class([$__VIEW_ID__ . '-scontent-11121328']) @attr(['style' => 'margin:14px 0 8px;'])>@startMarker('output', 'scontent-11121328o1'){{ trans('y360.profile.lists') }}@endMarker('output', 'scontent-11121328o1') (mỗi dòng 1 mục)</h3>
                            <div @class([$__VIEW_ID__ . '-scontent-11121329']) @attr(['style' => 'display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;'])>
                                @startMarker('reactive', 'scontent-11121329l1', ['stateKey' => ['lists'], 'type' => 'foreach'])
                                @foreach($lists as $list)
<div @class([$__VIEW_ID__ . "-scontent-11121329l11-{$list['type']}", 'y360-box']) @attr(['style' => 'margin-bottom:0;'])>
                                    <div @class([$__VIEW_ID__ . "-scontent-11121329l111-{$list['type']}", 'y360-box-body'])>
                                        <div @class([$__VIEW_ID__ . "-scontent-11121329l1111-{$list['type']}", 'y360-field'])>
                                            <label @class([$__VIEW_ID__ . "-scontent-11121329l11111-{$list['type']}"])>Tiêu đề (@startMarker('output', "scontent-11121329l11111o1-{$list['type']}"){{ $list['type'] }}@endMarker('output', "scontent-11121329l11111o1-{$list['type']}"))</label>
                                            <input @class([$__VIEW_ID__ . "-scontent-11121329l11112-{$list['type']}", 'y360-input']) @attr(['type' => 'text', 'name' => 'lists['.($list['type']).'][title]', 'aria-label' => 'Tiêu đề danh sách '.($list['type']), 'value' => $list['title'], 'maxlength' => '100'])>
                                        </div>
                                        <div @class([$__VIEW_ID__ . "-scontent-11121329l1112-{$list['type']}", 'y360-field']) @attr(['style' => 'margin-bottom:0;'])>
                                            <textarea @class([$__VIEW_ID__ . "-scontent-11121329l11121-{$list['type']}", 'y360-textarea']) @attr(['name' => 'lists['.($list['type']).'][items_text]', 'aria-label' => 'Các mục trong danh sách '.($list['type']).', mỗi dòng một mục', 'rows' => '3', 'maxlength' => '2000'])>{{ $list['items_text'] }}</textarea>
                                        </div>
                                    </div>
                                </div>
@endforeach
@endMarker('reactive', 'scontent-11121329l1')
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-1112132e10_', 'y360-form-actions'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1112132e10_1', 'y360-btn']) @attr(['type' => 'submit'])>OK</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1112132e10_2', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'reset'])>Hủy</button>
                                <a @class([$__VIEW_ID__ . '-scontent-1112132e10_3']) @attr(['href' => '/'.($authUser['username'] ?? '')])>Trở lại trang chủ</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        @startMarker('reactive', 'scontent-11r1', ['stateKey' => ['googleLogin'], 'type' => 'if'])
        @if($googleLogin)
<section @class([$__VIEW_ID__ . '-scontent-11r1k11', 'y360-box']) @attr(['style' => 'max-width:460px;'])>
            <div @class([$__VIEW_ID__ . '-scontent-11r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11r1k1111'])>Đăng nhập bằng Google</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-11r1k112', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-11r1k112r1', ['stateKey' => ['googleLinked'], 'type' => 'if'])
                @if($googleLinked)
<p @class([$__VIEW_ID__ . '-scontent-11r1k112r1k11'])>Tài khoản đã liên kết với Google.</p>
                @else
<div @class([$__VIEW_ID__ . '-scontent-11r1k112r1k21'])>
                    @startMarker('component', 'scontent-11r1k112r1k21c1')
                    @include($__base__ . 'components.google-button', ['label'=> 'Liên kết tài khoản Google'])
                    @endMarker('component', 'scontent-11r1k112r1k21c1')
                </div>
@endif
@endMarker('reactive', 'scontent-11r1k112r1')
            </div>
        </section>
@endif
@endMarker('reactive', 'scontent-11r1')

        <section @class([$__VIEW_ID__ . '-scontent-112', 'y360-box']) @attr(['id' => 'doi-mat-khau', 'style' => 'max-width:460px;'])>
            <div @class([$__VIEW_ID__ . '-scontent-1121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11211'])>Đổi mật khẩu</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-1122', 'y360-box-body'])>
                <form @class([$__VIEW_ID__ . '-scontent-11221']) @attr(['method' => 'post', 'action' => '/cai-dat/mat-khau'])>
                    <input @class([$__VIEW_ID__ . '-scontent-112211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-scontent-112212']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                    <div @class([$__VIEW_ID__ . '-scontent-112213', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-1122131']) @attr(['for' => 'pw-current'])>Mật khẩu hiện tại</label>
                        <input @class([$__VIEW_ID__ . '-scontent-1122132', 'y360-input']) @attr(['id' => 'pw-current', 'type' => 'password', 'name' => 'current_password', 'required' => true, 'autocomplete' => 'current-password'])>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-112214', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-1122141']) @attr(['for' => 'pw-new'])>Mật khẩu mới (ít nhất 8 ký tự)</label>
                        <input @class([$__VIEW_ID__ . '-scontent-1122142', 'y360-input']) @attr(['id' => 'pw-new', 'type' => 'password', 'name' => 'password', 'required' => true, 'minlength' => '8', 'autocomplete' => 'new-password'])>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-112215', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-1122151']) @attr(['for' => 'pw-new2'])>Nhập lại mật khẩu mới</label>
                        <input @class([$__VIEW_ID__ . '-scontent-1122152', 'y360-input']) @attr(['id' => 'pw-new2', 'type' => 'password', 'name' => 'password_confirmation', 'required' => true, 'minlength' => '8', 'autocomplete' => 'new-password'])>
                    </div>
                    <button @class([$__VIEW_ID__ . '-scontent-112216', 'y360-btn']) @attr(['type' => 'submit'])>Đổi mật khẩu</button>
                </form>
            </div>
        </section>
        </div>
        </div>
    @endblock
