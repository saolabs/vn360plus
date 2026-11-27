@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $blogSettings =  [], $themes =  [], $layouts =  [], $fonts =  [], $patterns =  [], $perPageOptions =  [5, 10, 15, 20])
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.blog_settings.title') . ' — Yahoo 360')
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-settings-tabs'])>
            <a @class([$__VIEW_ID__ . '-scontent-11', 'y360-tab-link']) @attr(['href' => '/cai-dat'])>{{ trans('y360.blog_settings.tab_profile') }}</a>
            <a @class([$__VIEW_ID__ . '-scontent-12', 'y360-tab-link', 'is-active']) @attr(['href' => '/cai-dat-blog'])>{{ trans('y360.blog_settings.tab_blog') }}</a>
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
                <span @class([$__VIEW_ID__ . '-scontent-211'])>{{ trans('y360.blog_settings.title') }}</span>
                @startMarker('reactive', 'scontent-21r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                @if($blogSettings['is_plus'])
<span @class([$__VIEW_ID__ . '-scontent-21r1k11', 'y360-badge'])>{{ trans('y360.profile.plus_badge') }}</span>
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

                <form @class([$__VIEW_ID__ . '-scontent-221']) @attr(['method' => 'post', 'action' => '/cai-dat-blog', 'enctype' => 'multipart/form-data'])>
                    <input @class([$__VIEW_ID__ . '-scontent-2211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-scontent-2212']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>

                    <div @class([$__VIEW_ID__ . '-scontent-2213', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-22131'])>{{ trans('y360.blog_settings.identity_section') }}</h3>
                        <div @class([$__VIEW_ID__ . '-scontent-22132', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-221321']) @attr(['for' => 'bs-title'])>{{ trans('y360.blog_settings.blog_title_label') }}</label>
                            <input @class([$__VIEW_ID__ . '-scontent-221322', 'y360-input']) @attr(['id' => 'bs-title', 'type' => 'text', 'name' => 'blog_title', 'value' => $blogSettings['blog_title'], 'maxlength' => '120', 'placeholder' => trans('y360.blog_settings.blog_title_placeholder')])>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-22133', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-221331']) @attr(['for' => 'bs-desc'])>{{ trans('y360.blog_settings.blog_desc_label') }}</label>
                            <input @class([$__VIEW_ID__ . '-scontent-221332', 'y360-input']) @attr(['id' => 'bs-desc', 'type' => 'text', 'name' => 'blog_description', 'value' => $blogSettings['blog_description'], 'maxlength' => '300'])>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-22134', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-221341']) @attr(['for' => 'bs-sig'])>{{ trans('y360.blog_settings.blog_signature_label') }}</label>
                            <textarea @class([$__VIEW_ID__ . '-scontent-221342', 'y360-textarea']) @attr(['id' => 'bs-sig', 'name' => 'blog_signature', 'rows' => '2', 'maxlength' => '300'])>{{ $blogSettings['blog_signature'] }}</textarea>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-22135', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-221351']) @attr(['for' => 'bs-header'])>{{ trans('y360.profile.header_image_label') }}</label>
                            @startMarker('reactive', 'scontent-22135r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                            @if($blogSettings['header_image_url'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-22135r1k11']) @attr(['style' => 'margin-bottom:8px;'])>
                                <div @class([$__VIEW_ID__ . '-scontent-22135r1k111', 'y360-profile-cover']) @attr(['style' => 'height:110px;background-image:url(\''.($blogSettings['header_image_url']).'\')'])></div>
                                <label @class([$__VIEW_ID__ . '-scontent-22135r1k112']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;font-weight:400;'])>
                                    <input @class([$__VIEW_ID__ . '-scontent-22135r1k1121']) @attr(['type' => 'checkbox', 'name' => 'remove_header_image', 'value' => '1'])>
                                    <span @class([$__VIEW_ID__ . '-scontent-22135r1k1122'])>{{ trans('y360.blog_settings.remove_header') }}</span>
                                </label>
                            </div>
@endif
@endMarker('reactive', 'scontent-22135r1')
                            <input @class([$__VIEW_ID__ . '-scontent-221352', 'y360-input']) @attr(['id' => 'bs-header', 'type' => 'file', 'name' => 'header_image', 'accept' => 'image/*'])>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-2214', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-22141'])>{{ trans('y360.blog_settings.appearance_section') }}</h3>
                        <div @class([$__VIEW_ID__ . '-scontent-22142', 'y360-field']) @attr(['style' => 'display:flex;align-items:center;gap:8px;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-221421']) @attr(['id' => 'bs-plus', 'type' => 'checkbox', 'name' => 'is_plus', 'value' => '1']) @checked($blogSettings['is_plus'])>
                            <label @class([$__VIEW_ID__ . '-scontent-221422']) @attr(['for' => 'bs-plus', 'style' => 'margin:0;'])>{{ trans('y360.blog_settings.plus_toggle') }}</label>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-22143', 'y360-form-grid-2'])>
                            <div @class([$__VIEW_ID__ . '-scontent-221431', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2214311']) @attr(['for' => 'bs-theme'])>{{ trans('y360.profile.theme_label') }}</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2214312', 'y360-select']) @attr(['id' => 'bs-theme', 'name' => 'theme'])>
                                    @startMarker('reactive', 'scontent-2214312l1', ['stateKey' => ['themes'], 'type' => 'foreach'])
                                    @foreach($themes as $item)
<option @class([$__VIEW_ID__ . "-scontent-2214312l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($blogSettings['theme'] === $item['key'])>@startMarker('output', "scontent-2214312l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-2214312l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-2214312l1')
                                </select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221432', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2214321']) @attr(['for' => 'bs-layout'])>{{ trans('y360.blog_settings.layout_label') }}</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2214322', 'y360-select']) @attr(['id' => 'bs-layout', 'name' => 'blog_layout'])>
                                    @startMarker('reactive', 'scontent-2214322l1', ['stateKey' => ['layouts'], 'type' => 'foreach'])
                                    @foreach($layouts as $item)
<option @class([$__VIEW_ID__ . "-scontent-2214322l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($blogSettings['blog_layout'] === $item['key'])>@startMarker('output', "scontent-2214322l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-2214322l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-2214322l1')
                                </select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221433', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2214331']) @attr(['for' => 'bs-font'])>{{ trans('y360.blog_settings.font_label') }}</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2214332', 'y360-select']) @attr(['id' => 'bs-font', 'name' => 'blog_font'])>
                                    @startMarker('reactive', 'scontent-2214332l1', ['stateKey' => ['fonts'], 'type' => 'foreach'])
                                    @foreach($fonts as $item)
<option @class([$__VIEW_ID__ . "-scontent-2214332l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($blogSettings['blog_font'] === $item['key'])>@startMarker('output', "scontent-2214332l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-2214332l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-2214332l1')
                                </select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221434', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2214341']) @attr(['for' => 'bs-pattern'])>{{ trans('y360.blog_settings.pattern_label') }}</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2214342', 'y360-select']) @attr(['id' => 'bs-pattern', 'name' => 'blog_bg_pattern'])>
                                    @startMarker('reactive', 'scontent-2214342l1', ['stateKey' => ['patterns'], 'type' => 'foreach'])
                                    @foreach($patterns as $item)
<option @class([$__VIEW_ID__ . "-scontent-2214342l11-{$item['key']}"]) @attr(['value' => $item['key']]) @selected($blogSettings['blog_bg_pattern'] === $item['key'])>@startMarker('output', "scontent-2214342l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "scontent-2214342l11o1-{$item['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-2214342l1')
                                </select>
                            </div>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-2215', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-22151'])>{{ trans('y360.blog_settings.modules_section') }}</h3>
                        <div @class([$__VIEW_ID__ . '-scontent-22152', 'y360-form-grid-2']) @attr(['style' => 'margin-bottom:12px;'])>
                            <label @class([$__VIEW_ID__ . '-scontent-221521', 'y360-check-row'])><input @class([$__VIEW_ID__ . '-scontent-2215211']) @attr(['type' => 'checkbox', 'name' => 'show_blast', 'value' => '1']) @checked($blogSettings['show_blast'])> <span @class([$__VIEW_ID__ . '-scontent-2215212'])>{{ trans('y360.blog_settings.show_blast') }}</span></label>
                            <label @class([$__VIEW_ID__ . '-scontent-221522', 'y360-check-row'])><input @class([$__VIEW_ID__ . '-scontent-2215221']) @attr(['type' => 'checkbox', 'name' => 'show_about', 'value' => '1']) @checked($blogSettings['show_about'])> <span @class([$__VIEW_ID__ . '-scontent-2215222'])>{{ trans('y360.blog_settings.show_about') }}</span></label>
                            <label @class([$__VIEW_ID__ . '-scontent-221523', 'y360-check-row'])><input @class([$__VIEW_ID__ . '-scontent-2215231']) @attr(['type' => 'checkbox', 'name' => 'show_friends', 'value' => '1']) @checked($blogSettings['show_friends'])> <span @class([$__VIEW_ID__ . '-scontent-2215232'])>{{ trans('y360.blog_settings.show_friends') }}</span></label>
                            <label @class([$__VIEW_ID__ . '-scontent-221524', 'y360-check-row'])><input @class([$__VIEW_ID__ . '-scontent-2215241']) @attr(['type' => 'checkbox', 'name' => 'show_visitors', 'value' => '1']) @checked($blogSettings['show_visitors'])> <span @class([$__VIEW_ID__ . '-scontent-2215242'])>{{ trans('y360.blog_settings.show_visitors') }}</span></label>
                            <label @class([$__VIEW_ID__ . '-scontent-221525', 'y360-check-row'])><input @class([$__VIEW_ID__ . '-scontent-2215251']) @attr(['type' => 'checkbox', 'name' => 'show_lists', 'value' => '1']) @checked($blogSettings['show_lists'])> <span @class([$__VIEW_ID__ . '-scontent-2215252'])>{{ trans('y360.blog_settings.show_lists') }}</span></label>
                            <label @class([$__VIEW_ID__ . '-scontent-221526', 'y360-check-row'])><input @class([$__VIEW_ID__ . '-scontent-2215261']) @attr(['type' => 'checkbox', 'name' => 'show_tags', 'value' => '1']) @checked($blogSettings['show_tags'])> <span @class([$__VIEW_ID__ . '-scontent-2215262'])>{{ trans('y360.blog_settings.show_tags') }}</span></label>
                            <label @class([$__VIEW_ID__ . '-scontent-221527', 'y360-check-row'])><input @class([$__VIEW_ID__ . '-scontent-2215271']) @attr(['type' => 'checkbox', 'name' => 'show_custom_box', 'value' => '1']) @checked($blogSettings['show_custom_box'])> <span @class([$__VIEW_ID__ . '-scontent-2215272'])>{{ trans('y360.blog_settings.show_custom_box') }}</span></label>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-22153', 'y360-form-grid-2'])>
                            <div @class([$__VIEW_ID__ . '-scontent-221531', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2215311']) @attr(['for' => 'bs-custom-title'])>{{ trans('y360.blog_settings.custom_box_title') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-2215312', 'y360-input']) @attr(['id' => 'bs-custom-title', 'type' => 'text', 'name' => 'custom_box_title', 'value' => $blogSettings['custom_box_title'], 'maxlength' => '80'])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221532', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2215321']) @attr(['for' => 'bs-music-title'])>{{ trans('y360.blog_settings.music_title') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-2215322', 'y360-input']) @attr(['id' => 'bs-music-title', 'type' => 'text', 'name' => 'music_title', 'value' => $blogSettings['music_title'], 'maxlength' => '120', 'placeholder' => 'Ví dụ: Em Còn Nhớ Hay Đã Quên - Trịnh Công Sơn'])>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-22154', 'y360-form-grid-2'])>
                            <div @class([$__VIEW_ID__ . '-scontent-221541', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2215411']) @attr(['for' => 'bs-custom-content'])>{{ trans('y360.blog_settings.custom_box_content') }}</label>
                                <textarea @class([$__VIEW_ID__ . '-scontent-2215412', 'y360-textarea']) @attr(['id' => 'bs-custom-content', 'name' => 'custom_box_content', 'rows' => '3', 'maxlength' => '1000'])>{{ $blogSettings['custom_box_content'] }}</textarea>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221542', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2215421']) @attr(['for' => 'bs-music-url'])>{{ trans('y360.blog_settings.music_url') }}</label>
                                <input @class([$__VIEW_ID__ . '-scontent-2215422', 'y360-input']) @attr(['id' => 'bs-music-url', 'type' => 'url', 'name' => 'music_url', 'value' => $blogSettings['music_url'], 'maxlength' => '500', 'placeholder' => 'https://...'])>
                            </div>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-2216', 'y360-settings-section'])>
                        <h3 @class([$__VIEW_ID__ . '-scontent-22161'])>{{ trans('y360.blog_settings.defaults_section') }}</h3>
                        <div @class([$__VIEW_ID__ . '-scontent-22162', 'y360-form-grid-2'])>
                            <div @class([$__VIEW_ID__ . '-scontent-221621', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2216211']) @attr(['for' => 'bs-per-page'])>{{ trans('y360.blog_settings.posts_per_page') }}</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2216212', 'y360-select']) @attr(['id' => 'bs-per-page', 'name' => 'posts_per_page'])>
                                    @startMarker('reactive', 'scontent-2216212l1', ['stateKey' => ['perPageOptions'], 'type' => 'foreach'])
                                    @foreach($perPageOptions as $countOpt)
<option @class([$__VIEW_ID__ . "-scontent-2216212l11-{$countOpt}"]) @attr(['value' => $countOpt]) @selected($blogSettings['posts_per_page'] === $countOpt)>@startMarker('output', "scontent-2216212l11o1-{$countOpt}"){{ $countOpt }}@endMarker('output', "scontent-2216212l11o1-{$countOpt}") bài / trang</option>
@endforeach
@endMarker('reactive', 'scontent-2216212l1')
                                </select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-221622', 'y360-field'])>
                                <label @class([$__VIEW_ID__ . '-scontent-2216221']) @attr(['for' => 'bs-visibility'])>{{ trans('y360.blog_settings.default_visibility') }}</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2216222', 'y360-select']) @attr(['id' => 'bs-visibility', 'name' => 'default_visibility'])>
                                    <option @class([$__VIEW_ID__ . '-scontent-22162221']) @attr(['value' => 'public']) @selected($blogSettings['default_visibility'] === 'public')>{{ trans('y360.blog.visibility_public') }}</option>
                                    <option @class([$__VIEW_ID__ . '-scontent-22162222']) @attr(['value' => 'friends']) @selected($blogSettings['default_visibility'] === 'friends')>{{ trans('y360.blog.visibility_friends') }}</option>
                                    <option @class([$__VIEW_ID__ . '-scontent-22162223']) @attr(['value' => 'private']) @selected($blogSettings['default_visibility'] === 'private')>{{ trans('y360.blog.visibility_private') }}</option>
                                </select>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-22163', 'y360-field']) @attr(['style' => 'display:flex;align-items:center;gap:8px;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-221631']) @attr(['id' => 'bs-allow-comments', 'type' => 'checkbox', 'name' => 'default_allow_comments', 'value' => '1']) @checked($blogSettings['default_allow_comments'])>
                            <label @class([$__VIEW_ID__ . '-scontent-221632']) @attr(['for' => 'bs-allow-comments', 'style' => 'margin:0;font-weight:400;'])>{{ trans('y360.blog_settings.default_allow_comments') }}</label>
                        </div>
                    </div>

                    <button @class([$__VIEW_ID__ . '-scontent-2217', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.blog_settings.save_btn') }}</button>
                </form>
            </div>
        </section>
    @endblock
