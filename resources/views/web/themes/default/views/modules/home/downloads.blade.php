@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $apps =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Tải về — ' . $__site['general']['website_name'])
    @section('meta:description', 'Tải Buzz! Messenger và Retro Browser cho macOS, Windows và Linux.')
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-downloads', 'y360-dl-grid'])>
            @startMarker('reactive', 'scontent-1l1', ['stateKey' => ['apps'], 'type' => 'foreach'])
            @foreach($apps as $app)
<section @class([$__VIEW_ID__ . "-scontent-1l11-{$app['slug']}", 'y360-box', 'y360-legal'])>
                <div @class([$__VIEW_ID__ . "-scontent-1l111-{$app['slug']}", 'y360-box-head'])><span @class([$__VIEW_ID__ . "-scontent-1l1111-{$app['slug']}"])>@startMarker('output', "scontent-1l1111o1-{$app['slug']}"){{ $app['name'] }}@endMarker('output', "scontent-1l1111o1-{$app['slug']}")</span></div>
                <div @class([$__VIEW_ID__ . "-scontent-1l112-{$app['slug']}", 'y360-box-body', 'y360-dl-card'])>
                    <img @class([$__VIEW_ID__ . "-scontent-1l1121-{$app['slug']}", 'y360-dl-icon']) @attr(['src' => $app['icon'], 'alt' => '', 'width' => '96', 'height' => '96'])>
                    @startMarker('reactive', "scontent-1l112r1-{$app['slug']}", ['stateKey' => [], 'type' => 'if'])
                    @if($app['version'] !== '')
<p @class([$__VIEW_ID__ . "-scontent-1l112r1k11-{$app['slug']}", 'y360-dl-meta'])>Phiên bản @startMarker('output', "scontent-1l112r1k11o1-{$app['slug']}"){{ $app['version'] }}@endMarker('output', "scontent-1l112r1k11o1-{$app['slug']}")</p>
@endif
@endMarker('reactive', "scontent-1l112r1-{$app['slug']}")
                    <p @class([$__VIEW_ID__ . "-scontent-1l1122-{$app['slug']}", 'y360-dl-desc'])>@startMarker('output', "scontent-1l1122o1-{$app['slug']}"){{ $app['description'] }}@endMarker('output', "scontent-1l1122o1-{$app['slug']}")</p>
                    <div @class([$__VIEW_ID__ . "-scontent-1l1123-{$app['slug']}", 'y360-dl-actions'])>
                        @foreach($app['quick'] as $file)
<a @class([$__VIEW_ID__ . "-scontent-1l1123l11-{$app['slug']}-{$file['name']}", 'y360-dl-button']) @attr(['href' => $file['url'], 'download' => true])>
                            <svg @class([$__VIEW_ID__ . "-scontent-1l1123l111-{$app['slug']}-{$file['name']}"]) @attr(['viewBox' => '0 0 24 24', 'width' => '22', 'height' => '22', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . "-scontent-1l1123l1111-{$app['slug']}-{$file['name']}"]) @attr(['d' => 'M12 3v12m-5-5 5 5 5-5M4 20h16', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '2.5', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round']) /></svg>
                            <span @class([$__VIEW_ID__ . "-scontent-1l1123l112-{$app['slug']}-{$file['name']}"])><strong @class([$__VIEW_ID__ . "-scontent-1l1123l1121-{$app['slug']}-{$file['name']}"])>Tải cho @startMarker('output', "scontent-1l1123l1121o1-{$app['slug']}-{$file['name']}"){{ $file['platform'] }}@endMarker('output', "scontent-1l1123l1121o1-{$app['slug']}-{$file['name']}")</strong><small @class([$__VIEW_ID__ . "-scontent-1l1123l1122-{$app['slug']}-{$file['name']}"])>@startMarker('output', "scontent-1l1123l1122o1-{$app['slug']}-{$file['name']}"){{ $file['label'] }}@endMarker('output', "scontent-1l1123l1122o1-{$app['slug']}-{$file['name']}") · @startMarker('output', "scontent-1l1123l1122o2-{$app['slug']}-{$file['name']}"){{ $file['size'] }}@endMarker('output', "scontent-1l1123l1122o2-{$app['slug']}-{$file['name']}")</small></span>
                        </a>
@endforeach
                        @startMarker('reactive', "scontent-1l1123r2-{$app['slug']}", ['stateKey' => [], 'type' => 'if'])
                        @if(count($app['quick']) === 0)
<a @class([$__VIEW_ID__ . "-scontent-1l1123r2k11-{$app['slug']}", 'y360-dl-button']) @attr(['href' => $app['releases'], 'target' => '_blank', 'rel' => 'noopener'])>
                            <span @class([$__VIEW_ID__ . "-scontent-1l1123r2k111-{$app['slug']}"])><strong @class([$__VIEW_ID__ . "-scontent-1l1123r2k1111-{$app['slug']}"])>Tải trên GitHub</strong><small @class([$__VIEW_ID__ . "-scontent-1l1123r2k1112-{$app['slug']}"])>Bộ cài chưa có trên máy chủ này</small></span>
                        </a>
@endif
@endMarker('reactive', "scontent-1l1123r2-{$app['slug']}")
                    </div>
                    <p @class([$__VIEW_ID__ . "-scontent-1l1124-{$app['slug']}"])><a @class([$__VIEW_ID__ . "-scontent-1l11241-{$app['slug']}", 'y360-dl-more']) @attr(['href' => $app['url']])>Giới thiệu, hướng dẫn và các bản khác »</a></p>
                </div>
            </section>
@endforeach
@endMarker('reactive', 'scontent-1l1')
        </div>
    @endblock
