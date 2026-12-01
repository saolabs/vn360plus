@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $notices =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Thông báo — ' . $__site['general']['website_name'])
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box']) @attr(['style' => 'max-width:640px;margin:0 auto;'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-111'])>Thông báo</span></div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-12r1', ['stateKey' => ['notices'], 'type' => 'if'])
                @if(count($notices) === 0)
<p @class([$__VIEW_ID__ . '-scontent-12r1k11'])>Chưa có thông báo nào.</p>
@endif
@endMarker('reactive', 'scontent-12r1')
                @startMarker('reactive', 'scontent-12l2', ['stateKey' => ['notices'], 'type' => 'foreach'])
                @foreach($notices as $n)
<a @class([$__VIEW_ID__ . "-scontent-12l21-{$n['key']}", 'y360-activity', ($n['new'] ? 'is-new' : '')]) @attr(['href' => $n['url']])>
                    <img @class([$__VIEW_ID__ . "-scontent-12l211-{$n['key']}"]) @attr(['src' => $n['avatar'], 'alt' => '', 'loading' => 'lazy'])>
                    <span @class([$__VIEW_ID__ . "-scontent-12l212-{$n['key']}"])><strong @class([$__VIEW_ID__ . "-scontent-12l2121-{$n['key']}"])>@startMarker('output', "scontent-12l2121o1-{$n['key']}"){{ $n['who'] }}@endMarker('output', "scontent-12l2121o1-{$n['key']}")</strong> @startMarker('output', "scontent-12l212o1-{$n['key']}"){{ $n['action'] }}@endMarker('output', "scontent-12l212o1-{$n['key']}")
@startMarker('reactive', "scontent-12l212r1-{$n['key']}", ['stateKey' => [], 'type' => 'if'])
@if($n['new'])
<span @class([$__VIEW_ID__ . "-scontent-12l212r1k11-{$n['key']}", 'y360-badge'])>Mới</span>
@endif
@endMarker('reactive', "scontent-12l212r1-{$n['key']}")
<small @class([$__VIEW_ID__ . "-scontent-12l2122-{$n['key']}"])>@startMarker('output', "scontent-12l2122o1-{$n['key']}"){!! $n['text_html'] !!}@endMarker('output', "scontent-12l2122o1-{$n['key']}")</small><small @class([$__VIEW_ID__ . "-scontent-12l2123-{$n['key']}"])>@startMarker('output', "scontent-12l2123o1-{$n['key']}"){{ $n['time_label'] }}@endMarker('output', "scontent-12l2123o1-{$n['key']}")</small></span>
                </a>
@endforeach
@endMarker('reactive', 'scontent-12l2')
            </div>
        </section>
    @endblock
