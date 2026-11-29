@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $searchQuery =  '', $searchType =  'post', $searchTypes =  [], $results =  [], $dailyBlogs =  [], $notices =  [], $hotTopics =  [], $featuredBloggers =  [], $latestPosts =  [], $showDashboard =  false, $latestBlast =  [], $emoticons =  [], $blastMoods =  [], $feedItems =  [], $prevUrl =  '', $nextUrl =  '', $pendingRequests =  [], $showWelcome =  false, $themeSamples =  [], $myStats =  [], $myUrl =  '', $myPosts =  [], $activity =  [], $myFriends =  [], $suggestions =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans($showDashboard ? 'y360.home.dashboard_title' : ($showWelcome ? 'y360.nav.home' : 'y360.home.community_title')) . ' — ' . $__site['general']['website_name'])
    @section('meta:description', 'Blog mỗi ngày, blogger nổi bật và bài mới nhất từ cộng đồng.')
    @block('content')
        <!-- Một view cho cả "/" (khách: giới thiệu; thành viên: bảng tin) và "/cong-dong": router client chọn view theo URL. -->
        @startMarker('reactive', 'scontent-r1', ['stateKey' => ['showDashboard'], 'type' => 'if'])
        @if($showDashboard)
<div @class([$__VIEW_ID__ . '-scontent-r1k11', 'y360-home'])>
            <aside @class([$__VIEW_ID__ . '-scontent-r1k111'])>
                <section @class([$__VIEW_ID__ . '-scontent-r1k1111', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k111111'])>@startMarker('output', 'scontent-r1k111111o1'){{ $authUser['display_name'] }}@endMarker('output', 'scontent-r1k111111o1')</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11112', 'y360-box-body'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r1k111121', 'y360-me'])>
                            <img @class([$__VIEW_ID__ . '-scontent-r1k1111211', 'y360-avatar-sm']) @attr(['src' => $authUser['avatar_url'], 'alt' => ''])>
                            <div @class([$__VIEW_ID__ . '-scontent-r1k1111212'])>
                                <strong @class([$__VIEW_ID__ . '-scontent-r1k11112121'])>@startMarker('output', 'scontent-r1k11112121o1'){{ '@' . $authUser['username'] }}@endMarker('output', 'scontent-r1k11112121o1')</strong>
                                <div @class([$__VIEW_ID__ . '-scontent-r1k11112122'])><a @class([$__VIEW_ID__ . '-scontent-r1k111121221']) @attr(['href' => $myUrl])>{{ trans('y360.nav.my_360') }}</a></div>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-r1k111122', 'y360-stats'])>
                            @startMarker('reactive', 'scontent-r1k111122l1', ['stateKey' => ['myStats'], 'type' => 'foreach'])
                            @foreach($myStats as $s)
<a @class([$__VIEW_ID__ . "-scontent-r1k111122l11-{$s['key']}"]) @attr(['href' => $s['url']])><strong @class([$__VIEW_ID__ . "-scontent-r1k111122l111-{$s['key']}"])>@startMarker('output', "scontent-r1k111122l111o1-{$s['key']}"){{ $s['value'] }}@endMarker('output', "scontent-r1k111122l111o1-{$s['key']}")</strong><span @class([$__VIEW_ID__ . "-scontent-r1k111122l112-{$s['key']}"])>@startMarker('output', "scontent-r1k111122l112o1-{$s['key']}"){{ $s['label'] }}@endMarker('output', "scontent-r1k111122l112o1-{$s['key']}")</span></a>
@endforeach
@endMarker('reactive', 'scontent-r1k111122l1')
                        </div>
                        <p @class([$__VIEW_ID__ . '-scontent-r1k111123', 'y360-shortcuts'])>
                            <a @class([$__VIEW_ID__ . '-scontent-r1k1111231', 'y360-btn']) @attr(['href' => '/viet-bai'])>{{ trans('y360.nav.write') }}</a>
                            <a @class([$__VIEW_ID__ . '-scontent-r1k1111232', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat-blog'])>Thiết kế blog</a>
                        </p>
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-r1k1112', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k111211'])>{{ trans('y360.home.pending_requests') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11122', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11122r1', ['stateKey' => ['pendingRequests'], 'type' => 'if'])
                        @if(count($pendingRequests) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11122r1k11'])>{{ trans('y360.home.no_pending') }}</p>
@endif
@endMarker('reactive', 'scontent-r1k11122r1')
                        @startMarker('reactive', 'scontent-r1k11122l2', ['stateKey' => ['pendingRequests'], 'type' => 'foreach'])
                        @foreach($pendingRequests as $req)
<div @class([$__VIEW_ID__ . "-scontent-r1k11122l21-{$req['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;'])>
                            <a @class([$__VIEW_ID__ . "-scontent-r1k11122l211-{$req['id']}"]) @attr(['href' => '/'.($req['username'])])>@startMarker('output', "scontent-r1k11122l211o1-{$req['id']}"){{ $req['display_name'] }}@endMarker('output', "scontent-r1k11122l211o1-{$req['id']}")</a>
                            <form @class([$__VIEW_ID__ . "-scontent-r1k11122l212-{$req['id']}"]) @attr(['method' => 'post', 'action' => '/ban-be/'.($req['id']).'/chap-nhan'])>
                                <input @class([$__VIEW_ID__ . "-scontent-r1k11122l2121-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <button @class([$__VIEW_ID__ . "-scontent-r1k11122l2122-{$req['id']}", 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', "scontent-r1k11122l2122o1-{$req['id']}"){{ trans('y360.friends.accept') }}@endMarker('output', "scontent-r1k11122l2122o1-{$req['id']}")</button>
                            </form>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-r1k11122l2')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-r1k1113', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11131', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k111311'])>Bạn bè của tôi</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11132', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11132r1', ['stateKey' => ['myFriends'], 'type' => 'if'])
                        @if(count($myFriends) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11132r1k11'])>Chưa có bạn nào. Ghé <a @class([$__VIEW_ID__ . '-scontent-r1k11132r1k111']) @attr(['href' => '/cong-dong'])>Cộng đồng</a> để làm quen.</p>
@endif
@endMarker('reactive', 'scontent-r1k11132r1')
                        <div @class([$__VIEW_ID__ . '-scontent-r1k111321', 'y360-home-friends'])>
                            @startMarker('reactive', 'scontent-r1k111321l1', ['stateKey' => ['myFriends'], 'type' => 'foreach'])
                            @foreach($myFriends as $f)
<a @class([$__VIEW_ID__ . "-scontent-r1k111321l11-{$f['username']}", ($f['online'] ? 'is-online' : '')]) @attr(['href' => '/'.($f['username']), 'title' => ($f['name']).($f['online'] ? ' (đang trực tuyến)' : '')])>
                                <img @class([$__VIEW_ID__ . "-scontent-r1k111321l111-{$f['username']}"]) @attr(['src' => $f['avatar'], 'alt' => '', 'loading' => 'lazy'])>
                                <span @class([$__VIEW_ID__ . "-scontent-r1k111321l112-{$f['username']}"])>@startMarker('output', "scontent-r1k111321l112o1-{$f['username']}"){{ $f['name'] }}@endMarker('output', "scontent-r1k111321l112o1-{$f['username']}")</span>
                            </a>
@endforeach
@endMarker('reactive', 'scontent-r1k111321l1')
                        </div>
                    </div>
                </section>
            </aside>

            <div @class([$__VIEW_ID__ . '-scontent-r1k112', 'y360-home-main'])>
                <section @class([$__VIEW_ID__ . '-scontent-r1k1121', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k112111'])>{{ trans('y360.blast.heading') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11212', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11212r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                        @if(count($latestBlast) > 0)
<div @class([$__VIEW_ID__ . '-scontent-r1k11212r1k11', 'y360-blast-banner'])>
                            <span @class([$__VIEW_ID__ . '-scontent-r1k11212r1k111', 'y360-blast-icon'])>@startMarker('output', 'scontent-r1k11212r1k111o1'){{ $latestBlast['symbol'] }}@endMarker('output', 'scontent-r1k11212r1k111o1')</span>
                            <div @class([$__VIEW_ID__ . '-scontent-r1k11212r1k112'])>
                                <span @class([$__VIEW_ID__ . '-scontent-r1k11212r1k1121'])>@startMarker('output', 'scontent-r1k11212r1k1121o1'){!! $latestBlast['content_html'] !!}@endMarker('output', 'scontent-r1k11212r1k1121o1')</span>
                                @startMarker('reactive', 'scontent-r1k11212r1k112r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                                @if($latestBlast['link'] !== '')
<span @class([$__VIEW_ID__ . '-scontent-r1k11212r1k112r1k11'])> · <a @class([$__VIEW_ID__ . '-scontent-r1k11212r1k112r1k111']) @attr(['href' => $latestBlast['link'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>@startMarker('output', 'scontent-r1k11212r1k112r1k111o1'){{ $latestBlast['link'] }}@endMarker('output', 'scontent-r1k11212r1k112r1k111o1')</a></span>
@endif
@endMarker('reactive', 'scontent-r1k11212r1k112r1')
                                · <a @class([$__VIEW_ID__ . '-scontent-r1k11212r1k1122']) @attr(['href' => $latestBlast['url']])>Trả lời (@startMarker('output', 'scontent-r1k11212r1k1122o1'){{ $latestBlast['reply_count'] }}@endMarker('output', 'scontent-r1k11212r1k1122o1'))</a>
                            </div>
                        </div>
@endif
@endMarker('reactive', 'scontent-r1k11212r1')
                        <form @class([$__VIEW_ID__ . '-scontent-r1k112121']) @attr(['method' => 'post', 'action' => '/blast'])>
                            <input @class([$__VIEW_ID__ . '-scontent-r1k1121211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-r1k1121212', 'y360-field'])>
                                <input @class([$__VIEW_ID__ . '-scontent-r1k11212121', 'y360-input']) @attr(['name' => 'content', 'maxlength' => '150', 'required' => true, 'placeholder' => trans('y360.blast.placeholder')])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-r1k1121213']) @attr(['style' => 'display:flex;gap:8px;flex-wrap:wrap;align-items:center;'])>
                                <select @class([$__VIEW_ID__ . '-scontent-r1k11212131', 'y360-select']) @attr(['name' => 'mood_type', 'style' => 'width:auto;', 'aria-label' => 'Sắc thái Blast'])>
                                    @startMarker('reactive', 'scontent-r1k11212131l1', ['stateKey' => ['blastMoods'], 'type' => 'foreach'])
                                    @foreach($blastMoods as $bm)
<option @class([$__VIEW_ID__ . "-scontent-r1k11212131l11-{$bm['key']}"]) @attr(['value' => $bm['key']])>@startMarker('output', "scontent-r1k11212131l11o1-{$bm['key']}"){{ $bm['symbol'] }}@endMarker('output', "scontent-r1k11212131l11o1-{$bm['key']}") @startMarker('output', "scontent-r1k11212131l11o2-{$bm['key']}"){{ $bm['label'] }}@endMarker('output', "scontent-r1k11212131l11o2-{$bm['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-r1k11212131l1')
                                </select>
                                <select @class([$__VIEW_ID__ . '-scontent-r1k11212132', 'y360-select']) @attr(['name' => 'icon', 'style' => 'width:auto;', 'aria-label' => 'Biểu tượng cảm xúc'])>
                                    @startMarker('reactive', 'scontent-r1k11212132l1', ['stateKey' => ['emoticons'], 'type' => 'foreach'])
                                    @foreach($emoticons as $emo)
<option @class([$__VIEW_ID__ . "-scontent-r1k11212132l11-{$emo['key']}"]) @attr(['value' => $emo['key']])>@startMarker('output', "scontent-r1k11212132l11o1-{$emo['key']}"){{ $emo['symbol'] }}@endMarker('output', "scontent-r1k11212132l11o1-{$emo['key']}") @startMarker('output', "scontent-r1k11212132l11o2-{$emo['key']}"){{ $emo['label'] }}@endMarker('output', "scontent-r1k11212132l11o2-{$emo['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-r1k11212132l1')
                                </select>
                                <input @class([$__VIEW_ID__ . '-scontent-r1k11212133', 'y360-input']) @attr(['name' => 'link', 'type' => 'url', 'style' => 'flex:1;min-width:180px;', 'placeholder' => trans('y360.blast.link_placeholder')])>
                                <button @class([$__VIEW_ID__ . '-scontent-r1k11212134', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.blast.submit') }}</button>
                            </div>
                        </form>
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-r1k1122', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11221', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k112211'])>{{ trans('y360.home.feed_heading') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11222', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11222r1', ['stateKey' => ['feedItems'], 'type' => 'if'])
                        @if(count($feedItems) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11222r1k11'])>{{ trans('y360.home.feed_empty') }}</p>
@endif
@endMarker('reactive', 'scontent-r1k11222r1')
                        @startMarker('reactive', 'scontent-r1k11222l2', ['stateKey' => ['feedItems'], 'type' => 'foreach'])
                        @foreach($feedItems as $item)
<article @class([$__VIEW_ID__ . "-scontent-r1k11222l21-{$item['key']}", 'y360-post-card'])>
                            <div @class([$__VIEW_ID__ . "-scontent-r1k11222l211-{$item['key']}", 'y360-post-meta'])>
                                <strong @class([$__VIEW_ID__ . "-scontent-r1k11222l2111-{$item['key']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k11222l21111-{$item['key']}"]) @attr(['href' => $item['author_url']])>@startMarker('output', "scontent-r1k11222l21111o1-{$item['key']}"){{ $item['author_name'] }}@endMarker('output', "scontent-r1k11222l21111o1-{$item['key']}")</a></strong>
                                <span @class([$__VIEW_ID__ . "-scontent-r1k11222l2112-{$item['key']}", 'y360-badge'])>@startMarker('output', "scontent-r1k11222l2112o1-{$item['key']}"){{ $item['type_label'] }}@endMarker('output', "scontent-r1k11222l2112o1-{$item['key']}")</span>
                                <span @class([$__VIEW_ID__ . "-scontent-r1k11222l2113-{$item['key']}"])>@startMarker('output', "scontent-r1k11222l2113o1-{$item['key']}"){{ $item['time_label'] }}@endMarker('output', "scontent-r1k11222l2113o1-{$item['key']}")</span>
                            </div>
                            @startMarker('reactive', "scontent-r1k11222l21r1-{$item['key']}", ['stateKey' => [], 'type' => 'if'])
                            @if($item['type'] === 'blast')
<div @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k11-{$item['key']}", 'y360-blast-banner']) @attr(['style' => 'margin:6px 0 0;'])>
                                <span @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k111-{$item['key']}", 'y360-blast-icon'])>@startMarker('output', "scontent-r1k11222l21r1k111o1-{$item['key']}"){{ $item['symbol'] }}@endMarker('output', "scontent-r1k11222l21r1k111o1-{$item['key']}")</span>
                                <span @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k112-{$item['key']}"])><span @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k1121-{$item['key']}", 'y360-badge'])>@startMarker('output', "scontent-r1k11222l21r1k1121o1-{$item['key']}"){{ $item['mood_symbol'] }}@endMarker('output', "scontent-r1k11222l21r1k1121o1-{$item['key']}") @startMarker('output', "scontent-r1k11222l21r1k1121o2-{$item['key']}"){{ $item['mood_label'] }}@endMarker('output', "scontent-r1k11222l21r1k1121o2-{$item['key']}")</span> <span @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k1122-{$item['key']}"])>@startMarker('output', "scontent-r1k11222l21r1k1122o1-{$item['key']}"){!! $item['content_html'] !!}@endMarker('output', "scontent-r1k11222l21r1k1122o1-{$item['key']}")</span>
                                    <a @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k1123-{$item['key']}"]) @attr(['href' => $item['reply_url']])>Trả lời (@startMarker('output', "scontent-r1k11222l21r1k1123o1-{$item['key']}"){{ $item['reply_count'] }}@endMarker('output', "scontent-r1k11222l21r1k1123o1-{$item['key']}"))</a></span>
                            </div>
@endif
@endMarker('reactive', "scontent-r1k11222l21r1-{$item['key']}")
                            @startMarker('reactive', "scontent-r1k11222l21r2-{$item['key']}", ['stateKey' => [], 'type' => 'if'])
                            @if($item['type'] === 'post')
<div @class([$__VIEW_ID__ . "-scontent-r1k11222l21r2k11-{$item['key']}"])>
                                <h3 @class([$__VIEW_ID__ . "-scontent-r1k11222l21r2k111-{$item['key']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k11222l21r2k1111-{$item['key']}"]) @attr(['href' => $item['url']])>@startMarker('output', "scontent-r1k11222l21r2k1111o1-{$item['key']}"){{ $item['title'] }}@endMarker('output', "scontent-r1k11222l21r2k1111o1-{$item['key']}")</a></h3>
                                <p @class([$__VIEW_ID__ . "-scontent-r1k11222l21r2k112-{$item['key']}"])>@startMarker('output', "scontent-r1k11222l21r2k112o1-{$item['key']}"){{ $item['excerpt'] }}@endMarker('output', "scontent-r1k11222l21r2k112o1-{$item['key']}")</p>
                            </div>
@endif
@endMarker('reactive', "scontent-r1k11222l21r2-{$item['key']}")
                        </article>
@endforeach
@endMarker('reactive', 'scontent-r1k11222l2')

                        @startMarker('reactive', 'scontent-r1k11222r3', ['stateKey' => ['nextUrl', 'prevUrl'], 'type' => 'if'])
                        @if($prevUrl !== '' || $nextUrl !== '')
<div @class([$__VIEW_ID__ . '-scontent-r1k11222r3k11']) @attr(['style' => 'display:flex;justify-content:space-between;margin-top:14px;'])>
                            @startMarker('reactive', 'scontent-r1k11222r3k11r1', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                            @if($prevUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-r1k11222r3k11r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $prevUrl])>‹ Mới hơn</a>
@endif
@endMarker('reactive', 'scontent-r1k11222r3k11r1')
                            @startMarker('reactive', 'scontent-r1k11222r3k11r2', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                            @if($prevUrl === '')
<span @class([$__VIEW_ID__ . '-scontent-r1k11222r3k11r2k11'])></span>
@endif
@endMarker('reactive', 'scontent-r1k11222r3k11r2')
                            @startMarker('reactive', 'scontent-r1k11222r3k11r3', ['stateKey' => ['nextUrl'], 'type' => 'if'])
                            @if($nextUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-r1k11222r3k11r3k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $nextUrl])>Cũ hơn ›</a>
@endif
@endMarker('reactive', 'scontent-r1k11222r3k11r3')
                        </div>
@endif
@endMarker('reactive', 'scontent-r1k11222r3')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-r1k1123', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11231', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k112311'])>Mới từ cộng đồng</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11232', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11232r1', ['stateKey' => ['latestPosts'], 'type' => 'if'])
                        @if(count($latestPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11232r1k11'])>Chưa có bài viết nào.</p>
@endif
@endMarker('reactive', 'scontent-r1k11232r1')
                        @startMarker('reactive', 'scontent-r1k11232l2', ['stateKey' => ['latestPosts'], 'type' => 'foreach'])
                        @foreach($latestPosts as $p)
<article @class([$__VIEW_ID__ . "-scontent-r1k11232l21-{$p['id']}", 'y360-latest'])>
                            <a @class([$__VIEW_ID__ . "-scontent-r1k11232l211-{$p['id']}"]) @attr(['href' => $p['author_url']])><img @class([$__VIEW_ID__ . "-scontent-r1k11232l2111-{$p['id']}", 'y360-avatar-sm']) @attr(['src' => $p['avatar'], 'alt' => $p['author_name']])></a>
                            <div @class([$__VIEW_ID__ . "-scontent-r1k11232l212-{$p['id']}"])>
                                <small @class([$__VIEW_ID__ . "-scontent-r1k11232l2121-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k11232l21211-{$p['id']}"]) @attr(['href' => $p['author_url']])>@startMarker('output', "scontent-r1k11232l21211o1-{$p['id']}"){{ $p['author_name'] }}@endMarker('output', "scontent-r1k11232l21211o1-{$p['id']}")</a> · @startMarker('output', "scontent-r1k11232l2121o1-{$p['id']}"){{ $p['time_label'] }}@endMarker('output', "scontent-r1k11232l2121o1-{$p['id']}")</small>
                                <h3 @class([$__VIEW_ID__ . "-scontent-r1k11232l2122-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k11232l21221-{$p['id']}"]) @attr(['href' => $p['url']])>@startMarker('output', "scontent-r1k11232l21221o1-{$p['id']}"){{ $p['title'] }}@endMarker('output', "scontent-r1k11232l21221o1-{$p['id']}")</a></h3>
                                <p @class([$__VIEW_ID__ . "-scontent-r1k11232l2123-{$p['id']}"])>@startMarker('output', "scontent-r1k11232l2123o1-{$p['id']}"){{ $p['excerpt'] }}@endMarker('output', "scontent-r1k11232l2123o1-{$p['id']}")</p>
                            </div>
                        </article>
@endforeach
@endMarker('reactive', 'scontent-r1k11232l2')
                        <p @class([$__VIEW_ID__ . '-scontent-r1k112321'])><a @class([$__VIEW_ID__ . '-scontent-r1k1123211']) @attr(['href' => '/cong-dong'])>Xem thêm ở Cộng đồng ›</a></p>
                    </div>
                </section>
            </div>

            <aside @class([$__VIEW_ID__ . '-scontent-r1k113'])>
                <section @class([$__VIEW_ID__ . '-scontent-r1k1131', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11311', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k113111'])>Mới trên blog của bạn</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11312', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11312r1', ['stateKey' => ['activity'], 'type' => 'if'])
                        @if(count($activity) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11312r1k11'])>Chưa có bình luận, trả lời hay lưu bút nào.</p>
@endif
@endMarker('reactive', 'scontent-r1k11312r1')
                        @startMarker('reactive', 'scontent-r1k11312l2', ['stateKey' => ['activity'], 'type' => 'foreach'])
                        @foreach($activity as $a)
<a @class([$__VIEW_ID__ . "-scontent-r1k11312l21-{$a['key']}", 'y360-activity']) @attr(['href' => $a['url']])>
                            <img @class([$__VIEW_ID__ . "-scontent-r1k11312l211-{$a['key']}"]) @attr(['src' => $a['avatar'], 'alt' => '', 'loading' => 'lazy'])>
                            <span @class([$__VIEW_ID__ . "-scontent-r1k11312l212-{$a['key']}"])><strong @class([$__VIEW_ID__ . "-scontent-r1k11312l2121-{$a['key']}"])>@startMarker('output', "scontent-r1k11312l2121o1-{$a['key']}"){{ $a['who'] }}@endMarker('output', "scontent-r1k11312l2121o1-{$a['key']}")</strong> @startMarker('output', "scontent-r1k11312l212o1-{$a['key']}"){{ $a['action'] }}@endMarker('output', "scontent-r1k11312l212o1-{$a['key']}")<small @class([$__VIEW_ID__ . "-scontent-r1k11312l2122-{$a['key']}"])>@startMarker('output', "scontent-r1k11312l2122o1-{$a['key']}"){{ $a['text'] }}@endMarker('output', "scontent-r1k11312l2122o1-{$a['key']}")</small><small @class([$__VIEW_ID__ . "-scontent-r1k11312l2123-{$a['key']}"])>@startMarker('output', "scontent-r1k11312l2123o1-{$a['key']}"){{ $a['time_label'] }}@endMarker('output', "scontent-r1k11312l2123o1-{$a['key']}")</small></span>
                        </a>
@endforeach
@endMarker('reactive', 'scontent-r1k11312l2')
                        <p @class([$__VIEW_ID__ . '-scontent-r1k113121'])><a @class([$__VIEW_ID__ . '-scontent-r1k1131211']) @attr(['href' => '/thong-bao'])>Xem tất cả thông báo ›</a></p>
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-r1k1132', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11321', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k113211'])>Bài của bạn</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11322', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11322r1', ['stateKey' => ['myPosts'], 'type' => 'if'])
                        @if(count($myPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11322r1k11'])>Bạn chưa viết bài nào. <a @class([$__VIEW_ID__ . '-scontent-r1k11322r1k111']) @attr(['href' => '/viet-bai'])>Viết bài đầu tiên</a></p>
@endif
@endMarker('reactive', 'scontent-r1k11322r1')
                        @startMarker('reactive', 'scontent-r1k11322l2', ['stateKey' => ['myPosts'], 'type' => 'foreach'])
                        @foreach($myPosts as $m)
<div @class([$__VIEW_ID__ . "-scontent-r1k11322l21-{$m['id']}", 'y360-notice'])>
                            <strong @class([$__VIEW_ID__ . "-scontent-r1k11322l211-{$m['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k11322l2111-{$m['id']}"]) @attr(['href' => $m['url']])>@startMarker('output', "scontent-r1k11322l2111o1-{$m['id']}"){{ $m['title'] }}@endMarker('output', "scontent-r1k11322l2111o1-{$m['id']}")</a></strong>
                            <p @class([$__VIEW_ID__ . "-scontent-r1k11322l212-{$m['id']}"])><small @class([$__VIEW_ID__ . "-scontent-r1k11322l2121-{$m['id']}"])>@startMarker('output', "scontent-r1k11322l2121o1-{$m['id']}"){{ $m['meta'] }}@endMarker('output', "scontent-r1k11322l2121o1-{$m['id']}")</small></p>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-r1k11322l2')
                    </div>
                </section>

                @startMarker('reactive', 'scontent-r1k113r1', ['stateKey' => ['suggestions'], 'type' => 'if'])
                @if(count($suggestions) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r1k113r1k11', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k113r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k113r1k1111'])>Có thể bạn muốn làm quen</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k113r1k112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k113r1k112l1', ['stateKey' => ['suggestions'], 'type' => 'foreach'])
                        @foreach($suggestions as $g)
<a @class([$__VIEW_ID__ . "-scontent-r1k113r1k112l11-{$g['key']}", 'y360-activity']) @attr(['href' => $g['url']])>
                            <img @class([$__VIEW_ID__ . "-scontent-r1k113r1k112l111-{$g['key']}"]) @attr(['src' => $g['image'], 'alt' => '', 'loading' => 'lazy'])>
                            <span @class([$__VIEW_ID__ . "-scontent-r1k113r1k112l112-{$g['key']}"])><strong @class([$__VIEW_ID__ . "-scontent-r1k113r1k112l1121-{$g['key']}"])>@startMarker('output', "scontent-r1k113r1k112l1121o1-{$g['key']}"){{ $g['title'] }}@endMarker('output', "scontent-r1k113r1k112l1121o1-{$g['key']}")</strong><small @class([$__VIEW_ID__ . "-scontent-r1k113r1k112l1122-{$g['key']}"])>@startMarker('output', "scontent-r1k113r1k112l1122o1-{$g['key']}"){{ $g['tagline'] !== '' ? $g['tagline'] : $g['subtitle'] }}@endMarker('output', "scontent-r1k113r1k112l1122o1-{$g['key']}")</small></span>
                        </a>
@endforeach
@endMarker('reactive', 'scontent-r1k113r1k112l1')
                    </div>
                </section>
@endif
@endMarker('reactive', 'scontent-r1k113r1')

                @startMarker('reactive', 'scontent-r1k113r2', ['stateKey' => ['notices'], 'type' => 'if'])
                @if(count($notices) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r1k113r2k11', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k113r2k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k113r2k1111'])>Biên tập viên</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k113r2k112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k113r2k112l1', ['stateKey' => ['notices'], 'type' => 'foreach'])
                        @foreach($notices as $n)
<article @class([$__VIEW_ID__ . "-scontent-r1k113r2k112l11-{$n['id']}", 'y360-notice'])>
                            @startMarker('reactive', "scontent-r1k113r2k112l11r1-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($n['url'] === '')
<strong @class([$__VIEW_ID__ . "-scontent-r1k113r2k112l11r1k11-{$n['id']}"])>@startMarker('output', "scontent-r1k113r2k112l11r1k11o1-{$n['id']}"){{ $n['title'] }}@endMarker('output', "scontent-r1k113r2k112l11r1k11o1-{$n['id']}")</strong>
@endif
@endMarker('reactive', "scontent-r1k113r2k112l11r1-{$n['id']}")
                            @startMarker('reactive', "scontent-r1k113r2k112l11r2-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($n['url'] !== '')
<strong @class([$__VIEW_ID__ . "-scontent-r1k113r2k112l11r2k11-{$n['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k113r2k112l11r2k111-{$n['id']}"]) @attr(['href' => $n['url']])>@startMarker('output', "scontent-r1k113r2k112l11r2k111o1-{$n['id']}"){{ $n['title'] }}@endMarker('output', "scontent-r1k113r2k112l11r2k111o1-{$n['id']}")</a></strong>
@endif
@endMarker('reactive', "scontent-r1k113r2k112l11r2-{$n['id']}")
                            @startMarker('reactive', "scontent-r1k113r2k112l11r3-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($n['body'] !== '')
<p @class([$__VIEW_ID__ . "-scontent-r1k113r2k112l11r3k11-{$n['id']}"])>@startMarker('output', "scontent-r1k113r2k112l11r3k11o1-{$n['id']}"){{ $n['body'] }}@endMarker('output', "scontent-r1k113r2k112l11r3k11o1-{$n['id']}")</p>
@endif
@endMarker('reactive', "scontent-r1k113r2k112l11r3-{$n['id']}")
                            <small @class([$__VIEW_ID__ . "-scontent-r1k113r2k112l111-{$n['id']}"])>@startMarker('output', "scontent-r1k113r2k112l111o1-{$n['id']}"){{ $n['date'] }}@endMarker('output', "scontent-r1k113r2k112l111o1-{$n['id']}")</small>
                        </article>
@endforeach
@endMarker('reactive', 'scontent-r1k113r2k112l1')
                    </div>
                </section>
@endif
@endMarker('reactive', 'scontent-r1k113r2')

                @startMarker('reactive', 'scontent-r1k113l3', ['stateKey' => ['hotTopics'], 'type' => 'foreach'])
                @foreach($hotTopics as $topic)
<section @class([$__VIEW_ID__ . "-scontent-r1k113l31-{$topic['slug']}", 'y360-box'])>
                    <div @class([$__VIEW_ID__ . "-scontent-r1k113l311-{$topic['slug']}", 'y360-box-head'])><span @class([$__VIEW_ID__ . "-scontent-r1k113l3111-{$topic['slug']}"])>Chủ đề nóng: #@startMarker('output', "scontent-r1k113l3111o1-{$topic['slug']}"){{ $topic['name'] }}@endMarker('output', "scontent-r1k113l3111o1-{$topic['slug']}")</span></div>
                    <div @class([$__VIEW_ID__ . "-scontent-r1k113l312-{$topic['slug']}", 'y360-box-body'])>
                        <small @class([$__VIEW_ID__ . "-scontent-r1k113l3121-{$topic['slug']}"])>@startMarker('output', "scontent-r1k113l3121o1-{$topic['slug']}"){{ $topic['count'] }}@endMarker('output', "scontent-r1k113l3121o1-{$topic['slug']}") bài trong 60 ngày qua</small>
                        <div @class([$__VIEW_ID__ . "-scontent-r1k113l3122-{$topic['slug']}", 'y360-topic'])>
                            @foreach($topic['posts'] as $tp)
<a @class([$__VIEW_ID__ . "-scontent-r1k113l3122l11-{$topic['slug']}-{$tp['id']}"]) @attr(['href' => $tp['url'], 'title' => $tp['title']])>
                                <img @class([$__VIEW_ID__ . "-scontent-r1k113l3122l111-{$topic['slug']}-{$tp['id']}"]) @attr(['src' => $tp['avatar'], 'alt' => '', 'loading' => 'lazy'])>
                                <span @class([$__VIEW_ID__ . "-scontent-r1k113l3122l112-{$topic['slug']}-{$tp['id']}"])>@startMarker('output', "scontent-r1k113l3122l112o1-{$topic['slug']}-{$tp['id']}"){{ $tp['author_name'] }}@endMarker('output', "scontent-r1k113l3122l112o1-{$topic['slug']}-{$tp['id']}")</span>
                            </a>
@endforeach
                        </div>
                    </div>
                </section>
@endforeach
@endMarker('reactive', 'scontent-r1k113l3')
            </aside>
        </div>
@endif
@endMarker('reactive', 'scontent-r1')

        @startMarker('reactive', 'scontent-r2', ['stateKey' => ['showWelcome'], 'type' => 'if'])
        @if($showWelcome)
<div @class([$__VIEW_ID__ . '-scontent-r2k11', 'y360-welcome'])>
            <section @class([$__VIEW_ID__ . '-scontent-r2k111', 'y360-box', 'y360-hero'])>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1111'])>
                    <h1 @class([$__VIEW_ID__ . '-scontent-r2k11111'])>Góc nhỏ trên mạng của riêng bạn</h1>
                    <p @class([$__VIEW_ID__ . '-scontent-r2k11112'])>Viết nhật ký, treo ảnh, bật bản nhạc mình thích và trang trí trang nhà theo ý, như những ngày Yahoo! 360°.</p>
                    <p @class([$__VIEW_ID__ . '-scontent-r2k11113', 'y360-shortcuts'])>
                        <a @class([$__VIEW_ID__ . '-scontent-r2k111131', 'y360-btn']) @attr(['href' => '/dang-ky'])>Tạo blog của tôi</a>
                        <a @class([$__VIEW_ID__ . '-scontent-r2k111132', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/dang-nhap'])>Đăng nhập</a>
                    </p>
                </div>
                <img @class([$__VIEW_ID__ . '-scontent-r2k1112']) @attr(['src' => '/static/saola/decor/bia-hoang-hon.svg', 'alt' => ''])>
            </section>

            <div @class([$__VIEW_ID__ . '-scontent-r2k112', 'y360-features'])>
                <section @class([$__VIEW_ID__ . '-scontent-r2k1121', 'y360-box'])><div @class([$__VIEW_ID__ . '-scontent-r2k11211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k112111'])>Viết blog</span></div><div @class([$__VIEW_ID__ . '-scontent-r2k11212', 'y360-box-body'])>Soạn bài kèm ảnh, tâm trạng, thẻ chủ đề. Chọn công khai, chỉ bạn bè hoặc riêng mình.</div></section>
                <section @class([$__VIEW_ID__ . '-scontent-r2k1122', 'y360-box'])><div @class([$__VIEW_ID__ . '-scontent-r2k11221', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k112211'])>Trang trí tùy thích</span></div><div @class([$__VIEW_ID__ . '-scontent-r2k11222', 'y360-box-body'])>Chọn mẫu có sẵn, kéo thả các khung, viết CSS riêng. <a @class([$__VIEW_ID__ . '-scontent-r2k112221']) @attr(['href' => '/huong-dan-css'])>Xem hướng dẫn</a></div></section>
                <section @class([$__VIEW_ID__ . '-scontent-r2k1123', 'y360-box'])><div @class([$__VIEW_ID__ . '-scontent-r2k11231', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k112311'])>Kết bạn</span></div><div @class([$__VIEW_ID__ . '-scontent-r2k11232', 'y360-box-body'])>Ghi sổ lưu bút, bình luận, theo dõi bài mới của bạn bè ngay ở trang chính.</div></section>
                <section @class([$__VIEW_ID__ . '-scontent-r2k1124', 'y360-box'])><div @class([$__VIEW_ID__ . '-scontent-r2k11241', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k112411'])>Blast</span></div><div @class([$__VIEW_ID__ . '-scontent-r2k11242', 'y360-box-body'])>Một dòng ngắn khoe hôm nay bạn đang vui, buồn hay đang nghe gì.</div></section>
            </div>

            <section @class([$__VIEW_ID__ . '-scontent-r2k113', 'y360-box'])>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1131', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k11311'])>Chọn một diện mạo</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1132', 'y360-box-body'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r2k11321', 'y360-samples'])>
                        @startMarker('reactive', 'scontent-r2k11321l1', ['stateKey' => ['themeSamples'], 'type' => 'foreach'])
                        @foreach($themeSamples as $t)
<a @class([$__VIEW_ID__ . "-scontent-r2k11321l11-{$t['slug']}"]) @attr(['href' => '/kho-giao-dien'])>
                            <img @class([$__VIEW_ID__ . "-scontent-r2k11321l111-{$t['slug']}"]) @attr(['src' => '/static/saola/decor/bia-'.($t['slug']).'.svg', 'alt' => '', 'loading' => 'lazy'])>
                            <span @class([$__VIEW_ID__ . "-scontent-r2k11321l112-{$t['slug']}"])>@startMarker('output', "scontent-r2k11321l112o1-{$t['slug']}"){{ $t['name'] }}@endMarker('output', "scontent-r2k11321l112o1-{$t['slug']}")</span>
                        </a>
@endforeach
@endMarker('reactive', 'scontent-r2k11321l1')
                    </div>
                    <p @class([$__VIEW_ID__ . '-scontent-r2k11322'])><a @class([$__VIEW_ID__ . '-scontent-r2k113221']) @attr(['href' => '/kho-giao-dien'])>Xem cả kho giao diện ›</a></p>
                </div>
            </section>

            <div @class([$__VIEW_ID__ . '-scontent-r2k114', 'y360-community'])>
                <section @class([$__VIEW_ID__ . '-scontent-r2k1141', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r2k11411', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k114111'])>Vừa viết xong</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r2k11412', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r2k11412r1', ['stateKey' => ['latestPosts'], 'type' => 'if'])
                        @if(count($latestPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r2k11412r1k11'])>Chưa có bài viết nào.</p>
@endif
@endMarker('reactive', 'scontent-r2k11412r1')
                        @startMarker('reactive', 'scontent-r2k11412l2', ['stateKey' => ['latestPosts'], 'type' => 'foreach'])
                        @foreach($latestPosts as $p)
<article @class([$__VIEW_ID__ . "-scontent-r2k11412l21-{$p['id']}", 'y360-latest'])>
                            <a @class([$__VIEW_ID__ . "-scontent-r2k11412l211-{$p['id']}"]) @attr(['href' => $p['author_url']])><img @class([$__VIEW_ID__ . "-scontent-r2k11412l2111-{$p['id']}", 'y360-avatar-sm']) @attr(['src' => $p['avatar'], 'alt' => $p['author_name']])></a>
                            <div @class([$__VIEW_ID__ . "-scontent-r2k11412l212-{$p['id']}"])>
                                <small @class([$__VIEW_ID__ . "-scontent-r2k11412l2121-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k11412l21211-{$p['id']}"]) @attr(['href' => $p['author_url']])>@startMarker('output', "scontent-r2k11412l21211o1-{$p['id']}"){{ $p['author_name'] }}@endMarker('output', "scontent-r2k11412l21211o1-{$p['id']}")</a> · @startMarker('output', "scontent-r2k11412l2121o1-{$p['id']}"){{ $p['time_label'] }}@endMarker('output', "scontent-r2k11412l2121o1-{$p['id']}")</small>
                                <h3 @class([$__VIEW_ID__ . "-scontent-r2k11412l2122-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k11412l21221-{$p['id']}"]) @attr(['href' => $p['url']])>@startMarker('output', "scontent-r2k11412l21221o1-{$p['id']}"){{ $p['title'] }}@endMarker('output', "scontent-r2k11412l21221o1-{$p['id']}")</a></h3>
                                <p @class([$__VIEW_ID__ . "-scontent-r2k11412l2123-{$p['id']}"])>@startMarker('output', "scontent-r2k11412l2123o1-{$p['id']}"){{ $p['excerpt'] }}@endMarker('output', "scontent-r2k11412l2123o1-{$p['id']}")</p>
                            </div>
                        </article>
@endforeach
@endMarker('reactive', 'scontent-r2k11412l2')
                        <p @class([$__VIEW_ID__ . '-scontent-r2k114121'])><a @class([$__VIEW_ID__ . '-scontent-r2k1141211']) @attr(['href' => '/cong-dong'])>Xem thêm ở Cộng đồng ›</a></p>
                    </div>
                </section>

                @startMarker('reactive', 'scontent-r2k114r1', ['stateKey' => ['featuredBloggers'], 'type' => 'if'])
                @if(count($featuredBloggers) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r2k114r1k11', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r2k114r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k114r1k1111'])>Ghé thăm hàng xóm</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r2k114r1k112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r2k114r1k112l1', ['stateKey' => ['featuredBloggers'], 'type' => 'foreach'])
                        @foreach($featuredBloggers as $b)
<a @class([$__VIEW_ID__ . "-scontent-r2k114r1k112l11-{$b['key']}", 'y360-activity']) @attr(['href' => $b['url']])>
                            <img @class([$__VIEW_ID__ . "-scontent-r2k114r1k112l111-{$b['key']}"]) @attr(['src' => $b['image'], 'alt' => '', 'loading' => 'lazy'])>
                            <span @class([$__VIEW_ID__ . "-scontent-r2k114r1k112l112-{$b['key']}"])><strong @class([$__VIEW_ID__ . "-scontent-r2k114r1k112l1121-{$b['key']}"])>@startMarker('output', "scontent-r2k114r1k112l1121o1-{$b['key']}"){{ $b['title'] }}@endMarker('output', "scontent-r2k114r1k112l1121o1-{$b['key']}")</strong><small @class([$__VIEW_ID__ . "-scontent-r2k114r1k112l1122-{$b['key']}"])>@startMarker('output', "scontent-r2k114r1k112l1122o1-{$b['key']}"){{ $b['tagline'] !== '' ? $b['tagline'] : $b['subtitle'] }}@endMarker('output', "scontent-r2k114r1k112l1122o1-{$b['key']}")</small></span>
                        </a>
@endforeach
@endMarker('reactive', 'scontent-r2k114r1k112l1')
                    </div>
                </section>
@endif
@endMarker('reactive', 'scontent-r2k114r1')
            </div>
        </div>
@endif
@endMarker('reactive', 'scontent-r2')

        @startMarker('reactive', 'scontent-r3', ['stateKey' => ['showDashboard', 'showWelcome'], 'type' => 'if'])
        @if(!$showDashboard && !$showWelcome)
<div @class([$__VIEW_ID__ . '-scontent-r3k11'])>
            <nav @class([$__VIEW_ID__ . '-scontent-r3k111', 'y360-subtabs']) @attr(['aria-label' => 'Mục trong Cộng đồng'])>
                <a @class([$__VIEW_ID__ . '-scontent-r3k1111', 'y360-tab-link', 'is-active']) @attr(['href' => '/cong-dong'])>Blog</a>
                <a @class([$__VIEW_ID__ . '-scontent-r3k1112', 'y360-tab-link']) @attr(['href' => '/nhom'])>Nhóm</a>
                <a @class([$__VIEW_ID__ . '-scontent-r3k1113', 'y360-tab-link']) @attr(['href' => '/danh-gia'])>Đánh giá</a>
            </nav>
            <form @class([$__VIEW_ID__ . '-scontent-r3k112', 'y360-box', 'y360-community-search']) @attr(['method' => 'get', 'action' => '/cong-dong', 'role' => 'search'])>
                <label @class([$__VIEW_ID__ . '-scontent-r3k1121']) @attr(['for' => 'cd-q'])>Tìm trong 360°plus</label>
                <input @class([$__VIEW_ID__ . '-scontent-r3k1122', 'y360-input']) @attr(['id' => 'cd-q', 'type' => 'search', 'name' => 'q', 'value' => $searchQuery, 'maxlength' => '80', 'required' => true])>
                <select @class([$__VIEW_ID__ . '-scontent-r3k1123', 'y360-select']) @attr(['name' => 'type', 'aria-label' => 'Tìm theo'])>
                    @startMarker('reactive', 'scontent-r3k1123l1', ['stateKey' => ['searchTypes'], 'type' => 'foreach'])
                    @foreach($searchTypes as $t)
<option @class([$__VIEW_ID__ . "-scontent-r3k1123l11-{$t['key']}"]) @attr(['value' => $t['key']]) @selected($searchType === $t['key'])>@startMarker('output', "scontent-r3k1123l11o1-{$t['key']}"){{ $t['label'] }}@endMarker('output', "scontent-r3k1123l11o1-{$t['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-r3k1123l1')
                </select>
                <button @class([$__VIEW_ID__ . '-scontent-r3k1124', 'y360-btn']) @attr(['type' => 'submit'])>Tìm</button>
            </form>

            @startMarker('reactive', 'scontent-r3k11r1', ['stateKey' => ['searchQuery'], 'type' => 'if'])
            @if($searchQuery !== '')
<section @class([$__VIEW_ID__ . '-scontent-r3k11r1k11', 'y360-box', 'y360-search-results'])>
                <div @class([$__VIEW_ID__ . '-scontent-r3k11r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r3k11r1k1111'])>Kết quả cho “@startMarker('output', 'scontent-r3k11r1k1111o1'){{ $searchQuery }}@endMarker('output', 'scontent-r3k11r1k1111o1')” (@startMarker('output', 'scontent-r3k11r1k1111o2'){{ count($results) }}@endMarker('output', 'scontent-r3k11r1k1111o2'))</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-r3k11r1k112', 'y360-box-body'])>
                    @startMarker('reactive', 'scontent-r3k11r1k112r1', ['stateKey' => ['results'], 'type' => 'if'])
                    @if(count($results) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r3k11r1k112r1k11'])>Không tìm thấy gì phù hợp.</p>
@endif
@endMarker('reactive', 'scontent-r3k11r1k112r1')
                    @startMarker('reactive', 'scontent-r3k11r1k112l2', ['stateKey' => ['results'], 'type' => 'foreach'])
                    @foreach($results as $r)
<a @class([$__VIEW_ID__ . "-scontent-r3k11r1k112l21-{$r['key']}", 'y360-result']) @attr(['href' => $r['url']])>
                        @startMarker('reactive', "scontent-r3k11r1k112l21r1-{$r['key']}", ['stateKey' => [], 'type' => 'if'])
                        @if($r['image'] !== '')
<img @class([$__VIEW_ID__ . "-scontent-r3k11r1k112l21r1k11-{$r['key']}"]) @attr(['src' => $r['image'], 'alt' => '', 'loading' => 'lazy'])>
@endif
@endMarker('reactive', "scontent-r3k11r1k112l21r1-{$r['key']}")
                        <span @class([$__VIEW_ID__ . "-scontent-r3k11r1k112l211-{$r['key']}"])><strong @class([$__VIEW_ID__ . "-scontent-r3k11r1k112l2111-{$r['key']}"])>@startMarker('output', "scontent-r3k11r1k112l2111o1-{$r['key']}"){{ $r['title'] }}@endMarker('output', "scontent-r3k11r1k112l2111o1-{$r['key']}")</strong><small @class([$__VIEW_ID__ . "-scontent-r3k11r1k112l2112-{$r['key']}"])>@startMarker('output', "scontent-r3k11r1k112l2112o1-{$r['key']}"){{ $r['subtitle'] }}@endMarker('output', "scontent-r3k11r1k112l2112o1-{$r['key']}")</small></span>
                    </a>
@endforeach
@endMarker('reactive', 'scontent-r3k11r1k112l2')
                </div>
            </section>
@endif
@endMarker('reactive', 'scontent-r3k11r1')

            <div @class([$__VIEW_ID__ . '-scontent-r3k113', 'y360-community'])>
                <div @class([$__VIEW_ID__ . '-scontent-r3k1131'])>
                    <section @class([$__VIEW_ID__ . '-scontent-r3k11311', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k113111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r3k1131111'])>Blog mỗi ngày</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k113112', 'y360-box-body'])>
                            @startMarker('reactive', 'scontent-r3k113112r1', ['stateKey' => ['dailyBlogs'], 'type' => 'if'])
                            @if(count($dailyBlogs) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r3k113112r1k11'])>Chưa có bài công khai nào trong 30 ngày qua.</p>
@endif
@endMarker('reactive', 'scontent-r3k113112r1')
                            <div @class([$__VIEW_ID__ . '-scontent-r3k1131121', 'y360-daily'])>
                                @startMarker('reactive', 'scontent-r3k1131121l1', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                                @foreach($dailyBlogs as $d)
<input @class([$__VIEW_ID__ . "-scontent-r3k1131121l11-{$d['id']}", 'y360-daily-radio', 'y360-daily-r'.($d['index'])]) @attr(['type' => 'radio', 'name' => 'y360-daily', 'id' => 'daily-'.($d['index']), 'aria-label' => 'Bài '.($d['index']).': '.($d['title'])]) @checked($d['index'] === 1)>
@endforeach
@endMarker('reactive', 'scontent-r3k1131121l1')
                                @startMarker('reactive', 'scontent-r3k1131121l2', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                                @foreach($dailyBlogs as $d)
<article @class([$__VIEW_ID__ . "-scontent-r3k1131121l21-{$d['id']}", 'y360-daily-slide', 'y360-daily-s'.($d['index'])])>
                                    <a @class([$__VIEW_ID__ . "-scontent-r3k1131121l211-{$d['id']}"]) @attr(['href' => $d['url']])><img @class([$__VIEW_ID__ . "-scontent-r3k1131121l2111-{$d['id']}"]) @attr(['src' => $d['image'], 'alt' => $d['title']])></a>
                                    <div @class([$__VIEW_ID__ . "-scontent-r3k1131121l212-{$d['id']}"])>
                                        <h2 @class([$__VIEW_ID__ . "-scontent-r3k1131121l2121-{$d['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r3k1131121l21211-{$d['id']}"]) @attr(['href' => $d['url']])>@startMarker('output', "scontent-r3k1131121l21211o1-{$d['id']}"){{ $d['title'] }}@endMarker('output', "scontent-r3k1131121l21211o1-{$d['id']}")</a></h2>
                                        <p @class([$__VIEW_ID__ . "-scontent-r3k1131121l2122-{$d['id']}"])>@startMarker('output', "scontent-r3k1131121l2122o1-{$d['id']}"){{ $d['excerpt'] }}@endMarker('output', "scontent-r3k1131121l2122o1-{$d['id']}")</p>
                                        <small @class([$__VIEW_ID__ . "-scontent-r3k1131121l2123-{$d['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r3k1131121l21231-{$d['id']}"]) @attr(['href' => $d['author_url']])>@startMarker('output', "scontent-r3k1131121l21231o1-{$d['id']}"){{ $d['author_name'] }}@endMarker('output', "scontent-r3k1131121l21231o1-{$d['id']}")</a> · @startMarker('output', "scontent-r3k1131121l2123o1-{$d['id']}"){{ $d['time_label'] }}@endMarker('output', "scontent-r3k1131121l2123o1-{$d['id']}")</small>
                                    </div>
                                </article>
@endforeach
@endMarker('reactive', 'scontent-r3k1131121l2')
                                <div @class([$__VIEW_ID__ . '-scontent-r3k11311211', 'y360-daily-pages'])>
                                    @startMarker('reactive', 'scontent-r3k11311211l1', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                                    @foreach($dailyBlogs as $d)
<label @class([$__VIEW_ID__ . "-scontent-r3k11311211l11-{$d['id']}", 'y360-daily-l'.($d['index'])]) @attr(['for' => 'daily-'.($d['index'])])>@startMarker('output', "scontent-r3k11311211l11o1-{$d['id']}"){{ $d['index'] }}@endMarker('output', "scontent-r3k11311211l11o1-{$d['id']}")</label>
@endforeach
@endMarker('reactive', 'scontent-r3k11311211l1')
                                </div>
                            </div>
                        </div>
                    </section>

                    @startMarker('reactive', 'scontent-r3k1131r1', ['stateKey' => ['featuredBloggers'], 'type' => 'if'])
                    @if(count($featuredBloggers) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r3k1131r1k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k1131r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r3k1131r1k1111'])>Blogger nổi bật</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k1131r1k112', 'y360-box-body', 'y360-bloggers'])>
                            @startMarker('reactive', 'scontent-r3k1131r1k112l1', ['stateKey' => ['featuredBloggers'], 'type' => 'foreach'])
                            @foreach($featuredBloggers as $b)
<a @class([$__VIEW_ID__ . "-scontent-r3k1131r1k112l11-{$b['key']}", 'y360-blogger']) @attr(['href' => $b['url']])>
                                <img @class([$__VIEW_ID__ . "-scontent-r3k1131r1k112l111-{$b['key']}"]) @attr(['src' => $b['image'], 'alt' => '', 'loading' => 'lazy'])>
                                <span @class([$__VIEW_ID__ . "-scontent-r3k1131r1k112l112-{$b['key']}"])>
                                    <strong @class([$__VIEW_ID__ . "-scontent-r3k1131r1k112l1121-{$b['key']}"])>@startMarker('output', "scontent-r3k1131r1k112l1121o1-{$b['key']}"){{ $b['title'] }}@endMarker('output', "scontent-r3k1131r1k112l1121o1-{$b['key']}")</strong>
                                    <small @class([$__VIEW_ID__ . "-scontent-r3k1131r1k112l1122-{$b['key']}"])>@startMarker('output', "scontent-r3k1131r1k112l1122o1-{$b['key']}"){{ $b['tagline'] !== '' ? $b['tagline'] : $b['subtitle'] }}@endMarker('output', "scontent-r3k1131r1k112l1122o1-{$b['key']}")</small>
                                </span>
                            </a>
@endforeach
@endMarker('reactive', 'scontent-r3k1131r1k112l1')
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r3k1131r1')

                    <section @class([$__VIEW_ID__ . '-scontent-r3k11312', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k113121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r3k1131211'])>Bài mới nhất</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k113122', 'y360-box-body'])>
                            @startMarker('reactive', 'scontent-r3k113122r1', ['stateKey' => ['latestPosts'], 'type' => 'if'])
                            @if(count($latestPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r3k113122r1k11'])>Chưa có bài viết nào.</p>
@endif
@endMarker('reactive', 'scontent-r3k113122r1')
                            @startMarker('reactive', 'scontent-r3k113122l2', ['stateKey' => ['latestPosts'], 'type' => 'foreach'])
                            @foreach($latestPosts as $p)
<article @class([$__VIEW_ID__ . "-scontent-r3k113122l21-{$p['id']}", 'y360-latest'])>
                                <a @class([$__VIEW_ID__ . "-scontent-r3k113122l211-{$p['id']}"]) @attr(['href' => $p['author_url']])><img @class([$__VIEW_ID__ . "-scontent-r3k113122l2111-{$p['id']}", 'y360-avatar-sm']) @attr(['src' => $p['avatar'], 'alt' => $p['author_name']])></a>
                                <div @class([$__VIEW_ID__ . "-scontent-r3k113122l212-{$p['id']}"])>
                                    <small @class([$__VIEW_ID__ . "-scontent-r3k113122l2121-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r3k113122l21211-{$p['id']}"]) @attr(['href' => $p['author_url']])>@startMarker('output', "scontent-r3k113122l21211o1-{$p['id']}"){{ $p['author_name'] }}@endMarker('output', "scontent-r3k113122l21211o1-{$p['id']}")</a> · @startMarker('output', "scontent-r3k113122l2121o1-{$p['id']}"){{ $p['time_label'] }}@endMarker('output', "scontent-r3k113122l2121o1-{$p['id']}")</small>
                                    <h3 @class([$__VIEW_ID__ . "-scontent-r3k113122l2122-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r3k113122l21221-{$p['id']}"]) @attr(['href' => $p['url']])>@startMarker('output', "scontent-r3k113122l21221o1-{$p['id']}"){{ $p['title'] }}@endMarker('output', "scontent-r3k113122l21221o1-{$p['id']}")</a></h3>
                                    <p @class([$__VIEW_ID__ . "-scontent-r3k113122l2123-{$p['id']}"])>@startMarker('output', "scontent-r3k113122l2123o1-{$p['id']}"){{ $p['excerpt'] }}@endMarker('output', "scontent-r3k113122l2123o1-{$p['id']}")</p>
                                </div>
                            </article>
@endforeach
@endMarker('reactive', 'scontent-r3k113122l2')
                        </div>
                    </section>
                </div>

                <aside @class([$__VIEW_ID__ . '-scontent-r3k1132'])>
                    @startMarker('reactive', 'scontent-r3k1132r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                    @if(count($authUser) === 0)
<section @class([$__VIEW_ID__ . '-scontent-r3k1132r1k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k1132r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r3k1132r1k1111'])>Hãy cùng blog thật vui!</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k1132r1k112', 'y360-box-body'])>
                            <ul @class([$__VIEW_ID__ . '-scontent-r3k1132r1k1121', 'y360-bullets'])>
                                <li @class([$__VIEW_ID__ . '-scontent-r3k1132r1k11211'])>Nhiều tính năng tùy chỉnh hấp dẫn</li>
                                <li @class([$__VIEW_ID__ . '-scontent-r3k1132r1k11212'])>Kết nối với nhiều bạn bè hơn</li>
                                <li @class([$__VIEW_ID__ . '-scontent-r3k1132r1k11213'])>Thêm module thú vị vào trang</li>
                            </ul>
                            <p @class([$__VIEW_ID__ . '-scontent-r3k1132r1k1122'])><a @class([$__VIEW_ID__ . '-scontent-r3k1132r1k11221', 'y360-btn']) @attr(['href' => '/dang-ky'])>Đăng ký</a> <a @class([$__VIEW_ID__ . '-scontent-r3k1132r1k11222', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/dang-nhap'])>Đăng nhập</a></p>
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r3k1132r1')

                    @startMarker('reactive', 'scontent-r3k1132r2', ['stateKey' => ['notices'], 'type' => 'if'])
                    @if(count($notices) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r3k1132r2k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k1132r2k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r3k1132r2k1111'])>Biên tập viên</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r3k1132r2k112', 'y360-box-body'])>
                            @startMarker('reactive', 'scontent-r3k1132r2k112l1', ['stateKey' => ['notices'], 'type' => 'foreach'])
                            @foreach($notices as $n)
<article @class([$__VIEW_ID__ . "-scontent-r3k1132r2k112l11-{$n['id']}", 'y360-notice'])>
                                @startMarker('reactive', "scontent-r3k1132r2k112l11r1-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($n['url'] === '')
<strong @class([$__VIEW_ID__ . "-scontent-r3k1132r2k112l11r1k11-{$n['id']}"])>@startMarker('output', "scontent-r3k1132r2k112l11r1k11o1-{$n['id']}"){{ $n['title'] }}@endMarker('output', "scontent-r3k1132r2k112l11r1k11o1-{$n['id']}")</strong>
@endif
@endMarker('reactive', "scontent-r3k1132r2k112l11r1-{$n['id']}")
                                @startMarker('reactive', "scontent-r3k1132r2k112l11r2-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($n['url'] !== '')
<strong @class([$__VIEW_ID__ . "-scontent-r3k1132r2k112l11r2k11-{$n['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r3k1132r2k112l11r2k111-{$n['id']}"]) @attr(['href' => $n['url']])>@startMarker('output', "scontent-r3k1132r2k112l11r2k111o1-{$n['id']}"){{ $n['title'] }}@endMarker('output', "scontent-r3k1132r2k112l11r2k111o1-{$n['id']}")</a></strong>
@endif
@endMarker('reactive', "scontent-r3k1132r2k112l11r2-{$n['id']}")
                                @startMarker('reactive', "scontent-r3k1132r2k112l11r3-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($n['body'] !== '')
<p @class([$__VIEW_ID__ . "-scontent-r3k1132r2k112l11r3k11-{$n['id']}"])>@startMarker('output', "scontent-r3k1132r2k112l11r3k11o1-{$n['id']}"){{ $n['body'] }}@endMarker('output', "scontent-r3k1132r2k112l11r3k11o1-{$n['id']}")</p>
@endif
@endMarker('reactive', "scontent-r3k1132r2k112l11r3-{$n['id']}")
                                <small @class([$__VIEW_ID__ . "-scontent-r3k1132r2k112l111-{$n['id']}"])>@startMarker('output', "scontent-r3k1132r2k112l111o1-{$n['id']}"){{ $n['date'] }}@endMarker('output', "scontent-r3k1132r2k112l111o1-{$n['id']}")</small>
                            </article>
@endforeach
@endMarker('reactive', 'scontent-r3k1132r2k112l1')
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r3k1132r2')

                    @startMarker('reactive', 'scontent-r3k1132l3', ['stateKey' => ['hotTopics'], 'type' => 'foreach'])
                    @foreach($hotTopics as $topic)
<section @class([$__VIEW_ID__ . "-scontent-r3k1132l31-{$topic['slug']}", 'y360-box'])>
                        <div @class([$__VIEW_ID__ . "-scontent-r3k1132l311-{$topic['slug']}", 'y360-box-head'])><span @class([$__VIEW_ID__ . "-scontent-r3k1132l3111-{$topic['slug']}"])>Chủ đề nóng: #@startMarker('output', "scontent-r3k1132l3111o1-{$topic['slug']}"){{ $topic['name'] }}@endMarker('output', "scontent-r3k1132l3111o1-{$topic['slug']}")</span></div>
                        <div @class([$__VIEW_ID__ . "-scontent-r3k1132l312-{$topic['slug']}", 'y360-box-body'])>
                            <small @class([$__VIEW_ID__ . "-scontent-r3k1132l3121-{$topic['slug']}"])>@startMarker('output', "scontent-r3k1132l3121o1-{$topic['slug']}"){{ $topic['count'] }}@endMarker('output', "scontent-r3k1132l3121o1-{$topic['slug']}") bài trong 60 ngày qua</small>
                            <div @class([$__VIEW_ID__ . "-scontent-r3k1132l3122-{$topic['slug']}", 'y360-topic'])>
                                @foreach($topic['posts'] as $tp)
<a @class([$__VIEW_ID__ . "-scontent-r3k1132l3122l11-{$topic['slug']}-{$tp['id']}"]) @attr(['href' => $tp['url'], 'title' => $tp['title']])>
                                    <img @class([$__VIEW_ID__ . "-scontent-r3k1132l3122l111-{$topic['slug']}-{$tp['id']}"]) @attr(['src' => $tp['avatar'], 'alt' => '', 'loading' => 'lazy'])>
                                    <span @class([$__VIEW_ID__ . "-scontent-r3k1132l3122l112-{$topic['slug']}-{$tp['id']}"])>@startMarker('output', "scontent-r3k1132l3122l112o1-{$topic['slug']}-{$tp['id']}"){{ $tp['author_name'] }}@endMarker('output', "scontent-r3k1132l3122l112o1-{$topic['slug']}-{$tp['id']}")</span>
                                </a>
@endforeach
                            </div>
                        </div>
                    </section>
@endforeach
@endMarker('reactive', 'scontent-r3k1132l3')
                </aside>
            </div>
        </div>
@endif
@endMarker('reactive', 'scontent-r3')
    @endblock
