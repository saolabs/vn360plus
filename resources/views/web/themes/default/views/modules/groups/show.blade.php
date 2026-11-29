@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $group =  [], $topics =  [], $isMember =  false, $isOwner =  false, $canDeleteGroup =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', $group['name'] . ' — ' . $__site['general']['website_name'])
    @section('meta:description', $group['description'] !== '' ? $group['description'] : $__site['seo']['meta_description'])
    @block('content')
        <nav @class([$__VIEW_ID__ . '-scontent-1', 'y360-subtabs']) @attr(['aria-label' => 'Mục trong Cộng đồng'])>
            <a @class([$__VIEW_ID__ . '-scontent-11', 'y360-tab-link']) @attr(['href' => '/cong-dong'])>Blog</a>
            <a @class([$__VIEW_ID__ . '-scontent-12', 'y360-tab-link', 'is-active']) @attr(['href' => '/nhom'])>Nhóm</a>
            <a @class([$__VIEW_ID__ . '-scontent-13', 'y360-tab-link']) @attr(['href' => '/danh-gia'])>Đánh giá</a>
        </nav>
        <section @class([$__VIEW_ID__ . '-scontent-2', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-21', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-211'])>@startMarker('output', 'scontent-211o1'){{ $group['name'] }}@endMarker('output', 'scontent-211o1')</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-22', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-22r1', ['stateKey' => ['group'], 'type' => 'if'])
                @if($group['description'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-22r1k11'])>@startMarker('output', 'scontent-22r1k11o1'){{ $group['description'] }}@endMarker('output', 'scontent-22r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-22r1')
                <p @class([$__VIEW_ID__ . '-scontent-221'])><small @class([$__VIEW_ID__ . '-scontent-2211'])>@startMarker('output', 'scontent-2211o1'){{ $group['members'] }}@endMarker('output', 'scontent-2211o1') thành viên · Chủ nhóm: <a @class([$__VIEW_ID__ . '-scontent-22111']) @attr(['href' => $group['owner_url']])>@startMarker('output', 'scontent-22111o1'){{ $group['owner_name'] }}@endMarker('output', 'scontent-22111o1')</a></small></p>
                <div @class([$__VIEW_ID__ . '-scontent-222', 'y360-inline-form'])>
                    @startMarker('reactive', 'scontent-222r1', ['stateKey' => ['authUser', 'isMember'], 'type' => 'if'])
                    @if(count($authUser) > 0 && !$isMember)
<form @class([$__VIEW_ID__ . '-scontent-222r1k11']) @attr(['method' => 'post', 'action' => '/nhom/'.($group['slug']).'/tham-gia'])>
                        <input @class([$__VIEW_ID__ . '-scontent-222r1k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <button @class([$__VIEW_ID__ . '-scontent-222r1k112', 'y360-btn']) @attr(['type' => 'submit'])>Vào nhóm</button>
                    </form>
@endif
@endMarker('reactive', 'scontent-222r1')
                    @startMarker('reactive', 'scontent-222r2', ['stateKey' => ['isMember', 'isOwner'], 'type' => 'if'])
                    @if($isMember && !$isOwner)
<form @class([$__VIEW_ID__ . '-scontent-222r2k11']) @attr(['method' => 'post', 'action' => '/nhom/'.($group['slug']).'/tham-gia'])>
                        <input @class([$__VIEW_ID__ . '-scontent-222r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-222r2k112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . '-scontent-222r2k113', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Rời nhóm</button>
                    </form>
@endif
@endMarker('reactive', 'scontent-222r2')
                    @startMarker('reactive', 'scontent-222r3', ['stateKey' => ['canDeleteGroup'], 'type' => 'if'])
                    @if($canDeleteGroup)
<details @class([$__VIEW_ID__ . '-scontent-222r3k11'])>
                        <summary @class([$__VIEW_ID__ . '-scontent-222r3k111'])>Giải tán nhóm</summary>
                        <form @class([$__VIEW_ID__ . '-scontent-222r3k112']) @attr(['method' => 'post', 'action' => '/nhom/'.($group['slug'])])>
                            <input @class([$__VIEW_ID__ . '-scontent-222r3k1121']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . '-scontent-222r3k1122']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                            <p @class([$__VIEW_ID__ . '-scontent-222r3k1123'])>Mọi chủ đề và trả lời sẽ bị xóa hẳn.</p>
                            <button @class([$__VIEW_ID__ . '-scontent-222r3k1124', 'y360-btn', 'y360-btn-danger']) @attr(['type' => 'submit'])>Xác nhận giải tán</button>
                        </form>
                    </details>
@endif
@endMarker('reactive', 'scontent-222r3')
                </div>
            </div>
        </section>
        <section @class([$__VIEW_ID__ . '-scontent-3', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-31', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-311'])>Chủ đề (@startMarker('output', 'scontent-311o1'){{ count($topics) }}@endMarker('output', 'scontent-311o1'))</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-32', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-32r1', ['stateKey' => ['topics'], 'type' => 'if'])
                @if(count($topics) === 0)
<p @class([$__VIEW_ID__ . '-scontent-32r1k11'])>Chưa có chủ đề nào.</p>
@endif
@endMarker('reactive', 'scontent-32r1')
                @startMarker('reactive', 'scontent-32l2', ['stateKey' => ['topics'], 'type' => 'foreach'])
                @foreach($topics as $t)
<a @class([$__VIEW_ID__ . "-scontent-32l21-{$t['id']}", 'y360-activity']) @attr(['href' => $t['url']])>
                    <img @class([$__VIEW_ID__ . "-scontent-32l211-{$t['id']}"]) @attr(['src' => $t['avatar'], 'alt' => '', 'loading' => 'lazy'])>
                    <span @class([$__VIEW_ID__ . "-scontent-32l212-{$t['id']}"])><strong @class([$__VIEW_ID__ . "-scontent-32l2121-{$t['id']}"])>@startMarker('output', "scontent-32l2121o1-{$t['id']}"){{ $t['title'] }}@endMarker('output', "scontent-32l2121o1-{$t['id']}")</strong><small @class([$__VIEW_ID__ . "-scontent-32l2122-{$t['id']}"])>@startMarker('output', "scontent-32l2122o1-{$t['id']}"){{ $t['author'] }}@endMarker('output', "scontent-32l2122o1-{$t['id']}") · @startMarker('output', "scontent-32l2122o2-{$t['id']}"){{ $t['replies'] }}@endMarker('output', "scontent-32l2122o2-{$t['id']}") trả lời · @startMarker('output', "scontent-32l2122o3-{$t['id']}"){{ $t['time_label'] }}@endMarker('output', "scontent-32l2122o3-{$t['id']}")</small></span>
                </a>
@endforeach
@endMarker('reactive', 'scontent-32l2')
            </div>
        </section>
        @startMarker('reactive', 'scontent-r1', ['stateKey' => ['isMember'], 'type' => 'if'])
        @if($isMember)
<section @class([$__VIEW_ID__ . '-scontent-r1k11', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-r1k1111'])>Đăng chủ đề mới</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-r1k112', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-r1k112r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-r1k112r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-r1k112r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-r1k112r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-r1k112r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-r1k112r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-r1k112r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-r1k112r1')
                <form @class([$__VIEW_ID__ . '-scontent-r1k1121']) @attr(['method' => 'post', 'action' => '/nhom/'.($group['slug']).'/chu-de'])>
                    <input @class([$__VIEW_ID__ . '-scontent-r1k11211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11212', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-r1k112121']) @attr(['for' => 'topic-title'])>Tiêu đề</label><input @class([$__VIEW_ID__ . '-scontent-r1k112122', 'y360-input']) @attr(['id' => 'topic-title', 'name' => 'title', 'required' => true, 'maxlength' => '160'])></div>
                    <div @class([$__VIEW_ID__ . '-scontent-r1k11213', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-r1k112131']) @attr(['for' => 'topic-body'])>Nội dung</label><textarea @class([$__VIEW_ID__ . '-scontent-r1k112132', 'y360-textarea']) @attr(['id' => 'topic-body', 'name' => 'content', 'rows' => '5', 'required' => true, 'maxlength' => '5000'])></textarea></div>
                    <button @class([$__VIEW_ID__ . '-scontent-r1k11214', 'y360-btn']) @attr(['type' => 'submit'])>Đăng chủ đề</button>
                </form>
            </div>
        </section>
@endif
@endMarker('reactive', 'scontent-r1')
        @startMarker('reactive', 'scontent-r2', ['stateKey' => ['authUser'], 'type' => 'if'])
        @if(count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-r2k11'])><a @class([$__VIEW_ID__ . '-scontent-r2k111']) @attr(['href' => '/dang-nhap'])>Đăng nhập để vào nhóm →</a></p>
@endif
@endMarker('reactive', 'scontent-r2')
    @endblock
