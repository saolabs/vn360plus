@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $profile =  [], $themes =  [], $lists =  [])
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.profile.settings_title'))
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-settings-tabs'])>
            <a @class([$__VIEW_ID__ . '-scontent-11', 'y360-tab-link', 'is-active']) @attr(['href' => '/cai-dat'])>{{ trans('y360.blog_settings.tab_profile') }}</a>
            <a @class([$__VIEW_ID__ . '-scontent-12', 'y360-tab-link']) @attr(['href' => '/cai-dat-blog'])>{{ trans('y360.blog_settings.tab_blog') }}</a>
            @startMarker('reactive', 'scontent-1r1', ['stateKey' => ['authUser'], 'type' => 'if'])
            @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-scontent-1r1k11', 'y360-tab-link']) @attr(['href' => '/u/'.($authUser['username']).'/blog'])>{{ trans('y360.blog_settings.view_my_blog') }}</a>
@endif
@endMarker('reactive', 'scontent-1r1')
            @startMarker('reactive', 'scontent-1r2', ['stateKey' => ['authUser'], 'type' => 'if'])
            @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-scontent-1r2k11', 'y360-tab-link']) @attr(['href' => '/u/'.($authUser['username'])])>{{ trans('y360.blog_settings.view_my_360') }}</a>
@endif
@endMarker('reactive', 'scontent-1r2')
        </div>

        <section @class([$__VIEW_ID__ . '-scontent-2', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-21', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-211'])>@startMarker('output', 'scontent-211o1'){{ trans('y360.profile.settings_title') }}@endMarker('output', 'scontent-211o1')</span>
                @startMarker('reactive', 'scontent-21r1', ['stateKey' => ['profile'], 'type' => 'if'])
                @if($profile['is_plus'])
<span @class([$__VIEW_ID__ . '-scontent-21r1k11', 'y360-badge'])>@startMarker('output', 'scontent-21r1k11o1'){{ trans('y360.profile.plus_badge') }}@endMarker('output', 'scontent-21r1k11o1')</span>
@endif
@endMarker('reactive', 'scontent-21r1')
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-22', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-22r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-22r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-22r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-22r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-22r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-22r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-22r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-22r1')

                <form @class([$__VIEW_ID__ . '-scontent-221']) @attr(['method' => 'post', 'action' => '/cai-dat', 'enctype' => 'multipart/form-data'])>
                    <input @class([$__VIEW_ID__ . '-scontent-2211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-scontent-2212']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>

                    <div @class([$__VIEW_ID__ . '-scontent-2213', 'y360-grid'])>
                        <div @class([$__VIEW_ID__ . '-scontent-22131'])>
                            <div @class([$__VIEW_ID__ . '-scontent-221311', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2213111'])>Ảnh đại diện hiện tại</label>
                                <img @class([$__VIEW_ID__ . '-scontent-2213112', 'y360-avatar']) @attr(['src' => $profile['avatar_url'], 'alt' => ''])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221312', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2213121']) @attr(['for' => 'settings-avatar'])>@startMarker('output', 'scontent-2213121o1'){{ trans('y360.profile.avatar_label') }}@endMarker('output', 'scontent-2213121o1')</label>
                                <input @class([$__VIEW_ID__ . '-scontent-2213122', 'y360-input']) @attr(['id' => 'settings-avatar', 'type' => 'file', 'name' => 'avatar', 'accept' => 'image/*'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221313', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2213131']) @attr(['for' => 'settings-theme'])>@startMarker('output', 'scontent-2213131o1'){{ trans('y360.profile.theme_label') }}@endMarker('output', 'scontent-2213131o1')</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2213132', 'y360-select']) @attr(['id' => 'settings-theme', 'name' => 'theme'])>
                                    @startMarker('reactive', 'scontent-2213132l1', ['stateKey' => ['themes'], 'type' => 'foreach'])
                                    @foreach($themes as $item)
<option @class([$__VIEW_ID__ . "-scontent-2213132l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($profile['theme'] === $item['key']) @disabled($item['locked'])>@startMarker('output', "scontent-2213132l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-2213132l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-2213132l1')
                                </select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221314', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2213141']) @attr(['for' => 'settings-header'])>@startMarker('output', 'scontent-2213141o1'){{ trans('y360.profile.header_image_label') }}@endMarker('output', 'scontent-2213141o1')</label>
                                <input @class([$__VIEW_ID__ . '-scontent-2213142', 'y360-input']) @attr(['id' => 'settings-header', 'type' => 'file', 'name' => 'header_image', 'accept' => 'image/*'])>
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-22132'])>
                            <div @class([$__VIEW_ID__ . '-scontent-221321', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2213211']) @attr(['for' => 'settings-display-name'])>Tên hiển thị</label>
                                <input @class([$__VIEW_ID__ . '-scontent-2213212', 'y360-input']) @attr(['id' => 'settings-display-name', 'type' => 'text', 'name' => 'display_name', 'value' => $profile['display_name'], 'required' => true, 'maxlength' => '80'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221322', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2213221']) @attr(['for' => 'settings-tagline'])>Khẩu hiệu (Tagline)</label>
                                <input @class([$__VIEW_ID__ . '-scontent-2213222', 'y360-input']) @attr(['id' => 'settings-tagline', 'type' => 'text', 'name' => 'tagline', 'value' => $profile['tagline'], 'maxlength' => '160'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221323', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2213231']) @attr(['for' => 'settings-about'])>@startMarker('output', 'scontent-2213231o1'){{ trans('y360.profile.about_me') }}@endMarker('output', 'scontent-2213231o1')</label>
                                <textarea @class([$__VIEW_ID__ . '-scontent-2213232', 'y360-textarea']) @attr(['id' => 'settings-about', 'name' => 'about', 'rows' => '4', 'maxlength' => '3000'])>{{ $profile['about'] }}</textarea>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221324']) @attr(['style' => 'display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;'])>
                                <div @class([$__VIEW_ID__ . '-scontent-2213241', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-22132411']) @attr(['for' => 'settings-location'])>@startMarker('output', 'scontent-22132411o1'){{ trans('y360.profile.location') }}@endMarker('output', 'scontent-22132411o1')</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-22132412', 'y360-input']) @attr(['id' => 'settings-location', 'type' => 'text', 'name' => 'location', 'value' => $profile['location'], 'maxlength' => '100'])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-2213242', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-22132421']) @attr(['for' => 'settings-birthday'])>@startMarker('output', 'scontent-22132421o1'){{ trans('y360.profile.birthday') }}@endMarker('output', 'scontent-22132421o1')</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-22132422', 'y360-input']) @attr(['id' => 'settings-birthday', 'type' => 'date', 'name' => 'birthday', 'value' => $profile['birthday']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-2213243', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-22132431']) @attr(['for' => 'settings-gender'])>@startMarker('output', 'scontent-22132431o1'){{ trans('y360.profile.gender') }}@endMarker('output', 'scontent-22132431o1')</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-22132432', 'y360-select']) @attr(['id' => 'settings-gender', 'name' => 'gender'])>
                                        <option @class([$__VIEW_ID__ . '-scontent-221324321']) @attr(['value' => '']) @selected($profile['gender'] === '')>-- Chọn --</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-221324322']) @attr(['value' => 'nam']) @selected($profile['gender'] === 'nam')>Nam</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-221324323']) @attr(['value' => 'nu']) @selected($profile['gender'] === 'nu')>Nữ</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-221324324']) @attr(['value' => 'khac']) @selected($profile['gender'] === 'khac')>Khác</option>
                                    </select>
                                </div>
                            </div>

                            <h3 @class([$__VIEW_ID__ . '-scontent-221325']) @attr(['style' => 'margin:14px 0 8px;'])>@startMarker('output', 'scontent-221325o1'){{ trans('y360.profile.lists') }}@endMarker('output', 'scontent-221325o1') (mỗi dòng 1 mục)</h3>
                            <div @class([$__VIEW_ID__ . '-scontent-221326']) @attr(['style' => 'display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;'])>
                                @startMarker('reactive', 'scontent-221326l1', ['stateKey' => ['lists'], 'type' => 'foreach'])
                                @foreach($lists as $list)
<div @class([$__VIEW_ID__ . "-scontent-221326l11-{$list['type']}", 'y360-box']) @attr(['style' => 'margin-bottom:0;'])>
                                    <div @class([$__VIEW_ID__ . "-scontent-221326l111-{$list['type']}", 'y360-box-body'])>
                                        <div @class([$__VIEW_ID__ . "-scontent-221326l1111-{$list['type']}", 'y360-field'])>
                                            <label @class([$__VIEW_ID__ . "-scontent-221326l11111-{$list['type']}"])>Tiêu đề (@startMarker('output', "scontent-221326l11111o1-{$list['type']}"){{ $list['type'] }}@endMarker('output', "scontent-221326l11111o1-{$list['type']}"))</label>
                                            <input @class([$__VIEW_ID__ . "-scontent-221326l11112-{$list['type']}", 'y360-input']) @attr(['type' => 'text', 'name' => 'lists['.($list['type']).'][title]', 'value' => $list['title'], 'maxlength' => '100'])>
                                        </div>
                                        <div @class([$__VIEW_ID__ . "-scontent-221326l1112-{$list['type']}", 'y360-field']) @attr(['style' => 'margin-bottom:0;'])>
                                            <textarea @class([$__VIEW_ID__ . "-scontent-221326l11121-{$list['type']}", 'y360-textarea']) @attr(['name' => 'lists['.($list['type']).'][items_text]', 'rows' => '3', 'maxlength' => '2000'])>{{ $list['items_text'] }}</textarea>
                                        </div>
                                    </div>
                                </div>
@endforeach
@endMarker('reactive', 'scontent-221326l1')
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-221327']) @attr(['style' => 'margin-top:16px;'])>
                                <button @class([$__VIEW_ID__ . '-scontent-2213271', 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', 'scontent-2213271o1'){{ trans('y360.profile.save_settings') }}@endMarker('output', 'scontent-2213271o1')</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    @endblock
