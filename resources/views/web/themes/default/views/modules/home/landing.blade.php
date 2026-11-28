@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $publicPosts =  [], $latestBlast =  [], $emoticons =  [], $blastMoods =  [], $feedItems =  [], $prevUrl =  '', $nextUrl =  '', $pendingRequests =  [])
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', count($authUser) > 0 ? trans('y360.home.dashboard_title') : trans('y360.home.title'))
    @section('meta:description', trans('y360.home.description'))
    @block('content')
        @startMarker('reactive', 'scontent-r1', ['stateKey' => ['authUser'], 'type' => 'if'])
        @if(count($authUser) > 0)
<div @class([$__VIEW_ID__ . '-scontent-r1k11', 'y360-grid'])>
            <aside @class([$__VIEW_ID__ . '-scontent-r1k111'])>
                <section @class([$__VIEW_ID__ . '-scontent-r1k1111', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k111111'])>@startMarker('output', 'scontent-r1k111111o1'){{ $authUser['display_name'] }}@endMarker('output', 'scontent-r1k111111o1')</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11112', 'y360-box-body']) @attr(['style' => 'display:flex;gap:12px;align-items:center;'])>
                        <img @class([$__VIEW_ID__ . '-scontent-r1k111121', 'y360-avatar-sm']) @attr(['src' => $authUser['avatar_url'], 'alt' => ''])>
                        <div @class([$__VIEW_ID__ . '-scontent-r1k111122'])>
                            <div @class([$__VIEW_ID__ . '-scontent-r1k1111221'])><strong @class([$__VIEW_ID__ . '-scontent-r1k11112211'])>@@startMarker('output', 'scontent-r1k11112211o1'){{ $authUser['username'] }}@endMarker('output', 'scontent-r1k11112211o1')</strong></div>
                            <div @class([$__VIEW_ID__ . '-scontent-r1k1111222'])><a @class([$__VIEW_ID__ . '-scontent-r1k11112221']) @attr(['href' => '/u/'.($authUser['username'])])>{{ trans('y360.nav.my_360') }}</a> · <a @class([$__VIEW_ID__ . '-scontent-r1k11112222']) @attr(['href' => '/viet-bai'])>{{ trans('y360.nav.write') }}</a></div>
                        </div>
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
                            <a @class([$__VIEW_ID__ . "-scontent-r1k11122l211-{$req['id']}"]) @attr(['href' => '/u/'.($req['username'])])>@startMarker('output', "scontent-r1k11122l211o1-{$req['id']}"){{ $req['display_name'] }}@endMarker('output', "scontent-r1k11122l211o1-{$req['id']}")</a>
                            <form @class([$__VIEW_ID__ . "-scontent-r1k11122l212-{$req['id']}"]) @attr(['method' => 'post', 'action' => '/ban-be/'.($req['id']).'/chap-nhan'])>
                                <input @class([$__VIEW_ID__ . "-scontent-r1k11122l2121-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <button @class([$__VIEW_ID__ . "-scontent-r1k11122l2122-{$req['id']}", 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', "scontent-r1k11122l2122o1-{$req['id']}"){{ trans('y360.friends.accept') }}@endMarker('output', "scontent-r1k11122l2122o1-{$req['id']}")</button>
                            </form>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-r1k11122l2')
                    </div>
                </section>
            </aside>

            <div @class([$__VIEW_ID__ . '-scontent-r1k112'])>
                <section @class([$__VIEW_ID__ . '-scontent-r1k1121', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k112111'])>{{ trans('y360.blast.heading') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11212', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-r1k11212r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                        @if(count($latestBlast) > 0)
<div @class([$__VIEW_ID__ . '-scontent-r1k11212r1k11', 'y360-blast-banner'])>
                            <span @class([$__VIEW_ID__ . '-scontent-r1k11212r1k111', 'y360-blast-icon'])>@startMarker('output', 'scontent-r1k11212r1k111o1'){{ $latestBlast['symbol'] }}@endMarker('output', 'scontent-r1k11212r1k111o1')</span>
                            <div @class([$__VIEW_ID__ . '-scontent-r1k11212r1k112'])>
                                <span @class([$__VIEW_ID__ . '-scontent-r1k11212r1k1121'])>@startMarker('output', 'scontent-r1k11212r1k1121o1'){{ $latestBlast['content'] }}@endMarker('output', 'scontent-r1k11212r1k1121o1')</span>
                                @startMarker('reactive', 'scontent-r1k11212r1k112r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                                @if($latestBlast['link'] !== '')
<span @class([$__VIEW_ID__ . '-scontent-r1k11212r1k112r1k11'])> · <a @class([$__VIEW_ID__ . '-scontent-r1k11212r1k112r1k111']) @attr(['href' => $latestBlast['link'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>@startMarker('output', 'scontent-r1k11212r1k112r1k111o1'){{ $latestBlast['link'] }}@endMarker('output', 'scontent-r1k11212r1k112r1k111o1')</a></span>
@endif
@endMarker('reactive', 'scontent-r1k11212r1k112r1')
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
                                <select @class([$__VIEW_ID__ . '-scontent-r1k11212132', 'y360-select']) @attr(['name' => 'icon', 'style' => 'width:auto;'])>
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
                                <span @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k112-{$item['key']}"])><span @class([$__VIEW_ID__ . "-scontent-r1k11222l21r1k1121-{$item['key']}", 'y360-badge'])>@startMarker('output', "scontent-r1k11222l21r1k1121o1-{$item['key']}"){{ $item['mood_symbol'] }}@endMarker('output', "scontent-r1k11222l21r1k1121o1-{$item['key']}") @startMarker('output', "scontent-r1k11222l21r1k1121o2-{$item['key']}"){{ $item['mood_label'] }}@endMarker('output', "scontent-r1k11222l21r1k1121o2-{$item['key']}")</span> @startMarker('output', "scontent-r1k11222l21r1k112o1-{$item['key']}"){{ $item['content'] }}@endMarker('output', "scontent-r1k11222l21r1k112o1-{$item['key']}")</span>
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
            </div>
        </div>
@endif
@endMarker('reactive', 'scontent-r1')

        @startMarker('reactive', 'scontent-r2', ['stateKey' => ['authUser'], 'type' => 'if'])
        @if(count($authUser) === 0)
<div @class([$__VIEW_ID__ . '-scontent-r2k11'])>
            <section @class([$__VIEW_ID__ . '-scontent-r2k111', 'y360-box'])>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1111', 'y360-box-head'])>
                    <span @class([$__VIEW_ID__ . '-scontent-r2k11111'])>Yahoo! 360° — Nhật ký trực tuyến &amp; Kết nối bạn bè</span>
                </div>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1112', 'y360-box-body'])>
                    <h1 @class([$__VIEW_ID__ . '-scontent-r2k11121'])>{{ trans('y360.home.hero_title') }}</h1>
                    <p @class([$__VIEW_ID__ . '-scontent-r2k11122'])>{{ trans('y360.home.hero_subtitle') }}</p>
                    <div @class([$__VIEW_ID__ . '-scontent-r2k11123']) @attr(['style' => 'display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;'])>
                        <a @class([$__VIEW_ID__ . '-scontent-r2k111231', 'y360-btn']) @attr(['href' => '/dang-ky'])>{{ trans('y360.home.cta_register') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-r2k111232', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.home.cta_login') }}</a>
                    </div>
                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-scontent-r2k112', 'y360-box'])>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1121', 'y360-box-head'])>
                    <span @class([$__VIEW_ID__ . '-scontent-r2k11211'])>{{ trans('y360.home.latest_public_posts') }}</span>
                </div>
                <div @class([$__VIEW_ID__ . '-scontent-r2k1122', 'y360-box-body'])>
                    @startMarker('reactive', 'scontent-r2k1122r1', ['stateKey' => ['publicPosts'], 'type' => 'if'])
                    @if(count($publicPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r2k1122r1k11'])>{{ trans('y360.home.no_posts') }}</p>
@endif
@endMarker('reactive', 'scontent-r2k1122r1')
                    @startMarker('reactive', 'scontent-r2k1122l2', ['stateKey' => ['publicPosts'], 'type' => 'foreach'])
                    @foreach($publicPosts as $post)
<article @class([$__VIEW_ID__ . "-scontent-r2k1122l21-{$post['id']}", 'y360-post-card'])>
                        <h3 @class([$__VIEW_ID__ . "-scontent-r2k1122l211-{$post['id']}"])><a @class([$__VIEW_ID__ . "-scontent-r2k1122l2111-{$post['id']}"]) @attr(['href' => $post['url']])>@startMarker('output', "scontent-r2k1122l2111o1-{$post['id']}"){{ $post['title'] }}@endMarker('output', "scontent-r2k1122l2111o1-{$post['id']}")</a></h3>
                        <div @class([$__VIEW_ID__ . "-scontent-r2k1122l212-{$post['id']}", 'y360-post-meta'])>
                            <span @class([$__VIEW_ID__ . "-scontent-r2k1122l2121-{$post['id']}"])>Bởi <a @class([$__VIEW_ID__ . "-scontent-r2k1122l21211-{$post['id']}"]) @attr(['href' => $post['author_url']])>@startMarker('output', "scontent-r2k1122l21211o1-{$post['id']}"){{ $post['author_name'] }}@endMarker('output', "scontent-r2k1122l21211o1-{$post['id']}")</a></span>
                            <span @class([$__VIEW_ID__ . "-scontent-r2k1122l2122-{$post['id']}"])>@startMarker('output', "scontent-r2k1122l2122o1-{$post['id']}"){{ $post['published_label'] }}@endMarker('output', "scontent-r2k1122l2122o1-{$post['id']}")</span>
                            @startMarker('reactive', "scontent-r2k1122l212r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . "-scontent-r2k1122l212r1k11-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-r2k1122l212r1k11o1-{$post['id']}"){{ $post['mood'] }}@endMarker('output', "scontent-r2k1122l212r1k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "scontent-r2k1122l212r1-{$post['id']}")
                        </div>
                        <p @class([$__VIEW_ID__ . "-scontent-r2k1122l213-{$post['id']}"])>@startMarker('output', "scontent-r2k1122l213o1-{$post['id']}"){{ $post['excerpt'] }}@endMarker('output', "scontent-r2k1122l213o1-{$post['id']}")</p>
                    </article>
@endforeach
@endMarker('reactive', 'scontent-r2k1122l2')
                </div>
            </section>
        </div>
@endif
@endMarker('reactive', 'scontent-r2')
    @endblock
