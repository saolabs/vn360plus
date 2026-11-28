@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($mod =  [], $blog =  [], $owner =  [], $blogSettings =  [], $latestBlast =  [], $posts =  [], $friends =  [], $visitors =  [], $lists =  [], $tags =  [], $folders =  [], $calendar =  [], $recentComments =  [], $guestbookEntries =  [], $favoriteBlogs =  [], $relationship =  [], $audioConfig =  [], $isOwner =  false, $csrfToken =  '')
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['isOwner', 'mod'], 'type' => 'if'])
@if($mod['is_visible'] || $isOwner)
<section @class([$__VIEW_ID__ . '-r1k11', 'y360-box', 'ycntmod', 'y360-portal-module', ($mod['hide_title'] ? 'is-title-hidden' : ''), (!$mod['is_visible'] ? 'is-module-hidden' : '')]) @attr(['id' => $mod['dom_id'], 'data-module-key' => $mod['module_key'], 'data-module-type' => $mod['module_type'], 'data-hide-title' => $mod['hide_title'] ? '1' : '0', 'data-is-visible' => $mod['is_visible'] ? '1' : '0'])>
        <div @class([$__VIEW_ID__ . '-r1k111', 'y360-box-head', 'rctop'])>
            <span @class([$__VIEW_ID__ . '-r1k1111', 'y360-mod-drag-handle']) @attr(['title' => 'Kéo thanh tiêu đề để sắp xếp'])>
                <span @class([$__VIEW_ID__ . '-r1k11111', 'y360-drag-grip'])>⋮⋮</span>
                <span @class([$__VIEW_ID__ . '-r1k11112', 'y360-mod-title-text'])>@startMarker('output', 'r1k11112o1'){{ $mod['title'] }}@endMarker('output', 'r1k11112o1')</span>
            </span>
            @startMarker('reactive', 'r1k111r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
            @if($isOwner)
<div @class([$__VIEW_ID__ . '-r1k111r1k11', 'y360-mod-edit-controls', 'platform-protected-island'])>
                <button @class([$__VIEW_ID__ . '-r1k111r1k111', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'up', 'title' => 'Lên'])>↑</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k112', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'down', 'title' => 'Xuống'])>↓</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k113', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'switch-col', 'title' => 'Chuyển cột'])>⇄</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k114', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'toggle-title'])>@startMarker('output', 'r1k111r1k114o1'){{ $mod['hide_title'] ? 'Hiện tiêu đề' : 'Ẩn tiêu đề' }}@endMarker('output', 'r1k111r1k114o1')</button>
                <button @class([$__VIEW_ID__ . '-r1k111r1k115', 'y360-mini-btn']) @attr(['type' => 'button', 'data-mod-action' => 'toggle-visible'])>@startMarker('output', 'r1k111r1k115o1'){{ $mod['is_visible'] ? 'Ẩn khối' : 'Hiện lại' }}@endMarker('output', 'r1k111r1k115o1')</button>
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
                <div @class([$__VIEW_ID__ . '-r1k112r2k111']) @attr(['style' => 'display:flex;gap:12px;align-items:center;'])>
                    <img @class([$__VIEW_ID__ . '-r1k112r2k1111', 'y360-avatar']) @attr(['src' => $owner['avatar_url'], 'alt' => $owner['display_name'], 'width' => '88', 'height' => '88'])>
                    <div @class([$__VIEW_ID__ . '-r1k112r2k1112'])>
                        <h2 @class([$__VIEW_ID__ . '-r1k112r2k11121']) @attr(['style' => 'margin:0 0 4px;font-size:16px;'])>@startMarker('output', 'r1k112r2k11121o1'){{ $owner['display_name'] }}@endMarker('output', 'r1k112r2k11121o1')</h2>
                        <div @class([$__VIEW_ID__ . '-r1k112r2k11122']) @attr(['style' => 'color:var(--y360-muted);'])>@@startMarker('output', 'r1k112r2k11122o1'){{ $owner['username'] }}@endMarker('output', 'r1k112r2k11122o1')</div>
                        @startMarker('reactive', 'r1k112r2k1112r1', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['is_plus'])
<span @class([$__VIEW_ID__ . '-r1k112r2k1112r1k11', 'y360-badge'])>{{ trans('y360.profile.plus_badge') }}</span>
@endif
@endMarker('reactive', 'r1k112r2k1112r1')
                        @startMarker('reactive', 'r1k112r2k1112r2', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['tagline'] !== '')
<p @class([$__VIEW_ID__ . '-r1k112r2k1112r2k11']) @attr(['style' => 'margin:6px 0 0;font-style:italic;'])>@startMarker('output', 'r1k112r2k1112r2k11o1'){{ $owner['tagline'] }}@endMarker('output', 'r1k112r2k1112r2k11o1')</p>
@endif
@endMarker('reactive', 'r1k112r2k1112r2')
                    </div>
                </div>
                <div @class([$__VIEW_ID__ . '-r1k112r2k112']) @attr(['style' => 'margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;'])>
                    @startMarker('reactive', 'r1k112r2k112r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
                    @if($isOwner)
<a @class([$__VIEW_ID__ . '-r1k112r2k112r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat'])>{{ trans('y360.nav.settings') }}</a>
@endif
@endMarker('reactive', 'r1k112r2k112r1')
                    @startMarker('reactive', 'r1k112r2k112r2', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'none')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r2k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($owner['username'])])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r2k112', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.profile.add_friend') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r2')
                    @startMarker('reactive', 'r1k112r2k112r3', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'pending_sent')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r3k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id'])])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r3k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r3k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r3k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.profile.cancel_request') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r3')
                    @startMarker('reactive', 'r1k112r2k112r4', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'pending_received')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r4k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id']).'/chap-nhan'])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r4k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r4k112', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.profile.accept_friend') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r4')
                    @startMarker('reactive', 'r1k112r2k112r5', ['stateKey' => ['relationship'], 'type' => 'if'])
                    @if($relationship['status'] === 'accepted')
<form @class([$__VIEW_ID__ . '-r1k112r2k112r5k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id'])])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r5k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-r1k112r2k112r5k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-r1k112r2k112r5k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.profile.unfriend') }}</button>
                    </form>
@endif
@endMarker('reactive', 'r1k112r2k112r5')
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
                <div @class([$__VIEW_ID__ . '-r1k112r4k111']) @attr(['style' => 'font-weight:700;margin-bottom:6px;display:flex;justify-content:space-between;'])>
                    <span @class([$__VIEW_ID__ . '-r1k112r4k1111'])>@startMarker('output', 'r1k112r4k1111o1'){{ $calendar['month_label'] }}@endMarker('output', 'r1k112r4k1111o1')</span>
                    <a @class([$__VIEW_ID__ . '-r1k112r4k1112']) @attr(['href' => ($blog['entries_url']).'?month='.($calendar['month_param'])])>Xem tháng</a>
                </div>
                <div @class([$__VIEW_ID__ . '-r1k112r4k112']) @attr(['style' => 'font-size:12px;color:var(--y360-muted);'])>
                    Hôm nay: ngày @startMarker('output', 'r1k112r4k112o1'){{ $calendar['today'] }}@endMarker('output', 'r1k112r4k112o1') · Ngày có bài:
                    @startMarker('reactive', 'r1k112r4k112r1', ['stateKey' => ['calendar'], 'type' => 'if'])
                    @if(count($calendar['active_days']) === 0)
<span @class([$__VIEW_ID__ . '-r1k112r4k112r1k11'])>chưa có</span>
@endif
@endMarker('reactive', 'r1k112r4k112r1')
                    @startMarker('reactive', 'r1k112r4k112l2', ['stateKey' => ['calendar'], 'type' => 'foreach'])
                    @foreach($calendar['active_days'] as $d)
<span @class([$__VIEW_ID__ . "-r1k112r4k112l21-{$loop->index}", 'y360-badge']) @attr(['style' => 'margin-right:4px;'])>@startMarker('output', "r1k112r4k112l21o1-{$loop->index}"){{ $d }}@endMarker('output', "r1k112r4k112l21o1-{$loop->index}")</span>
@endforeach
@endMarker('reactive', 'r1k112r4k112l2')
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r4')

            @startMarker('reactive', 'r1k112r5', ['stateKey' => ['folders', 'mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'folders')
<div @class([$__VIEW_ID__ . '-r1k112r5k11'])>
                @startMarker('reactive', 'r1k112r5k11r1', ['stateKey' => ['folders'], 'type' => 'if'])
                @if(count($folders) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r5k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa tạo thư mục phân loại nào.</p>
@endif
@endMarker('reactive', 'r1k112r5k11r1')
                @startMarker('reactive', 'r1k112r5k11r2', ['stateKey' => ['folders'], 'type' => 'if'])
                @if(count($folders) > 0)
<ul @class([$__VIEW_ID__ . '-r1k112r5k11r2k11', 'list', 'y360-module-list'])>
                    @startMarker('reactive', 'r1k112r5k11r2k11l1', ['stateKey' => ['folders'], 'type' => 'foreach'])
                    @foreach($folders as $f)
<li @class([$__VIEW_ID__ . "-r1k112r5k11r2k11l11-{$f['id']}"])>
                        <a @class([$__VIEW_ID__ . "-r1k112r5k11r2k11l111-{$f['id']}"]) @attr(['href' => $f['url']])>📁 @startMarker('output', "r1k112r5k11r2k11l111o1-{$f['id']}"){{ $f['name'] }}@endMarker('output', "r1k112r5k11r2k11l111o1-{$f['id']}")</a>
                        <span @class([$__VIEW_ID__ . "-r1k112r5k11r2k11l112-{$f['id']}", 'y360-badge'])>@startMarker('output', "r1k112r5k11r2k11l112o1-{$f['id']}"){{ $f['count'] }}@endMarker('output', "r1k112r5k11r2k11l112o1-{$f['id']}")</span>
                    </li>
@endforeach
@endMarker('reactive', 'r1k112r5k11r2k11l1')
                </ul>
@endif
@endMarker('reactive', 'r1k112r5k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r5')

            @startMarker('reactive', 'r1k112r6', ['stateKey' => ['mod', 'tags'], 'type' => 'if'])
            @if($mod['module_type'] === 'tags')
<div @class([$__VIEW_ID__ . '-r1k112r6k11'])>
                @startMarker('reactive', 'r1k112r6k11r1', ['stateKey' => ['tags'], 'type' => 'if'])
                @if(count($tags) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r6k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa có thẻ nào.</p>
@endif
@endMarker('reactive', 'r1k112r6k11r1')
                @startMarker('reactive', 'r1k112r6k11r2', ['stateKey' => ['tags'], 'type' => 'if'])
                @if(count($tags) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r6k11r2k11']) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;'])>
                    @startMarker('reactive', 'r1k112r6k11r2k11l1', ['stateKey' => ['tags'], 'type' => 'foreach'])
                    @foreach($tags as $tag)
<a @class([$__VIEW_ID__ . "-r1k112r6k11r2k11l11-{$tag['slug']}", 'y360-badge']) @attr(['href' => ($blog['entries_url']).'?tag='.($tag['slug'])])>#@startMarker('output', "r1k112r6k11r2k11l11o1-{$tag['slug']}"){{ $tag['name'] }}@endMarker('output', "r1k112r6k11r2k11l11o1-{$tag['slug']}")</a>
@endforeach
@endMarker('reactive', 'r1k112r6k11r2k11l1')
                </div>
@endif
@endMarker('reactive', 'r1k112r6k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r6')

            @startMarker('reactive', 'r1k112r7', ['stateKey' => ['friends', 'mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'friends')
<div @class([$__VIEW_ID__ . '-r1k112r7k11'])>
                @startMarker('reactive', 'r1k112r7k11r1', ['stateKey' => ['friends'], 'type' => 'if'])
                @if(count($friends) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r7k11r1k11']) @attr(['style' => 'margin:0;'])>{{ trans('y360.profile.no_friends') }}</p>
@endif
@endMarker('reactive', 'r1k112r7k11r1')
                @startMarker('reactive', 'r1k112r7k11r2', ['stateKey' => ['friends'], 'type' => 'if'])
                @if(count($friends) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r7k11r2k11', 'y360-friends-grid'])>
                    @startMarker('reactive', 'r1k112r7k11r2k11l1', ['stateKey' => ['friends'], 'type' => 'foreach'])
                    @foreach($friends as $friend)
<a @class([$__VIEW_ID__ . "-r1k112r7k11r2k11l11-{$friend['id']}", 'y360-friend-tile']) @attr(['href' => $friend['profile_url']])>
                        <img @class([$__VIEW_ID__ . "-r1k112r7k11r2k11l111-{$friend['id']}", 'y360-avatar-sm']) @attr(['src' => $friend['avatar_url'], 'alt' => ''])>
                        <span @class([$__VIEW_ID__ . "-r1k112r7k11r2k11l112-{$friend['id']}"])>@startMarker('output', "r1k112r7k11r2k11l112o1-{$friend['id']}"){{ $friend['display_name'] }}@endMarker('output', "r1k112r7k11r2k11l112o1-{$friend['id']}")</span>
                    </a>
@endforeach
@endMarker('reactive', 'r1k112r7k11r2k11l1')
                </div>
@endif
@endMarker('reactive', 'r1k112r7k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r7')

            @startMarker('reactive', 'r1k112r8', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'about_blog')
<div @class([$__VIEW_ID__ . '-r1k112r8k11'])>
                @startMarker('reactive', 'r1k112r8k11r1', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['about'] !== '')
<p @class([$__VIEW_ID__ . '-r1k112r8k11r1k11']) @attr(['style' => 'margin-top:0;white-space:pre-line;'])>@startMarker('output', 'r1k112r8k11r1k11o1'){{ $owner['about'] }}@endMarker('output', 'r1k112r8k11r1k11o1')</p>
@endif
@endMarker('reactive', 'r1k112r8k11r1')
                @startMarker('reactive', 'r1k112r8k11r2', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['location'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r8k11r2k11'])><strong @class([$__VIEW_ID__ . '-r1k112r8k11r2k111'])>{{ trans('y360.profile.location') }}:</strong> @startMarker('output', 'r1k112r8k11r2k11o1'){{ $owner['location'] }}@endMarker('output', 'r1k112r8k11r2k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r8k11r2')
                @startMarker('reactive', 'r1k112r8k11r3', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['birthday'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r8k11r3k11'])><strong @class([$__VIEW_ID__ . '-r1k112r8k11r3k111'])>{{ trans('y360.profile.birthday') }}:</strong> @startMarker('output', 'r1k112r8k11r3k11o1'){{ $owner['birthday'] }}@endMarker('output', 'r1k112r8k11r3k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r8k11r3')
                @startMarker('reactive', 'r1k112r8k11r4', ['stateKey' => ['owner'], 'type' => 'if'])
                @if($owner['gender'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r8k11r4k11'])><strong @class([$__VIEW_ID__ . '-r1k112r8k11r4k111'])>{{ trans('y360.profile.gender') }}:</strong> @startMarker('output', 'r1k112r8k11r4k11o1'){{ $owner['gender'] }}@endMarker('output', 'r1k112r8k11r4k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r8k11r4')
            </div>
@endif
@endMarker('reactive', 'r1k112r8')

            @startMarker('reactive', 'r1k112r9', ['stateKey' => ['lists', 'mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'lists')
<div @class([$__VIEW_ID__ . '-r1k112r9k11'])>
                @startMarker('reactive', 'r1k112r9k11r1', ['stateKey' => ['lists'], 'type' => 'if'])
                @if(count($lists) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r9k11r1k11']) @attr(['style' => 'margin:0;'])>{{ trans('y360.profile.no_lists') }}</p>
@endif
@endMarker('reactive', 'r1k112r9k11r1')
                @startMarker('reactive', 'r1k112r9k11l2', ['stateKey' => ['lists'], 'type' => 'foreach'])
                @foreach($lists as $list)
<div @class([$__VIEW_ID__ . "-r1k112r9k11l21-{$list['type']}"]) @attr(['style' => 'margin-bottom:10px;'])>
                    <strong @class([$__VIEW_ID__ . "-r1k112r9k11l211-{$list['type']}"])>@startMarker('output', "r1k112r9k11l211o1-{$list['type']}"){{ $list['title'] }}@endMarker('output', "r1k112r9k11l211o1-{$list['type']}")</strong>
                    <ul @class([$__VIEW_ID__ . "-r1k112r9k11l212-{$list['type']}"]) @attr(['style' => 'margin:4px 0 0 18px;padding:0;'])>
                        @foreach($list['items'] as $item)
<li @class([$__VIEW_ID__ . "-r1k112r9k11l212l11-{$list['type']}-{$loop->index}"])>@startMarker('output', "r1k112r9k11l212l11o1-{$list['type']}-{$loop->index}"){{ $item }}@endMarker('output', "r1k112r9k11l212l11o1-{$list['type']}-{$loop->index}")</li>
@endforeach
                    </ul>
                </div>
@endforeach
@endMarker('reactive', 'r1k112r9k11l2')
            </div>
@endif
@endMarker('reactive', 'r1k112r9')

            @startMarker('reactive', 'r1k112r10_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'blast')
<div @class([$__VIEW_ID__ . '-r1k112r10_k11'])>
                @startMarker('reactive', 'r1k112r10_k11r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                @if(count($latestBlast) === 0)
<div @class([$__VIEW_ID__ . '-r1k112r10_k11r1k11']) @attr(['style' => 'color:var(--y360-muted);'])>Chưa có Blast nào.</div>
@endif
@endMarker('reactive', 'r1k112r10_k11r1')
                @startMarker('reactive', 'r1k112r10_k11r2', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                @if(count($latestBlast) > 0)
<div @class([$__VIEW_ID__ . '-r1k112r10_k11r2k11', 'y360-blast-banner']) @attr(['style' => 'margin-bottom:0;'])>
                    <span @class([$__VIEW_ID__ . '-r1k112r10_k11r2k111', 'y360-blast-icon'])>@startMarker('output', 'r1k112r10_k11r2k111o1'){{ $latestBlast['symbol'] }}@endMarker('output', 'r1k112r10_k11r2k111o1')</span>
                    <div @class([$__VIEW_ID__ . '-r1k112r10_k11r2k112'])>
                        <div @class([$__VIEW_ID__ . '-r1k112r10_k11r2k1121'])>
                            <span @class([$__VIEW_ID__ . '-r1k112r10_k11r2k11211', 'y360-badge'])>@startMarker('output', 'r1k112r10_k11r2k11211o1'){{ $latestBlast['mood_symbol'] }}@endMarker('output', 'r1k112r10_k11r2k11211o1') @startMarker('output', 'r1k112r10_k11r2k11211o2'){{ $latestBlast['mood_label'] }}@endMarker('output', 'r1k112r10_k11r2k11211o2')</span>
                            <span @class([$__VIEW_ID__ . '-r1k112r10_k11r2k11212'])>@startMarker('output', 'r1k112r10_k11r2k11212o1'){{ $latestBlast['content'] }}@endMarker('output', 'r1k112r10_k11r2k11212o1')</span>
                        </div>
                        <div @class([$__VIEW_ID__ . '-r1k112r10_k11r2k1122']) @attr(['style' => 'font-size:11px;color:var(--y360-muted);margin-top:4px;'])>
                            @startMarker('output', 'r1k112r10_k11r2k1122o1'){{ $latestBlast['created_label'] }}@endMarker('output', 'r1k112r10_k11r2k1122o1')
                            @startMarker('reactive', 'r1k112r10_k11r2k1122r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                            @if($latestBlast['link'] !== '')
<span @class([$__VIEW_ID__ . '-r1k112r10_k11r2k1122r1k11'])> · <a @class([$__VIEW_ID__ . '-r1k112r10_k11r2k1122r1k111']) @attr(['href' => $latestBlast['link'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>@startMarker('output', 'r1k112r10_k11r2k1122r1k111o1'){{ $latestBlast['link'] }}@endMarker('output', 'r1k112r10_k11r2k1122r1k111o1')</a></span>
@endif
@endMarker('reactive', 'r1k112r10_k11r2k1122r1')
                        </div>
                    </div>
                </div>
@endif
@endMarker('reactive', 'r1k112r10_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r10_')

            @startMarker('reactive', 'r1k112r11_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'entries')
<div @class([$__VIEW_ID__ . '-r1k112r11_k11'])>
                <div @class([$__VIEW_ID__ . '-r1k112r11_k111']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;'])>
                    <a @class([$__VIEW_ID__ . '-r1k112r11_k1111']) @attr(['href' => $blog['entries_url']])>{{ trans('y360.profile.view_all_posts') }}</a>
                    <a @class([$__VIEW_ID__ . '-r1k112r11_k1112']) @attr(['href' => $blog['rss_url']])>{{ trans('y360.profile.rss_feed') }}</a>
                </div>
                @startMarker('reactive', 'r1k112r11_k11r1', ['stateKey' => ['posts'], 'type' => 'if'])
                @if(count($posts) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r11_k11r1k11'])>{{ trans('y360.profile.no_posts') }}</p>
@endif
@endMarker('reactive', 'r1k112r11_k11r1')
                @startMarker('reactive', 'r1k112r11_k11l2', ['stateKey' => ['posts'], 'type' => 'foreach'])
                @foreach($posts as $post)
<article @class([$__VIEW_ID__ . "-r1k112r11_k11l21-{$post['id']}", 'y360-post-card', ($post['is_highlighted'] ? 'is-highlighted' : '')])>
                    <h3 @class([$__VIEW_ID__ . "-r1k112r11_k11l211-{$post['id']}"]) @attr(['style' => 'margin:0 0 4px;'])>
                        @startMarker('reactive', "r1k112r11_k11l211r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['is_highlighted'])
<span @class([$__VIEW_ID__ . "-r1k112r11_k11l211r1k11-{$post['id']}", 'y360-highlight-star']) @attr(['title' => trans('y360.portal.highlighted_badge')])>★</span>
@endif
@endMarker('reactive', "r1k112r11_k11l211r1-{$post['id']}")
                        <a @class([$__VIEW_ID__ . "-r1k112r11_k11l2111-{$post['id']}"]) @attr(['href' => $post['url']])>@startMarker('output', "r1k112r11_k11l2111o1-{$post['id']}"){{ $post['title'] }}@endMarker('output', "r1k112r11_k11l2111o1-{$post['id']}")</a>
                    </h3>
                    <div @class([$__VIEW_ID__ . "-r1k112r11_k11l212-{$post['id']}", 'y360-post-meta'])>
                        <span @class([$__VIEW_ID__ . "-r1k112r11_k11l2121-{$post['id']}"])>@startMarker('output', "r1k112r11_k11l2121o1-{$post['id']}"){{ $post['published_label'] }}@endMarker('output', "r1k112r11_k11l2121o1-{$post['id']}")</span>
                        <span @class([$__VIEW_ID__ . "-r1k112r11_k11l2122-{$post['id']}", 'y360-badge'])>@startMarker('output', "r1k112r11_k11l2122o1-{$post['id']}"){{ $post['visibility_label'] }}@endMarker('output', "r1k112r11_k11l2122o1-{$post['id']}")</span>
                        @startMarker('reactive', "r1k112r11_k11l212r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['folder_name'] !== '')
<span @class([$__VIEW_ID__ . "-r1k112r11_k11l212r1k11-{$post['id']}", 'y360-badge'])>📁 @startMarker('output', "r1k112r11_k11l212r1k11o1-{$post['id']}"){{ $post['folder_name'] }}@endMarker('output', "r1k112r11_k11l212r1k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "r1k112r11_k11l212r1-{$post['id']}")
                        @startMarker('reactive', "r1k112r11_k11l212r2-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . "-r1k112r11_k11l212r2k11-{$post['id']}", 'y360-badge'])>@startMarker('output', "r1k112r11_k11l212r2k11o1-{$post['id']}"){{ $post['mood'] }}@endMarker('output', "r1k112r11_k11l212r2k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "r1k112r11_k11l212r2-{$post['id']}")
                        <span @class([$__VIEW_ID__ . "-r1k112r11_k11l2123-{$post['id']}"])>@startMarker('output', "r1k112r11_k11l2123o1-{$post['id']}"){{ $post['view_count'] }}@endMarker('output', "r1k112r11_k11l2123o1-{$post['id']}") @startMarker('output', "r1k112r11_k11l2123o2-{$post['id']}"){{ trans('y360.blog.views') }}@endMarker('output', "r1k112r11_k11l2123o2-{$post['id']}")</span>
                    </div>
                    <p @class([$__VIEW_ID__ . "-r1k112r11_k11l213-{$post['id']}"]) @attr(['style' => 'margin:0;'])>@startMarker('output', "r1k112r11_k11l213o1-{$post['id']}"){{ $post['excerpt'] }}@endMarker('output', "r1k112r11_k11l213o1-{$post['id']}")</p>
                </article>
@endforeach
@endMarker('reactive', 'r1k112r11_k11l2')
            </div>
@endif
@endMarker('reactive', 'r1k112r11_')

            @startMarker('reactive', 'r1k112r12_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'music')
<div @class([$__VIEW_ID__ . '-r1k112r12_k11', 'y360-music-box'])>
                @startMarker('reactive', 'r1k112r12_k11r1', ['stateKey' => ['audioConfig', 'blogSettings'], 'type' => 'if'])
                @if(!$audioConfig['enabled'] && $blogSettings['music_title'] === '')
<div @class([$__VIEW_ID__ . '-r1k112r12_k11r1k11']) @attr(['style' => 'color:var(--y360-muted);font-size:12px;'])>
                    Chưa bật nhạc nền. Chủ blog có thể chọn HTML5 Audio, Spotify, SoundCloud hoặc YouTube trong Blog Studio.
                </div>
@endif
@endMarker('reactive', 'r1k112r12_k11r1')
                @startMarker('reactive', 'r1k112r12_k11r2', ['stateKey' => ['audioConfig', 'blogSettings'], 'type' => 'if'])
                @if($audioConfig['enabled'] || $blogSettings['music_title'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r12_k11r2k11'])>
                    <div @class([$__VIEW_ID__ . '-r1k112r12_k11r2k111'])><strong @class([$__VIEW_ID__ . '-r1k112r12_k11r2k1111'])>🎵 @startMarker('output', 'r1k112r12_k11r2k1111o1'){{ $audioConfig['title'] !== '' ? $audioConfig['title'] : $blogSettings['music_title'] }}@endMarker('output', 'r1k112r12_k11r2k1111o1')</strong></div>
                    @startMarker('reactive', 'r1k112r12_k11r2k11r1', ['stateKey' => ['audioConfig'], 'type' => 'if'])
                    @if(($audioConfig['artist'] ?? '') !== '')
<div @class([$__VIEW_ID__ . '-r1k112r12_k11r2k11r1k11']) @attr(['style' => 'font-size:12px;color:var(--y360-muted);'])>@startMarker('output', 'r1k112r12_k11r2k11r1k11o1'){{ $audioConfig['artist'] }}@endMarker('output', 'r1k112r12_k11r2k11r1k11o1')</div>
@endif
@endMarker('reactive', 'r1k112r12_k11r2k11r1')
                    @startMarker('reactive', 'r1k112r12_k11r2k11r2', ['stateKey' => ['audioConfig'], 'type' => 'if'])
                    @if($audioConfig['provider'] === 'youtube' && $audioConfig['embed_url'] !== '')
<div @class([$__VIEW_ID__ . '-r1k112r12_k11r2k11r2k11']) @attr(['style' => 'margin-top:8px;'])>
                        <iframe @class([$__VIEW_ID__ . '-r1k112r12_k11r2k11r2k111']) @attr(['src' => $audioConfig['embed_url'], 'width' => '220', 'height' => '200', 'style' => 'width:100%;min-width:220px;min-height:200px;border:0;border-radius:4px;', 'title' => 'YouTube Blog Module', 'allow' => 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture', 'allowfullscreen' => true, 'referrerpolicy' => 'strict-origin-when-cross-origin'])></iframe>
                    </div>
@endif
@endMarker('reactive', 'r1k112r12_k11r2k11r2')
                    @startMarker('reactive', 'r1k112r12_k11r2k11r3', ['stateKey' => ['audioConfig', 'blogSettings'], 'type' => 'if'])
                    @if($blogSettings['music_url'] !== '' && ($audioConfig['provider'] ?? 'none') === 'none')
<div @class([$__VIEW_ID__ . '-r1k112r12_k11r2k11r3k11']) @attr(['style' => 'margin-top:6px;'])>
                        <a @class([$__VIEW_ID__ . '-r1k112r12_k11r2k11r3k111']) @attr(['href' => $blogSettings['music_url'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>Nghe bài hát ↗</a>
                    </div>
@endif
@endMarker('reactive', 'r1k112r12_k11r2k11r3')
                </div>
@endif
@endMarker('reactive', 'r1k112r12_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r12_')

            @startMarker('reactive', 'r1k112r13_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'guestbook')
<div @class([$__VIEW_ID__ . '-r1k112r13_k11'])>
                @startMarker('reactive', 'r1k112r13_k11r1', ['stateKey' => ['guestbookEntries'], 'type' => 'if'])
                @if(count($guestbookEntries) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r13_k11r1k11']) @attr(['style' => 'margin:0 0 8px;color:var(--y360-muted);'])>Chưa có lưu bút nào.</p>
@endif
@endMarker('reactive', 'r1k112r13_k11r1')
                @startMarker('reactive', 'r1k112r13_k11l2', ['stateKey' => ['guestbookEntries'], 'type' => 'foreach'])
                @foreach($guestbookEntries as $gb)
<div @class([$__VIEW_ID__ . "-r1k112r13_k11l21-{$gb['id']}"]) @attr(['style' => 'margin-bottom:8px;padding-bottom:6px;border-bottom:1px dashed var(--y360-border);'])>
                    <div @class([$__VIEW_ID__ . "-r1k112r13_k11l211-{$gb['id']}"])><strong @class([$__VIEW_ID__ . "-r1k112r13_k11l2111-{$gb['id']}"])><a @class([$__VIEW_ID__ . "-r1k112r13_k11l21111-{$gb['id']}"]) @attr(['href' => $gb['author_url']])>@startMarker('output', "r1k112r13_k11l21111o1-{$gb['id']}"){{ $gb['author_name'] }}@endMarker('output', "r1k112r13_k11l21111o1-{$gb['id']}")</a></strong> <small @class([$__VIEW_ID__ . "-r1k112r13_k11l2112-{$gb['id']}"]) @attr(['style' => 'color:var(--y360-muted);'])>@startMarker('output', "r1k112r13_k11l2112o1-{$gb['id']}"){{ $gb['created_label'] }}@endMarker('output', "r1k112r13_k11l2112o1-{$gb['id']}")</small></div>
                    <div @class([$__VIEW_ID__ . "-r1k112r13_k11l212-{$gb['id']}"]) @attr(['style' => 'font-size:12px;white-space:pre-line;'])>@startMarker('output', "r1k112r13_k11l212o1-{$gb['id']}"){{ $gb['content'] }}@endMarker('output', "r1k112r13_k11l212o1-{$gb['id']}")</div>
                </div>
@endforeach
@endMarker('reactive', 'r1k112r13_k11l2')
                <a @class([$__VIEW_ID__ . '-r1k112r13_k111', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $blog['guestbook_url']])>Mở Sổ lưu bút →</a>
            </div>
@endif
@endMarker('reactive', 'r1k112r13_')

            @startMarker('reactive', 'r1k112r14_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'recent_comments')
<div @class([$__VIEW_ID__ . '-r1k112r14_k11'])>
                @startMarker('reactive', 'r1k112r14_k11r1', ['stateKey' => ['recentComments'], 'type' => 'if'])
                @if(count($recentComments) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r14_k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa có bình luận mới.</p>
@endif
@endMarker('reactive', 'r1k112r14_k11r1')
                @startMarker('reactive', 'r1k112r14_k11r2', ['stateKey' => ['recentComments'], 'type' => 'if'])
                @if(count($recentComments) > 0)
<ul @class([$__VIEW_ID__ . '-r1k112r14_k11r2k11', 'list', 'y360-module-list'])>
                    @startMarker('reactive', 'r1k112r14_k11r2k11l1', ['stateKey' => ['recentComments'], 'type' => 'foreach'])
                    @foreach($recentComments as $cm)
<li @class([$__VIEW_ID__ . "-r1k112r14_k11r2k11l11-{$cm['id']}"])>
                        <a @class([$__VIEW_ID__ . "-r1k112r14_k11r2k11l111-{$cm['id']}"]) @attr(['href' => $cm['post_url']])><strong @class([$__VIEW_ID__ . "-r1k112r14_k11r2k11l1111-{$cm['id']}"])>@startMarker('output', "r1k112r14_k11r2k11l1111o1-{$cm['id']}"){{ $cm['author_name'] }}@endMarker('output', "r1k112r14_k11r2k11l1111o1-{$cm['id']}")</strong>: @startMarker('output', "r1k112r14_k11r2k11l111o1-{$cm['id']}"){{ $cm['excerpt'] }}@endMarker('output', "r1k112r14_k11r2k11l111o1-{$cm['id']}")</a>
                    </li>
@endforeach
@endMarker('reactive', 'r1k112r14_k11r2k11l1')
                </ul>
@endif
@endMarker('reactive', 'r1k112r14_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r14_')

            @startMarker('reactive', 'r1k112r15_', ['stateKey' => ['mod', 'visitors'], 'type' => 'if'])
            @if($mod['module_type'] === 'visitors')
<div @class([$__VIEW_ID__ . '-r1k112r15_k11'])>
                @startMarker('reactive', 'r1k112r15_k11r1', ['stateKey' => ['visitors'], 'type' => 'if'])
                @if(count($visitors) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r15_k11r1k11'])>{{ trans('y360.profile.no_visitors') }}</p>
@endif
@endMarker('reactive', 'r1k112r15_k11r1')
                @startMarker('reactive', 'r1k112r15_k11l2', ['stateKey' => ['visitors'], 'type' => 'foreach'])
                @foreach($visitors as $visitor)
<div @class([$__VIEW_ID__ . "-r1k112r15_k11l21-{$visitor['id']}"]) @attr(['style' => 'display:flex;align-items:center;gap:8px;margin-bottom:8px;'])>
                    <img @class([$__VIEW_ID__ . "-r1k112r15_k11l211-{$visitor['id']}", 'y360-avatar-sm']) @attr(['src' => $visitor['avatar_url'], 'alt' => ''])>
                    <div @class([$__VIEW_ID__ . "-r1k112r15_k11l212-{$visitor['id']}"])>
                        <div @class([$__VIEW_ID__ . "-r1k112r15_k11l2121-{$visitor['id']}"])><a @class([$__VIEW_ID__ . "-r1k112r15_k11l21211-{$visitor['id']}"]) @attr(['href' => $visitor['profile_url']])>@startMarker('output', "r1k112r15_k11l21211o1-{$visitor['id']}"){{ $visitor['display_name'] }}@endMarker('output', "r1k112r15_k11l21211o1-{$visitor['id']}")</a></div>
                        <small @class([$__VIEW_ID__ . "-r1k112r15_k11l2122-{$visitor['id']}"]) @attr(['style' => 'color:var(--y360-muted);'])>@startMarker('output', "r1k112r15_k11l2122o1-{$visitor['id']}"){{ $visitor['visited_label'] }}@endMarker('output', "r1k112r15_k11l2122o1-{$visitor['id']}")</small>
                    </div>
                </div>
@endforeach
@endMarker('reactive', 'r1k112r15_k11l2')
            </div>
@endif
@endMarker('reactive', 'r1k112r15_')

            @startMarker('reactive', 'r1k112r16_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'favorite_blogs')
<div @class([$__VIEW_ID__ . '-r1k112r16_k11'])>
                @startMarker('reactive', 'r1k112r16_k11r1', ['stateKey' => ['favoriteBlogs'], 'type' => 'if'])
                @if(count($favoriteBlogs) === 0)
<p @class([$__VIEW_ID__ . '-r1k112r16_k11r1k11']) @attr(['style' => 'margin:0;color:var(--y360-muted);'])>Chưa thêm Blog yêu thích nào.</p>
@endif
@endMarker('reactive', 'r1k112r16_k11r1')
                @startMarker('reactive', 'r1k112r16_k11r2', ['stateKey' => ['favoriteBlogs'], 'type' => 'if'])
                @if(count($favoriteBlogs) > 0)
<ul @class([$__VIEW_ID__ . '-r1k112r16_k11r2k11', 'list', 'y360-module-list'])>
                    @startMarker('reactive', 'r1k112r16_k11r2k11l1', ['stateKey' => ['favoriteBlogs'], 'type' => 'foreach'])
                    @foreach($favoriteBlogs as $fb)
<li @class([$__VIEW_ID__ . "-r1k112r16_k11r2k11l11-{$fb['id']}"])>
                        <a @class([$__VIEW_ID__ . "-r1k112r16_k11r2k11l111-{$fb['id']}"]) @attr(['href' => $fb['url']])>★ @startMarker('output', "r1k112r16_k11r2k11l111o1-{$fb['id']}"){{ $fb['title'] }}@endMarker('output', "r1k112r16_k11r2k11l111o1-{$fb['id']}") (@startMarker('output', "r1k112r16_k11r2k11l111o2-{$fb['id']}"){{ $fb['owner_name'] }}@endMarker('output', "r1k112r16_k11r2k11l111o2-{$fb['id']}"))</a>
                    </li>
@endforeach
@endMarker('reactive', 'r1k112r16_k11r2k11l1')
                </ul>
@endif
@endMarker('reactive', 'r1k112r16_k11r2')
            </div>
@endif
@endMarker('reactive', 'r1k112r16_')

            @startMarker('reactive', 'r1k112r17_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'counter')
<div @class([$__VIEW_ID__ . '-r1k112r17_k11'])>
                <div @class([$__VIEW_ID__ . '-r1k112r17_k111']) @attr(['style' => 'display:flex;justify-content:space-between;margin-bottom:6px;'])>
                    <span @class([$__VIEW_ID__ . '-r1k112r17_k1111'])>{{ trans('y360.portal.pageviews') }}:</span>
                    <strong @class([$__VIEW_ID__ . '-r1k112r17_k1112'])>@startMarker('output', 'r1k112r17_k1112o1'){{ $blog['pageview_count'] }}@endMarker('output', 'r1k112r17_k1112o1')</strong>
                </div>
                <div @class([$__VIEW_ID__ . '-r1k112r17_k112']) @attr(['style' => 'display:flex;justify-content:space-between;'])>
                    <span @class([$__VIEW_ID__ . '-r1k112r17_k1121'])>{{ trans('y360.portal.online_now') }}:</span>
                    <span @class([$__VIEW_ID__ . '-r1k112r17_k1122', 'y360-badge'])>● @startMarker('output', 'r1k112r17_k1122o1'){{ $blog['online_count'] }}@endMarker('output', 'r1k112r17_k1122o1') đang xem</span>
                </div>
            </div>
@endif
@endMarker('reactive', 'r1k112r17_')

            @startMarker('reactive', 'r1k112r18_', ['stateKey' => ['mod'], 'type' => 'if'])
            @if($mod['module_type'] === 'custom_rich')
<div @class([$__VIEW_ID__ . '-r1k112r18_k11', 'y360-prose'])>
                @startMarker('output', 'r1k112r18_k11o1'){!! $mod['config']['rendered_html'] ?? '' !!}@endMarker('output', 'r1k112r18_k11o1')
            </div>
@endif
@endMarker('reactive', 'r1k112r18_')
        </div>
    </section>
@endif
@endMarker('reactive', 'r1')
@endWrapper
