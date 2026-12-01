@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($mod =  [], $blog =  [], $owner =  [], $blogSettings =  [], $latestBlast =  [], $posts =  [], $friends =  [], $visitors =  [], $lists =  [], $tags =  [], $folders =  [], $calendar =  [], $recentComments =  [], $guestbookEntries =  [], $photos =  [], $moodStrip =  [], $isFavorite =  false, $favoriteBlogs =  [], $relationship =  [], $audioConfig =  [], $ownerOnline =  false, $isOwner =  false, $csrfToken =  '')
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['isOwner', 'mod'], 'type' => 'if'])
@if($mod['is_visible'] || $isOwner)
<section @class([$__VIEW_ID__ . '-r1k11', 'y360-box', 'ycntmod', 'y360-portal-module', ($mod['hide_title'] ? 'is-title-hidden' : ''), (!$mod['is_visible'] ? 'is-module-hidden' : '')]) @attr(['id' => $mod['dom_id'], 'data-module-key' => $mod['module_key'], 'data-module-type' => $mod['module_type'], 'data-hide-title' => $mod['hide_title'] ? '1' : '0', 'data-is-visible' => $mod['is_visible'] ? '1' : '0'])>
        <div @class([$__VIEW_ID__ . '-r1k111', 'y360-box-head', 'rctop'])>
            <span @class([$__VIEW_ID__ . '-r1k1111', 'y360-mod-drag-handle']) @attr(['title' => $isOwner ? 'Kéo thanh tiêu đề để sắp xếp' : ''])>
                @startMarker('reactive', 'r1k1111r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
                @if($isOwner)
<span @class([$__VIEW_ID__ . '-r1k1111r1k11', 'y360-drag-grip'])>⋮⋮</span>
@endif
@endMarker('reactive', 'r1k1111r1')
                <span @class([$__VIEW_ID__ . '-r1k11111', 'y360-mod-title-text'])>@startMarker('output', 'r1k11111o1'){{ $mod['title'] }}@endMarker('output', 'r1k11111o1')</span>
            </span>
            @startMarker('reactive', 'r1k111r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
            @if($isOwner)
<div @class([$__VIEW_ID__ . '-r1k111r1k11', 'y360-mod-edit-controls', 'platform-protected-island'])>
                <button @class([$__VIEW_ID__ . '-r1k111r1k111', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'up', 'title' => 'Lên'])>↑</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k112', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'down', 'title' => 'Xuống'])>↓</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k113', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'switch-col', 'title' => 'Chuyển cột'])>⇄</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k114', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'toggle-title'])>@startMarker('output', 'r1k111r1k114o1'){{ $mod['hide_title'] ? 'Hiện tiêu đề' : 'Ẩn tiêu đề' }}@endMarker('output', 'r1k111r1k114o1')</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k115', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'toggle-visible'])>@startMarker('output', 'r1k111r1k115o1'){{ $mod['is_visible'] ? 'Gỡ' : 'Thêm lại' }}@endMarker('output', 'r1k111r1k115o1')</button>
                @startMarker('reactive', 'r1k111r1k11r1', ['stateKey' => ['mod'], 'type' => 'if'])
                @if($mod['module_type'] === 'custom_rich')
<a @class([$__VIEW_ID__ . '-r1k111r1k11r1k11', 'y360-mini-btn']) @attr(['href' => '/cai-dat-blog#tab-layout'])>Sửa</a>
@endif
@endMarker('reactive', 'r1k111r1k11r1')
                @startMarker('reactive', 'r1k111r1k11r2', ['stateKey' => ['mod'], 'type' => 'if'])
                @if($mod['module_type'] === 'custom_rich')
<form @class([$__VIEW_ID__ . '-r1k111r1k11r2k11']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/modules/'.($mod['module_key']), 'data-layout-autosave' => true, 'data-confirm' => 'Xóa hẳn module này?'])>
                    <input @class([$__VIEW_ID__ . '-r1k111r1k11r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <input @class([$__VIEW_ID__ . '-r1k111r1k11r2k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                    <input @class([$__VIEW_ID__ . '-r1k111r1k11r2k113']) @attr(['type' => 'hidden', 'name' => 'return', 'value' => 'blog'])>
                    <button @class([$__VIEW_ID__ . '-r1k111r1k11r2k114', 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa</button>
                </form>
@endif
@endMarker('reactive', 'r1k111r1k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k111r1')
        </div>

        <div @class([$__VIEW_ID__ . '-r1k112', 'y360-box-body', 'mbd', 'bd'])>
            @startMarker('reactive', 'r1k112r1', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'banner_top' || $mod['module_type'] === 'banner_bottom')
<div @class([$__VIEW_ID__ . '-r1k112r1k11'])>
                @startMarker('reactive', 'r1k112r1k11r1', ['stateKey' => ['mod'], 'type' => 'if'])
                @if(($mod['config']['image_url'] ?? '') !== '')
<img @class([$__VIEW_ID__ . '-r1k112r1k11r1k11']) @attr(['src' => $mod['config']['image_url'], 'alt' => $mod['title'], 'style' => 'width:100%;height:auto;border-radius:4px;display:block;'])>
@endif
@endMarker('reactive', 'r1k112r1k11r1')
                @startMarker('reactive', 'r1k112r1k11r2', ['stateKey' => ['mod'], 'type' => 'if'])
                @if(($mod['config']['image_url'] ?? '') === '')
<div @class([$__VIEW_ID__ . '-r1k112r1k11r2k11']) @attr(['style' => 'color:var(--y360-muted);font-size:12px;'])>
                    @startMarker('output', 'r1k112r1k11r2k11o1'){{ $mod['title'] }}@endMarker('output', 'r1k112r1k11r2k11o1') (Có thể tải ảnh banner riêng trong Blog Studio).
                </div>
@endif
@endMarker('reactive', 'r1k112r1k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r1')

            @startMarker('reactive', 'r1k112r2', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'profile')
<div @class([$__VIEW_ID__ . '-r1k112r2k11'])>
                <div @class([$__VIEW_ID__ . '-r1k112r2k111', 'y360-profile-card'])>
                    <a @class([$__VIEW_ID__ . '-r1k112r2k1111', 'y360-gbtn']) @attr(['href' => $blog['home_url']])>🏠 Trang chủ</a>
                    <img @class([$__VIEW_ID__ . '-r1k112r2k1112', 'y360-avatar']) @attr(['src' => $owner['avatar_url'], 'alt' => $owner['display_name'], 'width' => '130', 'height' => '130'])>
                    @startMarker('reactive', 'r1k112r2k111r1', ['stateKey' => ['owner'], 'type' => 'if'])
                    @if(count($owner['extra_avatars'] ?? []) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r2k111r1k11', 'y360-avatar-thumbs'])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k111r1k111']) @attr(['type' => 'button', 'data-avatar' => $owner['avatar_url'], 'aria-label' => 'Xem ảnh chính'])><img @class([$__VIEW_ID__ . '-r1k112r2k111r1k1111']) @attr(['src' => $owner['avatar_url'], 'alt' => ''])></button>
                        @startMarker('reactive', 'r1k112r2k111r1k11l1', ['stateKey' => ['owner'], 'type' => 'foreach'])
                        @foreach($owner['extra_avatars'] as $extra)
<button @class([$__VIEW_ID__ . "-r1k112r2k111r1k11l11-{$loop->index}"]) @attr(['type' => 'button', 'data-avatar' => $extra, 'aria-label' => 'Xem ảnh khác'])><img @class([$__VIEW_ID__ . "-r1k112r2k111r1k11l111-{$loop->index}"]) @attr(['src' => $extra, 'alt' => ''])></button>
@endforeach
@endMarker('reactive', 'r1k112r2k111r1k11l1')
                    </div>
@endif
@endMarker('reactive', 'r1k112r2k111r1')
                    <a @class([$__VIEW_ID__ . '-r1k112r2k1113', 'y360-nick']) @attr(['href' => $blog['profile_url']])>@startMarker('output', 'r1k112r2k1113o1'){{ $owner['display_name'] }}@endMarker('output', 'r1k112r2k1113o1')</a>
                    <div @class([$__VIEW_ID__ . '-r1k112r2k1114', 'y360-muted'])>@startMarker('output', 'r1k112r2k1114o1'){{ '@' . $owner['username'] }}@endMarker('output', 'r1k112r2k1114o1')</div>
                    @startMarker('reactive', 'r1k112r2k111r2', ['stateKey' => ['ownerOnline'], 'type' => 'if'])
                    @if($ownerOnline)
<div @class([$__VIEW_ID__ . '-r1k112r2k111r2k11', 'y360-online'])>Đang trực tuyến</div>
@endif
@endMarker('reactive', 'r1k112r2k111r2')
                    @startMarker('reactive', 'r1k112r2k111r3', ['stateKey' => ['owner'], 'type' => 'if'])
                    @if($owner['is_plus'])
<span @class([$__VIEW_ID__ . '-r1k112r2k111r3k11', 'y360-badge'])>{{ trans('y360.profile.plus_badge') }}</span>
@endif
@endMarker('reactive', 'r1k112r2k111r3')
                    @startMarker('reactive', 'r1k112r2k111r4', ['stateKey' => ['owner'], 'type' => 'if'])
                    @if($owner['tagline'] !== '')
<p @class([$__VIEW_ID__ . '-r1k112r2k111r4k11']) @attr(['style' => 'margin:6px 0 0;font-style:italic;'])>@startMarker('output', 'r1k112r2k111r4k11o1'){{ $owner['tagline'] }}@endMarker('output', 'r1k112r2k111r4k11o1')</p>
@endif
@endMarker('reactive', 'r1k112r2k111r4')
                </div>
                <div @class([$__VIEW_ID__ . '-r1k112r2k112', 'y360-profile-actions'])>
                    @startMarker('reactive', 'r1k112r2k112r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
                    @if($isOwner)
<a @class([$__VIEW_ID__ . '-r1k112r2k112r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat'])>Sửa hồ sơ</a>
@endif
@endMarker('reactive', 'r1k112r2k112r1')
                    @startMarker('reactive', 'r1k112r2k112r2', ['stateKey' => ['isFavorite', 'relationship'], 'type' => 'if'])
                    @if($relationship['status'] !== 'guest' && $relationship['status'] !== 'self' && !$isFavorite)
<form @class([$__VIEW_ID__ . '-r1k112r2k112r2k11']) @attr(['method' => 'post', 'action' => '/'.($blog['slug']).'/yeu-thich'])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r2k112', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Blog ưa thích</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r2')
                    @startMarker('reactive', 'r1k112r2k112r3', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'blocked')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r3k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($owner['username']).'/chan'])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r3k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r3k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r3k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Bỏ chặn</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r3')
                    @startMarker('reactive', 'r1k112r2k112r4', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] !== 'guest' && $relationship['status'] !== 'self' && $relationship['status'] !== 'blocked')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r4k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($owner['username']).'/chan'])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r4k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r4k112', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Chặn</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r4')
                    @startMarker('reactive', 'r1k112r2k112r5', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'none')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r5k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($owner['username'])])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r5k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r5k112', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.profile.add_friend') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r5')
                    @startMarker('reactive', 'r1k112r2k112r6', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'pending_sent')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r6k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id'])])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r6k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r6k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r6k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.profile.cancel_request') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r6')
                    @startMarker('reactive', 'r1k112r2k112r7', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'pending_received')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r7k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id']).'/chap-nhan'])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r7k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r7k112', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.profile.accept_friend') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r7')
                    @startMarker('reactive', 'r1k112r2k112r8', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'accepted')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r8k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id'])])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r8k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r8k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r8k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.profile.unfriend') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r8')
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r2')

            @startMarker('reactive', 'r1k112r3', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'search')
<div @class([$__VIEW_ID__ . '-r1k112r3k11'])>
                <form @class([$__VIEW_ID__ . '-r1k112r3k111']) @attr(['method' => 'get', 'action' => $blog['entries_url'], 'style' => 'display:flex;gap:6px;'])>
                    <input @class([$__VIEW_ID__ . '-r1k112r3k1111', 'y360-input']) @attr(['type' => 'search', 'name' => 'q', 'placeholder' => 'Tìm bài viết...'])>
                    <button @class([$__VIEW_ID__ . '-r1k112r3k1112', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Tìm</button>
                </form>
            </div>
@endif
@endMarker('reactive', 'r1k112r3')

            @startMarker('reactive', 'r1k112r4', ['stateKey' => ['calendar', 'mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'calendar')
<div @class([$__VIEW_ID__ . '-r1k112r4k11'])>
                <div @class([$__VIEW_ID__ . '-r1k112r4k111', 'y360-cal-head'])>
                    <a @class([$__VIEW_ID__ . '-r1k112r4k1111']) @attr(['href' => ($blog['entries_url']).'?month='.($calendar['month_param'])])>@startMarker('output', 'r1k112r4k1111o1'){{ $calendar['month_label'] }}@endMarker('output', 'r1k112r4k1111o1')</a>
                </div>
                <div @class([$__VIEW_ID__ . '-r1k112r4k112', 'y360-cal'])>
                    <b @class([$__VIEW_ID__ . '-r1k112r4k1121'])>S</b><b @class([$__VIEW_ID__ . '-r1k112r4k1122'])>M</b><b @class([$__VIEW_ID__ . '-r1k112r4k1123'])>T</b><b @class([$__VIEW_ID__ . '-r1k112r4k1124'])>W</b><b @class([$__VIEW_ID__ . '-r1k112r4k1125'])>T</b><b @class([$__VIEW_ID__ . '-r1k112r4k1126'])>F</b><b @class([$__VIEW_ID__ . '-r1k112r4k1127'])>S</b>
                    @startMarker('reactive', 'r1k112r4k112l1', ['stateKey' => ['calendar'], 'type' => 'foreach'])
                    @foreach($calendar['cells'] as $c)
<span @class([$__VIEW_ID__ . "-r1k112r4k112l11-{$c['key']}", ($c['has'] ? 'has-post' : '')])>@startMarker('output', "r1k112r4k112l11o1-{$c['key']}"){{ $c['day'] }}@endMarker('output', "r1k112r4k112l11o1-{$c['key']}")</span>
@endforeach
@endMarker('reactive', 'r1k112r4k112l1')
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r4')

            @startMarker('reactive', 'r1k112r5', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'latest')
<div @class([$__VIEW_ID__ . '-r1k112r5k11'])>
                @startMarker('reactive', 'r1k112r5k11r1', ['stateKey' => ['posts'], 'type' => 'if'])
                @if(count($posts) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r5k11r1k11']) @attr(['style' => 'margin:0;'])>Chưa có bài.</p>
@endif
@endMarker('reactive', 'r1k112r5k11r1')
                <ul @class([$__VIEW_ID__ . '-r1k112r5k111', 'y360-bullets'])>
                    @startMarker('reactive', 'r1k112r5k111l1', ['stateKey' => ['posts'], 'type' => 'foreach'])
                    @foreach($posts as $p)
<li @class([$__VIEW_ID__ . "-r1k112r5k111l11-{$p['id']}"])><a @class([$__VIEW_ID__ . "-r1k112r5k111l111-{$p['id']}"]) @attr(['href' => $p['url']])>@startMarker('output', "r1k112r5k111l111o1-{$p['id']}"){{ $p['title'] }}@endMarker('output', "r1k112r5k111l111o1-{$p['id']}")</a></li>
@endforeach
@endMarker('reactive', 'r1k112r5k111l1')
                </ul>
            </div>
@endif
@endMarker('reactive', 'r1k112r5')

            @startMarker('reactive', 'r1k112r6', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'clock')
<div @class([$__VIEW_ID__ . '-r1k112r6k11'])>
                <div @class([$__VIEW_ID__ . '-r1k112r6k111', 'y360-clock']) @attr(['role' => 'img', 'aria-label' => 'Đồng hồ'])>
                    <b @class([$__VIEW_ID__ . '-r1k112r6k1111'])>12</b><b @class([$__VIEW_ID__ . '-r1k112r6k1112'])>3</b><b @class([$__VIEW_ID__ . '-r1k112r6k1113'])>6</b><b @class([$__VIEW_ID__ . '-r1k112r6k1114'])>9</b>
                    <i @class([$__VIEW_ID__ . '-r1k112r6k1115', 'is-hour'])></i><i @class([$__VIEW_ID__ . '-r1k112r6k1116', 'is-minute'])></i><i @class([$__VIEW_ID__ . '-r1k112r6k1117', 'is-second'])></i>
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r6')

            @startMarker('reactive', 'r1k112r7', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'moods')
<div @class([$__VIEW_ID__ . '-r1k112r7k11'])>
                @startMarker('reactive', 'r1k112r7k11r1', ['stateKey' => ['moodStrip'], 'type' => 'if'])
                @if(count($moodStrip) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r7k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa có tâm trạng nào.</p>
@endif
@endMarker('reactive', 'r1k112r7k11r1')
                @startMarker('reactive', 'r1k112r7k11r2', ['stateKey' => ['moodStrip'], 'type' => 'if'])
                @if(count($moodStrip) > 0)
<p @class([$__VIEW_ID__ . '-r1k112r7k11r2k11']) @attr(['style' => 'margin:0 0 8px;'])>Từ @startMarker('output', 'r1k112r7k11r2k11o1'){{ $moodStrip[0]['published_day'] }}@endMarker('output', 'r1k112r7k11r2k11o1') đến @startMarker('output', 'r1k112r7k11r2k11o2'){{ $moodStrip[count($moodStrip) - 1]['published_day'] }}@endMarker('output', 'r1k112r7k11r2k11o2')</p>
@endif
@endMarker('reactive', 'r1k112r7k11r2')
                <div @class([$__VIEW_ID__ . '-r1k112r7k111', 'y360-moodnav'])>
                    @startMarker('reactive', 'r1k112r7k111r1', ['stateKey' => ['mod'], 'type' => 'if'])
                    @if(($mod['older_url'] ?? '') !== '')
<a @class([$__VIEW_ID__ . '-r1k112r7k111r1k11', 'y360-moodnav-btn']) @attr(['href' => $mod['older_url'], 'title' => 'Cũ hơn', 'aria-label' => 'Tâm trạng cũ hơn'])>◀</a>
@endif
@endMarker('reactive', 'r1k112r7k111r1')
                    <div @class([$__VIEW_ID__ . '-r1k112r7k1111', 'y360-moods'])>
                        @startMarker('reactive', 'r1k112r7k1111l1', ['stateKey' => ['moodStrip'], 'type' => 'foreach'])
                        @foreach($moodStrip as $md)
<a @class([$__VIEW_ID__ . "-r1k112r7k1111l11-{$md['id']}"]) @attr(['href' => $md['url'], 'title' => ($md['mood']).' · '.($md['published_label']), 'aria-label' => ($md['mood']).': '.($md['title'])])>@startMarker('output', "r1k112r7k1111l11o1-{$md['id']}"){{ $md['mood_icon'] }}@endMarker('output', "r1k112r7k1111l11o1-{$md['id']}")</a>
@endforeach
@endMarker('reactive', 'r1k112r7k1111l1')
                    </div>
                    @startMarker('reactive', 'r1k112r7k111r2', ['stateKey' => ['mod'], 'type' => 'if'])
                    @if(($mod['newer_url'] ?? '') !== '')
<a @class([$__VIEW_ID__ . '-r1k112r7k111r2k11', 'y360-moodnav-btn']) @attr(['href' => $mod['newer_url'], 'title' => 'Mới hơn', 'aria-label' => 'Tâm trạng mới hơn'])>▶</a>
@endif
@endMarker('reactive', 'r1k112r7k111r2')
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r7')

            @startMarker('reactive', 'r1k112r8', ['stateKey' => ['folders', 'mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'folders')
<div @class([$__VIEW_ID__ . '-r1k112r8k11'])>
                @startMarker('reactive', 'r1k112r8k11r1', ['stateKey' => ['folders'], 'type' => 'if'])
                @if(count($folders) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r8k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa tạo thư mục phân loại nào.</p>
@endif
@endMarker('reactive', 'r1k112r8k11r1')
                @startMarker('reactive', 'r1k112r8k11r2', ['stateKey' => ['folders'], 'type' => 'if'])
                @if(count($folders) > 0)
<ul @class([$__VIEW_ID__ . '-r1k112r8k11r2k11', 'list', 'y360-module-list'])>
                    @startMarker('reactive', 'r1k112r8k11r2k11l1', ['stateKey' => ['folders'], 'type' => 'foreach'])
                    @foreach($folders as $f)
<li @class([$__VIEW_ID__ . "-r1k112r8k11r2k11l11-{$f['id']}"])>
                        <a @class([$__VIEW_ID__ . "-r1k112r8k11r2k11l111-{$f['id']}"]) @attr(['href' => $f['url']])>📁 @startMarker('output', "r1k112r8k11r2k11l111o1-{$f['id']}"){{ $f['name'] }}@endMarker('output', "r1k112r8k11r2k11l111o1-{$f['id']}")</a>
                        <span @class([$__VIEW_ID__ . "-r1k112r8k11r2k11l112-{$f['id']}", 'y360-badge'])>@startMarker('output', "r1k112r8k11r2k11l112o1-{$f['id']}"){{ $f['count'] }}@endMarker('output', "r1k112r8k11r2k11l112o1-{$f['id']}")</span>
                    </li>
@endforeach
@endMarker('reactive', 'r1k112r8k11r2k11l1')
                </ul>
@endif
@endMarker('reactive', 'r1k112r8k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r8')

            @startMarker('reactive', 'r1k112r9', ['stateKey' => ['mod', 'tags'], 'type' => 'if'])
            @if($mod['module_type'] === 'tags')
<div @class([$__VIEW_ID__ . '-r1k112r9k11'])>
                @startMarker('reactive', 'r1k112r9k11r1', ['stateKey' => ['tags'], 'type' => 'if'])
                @if(count($tags) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r9k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa có thẻ nào.</p>
@endif
@endMarker('reactive', 'r1k112r9k11r1')
                @startMarker('reactive', 'r1k112r9k11r2', ['stateKey' => ['tags'], 'type' => 'if'])
                @if(count($tags) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r9k11r2k11']) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;'])>
                    @startMarker('reactive', 'r1k112r9k11r2k11l1', ['stateKey' => ['tags'], 'type' => 'foreach'])
                    @foreach($tags as $tag)
<a @class([$__VIEW_ID__ . "-r1k112r9k11r2k11l11-{$tag['slug']}", 'y360-badge']) @attr(['href' => ($blog['entries_url']).'?tag='.($tag['slug'])])>#@startMarker('output', "r1k112r9k11r2k11l11o1-{$tag['slug']}"){{ $tag['name'] }}@endMarker('output', "r1k112r9k11r2k11l11o1-{$tag['slug']}")</a>
@endforeach
@endMarker('reactive', 'r1k112r9k11r2k11l1')
                </div>
@endif
@endMarker('reactive', 'r1k112r9k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r9')

            @startMarker('reactive', 'r1k112r10_', ['stateKey' => ['friends', 'mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'friends')
<div @class([$__VIEW_ID__ . '-r1k112r10_k11'])>
                @startMarker('reactive', 'r1k112r10_k11r1', ['stateKey' => ['friends'], 'type' => 'if'])
                @if(count($friends) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r10_k11r1k11']) @attr(['style' => 'margin:0;'])>{{ trans('y360.profile.no_friends') }}</p>
@endif
@endMarker('reactive', 'r1k112r10_k11r1')
                @startMarker('reactive', 'r1k112r10_k11r2', ['stateKey' => ['friends'], 'type' => 'if'])
                @if(count($friends) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r10_k11r2k11', 'y360-friends-grid'])>
                    @startMarker('reactive', 'r1k112r10_k11r2k11l1', ['stateKey' => ['friends'], 'type' => 'foreach'])
                    @foreach($friends as $friend)
<a @class([$__VIEW_ID__ . "-r1k112r10_k11r2k11l11-{$friend['id']}", 'y360-friend-tile']) @attr(['href' => $friend['profile_url']])>
                        <img @class([$__VIEW_ID__ . "-r1k112r10_k11r2k11l111-{$friend['id']}", 'y360-avatar-sm']) @attr(['src' => $friend['avatar_url'], 'alt' => ''])>
                        <span @class([$__VIEW_ID__ . "-r1k112r10_k11r2k11l112-{$friend['id']}"])>@startMarker('output', "r1k112r10_k11r2k11l112o1-{$friend['id']}"){{ $friend['display_name'] }}@endMarker('output', "r1k112r10_k11r2k11l112o1-{$friend['id']}")</span>
                    </a>
@endforeach
@endMarker('reactive', 'r1k112r10_k11r2k11l1')
                </div>
@endif
@endMarker('reactive', 'r1k112r10_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r10_')

            @startMarker('reactive', 'r1k112r11_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'about_blog')
<div @class([$__VIEW_ID__ . '-r1k112r11_k11'])>
                @startMarker('reactive', 'r1k112r11_k11r1', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['about'] !== '')
<p @class([$__VIEW_ID__ . '-r1k112r11_k11r1k11']) @attr(['style' => 'margin-top:0;white-space:pre-line;'])>@startMarker('output', 'r1k112r11_k11r1k11o1'){{ $owner['about'] }}@endMarker('output', 'r1k112r11_k11r1k11o1')</p>
@endif
@endMarker('reactive', 'r1k112r11_k11r1')
                @startMarker('reactive', 'r1k112r11_k11r2', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['location'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r11_k11r2k11'])><strong @class([$__VIEW_ID__ . '-r1k112r11_k11r2k111'])>{{ trans('y360.profile.location') }}:</strong> @startMarker('output', 'r1k112r11_k11r2k11o1'){{ $owner['location'] }}@endMarker('output', 'r1k112r11_k11r2k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r11_k11r2')
                @startMarker('reactive', 'r1k112r11_k11r3', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['birthday'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r11_k11r3k11'])><strong @class([$__VIEW_ID__ . '-r1k112r11_k11r3k111'])>{{ trans('y360.profile.birthday') }}:</strong> @startMarker('output', 'r1k112r11_k11r3k11o1'){{ $owner['birthday'] }}@endMarker('output', 'r1k112r11_k11r3k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r11_k11r3')
                @startMarker('reactive', 'r1k112r11_k11r4', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['gender'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r11_k11r4k11'])><strong @class([$__VIEW_ID__ . '-r1k112r11_k11r4k111'])>{{ trans('y360.profile.gender') }}:</strong> @startMarker('output', 'r1k112r11_k11r4k11o1'){{ $owner['gender'] }}@endMarker('output', 'r1k112r11_k11r4k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r11_k11r4')
                @startMarker('reactive', 'r1k112r11_k11r5', ['stateKey' => ['owner'], 'type' => 'if'])
                @if(count($owner['interests'] ?? []) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r11_k11r5k11', 'y360-interests'])>
                    <strong @class([$__VIEW_ID__ . '-r1k112r11_k11r5k111'])>Sở thích:</strong>
                    @startMarker('reactive', 'r1k112r11_k11r5k11l1', ['stateKey' => ['owner'], 'type' => 'foreach'])
                    @foreach($owner['interests'] as $interest)
<span @class([$__VIEW_ID__ . "-r1k112r11_k11r5k11l11-{$loop->index}", 'y360-badge'])>@startMarker('output', "r1k112r11_k11r5k11l11o1-{$loop->index}"){{ $interest }}@endMarker('output', "r1k112r11_k11r5k11l11o1-{$loop->index}")</span>
@endforeach
@endMarker('reactive', 'r1k112r11_k11r5k11l1')
                </div>
@endif
@endMarker('reactive', 'r1k112r11_k11r5')
            </div>
@endif
@endMarker('reactive', 'r1k112r11_')

            @startMarker('reactive', 'r1k112r12_', ['stateKey' => ['lists', 'mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'lists')
<div @class([$__VIEW_ID__ . '-r1k112r12_k11'])>
                @startMarker('reactive', 'r1k112r12_k11r1', ['stateKey' => ['lists'], 'type' => 'if'])
                @if(count($lists) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r12_k11r1k11']) @attr(['style' => 'margin:0;'])>{{ trans('y360.profile.no_lists') }}</p>
@endif
@endMarker('reactive', 'r1k112r12_k11r1')
                @startMarker('reactive', 'r1k112r12_k11l2', ['stateKey' => ['lists'], 'type' => 'foreach'])
                @foreach($lists as $list)
<div @class([$__VIEW_ID__ . "-r1k112r12_k11l21-{$list['type']}"]) @attr(['style' => 'margin-bottom:10px;'])>
                    <strong @class([$__VIEW_ID__ . "-r1k112r12_k11l211-{$list['type']}"])>@startMarker('output', "r1k112r12_k11l211o1-{$list['type']}"){{ $list['title'] }}@endMarker('output', "r1k112r12_k11l211o1-{$list['type']}")</strong>
                    <ul @class([$__VIEW_ID__ . "-r1k112r12_k11l212-{$list['type']}"]) @attr(['style' => 'margin:4px 0 0 18px;padding:0;'])>
                        @foreach($list['items'] as $item)
<li @class([$__VIEW_ID__ . "-r1k112r12_k11l212l11-{$list['type']}-{$loop->index}"])>@startMarker('output', "r1k112r12_k11l212l11o1-{$list['type']}-{$loop->index}"){{ $item }}@endMarker('output', "r1k112r12_k11l212l11o1-{$list['type']}-{$loop->index}")</li>
@endforeach
                    </ul>
                </div>
@endforeach
@endMarker('reactive', 'r1k112r12_k11l2')
            </div>
@endif
@endMarker('reactive', 'r1k112r12_')

            @startMarker('reactive', 'r1k112r13_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'blast')
<div @class([$__VIEW_ID__ . '-r1k112r13_k11'])>
                @startMarker('reactive', 'r1k112r13_k11r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                @if(count($latestBlast) === 0)
<div @class([$__VIEW_ID__ . '-r1k112r13_k11r1k11']) @attr(['style' => 'color:var(--y360-muted);'])>Chưa có Blast nào.</div>
@endif
@endMarker('reactive', 'r1k112r13_k11r1')
                @startMarker('reactive', 'r1k112r13_k11r2', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                @if(count($latestBlast) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r13_k11r2k11', 'y360-blast-banner']) @attr(['style' => 'margin-bottom:0;'])>
                    <span @class([$__VIEW_ID__ . '-r1k112r13_k11r2k111', 'y360-blast-icon'])>@startMarker('output', 'r1k112r13_k11r2k111o1'){{ $latestBlast['symbol'] }}@endMarker('output', 'r1k112r13_k11r2k111o1')</span>
                    <div @class([$__VIEW_ID__ . '-r1k112r13_k11r2k112'])>
                        <div @class([$__VIEW_ID__ . '-r1k112r13_k11r2k1121'])>
                            <span @class([$__VIEW_ID__ . '-r1k112r13_k11r2k11211', 'y360-badge'])>@startMarker('output', 'r1k112r13_k11r2k11211o1'){{ $latestBlast['mood_symbol'] }}@endMarker('output', 'r1k112r13_k11r2k11211o1') @startMarker('output', 'r1k112r13_k11r2k11211o2'){{ $latestBlast['mood_label'] }}@endMarker('output', 'r1k112r13_k11r2k11211o2')</span>
                            <span @class([$__VIEW_ID__ . '-r1k112r13_k11r2k11212'])>@startMarker('output', 'r1k112r13_k11r2k11212o1'){!! $latestBlast['content_html'] !!}@endMarker('output', 'r1k112r13_k11r2k11212o1')</span>
                        </div>
                        <div @class([$__VIEW_ID__ . '-r1k112r13_k11r2k1122']) @attr(['style' => 'font-size:12px;color:var(--y360-muted);margin-top:4px;'])>
                            @startMarker('output', 'r1k112r13_k11r2k1122o1'){{ $latestBlast['created_label'] }}@endMarker('output', 'r1k112r13_k11r2k1122o1') ·
                            <a @class([$__VIEW_ID__ . '-r1k112r13_k11r2k11221']) @attr(['href' => $latestBlast['url']])>Trả lời (@startMarker('output', 'r1k112r13_k11r2k11221o1'){{ $latestBlast['reply_count'] }}@endMarker('output', 'r1k112r13_k11r2k11221o1'))</a>
                            @startMarker('reactive', 'r1k112r13_k11r2k1122r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                            @if($latestBlast['link'] !== '')
<span @class([$__VIEW_ID__ . '-r1k112r13_k11r2k1122r1k11'])> · <a @class([$__VIEW_ID__ . '-r1k112r13_k11r2k1122r1k111']) @attr(['href' => $latestBlast['link'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>@startMarker('output', 'r1k112r13_k11r2k1122r1k111o1'){{ $latestBlast['link'] }}@endMarker('output', 'r1k112r13_k11r2k1122r1k111o1')</a></span>
@endif
@endMarker('reactive', 'r1k112r13_k11r2k1122r1')
                        </div>
                    </div>
                </div>
@endif
@endMarker('reactive', 'r1k112r13_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r13_')

            @startMarker('reactive', 'r1k112r14_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'entries')
<div @class([$__VIEW_ID__ . '-r1k112r14_k11'])>
                <form @class([$__VIEW_ID__ . '-r1k112r14_k111', 'y360-entry-search']) @attr(['method' => 'get', 'action' => $blog['entries_url']])>
                    <input @class([$__VIEW_ID__ . '-r1k112r14_k1111']) @attr(['type' => 'search', 'name' => 'q', 'aria-label' => 'Tìm bài viết'])>
                    <button @class([$__VIEW_ID__ . '-r1k112r14_k1112', 'y360-gbtn']) @attr(['type' => 'submit'])>Tìm</button>
                </form>
                @startMarker('reactive', 'r1k112r14_k11r1', ['stateKey' => ['posts'], 'type' => 'if'])
                @if(count($posts) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r14_k11r1k11'])>{{ trans('y360.profile.no_posts') }}</p>
@endif
@endMarker('reactive', 'r1k112r14_k11r1')
                @startMarker('reactive', 'r1k112r14_k11l2', ['stateKey' => ['posts'], 'type' => 'foreach'])
                @foreach($posts as $post)
<article @class([$__VIEW_ID__ . "-r1k112r14_k11l21-{$post['id']}", 'y360-post-card', 'y360-entry', ($post['is_highlighted'] ? 'is-highlighted' : '')])>
                    <h3 @class([$__VIEW_ID__ . "-r1k112r14_k11l211-{$post['id']}"])>
                        @startMarker('reactive', "r1k112r14_k11l211r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['mood_icon'] !== '')
<span @class([$__VIEW_ID__ . "-r1k112r14_k11l211r1k11-{$post['id']}", 'y360-entry-mood']) @attr(['title' => $post['mood']])>@startMarker('output', "r1k112r14_k11l211r1k11o1-{$post['id']}"){{ $post['mood_icon'] }}@endMarker('output', "r1k112r14_k11l211r1k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "r1k112r14_k11l211r1-{$post['id']}")
                        @startMarker('reactive', "r1k112r14_k11l211r2-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['is_highlighted'])
<span @class([$__VIEW_ID__ . "-r1k112r14_k11l211r2k11-{$post['id']}", 'y360-highlight-star']) @attr(['title' => trans('y360.portal.highlighted_badge')])>★</span>
@endif
@endMarker('reactive', "r1k112r14_k11l211r2-{$post['id']}")
                        <a @class([$__VIEW_ID__ . "-r1k112r14_k11l2111-{$post['id']}"]) @attr(['href' => $post['url']])>@startMarker('output', "r1k112r14_k11l2111o1-{$post['id']}"){{ $post['title'] }}@endMarker('output', "r1k112r14_k11l2111o1-{$post['id']}")</a>
                    </h3>
                    <div @class([$__VIEW_ID__ . "-r1k112r14_k11l212-{$post['id']}", 'y360-entry-meta'])>
                        <span @class([$__VIEW_ID__ . "-r1k112r14_k11l2121-{$post['id']}"])>Đăng ngày: @startMarker('output', "r1k112r14_k11l2121o1-{$post['id']}"){{ $post['published_label'] }}@endMarker('output', "r1k112r14_k11l2121o1-{$post['id']}")</span>
                        @startMarker('reactive', "r1k112r14_k11l212r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['folder_name'] !== '')
<span @class([$__VIEW_ID__ . "-r1k112r14_k11l212r1k11-{$post['id']}"])>Thư mục: <a @class([$__VIEW_ID__ . "-r1k112r14_k11l212r1k111-{$post['id']}"]) @attr(['href' => ($blog['entries_url']).'?folder='.($post['folder_slug'])])>@startMarker('output', "r1k112r14_k11l212r1k111o1-{$post['id']}"){{ $post['folder_name'] }}@endMarker('output', "r1k112r14_k11l212r1k111o1-{$post['id']}")</a></span>
@endif
@endMarker('reactive', "r1k112r14_k11l212r1-{$post['id']}")
                    </div>
                    <p @class([$__VIEW_ID__ . "-r1k112r14_k11l213-{$post['id']}"])>@startMarker('output', "r1k112r14_k11l213o1-{$post['id']}"){!! $post['excerpt_html'] !!}@endMarker('output', "r1k112r14_k11l213o1-{$post['id']}")</p>
                    <div @class([$__VIEW_ID__ . "-r1k112r14_k11l214-{$post['id']}", 'y360-entry-foot'])>
                        <span @class([$__VIEW_ID__ . "-r1k112r14_k11l2141-{$post['id']}"])>@startMarker('output', "r1k112r14_k11l2141o1-{$post['id']}"){{ $post['visibility_label'] }}@endMarker('output', "r1k112r14_k11l2141o1-{$post['id']}")</span> |
                        <span @class([$__VIEW_ID__ . "-r1k112r14_k11l2142-{$post['id']}"])>@startMarker('output', "r1k112r14_k11l2142o1-{$post['id']}"){{ $post['view_count'] }}@endMarker('output', "r1k112r14_k11l2142o1-{$post['id']}") @startMarker('output', "r1k112r14_k11l2142o2-{$post['id']}"){{ trans('y360.blog.views') }}@endMarker('output', "r1k112r14_k11l2142o2-{$post['id']}")</span> |
                        <a @class([$__VIEW_ID__ . "-r1k112r14_k11l2143-{$post['id']}"]) @attr(['href' => ($post['url']).'#comments'])>Lời bình (@startMarker('output', "r1k112r14_k11l2143o1-{$post['id']}"){{ $post['comment_count'] }}@endMarker('output', "r1k112r14_k11l2143o1-{$post['id']}"))</a>
                    </div>
                </article>
@endforeach
@endMarker('reactive', 'r1k112r14_k11l2')
                <div @class([$__VIEW_ID__ . '-r1k112r14_k112', 'y360-pagebar'])>
                    <a @class([$__VIEW_ID__ . '-r1k112r14_k1121']) @attr(['href' => $blog['entries_url']])>{{ trans('y360.profile.view_all_posts') }}</a>
                    <a @class([$__VIEW_ID__ . '-r1k112r14_k1122']) @attr(['href' => $blog['rss_url']])>{{ trans('y360.profile.rss_feed') }}</a>
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r14_')

            @startMarker('reactive', 'r1k112r15_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'music')
<div @class([$__VIEW_ID__ . '-r1k112r15_k11', 'y360-music-box'])>
                @startMarker('reactive', 'r1k112r15_k11r1', ['stateKey' => ['audioConfig', 'blogSettings'], 'type' => 'if'])
                @if(!$audioConfig['enabled'] && $blogSettings['music_title'] === '')
<div @class([$__VIEW_ID__ . '-r1k112r15_k11r1k11']) @attr(['style' => 'color:var(--y360-muted);font-size:12px;'])>
                    Chưa bật nhạc nền. Chủ blog có thể chọn HTML5 Audio, Spotify, SoundCloud hoặc YouTube trong Blog Studio.
                </div>
@endif
@endMarker('reactive', 'r1k112r15_k11r1')
                @startMarker('reactive', 'r1k112r15_k11r2', ['stateKey' => ['audioConfig', 'blogSettings'], 'type' => 'if'])
                @if($audioConfig['enabled'] || $blogSettings['music_title'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r15_k11r2k11'])>
                    <div @class([$__VIEW_ID__ . '-r1k112r15_k11r2k111'])><strong @class([$__VIEW_ID__ . '-r1k112r15_k11r2k1111'])>🎵 @startMarker('output', 'r1k112r15_k11r2k1111o1'){{ $audioConfig['title'] !== '' ? $audioConfig['title'] : $blogSettings['music_title'] }}@endMarker('output', 'r1k112r15_k11r2k1111o1')</strong></div>
                    @startMarker('reactive', 'r1k112r15_k11r2k11r1', ['stateKey' => ['audioConfig'], 'type' => 'if'])
                    @if(($audioConfig['artist'] ?? '') !== '')
<div @class([$__VIEW_ID__ . '-r1k112r15_k11r2k11r1k11']) @attr(['style' => 'font-size:12px;color:var(--y360-muted);'])>@startMarker('output', 'r1k112r15_k11r2k11r1k11o1'){{ $audioConfig['artist'] }}@endMarker('output', 'r1k112r15_k11r2k11r1k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r15_k11r2k11r1')
                    @startMarker('reactive', 'r1k112r15_k11r2k11r2', ['stateKey' => ['audioConfig'], 'type' => 'if'])
                    @if($audioConfig['provider'] === 'youtube' && $audioConfig['embed_url'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r15_k11r2k11r2k11']) @attr(['style' => 'margin-top:8px;'])>
                        <iframe @class([$__VIEW_ID__ . '-r1k112r15_k11r2k11r2k111']) @attr(['src' => $audioConfig['embed_url'], 'width' => '220', 'height' => '200', 'style' => 'width:100%;min-width:220px;min-height:200px;border:0;border-radius:4px;', 'title' => 'YouTube Blog Module', 'allow' => 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture', 'allowfullscreen' => true, 'referrerpolicy' => 'strict-origin-when-cross-origin'])></iframe>
                    </div>
@endif
@endMarker('reactive', 'r1k112r15_k11r2k11r2')
                    @startMarker('reactive', 'r1k112r15_k11r2k11r3', ['stateKey' => ['audioConfig', 'blogSettings'], 'type' => 'if'])
                    @if($blogSettings['music_url'] !== '' && ($audioConfig['provider'] ?? 'none') === 'none')
<div @class([$__VIEW_ID__ . '-r1k112r15_k11r2k11r3k11']) @attr(['style' => 'margin-top:6px;'])>
                        <a @class([$__VIEW_ID__ . '-r1k112r15_k11r2k11r3k111']) @attr(['href' => $blogSettings['music_url'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>Nghe bài hát ↗</a>
                    </div>
@endif
@endMarker('reactive', 'r1k112r15_k11r2k11r3')
                </div>
@endif
@endMarker('reactive', 'r1k112r15_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r15_')

            @startMarker('reactive', 'r1k112r16_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'guestbook')
<div @class([$__VIEW_ID__ . '-r1k112r16_k11'])>
                @startMarker('reactive', 'r1k112r16_k11r1', ['stateKey' => ['guestbookEntries'], 'type' => 'if'])
                @if(count($guestbookEntries) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r16_k11r1k11']) @attr(['style' => 'margin:0 0 8px;color:var(--y360-muted);'])>Chưa có lưu bút nào.</p>
@endif
@endMarker('reactive', 'r1k112r16_k11r1')
                @startMarker('reactive', 'r1k112r16_k11l2', ['stateKey' => ['guestbookEntries'], 'type' => 'foreach'])
                @foreach($guestbookEntries as $gb)
<div @class([$__VIEW_ID__ . "-r1k112r16_k11l21-{$gb['id']}"]) @attr(['style' => 'margin-bottom:8px;padding-bottom:6px;border-bottom:1px dashed var(--y360-border);'])>
                    <div @class([$__VIEW_ID__ . "-r1k112r16_k11l211-{$gb['id']}"])><strong @class([$__VIEW_ID__ . "-r1k112r16_k11l2111-{$gb['id']}"])><a @class([$__VIEW_ID__ . "-r1k112r16_k11l21111-{$gb['id']}"]) @attr(['href' => $gb['author_url']])>@startMarker('output', "r1k112r16_k11l21111o1-{$gb['id']}"){{ $gb['author_name'] }}@endMarker('output', "r1k112r16_k11l21111o1-{$gb['id']}")</a></strong> <small @class([$__VIEW_ID__ . "-r1k112r16_k11l2112-{$gb['id']}"]) @attr(['style' => 'color:var(--y360-muted);'])>@startMarker('output', "r1k112r16_k11l2112o1-{$gb['id']}"){{ $gb['created_label'] }}@endMarker('output', "r1k112r16_k11l2112o1-{$gb['id']}")</small></div>
                    <div @class([$__VIEW_ID__ . "-r1k112r16_k11l212-{$gb['id']}"]) @attr(['style' => 'font-size:12px;white-space:pre-line;'])>@startMarker('output', "r1k112r16_k11l212o1-{$gb['id']}"){!! $gb['content_html'] !!}@endMarker('output', "r1k112r16_k11l212o1-{$gb['id']}")</div>
                </div>
@endforeach
@endMarker('reactive', 'r1k112r16_k11l2')
                <a @class([$__VIEW_ID__ . '-r1k112r16_k111', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $blog['guestbook_url']])>Mở Sổ lưu bút →</a>
            </div>
@endif
@endMarker('reactive', 'r1k112r16_')

            @startMarker('reactive', 'r1k112r17_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'recent_comments')
<div @class([$__VIEW_ID__ . '-r1k112r17_k11'])>
                @startMarker('reactive', 'r1k112r17_k11r1', ['stateKey' => ['recentComments'], 'type' => 'if'])
                @if(count($recentComments) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r17_k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa có bình luận mới.</p>
@endif
@endMarker('reactive', 'r1k112r17_k11r1')
                @startMarker('reactive', 'r1k112r17_k11r2', ['stateKey' => ['recentComments'], 'type' => 'if'])
                @if(count($recentComments) > 0)
<ul @class([$__VIEW_ID__ . '-r1k112r17_k11r2k11', 'list', 'y360-module-list'])>
                    @startMarker('reactive', 'r1k112r17_k11r2k11l1', ['stateKey' => ['recentComments'], 'type' => 'foreach'])
                    @foreach($recentComments as $cm)
<li @class([$__VIEW_ID__ . "-r1k112r17_k11r2k11l11-{$cm['id']}"])>
                        <a @class([$__VIEW_ID__ . "-r1k112r17_k11r2k11l111-{$cm['id']}"]) @attr(['href' => $cm['post_url']])><strong @class([$__VIEW_ID__ . "-r1k112r17_k11r2k11l1111-{$cm['id']}"])>@startMarker('output', "r1k112r17_k11r2k11l1111o1-{$cm['id']}"){{ $cm['author_name'] }}@endMarker('output', "r1k112r17_k11r2k11l1111o1-{$cm['id']}")</strong>: <span @class([$__VIEW_ID__ . "-r1k112r17_k11r2k11l1112-{$cm['id']}"])>@startMarker('output', "r1k112r17_k11r2k11l1112o1-{$cm['id']}"){!! $cm['excerpt_html'] !!}@endMarker('output', "r1k112r17_k11r2k11l1112o1-{$cm['id']}")</span></a>
                    </li>
@endforeach
@endMarker('reactive', 'r1k112r17_k11r2k11l1')
                </ul>
@endif
@endMarker('reactive', 'r1k112r17_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r17_')

            @startMarker('reactive', 'r1k112r18_', ['stateKey' => ['mod', 'visitors'], 'type' => 'if'])
            @if($mod['module_type'] === 'visitors')
<div @class([$__VIEW_ID__ . '-r1k112r18_k11'])>
                @startMarker('reactive', 'r1k112r18_k11r1', ['stateKey' => ['visitors'], 'type' => 'if'])
                @if(count($visitors) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r18_k11r1k11'])>{{ trans('y360.profile.no_visitors') }}</p>
@endif
@endMarker('reactive', 'r1k112r18_k11r1')
                @startMarker('reactive', 'r1k112r18_k11l2', ['stateKey' => ['visitors'], 'type' => 'foreach'])
                @foreach($visitors as $visitor)
<div @class([$__VIEW_ID__ . "-r1k112r18_k11l21-{$visitor['id']}"]) @attr(['style' => 'display:flex;align-items:center;gap:8px;margin-bottom:8px;'])>
                    <img @class([$__VIEW_ID__ . "-r1k112r18_k11l211-{$visitor['id']}", 'y360-avatar-sm']) @attr(['src' => $visitor['avatar_url'], 'alt' => ''])>
                    <div @class([$__VIEW_ID__ . "-r1k112r18_k11l212-{$visitor['id']}"])>
                        <div @class([$__VIEW_ID__ . "-r1k112r18_k11l2121-{$visitor['id']}"])><a @class([$__VIEW_ID__ . "-r1k112r18_k11l21211-{$visitor['id']}"]) @attr(['href' => $visitor['profile_url']])>@startMarker('output', "r1k112r18_k11l21211o1-{$visitor['id']}"){{ $visitor['display_name'] }}@endMarker('output', "r1k112r18_k11l21211o1-{$visitor['id']}")</a></div>
                        <small @class([$__VIEW_ID__ . "-r1k112r18_k11l2122-{$visitor['id']}"]) @attr(['style' => 'color:var(--y360-muted);'])>@startMarker('output', "r1k112r18_k11l2122o1-{$visitor['id']}"){{ $visitor['visited_label'] }}@endMarker('output', "r1k112r18_k11l2122o1-{$visitor['id']}")</small>
                    </div>
                </div>
@endforeach
@endMarker('reactive', 'r1k112r18_k11l2')
            </div>
@endif
@endMarker('reactive', 'r1k112r18_')

            @startMarker('reactive', 'r1k112r19_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'favorite_blogs')
<div @class([$__VIEW_ID__ . '-r1k112r19_k11'])>
                @startMarker('reactive', 'r1k112r19_k11r1', ['stateKey' => ['favoriteBlogs'], 'type' => 'if'])
                @if(count($favoriteBlogs) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r19_k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa thêm Blog yêu thích nào.</p>
@endif
@endMarker('reactive', 'r1k112r19_k11r1')
                @startMarker('reactive', 'r1k112r19_k11r2', ['stateKey' => ['favoriteBlogs'], 'type' => 'if'])
                @if(count($favoriteBlogs) > 0)
<ul @class([$__VIEW_ID__ . '-r1k112r19_k11r2k11', 'list', 'y360-module-list'])>
                    @startMarker('reactive', 'r1k112r19_k11r2k11l1', ['stateKey' => ['favoriteBlogs'], 'type' => 'foreach'])
                    @foreach($favoriteBlogs as $fb)
<li @class([$__VIEW_ID__ . "-r1k112r19_k11r2k11l11-{$fb['id']}"])>
                        <a @class([$__VIEW_ID__ . "-r1k112r19_k11r2k11l111-{$fb['id']}"]) @attr(['href' => $fb['url']])>★ @startMarker('output', "r1k112r19_k11r2k11l111o1-{$fb['id']}"){{ $fb['title'] }}@endMarker('output', "r1k112r19_k11r2k11l111o1-{$fb['id']}") (@startMarker('output', "r1k112r19_k11r2k11l111o2-{$fb['id']}"){{ $fb['owner_name'] }}@endMarker('output', "r1k112r19_k11r2k11l111o2-{$fb['id']}"))</a>
                    </li>
@endforeach
@endMarker('reactive', 'r1k112r19_k11r2k11l1')
                </ul>
@endif
@endMarker('reactive', 'r1k112r19_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r19_')

            @startMarker('reactive', 'r1k112r20_', ['stateKey' => ['mod', 'photos'], 'type' => 'if'])
            @if($mod['module_type'] === 'photos')
<div @class([$__VIEW_ID__ . '-r1k112r20_k11'])>
                @startMarker('reactive', 'r1k112r20_k11r1', ['stateKey' => ['photos'], 'type' => 'if'])
                @if(count($photos) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r20_k11r1k11']) @attr(['style' => 'margin:0 0 8px;color:var(--y360-muted);'])>Album chưa có ảnh.</p>
@endif
@endMarker('reactive', 'r1k112r20_k11r1')
                <div @class([$__VIEW_ID__ . '-r1k112r20_k111', 'y360-photo-thumbs'])>
                    @startMarker('reactive', 'r1k112r20_k111l1', ['stateKey' => ['photos'], 'type' => 'foreach'])
                    @foreach($photos as $ph)
<a @class([$__VIEW_ID__ . "-r1k112r20_k111l11-{$ph['id']}"]) @attr(['href' => $ph['page_url']])>
                        <img @class([$__VIEW_ID__ . "-r1k112r20_k111l111-{$ph['id']}"]) @attr(['src' => $ph['url'], 'alt' => $ph['caption'] !== '' ? $ph['caption'] : $ph['album'], 'loading' => 'lazy'])>
                    </a>
@endforeach
@endMarker('reactive', 'r1k112r20_k111l1')
                </div>
                <a @class([$__VIEW_ID__ . '-r1k112r20_k112']) @attr(['href' => ($blog['home_url']).'/album'])>Xem album →</a>
            </div>
@endif
@endMarker('reactive', 'r1k112r20_')

            @startMarker('reactive', 'r1k112r21_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'counter')
<div @class([$__VIEW_ID__ . '-r1k112r21_k11'])>
                <div @class([$__VIEW_ID__ . '-r1k112r21_k111']) @attr(['style' => 'display:flex;justify-content:space-between;margin-bottom:6px;'])>
                    <span @class([$__VIEW_ID__ . '-r1k112r21_k1111'])>{{ trans('y360.portal.pageviews') }}:</span>
                    <strong @class([$__VIEW_ID__ . '-r1k112r21_k1112'])>@startMarker('output', 'r1k112r21_k1112o1'){{ $blog['pageview_count'] }}@endMarker('output', 'r1k112r21_k1112o1')</strong>
                </div>
                @startMarker('reactive', 'r1k112r21_k11l1', ['stateKey' => ['blog'], 'type' => 'foreach'])
                @foreach($blog['stats'] ?? [] as $st)
<div @class([$__VIEW_ID__ . "-r1k112r21_k11l11-{$st['key']}"]) @attr(['style' => 'display:flex;justify-content:space-between;margin-bottom:6px;'])>
                    <span @class([$__VIEW_ID__ . "-r1k112r21_k11l111-{$st['key']}"])>@startMarker('output', "r1k112r21_k11l111o1-{$st['key']}"){{ $st['label'] }}@endMarker('output', "r1k112r21_k11l111o1-{$st['key']}"):</span>
                    <strong @class([$__VIEW_ID__ . "-r1k112r21_k11l112-{$st['key']}"])>@startMarker('output', "r1k112r21_k11l112o1-{$st['key']}"){{ $st['value'] }}@endMarker('output', "r1k112r21_k11l112o1-{$st['key']}")</strong>
                </div>
@endforeach
@endMarker('reactive', 'r1k112r21_k11l1')
                <div @class([$__VIEW_ID__ . '-r1k112r21_k112']) @attr(['style' => 'display:flex;justify-content:space-between;'])>
                    <span @class([$__VIEW_ID__ . '-r1k112r21_k1121'])>{{ trans('y360.portal.online_now') }}:</span>
                    <span @class([$__VIEW_ID__ . '-r1k112r21_k1122', 'y360-badge'])>● @startMarker('output', 'r1k112r21_k1122o1'){{ $blog['online_count'] }}@endMarker('output', 'r1k112r21_k1122o1') đang xem</span>
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r21_')

            @startMarker('reactive', 'r1k112r22_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'custom_rich')
<div @class([$__VIEW_ID__ . '-r1k112r22_k11', 'y360-prose'])>
                @startMarker('output', 'r1k112r22_k11o1'){!! $mod['config']['rendered_html'] ?? '' !!}@endMarker('output', 'r1k112r22_k11o1')
            </div>
@endif
@endMarker('reactive', 'r1k112r22_')
        </div>
    </section>
@endif
@endMarker('reactive', 'r1')
@endWrapper
