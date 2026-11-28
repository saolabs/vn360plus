@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $pageContext =  'profile', $blog =  [], $owner =  [], $blogSettings =  [], $audioConfig =  [], $friends =  [], $lists =  [], $favoriteBlogs =  [], $isOwner =  false)
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', $owner['display_name'] . ' — Hồ sơ Yahoo 360')
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-blog-canvas', 'y360-font-'.($blogSettings['blog_font']), 'y360-pattern-'.($blogSettings['blog_bg_pattern'])]) @attr(['id' => 'blog-canvas', 'data-blog-id' => $blog['id'], 'data-blog-slug' => $blog['slug'], 'data-blog-title' => $blogSettings['blog_title'], 'data-page-context' => $pageContext, 'data-theme-css-url' => $blog['css_url'], 'data-audio-config' => json_encode($audioConfig)])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-blog-banner']) @attr(['id' => 'yblogtitle'])>
                <div @class([$__VIEW_ID__ . '-scontent-111', 'y360-blog-banner-bar', 'mbd'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111'])>
                        <h1 @class([$__VIEW_ID__ . '-scontent-11111', 'y360-blog-banner-title'])>@startMarker('output', 'scontent-11111o1'){{ $owner['display_name'] }}@endMarker('output', 'scontent-11111o1') — {{ trans('y360.portal.nav_profile') }}</h1>
                        @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['tagline'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-blog-banner-desc'])>@startMarker('output', 'scontent-1111r1k11o1'){{ $owner['tagline'] }}@endMarker('output', 'scontent-1111r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1111r1')
                    </div>
                </div>
                <nav @class([$__VIEW_ID__ . '-scontent-112', 'y360-blog-subnav']) @attr(['aria-label' => 'Điều hướng trong Blog'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1121']) @attr(['href' => $blog['home_url']])>{{ trans('y360.portal.nav_home') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1122']) @attr(['href' => $blog['entries_url']])>{{ trans('y360.portal.nav_entries') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1123']) @attr(['href' => $blog['guestbook_url']])>{{ trans('y360.portal.nav_guestbook') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1124', 'is-active']) @attr(['href' => $blog['profile_url']])>{{ trans('y360.portal.nav_profile') }}</a>
                </nav>
            </div>

            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-form-grid-2'])>
                <section @class([$__VIEW_ID__ . '-scontent-121', 'y360-box', 'ycntmod'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1211', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-12111'])>{{ trans('y360.profile.about_me') }}</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1212', 'y360-box-body', 'mbd', 'bd'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12121']) @attr(['style' => 'display:flex;gap:12px;align-items:center;margin-bottom:12px;'])>
                            <img @class([$__VIEW_ID__ . '-scontent-121211', 'y360-avatar']) @attr(['src' => $owner['avatar_url'], 'alt' => $owner['display_name'], 'width' => '88', 'height' => '88'])>
                            <div @class([$__VIEW_ID__ . '-scontent-121212'])>
                                <h2 @class([$__VIEW_ID__ . '-scontent-1212121']) @attr(['style' => 'margin:0 0 4px;'])>@startMarker('output', 'scontent-1212121o1'){{ $owner['display_name'] }}@endMarker('output', 'scontent-1212121o1')</h2>
                                <div @class([$__VIEW_ID__ . '-scontent-1212122']) @attr(['style' => 'color:var(--y360-muted);'])>@@startMarker('output', 'scontent-1212122o1'){{ $owner['username'] }}@endMarker('output', 'scontent-1212122o1')</div>
                            </div>
                        </div>
                        @startMarker('reactive', 'scontent-1212r1', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['about'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1212r1k11']) @attr(['style' => 'white-space:pre-line;'])>@startMarker('output', 'scontent-1212r1k11o1'){{ $owner['about'] }}@endMarker('output', 'scontent-1212r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1212r1')
                        @startMarker('reactive', 'scontent-1212r2', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['location'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1212r2k11'])><strong @class([$__VIEW_ID__ . '-scontent-1212r2k111'])>{{ trans('y360.profile.location') }}:</strong> @startMarker('output', 'scontent-1212r2k11o1'){{ $owner['location'] }}@endMarker('output', 'scontent-1212r2k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1212r2')
                        @startMarker('reactive', 'scontent-1212r3', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['birthday'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1212r3k11'])><strong @class([$__VIEW_ID__ . '-scontent-1212r3k111'])>{{ trans('y360.profile.birthday') }}:</strong> @startMarker('output', 'scontent-1212r3k11o1'){{ $owner['birthday'] }}@endMarker('output', 'scontent-1212r3k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1212r3')
                        @startMarker('reactive', 'scontent-1212r4', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['gender'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1212r4k11'])><strong @class([$__VIEW_ID__ . '-scontent-1212r4k111'])>{{ trans('y360.profile.gender') }}:</strong> @startMarker('output', 'scontent-1212r4k11o1'){{ $owner['gender'] }}@endMarker('output', 'scontent-1212r4k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1212r4')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-scontent-122', 'y360-box', 'ycntmod'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1221', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-12211'])>@startMarker('output', 'scontent-12211o1'){{ trans('y360.profile.lists') }}@endMarker('output', 'scontent-12211o1') &amp; Blog Yêu Thích</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1222', 'y360-box-body', 'mbd', 'bd'])>
                        @startMarker('reactive', 'scontent-1222l1', ['stateKey' => ['lists'], 'type' => 'foreach'])
                        @foreach($lists as $list)
<div @class([$__VIEW_ID__ . "-scontent-1222l11-{$list['type']}"]) @attr(['style' => 'margin-bottom:12px;'])>
                            <strong @class([$__VIEW_ID__ . "-scontent-1222l111-{$list['type']}"])>@startMarker('output', "scontent-1222l111o1-{$list['type']}"){{ $list['title'] }}@endMarker('output', "scontent-1222l111o1-{$list['type']}")</strong>
                            <ul @class([$__VIEW_ID__ . "-scontent-1222l112-{$list['type']}"]) @attr(['style' => 'margin:4px 0 0 18px;padding:0;'])>
                                @foreach($list['items'] as $item)
<li @class([$__VIEW_ID__ . "-scontent-1222l112l11-{$list['type']}-{$loop->index}"])>@startMarker('output', "scontent-1222l112l11o1-{$list['type']}-{$loop->index}"){{ $item }}@endMarker('output', "scontent-1222l112l11o1-{$list['type']}-{$loop->index}")</li>
@endforeach
                            </ul>
                        </div>
@endforeach
@endMarker('reactive', 'scontent-1222l1')
                        <hr @class([$__VIEW_ID__ . '-scontent-12221']) @attr(['style' => 'border:none;border-top:1px dashed var(--y360-border);margin:12px 0;'])>
                        <strong @class([$__VIEW_ID__ . '-scontent-12222'])>Blog Yêu Thích (@startMarker('output', 'scontent-12222o1'){{ count($favoriteBlogs) }}@endMarker('output', 'scontent-12222o1'))</strong>
                        @startMarker('reactive', 'scontent-1222r2', ['stateKey' => ['favoriteBlogs'], 'type' => 'if'])
                        @if(count($favoriteBlogs) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1222r2k11']) @attr(['style' => 'color:var(--y360-muted);'])>Chưa có Blog yêu thích.</p>
@endif
@endMarker('reactive', 'scontent-1222r2')
                        @startMarker('reactive', 'scontent-1222r3', ['stateKey' => ['favoriteBlogs'], 'type' => 'if'])
                        @if(count($favoriteBlogs) > 0)
<ul @class([$__VIEW_ID__ . '-scontent-1222r3k11', 'list', 'y360-module-list'])>
                            @startMarker('reactive', 'scontent-1222r3k11l1', ['stateKey' => ['favoriteBlogs'], 'type' => 'foreach'])
                            @foreach($favoriteBlogs as $fb)
<li @class([$__VIEW_ID__ . "-scontent-1222r3k11l11-{$fb['id']}"])>
                                <a @class([$__VIEW_ID__ . "-scontent-1222r3k11l111-{$fb['id']}"]) @attr(['href' => $fb['url']])>★ @startMarker('output', "scontent-1222r3k11l111o1-{$fb['id']}"){{ $fb['title'] }}@endMarker('output', "scontent-1222r3k11l111o1-{$fb['id']}") (@startMarker('output', "scontent-1222r3k11l111o2-{$fb['id']}"){{ $fb['owner_name'] }}@endMarker('output', "scontent-1222r3k11l111o2-{$fb['id']}"))</a>
                            </li>
@endforeach
@endMarker('reactive', 'scontent-1222r3k11l1')
                        </ul>
@endif
@endMarker('reactive', 'scontent-1222r3')
                    </div>
                </section>
            </div>
        </div>
    @endblock
