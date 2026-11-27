@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $latestBlast =  [], $emoticons =  [], $feedItems =  [], $prevUrl =  '', $nextUrl =  '', $pendingRequests =  [])
@extends($__layout__ . "y360")
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.home.dashboard_title'))
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-grid'])>
            <aside @class([$__VIEW_ID__ . '-scontent-11'])>
                @startMarker('reactive', 'scontent-11r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                @if(count($authUser) > 0)
<section @class([$__VIEW_ID__ . '-scontent-11r1k11', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-11r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11r1k1111'])>@startMarker('output', 'scontent-11r1k1111o1'){{ $authUser['display_name'] }}@endMarker('output', 'scontent-11r1k1111o1')</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-11r1k112', 'y360-box-body']) @attr(['style' => 'display:flex;gap:12px;align-items:center;'])>
                        <img @class([$__VIEW_ID__ . '-scontent-11r1k1121', 'y360-avatar-sm']) @attr(['src' => $authUser['avatar_url'], 'alt' => ''])>
                        <div @class([$__VIEW_ID__ . '-scontent-11r1k1122'])>
                            <div @class([$__VIEW_ID__ . '-scontent-11r1k11221'])><strong @class([$__VIEW_ID__ . '-scontent-11r1k112211'])>@@startMarker('output', 'scontent-11r1k112211o1'){{ $authUser['username'] }}@endMarker('output', 'scontent-11r1k112211o1')</strong></div>
                            <div @class([$__VIEW_ID__ . '-scontent-11r1k11222'])><a @class([$__VIEW_ID__ . '-scontent-11r1k112221']) @attr(['href' => '/u/'.($authUser['username'])])>{{ trans('y360.nav.my_360') }}</a> · <a @class([$__VIEW_ID__ . '-scontent-11r1k112222']) @attr(['href' => '/viet-bai'])>{{ trans('y360.nav.write') }}</a></div>
                        </div>
                    </div>
                </section>
@endif
@endMarker('reactive', 'scontent-11r1')

                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11111'])>{{ trans('y360.home.pending_requests') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1112r1', ['stateKey' => ['pendingRequests'], 'type' => 'if'])
                        @if(count($pendingRequests) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1112r1k11'])>{{ trans('y360.home.no_pending') }}</p>
@endif
@endMarker('reactive', 'scontent-1112r1')
                        @startMarker('reactive', 'scontent-1112l2', ['stateKey' => ['pendingRequests'], 'type' => 'foreach'])
                        @foreach($pendingRequests as $req)
<div @class([$__VIEW_ID__ . "-scontent-1112l21-{$req['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;'])>
                            <a @class([$__VIEW_ID__ . "-scontent-1112l211-{$req['id']}"]) @attr(['href' => '/u/'.($req['username'])])>@startMarker('output', "scontent-1112l211o1-{$req['id']}"){{ $req['display_name'] }}@endMarker('output', "scontent-1112l211o1-{$req['id']}")</a>
                            <form @class([$__VIEW_ID__ . "-scontent-1112l212-{$req['id']}"]) @attr(['method' => 'post', 'action' => '/ban-be/'.($req['id']).'/chap-nhan'])>
                                <input @class([$__VIEW_ID__ . "-scontent-1112l2121-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <button @class([$__VIEW_ID__ . "-scontent-1112l2122-{$req['id']}", 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', "scontent-1112l2122o1-{$req['id']}"){{ trans('y360.friends.accept') }}@endMarker('output', "scontent-1112l2122o1-{$req['id']}")</button>
                            </form>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-1112l2')
                    </div>
                </section>
            </aside>

            <div @class([$__VIEW_ID__ . '-scontent-12'])>
                <section @class([$__VIEW_ID__ . '-scontent-121', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-12111'])>{{ trans('y360.blast.heading') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1212', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1212r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                        @if(count($latestBlast) > 0)
<div @class([$__VIEW_ID__ . '-scontent-1212r1k11', 'y360-blast-banner'])>
                            <span @class([$__VIEW_ID__ . '-scontent-1212r1k111', 'y360-blast-icon'])>@startMarker('output', 'scontent-1212r1k111o1'){{ $latestBlast['symbol'] }}@endMarker('output', 'scontent-1212r1k111o1')</span>
                            <div @class([$__VIEW_ID__ . '-scontent-1212r1k112'])>
                                <span @class([$__VIEW_ID__ . '-scontent-1212r1k1121'])>@startMarker('output', 'scontent-1212r1k1121o1'){{ $latestBlast['content'] }}@endMarker('output', 'scontent-1212r1k1121o1')</span>
                                @startMarker('reactive', 'scontent-1212r1k112r1', ['stateKey' => ['latestBlast'], 'type' => 'if'])
                                @if($latestBlast['link'] !== '')
<span @class([$__VIEW_ID__ . '-scontent-1212r1k112r1k11'])> · <a @class([$__VIEW_ID__ . '-scontent-1212r1k112r1k111']) @attr(['href' => $latestBlast['link'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>@startMarker('output', 'scontent-1212r1k112r1k111o1'){{ $latestBlast['link'] }}@endMarker('output', 'scontent-1212r1k112r1k111o1')</a></span>
@endif
@endMarker('reactive', 'scontent-1212r1k112r1')
                            </div>
                        </div>
@endif
@endMarker('reactive', 'scontent-1212r1')
                        <form @class([$__VIEW_ID__ . '-scontent-12121']) @attr(['method' => 'post', 'action' => '/blast'])>
                            <input @class([$__VIEW_ID__ . '-scontent-121211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-121212', 'y360-field'])>
                                <input @class([$__VIEW_ID__ . '-scontent-1212121', 'y360-input']) @attr(['name' => 'content', 'maxlength' => '150', 'required' => true, 'placeholder' => trans('y360.blast.placeholder')])>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121213']) @attr(['style' => 'display:flex;gap:8px;flex-wrap:wrap;align-items:center;'])>
                                <select @class([$__VIEW_ID__ . '-scontent-1212131', 'y360-select']) @attr(['name' => 'icon', 'style' => 'width:auto;'])>
                                    @startMarker('reactive', 'scontent-1212131l1', ['stateKey' => ['emoticons'], 'type' => 'foreach'])
                                    @foreach($emoticons as $emo)
<option @class([$__VIEW_ID__ . "-scontent-1212131l11-{$emo['key']}"]) @attr(['value' => $emo['key']])>@startMarker('output', "scontent-1212131l11o1-{$emo['key']}"){{ $emo['symbol'] }}@endMarker('output', "scontent-1212131l11o1-{$emo['key']}") @startMarker('output', "scontent-1212131l11o2-{$emo['key']}"){{ $emo['label'] }}@endMarker('output', "scontent-1212131l11o2-{$emo['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-1212131l1')
                                </select>
                                <input @class([$__VIEW_ID__ . '-scontent-1212132', 'y360-input']) @attr(['name' => 'link', 'type' => 'url', 'style' => 'flex:1;min-width:180px;', 'placeholder' => trans('y360.blast.link_placeholder')])>
                                <button @class([$__VIEW_ID__ . '-scontent-1212133', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.blast.submit') }}</button>
                            </div>
                        </form>
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-122', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1221', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-12211'])>{{ trans('y360.home.feed_heading') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1222', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1222r1', ['stateKey' => ['feedItems'], 'type' => 'if'])
                        @if(count($feedItems) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1222r1k11'])>{{ trans('y360.home.feed_empty') }}</p>
@endif
@endMarker('reactive', 'scontent-1222r1')
                        @startMarker('reactive', 'scontent-1222l2', ['stateKey' => ['feedItems'], 'type' => 'foreach'])
                        @foreach($feedItems as $item)
<article @class([$__VIEW_ID__ . "-scontent-1222l21-{$item['key']}", 'y360-post-card'])>
                            <div @class([$__VIEW_ID__ . "-scontent-1222l211-{$item['key']}", 'y360-post-meta'])>
                                <strong @class([$__VIEW_ID__ . "-scontent-1222l2111-{$item['key']}"])><a @class([$__VIEW_ID__ . "-scontent-1222l21111-{$item['key']}"]) @attr(['href' => $item['author_url']])>@startMarker('output', "scontent-1222l21111o1-{$item['key']}"){{ $item['author_name'] }}@endMarker('output', "scontent-1222l21111o1-{$item['key']}")</a></strong>
                                <span @class([$__VIEW_ID__ . "-scontent-1222l2112-{$item['key']}", 'y360-badge'])>@startMarker('output', "scontent-1222l2112o1-{$item['key']}"){{ $item['type_label'] }}@endMarker('output', "scontent-1222l2112o1-{$item['key']}")</span>
                                <span @class([$__VIEW_ID__ . "-scontent-1222l2113-{$item['key']}"])>@startMarker('output', "scontent-1222l2113o1-{$item['key']}"){{ $item['time_label'] }}@endMarker('output', "scontent-1222l2113o1-{$item['key']}")</span>
                            </div>
                            @startMarker('reactive', "scontent-1222l21r1-{$item['key']}", ['stateKey' => [], 'type' => 'if'])
                            @if($item['type'] === 'blast')
<div @class([$__VIEW_ID__ . "-scontent-1222l21r1k11-{$item['key']}", 'y360-blast-banner']) @attr(['style' => 'margin:6px 0 0;'])>
                                <span @class([$__VIEW_ID__ . "-scontent-1222l21r1k111-{$item['key']}", 'y360-blast-icon'])>@startMarker('output', "scontent-1222l21r1k111o1-{$item['key']}"){{ $item['symbol'] }}@endMarker('output', "scontent-1222l21r1k111o1-{$item['key']}")</span>
                                <span @class([$__VIEW_ID__ . "-scontent-1222l21r1k112-{$item['key']}"])>@startMarker('output', "scontent-1222l21r1k112o1-{$item['key']}"){{ $item['content'] }}@endMarker('output', "scontent-1222l21r1k112o1-{$item['key']}")</span>
                            </div>
@endif
@endMarker('reactive', "scontent-1222l21r1-{$item['key']}")
                            @startMarker('reactive', "scontent-1222l21r2-{$item['key']}", ['stateKey' => [], 'type' => 'if'])
                            @if($item['type'] === 'post')
<div @class([$__VIEW_ID__ . "-scontent-1222l21r2k11-{$item['key']}"])>
                                <h3 @class([$__VIEW_ID__ . "-scontent-1222l21r2k111-{$item['key']}"])><a @class([$__VIEW_ID__ . "-scontent-1222l21r2k1111-{$item['key']}"]) @attr(['href' => $item['url']])>@startMarker('output', "scontent-1222l21r2k1111o1-{$item['key']}"){{ $item['title'] }}@endMarker('output', "scontent-1222l21r2k1111o1-{$item['key']}")</a></h3>
                                <p @class([$__VIEW_ID__ . "-scontent-1222l21r2k112-{$item['key']}"])>@startMarker('output', "scontent-1222l21r2k112o1-{$item['key']}"){{ $item['excerpt'] }}@endMarker('output', "scontent-1222l21r2k112o1-{$item['key']}")</p>
                            </div>
@endif
@endMarker('reactive', "scontent-1222l21r2-{$item['key']}")
                        </article>
@endforeach
@endMarker('reactive', 'scontent-1222l2')

                        @startMarker('reactive', 'scontent-1222r3', ['stateKey' => ['nextUrl', 'prevUrl'], 'type' => 'if'])
                        @if($prevUrl !== '' || $nextUrl !== '')
<div @class([$__VIEW_ID__ . '-scontent-1222r3k11']) @attr(['style' => 'display:flex;justify-content:space-between;margin-top:14px;'])>
                            @startMarker('reactive', 'scontent-1222r3k11r1', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                            @if($prevUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-1222r3k11r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $prevUrl])>‹ Mới hơn</a>
@endif
@endMarker('reactive', 'scontent-1222r3k11r1')
                            @startMarker('reactive', 'scontent-1222r3k11r2', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                            @if($prevUrl === '')
<span @class([$__VIEW_ID__ . '-scontent-1222r3k11r2k11'])></span>
@endif
@endMarker('reactive', 'scontent-1222r3k11r2')
                            @startMarker('reactive', 'scontent-1222r3k11r3', ['stateKey' => ['nextUrl'], 'type' => 'if'])
                            @if($nextUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-1222r3k11r3k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $nextUrl])>Cũ hơn ›</a>
@endif
@endMarker('reactive', 'scontent-1222r3k11r3')
                        </div>
@endif
@endMarker('reactive', 'scontent-1222r3')
                    </div>
                </section>
            </div>
        </div>
    @endblock
