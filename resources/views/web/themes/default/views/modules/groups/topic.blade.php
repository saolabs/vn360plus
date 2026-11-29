@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $group =  [], $topic =  [], $replies =  [], $isMember =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', $topic['title'] . ' — ' . $__site['general']['website_name'])
    @block('content')
        <nav @class([$__VIEW_ID__ . '-scontent-1', 'y360-subtabs']) @attr(['aria-label' => 'Mục trong Cộng đồng'])>
            <a @class([$__VIEW_ID__ . '-scontent-11', 'y360-tab-link']) @attr(['href' => '/cong-dong'])>Blog</a>
            <a @class([$__VIEW_ID__ . '-scontent-12', 'y360-tab-link', 'is-active']) @attr(['href' => '/nhom'])>Nhóm</a>
            <a @class([$__VIEW_ID__ . '-scontent-13', 'y360-tab-link']) @attr(['href' => '/danh-gia'])>Đánh giá</a>
        </nav>
        <p @class([$__VIEW_ID__ . '-scontent-2'])><a @class([$__VIEW_ID__ . '-scontent-21']) @attr(['href' => $group['url']])>‹ @startMarker('output', 'scontent-21o1'){{ $group['name'] }}@endMarker('output', 'scontent-21o1')</a></p>
        <section @class([$__VIEW_ID__ . '-scontent-3', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-31', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-311'])>@startMarker('output', 'scontent-311o1'){{ $topic['title'] }}@endMarker('output', 'scontent-311o1')</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-32', 'y360-box-body'])>
                <div @class([$__VIEW_ID__ . '-scontent-321', 'y360-activity'])>
                    <a @class([$__VIEW_ID__ . '-scontent-3211']) @attr(['href' => $topic['author_url']])><img @class([$__VIEW_ID__ . '-scontent-32111']) @attr(['src' => $topic['avatar'], 'alt' => $topic['author']])></a>
                    <span @class([$__VIEW_ID__ . '-scontent-3212']) @attr(['style' => 'flex:1;'])><strong @class([$__VIEW_ID__ . '-scontent-32121'])><a @class([$__VIEW_ID__ . '-scontent-321211']) @attr(['href' => $topic['author_url']])>@startMarker('output', 'scontent-321211o1'){{ $topic['author'] }}@endMarker('output', 'scontent-321211o1')</a></strong><small @class([$__VIEW_ID__ . '-scontent-32122'])>@startMarker('output', 'scontent-32122o1'){{ $topic['time_label'] }}@endMarker('output', 'scontent-32122o1')</small></span>
                    @startMarker('reactive', 'scontent-321r1', ['stateKey' => ['topic'], 'type' => 'if'])
                    @if($topic['can_delete'])
<form @class([$__VIEW_ID__ . '-scontent-321r1k11']) @attr(['method' => 'post', 'action' => '/nhom-chu-de/'.($topic['id'])])>
                        <input @class([$__VIEW_ID__ . '-scontent-321r1k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-321r1k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-scontent-321r1k113', 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa chủ đề</button>
                    </form>
@endif
@endMarker('reactive', 'scontent-321r1')
                </div>
                <p @class([$__VIEW_ID__ . '-scontent-322']) @attr(['style' => 'white-space:pre-line;'])>@startMarker('output', 'scontent-322o1'){!! $topic['body_html'] !!}@endMarker('output', 'scontent-322o1')</p>
            </div>
        </section>
        <section @class([$__VIEW_ID__ . '-scontent-4', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-41', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-411'])>Trả lời (@startMarker('output', 'scontent-411o1'){{ count($replies) }}@endMarker('output', 'scontent-411o1'))</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-42', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-42r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-42r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-42r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-42r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-42r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-42r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-42r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-42r1')
                @startMarker('reactive', 'scontent-42l2', ['stateKey' => ['replies'], 'type' => 'foreach'])
                @foreach($replies as $r)
<div @class([$__VIEW_ID__ . "-scontent-42l21-{$r['id']}", 'y360-activity'])>
                    <a @class([$__VIEW_ID__ . "-scontent-42l211-{$r['id']}"]) @attr(['href' => $r['author_url']])><img @class([$__VIEW_ID__ . "-scontent-42l2111-{$r['id']}"]) @attr(['src' => $r['avatar'], 'alt' => $r['author']])></a>
                    <span @class([$__VIEW_ID__ . "-scontent-42l212-{$r['id']}"]) @attr(['style' => 'flex:1;white-space:pre-line;'])><strong @class([$__VIEW_ID__ . "-scontent-42l2121-{$r['id']}"])><a @class([$__VIEW_ID__ . "-scontent-42l21211-{$r['id']}"]) @attr(['href' => $r['author_url']])>@startMarker('output', "scontent-42l21211o1-{$r['id']}"){{ $r['author'] }}@endMarker('output', "scontent-42l21211o1-{$r['id']}")</a></strong> <span @class([$__VIEW_ID__ . "-scontent-42l2122-{$r['id']}"])>@startMarker('output', "scontent-42l2122o1-{$r['id']}"){!! $r['content_html'] !!}@endMarker('output', "scontent-42l2122o1-{$r['id']}")</span><small @class([$__VIEW_ID__ . "-scontent-42l2123-{$r['id']}"])>@startMarker('output', "scontent-42l2123o1-{$r['id']}"){{ $r['time_label'] }}@endMarker('output', "scontent-42l2123o1-{$r['id']}")</small></span>
                    @startMarker('reactive', "scontent-42l21r1-{$r['id']}", ['stateKey' => [], 'type' => 'if'])
                    @if($r['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-42l21r1k11-{$r['id']}"]) @attr(['method' => 'post', 'action' => '/nhom-tra-loi/'.($r['id'])])>
                        <input @class([$__VIEW_ID__ . "-scontent-42l21r1k111-{$r['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . "-scontent-42l21r1k112-{$r['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . "-scontent-42l21r1k113-{$r['id']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa</button>
                    </form>
@endif
@endMarker('reactive', "scontent-42l21r1-{$r['id']}")
                </div>
@endforeach
@endMarker('reactive', 'scontent-42l2')
                @startMarker('reactive', 'scontent-42r3', ['stateKey' => ['isMember'], 'type' => 'if'])
                @if($isMember)
<form @class([$__VIEW_ID__ . '-scontent-42r3k11']) @attr(['method' => 'post', 'action' => '/nhom/'.($group['slug']).'/chu-de/'.($topic['id']).'/tra-loi', 'style' => 'margin-top:10px;'])>
                    <input @class([$__VIEW_ID__ . '-scontent-42r3k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <div @class([$__VIEW_ID__ . '-scontent-42r3k112', 'y360-field'])><textarea @class([$__VIEW_ID__ . '-scontent-42r3k1121', 'y360-textarea']) @attr(['name' => 'content', 'rows' => '3', 'required' => true, 'maxlength' => '2000', 'aria-label' => 'Câu trả lời', 'placeholder' => 'Viết câu trả lời…'])></textarea></div>
                    <button @class([$__VIEW_ID__ . '-scontent-42r3k113', 'y360-btn']) @attr(['type' => 'submit'])>Trả lời</button>
                </form>
@endif
@endMarker('reactive', 'scontent-42r3')
                @startMarker('reactive', 'scontent-42r4', ['stateKey' => ['isMember'], 'type' => 'if'])
                @if(!$isMember)
<p @class([$__VIEW_ID__ . '-scontent-42r4k11'])><a @class([$__VIEW_ID__ . '-scontent-42r4k111']) @attr(['href' => $group['url']])>Vào nhóm để trả lời →</a></p>
@endif
@endMarker('reactive', 'scontent-42r4')
            </div>
        </section>
    @endblock
