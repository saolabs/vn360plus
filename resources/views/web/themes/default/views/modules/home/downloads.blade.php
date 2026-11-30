@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $apps =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Tải về — ' . $__site['general']['website_name'])
    @section('meta:description', 'Tải Buzz! Messenger và Retro Browser cho macOS, Windows và Linux.')
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-downloads'])>
            @startMarker('reactive', 'scontent-1l1', ['stateKey' => ['apps'], 'type' => 'foreach'])
            @foreach($apps as $app)
<section @class([$__VIEW_ID__ . "-scontent-1l11-{$app['slug']}", 'y360-box', 'y360-legal']) @attr(['id' => $app['slug']])>
                <div @class([$__VIEW_ID__ . "-scontent-1l111-{$app['slug']}", 'y360-box-head'])><span @class([$__VIEW_ID__ . "-scontent-1l1111-{$app['slug']}"])>@startMarker('output', "scontent-1l1111o1-{$app['slug']}"){{ $app['name'] }}@endMarker('output', "scontent-1l1111o1-{$app['slug']}") @startMarker('output', "scontent-1l1111o2-{$app['slug']}"){{ $app['version'] }}@endMarker('output', "scontent-1l1111o2-{$app['slug']}")</span></div>
                <div @class([$__VIEW_ID__ . "-scontent-1l112-{$app['slug']}", 'y360-box-body'])>
                    <p @class([$__VIEW_ID__ . "-scontent-1l1121-{$app['slug']}"])>@startMarker('output', "scontent-1l1121o1-{$app['slug']}"){{ $app['description'] }}@endMarker('output', "scontent-1l1121o1-{$app['slug']}")</p>
                    <p @class([$__VIEW_ID__ . "-scontent-1l1122-{$app['slug']}"])>
                        <a @class([$__VIEW_ID__ . "-scontent-1l11221-{$app['slug']}"]) @attr(['href' => $app['github'], 'target' => '_blank', 'rel' => 'noopener'])>Mã nguồn trên GitHub</a> ·
                        <a @class([$__VIEW_ID__ . "-scontent-1l11222-{$app['slug']}"]) @attr(['href' => $app['releases'], 'target' => '_blank', 'rel' => 'noopener'])>Mọi phiên bản trên GitHub</a>
                    </p>

                    <div @class([$__VIEW_ID__ . "-scontent-1l1123-{$app['slug']}", 'y360-dl-block'])>
                    <h2 @class([$__VIEW_ID__ . "-scontent-1l11231-{$app['slug']}"])>Tải từ VN 360plus</h2>
                    @startMarker('reactive', "scontent-1l1123r1-{$app['slug']}", ['stateKey' => [], 'type' => 'if'])
                    @if(count($app['files']) === 0)
<p @class([$__VIEW_ID__ . "-scontent-1l1123r1k11-{$app['slug']}"])>Bộ cài chưa có trên máy chủ này. Bạn tải ở trang phiên bản trên GitHub.</p>
                    @else
<table @class([$__VIEW_ID__ . "-scontent-1l1123r1k21-{$app['slug']}"])>
                        <tbody @class([$__VIEW_ID__ . "-scontent-1l1123r1k211-{$app['slug']}"])>
                            @foreach($app['files'] as $file)
<tr @class([$__VIEW_ID__ . "-scontent-1l1123r1k211l11-{$app['slug']}-{$file['name']}"])>
                                <td @class([$__VIEW_ID__ . "-scontent-1l1123r1k211l111-{$app['slug']}-{$file['name']}"])>@startMarker('output', "scontent-1l1123r1k211l111o1-{$app['slug']}-{$file['name']}"){{ $file['label'] }}@endMarker('output', "scontent-1l1123r1k211l111o1-{$app['slug']}-{$file['name']}")</td>
                                <td @class([$__VIEW_ID__ . "-scontent-1l1123r1k211l112-{$app['slug']}-{$file['name']}"])><a @class([$__VIEW_ID__ . "-scontent-1l1123r1k211l1121-{$app['slug']}-{$file['name']}"]) @attr(['href' => $file['url'], 'download' => true])>Tải về (@startMarker('output', "scontent-1l1123r1k211l1121o1-{$app['slug']}-{$file['name']}"){{ $file['size'] }}@endMarker('output', "scontent-1l1123r1k211l1121o1-{$app['slug']}-{$file['name']}"))</a></td>
                            </tr>
@endforeach
                        </tbody>
                    </table>
@endif
@endMarker('reactive', "scontent-1l1123r1-{$app['slug']}")
                    </div>

                    @startMarker('reactive', "scontent-1l112r1-{$app['slug']}", ['stateKey' => [], 'type' => 'if'])
                    @if(count($app['files']) > 0)
<div @class([$__VIEW_ID__ . "-scontent-1l112r1k11-{$app['slug']}", 'y360-dl-block', 'y360-dl-install'])>
                        <h2 @class([$__VIEW_ID__ . "-scontent-1l112r1k111-{$app['slug']}"])>Cài bằng một lệnh</h2>
                        <p @class([$__VIEW_ID__ . "-scontent-1l112r1k112-{$app['slug']}"])>macOS và Linux, dán vào Terminal:</p>
                        <pre @class([$__VIEW_ID__ . "-scontent-1l112r1k113-{$app['slug']}"])><code @class([$__VIEW_ID__ . "-scontent-1l112r1k1131-{$app['slug']}"])>@startMarker('output', "scontent-1l112r1k1131o1-{$app['slug']}"){{ $app['shellCommand'] }}@endMarker('output', "scontent-1l112r1k1131o1-{$app['slug']}")</code></pre>
                        <p @class([$__VIEW_ID__ . "-scontent-1l112r1k114-{$app['slug']}"])>Windows, dán vào PowerShell:</p>
                        <pre @class([$__VIEW_ID__ . "-scontent-1l112r1k115-{$app['slug']}"])><code @class([$__VIEW_ID__ . "-scontent-1l112r1k1151-{$app['slug']}"])>@startMarker('output', "scontent-1l112r1k1151o1-{$app['slug']}"){{ $app['powershellCommand'] }}@endMarker('output', "scontent-1l112r1k1151o1-{$app['slug']}")</code></pre>
                        <p @class([$__VIEW_ID__ . "-scontent-1l112r1k116-{$app['slug']}"])><em @class([$__VIEW_ID__ . "-scontent-1l112r1k1161-{$app['slug']}"])>Bộ cài chưa được ký bằng chứng chỉ của Apple hay Microsoft. Lệnh trên kiểm mã SHA-256 rồi cài, nên macOS không chặn bằng Gatekeeper. Chỉ chạy lệnh lấy từ trang này; bạn có thể mở <a @class([$__VIEW_ID__ . "-scontent-1l112r1k11611-{$app['slug']}"]) @attr(['href' => '/install.sh', 'download' => true])>install.sh</a> hoặc <a @class([$__VIEW_ID__ . "-scontent-1l112r1k11612-{$app['slug']}"]) @attr(['href' => '/install.ps1', 'download' => true])>install.ps1</a> để đọc trước. Nếu tải tệp bằng trình duyệt mà macOS chặn, vào System Settings → Privacy &amp; Security → Open Anyway.</em></p>
                    </div>
@endif
@endMarker('reactive', "scontent-1l112r1-{$app['slug']}")
                </div>
            </section>
@endforeach
@endMarker('reactive', 'scontent-1l1')
        </div>
    @endblock
