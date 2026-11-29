@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $blast =  [], $owner =  [], $replies =  [], $canReply =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Blast — ' . $__site['general']['website_name'])
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box']) @attr(['style' => 'max-width:640px;margin:0 auto 10px;'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-111'])>Blast của @startMarker('output', 'scontent-111o1'){{ $owner['name'] }}@endMarker('output', 'scontent-111o1')</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'y360-activity'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1211']) @attr(['href' => $owner['url']])><img @class([$__VIEW_ID__ . '-scontent-12111']) @attr(['src' => $owner['avatar'], 'alt' => $owner['name']])></a>
                    <span @class([$__VIEW_ID__ . '-scontent-1212'])>
                        <span @class([$__VIEW_ID__ . '-scontent-12121', 'y360-badge'])>@startMarker('output', 'scontent-12121o1'){{ $blast['mood_symbol'] }}@endMarker('output', 'scontent-12121o1') @startMarker('output', 'scontent-12121o2'){{ $blast['mood_label'] }}@endMarker('output', 'scontent-12121o2')</span>
                        @startMarker('output', 'scontent-1212o1'){{ $blast['symbol'] }}@endMarker('output', 'scontent-1212o1') <span @class([$__VIEW_ID__ . '-scontent-12122'])>@startMarker('output', 'scontent-12122o1'){!! $blast['content_html'] !!}@endMarker('output', 'scontent-12122o1')</span>
                        <small @class([$__VIEW_ID__ . '-scontent-12123'])>@startMarker('output', 'scontent-12123o1'){{ $blast['created_label'] }}@endMarker('output', 'scontent-12123o1')</small>
                        @startMarker('reactive', 'scontent-1212r1', ['stateKey' => ['blast'], 'type' => 'if'])
                        @if($blast['link'] !== '')
<small @class([$__VIEW_ID__ . '-scontent-1212r1k11'])><a @class([$__VIEW_ID__ . '-scontent-1212r1k111']) @attr(['href' => $blast['link'], 'target' => '_blank', 'rel' => 'noopener noreferrer'])>@startMarker('output', 'scontent-1212r1k111o1'){{ $blast['link'] }}@endMarker('output', 'scontent-1212r1k111o1')</a></small>
@endif
@endMarker('reactive', 'scontent-1212r1')
                    </span>
                </div>
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-scontent-2', 'y360-box']) @attr(['style' => 'max-width:640px;margin:0 auto;'])>
            <div @class([$__VIEW_ID__ . '-scontent-21', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-211'])>Trả lời (@startMarker('output', 'scontent-211o1'){{ count($replies) }}@endMarker('output', 'scontent-211o1'))</span></div>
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
                @startMarker('reactive', 'scontent-22r2', ['stateKey' => ['replies'], 'type' => 'if'])
                @if(count($replies) === 0)
<p @class([$__VIEW_ID__ . '-scontent-22r2k11'])>Chưa có ai trả lời.</p>
@endif
@endMarker('reactive', 'scontent-22r2')
                @startMarker('reactive', 'scontent-22l3', ['stateKey' => ['replies'], 'type' => 'foreach'])
                @foreach($replies as $r)
<div @class([$__VIEW_ID__ . "-scontent-22l31-{$r['id']}", 'y360-activity'])>
                    <a @class([$__VIEW_ID__ . "-scontent-22l311-{$r['id']}"]) @attr(['href' => $r['url']])><img @class([$__VIEW_ID__ . "-scontent-22l3111-{$r['id']}"]) @attr(['src' => $r['avatar'], 'alt' => $r['name']])></a>
                    <span @class([$__VIEW_ID__ . "-scontent-22l312-{$r['id']}"]) @attr(['style' => 'flex:1;'])>
                        <strong @class([$__VIEW_ID__ . "-scontent-22l3121-{$r['id']}"])><a @class([$__VIEW_ID__ . "-scontent-22l31211-{$r['id']}"]) @attr(['href' => $r['url']])>@startMarker('output', "scontent-22l31211o1-{$r['id']}"){{ $r['name'] }}@endMarker('output', "scontent-22l31211o1-{$r['id']}")</a></strong> <span @class([$__VIEW_ID__ . "-scontent-22l3122-{$r['id']}"])>@startMarker('output', "scontent-22l3122o1-{$r['id']}"){!! $r['content_html'] !!}@endMarker('output', "scontent-22l3122o1-{$r['id']}")</span>
                        <small @class([$__VIEW_ID__ . "-scontent-22l3123-{$r['id']}"])>@startMarker('output', "scontent-22l3123o1-{$r['id']}"){{ $r['time_label'] }}@endMarker('output', "scontent-22l3123o1-{$r['id']}")</small>
                    </span>
                    @startMarker('reactive', "scontent-22l31r1-{$r['id']}", ['stateKey' => [], 'type' => 'if'])
                    @if($r['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-22l31r1k11-{$r['id']}"]) @attr(['method' => 'post', 'action' => '/blast-tra-loi/'.($r['id'])])>
                        <input @class([$__VIEW_ID__ . "-scontent-22l31r1k111-{$r['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . "-scontent-22l31r1k112-{$r['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                        <button @class([$__VIEW_ID__ . "-scontent-22l31r1k113-{$r['id']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Xóa</button>
                    </form>
@endif
@endMarker('reactive', "scontent-22l31r1-{$r['id']}")
                </div>
@endforeach
@endMarker('reactive', 'scontent-22l3')
                @startMarker('reactive', 'scontent-22r4', ['stateKey' => ['canReply'], 'type' => 'if'])
                @if($canReply)
<form @class([$__VIEW_ID__ . '-scontent-22r4k11']) @attr(['method' => 'post', 'action' => '/blast/'.($blast['id']).'/tra-loi', 'style' => 'margin-top:10px;'])>
                    <input @class([$__VIEW_ID__ . '-scontent-22r4k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    <div @class([$__VIEW_ID__ . '-scontent-22r4k112', 'y360-field'])>
                        <textarea @class([$__VIEW_ID__ . '-scontent-22r4k1121', 'y360-textarea']) @attr(['name' => 'content', 'rows' => '2', 'maxlength' => '300', 'required' => true, 'aria-label' => 'Câu trả lời', 'placeholder' => 'Viết câu trả lời…'])></textarea>
                    </div>
                    <button @class([$__VIEW_ID__ . '-scontent-22r4k113', 'y360-btn']) @attr(['type' => 'submit'])>Trả lời</button>
                </form>
@endif
@endMarker('reactive', 'scontent-22r4')
                @startMarker('reactive', 'scontent-22r5', ['stateKey' => ['authUser'], 'type' => 'if'])
                @if(count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-22r5k11'])><a @class([$__VIEW_ID__ . '-scontent-22r5k111']) @attr(['href' => '/dang-nhap'])>Đăng nhập để trả lời →</a></p>
@endif
@endMarker('reactive', 'scontent-22r5')
            </div>
        </section>
    @endblock
