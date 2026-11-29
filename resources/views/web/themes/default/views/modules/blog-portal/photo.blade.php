@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $pageContext =  'album', $blog =  [], $owner =  [], $blogSettings =  [], $audioConfig =  [], $photo =  [], $photoComments =  [], $canComment =  false, $isOwner =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Ảnh — ' . $blogSettings['blog_title'])
    @section('meta:description', $photo['caption'] !== '' ? $photo['caption'] : $__site['seo']['meta_description'])
    @section('meta:og:image', $photo['url'] !== '' ? $photo['url'] : $__site['seo']['og_image_url'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-blog-canvas', 'y360-font-'.($blogSettings['blog_font']), 'y360-pattern-'.($blogSettings['blog_bg_pattern'])]) @attr(['id' => 'blog-canvas', 'data-blog-id' => $blog['id'], 'data-blog-slug' => $blog['slug'], 'data-blog-title' => $blogSettings['blog_title'], 'data-page-context' => $pageContext, 'data-theme-css-url' => $blog['css_url'], 'data-audio-config' => json_encode($audioConfig)])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-blog-banner']) @attr(['id' => 'yblogtitle'])>
                <div @class([$__VIEW_ID__ . '-scontent-111', 'y360-blog-banner-bar', 'mbd'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111'])>
                        <h1 @class([$__VIEW_ID__ . '-scontent-11111', 'y360-blog-banner-title'])>@startMarker('output', 'scontent-11111o1'){{ $blogSettings['blog_title'] }}@endMarker('output', 'scontent-11111o1')</h1>
                        @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                        @if($blogSettings['blog_description'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-blog-banner-desc'])>@startMarker('output', 'scontent-1111r1k11o1'){{ $blogSettings['blog_description'] }}@endMarker('output', 'scontent-1111r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1111r1')
                    </div>
                </div>
                <nav @class([$__VIEW_ID__ . '-scontent-112', 'y360-blog-subnav']) @attr(['aria-label' => 'Điều hướng trong Blog'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1121']) @attr(['href' => $blog['home_url']])>{{ trans('y360.portal.nav_home') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1122']) @attr(['href' => $blog['entries_url']])>{{ trans('y360.portal.nav_entries') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1123', 'is-active']) @attr(['href' => ($blog['home_url']).'/album'])>Album ảnh</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1124']) @attr(['href' => $blog['guestbook_url']])>{{ trans('y360.portal.nav_guestbook') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1125']) @attr(['href' => $blog['profile_url']])>{{ trans('y360.portal.nav_profile') }}</a>
                </nav>
            </div>

            <section @class([$__VIEW_ID__ . '-scontent-12', 'y360-box', 'ycntmod']) @attr(['id' => 'photo_box'])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'y360-box-head', 'rctop'])>
                    <span @class([$__VIEW_ID__ . '-scontent-1211'])><a @class([$__VIEW_ID__ . '-scontent-12111']) @attr(['href' => $photo['album_url']])>📁 @startMarker('output', 'scontent-12111o1'){{ $photo['album'] }}@endMarker('output', 'scontent-12111o1')</a></span>
                </div>
                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-box-body', 'mbd', 'bd'])>
                    <figure @class([$__VIEW_ID__ . '-scontent-1221', 'y360-photo-large'])>
                        <a @class([$__VIEW_ID__ . '-scontent-12211']) @attr(['href' => $photo['url'], 'target' => '_blank', 'rel' => 'noopener'])><img @class([$__VIEW_ID__ . '-scontent-122111']) @attr(['src' => $photo['url'], 'alt' => $photo['caption'] !== '' ? $photo['caption'] : $photo['album']])></a>
                        @startMarker('reactive', 'scontent-1221r1', ['stateKey' => ['photo'], 'type' => 'if'])
                        @if($photo['caption'] !== '')
<figcaption @class([$__VIEW_ID__ . '-scontent-1221r1k11'])>@startMarker('output', 'scontent-1221r1k11o1'){{ $photo['caption'] }}@endMarker('output', 'scontent-1221r1k11o1')</figcaption>
@endif
@endMarker('reactive', 'scontent-1221r1')
                    </figure>
                    <div @class([$__VIEW_ID__ . '-scontent-1222']) @attr(['style' => 'display:flex;justify-content:space-between;'])>
                        @startMarker('reactive', 'scontent-1222r1', ['stateKey' => ['photo'], 'type' => 'if'])
                        @if($photo['prev_url'] !== '')
<a @class([$__VIEW_ID__ . '-scontent-1222r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $photo['prev_url']])>‹ Ảnh trước</a>
@endif
@endMarker('reactive', 'scontent-1222r1')
                        @startMarker('reactive', 'scontent-1222r2', ['stateKey' => ['photo'], 'type' => 'if'])
                        @if($photo['prev_url'] === '')
<span @class([$__VIEW_ID__ . '-scontent-1222r2k11'])></span>
@endif
@endMarker('reactive', 'scontent-1222r2')
                        @startMarker('reactive', 'scontent-1222r3', ['stateKey' => ['photo'], 'type' => 'if'])
                        @if($photo['next_url'] !== '')
<a @class([$__VIEW_ID__ . '-scontent-1222r3k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $photo['next_url']])>Ảnh sau ›</a>
@endif
@endMarker('reactive', 'scontent-1222r3')
                    </div>
                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-scontent-13', 'y360-box', 'ycntmod'])>
                <div @class([$__VIEW_ID__ . '-scontent-131', 'y360-box-head', 'rctop'])><span @class([$__VIEW_ID__ . '-scontent-1311'])>Lời bình (@startMarker('output', 'scontent-1311o1'){{ count($photoComments) }}@endMarker('output', 'scontent-1311o1'))</span></div>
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
                    @startMarker('reactive', 'scontent-132r2', ['stateKey' => ['photoComments'], 'type' => 'if'])
                    @if(count($photoComments) === 0)
<p @class([$__VIEW_ID__ . '-scontent-132r2k11']) @attr(['style' => 'color:var(--y360-muted);'])>Chưa có lời bình nào.</p>
@endif
@endMarker('reactive', 'scontent-132r2')
                    @startMarker('reactive', 'scontent-132l3', ['stateKey' => ['photoComments'], 'type' => 'foreach'])
                    @foreach($photoComments as $c)
<div @class([$__VIEW_ID__ . "-scontent-132l31-{$c['id']}", 'y360-activity'])>
                        <a @class([$__VIEW_ID__ . "-scontent-132l311-{$c['id']}"]) @attr(['href' => $c['url']])><img @class([$__VIEW_ID__ . "-scontent-132l3111-{$c['id']}"]) @attr(['src' => $c['avatar'], 'alt' => $c['name']])></a>
                        <span @class([$__VIEW_ID__ . "-scontent-132l312-{$c['id']}"]) @attr(['style' => 'flex:1;'])><strong @class([$__VIEW_ID__ . "-scontent-132l3121-{$c['id']}"])><a @class([$__VIEW_ID__ . "-scontent-132l31211-{$c['id']}"]) @attr(['href' => $c['url']])>@startMarker('output', "scontent-132l31211o1-{$c['id']}"){{ $c['name'] }}@endMarker('output', "scontent-132l31211o1-{$c['id']}")</a></strong> <span @class([$__VIEW_ID__ . "-scontent-132l3122-{$c['id']}"])>@startMarker('output', "scontent-132l3122o1-{$c['id']}"){!! $c['content_html'] !!}@endMarker('output', "scontent-132l3122o1-{$c['id']}")</span><small @class([$__VIEW_ID__ . "-scontent-132l3123-{$c['id']}"])>@startMarker('output', "scontent-132l3123o1-{$c['id']}"){{ $c['time_label'] }}@endMarker('output', "scontent-132l3123o1-{$c['id']}")</small></span>
                        @startMarker('reactive', "scontent-132l31r1-{$c['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($c['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-132l31r1k11-{$c['id']}", 'platform-protected-island']) @attr(['method' => 'post', 'action' => '/anh-binh-luan/'.($c['id'])])>
                            <input @class([$__VIEW_ID__ . "-scontent-132l31r1k111-{$c['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . "-scontent-132l31r1k112-{$c['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                            <button @class([$__VIEW_ID__ . "-scontent-132l31r1k113-{$c['id']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa</button>
                        </form>
@endif
@endMarker('reactive', "scontent-132l31r1-{$c['id']}")
                    </div>
@endforeach
@endMarker('reactive', 'scontent-132l3')
                    @startMarker('reactive', 'scontent-132r4', ['stateKey' => ['canComment'], 'type' => 'if'])
                    @if($canComment)
<form @class([$__VIEW_ID__ . '-scontent-132r4k11']) @attr(['method' => 'post', 'action' => '/'.($blog['slug']).'/album/'.($photo['id']).'/binh-luan', 'style' => 'margin-top:10px;'])>
                        <input @class([$__VIEW_ID__ . '-scontent-132r4k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <div @class([$__VIEW_ID__ . '-scontent-132r4k112', 'y360-field'])><textarea @class([$__VIEW_ID__ . '-scontent-132r4k1121', 'y360-textarea']) @attr(['name' => 'content', 'rows' => '2', 'maxlength' => '600', 'required' => true, 'aria-label' => 'Lời bình ảnh', 'placeholder' => 'Viết lời bình…'])></textarea></div>
                        <button @class([$__VIEW_ID__ . '-scontent-132r4k113', 'y360-btn']) @attr(['type' => 'submit'])>Gửi lời bình</button>
                    </form>
@endif
@endMarker('reactive', 'scontent-132r4')
                    @startMarker('reactive', 'scontent-132r5', ['stateKey' => ['authUser'], 'type' => 'if'])
                    @if(count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-132r5k11'])><a @class([$__VIEW_ID__ . '-scontent-132r5k111']) @attr(['href' => '/dang-nhap'])>Đăng nhập để bình luận →</a></p>
@endif
@endMarker('reactive', 'scontent-132r5')
                </div>
            </section>
        </div>
    @endblock
