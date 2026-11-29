@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $pageContext =  'home', $blog =  [], $layoutSchema =  [], $zones =  [], $layoutPresets =  [], $canUndoLayout =  false, $audioConfig =  [], $owner =  [], $blogSettings =  [], $latestBlast =  [], $posts =  [], $friends =  [], $visitors =  [], $lists =  [], $tags =  [], $folders =  [], $calendar =  [], $recentComments =  [], $guestbookEntries =  [], $photos =  [], $moodStrip =  [], $favoriteBlogs =  [], $relationship =  [], $ownerOnline =  false, $isFavorite =  false, $isOwner =  false, $preview =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', $blogSettings['blog_title'] . ' — ' . $__site['general']['website_name'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-blog-canvas', 'y360-font-'.($blogSettings['blog_font']), 'y360-pattern-'.($blogSettings['blog_bg_pattern']), 'y360-preset-'.($blog['layout_preset']), 'y360-layout-'.($blogSettings['blog_layout'])]) @attr(['id' => 'blog-canvas', 'data-blog-id' => $blog['id'], 'data-blog-slug' => $blog['slug'], 'data-blog-title' => $blogSettings['blog_title'], 'data-page-context' => $pageContext, 'data-layout-preset' => $blog['layout_preset'], 'data-theme-css-url' => $blog['css_url'], 'data-audio-config' => json_encode($audioConfig), 'data-is-owner' => $isOwner ? '1' : '0'])>
            @startMarker('reactive', 'scontent-1r1', ['stateKey' => ['preview'], 'type' => 'if'])
            @if(count($preview) > 0)
<div @class([$__VIEW_ID__ . '-scontent-1r1k11', 'y360-preview-bar', 'platform-protected-island']) @attr(['role' => 'status'])>
                <span @class([$__VIEW_ID__ . '-scontent-1r1k111'])><strong @class([$__VIEW_ID__ . '-scontent-1r1k1111'])>Đang xem thử: @startMarker('output', 'scontent-1r1k1111o1'){{ $preview['name'] }}@endMarker('output', 'scontent-1r1k1111o1').</strong> Chỉ bạn thấy, chưa lưu gì vào blog.</span>
                <button @class([$__VIEW_ID__ . '-scontent-1r1k112', 'y360-btn']) @attr(['type' => 'button', 'data-copy' => '#y360-preview-css'])>Sao chép CSS</button>
                @startMarker('reactive', 'scontent-1r1k11r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
                @if($isOwner)
<a @class([$__VIEW_ID__ . '-scontent-1r1k11r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat-blog#tab-css'])>Mở trang soạn CSS</a>
@endif
@endMarker('reactive', 'scontent-1r1k11r1')
                <a @class([$__VIEW_ID__ . '-scontent-1r1k113', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a>
                <a @class([$__VIEW_ID__ . '-scontent-1r1k114', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $blog['home_url']])>Thoát xem thử</a>
                @startMarker('reactive', 'scontent-1r1k11r2', ['stateKey' => ['preview'], 'type' => 'if'])
                @if(count($preview['warnings'] ?? []) > 0)
<ul @class([$__VIEW_ID__ . '-scontent-1r1k11r2k11', 'y360-preview-warnings'])>
                    @startMarker('reactive', 'scontent-1r1k11r2k11l1', ['stateKey' => ['preview'], 'type' => 'foreach'])
                    @foreach($preview['warnings'] ?? [] as $warning)
<li @class([$__VIEW_ID__ . "-scontent-1r1k11r2k11l11-{$warning}"])>@startMarker('output', "scontent-1r1k11r2k11l11o1-{$warning}"){{ $warning }}@endMarker('output', "scontent-1r1k11r2k11l11o1-{$warning}")</li>
@endforeach
@endMarker('reactive', 'scontent-1r1k11r2k11l1')
                </ul>
@endif
@endMarker('reactive', 'scontent-1r1k11r2')
                <textarea @class([$__VIEW_ID__ . '-scontent-1r1k115']) @attr(['id' => 'y360-preview-css', 'hidden' => true, 'readonly' => true, 'aria-label' => 'CSS đang xem thử'])>{{ $preview['css'] }}</textarea>
            </div>
@endif
@endMarker('reactive', 'scontent-1r1')

            @startMarker('reactive', 'scontent-1r2', ['stateKey' => ['isOwner'], 'type' => 'if'])
            @if($isOwner)
<div @class([$__VIEW_ID__ . '-scontent-1r2k11', 'y360-layout-toolbar', 'platform-protected-island']) @attr(['id' => 'y360-layout-toolbar'])>
                <strong @class([$__VIEW_ID__ . '-scontent-1r2k111'])>Chế độ Bố trí (Kéo &amp; Thả thanh tiêu đề module):</strong>
                <select @class([$__VIEW_ID__ . '-scontent-1r2k112', 'y360-select']) @attr(['id' => 'y360-edit-preset-select', 'style' => 'width:auto;'])>
                    @startMarker('reactive', 'scontent-1r2k112l1', ['stateKey' => ['layoutPresets'], 'type' => 'foreach'])
                    @foreach($layoutPresets as $p)
<option @class([$__VIEW_ID__ . "-scontent-1r2k112l11-{$p['key']}"]) @attr(['value' => $p['key']]) @selected($blog['layout_preset'] === $p['key'])>@startMarker('output', "scontent-1r2k112l11o1-{$p['key']}"){{ $p['label'] }}@endMarker('output', "scontent-1r2k112l11o1-{$p['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1r2k112l1')
                </select>
                <button @class([$__VIEW_ID__ . '-scontent-1r2k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'button', 'id' => 'y360-layout-undo-local'])>↶ Hoàn tác bước vừa sửa</button>
                @startMarker('reactive', 'scontent-1r2k11r1', ['stateKey' => ['canUndoLayout'], 'type' => 'if'])
                @if($canUndoLayout)
<form @class([$__VIEW_ID__ . '-scontent-1r2k11r1k11']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/layout/undo', 'style' => 'display:inline;'])>
                    <input @class([$__VIEW_ID__ . '-scontent-1r2k11r1k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <button @class([$__VIEW_ID__ . '-scontent-1r2k11r1k112', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.portal.undo_layout') }}</button>
                </form>
@endif
@endMarker('reactive', 'scontent-1r2k11r1')
                <button @class([$__VIEW_ID__ . '-scontent-1r2k114', 'y360-btn']) @attr(['type' => 'button', 'id' => 'y360-layout-save-btn'])>💾 {{ trans('y360.portal.save_layout') }}</button>
                <span @class([$__VIEW_ID__ . '-scontent-1r2k115']) @attr(['id' => 'y360-layout-save-status', 'style' => 'font-size:12px;', 'role' => 'status'])></span>
                <details @class([$__VIEW_ID__ . '-scontent-1r2k116', 'y360-add-module'])>
                    <summary @class([$__VIEW_ID__ . '-scontent-1r2k1161', 'y360-btn', 'y360-btn-secondary'])>＋ Thêm module</summary>
                    <form @class([$__VIEW_ID__ . '-scontent-1r2k1162']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/modules', 'data-layout-autosave' => true])>
                        <input @class([$__VIEW_ID__ . '-scontent-1r2k11621']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-1r2k11622']) @attr(['type' => 'hidden', 'name' => 'return', 'value' => 'blog'])>
                        <input @class([$__VIEW_ID__ . '-scontent-1r2k11623', 'y360-input']) @attr(['name' => 'title', 'required' => true, 'maxlength' => '80', 'placeholder' => 'Tên module', 'aria-label' => 'Tên module'])>
                        <textarea @class([$__VIEW_ID__ . '-scontent-1r2k11624', 'y360-textarea']) @attr(['name' => 'content_text', 'rows' => '3', 'maxlength' => '10000', 'placeholder' => 'Nội dung', 'aria-label' => 'Nội dung module'])></textarea>
                        <select @class([$__VIEW_ID__ . '-scontent-1r2k11625', 'y360-select']) @attr(['name' => 'zone', 'aria-label' => 'Vị trí'])>
                            <option @class([$__VIEW_ID__ . '-scontent-1r2k116251']) @attr(['value' => 'col_right'])>Cột phải</option>
                            <option @class([$__VIEW_ID__ . '-scontent-1r2k116252']) @attr(['value' => 'col_left'])>Cột trái</option>
                            <option @class([$__VIEW_ID__ . '-scontent-1r2k116253']) @attr(['value' => 'col_main'])>Cột giữa</option>
                            <option @class([$__VIEW_ID__ . '-scontent-1r2k116254']) @attr(['value' => 'top'])>Đầu trang</option>
                            <option @class([$__VIEW_ID__ . '-scontent-1r2k116255']) @attr(['value' => 'bottom'])>Cuối trang</option>
                        </select>
                        <button @class([$__VIEW_ID__ . '-scontent-1r2k11626', 'y360-btn']) @attr(['type' => 'submit'])>Thêm vào trang</button>
                    </form>
                </details>
                <small @class([$__VIEW_ID__ . '-scontent-1r2k117']) @attr(['style' => 'flex-basis:100%;'])>Module có sẵn: bấm "Gỡ" để bỏ khỏi trang, "Thêm lại" để hiện. Bấm "Lưu" để giữ vị trí và trạng thái.</small>
            </div>
@endif
@endMarker('reactive', 'scontent-1r2')

            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-blog-banner']) @attr(['id' => 'yblogtitle'])>
                @startMarker('reactive', 'scontent-11r1', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['header_image_url'] !== '')
<img @class([$__VIEW_ID__ . '-scontent-11r1k11', 'y360-profile-cover-img']) @attr(['src' => $owner['header_image_url'], 'alt' => $blogSettings['blog_title'], 'width' => $blog['banner_width'], 'height' => $blog['banner_height'], 'fetchpriority' => 'high'])>
@endif
@endMarker('reactive', 'scontent-11r1')
                <div @class([$__VIEW_ID__ . '-scontent-111', 'y360-blog-banner-bar', 'mbd'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111'])>
                        <h1 @class([$__VIEW_ID__ . '-scontent-11111', 'y360-blog-banner-title'])>@startMarker('output', 'scontent-11111o1'){{ $blogSettings['blog_title'] }}@endMarker('output', 'scontent-11111o1')</h1>
                        @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                        @if($blogSettings['blog_description'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-blog-banner-desc'])>@startMarker('output', 'scontent-1111r1k11o1'){{ $blogSettings['blog_description'] }}@endMarker('output', 'scontent-1111r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1111r1')
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1112', 'platform-protected-island']) @attr(['style' => 'display:flex;gap:8px;flex-wrap:wrap;align-items:center;'])>
                        @startMarker('reactive', 'scontent-1112r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
                        @if($isOwner)
<button @class([$__VIEW_ID__ . '-scontent-1112r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'button', 'id' => 'y360-portal-edit-toggle'])>⚙ {{ trans('y360.portal.edit_layout') }}</button>
@endif
@endMarker('reactive', 'scontent-1112r1')
                        @startMarker('reactive', 'scontent-1112r2', ['stateKey' => ['isOwner'], 'type' => 'if'])
                        @if($isOwner)
<a @class([$__VIEW_ID__ . '-scontent-1112r2k11', 'y360-btn']) @attr(['href' => '/viet-bai'])>✍️ {{ trans('y360.nav.write') }}</a>
@endif
@endMarker('reactive', 'scontent-1112r2')
                        @startMarker('reactive', 'scontent-1112r3', ['stateKey' => ['isOwner'], 'type' => 'if'])
                        @if($isOwner)
<a @class([$__VIEW_ID__ . '-scontent-1112r3k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat-blog'])>🎨 Blog Studio</a>
@endif
@endMarker('reactive', 'scontent-1112r3')
                        @startMarker('reactive', 'scontent-1112r4', ['stateKey' => ['authUser', 'isFavorite', 'isOwner'], 'type' => 'if'])
                        @if(!$isOwner && count($authUser) > 0 && !$isFavorite)
<form @class([$__VIEW_ID__ . '-scontent-1112r4k11']) @attr(['method' => 'post', 'action' => '/'.($blog['slug']).'/yeu-thich', 'style' => 'display:inline;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-1112r4k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <button @class([$__VIEW_ID__ . '-scontent-1112r4k112', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>☆ {{ trans('y360.portal.add_favorite') }}</button>
                        </form>
@endif
@endMarker('reactive', 'scontent-1112r4')
                        @startMarker('reactive', 'scontent-1112r5', ['stateKey' => ['authUser', 'isFavorite', 'isOwner'], 'type' => 'if'])
                        @if(!$isOwner && count($authUser) > 0 && $isFavorite)
<form @class([$__VIEW_ID__ . '-scontent-1112r5k11']) @attr(['method' => 'post', 'action' => '/'.($blog['slug']).'/yeu-thich', 'style' => 'display:inline;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-1112r5k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . '-scontent-1112r5k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                            <button @class([$__VIEW_ID__ . '-scontent-1112r5k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.portal.remove_favorite') }}</button>
                        </form>
@endif
@endMarker('reactive', 'scontent-1112r5')
                    </div>
                </div>
                <nav @class([$__VIEW_ID__ . '-scontent-112', 'y360-blog-subnav']) @attr(['aria-label' => 'Điều hướng trong Blog'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1121', 'is-active']) @attr(['href' => $blog['home_url']])>{{ trans('y360.portal.nav_home') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1122']) @attr(['href' => $blog['entries_url']])>{{ trans('y360.portal.nav_entries') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1123']) @attr(['href' => ($blog['home_url']).'/album'])>Album ảnh</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1124']) @attr(['href' => $blog['guestbook_url']])>{{ trans('y360.portal.nav_guestbook') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1125']) @attr(['href' => $blog['profile_url']])>{{ trans('y360.portal.nav_profile') }}</a>
                </nav>
            </div>

            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-portal-zone-top']) @attr(['data-portal-zone' => 'top'])>
                @startMarker('reactive', 'scontent-12l1', ['stateKey' => ['zones'], 'type' => 'foreach'])
                @foreach($zones['top'] as $mod)
<div @class([$__VIEW_ID__ . "-scontent-12l11-{$mod['module_key']}"])>
                    @startMarker('component', "scontent-12l11c1-{$mod['module_key']}")
                    @include($__base__ . 'components.portal-module', ['mod'=> $mod, 'blog'=> $blog, 'owner'=> $owner, 'blogSettings'=> $blogSettings, 'latestBlast'=> $latestBlast, 'posts'=> $posts, 'friends'=> $friends, 'visitors'=> $visitors, 'lists'=> $lists, 'tags'=> $tags, 'folders'=> $folders, 'calendar'=> $calendar, 'recentComments'=> $recentComments, 'guestbookEntries'=> $guestbookEntries, 'favoriteBlogs'=> $favoriteBlogs, 'photos'=> $photos, 'moodStrip'=> $moodStrip, 'isFavorite'=> $isFavorite, 'relationship'=> $relationship, 'audioConfig'=> $audioConfig, 'isOwner'=> $isOwner, 'ownerOnline'=> $ownerOnline, 'csrfToken'=> $csrfToken])
                    @endMarker('component', "scontent-12l11c1-{$mod['module_key']}")
                </div>
@endforeach
@endMarker('reactive', 'scontent-12l1')
            </div>

            <div @class([$__VIEW_ID__ . '-scontent-13', 'y360-portal-columns'])>
                <div @class([$__VIEW_ID__ . '-scontent-131', 'y360-portal-col', 'y360-col-left']) @attr(['data-portal-zone' => 'col_left'])>
                    @startMarker('reactive', 'scontent-131l1', ['stateKey' => ['zones'], 'type' => 'foreach'])
                    @foreach($zones['col_left'] as $mod)
<div @class([$__VIEW_ID__ . "-scontent-131l11-{$mod['module_key']}"])>
                        @startMarker('component', "scontent-131l11c1-{$mod['module_key']}")
                        @include($__base__ . 'components.portal-module', ['mod'=> $mod, 'blog'=> $blog, 'owner'=> $owner, 'blogSettings'=> $blogSettings, 'latestBlast'=> $latestBlast, 'posts'=> $posts, 'friends'=> $friends, 'visitors'=> $visitors, 'lists'=> $lists, 'tags'=> $tags, 'folders'=> $folders, 'calendar'=> $calendar, 'recentComments'=> $recentComments, 'guestbookEntries'=> $guestbookEntries, 'favoriteBlogs'=> $favoriteBlogs, 'photos'=> $photos, 'moodStrip'=> $moodStrip, 'isFavorite'=> $isFavorite, 'relationship'=> $relationship, 'audioConfig'=> $audioConfig, 'isOwner'=> $isOwner, 'ownerOnline'=> $ownerOnline, 'csrfToken'=> $csrfToken])
                        @endMarker('component', "scontent-131l11c1-{$mod['module_key']}")
                    </div>
@endforeach
@endMarker('reactive', 'scontent-131l1')
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-132', 'y360-portal-col', 'y360-col-main']) @attr(['data-portal-zone' => 'col_main'])>
                    @startMarker('reactive', 'scontent-132l1', ['stateKey' => ['zones'], 'type' => 'foreach'])
                    @foreach($zones['col_main'] as $mod)
<div @class([$__VIEW_ID__ . "-scontent-132l11-{$mod['module_key']}"])>
                        @startMarker('component', "scontent-132l11c1-{$mod['module_key']}")
                        @include($__base__ . 'components.portal-module', ['mod'=> $mod, 'blog'=> $blog, 'owner'=> $owner, 'blogSettings'=> $blogSettings, 'latestBlast'=> $latestBlast, 'posts'=> $posts, 'friends'=> $friends, 'visitors'=> $visitors, 'lists'=> $lists, 'tags'=> $tags, 'folders'=> $folders, 'calendar'=> $calendar, 'recentComments'=> $recentComments, 'guestbookEntries'=> $guestbookEntries, 'favoriteBlogs'=> $favoriteBlogs, 'photos'=> $photos, 'moodStrip'=> $moodStrip, 'isFavorite'=> $isFavorite, 'relationship'=> $relationship, 'audioConfig'=> $audioConfig, 'isOwner'=> $isOwner, 'ownerOnline'=> $ownerOnline, 'csrfToken'=> $csrfToken])
                        @endMarker('component', "scontent-132l11c1-{$mod['module_key']}")
                    </div>
@endforeach
@endMarker('reactive', 'scontent-132l1')
                </div>

                <div @class([$__VIEW_ID__ . '-scontent-133', 'y360-portal-col', 'y360-col-right']) @attr(['data-portal-zone' => 'col_right'])>
                    @startMarker('reactive', 'scontent-133l1', ['stateKey' => ['zones'], 'type' => 'foreach'])
                    @foreach($zones['col_right'] as $mod)
<div @class([$__VIEW_ID__ . "-scontent-133l11-{$mod['module_key']}"])>
                        @startMarker('component', "scontent-133l11c1-{$mod['module_key']}")
                        @include($__base__ . 'components.portal-module', ['mod'=> $mod, 'blog'=> $blog, 'owner'=> $owner, 'blogSettings'=> $blogSettings, 'latestBlast'=> $latestBlast, 'posts'=> $posts, 'friends'=> $friends, 'visitors'=> $visitors, 'lists'=> $lists, 'tags'=> $tags, 'folders'=> $folders, 'calendar'=> $calendar, 'recentComments'=> $recentComments, 'guestbookEntries'=> $guestbookEntries, 'favoriteBlogs'=> $favoriteBlogs, 'photos'=> $photos, 'moodStrip'=> $moodStrip, 'isFavorite'=> $isFavorite, 'relationship'=> $relationship, 'audioConfig'=> $audioConfig, 'isOwner'=> $isOwner, 'ownerOnline'=> $ownerOnline, 'csrfToken'=> $csrfToken])
                        @endMarker('component', "scontent-133l11c1-{$mod['module_key']}")
                    </div>
@endforeach
@endMarker('reactive', 'scontent-133l1')
                </div>
            </div>

            <div @class([$__VIEW_ID__ . '-scontent-14', 'y360-portal-zone-bottom']) @attr(['data-portal-zone' => 'bottom'])>
                @startMarker('reactive', 'scontent-14l1', ['stateKey' => ['zones'], 'type' => 'foreach'])
                @foreach($zones['bottom'] as $mod)
<div @class([$__VIEW_ID__ . "-scontent-14l11-{$mod['module_key']}"])>
                    @startMarker('component', "scontent-14l11c1-{$mod['module_key']}")
                    @include($__base__ . 'components.portal-module', ['mod'=> $mod, 'blog'=> $blog, 'owner'=> $owner, 'blogSettings'=> $blogSettings, 'latestBlast'=> $latestBlast, 'posts'=> $posts, 'friends'=> $friends, 'visitors'=> $visitors, 'lists'=> $lists, 'tags'=> $tags, 'folders'=> $folders, 'calendar'=> $calendar, 'recentComments'=> $recentComments, 'guestbookEntries'=> $guestbookEntries, 'favoriteBlogs'=> $favoriteBlogs, 'photos'=> $photos, 'moodStrip'=> $moodStrip, 'isFavorite'=> $isFavorite, 'relationship'=> $relationship, 'audioConfig'=> $audioConfig, 'isOwner'=> $isOwner, 'ownerOnline'=> $ownerOnline, 'csrfToken'=> $csrfToken])
                    @endMarker('component', "scontent-14l11c1-{$mod['module_key']}")
                </div>
@endforeach
@endMarker('reactive', 'scontent-14l1')
            </div>

            <div @class([$__VIEW_ID__ . '-scontent-15', 'y360-report-bar', 'platform-protected-island'])>
                <span @class([$__VIEW_ID__ . '-scontent-151'])>@startMarker('output', 'scontent-151o1'){{ $blogSettings['blog_title'] }}@endMarker('output', 'scontent-151o1') · Blog trên 360° Plus</span>
                <form @class([$__VIEW_ID__ . '-scontent-152']) @attr(['method' => 'post', 'action' => '/'.($blog['slug']).'/bao-cao', 'style' => 'display:inline-flex;gap:6px;align-items:center;'])>
                    <input @class([$__VIEW_ID__ . '-scontent-1521']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-scontent-1522']) @attr(['type' => 'hidden', 'name' => 'reason', 'value' => 'content_violation'])>
                    <button @class([$__VIEW_ID__ . '-scontent-1523', 'y360-mini-btn']) @attr(['type' => 'submit'])>⚑ {{ trans('y360.portal.report_blog') }}</button>
                </form>
            </div>
        </div>
    @endblock
