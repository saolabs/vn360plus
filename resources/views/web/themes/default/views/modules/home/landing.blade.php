@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $publicPosts =  [])
@extends($__layout__ . "y360")
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.home.title'))
    @section('meta:description', trans('y360.home.description'))
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-111'])>Yahoo! 360° — Nhật ký trực tuyến &amp; Kết nối bạn bè</span>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                <h1 @class([$__VIEW_ID__ . '-scontent-121'])>{{ trans('y360.home.hero_title') }}</h1>
                <p @class([$__VIEW_ID__ . '-scontent-122'])>{{ trans('y360.home.hero_subtitle') }}</p>
                <div @class([$__VIEW_ID__ . '-scontent-123']) @attr(['style' => 'display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1231', 'y360-btn']) @attr(['href' => '/dang-ky'])>{{ trans('y360.home.cta_register') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1232', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.home.cta_login') }}</a>
                </div>
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-scontent-2', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-21', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-211'])>{{ trans('y360.home.latest_public_posts') }}</span>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-22', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-22r1', ['stateKey' => ['publicPosts'], 'type' => 'if'])
                @if(count($publicPosts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-22r1k11'])>{{ trans('y360.home.no_posts') }}</p>
@endif
@endMarker('reactive', 'scontent-22r1')
                @startMarker('reactive', 'scontent-22l2', ['stateKey' => ['publicPosts'], 'type' => 'foreach'])
                @foreach($publicPosts as $post)
<article @class([$__VIEW_ID__ . "-scontent-22l21-{$post['id']}", 'y360-post-card'])>
                    <h3 @class([$__VIEW_ID__ . "-scontent-22l211-{$post['id']}"])><a @class([$__VIEW_ID__ . "-scontent-22l2111-{$post['id']}"]) @attr(['href' => $post['url']])>@startMarker('output', "scontent-22l2111o1-{$post['id']}"){{ $post['title'] }}@endMarker('output', "scontent-22l2111o1-{$post['id']}")</a></h3>
                    <div @class([$__VIEW_ID__ . "-scontent-22l212-{$post['id']}", 'y360-post-meta'])>
                        <span @class([$__VIEW_ID__ . "-scontent-22l2121-{$post['id']}"])>Bởi <a @class([$__VIEW_ID__ . "-scontent-22l21211-{$post['id']}"]) @attr(['href' => $post['author_url']])>@startMarker('output', "scontent-22l21211o1-{$post['id']}"){{ $post['author_name'] }}@endMarker('output', "scontent-22l21211o1-{$post['id']}")</a></span>
                        <span @class([$__VIEW_ID__ . "-scontent-22l2122-{$post['id']}"])>@startMarker('output', "scontent-22l2122o1-{$post['id']}"){{ $post['published_label'] }}@endMarker('output', "scontent-22l2122o1-{$post['id']}")</span>
                        @startMarker('reactive', "scontent-22l212r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . "-scontent-22l212r1k11-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-22l212r1k11o1-{$post['id']}"){{ $post['mood'] }}@endMarker('output', "scontent-22l212r1k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "scontent-22l212r1-{$post['id']}")
                    </div>
                    <p @class([$__VIEW_ID__ . "-scontent-22l213-{$post['id']}"])>@startMarker('output', "scontent-22l213o1-{$post['id']}"){{ $post['excerpt'] }}@endMarker('output', "scontent-22l213o1-{$post['id']}")</p>
                </article>
@endforeach
@endMarker('reactive', 'scontent-22l2')
            </div>
        </section>
    @endblock
