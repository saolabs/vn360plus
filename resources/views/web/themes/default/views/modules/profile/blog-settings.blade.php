@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $cssWarnings =  [], $blogSettings =  [], $blogId =  0, $designTokens =  [], $rawCustomCss =  '', $sanitizedCssPreview =  '', $audioConfig =  [], $portalModules =  [], $customModuleCount =  0, $maxCustomModules =  10, $folders =  [], $portalLayouts =  [], $themes =  [], $layouts =  [], $fonts =  [], $patterns =  [], $cursors =  [], $perPageOptions =  [5, 10, 15, 20])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.blog_settings.title') . ' — ' . $__site['general']['website_name'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-settings', 'y360-classic', 'y360-classic-green'])>
        @startMarker('component', 'scontent-1c1')
        @include($__base__ . 'components.settings-nav', ['username'=> $authUser['username'] ?? '', 'home'=> $blogSettings['blog_slug'] ?? '', 'current'=> 'blog'])
        @endMarker('component', 'scontent-1c1')
        <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-settings-main'])>
        <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-11111'])>{{ trans('y360.blog_settings.title') }} — {{ trans('y360.portal.studio_title') }}</span>
                @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                @if($blogSettings['is_plus'])
<span @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-badge'])>{{ trans('y360.profile.plus_badge') }}</span>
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

                @startMarker('reactive', 'scontent-1112r2', ['stateKey' => ['cssWarnings'], 'type' => 'if'])
                @if(count($cssWarnings) > 0)
<div @class([$__VIEW_ID__ . '-scontent-1112r2k11', 'y360-alert', 'y360-alert-warn']) @attr(['role' => 'status'])>
                    <strong @class([$__VIEW_ID__ . '-scontent-1112r2k111'])>Cảnh báo bảo mật Bộ lọc AST CSS:</strong>
                    @startMarker('reactive', 'scontent-1112r2k11l1', ['stateKey' => ['cssWarnings'], 'type' => 'foreach'])
                    @foreach($cssWarnings as $w)
<div @class([$__VIEW_ID__ . "-scontent-1112r2k11l11-{$loop->index}"])>• @startMarker('output', "scontent-1112r2k11l11o1-{$loop->index}"){{ $w }}@endMarker('output', "scontent-1112r2k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-1112r2k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-1112r2')

                <div @class([$__VIEW_ID__ . '-scontent-11121', 'y360-studio-nav']) @attr(['id' => 'y360-studio-tabs'])>
                    <button @class([$__VIEW_ID__ . '-scontent-111211', 'y360-tab-link', 'is-active']) @attr(['type' => 'button', 'data-studio-tab' => 'identity'])>{{ trans('y360.portal.tab_identity') }}</button>
                    <button @class([$__VIEW_ID__ . '-scontent-111212', 'y360-tab-link']) @attr(['type' => 'button', 'data-studio-tab' => 'layout'])>{{ trans('y360.portal.tab_layout') }}</button>
                    <button @class([$__VIEW_ID__ . '-scontent-111213', 'y360-tab-link']) @attr(['type' => 'button', 'data-studio-tab' => 'theme'])>{{ trans('y360.portal.tab_theme') }}</button>
                    <button @class([$__VIEW_ID__ . '-scontent-111214', 'y360-tab-link']) @attr(['type' => 'button', 'data-studio-tab' => 'css'])>{{ trans('y360.portal.tab_css') }}</button>
                    <button @class([$__VIEW_ID__ . '-scontent-111215', 'y360-tab-link']) @attr(['type' => 'button', 'data-studio-tab' => 'audio'])>{{ trans('y360.portal.tab_audio') }}</button>
                    <button @class([$__VIEW_ID__ . '-scontent-111216', 'y360-tab-link']) @attr(['type' => 'button', 'data-studio-tab' => 'export'])>{{ trans('y360.portal.tab_export') }}</button>
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-11122']) @attr(['data-studio-panel' => 'identity'])>
                    <form @class([$__VIEW_ID__ . '-scontent-111221']) @attr(['method' => 'post', 'action' => '/cai-dat-blog', 'enctype' => 'multipart/form-data'])>
                        <input @class([$__VIEW_ID__ . '-scontent-1112211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-1112212']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>

                        <div @class([$__VIEW_ID__ . '-scontent-1112213', 'y360-settings-section'])>
                            <h3 @class([$__VIEW_ID__ . '-scontent-11122131'])>{{ trans('y360.blog_settings.identity_section') }}</h3>
                            <div @class([$__VIEW_ID__ . '-scontent-11122132', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111221321', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112213211']) @attr(['for' => 'bs-title'])>{{ trans('y360.blog_settings.blog_title_label') }}</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112213212', 'y360-input']) @attr(['id' => 'bs-title', 'type' => 'text', 'name' => 'blog_title', 'value' => $blogSettings['blog_title'], 'maxlength' => '120', 'placeholder' => trans('y360.blog_settings.blog_title_placeholder')])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111221322', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112213221']) @attr(['for' => 'bs-slug'])>{{ trans('y360.portal.slug_label') }}</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112213222', 'y360-input']) @attr(['id' => 'bs-slug', 'type' => 'text', 'name' => 'blog_slug', 'value' => $blogSettings['blog_slug'], 'maxlength' => '30', 'placeholder' => 'ten-blog-cua-ban'])>
                                </div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11122133', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111221331']) @attr(['for' => 'bs-desc'])>{{ trans('y360.blog_settings.blog_desc_label') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-111221332', 'y360-input']) @attr(['id' => 'bs-desc', 'type' => 'text', 'name' => 'blog_description', 'value' => $blogSettings['blog_description'], 'maxlength' => '300'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11122134', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111221341']) @attr(['for' => 'bs-sig'])>{{ trans('y360.blog_settings.blog_signature_label') }}</label>
                                <textarea @class([$__VIEW_ID__ . '-scontent-111221342', 'y360-textarea']) @attr(['id' => 'bs-sig', 'name' => 'blog_signature', 'rows' => '2', 'maxlength' => '300'])>{{ $blogSettings['blog_signature'] }}</textarea>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11122135', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111221351']) @attr(['for' => 'bs-header'])>{{ trans('y360.profile.header_image_label') }}</label>
                                @startMarker('reactive', 'scontent-11122135r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                                @if($blogSettings['header_image_url'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-11122135r1k11']) @attr(['style' => 'margin-bottom:8px;'])>
                                    <div @class([$__VIEW_ID__ . '-scontent-11122135r1k111', 'y360-profile-cover']) @attr(['style' => 'height:110px;background-image:url(\''.($blogSettings['header_image_url']).'\')'])></div>
                                    <label @class([$__VIEW_ID__ . '-scontent-11122135r1k112']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;font-weight:400;'])>
                                        <input @class([$__VIEW_ID__ . '-scontent-11122135r1k1121']) @attr(['type' => 'checkbox', 'name' => 'remove_header_image', 'value' => '1'])>
                                        <span @class([$__VIEW_ID__ . '-scontent-11122135r1k1122'])>{{ trans('y360.blog_settings.remove_header') }}</span>
                                    </label>
                                </div>
@endif
@endMarker('reactive', 'scontent-11122135r1')
                                <input @class([$__VIEW_ID__ . '-scontent-111221352', 'y360-input']) @attr(['id' => 'bs-header', 'type' => 'file', 'name' => 'header_image', 'accept' => 'image/*'])>
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-1112214', 'y360-settings-section'])>
                            <h3 @class([$__VIEW_ID__ . '-scontent-11122141'])>{{ trans('y360.blog_settings.appearance_section') }}</h3>
                            <div @class([$__VIEW_ID__ . '-scontent-11122142', 'y360-field']) @attr(['style' => 'display:flex;align-items:center;gap:8px;'])>
                                <input @class([$__VIEW_ID__ . '-scontent-111221421']) @attr(['id' => 'bs-plus', 'type' => 'checkbox', 'name' => 'is_plus', 'value' => '1']) @checked($blogSettings['is_plus'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111221422']) @attr(['for' => 'bs-plus', 'style' => 'margin:0;'])>{{ trans('y360.blog_settings.plus_toggle') }}</label>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11122143', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111221431', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112214311']) @attr(['for' => 'bs-theme'])>{{ trans('y360.profile.theme_label') }}</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112214312', 'y360-select']) @attr(['id' => 'bs-theme', 'name' => 'theme'])>
                                        @startMarker('reactive', 'scontent-1112214312l1', ['stateKey' => ['themes'], 'type' => 'foreach'])
                                        @foreach($themes as $item)
<option @class([$__VIEW_ID__ . "-scontent-1112214312l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($blogSettings['theme'] === $item['key'])>@startMarker('output', "scontent-1112214312l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-1112214312l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1112214312l1')
                                    </select>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111221432', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112214321']) @attr(['for' => 'bs-font'])>{{ trans('y360.blog_settings.font_label') }}</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112214322', 'y360-select']) @attr(['id' => 'bs-font', 'name' => 'blog_font'])>
                                        @startMarker('reactive', 'scontent-1112214322l1', ['stateKey' => ['fonts'], 'type' => 'foreach'])
                                        @foreach($fonts as $item)
<option @class([$__VIEW_ID__ . "-scontent-1112214322l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($blogSettings['blog_font'] === $item['key'])>@startMarker('output', "scontent-1112214322l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-1112214322l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1112214322l1')
                                    </select>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111221433', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112214331']) @attr(['for' => 'bs-pattern'])>{{ trans('y360.blog_settings.pattern_label') }}</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112214332', 'y360-select']) @attr(['id' => 'bs-pattern', 'name' => 'blog_bg_pattern'])>
                                        @startMarker('reactive', 'scontent-1112214332l1', ['stateKey' => ['patterns'], 'type' => 'foreach'])
                                        @foreach($patterns as $item)
<option @class([$__VIEW_ID__ . "-scontent-1112214332l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($blogSettings['blog_bg_pattern'] === $item['key'])>@startMarker('output', "scontent-1112214332l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-1112214332l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1112214332l1')
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-1112215', 'y360-settings-section'])>
                            <h3 @class([$__VIEW_ID__ . '-scontent-11122151'])>{{ trans('y360.blog_settings.defaults_section') }}</h3>
                            <div @class([$__VIEW_ID__ . '-scontent-11122152', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111221521', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112215211']) @attr(['for' => 'bs-per-page'])>{{ trans('y360.blog_settings.posts_per_page') }}</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112215212', 'y360-select']) @attr(['id' => 'bs-per-page', 'name' => 'posts_per_page'])>
                                        @startMarker('reactive', 'scontent-1112215212l1', ['stateKey' => ['perPageOptions'], 'type' => 'foreach'])
                                        @foreach($perPageOptions as $countOpt)
<option @class([$__VIEW_ID__ . "-scontent-1112215212l11-{$countOpt}"]) @attr(['value' => $countOpt]) @selected($blogSettings['posts_per_page'] === $countOpt)>@startMarker('output', "scontent-1112215212l11o1-{$countOpt}"){{ $countOpt }}@endMarker('output', "scontent-1112215212l11o1-{$countOpt}") bài / trang</option>
@endforeach
@endMarker('reactive', 'scontent-1112215212l1')
                                    </select>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111221522', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112215221']) @attr(['for' => 'bs-visibility'])>{{ trans('y360.blog_settings.default_visibility') }}</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112215222', 'y360-select']) @attr(['id' => 'bs-visibility', 'name' => 'default_visibility'])>
                                        <option @class([$__VIEW_ID__ . '-scontent-11122152221']) @attr(['value' => 'public']) @selected($blogSettings['default_visibility'] === 'public')>{{ trans('y360.blog.visibility_public') }}</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11122152222']) @attr(['value' => 'friends']) @selected($blogSettings['default_visibility'] === 'friends')>{{ trans('y360.blog.visibility_friends') }}</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11122152223']) @attr(['value' => 'family']) @selected($blogSettings['default_visibility'] === 'family')>{{ trans('y360.blog.visibility_family') }}</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11122152224']) @attr(['value' => 'close']) @selected($blogSettings['default_visibility'] === 'close')>{{ trans('y360.blog.visibility_close') }}</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11122152225']) @attr(['value' => 'private']) @selected($blogSettings['default_visibility'] === 'private')>{{ trans('y360.blog.visibility_private') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11122153', 'y360-field']) @attr(['style' => 'display:flex;align-items:center;gap:8px;'])>
                                <input @class([$__VIEW_ID__ . '-scontent-111221531']) @attr(['id' => 'bs-allow-comments', 'type' => 'checkbox', 'name' => 'default_allow_comments', 'value' => '1']) @checked($blogSettings['default_allow_comments'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111221532']) @attr(['for' => 'bs-allow-comments', 'style' => 'margin:0;font-weight:400;'])>{{ trans('y360.blog_settings.default_allow_comments') }}</label>
                            </div>
                        </div>

                        <button @class([$__VIEW_ID__ . '-scontent-1112216', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.blog_settings.save_btn') }}</button>
                    </form>
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-11123']) @attr(['data-studio-panel' => 'layout', 'style' => 'display:none;'])>
                    <div @class([$__VIEW_ID__ . '-scontent-111231', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-1112311'])>5 Mẫu Bố Cục 2–3 Cột (Yahoo! 360° Plus Portal)</h3>
                        <form @class([$__VIEW_ID__ . '-scontent-1112312']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/layout', 'style' => 'display:flex;gap:10px;align-items:center;flex-wrap:wrap;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-11123121']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . '-scontent-11123122']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                            <select @class([$__VIEW_ID__ . '-scontent-11123123', 'y360-select']) @attr(['name' => 'layout_preset', 'aria-label' => 'Mẫu bố cục', 'style' => 'max-width:420px;'])>
                                @startMarker('reactive', 'scontent-11123123l1', ['stateKey' => ['portalLayouts'], 'type' => 'foreach'])
                                @foreach($portalLayouts as $pl)
<option @class([$__VIEW_ID__ . "-scontent-11123123l11-{$pl['key']}"]) @attr(['value' => $pl['key']]) @selected($blogSettings['layout_preset'] === $pl['key'])>@startMarker('output', "scontent-11123123l11o1-{$pl['key']}"){{ $pl['label'] }}@endMarker('output', "scontent-11123123l11o1-{$pl['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-11123123l1')
                            </select>
                            <button @class([$__VIEW_ID__ . '-scontent-11123124', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.portal.save_layout') }}</button>
                            <a @class([$__VIEW_ID__ . '-scontent-11123125', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/'.($blogSettings['blog_slug']).'?edit_layout=1'])>Kéo &amp; Thả trực tiếp trên Blog →</a>
                        </form>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-111232', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-1112321'])>Thêm Module Tự Thiết Kế (@startMarker('output', 'scontent-1112321o1'){{ $customModuleCount }}@endMarker('output', 'scontent-1112321o1') / @startMarker('output', 'scontent-1112321o2'){{ $maxCustomModules }}@endMarker('output', 'scontent-1112321o2'))</h3>
                        <form @class([$__VIEW_ID__ . '-scontent-1112322']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/modules'])>
                            <input @class([$__VIEW_ID__ . '-scontent-11123221']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-11123222', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111232221', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112322211']) @attr(['for' => 'cm-title'])>Tiêu đề Module</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112322212', 'y360-input']) @attr(['id' => 'cm-title', 'name' => 'title', 'required' => true, 'maxlength' => '80', 'placeholder' => 'Ví dụ: Bộ đếm / Tâm sự / Quy định kết bạn'])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111232222', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112322221']) @attr(['for' => 'cm-zone'])>Vùng hiển thị ban đầu</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112322222', 'y360-select']) @attr(['id' => 'cm-zone', 'name' => 'zone'])>
                                        <option @class([$__VIEW_ID__ . '-scontent-11123222221']) @attr(['value' => 'col_right'])>Cột phải</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11123222222']) @attr(['value' => 'col_left'])>Cột trái</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11123222223']) @attr(['value' => 'col_main'])>Cột chính (giữa)</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11123222224']) @attr(['value' => 'top'])>Đầu trang (Top Banner)</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11123222225']) @attr(['value' => 'bottom'])>Cuối trang (Bottom)</option>
                                    </select>
                                </div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11123223', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111232231']) @attr(['for' => 'cm-content'])>Nội dung (lưu an toàn dưới dạng JSON AST)</label>
                                <textarea @class([$__VIEW_ID__ . '-scontent-111232232', 'y360-textarea']) @attr(['id' => 'cm-content', 'name' => 'content_text', 'rows' => '3', 'maxlength' => '10000'])></textarea>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-11123224', 'y360-field']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111232241']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:400;'])>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112322411']) @attr(['type' => 'checkbox', 'name' => 'hide_title', 'value' => '1'])>
                                    <span @class([$__VIEW_ID__ . '-scontent-1112322412'])>{{ trans('y360.portal.hide_title_label') }}</span>
                                </label>
                                <button @class([$__VIEW_ID__ . '-scontent-111232242', 'y360-btn']) @attr(['type' => 'submit'])>+ Thêm Module tự thiết kế</button>
                            </div>
                        </form>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-111233', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-1112331'])>Danh sách các Module hiện có</h3>
                        @startMarker('reactive', 'scontent-111233l1', ['stateKey' => ['portalModules'], 'type' => 'foreach'])
                        @foreach($portalModules as $m)
<div @class([$__VIEW_ID__ . "-scontent-111233l11-{$m['module_key']}", 'y360-post-card'])>
                            <form @class([$__VIEW_ID__ . "-scontent-111233l111-{$m['module_key']}"]) @attr(['method' => 'post', 'action' => '/cai-dat-blog/modules/'.($m['module_key']), 'enctype' => 'multipart/form-data'])>
                                <input @class([$__VIEW_ID__ . "-scontent-111233l1111-{$m['module_key']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-111233l1112-{$m['module_key']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                                <div @class([$__VIEW_ID__ . "-scontent-111233l1113-{$m['module_key']}", 'y360-form-grid-2']) @attr(['style' => 'align-items:end;'])>
                                    <div @class([$__VIEW_ID__ . "-scontent-111233l11131-{$m['module_key']}", 'y360-field']) @attr(['style' => 'margin-bottom:4px;'])>
                                        <label @class([$__VIEW_ID__ . "-scontent-111233l111311-{$m['module_key']}"])>@startMarker('output', "scontent-111233l111311o1-{$m['module_key']}"){{ $m['module_type'] }}@endMarker('output', "scontent-111233l111311o1-{$m['module_key']}") (@startMarker('output', "scontent-111233l111311o2-{$m['module_key']}"){{ $m['module_key'] }}@endMarker('output', "scontent-111233l111311o2-{$m['module_key']}"))</label>
                                        <input @class([$__VIEW_ID__ . "-scontent-111233l111312-{$m['module_key']}", 'y360-input']) @attr(['type' => 'text', 'name' => 'title', 'aria-label' => 'Tên module', 'value' => $m['title'], 'maxlength' => '80'])>
                                    </div>
                                    <div @class([$__VIEW_ID__ . "-scontent-111233l11132-{$m['module_key']}"]) @attr(['style' => 'display:flex;gap:12px;align-items:center;flex-wrap:wrap;padding-bottom:6px;'])>
                                        <label @class([$__VIEW_ID__ . "-scontent-111233l111321-{$m['module_key']}"]) @attr(['style' => 'display:inline-flex;align-items:center;gap:4px;margin:0;font-weight:400;'])>
                                            <input @class([$__VIEW_ID__ . "-scontent-111233l1113211-{$m['module_key']}"]) @attr(['type' => 'hidden', 'name' => 'is_visible', 'value' => '0'])>
                                            <input @class([$__VIEW_ID__ . "-scontent-111233l1113212-{$m['module_key']}"]) @attr(['type' => 'checkbox', 'name' => 'is_visible', 'value' => '1']) @checked($m['is_visible'])>
                                            <span @class([$__VIEW_ID__ . "-scontent-111233l1113213-{$m['module_key']}"])>Hiển thị</span>
                                        </label>
                                        <label @class([$__VIEW_ID__ . "-scontent-111233l111322-{$m['module_key']}"]) @attr(['style' => 'display:inline-flex;align-items:center;gap:4px;margin:0;font-weight:400;'])>
                                            <input @class([$__VIEW_ID__ . "-scontent-111233l1113221-{$m['module_key']}"]) @attr(['type' => 'hidden', 'name' => 'hide_title', 'value' => '0'])>
                                            <input @class([$__VIEW_ID__ . "-scontent-111233l1113222-{$m['module_key']}"]) @attr(['type' => 'checkbox', 'name' => 'hide_title', 'value' => '1']) @checked($m['hide_title'])>
                                            <span @class([$__VIEW_ID__ . "-scontent-111233l1113223-{$m['module_key']}"])>Ẩn tiêu đề</span>
                                        </label>
                                        <button @class([$__VIEW_ID__ . "-scontent-111233l111323-{$m['module_key']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Cập nhật</button>
                                    </div>
                                </div>
                                @startMarker('reactive', "scontent-111233l111r1-{$m['module_key']}", ['stateKey' => [], 'type' => 'if'])
                                @if($m['is_custom'])
<div @class([$__VIEW_ID__ . "-scontent-111233l111r1k11-{$m['module_key']}", 'y360-field']) @attr(['style' => 'margin-top:6px;'])>
                                    <textarea @class([$__VIEW_ID__ . "-scontent-111233l111r1k111-{$m['module_key']}", 'y360-textarea']) @attr(['name' => 'content_text', 'rows' => '2', 'aria-label' => 'Nội dung module'])>{{ $m['content_text'] }}</textarea>
                                </div>
@endif
@endMarker('reactive', "scontent-111233l111r1-{$m['module_key']}")
                            </form>
                            @startMarker('reactive', "scontent-111233l11r1-{$m['module_key']}", ['stateKey' => [], 'type' => 'if'])
                            @if($m['is_custom'])
<form @class([$__VIEW_ID__ . "-scontent-111233l11r1k11-{$m['module_key']}"]) @attr(['method' => 'post', 'action' => '/cai-dat-blog/modules/'.($m['module_key']), 'style' => 'margin-top:6px;'])>
                                <input @class([$__VIEW_ID__ . "-scontent-111233l11r1k111-{$m['module_key']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-111233l11r1k112-{$m['module_key']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . "-scontent-111233l11r1k113-{$m['module_key']}", 'y360-btn', 'y360-btn-danger']) @attr(['type' => 'submit'])>Xóa module này</button>
                            </form>
@endif
@endMarker('reactive', "scontent-111233l11r1-{$m['module_key']}")
                        </div>
@endforeach
@endMarker('reactive', 'scontent-111233l1')
                    </div>
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-11124']) @attr(['data-studio-panel' => 'theme', 'style' => 'display:none;'])>
                    <form @class([$__VIEW_ID__ . '-scontent-111241']) @attr(['id' => 'y360-theme-studio-form', 'method' => 'post', 'action' => '/cai-dat-blog/theme', 'enctype' => 'multipart/form-data'])>
                        <input @class([$__VIEW_ID__ . '-scontent-1112411']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-1112412']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>

                        <div @class([$__VIEW_ID__ . '-scontent-1112413', 'y360-settings-section'])>
                            <h3 @class([$__VIEW_ID__ . '-scontent-11124131'])>Bộ 22 Theme Mẫu &amp; Design Tokens</h3>
                            <div @class([$__VIEW_ID__ . '-scontent-11124132', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111241321', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413211']) @attr(['for' => 'ts-preset'])>Chọn Theme nền (22 mẫu)</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112413212', 'y360-select']) @attr(['id' => 'ts-preset', 'name' => 'base_preset_id'])>
                                        @startMarker('reactive', 'scontent-1112413212l1', ['stateKey' => ['themes'], 'type' => 'foreach'])
                                        @foreach($themes as $t)
<option @class([$__VIEW_ID__ . "-scontent-1112413212l11-{$t['key']}"]) @attr(['value' => $t['key']]) @selected($blogSettings['theme'] === $t['key'])>@startMarker('output', "scontent-1112413212l11o1-{$t['key']}"){{ $t['label'] }}@endMarker('output', "scontent-1112413212l11o1-{$t['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1112413212l1')
                                    </select>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413213']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin-top:6px;font-weight:400;'])>
                                        <input @class([$__VIEW_ID__ . '-scontent-11124132131']) @attr(['type' => 'checkbox', 'name' => 'apply_preset_tokens', 'value' => '1'])>
                                        <span @class([$__VIEW_ID__ . '-scontent-11124132132'])>Ghi đè bảng màu hiện tại bằng màu chuẩn của Theme vừa chọn</span>
                                    </label>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241322', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413221']) @attr(['for' => 'ts-cursor'])>Con trỏ chuột (an toàn nội bộ)</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112413222', 'y360-select']) @attr(['id' => 'ts-cursor', 'name' => 'blog_cursor'])>
                                        @startMarker('reactive', 'scontent-1112413222l1', ['stateKey' => ['cursors'], 'type' => 'foreach'])
                                        @foreach($cursors as $cur)
<option @class([$__VIEW_ID__ . "-scontent-1112413222l11-{$cur['key']}"]) @attr(['value' => $cur['key']]) @selected(($designTokens['blog_cursor'] ?? 'auto') === $cur['key'])>@startMarker('output', "scontent-1112413222l11o1-{$cur['key']}"){{ $cur['label'] }}@endMarker('output', "scontent-1112413222l11o1-{$cur['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1112413222l1')
                                    </select>
                                    <div @class([$__VIEW_ID__ . '-scontent-1112413223']) @attr(['style' => 'margin-top:6px;font-size:12px;'])>
                                        Hoặc tải ảnh con trỏ ≤ 32×32px: <input @class([$__VIEW_ID__ . '-scontent-11124132231', 'y360-input']) @attr(['type' => 'file', 'name' => 'cursor_image', 'accept' => 'image/png,image/gif,image/webp'])>
                                    </div>
                                </div>
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-11124133', 'y360-form-grid-2']) @attr(['style' => 'grid-template-columns:repeat(auto-fit,minmax(160px,1fr));'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111241331', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413311'])>Màu nền Blog</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413312', 'y360-input']) @attr(['type' => 'color', 'name' => 'blog_bg_color', 'value' => $designTokens['blog_bg_color']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241332', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413321'])>Màu tiêu đề Module</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413322', 'y360-input']) @attr(['type' => 'color', 'name' => 'module_title_color', 'value' => $designTokens['module_title_color']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241333', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413331'])>Màu chữ tiêu đề</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413332', 'y360-input']) @attr(['type' => 'color', 'name' => 'module_title_text_color', 'value' => $designTokens['module_title_text_color']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241334', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413341'])>Màu chữ nội dung</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413342', 'y360-input']) @attr(['type' => 'color', 'name' => 'blog_text_color', 'value' => $designTokens['blog_text_color']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241335', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413351'])>Màu liên kết (Link)</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413352', 'y360-input']) @attr(['type' => 'color', 'name' => 'blog_link_color', 'value' => $designTokens['blog_link_color']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241336', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413361'])>Độ mờ hộp (0.35–1.0)</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413362', 'y360-input']) @attr(['type' => 'number', 'step' => '0.05', 'min' => '0.35', 'max' => '1', 'name' => 'module_opacity', 'value' => $designTokens['module_opacity'] ?? 0.96])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241337', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413371'])>Làm mờ kính (Blur px)</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413372', 'y360-input']) @attr(['type' => 'number', 'min' => '0', 'max' => '20', 'name' => 'module_backdrop_blur', 'value' => $designTokens['blur_px']])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241338', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413381'])>Kiểu ảnh nền</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112413382', 'y360-select']) @attr(['name' => 'blog_bg_attachment'])>
                                        <option @class([$__VIEW_ID__ . '-scontent-11124133821']) @attr(['value' => 'scroll']) @selected(($designTokens['blog_bg_attachment'] ?? 'scroll') === 'scroll')>Cuộn theo trang</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11124133822']) @attr(['value' => 'fixed']) @selected(($designTokens['blog_bg_attachment'] ?? 'scroll') === 'fixed')>Cố định (Fixed)</option>
                                    </select>
                                </div>
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-11124134', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111241341', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413411'])>Tải ảnh nền trang Blog (tối đa 5MB)</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112413412', 'y360-input']) @attr(['type' => 'file', 'name' => 'bg_image', 'accept' => 'image/*'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112413413']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin-top:4px;font-weight:400;'])>
                                        <input @class([$__VIEW_ID__ . '-scontent-11124134131']) @attr(['type' => 'checkbox', 'name' => 'remove_bg_image', 'value' => '1'])>
                                        <span @class([$__VIEW_ID__ . '-scontent-11124134132'])>Xóa ảnh nền hiện tại</span>
                                    </label>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111241342', 'y360-live-preview-box']) @attr(['id' => 'y360-live-preview-box'])>
                                    <div @class([$__VIEW_ID__ . '-scontent-1112413421', 'y360-preview-card'])>
                                        <div @class([$__VIEW_ID__ . '-scontent-11124134211', 'y360-preview-head'])>Xem trước trực tiếp (Live Preview)</div>
                                        <div @class([$__VIEW_ID__ . '-scontent-11124134212', 'y360-preview-body'])>
                                            Văn bản mẫu trên trang Blog 360° Plus và <a @class([$__VIEW_ID__ . '-scontent-111241342121']) @attr(['href' => '#preview'])>liên kết thử nghiệm</a>.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button @class([$__VIEW_ID__ . '-scontent-11124135', 'y360-btn']) @attr(['type' => 'submit'])>Lưu Theme &amp; Design Tokens</button>
                        </div>
                    </form>
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-11125']) @attr(['data-studio-panel' => 'css', 'style' => 'display:none;'])>
                    <form @class([$__VIEW_ID__ . '-scontent-111251']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/theme'])>
                        <input @class([$__VIEW_ID__ . '-scontent-1112511']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-1112512']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                        <input @class([$__VIEW_ID__ . '-scontent-1112513']) @attr(['type' => 'hidden', 'name' => 'base_preset_id', 'value' => $blogSettings['theme']])>

                        <div @class([$__VIEW_ID__ . '-scontent-1112514', 'y360-settings-section'])>
                            <h3 @class([$__VIEW_ID__ . '-scontent-11125141'])>Trình soạn thảo Custom CSS Sandbox (Lọc AST + @scope + Prefixing)</h3>
                            <p @class([$__VIEW_ID__ . '-scontent-11125142']) @attr(['style' => 'font-size:12px;color:var(--y360-muted);'])>
                                Hỗ trợ các bộ chọn chuẩn Yahoo! 360° Plus: <code @class([$__VIEW_ID__ . '-scontent-111251421'])>BODY.blog_my</code>, <code @class([$__VIEW_ID__ . '-scontent-111251422'])>BODY.guestbook</code>, <code @class([$__VIEW_ID__ . '-scontent-111251423'])>BODY.profile_view</code>,
                                <code @class([$__VIEW_ID__ . '-scontent-111251424'])>#yblogtitle</code>, <code @class([$__VIEW_ID__ . '-scontent-111251425'])>.ycntmod</code>, <code @class([$__VIEW_ID__ . '-scontent-111251426'])>.ycntmod .rctop</code>, <code @class([$__VIEW_ID__ . '-scontent-111251427'])>.ycntmod .mbd</code>,
                                <code @class([$__VIEW_ID__ . '-scontent-111251428'])>#folder .bd</code>, <code @class([$__VIEW_ID__ . '-scontent-111251429'])>#calendar .bd</code>, <code @class([$__VIEW_ID__ . '-scontent-11125142e10_'])>#comment_new .bd</code>.
                                Bộ lọc AST tự động chặn <code @class([$__VIEW_ID__ . '-scontent-11125142e11_'])>@import</code>, <code @class([$__VIEW_ID__ . '-scontent-11125142e12_'])>@font-face</code>, bộ chọn thuộc tính rò rỉ dữ liệu, <code @class([$__VIEW_ID__ . '-scontent-11125142e13_'])>expression()</code>, <code @class([$__VIEW_ID__ . '-scontent-11125142e14_'])>url()</code> ngoài miền nội bộ và tự động cô lập bằng <code @class([$__VIEW_ID__ . '-scontent-11125142e15_'])>@scope</code>.
                            </p>
                            <div @class([$__VIEW_ID__ . '-scontent-11125143', 'y360-field'])>
                                <p @class([$__VIEW_ID__ . '-scontent-111251431'])>Chưa biết bắt đầu từ đâu? <a @class([$__VIEW_ID__ . '-scontent-1112514311']) @attr(['href' => '/huong-dan-css'])>Hướng dẫn thiết kế blog</a> (tải được tệp .md để nhờ AI) · <a @class([$__VIEW_ID__ . '-scontent-1112514312']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a></p>
                                <label @class([$__VIEW_ID__ . '-scontent-111251432']) @attr(['for' => 'raw-custom-css'])>Mã Custom CSS (tối đa 32 KB)</label>
                                <textarea @class([$__VIEW_ID__ . '-scontent-111251433', 'y360-textarea']) @attr(['id' => 'raw-custom-css', 'style' => 'font-family:monospace;', 'name' => 'raw_custom_css', 'rows' => '10'])>{{ $rawCustomCss }}</textarea>
                            </div>
                            <button @class([$__VIEW_ID__ . '-scontent-11125144', 'y360-btn']) @attr(['type' => 'submit'])>Kiểm duyệt AST &amp; Lưu Custom CSS</button>
                        </div>

                        @startMarker('reactive', 'scontent-111251r1', ['stateKey' => ['sanitizedCssPreview'], 'type' => 'if'])
                        @if($sanitizedCssPreview !== '')
<div @class([$__VIEW_ID__ . '-scontent-111251r1k11', 'y360-settings-section'])>
                            <h3 @class([$__VIEW_ID__ . '-scontent-111251r1k111'])>CSS đã làm sạch &amp; cô lập đang phát hành</h3>
                            <pre @class([$__VIEW_ID__ . '-scontent-111251r1k112', 'y360-code-preview'])>@startMarker('output', 'scontent-111251r1k112o1'){{ $sanitizedCssPreview }}@endMarker('output', 'scontent-111251r1k112o1')</pre>
                        </div>
@endif
@endMarker('reactive', 'scontent-111251r1')
                    </form>
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-11126']) @attr(['data-studio-panel' => 'audio', 'style' => 'display:none;'])>
                    <div @class([$__VIEW_ID__ . '-scontent-111261', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-1112611'])>Trình phát nhạc nền bền vững hậu-Flash (Opt-In Ambient Dock)</h3>
                        <form @class([$__VIEW_ID__ . '-scontent-1112612']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/audio', 'enctype' => 'multipart/form-data'])>
                            <input @class([$__VIEW_ID__ . '-scontent-11126121']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . '-scontent-11126122']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>

                            <div @class([$__VIEW_ID__ . '-scontent-11126123', 'y360-field']) @attr(['style' => 'display:flex;gap:16px;flex-wrap:wrap;'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111261231']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;'])>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112612311']) @attr(['type' => 'checkbox', 'name' => 'audio_enabled', 'value' => '1']) @checked($audioConfig['enabled'])>
                                    <span @class([$__VIEW_ID__ . '-scontent-1112612312'])>Bật trình phát nhạc xuyên trang trên Blog</span>
                                </label>
                                <label @class([$__VIEW_ID__ . '-scontent-111261232']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:400;'])>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112612321']) @attr(['type' => 'checkbox', 'name' => 'audio_autoplay_opt_in', 'value' => '1']) @checked($audioConfig['autoplay_opt_in'])>
                                    <span @class([$__VIEW_ID__ . '-scontent-1112612322'])>Thử phát khi trình duyệt cho phép (HTML5 Audio)</span>
                                </label>
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-11126124', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111261241', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112612411']) @attr(['for' => 'au-provider'])>Nguồn nhạc (4 bộ chuyển đổi hợp pháp)</label>
                                    <select @class([$__VIEW_ID__ . '-scontent-1112612412', 'y360-select']) @attr(['id' => 'au-provider', 'name' => 'audio_provider'])>
                                        <option @class([$__VIEW_ID__ . '-scontent-11126124121']) @attr(['value' => 'none']) @selected($audioConfig['provider'] === 'none')>-- Tắt --</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11126124122']) @attr(['value' => 'upload']) @selected($audioConfig['provider'] === 'upload')>Tải tệp MP3/OGG/WAV (HTML5 Audio + Visualizer)</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11126124123']) @attr(['value' => 'spotify']) @selected($audioConfig['provider'] === 'spotify')>Spotify Official Embed (open.spotify.com)</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11126124124']) @attr(['value' => 'soundcloud']) @selected($audioConfig['provider'] === 'soundcloud')>SoundCloud Widget (soundcloud.com)</option>
                                        <option @class([$__VIEW_ID__ . '-scontent-11126124125']) @attr(['value' => 'youtube']) @selected($audioConfig['provider'] === 'youtube')>YouTube IFrame API (khung ≥ 220×200px)</option>
                                    </select>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111261242', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112612421']) @attr(['for' => 'au-url'])>Liên kết Spotify / SoundCloud / YouTube hoặc URL nội bộ</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112612422', 'y360-input']) @attr(['id' => 'au-url', 'type' => 'text', 'name' => 'audio_url', 'value' => $audioConfig['source_url'], 'placeholder' => 'https://open.spotify.com/track/...'])>
                                </div>
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-11126125', 'y360-form-grid-2'])>
                                <div @class([$__VIEW_ID__ . '-scontent-111261251', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112612511']) @attr(['for' => 'au-title'])>Tên bài hát</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112612512', 'y360-input']) @attr(['id' => 'au-title', 'type' => 'text', 'name' => 'audio_title', 'value' => $audioConfig['title'], 'maxlength' => '120'])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-111261252', 'y360-field'])>
                                    <label @class([$__VIEW_ID__ . '-scontent-1112612521']) @attr(['for' => 'au-artist'])>Nghệ sĩ</label>
                                    <input @class([$__VIEW_ID__ . '-scontent-1112612522', 'y360-input']) @attr(['id' => 'au-artist', 'type' => 'text', 'name' => 'audio_artist', 'value' => $audioConfig['artist'], 'maxlength' => '80'])>
                                </div>
                            </div>

                            <div @class([$__VIEW_ID__ . '-scontent-11126126', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-111261261']) @attr(['for' => 'au-file'])>Hoặc tải tệp âm thanh từ máy (MP3/OGG/WAV/M4A, tối đa 15MB, kiểm tra Magic Bytes)</label>
                                <input @class([$__VIEW_ID__ . '-scontent-111261262', 'y360-input']) @attr(['id' => 'au-file', 'type' => 'file', 'name' => 'audio_file', 'accept' => 'audio/*'])>
                            </div>

                            <button @class([$__VIEW_ID__ . '-scontent-11126127', 'y360-btn']) @attr(['type' => 'submit'])>Lưu cấu hình Nhạc nền</button>
                        </form>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-111262', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-1112621'])>Thư mục phân loại bài viết (Folders)</h3>
                        <form @class([$__VIEW_ID__ . '-scontent-1112622']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/folders', 'style' => 'display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-11126221']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . '-scontent-11126222', 'y360-input']) @attr(['style' => 'max-width:240px;', 'type' => 'text', 'name' => 'name', 'required' => true, 'maxlength' => '80', 'placeholder' => 'Tên thư mục mới (vd: Nhật ký)'])>
                            <input @class([$__VIEW_ID__ . '-scontent-11126223', 'y360-input']) @attr(['style' => 'flex:1;min-width:180px;', 'type' => 'text', 'name' => 'description', 'maxlength' => '255', 'placeholder' => 'Mô tả ngắn (không bắt buộc)'])>
                            <button @class([$__VIEW_ID__ . '-scontent-11126224', 'y360-btn']) @attr(['type' => 'submit'])>+ Tạo thư mục</button>
                        </form>

                        @startMarker('reactive', 'scontent-111262r1', ['stateKey' => ['folders'], 'type' => 'if'])
                        @if(count($folders) === 0)
<p @class([$__VIEW_ID__ . '-scontent-111262r1k11']) @attr(['style' => 'color:var(--y360-muted);'])>Chưa có thư mục nào.</p>
@endif
@endMarker('reactive', 'scontent-111262r1')
                        @startMarker('reactive', 'scontent-111262l2', ['stateKey' => ['folders'], 'type' => 'foreach'])
                        @foreach($folders as $f)
<div @class([$__VIEW_ID__ . "-scontent-111262l21-{$f['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px dashed var(--y360-border);'])>
                            <div @class([$__VIEW_ID__ . "-scontent-111262l211-{$f['id']}"])><strong @class([$__VIEW_ID__ . "-scontent-111262l2111-{$f['id']}"])>📁 @startMarker('output', "scontent-111262l2111o1-{$f['id']}"){{ $f['name'] }}@endMarker('output', "scontent-111262l2111o1-{$f['id']}")</strong> <small @class([$__VIEW_ID__ . "-scontent-111262l2112-{$f['id']}"]) @attr(['style' => 'color:var(--y360-muted);'])>(@startMarker('output', "scontent-111262l2112o1-{$f['id']}"){{ $f['slug'] }}@endMarker('output', "scontent-111262l2112o1-{$f['id']}"))</small></div>
                            <form @class([$__VIEW_ID__ . "-scontent-111262l212-{$f['id']}"]) @attr(['method' => 'post', 'action' => '/cai-dat-blog/folders/'.($f['id'])])>
                                <input @class([$__VIEW_ID__ . "-scontent-111262l2121-{$f['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-111262l2122-{$f['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . "-scontent-111262l2123-{$f['id']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa</button>
                            </form>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-111262l2')
                    </div>
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-11127']) @attr(['data-studio-panel' => 'export', 'style' => 'display:none;'])>
                    <div @class([$__VIEW_ID__ . '-scontent-111271', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-1112711'])>{{ trans('y360.portal.export_heading') }}</h3>
                        <p @class([$__VIEW_ID__ . '-scontent-1112712'])>{{ trans('y360.portal.export_desc') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1112713', 'y360-btn']) @attr(['href' => '/cai-dat-blog/export'])>⬇ {{ trans('y360.portal.export_btn') }}</a>
                    </div>
                </div>
            </div>
        </section>
        </div>
        </div>
    @endblock
