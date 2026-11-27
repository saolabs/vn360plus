@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $friends =  [], $incoming =  [], $outgoing =  [])
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.friends.title'))
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-grid'])>
            <aside @class([$__VIEW_ID__ . '-scontent-11'])>
                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11111'])>@startMarker('output', 'scontent-11111o1'){{ trans('y360.friends.incoming') }}@endMarker('output', 'scontent-11111o1') (@startMarker('output', 'scontent-11111o2'){{ count($incoming) }}@endMarker('output', 'scontent-11111o2'))</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1112r1', ['stateKey' => ['incoming'], 'type' => 'if'])
                        @if(count($incoming) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1112r1k11'])>{{ trans('y360.home.no_pending') }}</p>
@endif
@endMarker('reactive', 'scontent-1112r1')
                        @startMarker('reactive', 'scontent-1112l2', ['stateKey' => ['incoming'], 'type' => 'foreach'])
                        @foreach($incoming as $req)
<div @class([$__VIEW_ID__ . "-scontent-1112l21-{$req['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;'])>
                            <div @class([$__VIEW_ID__ . "-scontent-1112l211-{$req['id']}"]) @attr(['style' => 'display:flex;align-items:center;gap:8px;'])>
                                <img @class([$__VIEW_ID__ . "-scontent-1112l2111-{$req['id']}", 'y360-avatar-sm']) @attr(['src' => $req['avatar_url'], 'alt' => ''])>
                                <a @class([$__VIEW_ID__ . "-scontent-1112l2112-{$req['id']}"]) @attr(['href' => $req['profile_url']])>@startMarker('output', "scontent-1112l2112o1-{$req['id']}"){{ $req['display_name'] }}@endMarker('output', "scontent-1112l2112o1-{$req['id']}")</a>
                            </div>
                            <div @class([$__VIEW_ID__ . "-scontent-1112l212-{$req['id']}"]) @attr(['style' => 'display:flex;gap:6px;'])>
                                <form @class([$__VIEW_ID__ . "-scontent-1112l2121-{$req['id']}"]) @attr(['method' => 'post', 'action' => '/ban-be/'.($req['id']).'/chap-nhan'])>
                                    <input @class([$__VIEW_ID__ . "-scontent-1112l21211-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                    <button @class([$__VIEW_ID__ . "-scontent-1112l21212-{$req['id']}", 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', "scontent-1112l21212o1-{$req['id']}"){{ trans('y360.friends.accept') }}@endMarker('output', "scontent-1112l21212o1-{$req['id']}")</button>
                                </form>
                                <form @class([$__VIEW_ID__ . "-scontent-1112l2122-{$req['id']}"]) @attr(['method' => 'post', 'action' => '/ban-be/'.($req['id'])])>
                                    <input @class([$__VIEW_ID__ . "-scontent-1112l21221-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                    <input @class([$__VIEW_ID__ . "-scontent-1112l21222-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                    <button @class([$__VIEW_ID__ . "-scontent-1112l21223-{$req['id']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>@startMarker('output', "scontent-1112l21223o1-{$req['id']}"){{ trans('y360.friends.decline') }}@endMarker('output', "scontent-1112l21223o1-{$req['id']}")</button>
                                </form>
                            </div>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-1112l2')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-112', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11211'])>@startMarker('output', 'scontent-11211o1'){{ trans('y360.friends.outgoing') }}@endMarker('output', 'scontent-11211o1') (@startMarker('output', 'scontent-11211o2'){{ count($outgoing) }}@endMarker('output', 'scontent-11211o2'))</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1122', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1122r1', ['stateKey' => ['outgoing'], 'type' => 'if'])
                        @if(count($outgoing) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1122r1k11'])>{{ trans('y360.home.no_pending') }}</p>
@endif
@endMarker('reactive', 'scontent-1122r1')
                        @startMarker('reactive', 'scontent-1122l2', ['stateKey' => ['outgoing'], 'type' => 'foreach'])
                        @foreach($outgoing as $req)
<div @class([$__VIEW_ID__ . "-scontent-1122l21-{$req['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;'])>
                            <a @class([$__VIEW_ID__ . "-scontent-1122l211-{$req['id']}"]) @attr(['href' => $req['profile_url']])>@startMarker('output', "scontent-1122l211o1-{$req['id']}"){{ $req['display_name'] }}@endMarker('output', "scontent-1122l211o1-{$req['id']}")</a>
                            <form @class([$__VIEW_ID__ . "-scontent-1122l212-{$req['id']}"]) @attr(['method' => 'post', 'action' => '/ban-be/'.($req['id'])])>
                                <input @class([$__VIEW_ID__ . "-scontent-1122l2121-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-1122l2122-{$req['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . "-scontent-1122l2123-{$req['id']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>@startMarker('output', "scontent-1122l2123o1-{$req['id']}"){{ trans('y360.friends.cancel') }}@endMarker('output', "scontent-1122l2123o1-{$req['id']}")</button>
                            </form>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-1122l2')
                    </div>
                </section>
            </aside>

            <div @class([$__VIEW_ID__ . '-scontent-12'])>
                <section @class([$__VIEW_ID__ . '-scontent-121', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-12111'])>@startMarker('output', 'scontent-12111o1'){{ trans('y360.friends.my_friends') }}@endMarker('output', 'scontent-12111o1') (@startMarker('output', 'scontent-12111o2'){{ count($friends) }}@endMarker('output', 'scontent-12111o2'))</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1212', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-1212r1', ['stateKey' => ['friends'], 'type' => 'if'])
                        @if(count($friends) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1212r1k11'])>{{ trans('y360.profile.no_friends') }}</p>
@endif
@endMarker('reactive', 'scontent-1212r1')
                        @startMarker('reactive', 'scontent-1212l2', ['stateKey' => ['friends'], 'type' => 'foreach'])
                        @foreach($friends as $friend)
<div @class([$__VIEW_ID__ . "-scontent-1212l21-{$friend['id']}", 'y360-post-card']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:12px;'])>
                            <div @class([$__VIEW_ID__ . "-scontent-1212l211-{$friend['id']}"]) @attr(['style' => 'display:flex;align-items:center;gap:10px;'])>
                                <img @class([$__VIEW_ID__ . "-scontent-1212l2111-{$friend['id']}", 'y360-avatar-sm']) @attr(['src' => $friend['avatar_url'], 'alt' => ''])>
                                <div @class([$__VIEW_ID__ . "-scontent-1212l2112-{$friend['id']}"])>
                                    <div @class([$__VIEW_ID__ . "-scontent-1212l21121-{$friend['id']}"])><a @class([$__VIEW_ID__ . "-scontent-1212l211211-{$friend['id']}"]) @attr(['href' => $friend['profile_url']])><strong @class([$__VIEW_ID__ . "-scontent-1212l2112111-{$friend['id']}"])>@startMarker('output', "scontent-1212l2112111o1-{$friend['id']}"){{ $friend['display_name'] }}@endMarker('output', "scontent-1212l2112111o1-{$friend['id']}")</strong></a> (@@startMarker('output', "scontent-1212l21121o1-{$friend['id']}"){{ $friend['username'] }}@endMarker('output', "scontent-1212l21121o1-{$friend['id']}"))</div>
                                    <div @class([$__VIEW_ID__ . "-scontent-1212l21122-{$friend['id']}"]) @attr(['style' => 'font-size:12px;'])><a @class([$__VIEW_ID__ . "-scontent-1212l211221-{$friend['id']}"]) @attr(['href' => '/u/'.($friend['username']).'/blog'])>Xem Blog</a></div>
                                </div>
                            </div>
                            <form @class([$__VIEW_ID__ . "-scontent-1212l212-{$friend['id']}"]) @attr(['method' => 'post', 'action' => '/ban-be/'.($friend['friendship_id'])])>
                                <input @class([$__VIEW_ID__ . "-scontent-1212l2121-{$friend['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-1212l2122-{$friend['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . "-scontent-1212l2123-{$friend['id']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>@startMarker('output', "scontent-1212l2123o1-{$friend['id']}"){{ trans('y360.friends.unfriend') }}@endMarker('output', "scontent-1212l2123o1-{$friend['id']}")</button>
                            </form>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-1212l2')
                    </div>
                </section>
            </div>
        </div>
    @endblock
