@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $author =  [], $post =  [], $comments =  [], $canManage =  false, $canComment =  false)
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', $post['title'] . ' — ' . $author['display_name'])
    @block('content')
        <article @class([$__VIEW_ID__ . '-scontent-1', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-111'])><a @class([$__VIEW_ID__ . '-scontent-1111']) @attr(['style' => 'color:#fff;', 'href' => '/u/'.($author['username']).'/blog'])>Blog của @startMarker('output', 'scontent-1111o1'){{ $author['display_name'] }}@endMarker('output', 'scontent-1111o1')</a></span>
                <a @class([$__VIEW_ID__ . '-scontent-112']) @attr(['style' => 'color:#fff;', 'href' => $author['profile_url']])>Trang 360</a>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                <h1 @class([$__VIEW_ID__ . '-scontent-121']) @attr(['style' => 'margin:0 0 6px;font-size:22px;'])>@startMarker('output', 'scontent-121o1'){{ $post['title'] }}@endMarker('output', 'scontent-121o1')</h1>
                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-post-meta'])>
                    <span @class([$__VIEW_ID__ . '-scontent-1221'])>Tác giả: <a @class([$__VIEW_ID__ . '-scontent-12211']) @attr(['href' => $author['profile_url']])>@startMarker('output', 'scontent-12211o1'){{ $author['display_name'] }}@endMarker('output', 'scontent-12211o1')</a></span>
                    <span @class([$__VIEW_ID__ . '-scontent-1222'])>@startMarker('output', 'scontent-1222o1'){{ $post['published_label'] }}@endMarker('output', 'scontent-1222o1')</span>
                    <span @class([$__VIEW_ID__ . '-scontent-1223', 'y360-badge'])>@startMarker('output', 'scontent-1223o1'){{ $post['visibility_label'] }}@endMarker('output', 'scontent-1223o1')</span>
                    @startMarker('reactive', 'scontent-122r1', ['stateKey' => ['post'], 'type' => 'if'])
                    @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . '-scontent-122r1k11', 'y360-badge'])>@startMarker('output', 'scontent-122r1k11o1'){{ $post['mood'] }}@endMarker('output', 'scontent-122r1k11o1')</span>
@endif
@endMarker('reactive', 'scontent-122r1')
                    <span @class([$__VIEW_ID__ . '-scontent-1224'])>@startMarker('output', 'scontent-1224o1'){{ $post['view_count'] }}@endMarker('output', 'scontent-1224o1') {{ trans('y360.blog.views') }}</span>
                </div>

                @startMarker('reactive', 'scontent-12r1', ['stateKey' => ['canManage'], 'type' => 'if'])
                @if($canManage)
<div @class([$__VIEW_ID__ . '-scontent-12r1k11']) @attr(['style' => 'display:flex;gap:8px;margin-bottom:14px;'])>
                    <a @class([$__VIEW_ID__ . '-scontent-12r1k111', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $post['edit_url']])>{{ trans('y360.blog.edit') }}</a>
                    <form @class([$__VIEW_ID__ . '-scontent-12r1k112']) @attr(['method' => 'post', 'action' => '/blog/'.($post['id'])])>
                        <input @class([$__VIEW_ID__ . '-scontent-12r1k1121']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-12r1k1122']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-scontent-12r1k1123', 'y360-btn', 'y360-btn-danger']) @attr(['type' => 'submit'])>{{ trans('y360.blog.delete') }}</button>
                    </form>
                </div>
@endif
@endMarker('reactive', 'scontent-12r1')

                <div @class([$__VIEW_ID__ . '-scontent-123', 'y360-prose'])>
                    @startMarker('output', 'scontent-123o1'){!! $post['content_html'] !!}@endMarker('output', 'scontent-123o1')
                </div>

                @startMarker('reactive', 'scontent-12r2', ['stateKey' => ['post'], 'type' => 'if'])
                @if(count($post['tags']) > 0)
<div @class([$__VIEW_ID__ . '-scontent-12r2k11']) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;margin-top:16px;'])>
                    @startMarker('reactive', 'scontent-12r2k11l1', ['stateKey' => ['post'], 'type' => 'foreach'])
                    @foreach($post['tags'] as $tag)
<a @class([$__VIEW_ID__ . "-scontent-12r2k11l11-{$tag['slug']}", 'y360-badge']) @attr(['href' => '/u/'.($author['username']).'/blog?tag='.($tag['slug'])])>#@startMarker('output', "scontent-12r2k11l11o1-{$tag['slug']}"){{ $tag['name'] }}@endMarker('output', "scontent-12r2k11l11o1-{$tag['slug']}")</a>
@endforeach
@endMarker('reactive', 'scontent-12r2k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-12r2')
            </div>
        </article>

        <section @class([$__VIEW_ID__ . '-scontent-2', 'y360-box']) @attr(['id' => 'comments'])>
            <div @class([$__VIEW_ID__ . '-scontent-21', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-211'])>{{ trans('y360.blog.comments_heading') }} (@startMarker('output', 'scontent-211o1'){{ count($comments) }}@endMarker('output', 'scontent-211o1'))</span>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-22', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-22r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-22r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-22r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-22r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-22r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-22r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-22r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-22r1')

                @startMarker('reactive', 'scontent-22l2', ['stateKey' => ['comments'], 'type' => 'foreach'])
                @foreach($comments as $comment)
<div @class([$__VIEW_ID__ . "-scontent-22l21-{$comment['id']}", 'y360-post-card']) @attr(['style' => 'display:flex;gap:10px;align-items:flex-start;'])>
                    <img @class([$__VIEW_ID__ . "-scontent-22l211-{$comment['id']}", 'y360-avatar-sm']) @attr(['src' => $comment['author_avatar'], 'alt' => ''])>
                    <div @class([$__VIEW_ID__ . "-scontent-22l212-{$comment['id']}"]) @attr(['style' => 'flex:1;'])>
                        <div @class([$__VIEW_ID__ . "-scontent-22l2121-{$comment['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:8px;'])>
                            <div @class([$__VIEW_ID__ . "-scontent-22l21211-{$comment['id']}"])>
                                <strong @class([$__VIEW_ID__ . "-scontent-22l212111-{$comment['id']}"])><a @class([$__VIEW_ID__ . "-scontent-22l2121111-{$comment['id']}"]) @attr(['href' => $comment['author_url']])>@startMarker('output', "scontent-22l2121111o1-{$comment['id']}"){{ $comment['author_name'] }}@endMarker('output', "scontent-22l2121111o1-{$comment['id']}")</a></strong>
                                <small @class([$__VIEW_ID__ . "-scontent-22l212112-{$comment['id']}"]) @attr(['style' => 'color:var(--y360-muted);margin-left:6px;'])>@startMarker('output', "scontent-22l212112o1-{$comment['id']}"){{ $comment['created_label'] }}@endMarker('output', "scontent-22l212112o1-{$comment['id']}")</small>
                            </div>
                            @startMarker('reactive', "scontent-22l2121r1-{$comment['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($comment['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-22l2121r1k11-{$comment['id']}"]) @attr(['method' => 'post', 'action' => '/binh-luan/'.($comment['id'])])>
                                <input @class([$__VIEW_ID__ . "-scontent-22l2121r1k111-{$comment['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-22l2121r1k112-{$comment['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . "-scontent-22l2121r1k113-{$comment['id']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Xóa</button>
                            </form>
@endif
@endMarker('reactive', "scontent-22l2121r1-{$comment['id']}")
                        </div>
                        <p @class([$__VIEW_ID__ . "-scontent-22l2122-{$comment['id']}"]) @attr(['style' => 'margin:6px 0 0;white-space:pre-line;'])>@startMarker('output', "scontent-22l2122o1-{$comment['id']}"){{ $comment['content'] }}@endMarker('output', "scontent-22l2122o1-{$comment['id']}")</p>
                    </div>
                </div>
@endforeach
@endMarker('reactive', 'scontent-22l2')

                @startMarker('reactive', 'scontent-22r3', ['stateKey' => ['canComment'], 'type' => 'if'])
                @if($canComment)
<form @class([$__VIEW_ID__ . '-scontent-22r3k11']) @attr(['method' => 'post', 'action' => '/blog/'.($post['id']).'/binh-luan', 'style' => 'margin-top:14px;'])>
                    <input @class([$__VIEW_ID__ . '-scontent-22r3k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <div @class([$__VIEW_ID__ . '-scontent-22r3k112', 'y360-field'])>
                        <textarea @class([$__VIEW_ID__ . '-scontent-22r3k1121', 'y360-textarea']) @attr(['name' => 'content', 'rows' => '3', 'maxlength' => '2000', 'required' => true, 'placeholder' => trans('y360.blog.comment_placeholder')])></textarea>
                    </div>
                    <button @class([$__VIEW_ID__ . '-scontent-22r3k113', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.blog.comment_submit') }}</button>
                </form>
@endif
@endMarker('reactive', 'scontent-22r3')

                @startMarker('reactive', 'scontent-22r4', ['stateKey' => ['post'], 'type' => 'if'])
                @if(!$post['allow_comments'])
<p @class([$__VIEW_ID__ . '-scontent-22r4k11']) @attr(['style' => 'color:var(--y360-muted);margin-top:10px;'])>{{ trans('y360.blog.comment_disabled') }}</p>
@endif
@endMarker('reactive', 'scontent-22r4')
                @startMarker('reactive', 'scontent-22r5', ['stateKey' => ['authUser', 'post'], 'type' => 'if'])
                @if($post['allow_comments'] && count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-22r5k11']) @attr(['style' => 'margin-top:10px;'])>
                    <a @class([$__VIEW_ID__ . '-scontent-22r5k111']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.blog.comment_login') }}</a>
                </p>
@endif
@endMarker('reactive', 'scontent-22r5')
            </div>
        </section>
    @endblock
