@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $pageContext =  'blog', $blog =  [], $audioConfig =  [], $author =  [], $blogSettings =  [], $post =  [], $comments =  [], $quoted =  [], $quoteUrl =  '', $canManage =  false, $canComment =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', $post['title'] . ' — ' . $blogSettings['blog_title'])
    @section('meta:description', $post['excerpt'] !== '' ? $post['excerpt'] : $__site['seo']['meta_description'])
    @section('meta:og:type', 'article')
    @section('meta:og:image', $post['cover_url'] !== '' ? $post['cover_url'] : $__site['seo']['og_image_url'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-blog-canvas', 'y360-font-'.($blogSettings['blog_font']), 'y360-pattern-'.($blogSettings['blog_bg_pattern'])]) @attr(['id' => 'blog-canvas', 'data-blog-id' => $blog['id'], 'data-blog-slug' => $blog['slug'], 'data-blog-title' => $blogSettings['blog_title'], 'data-page-context' => $pageContext, 'data-theme-css-url' => $blog['css_url'], 'data-audio-config' => json_encode($audioConfig)])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-blog-banner']) @attr(['id' => 'yblogtitle'])>
                @startMarker('reactive', 'scontent-11r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                @if($blogSettings['header_image_url'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-11r1k11', 'y360-profile-cover']) @attr(['style' => 'background-image:url(\''.($blogSettings['header_image_url']).'\')'])></div>
@endif
@endMarker('reactive', 'scontent-11r1')
                <div @class([$__VIEW_ID__ . '-scontent-111', 'y360-blog-banner-bar', 'mbd'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111'])>
                        <div @class([$__VIEW_ID__ . '-scontent-11111', 'y360-blog-banner-title'])>@startMarker('output', 'scontent-11111o1'){{ $blogSettings['blog_title'] }}@endMarker('output', 'scontent-11111o1')</div>
                        @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                        @if($blogSettings['blog_description'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-blog-banner-desc'])>@startMarker('output', 'scontent-1111r1k11o1'){{ $blogSettings['blog_description'] }}@endMarker('output', 'scontent-1111r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1111r1')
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

            <article @class([$__VIEW_ID__ . '-scontent-12', 'y360-box', 'ycntmod'])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'y360-box-head', 'rctop'])>
                    <span @class([$__VIEW_ID__ . '-scontent-1211'])>@startMarker('output', 'scontent-1211o1'){{ $post['title'] }}@endMarker('output', 'scontent-1211o1')</span>
                    <span @class([$__VIEW_ID__ . '-scontent-1212'])>@startMarker('output', 'scontent-1212o1'){{ $post['published_label'] }}@endMarker('output', 'scontent-1212o1')</span>
                </div>
                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-box-body', 'mbd', 'bd'])>
                    <h1 @class([$__VIEW_ID__ . '-scontent-1221']) @attr(['style' => 'margin:0 0 6px;font-size:22px;'])>
                        @startMarker('reactive', 'scontent-1221r1', ['stateKey' => ['post'], 'type' => 'if'])
                        @if($post['is_highlighted'])
<span @class([$__VIEW_ID__ . '-scontent-1221r1k11', 'y360-highlight-star'])>★</span>
@endif
@endMarker('reactive', 'scontent-1221r1')
                        @startMarker('output', 'scontent-1221o1'){{ $post['title'] }}@endMarker('output', 'scontent-1221o1')
                    </h1>
                    <div @class([$__VIEW_ID__ . '-scontent-1222', 'y360-post-meta'])>
                        <span @class([$__VIEW_ID__ . '-scontent-12221'])>Tác giả: <a @class([$__VIEW_ID__ . '-scontent-122211']) @attr(['href' => $blog['home_url']])>@startMarker('output', 'scontent-122211o1'){{ $author['display_name'] }}@endMarker('output', 'scontent-122211o1')</a></span>
                        <span @class([$__VIEW_ID__ . '-scontent-12222'])>@startMarker('output', 'scontent-12222o1'){{ $post['published_label'] }}@endMarker('output', 'scontent-12222o1')</span>
                        <span @class([$__VIEW_ID__ . '-scontent-12223', 'y360-badge'])>@startMarker('output', 'scontent-12223o1'){{ $post['visibility_label'] }}@endMarker('output', 'scontent-12223o1')</span>
                        @startMarker('reactive', 'scontent-1222r1', ['stateKey' => ['post'], 'type' => 'if'])
                        @if($post['is_scheduled'])
<span @class([$__VIEW_ID__ . '-scontent-1222r1k11', 'y360-badge'])>⏰ Đang hẹn giờ</span>
@endif
@endMarker('reactive', 'scontent-1222r1')
                        @startMarker('reactive', 'scontent-1222r2', ['stateKey' => ['post'], 'type' => 'if'])
                        @if(($post['folder_name'] ?? '') !== '')
<span @class([$__VIEW_ID__ . '-scontent-1222r2k11', 'y360-badge'])>📁 @startMarker('output', 'scontent-1222r2k11o1'){{ $post['folder_name'] }}@endMarker('output', 'scontent-1222r2k11o1')</span>
@endif
@endMarker('reactive', 'scontent-1222r2')
                        @startMarker('reactive', 'scontent-1222r3', ['stateKey' => ['post'], 'type' => 'if'])
                        @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . '-scontent-1222r3k11', 'y360-badge'])>@startMarker('output', 'scontent-1222r3k11o1'){{ $post['mood'] }}@endMarker('output', 'scontent-1222r3k11o1')</span>
@endif
@endMarker('reactive', 'scontent-1222r3')
                        <span @class([$__VIEW_ID__ . '-scontent-12224'])>@startMarker('output', 'scontent-12224o1'){{ $post['view_count'] }}@endMarker('output', 'scontent-12224o1') @startMarker('output', 'scontent-12224o2'){{ trans('y360.blog.views') }}@endMarker('output', 'scontent-12224o2')</span>
                    </div>

                    @startMarker('reactive', 'scontent-122r1', ['stateKey' => ['canManage'], 'type' => 'if'])
                    @if($canManage)
<div @class([$__VIEW_ID__ . '-scontent-122r1k11', 'platform-protected-island']) @attr(['style' => 'display:flex;gap:8px;margin-bottom:14px;'])>
                        <a @class([$__VIEW_ID__ . '-scontent-122r1k111', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $post['edit_url']])>@startMarker('output', 'scontent-122r1k111o1'){{ trans('y360.blog.edit') }}@endMarker('output', 'scontent-122r1k111o1')</a>
                        <a @class([$__VIEW_ID__ . '-scontent-122r1k112', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/cai-dat-blog'])>🎨 Blog Studio</a>
                        <form @class([$__VIEW_ID__ . '-scontent-122r1k113']) @attr(['method' => 'post', 'action' => '/blog/'.($post['id'])])>
                            <input @class([$__VIEW_ID__ . '-scontent-122r1k1131']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . '-scontent-122r1k1132']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                            <button @class([$__VIEW_ID__ . '-scontent-122r1k1133', 'y360-btn', 'y360-btn-danger']) @attr(['type' => 'submit'])>@startMarker('output', 'scontent-122r1k1133o1'){{ trans('y360.blog.delete') }}@endMarker('output', 'scontent-122r1k1133o1')</button>
                        </form>
                    </div>
@endif
@endMarker('reactive', 'scontent-122r1')

                    <div @class([$__VIEW_ID__ . '-scontent-1223', 'y360-prose'])>
                        @startMarker('output', 'scontent-1223o1'){!! $post['content_html'] !!}@endMarker('output', 'scontent-1223o1')
                    </div>

                    @startMarker('reactive', 'scontent-122r2', ['stateKey' => ['quoted'], 'type' => 'if'])
                    @if(count($quoted) > 0)
<p @class([$__VIEW_ID__ . '-scontent-122r2k11', 'y360-quote-source'])>
                        ❝
                        @startMarker('reactive', 'scontent-122r2k11r1', ['stateKey' => ['quoted'], 'type' => 'if'])
                        @if($quoted['url'] !== '')
<span @class([$__VIEW_ID__ . '-scontent-122r2k11r1k11'])>Trích từ bài <a @class([$__VIEW_ID__ . '-scontent-122r2k11r1k111']) @attr(['href' => $quoted['url']])>@startMarker('output', 'scontent-122r2k11r1k111o1'){{ $quoted['title'] }}@endMarker('output', 'scontent-122r2k11r1k111o1')</a> của @startMarker('output', 'scontent-122r2k11r1k11o1'){{ $quoted['author'] }}@endMarker('output', 'scontent-122r2k11r1k11o1')</span>
@endif
@endMarker('reactive', 'scontent-122r2k11r1')
                        @startMarker('reactive', 'scontent-122r2k11r2', ['stateKey' => ['quoted'], 'type' => 'if'])
                        @if($quoted['url'] === '')
<span @class([$__VIEW_ID__ . '-scontent-122r2k11r2k11'])>Bài được trích dẫn không còn xem được.</span>
@endif
@endMarker('reactive', 'scontent-122r2k11r2')
                    </p>
@endif
@endMarker('reactive', 'scontent-122r2')
                    @startMarker('reactive', 'scontent-122r3', ['stateKey' => ['quoteUrl'], 'type' => 'if'])
                    @if($quoteUrl !== '')
<p @class([$__VIEW_ID__ . '-scontent-122r3k11', 'platform-protected-island'])><a @class([$__VIEW_ID__ . '-scontent-122r3k111', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $quoteUrl])>❝ Trích dẫn về blog</a></p>
@endif
@endMarker('reactive', 'scontent-122r3')

                    @startMarker('reactive', 'scontent-122r4', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                    @if($blogSettings['blog_signature'] !== '')
<div @class([$__VIEW_ID__ . '-scontent-122r4k11', 'y360-signature'])>
                        @startMarker('output', 'scontent-122r4k11o1'){{ $blogSettings['blog_signature'] }}@endMarker('output', 'scontent-122r4k11o1')
                    </div>
@endif
@endMarker('reactive', 'scontent-122r4')

                    @startMarker('reactive', 'scontent-122r5', ['stateKey' => ['post'], 'type' => 'if'])
                    @if(count($post['tags']) > 0)
<div @class([$__VIEW_ID__ . '-scontent-122r5k11']) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;margin-top:16px;'])>
                        @startMarker('reactive', 'scontent-122r5k11l1', ['stateKey' => ['post'], 'type' => 'foreach'])
                        @foreach($post['tags'] as $tag)
<a @class([$__VIEW_ID__ . "-scontent-122r5k11l11-{$tag['slug']}", 'y360-badge']) @attr(['href' => ($blog['entries_url']).'?tag='.($tag['slug'])])>#@startMarker('output', "scontent-122r5k11l11o1-{$tag['slug']}"){{ $tag['name'] }}@endMarker('output', "scontent-122r5k11l11o1-{$tag['slug']}")</a>
@endforeach
@endMarker('reactive', 'scontent-122r5k11l1')
                    </div>
@endif
@endMarker('reactive', 'scontent-122r5')
                </div>
            </article>

            <section @class([$__VIEW_ID__ . '-scontent-13', 'y360-box', 'ycntmod']) @attr(['id' => 'comments'])>
                <div @class([$__VIEW_ID__ . '-scontent-131', 'y360-box-head', 'rctop'])>
                    <span @class([$__VIEW_ID__ . '-scontent-1311'])>@startMarker('output', 'scontent-1311o1'){{ trans('y360.blog.comments_heading') }}@endMarker('output', 'scontent-1311o1') (@startMarker('output', 'scontent-1311o2'){{ count($comments) }}@endMarker('output', 'scontent-1311o2'))</span>
                </div>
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

                    @startMarker('reactive', 'scontent-132l2', ['stateKey' => ['comments'], 'type' => 'foreach'])
                    @foreach($comments as $comment)
<div @class([$__VIEW_ID__ . "-scontent-132l21-{$comment['id']}", 'y360-post-card', ($comment['is_reply'] ? 'y360-comment-reply' : '')]) @attr(['style' => 'display:flex;gap:10px;align-items:flex-start;'])>
                        <img @class([$__VIEW_ID__ . "-scontent-132l211-{$comment['id']}", 'y360-avatar-sm']) @attr(['src' => $comment['author_avatar'], 'alt' => ''])>
                        <div @class([$__VIEW_ID__ . "-scontent-132l212-{$comment['id']}"]) @attr(['style' => 'flex:1;'])>
                            <div @class([$__VIEW_ID__ . "-scontent-132l2121-{$comment['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:8px;'])>
                                <div @class([$__VIEW_ID__ . "-scontent-132l21211-{$comment['id']}"])>
                                    <strong @class([$__VIEW_ID__ . "-scontent-132l212111-{$comment['id']}"])><a @class([$__VIEW_ID__ . "-scontent-132l2121111-{$comment['id']}"]) @attr(['href' => $comment['author_url']])>@startMarker('output', "scontent-132l2121111o1-{$comment['id']}"){{ $comment['author_name'] }}@endMarker('output', "scontent-132l2121111o1-{$comment['id']}")</a></strong>
                                    <small @class([$__VIEW_ID__ . "-scontent-132l212112-{$comment['id']}"]) @attr(['style' => 'color:var(--y360-muted);margin-left:6px;'])>@startMarker('output', "scontent-132l212112o1-{$comment['id']}"){{ $comment['created_label'] }}@endMarker('output', "scontent-132l212112o1-{$comment['id']}")</small>
                                </div>
                                @startMarker('reactive', "scontent-132l2121r1-{$comment['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($comment['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-132l2121r1k11-{$comment['id']}"]) @attr(['method' => 'post', 'action' => '/binh-luan/'.($comment['id'])])>
                                    <input @class([$__VIEW_ID__ . "-scontent-132l2121r1k111-{$comment['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                    <input @class([$__VIEW_ID__ . "-scontent-132l2121r1k112-{$comment['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                    <button @class([$__VIEW_ID__ . "-scontent-132l2121r1k113-{$comment['id']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Xóa</button>
                                </form>
@endif
@endMarker('reactive', "scontent-132l2121r1-{$comment['id']}")
                            </div>
                            <p @class([$__VIEW_ID__ . "-scontent-132l2122-{$comment['id']}"]) @attr(['style' => 'margin:6px 0 0;white-space:pre-line;'])>@startMarker('output', "scontent-132l2122o1-{$comment['id']}"){!! $comment['content_html'] !!}@endMarker('output', "scontent-132l2122o1-{$comment['id']}")</p>
                            @startMarker('reactive', "scontent-132l212r1-{$comment['id']}", ['stateKey' => ['canComment'], 'type' => 'if'])
                            @if($canComment && !$comment['is_reply'])
<details @class([$__VIEW_ID__ . "-scontent-132l212r1k11-{$comment['id']}"]) @attr(['style' => 'margin-top:6px;'])>
                                <summary @class([$__VIEW_ID__ . "-scontent-132l212r1k111-{$comment['id']}"]) @attr(['style' => 'cursor:pointer;font-size:12px;'])>Trả lời</summary>
                                <form @class([$__VIEW_ID__ . "-scontent-132l212r1k112-{$comment['id']}"]) @attr(['method' => 'post', 'action' => '/blog/'.($post['id']).'/binh-luan', 'style' => 'margin-top:6px;'])>
                                    <input @class([$__VIEW_ID__ . "-scontent-132l212r1k1121-{$comment['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                    <input @class([$__VIEW_ID__ . "-scontent-132l212r1k1122-{$comment['id']}"]) @attr(['type' => 'hidden', 'name' => 'parent_id', 'value' => $comment['id']])>
                                    <textarea @class([$__VIEW_ID__ . "-scontent-132l212r1k1123-{$comment['id']}", 'y360-textarea']) @attr(['name' => 'content', 'rows' => '2', 'maxlength' => '2000', 'required' => true, 'aria-label' => 'Nội dung trả lời'])></textarea>
                                    <button @class([$__VIEW_ID__ . "-scontent-132l212r1k1124-{$comment['id']}", 'y360-btn']) @attr(['type' => 'submit'])>Gửi trả lời</button>
                                </form>
                            </details>
@endif
@endMarker('reactive', "scontent-132l212r1-{$comment['id']}")
                        </div>
                    </div>
@endforeach
@endMarker('reactive', 'scontent-132l2')

                    @startMarker('reactive', 'scontent-132r3', ['stateKey' => ['canComment'], 'type' => 'if'])
                    @if($canComment)
<form @class([$__VIEW_ID__ . '-scontent-132r3k11']) @attr(['method' => 'post', 'action' => '/blog/'.($post['id']).'/binh-luan', 'style' => 'margin-top:14px;'])>
                        <input @class([$__VIEW_ID__ . '-scontent-132r3k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <div @class([$__VIEW_ID__ . '-scontent-132r3k112', 'y360-field'])>
                            <textarea @class([$__VIEW_ID__ . '-scontent-132r3k1121', 'y360-textarea']) @attr(['name' => 'content', 'rows' => '3', 'maxlength' => '2000', 'required' => true, 'placeholder' => trans('y360.blog.comment_placeholder')])></textarea>
                        </div>
                        <button @class([$__VIEW_ID__ . '-scontent-132r3k113', 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', 'scontent-132r3k113o1'){{ trans('y360.blog.comment_submit') }}@endMarker('output', 'scontent-132r3k113o1')</button>
                    </form>
@endif
@endMarker('reactive', 'scontent-132r3')

                    @startMarker('reactive', 'scontent-132r4', ['stateKey' => ['post'], 'type' => 'if'])
                    @if(!$post['allow_comments'])
<p @class([$__VIEW_ID__ . '-scontent-132r4k11']) @attr(['style' => 'color:var(--y360-muted);margin-top:10px;'])>@startMarker('output', 'scontent-132r4k11o1'){{ trans('y360.blog.comment_disabled') }}@endMarker('output', 'scontent-132r4k11o1')</p>
@endif
@endMarker('reactive', 'scontent-132r4')
                    @startMarker('reactive', 'scontent-132r5', ['stateKey' => ['authUser', 'post'], 'type' => 'if'])
                    @if($post['allow_comments'] && count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-132r5k11']) @attr(['style' => 'margin-top:10px;'])>
                        <a @class([$__VIEW_ID__ . '-scontent-132r5k111']) @attr(['href' => '/dang-nhap'])>@startMarker('output', 'scontent-132r5k111o1'){{ trans('y360.blog.comment_login') }}@endMarker('output', 'scontent-132r5k111o1')</a>
                    </p>
@endif
@endMarker('reactive', 'scontent-132r5')
                </div>
            </section>
        </div>
    @endblock
