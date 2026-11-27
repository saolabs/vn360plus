@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $profile =  [], $themes =  [], $lists =  [])
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.profile.settings_title'))
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-111'])>@startMarker('output', 'scontent-111o1'){{ trans('y360.profile.settings_title') }}@endMarker('output', 'scontent-111o1')</span>
                @startMarker('reactive', 'scontent-11r1', ['stateKey' => ['profile'], 'type' => 'if'])
                @if($profile['is_plus'])
<span @class([$__VIEW_ID__ . '-scontent-11r1k11', 'y360-badge'])>@startMarker('output', 'scontent-11r1k11o1'){{ trans('y360.profile.plus_badge') }}@endMarker('output', 'scontent-11r1k11o1')</span>
@endif
@endMarker('reactive', 'scontent-11r1')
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

                <form @class([$__VIEW_ID__ . '-scontent-121']) @attr(['method' => 'post', 'action' => '/cai-dat', 'enctype' => 'multipart/form-data'])>
                    <input @class([$__VIEW_ID__ . '-scontent-1211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-scontent-1212']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>

                    <div @class([$__VIEW_ID__ . '-scontent-1213', 'y360-grid'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12131'])>
                            <div @class([$__VIEW_ID__ . '-scontent-121311', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1213111'])>Ảnh đại diện hiện tại</label>
                                <img @class([$__VIEW_ID__ . '-scontent-1213112', 'y360-avatar']) @attr(['src' => $profile['avatar_url'], 'alt' => ''])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121312', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1213121']) @attr(['for' => 'settings-avatar'])>@startMarker('output', 'scontent-1213121o1'){{ trans('y360.profile.avatar_label') }}@endMarker('output', 'scontent-1213121o1')</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1213122', 'y360-input']) @attr(['id' => 'settings-avatar', 'type' => 'file', 'name' => 'avatar', 'accept' => 'image/*'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121313', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1213131']) @attr(['for' => 'settings-theme'])>@startMarker('output', 'scontent-1213131o1'){{ trans('y360.profile.theme_label') }}@endMarker('output', 'scontent-1213131o1')</label>
                                <select @class([$__VIEW_ID__ . '-scontent-1213132', 'y360-select']) @attr(['id' => 'settings-theme', 'name' => 'theme'])>
                                    @startMarker('reactive', 'scontent-1213132l1', ['stateKey' => ['themes'], 'type' => 'foreach'])
                                    @foreach($themes as $item)
<option @class([$__VIEW_ID__ . "-scontent-1213132l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($profile['theme'] === $item['key']) @disabled($item['locked'])>@startMarker('output', "scontent-1213132l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-1213132l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1213132l1')
                                </select>
                            </div>
                            @startMarker('reactive', 'scontent-12131r1', ['stateKey' => ['profile'], 'type' => 'if'])
                            @if($profile['is_plus'])
<div @class([$__VIEW_ID__ . '-scontent-12131r1k11', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-12131r1k111']) @attr(['for' => 'settings-header'])>@startMarker('output', 'scontent-12131r1k111o1'){{ trans('y360.profile.header_image_label') }}@endMarker('output', 'scontent-12131r1k111o1')</label>
                                <input @class([$__VIEW_ID__ . '-scontent-12131r1k112', 'y360-input']) @attr(['id' => 'settings-header', 'type' => 'file', 'name' => 'header_image', 'accept' => 'image/*'])>
                            </div>
@endif
@endMarker('reactive', 'scontent-12131r1')
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-12132'])>
                            <div @class([$__VIEW_ID__ . '-scontent-121321', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1213211']) @attr(['for' => 'settings-display-name'])>Tên hiển thị</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1213212', 'y360-input']) @attr(['id' => 'settings-display-name', 'type' => 'text', 'name' => 'display_name', 'value' => $profile['display_name'], 'required' => true, 'maxlength' => '80'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121322', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1213221']) @attr(['for' => 'settings-tagline'])>Khẩu hiệu (Tagline)</label>
                                <input @class([$__VIEW_ID__ . '-scontent-1213222', 'y360-input']) @attr(['id' => 'settings-tagline', 'type' => 'text', 'name' => 'tagline', 'value' => $profile['tagline'], 'maxlength' => '160'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121323', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-1213231']) @attr(['for' => 'settings-about'])>@startMarker('output', 'scontent-1213231o1'){{ trans('y360.profile.about_me') }}@endMarker('output', 'scontent-1213231o1')</label>
                                <textarea @class([$__VIEW_ID__ . '-scontent-1213232', 'y360-textarea']) @attr(['id' => 'settings-about', 'name' => 'about', 'rows' => '4', 'maxlength' => '3000'])>{{ $profile['about'] }}</textarea>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121324']) @attr(['style' => 'display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;'])>
                                <div @class([$__VIEW_ID__ . '-scontent-1213241', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-12132411']) @attr(['for' => 'settings-location'])>@startMarker('output', 'scontent-12132411o1'){{ trans('y360.profile.location') }}@endMarker('output', 'scontent-12132411o1')</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-12132412', 'y360-input']) @attr(['id' => 'settings-location', 'type' => 'text', 'name' => 'location', 'value' => $profile['location'], 'maxlength' => '100'])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-1213242', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-12132421']) @attr(['for' => 'settings-birthday'])>@startMarker('output', 'scontent-12132421o1'){{ trans('y360.profile.birthday') }}@endMarker('output', 'scontent-12132421o1')</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-12132422', 'y360-input']) @attr(['id' => 'settings-birthday', 'type' => 'date', 'name' => 'birthday', 'value' => $profile['birthday']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-1213243', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-12132431']) @attr(['for' => 'settings-gender'])>@startMarker('output', 'scontent-12132431o1'){{ trans('y360.profile.gender') }}@endMarker('output', 'scontent-12132431o1')</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-12132432', 'y360-select']) @attr(['id' => 'settings-gender', 'name' => 'gender'])>
                                        <option @class([$__VIEW_ID__ . '-scontent-121324321']) @attr(['value' => '']) @selected($profile['gender'] === '')>-- Chọn --</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-121324322']) @attr(['value' => 'nam']) @selected($profile['gender'] === 'nam')>Nam</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-121324323']) @attr(['value' => 'nu']) @selected($profile['gender'] === 'nu')>Nữ</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-121324324']) @attr(['value' => 'khac']) @selected($profile['gender'] === 'khac')>Khác</option>
                                    </select>
                                </div>
                            </div>

                            <h3 @class([$__VIEW_ID__ . '-scontent-121325']) @attr(['style' => 'margin:14px 0 8px;'])>@startMarker('output', 'scontent-121325o1'){{ trans('y360.profile.lists') }}@endMarker('output', 'scontent-121325o1') (mỗi dòng 1 mục)</h3>
                            <div @class([$__VIEW_ID__ . '-scontent-121326']) @attr(['style' => 'display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;'])>
                                @startMarker('reactive', 'scontent-121326l1', ['stateKey' => ['lists'], 'type' => 'foreach'])
                                @foreach($lists as $list)
<div @class([$__VIEW_ID__ . "-scontent-121326l11-{$list['type']}", 'y360-box']) @attr(['style' => 'margin-bottom:0;'])>
                                    <div @class([$__VIEW_ID__ . "-scontent-121326l111-{$list['type']}", 'y360-box-body'])>
                                        <div @class([$__VIEW_ID__ . "-scontent-121326l1111-{$list['type']}", 'y360-field'])>
                                            <label @class([$__VIEW_ID__ . "-scontent-121326l11111-{$list['type']}"])>Tiêu đề (@startMarker('output', "scontent-121326l11111o1-{$list['type']}"){{ $list['type'] }}@endMarker('output', "scontent-121326l11111o1-{$list['type']}"))</label>
                                            <input @class([$__VIEW_ID__ . "-scontent-121326l11112-{$list['type']}", 'y360-input']) @attr(['type' => 'text', 'name' => 'lists['.($list['type']).'][title]', 'value' => $list['title'], 'maxlength' => '100'])>
                                        </div>
                                        <div @class([$__VIEW_ID__ . "-scontent-121326l1112-{$list['type']}", 'y360-field']) @attr(['style' => 'margin-bottom:0;'])>
                                            <textarea @class([$__VIEW_ID__ . "-scontent-121326l11121-{$list['type']}", 'y360-textarea']) @attr(['name' => 'lists['.($list['type']).'][items_text]', 'rows' => '3', 'maxlength' => '2000'])>{{ $list['items_text'] }}</textarea>
                                        </div>
                                    </div>
                                </div>
@endforeach
@endMarker('reactive', 'scontent-121326l1')
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-121327']) @attr(['style' => 'margin-top:16px;'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1213271', 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', 'scontent-1213271o1'){{ trans('y360.profile.save_settings') }}@endMarker('output', 'scontent-1213271o1')</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    @endblock
