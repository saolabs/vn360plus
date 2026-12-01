@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $pageContext =  'blog', $blog =  [], $audioConfig =  [], $author =  [], $blogSettings =  [], $isOwner =  false, $latestBlast =  [], $authorTags =  [], $folders =  [], $recentVisitors =  [], $posts =  [], $activeTag =  '', $activeFolder =  '', $activeMonth =  '', $activeQuery =  '', $currentPage =  1, $lastPage =  1, $prevUrl =  '', $nextUrl =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', $blogSettings['blog_title'] . ' — ' . $__site['general']['website_name'])
    @section('meta:description', $blogSettings['blog_description'] !== '' ? $blogSettings['blog_description'] : $__site['seo']['meta_description'])
    @section('meta:og:image', $blogSettings['header_image_url'] !== '' ? $blogSettings['header_image_url'] : $__site['seo']['og_image_url'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-blog-canvas', 'y360-font-'.($blogSettings['blog_font']), 'y360-pattern-'.($blogSettings['blog_bg_pattern']), 'y360-preset-'.($blog['layout_preset']), 'y360-layout-'.($blogSettings['blog_layout'])]) @attr(['id' => 'blog-canvas', 'data-blog-id' => $blog['id'], 'data-blog-slug' => $blog['slug'], 'data-blog-title' => $blogSettings['blog_title'], 'data-page-context' => $pageContext, 'data-theme-css-url' => $blog['css_url'], 'data-audio-config' => json_encode($audioConfig)])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-blog-banner']) @attr(['id' => 'yblogtitle'])>
                @startMarker('reactive', 'scontent-11r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                @if($blogSettings['header_image_url'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-11r1k11', 'y360-profile-cover']) @attr(['style' => 'background-image:url(\''.($blogSettings['header_image_url']).'\')'])></div>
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
<a @class([$__VIEW_ID__ . '-scontent-1112r1k11', 'y360-btn']) @attr(['href' => '/viet-bai'])>✍️ {{ trans('y360.nav.write') }}</a>
@endif
@endMarker('reactive', 'scontent-1112r1')
                        @startMarker('reactive', 'scontent-1112r2', ['stateKey' => ['isOwner'], 'type' => 'if'])
                        @if($isOwner)
<a @class([$__VIEW_ID__ . '-scontent-1112r2k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat-blog'])>🎨 Blog Studio</a>
@endif
@endMarker('reactive', 'scontent-1112r2')
                    </div>
                </div>
                <nav @class([$__VIEW_ID__ . '-scontent-112', 'y360-blog-subnav']) @attr(['aria-label' => 'Điều hướng trong Blog'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1121']) @attr(['href' => $blog['home_url']])>{{ trans('y360.portal.nav_home') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1122', 'is-active']) @attr(['href' => $blog['entries_url']])>{{ trans('y360.portal.nav_entries') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1123']) @attr(['href' => ($blog['home_url']).'/album'])>Album ảnh</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1124']) @attr(['href' => $blog['guestbook_url']])>{{ trans('y360.portal.nav_guestbook') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1125']) @attr(['href' => $blog['profile_url']])>{{ trans('y360.portal.nav_profile') }}</a>
                </nav>
            </div>

            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-layout', 'y360-layout-'.($blogSettings['blog_layout'])])>
                <aside @class([$__VIEW_ID__ . '-scontent-121', 'y360-col-primary'])>
                    <section @class([$__VIEW_ID__ . '-scontent-1211', 'y360-box', 'ycntmod'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12111', 'y360-box-head', 'rctop'])>
                            <span @class([$__VIEW_ID__ . '-scontent-121111'])>@startMarker('output', 'scontent-121111o1'){{ $author['display_name'] }}@endMarker('output', 'scontent-121111o1')</span>
                            <a @class([$__VIEW_ID__ . '-scontent-121112']) @attr(['href' => $blog['rss_url']])>{{ trans('y360.profile.rss_feed') }}</a>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12112', 'y360-box-body', 'mbd', 'bd']) @attr(['style' => 'display:flex;gap:10px;align-items:center;'])>
                            <img @class([$__VIEW_ID__ . '-scontent-121121', 'y360-avatar-sm']) @attr(['src' => $author['avatar_url'], 'alt' => ''])>
                            <div @class([$__VIEW_ID__ . '-scontent-121122'])>
                                <div @class([$__VIEW_ID__ . '-scontent-1211221'])><a @class([$__VIEW_ID__ . '-scontent-12112211']) @attr(['href' => $blog['home_url']])><strong @class([$__VIEW_ID__ . '-scontent-121122111'])>@startMarker('output', 'scontent-121122111o1'){{ $author['display_name'] }}@endMarker('output', 'scontent-121122111o1')</strong></a></div>
                                <div @class([$__VIEW_ID__ . '-scontent-1211222']) @attr(['style' => 'color:var(--y360-muted);'])>@startMarker('output', 'scontent-1211222o1'){{ '@' . $author['username'] }}@endMarker('output', 'scontent-1211222o1')</div>
                            </div>
                        </div>
                    </section>

                    @startMarker('reactive', 'scontent-121r1', ['stateKey' => ['folders'], 'type' => 'if'])
                    @if(count($folders) > 0)
<section @class([$__VIEW_ID__ . '-scontent-121r1k11', 'y360-box', 'ycntmod']) @attr(['id' => 'folder'])>
                        <div @class([$__VIEW_ID__ . '-scontent-121r1k111', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-121r1k1111'])>{{ trans('y360.portal.folder_label') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-121r1k112', 'y360-box-body', 'mbd', 'bd'])>
                            <ul @class([$__VIEW_ID__ . '-scontent-121r1k1121', 'list', 'y360-module-list'])>
                                @startMarker('reactive', 'scontent-121r1k1121l1', ['stateKey' => ['folders'], 'type' => 'foreach'])
                                @foreach($folders as $f)
<li @class([$__VIEW_ID__ . "-scontent-121r1k1121l11-{$f['id']}"])>
                                    <a @class([$__VIEW_ID__ . "-scontent-121r1k1121l111-{$f['id']}"]) @attr(['href' => $f['url']])>📁 @startMarker('output', "scontent-121r1k1121l111o1-{$f['id']}"){{ $f['name'] }}@endMarker('output', "scontent-121r1k1121l111o1-{$f['id']}")</a>
                                    <span @class([$__VIEW_ID__ . "-scontent-121r1k1121l112-{$f['id']}", 'y360-badge'])>@startMarker('output', "scontent-121r1k1121l112o1-{$f['id']}"){{ $f['count'] }}@endMarker('output', "scontent-121r1k1121l112o1-{$f['id']}")</span>
                                </li>
@endforeach
@endMarker('reactive', 'scontent-121r1k1121l1')
                            </ul>
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-121r1')

                    @startMarker('reactive', 'scontent-121r2', ['stateKey' => ['authorTags', 'blogSettings'], 'type' => 'if'])
                    @if($blogSettings['show_tags'] && count($authorTags) > 0)
<section @class([$__VIEW_ID__ . '-scontent-121r2k11', 'y360-box', 'ycntmod'])>
                        <div @class([$__VIEW_ID__ . '-scontent-121r2k111', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-121r2k1111'])>Thẻ bài viết</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-121r2k112', 'y360-box-body', 'mbd', 'bd']) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;'])>
                            @startMarker('reactive', 'scontent-121r2k112l1', ['stateKey' => ['authorTags'], 'type' => 'foreach'])
                            @foreach($authorTags as $tag)
<a @class([$__VIEW_ID__ . "-scontent-121r2k112l11-{$tag['slug']}", 'y360-badge']) @attr(['href' => ($blog['entries_url']).'?tag='.($tag['slug'])])>#@startMarker('output', "scontent-121r2k112l11o1-{$tag['slug']}"){{ $tag['name'] }}@endMarker('output', "scontent-121r2k112l11o1-{$tag['slug']}")</a>
@endforeach
@endMarker('reactive', 'scontent-121r2k112l1')
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-121r2')
                </aside>

                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-col-main'])>
                    @startMarker('reactive', 'scontent-122r1', ['stateKey' => ['blogSettings', 'latestBlast'], 'type' => 'if'])
                    @if($blogSettings['show_blast'] && count($latestBlast) > 0)
<div @class([$__VIEW_ID__ . '-scontent-122r1k11', 'y360-blast-banner'])>
                        <span @class([$__VIEW_ID__ . '-scontent-122r1k111', 'y360-blast-icon'])>@startMarker('output', 'scontent-122r1k111o1'){{ $latestBlast['symbol'] }}@endMarker('output', 'scontent-122r1k111o1')</span>
                        <div @class([$__VIEW_ID__ . '-scontent-122r1k112'])>
                            <span @class([$__VIEW_ID__ . '-scontent-122r1k1121', 'y360-badge'])>@startMarker('output', 'scontent-122r1k1121o1'){{ $latestBlast['mood_symbol'] }}@endMarker('output', 'scontent-122r1k1121o1') @startMarker('output', 'scontent-122r1k1121o2'){{ $latestBlast['mood_label'] }}@endMarker('output', 'scontent-122r1k1121o2')</span>
                            <span @class([$__VIEW_ID__ . '-scontent-122r1k1122'])>@startMarker('output', 'scontent-122r1k1122o1'){!! $latestBlast['content_html'] !!}@endMarker('output', 'scontent-122r1k1122o1')</span>
                        </div>
                    </div>
@endif
@endMarker('reactive', 'scontent-122r1')

                    <section @class([$__VIEW_ID__ . '-scontent-1221', 'y360-box', 'ycntmod'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12211', 'y360-box-head', 'rctop'])>
                            <span @class([$__VIEW_ID__ . '-scontent-122111'])>Danh sách bài viết</span>
                            <span @class([$__VIEW_ID__ . '-scontent-122112'])>@startMarker('output', 'scontent-122112o1'){{ $blogSettings['posts_per_page'] }}@endMarker('output', 'scontent-122112o1') bài/trang</span>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12212', 'y360-box-body', 'mbd', 'bd'])>
                            @startMarker('reactive', 'scontent-12212r1', ['stateKey' => ['activeFolder', 'activeMonth', 'activeQuery', 'activeTag'], 'type' => 'if'])
                            @if($activeTag !== '' || $activeFolder !== '' || $activeMonth !== '' || $activeQuery !== '')
<div @class([$__VIEW_ID__ . '-scontent-12212r1k11', 'y360-alert', 'y360-alert-ok']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;'])>
                                <span @class([$__VIEW_ID__ . '-scontent-12212r1k111'])>
                                    Đang lọc:
                                    @startMarker('reactive', 'scontent-12212r1k111r1', ['stateKey' => ['activeTag'], 'type' => 'if'])
                                    @if($activeTag !== '')
<strong @class([$__VIEW_ID__ . '-scontent-12212r1k111r1k11'])>#@startMarker('output', 'scontent-12212r1k111r1k11o1'){{ $activeTag }}@endMarker('output', 'scontent-12212r1k111r1k11o1') </strong>
@endif
@endMarker('reactive', 'scontent-12212r1k111r1')
                                    @startMarker('reactive', 'scontent-12212r1k111r2', ['stateKey' => ['activeFolder'], 'type' => 'if'])
                                    @if($activeFolder !== '')
<strong @class([$__VIEW_ID__ . '-scontent-12212r1k111r2k11'])>📁 @startMarker('output', 'scontent-12212r1k111r2k11o1'){{ $activeFolder }}@endMarker('output', 'scontent-12212r1k111r2k11o1') </strong>
@endif
@endMarker('reactive', 'scontent-12212r1k111r2')
                                    @startMarker('reactive', 'scontent-12212r1k111r3', ['stateKey' => ['activeMonth'], 'type' => 'if'])
                                    @if($activeMonth !== '')
<strong @class([$__VIEW_ID__ . '-scontent-12212r1k111r3k11'])>📅 @startMarker('output', 'scontent-12212r1k111r3k11o1'){{ $activeMonth }}@endMarker('output', 'scontent-12212r1k111r3k11o1') </strong>
@endif
@endMarker('reactive', 'scontent-12212r1k111r3')
                                    @startMarker('reactive', 'scontent-12212r1k111r4', ['stateKey' => ['activeQuery'], 'type' => 'if'])
                                    @if($activeQuery !== '')
<strong @class([$__VIEW_ID__ . '-scontent-12212r1k111r4k11'])>"@startMarker('output', 'scontent-12212r1k111r4k11o1'){{ $activeQuery }}@endMarker('output', 'scontent-12212r1k111r4k11o1')"</strong>
@endif
@endMarker('reactive', 'scontent-12212r1k111r4')
                                </span>
                                <a @class([$__VIEW_ID__ . '-scontent-12212r1k112']) @attr(['href' => $blog['entries_url']])>@startMarker('output', 'scontent-12212r1k112o1'){{ trans('y360.blog.clear_filter') }}@endMarker('output', 'scontent-12212r1k112o1')</a>
                            </div>
@endif
@endMarker('reactive', 'scontent-12212r1')

                            @startMarker('reactive', 'scontent-12212r2', ['stateKey' => ['posts'], 'type' => 'if'])
                            @if(count($posts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-12212r2k11'])>{{ trans('y360.profile.no_posts') }}</p>
@endif
@endMarker('reactive', 'scontent-12212r2')

                            @startMarker('reactive', 'scontent-12212l3', ['stateKey' => ['posts'], 'type' => 'foreach'])
                            @foreach($posts as $post)
<article @class([$__VIEW_ID__ . "-scontent-12212l31-{$post['id']}", 'y360-post-card', ($post['is_highlighted'] ? 'is-highlighted' : '')])>
                                <h2 @class([$__VIEW_ID__ . "-scontent-12212l311-{$post['id']}"]) @attr(['style' => 'margin:0 0 4px;font-size:17px;'])>
                                    @startMarker('reactive', "scontent-12212l311r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($post['is_highlighted'])
<span @class([$__VIEW_ID__ . "-scontent-12212l311r1k11-{$post['id']}", 'y360-highlight-star']) @attr(['title' => trans('y360.portal.highlighted_badge')])>★</span>
@endif
@endMarker('reactive', "scontent-12212l311r1-{$post['id']}")
                                    <a @class([$__VIEW_ID__ . "-scontent-12212l3111-{$post['id']}"]) @attr(['href' => $post['url']])>@startMarker('output', "scontent-12212l3111o1-{$post['id']}"){{ $post['title'] }}@endMarker('output', "scontent-12212l3111o1-{$post['id']}")</a>
                                </h2>
                                <div @class([$__VIEW_ID__ . "-scontent-12212l312-{$post['id']}", 'y360-post-meta'])>
                                    <span @class([$__VIEW_ID__ . "-scontent-12212l3121-{$post['id']}"])>@startMarker('output', "scontent-12212l3121o1-{$post['id']}"){{ $post['published_label'] }}@endMarker('output', "scontent-12212l3121o1-{$post['id']}")</span>
                                    <span @class([$__VIEW_ID__ . "-scontent-12212l3122-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-12212l3122o1-{$post['id']}"){{ $post['visibility_label'] }}@endMarker('output', "scontent-12212l3122o1-{$post['id']}")</span>
                                    @startMarker('reactive', "scontent-12212l312r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($post['folder_name'] !== '')
<span @class([$__VIEW_ID__ . "-scontent-12212l312r1k11-{$post['id']}", 'y360-badge'])>📁 @startMarker('output', "scontent-12212l312r1k11o1-{$post['id']}"){{ $post['folder_name'] }}@endMarker('output', "scontent-12212l312r1k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "scontent-12212l312r1-{$post['id']}")
                                    @startMarker('reactive', "scontent-12212l312r2-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . "-scontent-12212l312r2k11-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-12212l312r2k11o1-{$post['id']}"){{ $post['mood'] }}@endMarker('output', "scontent-12212l312r2k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "scontent-12212l312r2-{$post['id']}")
                                    <span @class([$__VIEW_ID__ . "-scontent-12212l3123-{$post['id']}"])>@startMarker('output', "scontent-12212l3123o1-{$post['id']}"){{ $post['view_count'] }}@endMarker('output', "scontent-12212l3123o1-{$post['id']}") @startMarker('output', "scontent-12212l3123o2-{$post['id']}"){{ trans('y360.blog.views') }}@endMarker('output', "scontent-12212l3123o2-{$post['id']}")</span>
                                </div>
                                <p @class([$__VIEW_ID__ . "-scontent-12212l313-{$post['id']}"]) @attr(['style' => 'margin:0 0 8px;'])>@startMarker('output', "scontent-12212l313o1-{$post['id']}"){!! $post['excerpt_html'] !!}@endMarker('output', "scontent-12212l313o1-{$post['id']}")</p>
                                @startMarker('reactive', "scontent-12212l31r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if(count($post['tags']) > 0)
<div @class([$__VIEW_ID__ . "-scontent-12212l31r1k11-{$post['id']}"]) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;'])>
                                    @foreach($post['tags'] as $tag)
<a @class([$__VIEW_ID__ . "-scontent-12212l31r1k11l11-{$post['id']}-{$tag['slug']}", 'y360-badge']) @attr(['href' => ($blog['entries_url']).'?tag='.($tag['slug'])])>#@startMarker('output', "scontent-12212l31r1k11l11o1-{$post['id']}-{$tag['slug']}"){{ $tag['name'] }}@endMarker('output', "scontent-12212l31r1k11l11o1-{$post['id']}-{$tag['slug']}")</a>
@endforeach
                                </div>
@endif
@endMarker('reactive', "scontent-12212l31r1-{$post['id']}")
                            </article>
@endforeach
@endMarker('reactive', 'scontent-12212l3')

                            @startMarker('reactive', 'scontent-12212r4', ['stateKey' => ['lastPage'], 'type' => 'if'])
                            @if($lastPage > 1)
<div @class([$__VIEW_ID__ . '-scontent-12212r4k11']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;margin-top:16px;'])>
                                @startMarker('reactive', 'scontent-12212r4k11r1', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                                @if($prevUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-12212r4k11r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $prevUrl])>‹ Trang trước</a>
@endif
@endMarker('reactive', 'scontent-12212r4k11r1')
                                @startMarker('reactive', 'scontent-12212r4k11r2', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                                @if($prevUrl === '')
<span @class([$__VIEW_ID__ . '-scontent-12212r4k11r2k11'])></span>
@endif
@endMarker('reactive', 'scontent-12212r4k11r2')
                                <span @class([$__VIEW_ID__ . '-scontent-12212r4k111'])>Trang @startMarker('output', 'scontent-12212r4k111o1'){{ $currentPage }}@endMarker('output', 'scontent-12212r4k111o1') / @startMarker('output', 'scontent-12212r4k111o2'){{ $lastPage }}@endMarker('output', 'scontent-12212r4k111o2')</span>
                                @startMarker('reactive', 'scontent-12212r4k11r3', ['stateKey' => ['nextUrl'], 'type' => 'if'])
                                @if($nextUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-12212r4k11r3k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $nextUrl])>Trang sau ›</a>
@endif
@endMarker('reactive', 'scontent-12212r4k11r3')
                                @startMarker('reactive', 'scontent-12212r4k11r4', ['stateKey' => ['nextUrl'], 'type' => 'if'])
                                @if($nextUrl === '')
<span @class([$__VIEW_ID__ . '-scontent-12212r4k11r4k11'])></span>
@endif
@endMarker('reactive', 'scontent-12212r4k11r4')
                            </div>
@endif
@endMarker('reactive', 'scontent-12212r4')
                        </div>
                    </section>
                </div>

                <aside @class([$__VIEW_ID__ . '-scontent-123', 'y360-col-secondary'])>
                    @startMarker('reactive', 'scontent-123r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                    @if($blogSettings['show_custom_box'] && $blogSettings['custom_box_content'] !== '')
<section @class([$__VIEW_ID__ . '-scontent-123r1k11', 'y360-box', 'ycntmod'])>
                        <div @class([$__VIEW_ID__ . '-scontent-123r1k111', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-123r1k1111'])>@startMarker('output', 'scontent-123r1k1111o1'){{ $blogSettings['custom_box_title'] }}@endMarker('output', 'scontent-123r1k1111o1')</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-123r1k112', 'y360-box-body', 'mbd', 'bd']) @attr(['style' => 'white-space:pre-line;'])>@startMarker('output', 'scontent-123r1k112o1'){{ $blogSettings['custom_box_content'] }}@endMarker('output', 'scontent-123r1k112o1')</div>
                    </section>
@endif
@endMarker('reactive', 'scontent-123r1')

                    @startMarker('reactive', 'scontent-123r2', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                    @if($blogSettings['show_visitors'])
<section @class([$__VIEW_ID__ . '-scontent-123r2k11', 'y360-box', 'ycntmod'])>
                        <div @class([$__VIEW_ID__ . '-scontent-123r2k111', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-123r2k1111'])>{{ trans('y360.profile.visitors') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-scontent-123r2k112', 'y360-box-body', 'mbd', 'bd'])>
                            @startMarker('reactive', 'scontent-123r2k112r1', ['stateKey' => ['recentVisitors'], 'type' => 'if'])
                            @if(count($recentVisitors) === 0)
<p @class([$__VIEW_ID__ . '-scontent-123r2k112r1k11'])>{{ trans('y360.profile.no_visitors') }}</p>
@endif
@endMarker('reactive', 'scontent-123r2k112r1')
                            @startMarker('reactive', 'scontent-123r2k112l2', ['stateKey' => ['recentVisitors'], 'type' => 'foreach'])
                            @foreach($recentVisitors as $visitor)
<div @class([$__VIEW_ID__ . "-scontent-123r2k112l21-{$visitor['id']}"]) @attr(['style' => 'display:flex;align-items:center;gap:8px;margin-bottom:8px;'])>
                                <img @class([$__VIEW_ID__ . "-scontent-123r2k112l211-{$visitor['id']}", 'y360-avatar-sm']) @attr(['src' => $visitor['avatar_url'], 'alt' => ''])>
                                <a @class([$__VIEW_ID__ . "-scontent-123r2k112l212-{$visitor['id']}"]) @attr(['href' => $visitor['profile_url']])>@startMarker('output', "scontent-123r2k112l212o1-{$visitor['id']}"){{ $visitor['display_name'] }}@endMarker('output', "scontent-123r2k112l212o1-{$visitor['id']}")</a>
                            </div>
@endforeach
@endMarker('reactive', 'scontent-123r2k112l2')
                        </div>
                    </section>
@endif
@endMarker('reactive', 'scontent-123r2')
                </aside>
            </div>
        </div>
    @endblock
