@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $pageTitle =  'Tải về', $item =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', $pageTitle . ' — ' . $__site['general']['website_name'])
    @section('meta:description', $item['description'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-downloads'])>
            <p @class([$__VIEW_ID__ . '-scontent-11'])><a @class([$__VIEW_ID__ . '-scontent-111']) @attr(['href' => '/tai-ve'])>« Tất cả phần mềm</a></p>

            <section @class([$__VIEW_ID__ . '-scontent-12', 'y360-box', 'y360-legal'])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-1211'])>@startMarker('output', 'scontent-1211o1'){{ $item['name'] }}@endMarker('output', 'scontent-1211o1') @startMarker('output', 'scontent-1211o2'){{ $item['version'] }}@endMarker('output', 'scontent-1211o2')</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-box-body'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1221', 'y360-dl-hero'])>
                        <img @class([$__VIEW_ID__ . '-scontent-12211', 'y360-dl-icon']) @attr(['src' => $item['icon'], 'alt' => '', 'width' => '96', 'height' => '96'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12212'])>
                            <p @class([$__VIEW_ID__ . '-scontent-122121'])>@startMarker('output', 'scontent-122121o1'){{ $item['description'] }}@endMarker('output', 'scontent-122121o1')</p>
                            <div @class([$__VIEW_ID__ . '-scontent-122122', 'y360-dl-actions'])>
                                @startMarker('reactive', 'scontent-122122l1', ['stateKey' => ['item'], 'type' => 'foreach'])
                                @foreach($item['quick'] as $file)
<a @class([$__VIEW_ID__ . "-scontent-122122l11-{$file['name']}", 'y360-dl-button']) @attr(['href' => $file['url'], 'download' => true])>
                                    <svg @class([$__VIEW_ID__ . "-scontent-122122l111-{$file['name']}"]) @attr(['viewBox' => '0 0 24 24', 'width' => '22', 'height' => '22', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . "-scontent-122122l1111-{$file['name']}"]) @attr(['d' => 'M12 3v12m-5-5 5 5 5-5M4 20h16', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '2.5', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round']) /></svg>
                                    <span @class([$__VIEW_ID__ . "-scontent-122122l112-{$file['name']}"])><strong @class([$__VIEW_ID__ . "-scontent-122122l1121-{$file['name']}"])>Tải cho @startMarker('output', "scontent-122122l1121o1-{$file['name']}"){{ $file['platform'] }}@endMarker('output', "scontent-122122l1121o1-{$file['name']}")</strong><small @class([$__VIEW_ID__ . "-scontent-122122l1122-{$file['name']}"])>@startMarker('output', "scontent-122122l1122o1-{$file['name']}"){{ $file['label'] }}@endMarker('output', "scontent-122122l1122o1-{$file['name']}") · @startMarker('output', "scontent-122122l1122o2-{$file['name']}"){{ $file['size'] }}@endMarker('output', "scontent-122122l1122o2-{$file['name']}")</small></span>
                                </a>
@endforeach
@endMarker('reactive', 'scontent-122122l1')
                            </div>
                        </div>
                    </div>
                    <h2 @class([$__VIEW_ID__ . '-scontent-1222'])>Giới thiệu</h2>
                    <ul @class([$__VIEW_ID__ . '-scontent-1223'])>
                        @startMarker('reactive', 'scontent-1223l1', ['stateKey' => ['item'], 'type' => 'foreach'])
                        @foreach($item['features'] as $feature)
<li @class([$__VIEW_ID__ . "-scontent-1223l11-{$loop->index}"])>@startMarker('output', "scontent-1223l11o1-{$loop->index}"){{ $feature }}@endMarker('output', "scontent-1223l11o1-{$loop->index}")</li>
@endforeach
@endMarker('reactive', 'scontent-1223l1')
                    </ul>
                    @startMarker('reactive', 'scontent-122r1', ['stateKey' => ['item'], 'type' => 'if'])
                    @if(count($item['screenshots']) > 0)
<div @class([$__VIEW_ID__ . '-scontent-122r1k11', 'y360-dl-shots'])>
                        @startMarker('reactive', 'scontent-122r1k11l1', ['stateKey' => ['item'], 'type' => 'foreach'])
                        @foreach($item['screenshots'] as $shot)
<img @class([$__VIEW_ID__ . "-scontent-122r1k11l11-{$shot['src']}"]) @attr(['src' => $shot['src'], 'alt' => $shot['alt'], 'loading' => 'lazy'])>
@endforeach
@endMarker('reactive', 'scontent-122r1k11l1')
                    </div>
@endif
@endMarker('reactive', 'scontent-122r1')
                    <h2 @class([$__VIEW_ID__ . '-scontent-1224'])>Bắt đầu sử dụng</h2>
                    <ol @class([$__VIEW_ID__ . '-scontent-1225'])>
                        @startMarker('reactive', 'scontent-1225l1', ['stateKey' => ['item'], 'type' => 'foreach'])
                        @foreach($item['usage'] as $step)
<li @class([$__VIEW_ID__ . "-scontent-1225l11-{$loop->index}"])>@startMarker('output', "scontent-1225l11o1-{$loop->index}"){{ $step }}@endMarker('output', "scontent-1225l11o1-{$loop->index}")</li>
@endforeach
@endMarker('reactive', 'scontent-1225l1')
                    </ol>
                    <p @class([$__VIEW_ID__ . '-scontent-1226'])><em @class([$__VIEW_ID__ . '-scontent-12261'])>@startMarker('output', 'scontent-12261o1'){{ $item['notes'] }}@endMarker('output', 'scontent-12261o1')</em></p>
                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-scontent-13', 'y360-box', 'y360-legal'])>
                <div @class([$__VIEW_ID__ . '-scontent-131', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-1311'])>Tải về và cài đặt</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-132', 'y360-box-body'])>
                    @startMarker('reactive', 'scontent-132r1', ['stateKey' => ['item'], 'type' => 'if'])
                    @if(count($item['files']) === 0)
<p @class([$__VIEW_ID__ . '-scontent-132r1k11'])>Bộ cài chưa có trên máy chủ này. Bạn tải ở <a @class([$__VIEW_ID__ . '-scontent-132r1k111']) @attr(['href' => $item['releases'], 'target' => '_blank', 'rel' => 'noopener'])>trang phiên bản trên GitHub</a>.</p>
@endif
@endMarker('reactive', 'scontent-132r1')
                    @startMarker('reactive', 'scontent-132l2', ['stateKey' => ['item'], 'type' => 'foreach'])
                    @foreach($item['platforms'] as $platform)
<div @class([$__VIEW_ID__ . "-scontent-132l21-{$platform['os']}", 'y360-dl-platform'])>
                        <h2 @class([$__VIEW_ID__ . "-scontent-132l211-{$platform['os']}"])>@startMarker('output', "scontent-132l211o1-{$platform['os']}"){{ $platform['name'] }}@endMarker('output', "scontent-132l211o1-{$platform['os']}") 
@startMarker('reactive', "scontent-132l211r1-{$platform['os']}", ['stateKey' => [], 'type' => 'if'])
@if($platform['current'])
<span @class([$__VIEW_ID__ . "-scontent-132l211r1k11-{$platform['os']}", 'y360-dl-current'])>Máy của bạn</span>
@endif
@endMarker('reactive', "scontent-132l211r1-{$platform['os']}")
</h2>
                        @startMarker('reactive', "scontent-132l21r1-{$platform['os']}", ['stateKey' => [], 'type' => 'if'])
                        @if(count($platform['files']) > 0)
<table @class([$__VIEW_ID__ . "-scontent-132l21r1k11-{$platform['os']}"])>
                            <tbody @class([$__VIEW_ID__ . "-scontent-132l21r1k111-{$platform['os']}"])>
                                @foreach($platform['files'] as $file)
<tr @class([$__VIEW_ID__ . "-scontent-132l21r1k111l11-{$platform['os']}-{$file['name']}"])>
                                    <td @class([$__VIEW_ID__ . "-scontent-132l21r1k111l111-{$platform['os']}-{$file['name']}"])>@startMarker('output', "scontent-132l21r1k111l111o1-{$platform['os']}-{$file['name']}"){{ $file['label'] }}@endMarker('output', "scontent-132l21r1k111l111o1-{$platform['os']}-{$file['name']}")<small @class([$__VIEW_ID__ . "-scontent-132l21r1k111l1111-{$platform['os']}-{$file['name']}"])>@startMarker('output', "scontent-132l21r1k111l1111o1-{$platform['os']}-{$file['name']}"){{ $file['name'] }}@endMarker('output', "scontent-132l21r1k111l1111o1-{$platform['os']}-{$file['name']}")</small><small @class([$__VIEW_ID__ . "-scontent-132l21r1k111l1112-{$platform['os']}-{$file['name']}"])>SHA-256: @startMarker('output', "scontent-132l21r1k111l1112o1-{$platform['os']}-{$file['name']}"){{ $file['sha256'] }}@endMarker('output', "scontent-132l21r1k111l1112o1-{$platform['os']}-{$file['name']}")</small></td>
                                    <td @class([$__VIEW_ID__ . "-scontent-132l21r1k111l112-{$platform['os']}-{$file['name']}"])><a @class([$__VIEW_ID__ . "-scontent-132l21r1k111l1121-{$platform['os']}-{$file['name']}"]) @attr(['href' => $file['url'], 'download' => true])>Tải về (@startMarker('output', "scontent-132l21r1k111l1121o1-{$platform['os']}-{$file['name']}"){{ $file['size'] }}@endMarker('output', "scontent-132l21r1k111l1121o1-{$platform['os']}-{$file['name']}"))</a></td>
                                </tr>
@endforeach
                            </tbody>
                        </table>
@endif
@endMarker('reactive', "scontent-132l21r1-{$platform['os']}")
                        <ol @class([$__VIEW_ID__ . "-scontent-132l212-{$platform['os']}"])>
                            @foreach($platform['steps'] as $step)
<li @class([$__VIEW_ID__ . "-scontent-132l212l11-{$platform['os']}-{$loop->index}"])>@startMarker('output', "scontent-132l212l11o1-{$platform['os']}-{$loop->index}"){{ $step }}@endMarker('output', "scontent-132l212l11o1-{$platform['os']}-{$loop->index}")</li>
@endforeach
                        </ol>
                        @startMarker('reactive', "scontent-132l21r2-{$platform['os']}", ['stateKey' => [], 'type' => 'if'])
                        @if(count($platform['files']) > 0)
<div @class([$__VIEW_ID__ . "-scontent-132l21r2k11-{$platform['os']}"])>
                            <p @class([$__VIEW_ID__ . "-scontent-132l21r2k111-{$platform['os']}"])>Hoặc cài bằng một lệnh, dán vào @startMarker('output', "scontent-132l21r2k111o1-{$platform['os']}"){{ $platform['terminal'] }}@endMarker('output', "scontent-132l21r2k111o1-{$platform['os']}"):</p>
                            <pre @class([$__VIEW_ID__ . "-scontent-132l21r2k112-{$platform['os']}"])><code @class([$__VIEW_ID__ . "-scontent-132l21r2k1121-{$platform['os']}"])>@startMarker('output', "scontent-132l21r2k1121o1-{$platform['os']}"){{ $platform['command'] }}@endMarker('output', "scontent-132l21r2k1121o1-{$platform['os']}")</code></pre>
                        </div>
@endif
@endMarker('reactive', "scontent-132l21r2-{$platform['os']}")
                    </div>
@endforeach
@endMarker('reactive', 'scontent-132l2')
                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-scontent-14', 'y360-box', 'y360-legal'])>
                <div @class([$__VIEW_ID__ . '-scontent-141', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-1411'])>Cách tải khác</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-142', 'y360-box-body'])>
                    <ul @class([$__VIEW_ID__ . '-scontent-1421'])>
                        <li @class([$__VIEW_ID__ . '-scontent-14211'])><a @class([$__VIEW_ID__ . '-scontent-142111']) @attr(['href' => $item['releases'], 'target' => '_blank', 'rel' => 'noopener'])>Mọi phiên bản trên GitHub</a>, gồm cả các bản cũ.</li>
                        <li @class([$__VIEW_ID__ . '-scontent-14212'])><a @class([$__VIEW_ID__ . '-scontent-142121']) @attr(['href' => $item['github'], 'target' => '_blank', 'rel' => 'noopener'])>Mã nguồn trên GitHub</a> nếu muốn tự dựng.</li>
                        <li @class([$__VIEW_ID__ . '-scontent-14213'])>Lệnh cài kiểm mã SHA-256 trước khi cài, nên macOS không chặn bằng Gatekeeper. Chỉ chạy lệnh lấy từ trang này; bạn có thể đọc trước <a @class([$__VIEW_ID__ . '-scontent-142131']) @attr(['href' => '/install.sh', 'download' => true])>install.sh</a> hoặc <a @class([$__VIEW_ID__ . '-scontent-142132']) @attr(['href' => '/install.ps1', 'download' => true])>install.ps1</a>.</li>
                    </ul>
                </div>
            </section>
        </div>
    @endblock
