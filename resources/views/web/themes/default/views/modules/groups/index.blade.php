@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $query =  '', $groups =  [], $myGroups =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Nhóm' . ' — ' . $__site['general']['website_name'])
    @section('meta:description', 'Nhóm blogger cùng sở thích: tham gia, mở chủ đề và trò chuyện.')
    @block('content')
        <nav @class([$__VIEW_ID__ . '-scontent-1', 'y360-subtabs']) @attr(['aria-label' => 'Mục trong Cộng đồng'])>
            <a @class([$__VIEW_ID__ . '-scontent-11', 'y360-tab-link']) @attr(['href' => '/cong-dong'])>Blog</a>
            <a @class([$__VIEW_ID__ . '-scontent-12', 'y360-tab-link', 'is-active']) @attr(['href' => '/nhom'])>Nhóm</a>
            <a @class([$__VIEW_ID__ . '-scontent-13', 'y360-tab-link']) @attr(['href' => '/danh-gia'])>Đánh giá</a>
        </nav>
        <div @class([$__VIEW_ID__ . '-scontent-2', 'y360-community'])>
            <section @class([$__VIEW_ID__ . '-scontent-21', 'y360-box'])>
                <div @class([$__VIEW_ID__ . '-scontent-211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-2111'])>Các nhóm</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-212', 'y360-box-body'])>
                    <form @class([$__VIEW_ID__ . '-scontent-2121', 'y360-inline-form']) @attr(['method' => 'get', 'action' => '/nhom', 'role' => 'search'])>
                        <input @class([$__VIEW_ID__ . '-scontent-21211', 'y360-input']) @attr(['type' => 'search', 'name' => 'q', 'value' => $query, 'maxlength' => '80', 'aria-label' => 'Tìm nhóm', 'placeholder' => 'Tìm nhóm theo tên'])>
                        <button @class([$__VIEW_ID__ . '-scontent-21212', 'y360-btn']) @attr(['type' => 'submit'])>Tìm</button>
                    </form>
                    @startMarker('reactive', 'scontent-212r1', ['stateKey' => ['groups'], 'type' => 'if'])
                    @if(count($groups) === 0)
<p @class([$__VIEW_ID__ . '-scontent-212r1k11'])>Chưa có nhóm nào.</p>
@endif
@endMarker('reactive', 'scontent-212r1')
                    @startMarker('reactive', 'scontent-212l2', ['stateKey' => ['groups'], 'type' => 'foreach'])
                    @foreach($groups as $g)
<div @class([$__VIEW_ID__ . "-scontent-212l21-{$g['slug']}", 'y360-notice'])>
                        <strong @class([$__VIEW_ID__ . "-scontent-212l211-{$g['slug']}"])><a @class([$__VIEW_ID__ . "-scontent-212l2111-{$g['slug']}"]) @attr(['href' => $g['url']])>@startMarker('output', "scontent-212l2111o1-{$g['slug']}"){{ $g['name'] }}@endMarker('output', "scontent-212l2111o1-{$g['slug']}")</a></strong>
                        @startMarker('reactive', "scontent-212l21r1-{$g['slug']}", ['stateKey' => [], 'type' => 'if'])
                        @if($g['description'] !== '')
<p @class([$__VIEW_ID__ . "-scontent-212l21r1k11-{$g['slug']}"])>@startMarker('output', "scontent-212l21r1k11o1-{$g['slug']}"){{ $g['description'] }}@endMarker('output', "scontent-212l21r1k11o1-{$g['slug']}")</p>
@endif
@endMarker('reactive', "scontent-212l21r1-{$g['slug']}")
                        <small @class([$__VIEW_ID__ . "-scontent-212l212-{$g['slug']}"])>@startMarker('output', "scontent-212l212o1-{$g['slug']}"){{ $g['members'] }}@endMarker('output', "scontent-212l212o1-{$g['slug']}") thành viên · @startMarker('output', "scontent-212l212o2-{$g['slug']}"){{ $g['topic_count'] }}@endMarker('output', "scontent-212l212o2-{$g['slug']}") chủ đề</small>
                    </div>
@endforeach
@endMarker('reactive', 'scontent-212l2')
                </div>
            </section>
            <aside @class([$__VIEW_ID__ . '-scontent-22'])>
                @startMarker('reactive', 'scontent-22r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                @if(count($authUser) > 0)
<section @class([$__VIEW_ID__ . '-scontent-22r1k11', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-22r1k111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-22r1k1111'])>Nhóm của tôi</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-22r1k112', 'y360-box-body'])>
                        @startMarker('reactive', 'scontent-22r1k112r1', ['stateKey' => ['myGroups'], 'type' => 'if'])
                        @if(count($myGroups) === 0)
<p @class([$__VIEW_ID__ . '-scontent-22r1k112r1k11'])>Bạn chưa vào nhóm nào.</p>
@endif
@endMarker('reactive', 'scontent-22r1k112r1')
                        @startMarker('reactive', 'scontent-22r1k112l2', ['stateKey' => ['myGroups'], 'type' => 'foreach'])
                        @foreach($myGroups as $m)
<div @class([$__VIEW_ID__ . "-scontent-22r1k112l21-{$m['slug']}", 'y360-notice'])><a @class([$__VIEW_ID__ . "-scontent-22r1k112l211-{$m['slug']}"]) @attr(['href' => $m['url']])>@startMarker('output', "scontent-22r1k112l211o1-{$m['slug']}"){{ $m['name'] }}@endMarker('output', "scontent-22r1k112l211o1-{$m['slug']}")</a></div>
@endforeach
@endMarker('reactive', 'scontent-22r1k112l2')
                    </div>
                </section>
@endif
@endMarker('reactive', 'scontent-22r1')
                <section @class([$__VIEW_ID__ . '-scontent-221', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-2211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-22111'])>Lập nhóm mới</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-2212', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-2212r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-2212r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-2212r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-2212r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-2212r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-2212r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-2212r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-2212r1')
                        @startMarker('reactive', 'scontent-2212r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<form @class([$__VIEW_ID__ . '-scontent-2212r2k11']) @attr(['method' => 'post', 'action' => '/nhom'])>
                            <input @class([$__VIEW_ID__ . '-scontent-2212r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-2212r2k112', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-2212r2k1121']) @attr(['for' => 'group-name'])>Tên nhóm</label><input @class([$__VIEW_ID__ . '-scontent-2212r2k1122', 'y360-input']) @attr(['id' => 'group-name', 'name' => 'name', 'required' => true, 'minlength' => '3', 'maxlength' => '80'])></div>
                            <div @class([$__VIEW_ID__ . '-scontent-2212r2k113', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-2212r2k1131']) @attr(['for' => 'group-desc'])>Giới thiệu</label><textarea @class([$__VIEW_ID__ . '-scontent-2212r2k1132', 'y360-textarea']) @attr(['id' => 'group-desc', 'name' => 'description', 'rows' => '3', 'maxlength' => '500'])></textarea></div>
                            <button @class([$__VIEW_ID__ . '-scontent-2212r2k114', 'y360-btn']) @attr(['type' => 'submit'])>Lập nhóm</button>
                        </form>
@endif
@endMarker('reactive', 'scontent-2212r2')
                        @startMarker('reactive', 'scontent-2212r3', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-2212r3k11'])><a @class([$__VIEW_ID__ . '-scontent-2212r3k111']) @attr(['href' => '/dang-nhap'])>Đăng nhập để lập nhóm →</a></p>
@endif
@endMarker('reactive', 'scontent-2212r3')
                    </div>
                </section>
            </aside>
        </div>
    @endblock
