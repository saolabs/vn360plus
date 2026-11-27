@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $owner =  [], $latestBlast =  [], $posts =  [], $friends =  [], $visitors =  [], $lists =  [], $relationship =  [], $isOwner =  false)
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', $owner['display_name'] . ' — Yahoo 360')
    @block('content')
        @startMarker('reactive', 'scontent-r1', ['stateKey' => ['owner'], 'type' => 'if'])
        @if($owner['header_image_url'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-r1k11', 'y360-profile-cover']) @attr(['style' => 'background-image:url(\''.($owner['header_image_url']).'\')'])></div>
@endif
@endMarker('reactive', 'scontent-r1')

        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-grid'])>
            <aside @class([$__VIEW_ID__ . '-scontent-11'])>
                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])>
                        <span @class([$__VIEW_ID__ . '-scontent-11111'])>@startMarker('output', 'scontent-11111o1'){{ $owner['display_name'] }}@endMarker('output', 'scontent-11111o1')</span>
                        @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['is_plus'])
<span @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-badge'])>{{ trans('y360.profile.plus_badge') }}</span>
@endif
@endMarker('reactive', 'scontent-1111r1')
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1112', 'y360-box-body'])>
                        <div @class([$__VIEW_ID__ . '-scontent-11121']) @attr(['style' => 'display:flex;gap:12px;align-items:center;'])>
                            <img @class([$__VIEW_ID__ . '-scontent-111211', 'y360-avatar']) @attr(['src' => $owner['avatar_url'], 'alt' => $owner['display_name']])>
                            <div @class([$__VIEW_ID__ . '-scontent-111212'])>
                                <h2 @class([$__VIEW_ID__ . '-scontent-1112121']) @attr(['style' => 'margin:0 0 4px;font-size:16px;'])>@startMarker('output', 'scontent-1112121o1'){{ $owner['display_name'] }}@endMarker('output', 'scontent-1112121o1')</h2>
                                <div @class([$__VIEW_ID__ . '-scontent-1112122']) @attr(['style' => 'color:var(--y360-muted);'])>@@startMarker('output', 'scontent-1112122o1'){{ $owner['username'] }}@endMarker('output', 'scontent-1112122o1')</div>
                                @startMarker('reactive', 'scontent-111212r1', ['stateKey' => ['owner'], 'type' => 'if'])
                                @if($owner['tagline'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-111212r1k11']) @attr(['style' => 'margin:6px 0 0;font-style:italic;'])>@startMarker('output', 'scontent-111212r1k11o1'){{ $owner['tagline'] }}@endMarker('output', 'scontent-111212r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-111212r1')
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-11122']) @attr(['style' => 'margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;'])>
                            @startMarker('reactive', 'scontent-11122r1', ['stateKey' => ['isOwner'], 'type' => 'if'])
                            @if($isOwner)
<a @class([$__VIEW_ID__ . '-scontent-11122r1k11', 'y360-btn']) @attr(['href' => '/viet-bai'])>{{ trans('y360.nav.write') }}</a>
@endif
@endMarker('reactive', 'scontent-11122r1')
                            @startMarker('reactive', 'scontent-11122r2', ['stateKey' => ['isOwner'], 'type' => 'if'])
                            @if($isOwner)
<a @class([$__VIEW_ID__ . '-scontent-11122r2k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat'])>{{ trans('y360.nav.settings') }}</a>
@endif
@endMarker('reactive', 'scontent-11122r2')

                            @startMarker('reactive', 'scontent-11122r3', ['stateKey' => ['relationship'], 'type' => 'if'])
                            @if($relationship['status'] === 'none')
<form @class([$__VIEW_ID__ . '-scontent-11122r3k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($owner['username'])])>
                                <input @class([$__VIEW_ID__ . '-scontent-11122r3k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <button @class([$__VIEW_ID__ . '-scontent-11122r3k112', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.profile.add_friend') }}</button>
                            </form>
@endif
@endMarker('reactive', 'scontent-11122r3')

                            @startMarker('reactive', 'scontent-11122r4', ['stateKey' => ['relationship'], 'type' => 'if'])
                            @if($relationship['status'] === 'pending_sent')
<form @class([$__VIEW_ID__ . '-scontent-11122r4k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id'])])>
                                <input @class([$__VIEW_ID__ . '-scontent-11122r4k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . '-scontent-11122r4k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . '-scontent-11122r4k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.profile.cancel_request') }}</button>
                            </form>
@endif
@endMarker('reactive', 'scontent-11122r4')

                            @startMarker('reactive', 'scontent-11122r5', ['stateKey' => ['relationship'], 'type' => 'if'])
                            @if($relationship['status'] === 'pending_received')
<form @class([$__VIEW_ID__ . '-scontent-11122r5k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id']).'/chap-nhan'])>
                                <input @class([$__VIEW_ID__ . '-scontent-11122r5k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <button @class([$__VIEW_ID__ . '-scontent-11122r5k112', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.profile.accept_friend') }}</button>
                            </form>
@endif
@endMarker('reactive', 'scontent-11122r5')

                            @startMarker('reactive', 'scontent-11122r6', ['stateKey' => ['relationship'], 'type' => 'if'])
                            @if($relationship['status'] === 'accepted')
<form @class([$__VIEW_ID__ . '-scontent-11122r6k11']) @attr(['method' => 'post', 'action' => '/ban-be/'.($relationship['friendship_id'])])>
                                <input @class([$__VIEW_ID__ . '-scontent-11122r6k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . '-scontent-11122r6k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . '-scontent-11122r6k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>{{ trans('y360.profile.unfriend') }}</button>
                            </form>
@endif
@endMarker('reactive', 'scontent-11122r6')
                        </div>
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-112', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11211'])>{{ trans('y360.profile.about_me') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1122', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1122r1', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['about'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1122r1k11']) @attr(['style' => 'margin-top:0;white-space:pre-line;'])>@startMarker('output', 'scontent-1122r1k11o1'){{ $owner['about'] }}@endMarker('output', 'scontent-1122r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1122r1')
                        @startMarker('reactive', 'scontent-1122r2', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['location'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1122r2k11'])><strong @class([$__VIEW_ID__ . '-scontent-1122r2k111'])>{{ trans('y360.profile.location') }}:</strong> @startMarker('output', 'scontent-1122r2k11o1'){{ $owner['location'] }}@endMarker('output', 'scontent-1122r2k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1122r2')
                        @startMarker('reactive', 'scontent-1122r3', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['birthday'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1122r3k11'])><strong @class([$__VIEW_ID__ . '-scontent-1122r3k111'])>{{ trans('y360.profile.birthday') }}:</strong> @startMarker('output', 'scontent-1122r3k11o1'){{ $owner['birthday'] }}@endMarker('output', 'scontent-1122r3k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1122r3')
                        @startMarker('reactive', 'scontent-1122r4', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['gender'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1122r4k11'])><strong @class([$__VIEW_ID__ . '-scontent-1122r4k111'])>{{ trans('y360.profile.gender') }}:</strong> @startMarker('output', 'scontent-1122r4k11o1'){{ $owner['gender'] }}@endMarker('output', 'scontent-1122r4k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1122r4')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-113', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1131', 'y360-box-head'])>
                        <span @class([$__VIEW_ID__ . '-scontent-11311'])>@startMarker('output', 'scontent-11311o1'){{ trans('y360.profile.friends') }}@endMarker('output', 'scontent-11311o1') (@startMarker('output', 'scontent-11311o2'){{ count($friends) }}@endMarker('output', 'scontent-11311o2'))</span>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1132', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1132r1', ['stateKey' => ['friends'], 'type' => 'if'])
                        @if(count($friends) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1132r1k11'])>{{ trans('y360.profile.no_friends') }}</p>
@endif
@endMarker('reactive', 'scontent-1132r1')
                        @startMarker('reactive', 'scontent-1132r2', ['stateKey' => ['friends'], 'type' => 'if'])
                        @if(count($friends) > 0)
<div @class([$__VIEW_ID__ . '-scontent-1132r2k11', 'y360-friends-grid'])>
                            @startMarker('reactive', 'scontent-1132r2k11l1', ['stateKey' => ['friends'], 'type' => 'foreach'])
                            @foreach($friends as $friend)
<a @class([$__VIEW_ID__ . "-scontent-1132r2k11l11-{$friend['id']}", 'y360-friend-tile']) @attr(['href' => $friend['profile_url']])>
                                <img @class([$__VIEW_ID__ . "-scontent-1132r2k11l111-{$friend['id']}", 'y360-avatar-sm']) @attr(['src' => $friend['avatar_url'], 'alt' => ''])>
                                <span @class([$__VIEW_ID__ . "-scontent-1132r2k11l112-{$friend['id']}"])>@startMarker('output', "scontent-1132r2k11l112o1-{$friend['id']}"){{ $friend['display_name'] }}@endMarker('output', "scontent-1132r2k11l112o1-{$friend['id']}")</span>
                            </a>
@endforeach
@endMarker('reactive', 'scontent-1132r2k11l1')
                        </div>
@endif
@endMarker('reactive', 'scontent-1132r2')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-114', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1141', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11411'])>@startMarker('output', 'scontent-11411o1'){{ trans('y360.profile.visitors') }}@endMarker('output', 'scontent-11411o1')</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1142', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1142r1', ['stateKey' => ['visitors'], 'type' => 'if'])
                        @if(count($visitors) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1142r1k11'])>{{ trans('y360.profile.no_visitors') }}</p>
@endif
@endMarker('reactive', 'scontent-1142r1')
                        @startMarker('reactive', 'scontent-1142l2', ['stateKey' => ['visitors'], 'type' => 'foreach'])
                        @foreach($visitors as $visitor)
<div @class([$__VIEW_ID__ . "-scontent-1142l21-{$visitor['id']}"]) @attr(['style' => 'display:flex;align-items:center;gap:8px;margin-bottom:8px;'])>
                            <img @class([$__VIEW_ID__ . "-scontent-1142l211-{$visitor['id']}", 'y360-avatar-sm']) @attr(['src' => $visitor['avatar_url'], 'alt' => ''])>
                            <div @class([$__VIEW_ID__ . "-scontent-1142l212-{$visitor['id']}"])>
                                <div @class([$__VIEW_ID__ . "-scontent-1142l2121-{$visitor['id']}"])><a @class([$__VIEW_ID__ . "-scontent-1142l21211-{$visitor['id']}"]) @attr(['href' => $visitor['profile_url']])>@startMarker('output', "scontent-1142l21211o1-{$visitor['id']}"){{ $visitor['display_name'] }}@endMarker('output', "scontent-1142l21211o1-{$visitor['id']}")</a></div>
                                <small @class([$__VIEW_ID__ . "-scontent-1142l2122-{$visitor['id']}"]) @attr(['style' => 'color:var(--y360-muted);'])>@startMarker('output', "scontent-1142l2122o1-{$visitor['id']}"){{ $visitor['visited_label'] }}@endMarker('output', "scontent-1142l2122o1-{$visitor['id']}")</small>
                            </div>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-1142l2')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-115', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1151', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11511'])>@startMarker('output', 'scontent-11511o1'){{ trans('y360.profile.lists') }}@endMarker('output', 'scontent-11511o1')</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1152', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1152r1', ['stateKey' => ['lists'], 'type' => 'if'])
                        @if(count($lists) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1152r1k11'])>{{ trans('y360.profile.no_lists') }}</p>
@endif
@endMarker('reactive', 'scontent-1152r1')
                        @startMarker('reactive', 'scontent-1152l2', ['stateKey' => ['lists'], 'type' => 'foreach'])
                        @foreach($lists as $list)
<div @class([$__VIEW_ID__ . "-scontent-1152l21-{$list['type']}"]) @attr(['style' => 'margin-bottom:10px;'])>
                            <strong @class([$__VIEW_ID__ . "-scontent-1152l211-{$list['type']}"])>@startMarker('output', "scontent-1152l211o1-{$list['type']}"){{ $list['title'] }}@endMarker('output', "scontent-1152l211o1-{$list['type']}")</strong>
                            <ul @class([$__VIEW_ID__ . "-scontent-1152l212-{$list['type']}"]) @attr(['style' => 'margin:4px 0 0 18px;padding:0;'])>
                                @foreach($list['items'] as $item)
<li @class([$__VIEW_ID__ . "-scontent-1152l212l11-{$list['type']}-{$loop->index}"])>@startMarker('output', "scontent-1152l212l11o1-{$list['type']}-{$loop->index}"){{ $item }}@endMarker('output', "scontent-1152l212l11o1-{$list['type']}-{$loop->index}")</li>
@endforeach
                            </ul>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-1152l2')
                    </div>
                </section>
            </aside>

            <div @class([$__VIEW_ID__ . '-scontent-12'])>
                @startMarker('reactive', 'scontent-12r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                @if(count($latestBlast) > 0)
<div @class([$__VIEW_ID__ . '-scontent-12r1k11', 'y360-blast-banner'])>
                    <span @class([$__VIEW_ID__ . '-scontent-12r1k111', 'y360-blast-icon'])>@startMarker('output', 'scontent-12r1k111o1'){{ $latestBlast['symbol'] }}@endMarker('output', 'scontent-12r1k111o1')</span>
                    <div @class([$__VIEW_ID__ . '-scontent-12r1k112'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12r1k1121'])><strong @class([$__VIEW_ID__ . '-scontent-12r1k11211'])>Blast:</strong> @startMarker('output', 'scontent-12r1k1121o1'){{ $latestBlast['content'] }}@endMarker('output', 'scontent-12r1k1121o1')</div>
                        <div @class([$__VIEW_ID__ . '-scontent-12r1k1122']) @attr(['style' => 'font-size:11px;color:var(--y360-muted);'])>
                            @startMarker('output', 'scontent-12r1k1122o1'){{ $latestBlast['created_label'] }}@endMarker('output', 'scontent-12r1k1122o1')
                            @startMarker('reactive', 'scontent-12r1k1122r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                            @if($latestBlast['link'] !== '')
<span @class([$__VIEW_ID__ . '-scontent-12r1k1122r1k11'])> · <a @class([$__VIEW_ID__ . '-scontent-12r1k1122r1k111']) @attr(['href' => $latestBlast['link'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>@startMarker('output', 'scontent-12r1k1122r1k111o1'){{ $latestBlast['link'] }}@endMarker('output', 'scontent-12r1k1122r1k111o1')</a></span>
@endif
@endMarker('reactive', 'scontent-12r1k1122r1')
                        </div>
                    </div>
                </div>
@endif
@endMarker('reactive', 'scontent-12r1')

                <section @class([$__VIEW_ID__ . '-scontent-121', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1211', 'y360-box-head'])>
                        <span @class([$__VIEW_ID__ . '-scontent-12111'])>{{ trans('y360.profile.recent_posts') }}</span>
                        <div @class([$__VIEW_ID__ . '-scontent-12112']) @attr(['style' => 'display:flex;gap:10px;'])>
                            <a @class([$__VIEW_ID__ . '-scontent-121121']) @attr(['style' => 'color:#fff;', 'href' => $owner['blog_url']])>{{ trans('y360.profile.view_all_posts') }}</a>
                            <a @class([$__VIEW_ID__ . '-scontent-121122']) @attr(['style' => 'color:#fde047;', 'href' => $owner['rss_url']])>{{ trans('y360.profile.rss_feed') }}</a>
                        </div>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1212', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1212r1', ['stateKey' => ['posts'], 'type' => 'if'])
                        @if(count($posts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1212r1k11'])>{{ trans('y360.profile.no_posts') }}</p>
@endif
@endMarker('reactive', 'scontent-1212r1')
                        @startMarker('reactive', 'scontent-1212l2', ['stateKey' => ['posts'], 'type' => 'foreach'])
                        @foreach($posts as $post)
<article @class([$__VIEW_ID__ . "-scontent-1212l21-{$post['id']}", 'y360-post-card'])>
                            <h3 @class([$__VIEW_ID__ . "-scontent-1212l211-{$post['id']}"]) @attr(['style' => 'margin:0 0 4px;'])><a @class([$__VIEW_ID__ . "-scontent-1212l2111-{$post['id']}"]) @attr(['href' => $post['url']])>@startMarker('output', "scontent-1212l2111o1-{$post['id']}"){{ $post['title'] }}@endMarker('output', "scontent-1212l2111o1-{$post['id']}")</a></h3>
                            <div @class([$__VIEW_ID__ . "-scontent-1212l212-{$post['id']}", 'y360-post-meta'])>
                                <span @class([$__VIEW_ID__ . "-scontent-1212l2121-{$post['id']}"])>@startMarker('output', "scontent-1212l2121o1-{$post['id']}"){{ $post['published_label'] }}@endMarker('output', "scontent-1212l2121o1-{$post['id']}")</span>
                                <span @class([$__VIEW_ID__ . "-scontent-1212l2122-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-1212l2122o1-{$post['id']}"){{ $post['visibility_label'] }}@endMarker('output', "scontent-1212l2122o1-{$post['id']}")</span>
                                @startMarker('reactive', "scontent-1212l212r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . "-scontent-1212l212r1k11-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-1212l212r1k11o1-{$post['id']}"){{ $post['mood'] }}@endMarker('output', "scontent-1212l212r1k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "scontent-1212l212r1-{$post['id']}")
                                <span @class([$__VIEW_ID__ . "-scontent-1212l2123-{$post['id']}"])>@startMarker('output', "scontent-1212l2123o1-{$post['id']}"){{ $post['view_count'] }}@endMarker('output', "scontent-1212l2123o1-{$post['id']}") @startMarker('output', "scontent-1212l2123o2-{$post['id']}"){{ trans('y360.blog.views') }}@endMarker('output', "scontent-1212l2123o2-{$post['id']}")</span>
                            </div>
                            <p @class([$__VIEW_ID__ . "-scontent-1212l213-{$post['id']}"]) @attr(['style' => 'margin:0;'])>@startMarker('output', "scontent-1212l213o1-{$post['id']}"){{ $post['excerpt'] }}@endMarker('output', "scontent-1212l213o1-{$post['id']}")</p>
                        </article>
@endforeach
@endMarker('reactive', 'scontent-1212l2')
                    </div>
                </section>
            </div>
        </div>
    @endblock
