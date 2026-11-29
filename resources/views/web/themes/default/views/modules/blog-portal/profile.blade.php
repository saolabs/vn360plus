@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $pageContext =  'profile', $blog =  [], $owner =  [], $blogSettings =  [], $audioConfig =  [], $friends =  [], $lists =  [], $favoriteBlogs =  [], $isOwner =  false, $testimonials =  [], $canWriteTestimonial =  false, $reviews =  [], $reviewsUrl =  '', $formErrors =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', $owner['display_name'] . ' — Hồ sơ — ' . $__site['general']['website_name'])
    @section('meta:description', $blogSettings['blog_description'] !== '' ? $blogSettings['blog_description'] : $__site['seo']['meta_description'])
    @section('meta:og:image', $blogSettings['header_image_url'] !== '' ? $blogSettings['header_image_url'] : $__site['seo']['og_image_url'])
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
                    <a @class([$__VIEW_ID__ . '-scontent-1123']) @attr(['href' => ($blog['home_url']).'/album'])>Album ảnh</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1124']) @attr(['href' => $blog['guestbook_url']])>{{ trans('y360.portal.nav_guestbook') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1125', 'is-active']) @attr(['href' => $blog['profile_url']])>{{ trans('y360.portal.nav_profile') }}</a>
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
                                <div @class([$__VIEW_ID__ . '-scontent-1212122']) @attr(['style' => 'color:var(--y360-muted);'])>@startMarker('output', 'scontent-1212122o1'){{ '@' . $owner['username'] }}@endMarker('output', 'scontent-1212122o1')</div>
                            </div>
                        </div>
                        @startMarker('reactive', 'scontent-1212r1', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if(($owner['video_id'] ?? '') !== '')
<span @class([$__VIEW_ID__ . '-scontent-1212r1k11', 'y360-video'])><iframe @class([$__VIEW_ID__ . '-scontent-1212r1k111']) @attr(['src' => 'https://www.youtube-nocookie.com/embed/'.($owner['video_id']), 'title' => 'Video giới thiệu', 'allow' => 'encrypted-media; picture-in-picture; fullscreen', 'allowfullscreen' => true, 'referrerpolicy' => 'strict-origin-when-cross-origin'])></iframe></span>
@endif
@endMarker('reactive', 'scontent-1212r1')
                        @startMarker('reactive', 'scontent-1212r2', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['about'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1212r2k11']) @attr(['style' => 'white-space:pre-line;'])>@startMarker('output', 'scontent-1212r2k11o1'){{ $owner['about'] }}@endMarker('output', 'scontent-1212r2k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1212r2')
                        @startMarker('reactive', 'scontent-1212r3', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['location'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1212r3k11'])><strong @class([$__VIEW_ID__ . '-scontent-1212r3k111'])>{{ trans('y360.profile.location') }}:</strong> @startMarker('output', 'scontent-1212r3k11o1'){{ $owner['location'] }}@endMarker('output', 'scontent-1212r3k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1212r3')
                        @startMarker('reactive', 'scontent-1212r4', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['birthday'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1212r4k11'])><strong @class([$__VIEW_ID__ . '-scontent-1212r4k111'])>{{ trans('y360.profile.birthday') }}:</strong> @startMarker('output', 'scontent-1212r4k11o1'){{ $owner['birthday'] }}@endMarker('output', 'scontent-1212r4k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1212r4')
                        @startMarker('reactive', 'scontent-1212r5', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if($owner['gender'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-1212r5k11'])><strong @class([$__VIEW_ID__ . '-scontent-1212r5k111'])>{{ trans('y360.profile.gender') }}:</strong> @startMarker('output', 'scontent-1212r5k11o1'){{ $owner['gender'] }}@endMarker('output', 'scontent-1212r5k11o1')</div>
@endif
@endMarker('reactive', 'scontent-1212r5')
                        @startMarker('reactive', 'scontent-1212r6', ['stateKey' => ['owner'], 'type' => 'if'])
                        @if(count($owner['interests'] ?? []) > 0)
<div @class([$__VIEW_ID__ . '-scontent-1212r6k11', 'y360-interests'])>
                            <strong @class([$__VIEW_ID__ . '-scontent-1212r6k111'])>Sở thích:</strong>
                            @startMarker('reactive', 'scontent-1212r6k11l1', ['stateKey' => ['owner'], 'type' => 'foreach'])
                            @foreach($owner['interests'] as $interest)
<span @class([$__VIEW_ID__ . "-scontent-1212r6k11l11-{$loop->index}", 'y360-badge'])>@startMarker('output', "scontent-1212r6k11l11o1-{$loop->index}"){{ $interest }}@endMarker('output', "scontent-1212r6k11l11o1-{$loop->index}")</span>
@endforeach
@endMarker('reactive', 'scontent-1212r6k11l1')
                        </div>
@endif
@endMarker('reactive', 'scontent-1212r6')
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

            <section @class([$__VIEW_ID__ . '-scontent-13', 'y360-box', 'ycntmod'])>
                <div @class([$__VIEW_ID__ . '-scontent-131', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-1311'])>Lời giới thiệu từ bạn bè (@startMarker('output', 'scontent-1311o1'){{ count($testimonials) }}@endMarker('output', 'scontent-1311o1'))</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-132', 'y360-box-body', 'mbd', 'bd'])>
                    @startMarker('reactive', 'scontent-132r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                    @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-132r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                        @startMarker('reactive', 'scontent-132r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                        @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-132r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-132r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-132r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-132r1k11l1')
                    </div>
@endif
@endMarker('reactive', 'scontent-132r1')
                    @startMarker('reactive', 'scontent-132r2', ['stateKey' => ['testimonials'], 'type' => 'if'])
                    @if(count($testimonials) === 0)
<p @class([$__VIEW_ID__ . '-scontent-132r2k11']) @attr(['style' => 'color:var(--y360-muted);'])>Chưa có lời giới thiệu nào.</p>
@endif
@endMarker('reactive', 'scontent-132r2')
                    @startMarker('reactive', 'scontent-132l3', ['stateKey' => ['testimonials'], 'type' => 'foreach'])
                    @foreach($testimonials as $t)
<div @class([$__VIEW_ID__ . "-scontent-132l31-{$t['id']}", 'y360-activity'])>
                        <a @class([$__VIEW_ID__ . "-scontent-132l311-{$t['id']}"]) @attr(['href' => $t['url']])><img @class([$__VIEW_ID__ . "-scontent-132l3111-{$t['id']}"]) @attr(['src' => $t['avatar'], 'alt' => $t['name']])></a>
                        <span @class([$__VIEW_ID__ . "-scontent-132l312-{$t['id']}"]) @attr(['style' => 'flex:1;'])><strong @class([$__VIEW_ID__ . "-scontent-132l3121-{$t['id']}"])><a @class([$__VIEW_ID__ . "-scontent-132l31211-{$t['id']}"]) @attr(['href' => $t['url']])>@startMarker('output', "scontent-132l31211o1-{$t['id']}"){{ $t['name'] }}@endMarker('output', "scontent-132l31211o1-{$t['id']}")</a></strong>
@startMarker('reactive', "scontent-132l312r1-{$t['id']}", ['stateKey' => [], 'type' => 'if'])
@if($t['pending'])
<span @class([$__VIEW_ID__ . "-scontent-132l312r1k11-{$t['id']}", 'y360-badge'])>Chờ duyệt</span>
@endif
@endMarker('reactive', "scontent-132l312r1-{$t['id']}")
 <span @class([$__VIEW_ID__ . "-scontent-132l3122-{$t['id']}"])>@startMarker('output', "scontent-132l3122o1-{$t['id']}"){!! $t['content_html'] !!}@endMarker('output', "scontent-132l3122o1-{$t['id']}")</span></span>
                        @startMarker('reactive', "scontent-132l31r1-{$t['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($t['can_approve'])
<form @class([$__VIEW_ID__ . "-scontent-132l31r1k11-{$t['id']}", 'platform-protected-island']) @attr(['method' => 'post', 'action' => '/loi-gioi-thieu/'.($t['id'])])>
                            <input @class([$__VIEW_ID__ . "-scontent-132l31r1k111-{$t['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . "-scontent-132l31r1k112-{$t['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                            <button @class([$__VIEW_ID__ . "-scontent-132l31r1k113-{$t['id']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Duyệt</button>
                        </form>
@endif
@endMarker('reactive', "scontent-132l31r1-{$t['id']}")
                        @startMarker('reactive', "scontent-132l31r2-{$t['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($t['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-132l31r2k11-{$t['id']}", 'platform-protected-island']) @attr(['method' => 'post', 'action' => '/loi-gioi-thieu/'.($t['id'])])>
                            <input @class([$__VIEW_ID__ . "-scontent-132l31r2k111-{$t['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . "-scontent-132l31r2k112-{$t['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                            <button @class([$__VIEW_ID__ . "-scontent-132l31r2k113-{$t['id']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa</button>
                        </form>
@endif
@endMarker('reactive', "scontent-132l31r2-{$t['id']}")
                    </div>
@endforeach
@endMarker('reactive', 'scontent-132l3')
                    @startMarker('reactive', 'scontent-132r4', ['stateKey' => ['canWriteTestimonial'], 'type' => 'if'])
                    @if($canWriteTestimonial)
<form @class([$__VIEW_ID__ . '-scontent-132r4k11']) @attr(['method' => 'post', 'action' => '/'.($blog['slug']).'/loi-gioi-thieu', 'style' => 'margin-top:10px;'])>
                        <input @class([$__VIEW_ID__ . '-scontent-132r4k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <div @class([$__VIEW_ID__ . '-scontent-132r4k112', 'y360-field'])><textarea @class([$__VIEW_ID__ . '-scontent-132r4k1121', 'y360-textarea']) @attr(['name' => 'content', 'rows' => '3', 'maxlength' => '600', 'required' => true, 'aria-label' => 'Lời giới thiệu', 'placeholder' => 'Viết vài lời về '.($owner['display_name']).'…'])></textarea></div>
                        <button @class([$__VIEW_ID__ . '-scontent-132r4k113', 'y360-btn']) @attr(['type' => 'submit'])>Gửi lời giới thiệu</button>
                    </form>
@endif
@endMarker('reactive', 'scontent-132r4')
                </div>
            </section>

            @startMarker('reactive', 'scontent-1r1', ['stateKey' => ['reviews'], 'type' => 'if'])
            @if(count($reviews) > 0)
<section @class([$__VIEW_ID__ . '-scontent-1r1k11', 'y360-box', 'ycntmod'])>
                <div @class([$__VIEW_ID__ . '-scontent-1r1k111', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-1r1k1111'])>Đánh giá gần đây</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-1r1k112', 'y360-box-body', 'mbd', 'bd'])>
                    @startMarker('reactive', 'scontent-1r1k112l1', ['stateKey' => ['reviews'], 'type' => 'foreach'])
                    @foreach($reviews as $r)
<div @class([$__VIEW_ID__ . "-scontent-1r1k112l11-{$r['id']}", 'y360-notice'])>
                        <strong @class([$__VIEW_ID__ . "-scontent-1r1k112l111-{$r['id']}"])>@startMarker('output', "scontent-1r1k112l111o1-{$r['id']}"){{ $r['title'] }}@endMarker('output', "scontent-1r1k112l111o1-{$r['id']}")</strong> <span @class([$__VIEW_ID__ . "-scontent-1r1k112l112-{$r['id']}", 'y360-stars'])>@startMarker('output', "scontent-1r1k112l112o1-{$r['id']}"){{ $r['stars'] }}@endMarker('output', "scontent-1r1k112l112o1-{$r['id']}")</span>
                        <p @class([$__VIEW_ID__ . "-scontent-1r1k112l113-{$r['id']}"])>@startMarker('output', "scontent-1r1k112l113o1-{$r['id']}"){!! $r['content_html'] !!}@endMarker('output', "scontent-1r1k112l113o1-{$r['id']}")</p>
                    </div>
@endforeach
@endMarker('reactive', 'scontent-1r1k112l1')
                    <a @class([$__VIEW_ID__ . '-scontent-1r1k1121']) @attr(['href' => $reviewsUrl])>Xem tất cả →</a>
                </div>
            </section>
@endif
@endMarker('reactive', 'scontent-1r1')
        </div>
    @endblock
