@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $searchQuery =  '', $searchType =  'post', $searchTypes =  [], $results =  [], $dailyBlogs =  [], $notices =  [], $hotTopics =  [], $featuredBloggers =  [], $latestPosts =  [], $showDashboard =  false, $latestBlast =  [], $emoticons =  [], $blastMoods =  [], $feedItems =  [], $prevUrl =  '', $nextUrl =  '', $pendingRequests =  [], $showWelcome =  false, $themeSamples =  [], $myStats =  [], $myUrl =  '', $metaTitle =  '', $metaDescription =  '', $myPosts =  [], $activity =  [], $myFriends =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'searchQuery'=> $searchQuery, 'searchType'=> $searchType ])
    @section('html:lang', 'vi')
    @section('meta:title', $metaTitle)
    @section('meta:description', $metaDescription)
    @block('content')
        <!-- Một view cho cả "/" (khách: trang chủ như 360plus gốc; thành viên: bảng tin) và "/cong-dong": router client chọn view theo URL. -->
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
                                <p @class([$__VIEW_ID__ . "-scontent-r1k11222l21r2k112-{$item['key']}"])>@startMarker('output', "scontent-r1k11222l21r2k112o1-{$item['key']}"){!! $item['excerpt_html'] !!}@endMarker('output', "scontent-r1k11222l21r2k112o1-{$item['key']}")</p>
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
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11231', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k112311'])>Blog mỗi ngày</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11232', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11232r1', ['stateKey' => ['dailyBlogs'], 'type' => 'if'])
                        @if(count($dailyBlogs) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11232r1k11'])>Chưa có bài công khai nào trong 30 ngày qua.</p>
@endif
@endMarker('reactive', 'scontent-r1k11232r1')
                        <div @class([$__VIEW_ID__ . '-scontent-r1k112321', 'y360-daily'])>
                            @startMarker('reactive', 'scontent-r1k112321l1', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                            @foreach($dailyBlogs as $d)
<input @class([$__VIEW_ID__ . "-scontent-r1k112321l11-{$d['id']}", 'y360-daily-radio', 'y360-daily-r'.($d['index'])]) @attr(['type' => 'radio', 'name' => 'y360-daily', 'id' => 'daily-'.($d['index']), 'aria-label' => 'Bài '.($d['index']).': '.($d['title'])]) @checked($d['index'] === 1)>
@endforeach
@endMarker('reactive', 'scontent-r1k112321l1')
                            @startMarker('reactive', 'scontent-r1k112321l2', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                            @foreach($dailyBlogs as $d)
<article @class([$__VIEW_ID__ . "-scontent-r1k112321l21-{$d['id']}", 'y360-daily-slide', 'y360-daily-s'.($d['index'])])>
                                <a @class([$__VIEW_ID__ . "-scontent-r1k112321l211-{$d['id']}"]) @attr(['href' => $d['url']])><img @class([$__VIEW_ID__ . "-scontent-r1k112321l2111-{$d['id']}"]) @attr(['src' => $d['image'], 'alt' => $d['title']])></a>
                                <div @class([$__VIEW_ID__ . "-scontent-r1k112321l212-{$d['id']}"])>
                                    <h2 @class([$__VIEW_ID__ . "-scontent-r1k112321l2121-{$d['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k112321l21211-{$d['id']}"]) @attr(['href' => $d['url']])>@startMarker('output', "scontent-r1k112321l21211o1-{$d['id']}"){{ $d['title'] }}@endMarker('output', "scontent-r1k112321l21211o1-{$d['id']}")</a></h2>
                                    <p @class([$__VIEW_ID__ . "-scontent-r1k112321l2122-{$d['id']}"])>@startMarker('output', "scontent-r1k112321l2122o1-{$d['id']}"){!! $d['excerpt_html'] !!}@endMarker('output', "scontent-r1k112321l2122o1-{$d['id']}")</p>
                                    @startMarker('reactive', "scontent-r1k112321l212r1-{$d['id']}", ['stateKey' => ['showWelcome'], 'type' => 'if'])
                                    @if($showWelcome)
<a @class([$__VIEW_ID__ . "-scontent-r1k112321l212r1k11-{$d['id']}", 'y360-more']) @attr(['href' => $d['url']])>Xem thêm »</a>
@endif
@endMarker('reactive', "scontent-r1k112321l212r1-{$d['id']}")
                                    <small @class([$__VIEW_ID__ . "-scontent-r1k112321l2123-{$d['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k112321l21231-{$d['id']}"]) @attr(['href' => $d['author_url']])>@startMarker('output', "scontent-r1k112321l21231o1-{$d['id']}"){{ $d['author_name'] }}@endMarker('output', "scontent-r1k112321l21231o1-{$d['id']}")</a> · @startMarker('output', "scontent-r1k112321l2123o1-{$d['id']}"){{ $d['time_label'] }}@endMarker('output', "scontent-r1k112321l2123o1-{$d['id']}")</small>
                                </div>
                            </article>
@endforeach
@endMarker('reactive', 'scontent-r1k112321l2')
                            <div @class([$__VIEW_ID__ . '-scontent-r1k1123211', 'y360-daily-pages'])>
                                @startMarker('reactive', 'scontent-r1k1123211l1', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                                @foreach($dailyBlogs as $d)
<label @class([$__VIEW_ID__ . "-scontent-r1k1123211l11-{$d['id']}", 'y360-daily-l'.($d['index'])]) @attr(['for' => 'daily-'.($d['index'])])>@startMarker('output', "scontent-r1k1123211l11o1-{$d['id']}"){{ $d['index'] }}@endMarker('output', "scontent-r1k1123211l11o1-{$d['id']}")</label>
@endforeach
@endMarker('reactive', 'scontent-r1k1123211l1')
                            </div>
                        </div>
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-r1k1124', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11241', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k112411'])>Mới từ cộng đồng</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11242', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11242r1', ['stateKey' => ['latestPosts'], 'type' => 'if'])
                        @if(count($latestPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r1k11242r1k11'])>Chưa có bài viết nào.</p>
@endif
@endMarker('reactive', 'scontent-r1k11242r1')
                        @startMarker('reactive', 'scontent-r1k11242l2', ['stateKey' => ['latestPosts'], 'type' => 'foreach'])
                        @foreach($latestPosts as $p)
<article @class([$__VIEW_ID__ . "-scontent-r1k11242l21-{$p['id']}", 'y360-latest'])>
                            <a @class([$__VIEW_ID__ . "-scontent-r1k11242l211-{$p['id']}"]) @attr(['href' => $p['author_url']])><img @class([$__VIEW_ID__ . "-scontent-r1k11242l2111-{$p['id']}", 'y360-avatar-sm']) @attr(['src' => $p['avatar'], 'alt' => $p['author_name']])></a>
                            <div @class([$__VIEW_ID__ . "-scontent-r1k11242l212-{$p['id']}"])>
                                <small @class([$__VIEW_ID__ . "-scontent-r1k11242l2121-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k11242l21211-{$p['id']}"]) @attr(['href' => $p['author_url']])>@startMarker('output', "scontent-r1k11242l21211o1-{$p['id']}"){{ $p['author_name'] }}@endMarker('output', "scontent-r1k11242l21211o1-{$p['id']}")</a> · @startMarker('output', "scontent-r1k11242l2121o1-{$p['id']}"){{ $p['time_label'] }}@endMarker('output', "scontent-r1k11242l2121o1-{$p['id']}")</small>
                                <h3 @class([$__VIEW_ID__ . "-scontent-r1k11242l2122-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r1k11242l21221-{$p['id']}"]) @attr(['href' => $p['url']])>@startMarker('output', "scontent-r1k11242l21221o1-{$p['id']}"){{ $p['title'] }}@endMarker('output', "scontent-r1k11242l21221o1-{$p['id']}")</a></h3>
                                <p @class([$__VIEW_ID__ . "-scontent-r1k11242l2123-{$p['id']}"])>@startMarker('output', "scontent-r1k11242l2123o1-{$p['id']}"){!! $p['excerpt_html'] !!}@endMarker('output', "scontent-r1k11242l2123o1-{$p['id']}")</p>
                            </div>
                        </article>
@endforeach
@endMarker('reactive', 'scontent-r1k11242l2')
                        <p @class([$__VIEW_ID__ . '-scontent-r1k112421'])><a @class([$__VIEW_ID__ . '-scontent-r1k1124211']) @attr(['href' => '/cong-dong'])>Xem thêm ở Cộng đồng ›</a></p>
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
                            <span @class([$__VIEW_ID__ . "-scontent-r1k11312l212-{$a['key']}"])><strong @class([$__VIEW_ID__ . "-scontent-r1k11312l2121-{$a['key']}"])>@startMarker('output', "scontent-r1k11312l2121o1-{$a['key']}"){{ $a['who'] }}@endMarker('output', "scontent-r1k11312l2121o1-{$a['key']}")</strong> @startMarker('output', "scontent-r1k11312l212o1-{$a['key']}"){{ $a['action'] }}@endMarker('output', "scontent-r1k11312l212o1-{$a['key']}")<small @class([$__VIEW_ID__ . "-scontent-r1k11312l2122-{$a['key']}"])>@startMarker('output', "scontent-r1k11312l2122o1-{$a['key']}"){!! $a['text_html'] !!}@endMarker('output', "scontent-r1k11312l2122o1-{$a['key']}")</small><small @class([$__VIEW_ID__ . "-scontent-r1k11312l2123-{$a['key']}"])>@startMarker('output', "scontent-r1k11312l2123o1-{$a['key']}"){{ $a['time_label'] }}@endMarker('output', "scontent-r1k11312l2123o1-{$a['key']}")</small></span>
                        </a>
@endforeach
@endMarker('reactive', 'scontent-r1k11312l2')
                        <p @class([$__VIEW_ID__ . '-scontent-r1k113121'])><a @class([$__VIEW_ID__ . '-scontent-r1k1131211']) @attr(['href' => '/thong-bao'])>Xem tất cả thông báo ›</a></p>
                    </div>
                </section>

                @startMarker('reactive', 'scontent-r1k113r1', ['stateKey' => ['featuredBloggers'], 'type' => 'if'])
                @if(count($featuredBloggers) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r1k113r1k11', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k113r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k113r1k1111'])>Blogger nổi bật</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k113r1k112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k113r1k112l1', ['stateKey' => ['featuredBloggers'], 'type' => 'foreach'])
                        @foreach($featuredBloggers as $g)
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

        @startMarker('reactive', 'scontent-r2', ['stateKey' => ['showDashboard'], 'type' => 'if'])
        @if(!$showDashboard)
<div @class([$__VIEW_ID__ . '-scontent-r2k11', ($showWelcome ? 'y360-welcome' : '')])>
            @startMarker('reactive', 'scontent-r2k11r1', ['stateKey' => ['showWelcome'], 'type' => 'if'])
            @if(!$showWelcome)
<nav @class([$__VIEW_ID__ . '-scontent-r2k11r1k11', 'y360-subtabs']) @attr(['aria-label' => 'Mục trong Cộng đồng'])>
                <a @class([$__VIEW_ID__ . '-scontent-r2k11r1k111', 'y360-tab-link', 'is-active']) @attr(['href' => '/cong-dong'])>Blog</a>
                <a @class([$__VIEW_ID__ . '-scontent-r2k11r1k112', 'y360-tab-link']) @attr(['href' => '/nhom'])>Nhóm</a>
                <a @class([$__VIEW_ID__ . '-scontent-r2k11r1k113', 'y360-tab-link']) @attr(['href' => '/danh-gia'])>Đánh giá</a>
            </nav>
@endif
@endMarker('reactive', 'scontent-r2k11r1')

            @startMarker('reactive', 'scontent-r2k11r2', ['stateKey' => ['searchQuery'], 'type' => 'if'])
            @if($searchQuery !== '')
<section @class([$__VIEW_ID__ . '-scontent-r2k11r2k11', 'y360-box', 'y360-search-results'])>
                <div @class([$__VIEW_ID__ . '-scontent-r2k11r2k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k11r2k1111'])>Kết quả cho “@startMarker('output', 'scontent-r2k11r2k1111o1'){{ $searchQuery }}@endMarker('output', 'scontent-r2k11r2k1111o1')” (@startMarker('output', 'scontent-r2k11r2k1111o2'){{ count($results) }}@endMarker('output', 'scontent-r2k11r2k1111o2'))</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-r2k11r2k112', 'y360-box-body'])>
                    @startMarker('reactive', 'scontent-r2k11r2k112r1', ['stateKey' => ['results'], 'type' => 'if'])
                    @if(count($results) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r2k11r2k112r1k11'])>Không tìm thấy gì phù hợp.</p>
@endif
@endMarker('reactive', 'scontent-r2k11r2k112r1')
                    @startMarker('reactive', 'scontent-r2k11r2k112l2', ['stateKey' => ['results'], 'type' => 'foreach'])
                    @foreach($results as $r)
<a @class([$__VIEW_ID__ . "-scontent-r2k11r2k112l21-{$r['key']}", 'y360-result']) @attr(['href' => $r['url']])>
                        @startMarker('reactive', "scontent-r2k11r2k112l21r1-{$r['key']}", ['stateKey' => [], 'type' => 'if'])
                        @if($r['image'] !== '')
<img @class([$__VIEW_ID__ . "-scontent-r2k11r2k112l21r1k11-{$r['key']}"]) @attr(['src' => $r['image'], 'alt' => '', 'loading' => 'lazy'])>
@endif
@endMarker('reactive', "scontent-r2k11r2k112l21r1-{$r['key']}")
                        <span @class([$__VIEW_ID__ . "-scontent-r2k11r2k112l211-{$r['key']}"])><strong @class([$__VIEW_ID__ . "-scontent-r2k11r2k112l2111-{$r['key']}"])>@startMarker('output', "scontent-r2k11r2k112l2111o1-{$r['key']}"){{ $r['title'] }}@endMarker('output', "scontent-r2k11r2k112l2111o1-{$r['key']}")</strong><small @class([$__VIEW_ID__ . "-scontent-r2k11r2k112l2112-{$r['key']}"])>@startMarker('output', "scontent-r2k11r2k112l2112o1-{$r['key']}"){{ $r['subtitle'] }}@endMarker('output', "scontent-r2k11r2k112l2112o1-{$r['key']}")</small></span>
                    </a>
@endforeach
@endMarker('reactive', 'scontent-r2k11r2k112l2')
                </div>
            </section>
@endif
@endMarker('reactive', 'scontent-r2k11r2')

            <div @class([$__VIEW_ID__ . '-scontent-r2k111', 'y360-community'])>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1111'])>
                    @startMarker('reactive', 'scontent-r2k1111r1', ['stateKey' => ['showWelcome'], 'type' => 'if'])
                    @if($showWelcome)
<section @class([$__VIEW_ID__ . '-scontent-r2k1111r1k11', 'y360-box', 'y360-hero'])>
                        <img @class([$__VIEW_ID__ . '-scontent-r2k1111r1k111']) @attr(['src' => '/static/saola/decor/classic/joinus.jpg', 'alt' => ''])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1111r1k112'])>
                            <h1 @class([$__VIEW_ID__ . '-scontent-r2k1111r1k1121'])>Hãy cùng blog thật vui!</h1>
                            <p @class([$__VIEW_ID__ . '-scontent-r2k1111r1k1122'])>Nhiều tính năng tùy chỉnh hấp dẫn<br @class([$__VIEW_ID__ . '-scontent-r2k1111r1k11221'])>Kết nối với nhiều bạn bè hơn<br @class([$__VIEW_ID__ . '-scontent-r2k1111r1k11222'])>Thêm nhiều module thú vị vào trang</p>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1111r1k113', 'y360-hero-join'])>
                            <a @class([$__VIEW_ID__ . '-scontent-r2k1111r1k1131', 'y360-btn']) @attr(['href' => '/dang-ky'])>Đăng ký!</a>
                            <span @class([$__VIEW_ID__ . '-scontent-r2k1111r1k1132'])>Đã có tài khoản <a @class([$__VIEW_ID__ . '-scontent-r2k1111r1k11321']) @attr(['href' => '/dang-nhap'])>Đăng nhập</a>.</span>
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r2k1111r1')

                    <section @class([$__VIEW_ID__ . '-scontent-r2k11111', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k111111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k1111111'])>Blog mỗi ngày</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k111112', 'y360-box-body'])>
                            @startMarker('reactive', 'scontent-r2k111112r1', ['stateKey' => ['dailyBlogs'], 'type' => 'if'])
                            @if(count($dailyBlogs) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r2k111112r1k11'])>Chưa có bài công khai nào trong 30 ngày qua.</p>
@endif
@endMarker('reactive', 'scontent-r2k111112r1')
                            <div @class([$__VIEW_ID__ . '-scontent-r2k1111121', 'y360-daily'])>
                                @startMarker('reactive', 'scontent-r2k1111121l1', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                                @foreach($dailyBlogs as $d)
<input @class([$__VIEW_ID__ . "-scontent-r2k1111121l11-{$d['id']}", 'y360-daily-radio', 'y360-daily-r'.($d['index'])]) @attr(['type' => 'radio', 'name' => 'y360-daily', 'id' => 'daily-'.($d['index']), 'aria-label' => 'Bài '.($d['index']).': '.($d['title'])]) @checked($d['index'] === 1)>
@endforeach
@endMarker('reactive', 'scontent-r2k1111121l1')
                                @startMarker('reactive', 'scontent-r2k1111121l2', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                                @foreach($dailyBlogs as $d)
<article @class([$__VIEW_ID__ . "-scontent-r2k1111121l21-{$d['id']}", 'y360-daily-slide', 'y360-daily-s'.($d['index'])])>
                                    <a @class([$__VIEW_ID__ . "-scontent-r2k1111121l211-{$d['id']}"]) @attr(['href' => $d['url']])><img @class([$__VIEW_ID__ . "-scontent-r2k1111121l2111-{$d['id']}"]) @attr(['src' => $d['image'], 'alt' => $d['title']])></a>
                                    <div @class([$__VIEW_ID__ . "-scontent-r2k1111121l212-{$d['id']}"])>
                                        <h2 @class([$__VIEW_ID__ . "-scontent-r2k1111121l2121-{$d['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k1111121l21211-{$d['id']}"]) @attr(['href' => $d['url']])>@startMarker('output', "scontent-r2k1111121l21211o1-{$d['id']}"){{ $d['title'] }}@endMarker('output', "scontent-r2k1111121l21211o1-{$d['id']}")</a></h2>
                                        <p @class([$__VIEW_ID__ . "-scontent-r2k1111121l2122-{$d['id']}"])>@startMarker('output', "scontent-r2k1111121l2122o1-{$d['id']}"){!! $d['excerpt_html'] !!}@endMarker('output', "scontent-r2k1111121l2122o1-{$d['id']}")</p>
                                        @startMarker('reactive', "scontent-r2k1111121l212r1-{$d['id']}", ['stateKey' => ['showWelcome'], 'type' => 'if'])
                                        @if($showWelcome)
<a @class([$__VIEW_ID__ . "-scontent-r2k1111121l212r1k11-{$d['id']}", 'y360-more']) @attr(['href' => $d['url']])>Xem thêm »</a>
@endif
@endMarker('reactive', "scontent-r2k1111121l212r1-{$d['id']}")
                                        <small @class([$__VIEW_ID__ . "-scontent-r2k1111121l2123-{$d['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k1111121l21231-{$d['id']}"]) @attr(['href' => $d['author_url']])>@startMarker('output', "scontent-r2k1111121l21231o1-{$d['id']}"){{ $d['author_name'] }}@endMarker('output', "scontent-r2k1111121l21231o1-{$d['id']}")</a> · @startMarker('output', "scontent-r2k1111121l2123o1-{$d['id']}"){{ $d['time_label'] }}@endMarker('output', "scontent-r2k1111121l2123o1-{$d['id']}")</small>
                                    </div>
                                </article>
@endforeach
@endMarker('reactive', 'scontent-r2k1111121l2')
                                <div @class([$__VIEW_ID__ . '-scontent-r2k11111211', 'y360-daily-pages'])>
                                    @startMarker('reactive', 'scontent-r2k11111211l1', ['stateKey' => ['dailyBlogs'], 'type' => 'foreach'])
                                    @foreach($dailyBlogs as $d)
<label @class([$__VIEW_ID__ . "-scontent-r2k11111211l11-{$d['id']}", 'y360-daily-l'.($d['index'])]) @attr(['for' => 'daily-'.($d['index'])])>@startMarker('output', "scontent-r2k11111211l11o1-{$d['id']}"){{ $d['index'] }}@endMarker('output', "scontent-r2k11111211l11o1-{$d['id']}")</label>
@endforeach
@endMarker('reactive', 'scontent-r2k11111211l1')
                                </div>
                            </div>
                        </div>
                    </section>

                    @startMarker('reactive', 'scontent-r2k1111r2', ['stateKey' => ['featuredBloggers'], 'type' => 'if'])
                    @if(count($featuredBloggers) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r2k1111r2k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1111r2k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k1111r2k1111'])>Blogger nổi bật</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1111r2k112', 'y360-box-body', 'y360-bloggers'])>
                            @startMarker('reactive', 'scontent-r2k1111r2k112l1', ['stateKey' => ['featuredBloggers'], 'type' => 'foreach'])
                            @foreach($featuredBloggers as $b)
<a @class([$__VIEW_ID__ . "-scontent-r2k1111r2k112l11-{$b['key']}", 'y360-blogger']) @attr(['href' => $b['url']])>
                                <img @class([$__VIEW_ID__ . "-scontent-r2k1111r2k112l111-{$b['key']}"]) @attr(['src' => $b['image'], 'alt' => '', 'loading' => 'lazy'])>
                                <span @class([$__VIEW_ID__ . "-scontent-r2k1111r2k112l112-{$b['key']}"])>
                                    <strong @class([$__VIEW_ID__ . "-scontent-r2k1111r2k112l1121-{$b['key']}"])>@startMarker('output', "scontent-r2k1111r2k112l1121o1-{$b['key']}"){{ $b['title'] }}@endMarker('output', "scontent-r2k1111r2k112l1121o1-{$b['key']}")</strong>
                                    <small @class([$__VIEW_ID__ . "-scontent-r2k1111r2k112l1122-{$b['key']}"])>@startMarker('output', "scontent-r2k1111r2k112l1122o1-{$b['key']}"){{ $b['tagline'] !== '' ? $b['tagline'] : $b['subtitle'] }}@endMarker('output', "scontent-r2k1111r2k112l1122o1-{$b['key']}")</small>
                                </span>
                            </a>
@endforeach
@endMarker('reactive', 'scontent-r2k1111r2k112l1')
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r2k1111r2')

                    <section @class([$__VIEW_ID__ . '-scontent-r2k11112', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k111121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k1111211'])>Bài mới nhất</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k111122', 'y360-box-body'])>
                            @startMarker('reactive', 'scontent-r2k111122r1', ['stateKey' => ['latestPosts'], 'type' => 'if'])
                            @if(count($latestPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r2k111122r1k11'])>Chưa có bài viết nào.</p>
@endif
@endMarker('reactive', 'scontent-r2k111122r1')
                            @startMarker('reactive', 'scontent-r2k111122l2', ['stateKey' => ['latestPosts'], 'type' => 'foreach'])
                            @foreach($latestPosts as $p)
<article @class([$__VIEW_ID__ . "-scontent-r2k111122l21-{$p['id']}", 'y360-latest'])>
                                <a @class([$__VIEW_ID__ . "-scontent-r2k111122l211-{$p['id']}"]) @attr(['href' => $p['author_url']])><img @class([$__VIEW_ID__ . "-scontent-r2k111122l2111-{$p['id']}", 'y360-avatar-sm']) @attr(['src' => $p['avatar'], 'alt' => $p['author_name']])></a>
                                <div @class([$__VIEW_ID__ . "-scontent-r2k111122l212-{$p['id']}"])>
                                    <small @class([$__VIEW_ID__ . "-scontent-r2k111122l2121-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k111122l21211-{$p['id']}"]) @attr(['href' => $p['author_url']])>@startMarker('output', "scontent-r2k111122l21211o1-{$p['id']}"){{ $p['author_name'] }}@endMarker('output', "scontent-r2k111122l21211o1-{$p['id']}")</a> · @startMarker('output', "scontent-r2k111122l2121o1-{$p['id']}"){{ $p['time_label'] }}@endMarker('output', "scontent-r2k111122l2121o1-{$p['id']}")</small>
                                    <h3 @class([$__VIEW_ID__ . "-scontent-r2k111122l2122-{$p['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k111122l21221-{$p['id']}"]) @attr(['href' => $p['url']])>@startMarker('output', "scontent-r2k111122l21221o1-{$p['id']}"){{ $p['title'] }}@endMarker('output', "scontent-r2k111122l21221o1-{$p['id']}")</a></h3>
                                    <p @class([$__VIEW_ID__ . "-scontent-r2k111122l2123-{$p['id']}"])>@startMarker('output', "scontent-r2k111122l2123o1-{$p['id']}"){!! $p['excerpt_html'] !!}@endMarker('output', "scontent-r2k111122l2123o1-{$p['id']}")</p>
                                </div>
                            </article>
@endforeach
@endMarker('reactive', 'scontent-r2k111122l2')
                            @startMarker('reactive', 'scontent-r2k111122r3', ['stateKey' => ['latestPosts', 'showWelcome'], 'type' => 'if'])
                            @if($showWelcome && count($latestPosts) > 0)
<p @class([$__VIEW_ID__ . '-scontent-r2k111122r3k11']) @attr(['style' => 'text-align:right;margin:8px 0 0;'])><a @class([$__VIEW_ID__ . '-scontent-r2k111122r3k111']) @attr(['href' => '/cong-dong'])>Xem thêm »</a></p>
@endif
@endMarker('reactive', 'scontent-r2k111122r3')
                        </div>
                    </section>
                </div>

                <aside @class([$__VIEW_ID__ . '-scontent-r2k1112'])>

                    @startMarker('reactive', 'scontent-r2k1112r1', ['stateKey' => ['authUser', 'showWelcome'], 'type' => 'if'])
                    @if(count($authUser) === 0 && !$showWelcome)
<section @class([$__VIEW_ID__ . '-scontent-r2k1112r1k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k1112r1k1111'])>Hãy cùng blog thật vui!</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r1k112', 'y360-box-body'])>
                            <ul @class([$__VIEW_ID__ . '-scontent-r2k1112r1k1121', 'y360-bullets'])>
                                <li @class([$__VIEW_ID__ . '-scontent-r2k1112r1k11211'])>Nhiều tính năng tùy chỉnh hấp dẫn</li>
                                <li @class([$__VIEW_ID__ . '-scontent-r2k1112r1k11212'])>Kết nối với nhiều bạn bè hơn</li>
                                <li @class([$__VIEW_ID__ . '-scontent-r2k1112r1k11213'])>Thêm module thú vị vào trang</li>
                            </ul>
                            <p @class([$__VIEW_ID__ . '-scontent-r2k1112r1k1122'])><a @class([$__VIEW_ID__ . '-scontent-r2k1112r1k11221', 'y360-btn']) @attr(['href' => '/dang-ky'])>Đăng ký</a> <a @class([$__VIEW_ID__ . '-scontent-r2k1112r1k11222', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/dang-nhap'])>Đăng nhập</a></p>
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r2k1112r1')

                    @startMarker('reactive', 'scontent-r2k1112r2', ['stateKey' => ['notices'], 'type' => 'if'])
                    @if(count($notices) > 0)
<section @class([$__VIEW_ID__ . '-scontent-r2k1112r2k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r2k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k1112r2k1111'])>Biên tập viên</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r2k112', 'y360-box-body', ($showWelcome ? 'y360-iconbody is-talk' : '')])>
                            @startMarker('reactive', 'scontent-r2k1112r2k112l1', ['stateKey' => ['notices'], 'type' => 'foreach'])
                            @foreach($notices as $n)
<article @class([$__VIEW_ID__ . "-scontent-r2k1112r2k112l11-{$n['id']}", 'y360-notice'])>
                                @startMarker('reactive', "scontent-r2k1112r2k112l11r1-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($n['url'] === '')
<strong @class([$__VIEW_ID__ . "-scontent-r2k1112r2k112l11r1k11-{$n['id']}"])>@startMarker('output', "scontent-r2k1112r2k112l11r1k11o1-{$n['id']}"){{ $n['title'] }}@endMarker('output', "scontent-r2k1112r2k112l11r1k11o1-{$n['id']}")</strong>
@endif
@endMarker('reactive', "scontent-r2k1112r2k112l11r1-{$n['id']}")
                                @startMarker('reactive', "scontent-r2k1112r2k112l11r2-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($n['url'] !== '')
<strong @class([$__VIEW_ID__ . "-scontent-r2k1112r2k112l11r2k11-{$n['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k1112r2k112l11r2k111-{$n['id']}"]) @attr(['href' => $n['url']])>@startMarker('output', "scontent-r2k1112r2k112l11r2k111o1-{$n['id']}"){{ $n['title'] }}@endMarker('output', "scontent-r2k1112r2k112l11r2k111o1-{$n['id']}")</a></strong>
@endif
@endMarker('reactive', "scontent-r2k1112r2k112l11r2-{$n['id']}")
                                @startMarker('reactive', "scontent-r2k1112r2k112l11r3-{$n['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($n['body'] !== '')
<p @class([$__VIEW_ID__ . "-scontent-r2k1112r2k112l11r3k11-{$n['id']}"])>@startMarker('output', "scontent-r2k1112r2k112l11r3k11o1-{$n['id']}"){{ $n['body'] }}@endMarker('output', "scontent-r2k1112r2k112l11r3k11o1-{$n['id']}")</p>
@endif
@endMarker('reactive', "scontent-r2k1112r2k112l11r3-{$n['id']}")
                                <small @class([$__VIEW_ID__ . "-scontent-r2k1112r2k112l111-{$n['id']}"])>@startMarker('output', "scontent-r2k1112r2k112l111o1-{$n['id']}"){{ $n['date'] }}@endMarker('output', "scontent-r2k1112r2k112l111o1-{$n['id']}")</small>
                            </article>
@endforeach
@endMarker('reactive', 'scontent-r2k1112r2k112l1')
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r2k1112r2')

                    @startMarker('reactive', 'scontent-r2k1112r3', ['stateKey' => ['showWelcome'], 'type' => 'if'])
                    @if($showWelcome)
<section @class([$__VIEW_ID__ . '-scontent-r2k1112r3k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r3k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k1112r3k1111'])>Đề xuất tính năng mới</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r3k112', 'y360-box-body', 'y360-iconbody', 'is-idea'])>
                            <p @class([$__VIEW_ID__ . '-scontent-r2k1112r3k1121'])>Hãy tham gia góp ý cùng cộng đồng 360plus: nêu ý kiến, đóng góp của bạn và nhận xét về các đề xuất mới nhất.</p>
                            <p @class([$__VIEW_ID__ . '-scontent-r2k1112r3k1122', 'y360-more-line'])><a @class([$__VIEW_ID__ . '-scontent-r2k1112r3k11221']) @attr(['href' => '/nhom'])>Đề xuất tính năng mới</a></p>
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r2k1112r3')

                    @startMarker('reactive', 'scontent-r2k1112r4', ['stateKey' => ['showWelcome'], 'type' => 'if'])
                    @if($showWelcome)
<section @class([$__VIEW_ID__ . '-scontent-r2k1112r4k11', 'y360-box'])>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r4k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r2k1112r4k1111'])>Chọn một diện mạo</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-r2k1112r4k112', 'y360-box-body'])>
                            <div @class([$__VIEW_ID__ . '-scontent-r2k1112r4k1121', 'y360-samples'])>
                                @startMarker('reactive', 'scontent-r2k1112r4k1121l1', ['stateKey' => ['themeSamples'], 'type' => 'foreach'])
                                @foreach($themeSamples as $t)
<a @class([$__VIEW_ID__ . "-scontent-r2k1112r4k1121l11-{$t['slug']}"]) @attr(['href' => '/kho-giao-dien'])>
                                    <img @class([$__VIEW_ID__ . "-scontent-r2k1112r4k1121l111-{$t['slug']}"]) @attr(['src' => '/static/saola/decor/bia-'.($t['slug']).'.svg', 'alt' => '', 'loading' => 'lazy'])>
                                    <span @class([$__VIEW_ID__ . "-scontent-r2k1112r4k1121l112-{$t['slug']}"])>@startMarker('output', "scontent-r2k1112r4k1121l112o1-{$t['slug']}"){{ $t['name'] }}@endMarker('output', "scontent-r2k1112r4k1121l112o1-{$t['slug']}")</span>
                                </a>
@endforeach
@endMarker('reactive', 'scontent-r2k1112r4k1121l1')
                            </div>
                            <p @class([$__VIEW_ID__ . '-scontent-r2k1112r4k1122'])><a @class([$__VIEW_ID__ . '-scontent-r2k1112r4k11221']) @attr(['href' => '/kho-giao-dien'])>Xem cả kho giao diện ›</a></p>
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-r2k1112r4')


                    @startMarker('reactive', 'scontent-r2k1112l5', ['stateKey' => ['hotTopics'], 'type' => 'foreach'])
                    @foreach($hotTopics as $topic)
<section @class([$__VIEW_ID__ . "-scontent-r2k1112l51-{$topic['slug']}", 'y360-box'])>
                        <div @class([$__VIEW_ID__ . "-scontent-r2k1112l511-{$topic['slug']}", 'y360-box-head'])><span @class([$__VIEW_ID__ . "-scontent-r2k1112l5111-{$topic['slug']}"])>Chủ đề nóng: #@startMarker('output', "scontent-r2k1112l5111o1-{$topic['slug']}"){{ $topic['name'] }}@endMarker('output', "scontent-r2k1112l5111o1-{$topic['slug']}")</span></div>
                        <div @class([$__VIEW_ID__ . "-scontent-r2k1112l512-{$topic['slug']}", 'y360-box-body'])>
                            <small @class([$__VIEW_ID__ . "-scontent-r2k1112l5121-{$topic['slug']}"])>@startMarker('output', "scontent-r2k1112l5121o1-{$topic['slug']}"){{ $topic['count'] }}@endMarker('output', "scontent-r2k1112l5121o1-{$topic['slug']}") bài trong 60 ngày qua</small>
                            <div @class([$__VIEW_ID__ . "-scontent-r2k1112l5122-{$topic['slug']}", 'y360-topic'])>
                                @foreach($topic['posts'] as $tp)
<a @class([$__VIEW_ID__ . "-scontent-r2k1112l5122l11-{$topic['slug']}-{$tp['id']}"]) @attr(['href' => $tp['url'], 'title' => $tp['title']])>
                                    <img @class([$__VIEW_ID__ . "-scontent-r2k1112l5122l111-{$topic['slug']}-{$tp['id']}"]) @attr(['src' => $tp['avatar'], 'alt' => '', 'loading' => 'lazy'])>
                                    <span @class([$__VIEW_ID__ . "-scontent-r2k1112l5122l112-{$topic['slug']}-{$tp['id']}"])>@startMarker('output', "scontent-r2k1112l5122l112o1-{$topic['slug']}-{$tp['id']}"){{ $tp['author_name'] }}@endMarker('output', "scontent-r2k1112l5122l112o1-{$topic['slug']}-{$tp['id']}")</span>
                                </a>
@endforeach
                            </div>
                        </div>
                    </section>
@endforeach
@endMarker('reactive', 'scontent-r2k1112l5')
                </aside>
            </div>

        </div>
@endif
@endMarker('reactive', 'scontent-r2')

        <!-- Khối liên kết cuối trang chủ, cho cả khách lẫn thành viên. -->
        @startMarker('reactive', 'scontent-r3', ['stateKey' => ['showDashboard', 'showWelcome'], 'type' => 'if'])
        @if($showWelcome || $showDashboard)
<nav @class([$__VIEW_ID__ . '-scontent-r3k11', 'y360-linkhub']) @attr(['aria-label' => 'Khám phá'])>
            <div @class([$__VIEW_ID__ . '-scontent-r3k111'])>
                <strong @class([$__VIEW_ID__ . '-scontent-r3k1111'])>Cùng trên 360plus</strong>
                <ul @class([$__VIEW_ID__ . '-scontent-r3k1112'])>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11121'])><a @class([$__VIEW_ID__ . '-scontent-r3k111211']) @attr(['href' => '/'])>Trang chủ 360plus</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11122'])><a @class([$__VIEW_ID__ . '-scontent-r3k111221']) @attr(['href' => count($authUser) > 0 ? '/' . $authUser['username'] : '/dang-nhap'])>Blog của tôi</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11123'])><a @class([$__VIEW_ID__ . '-scontent-r3k111231']) @attr(['href' => '/viet-bai'])>Viết blog</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11124'])><a @class([$__VIEW_ID__ . '-scontent-r3k111241']) @attr(['href' => '/cong-dong'])>Mạng lưới blog</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11125'])><a @class([$__VIEW_ID__ . '-scontent-r3k111251']) @attr(['href' => '/ban-be'])>Kết nối</a></li>
                </ul>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-r3k112'])>
                <strong @class([$__VIEW_ID__ . '-scontent-r3k1121'])>Khám phá</strong>
                <ul @class([$__VIEW_ID__ . '-scontent-r3k1122'])>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11221'])><a @class([$__VIEW_ID__ . '-scontent-r3k112211']) @attr(['href' => '/nhom'])>Nhóm sở thích</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11222'])><a @class([$__VIEW_ID__ . '-scontent-r3k112221']) @attr(['href' => '/danh-gia'])>Đánh giá</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k11223'])><a @class([$__VIEW_ID__ . '-scontent-r3k112231']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a></li>
                </ul>
                <a @class([$__VIEW_ID__ . '-scontent-r3k1123', 'y360-linkhub-all']) @attr(['href' => '/cong-dong'])>Tất cả blog trên 360plus</a>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-r3k113'])>
                <strong @class([$__VIEW_ID__ . '-scontent-r3k1131'])>Dịch vụ nổi bật</strong>
                @startMarker('reactive', 'scontent-r3k113r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                @if(count($authUser) > 0)
<ul @class([$__VIEW_ID__ . '-scontent-r3k113r1k11'])>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k113r1k111'])><a @class([$__VIEW_ID__ . '-scontent-r3k113r1k1111']) @attr(['href' => '/cai-dat'])>Cài đặt trang</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k113r1k112'])><a @class([$__VIEW_ID__ . '-scontent-r3k113r1k1121']) @attr(['href' => '/tin-nhan'])>Tin nhắn</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k113r1k113'])><a @class([$__VIEW_ID__ . '-scontent-r3k113r1k1131']) @attr(['href' => '/cai-dat#doi-mat-khau'])>Đổi mật khẩu</a></li>
                </ul>
                @else
<ul @class([$__VIEW_ID__ . '-scontent-r3k113r1k21'])>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k113r1k211'])><a @class([$__VIEW_ID__ . '-scontent-r3k113r1k2111']) @attr(['href' => '/dang-ky'])>Đăng ký</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k113r1k212'])><a @class([$__VIEW_ID__ . '-scontent-r3k113r1k2121']) @attr(['href' => '/dang-nhap'])>Đăng nhập</a></li>
                    <li @class([$__VIEW_ID__ . '-scontent-r3k113r1k213'])><a @class([$__VIEW_ID__ . '-scontent-r3k113r1k2131']) @attr(['href' => '/quen-mat-khau'])>Quên mật khẩu</a></li>
                </ul>
@endif
@endMarker('reactive', 'scontent-r3k113r1')
            </div>
        </nav>
@endif
@endMarker('reactive', 'scontent-r3')
    @endblock
