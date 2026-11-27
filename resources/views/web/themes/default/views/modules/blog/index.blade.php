@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $author =  [], $posts =  [], $activeTag =  '', $currentPage =  1, $lastPage =  1, $prevUrl =  '', $nextUrl =  '')
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Blog của ' . $author['display_name'] . ' — Yahoo 360')
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-111'])>Blog của @startMarker('output', 'scontent-111o1'){{ $author['display_name'] }}@endMarker('output', 'scontent-111o1')</span>
                <div @class([$__VIEW_ID__ . '-scontent-112']) @attr(['style' => 'display:flex;gap:10px;'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1121']) @attr(['style' => 'color:#fff;', 'href' => $author['profile_url']])>← Trang 360</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1122']) @attr(['style' => 'color:#fde047;', 'href' => '/u/'.($author['username']).'/rss'])>{{ trans('y360.profile.rss_feed') }}</a>
                </div>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-12r1', ['stateKey' => ['activeTag'], 'type' => 'if'])
                @if($activeTag !== '')
<div @class([$__VIEW_ID__ . '-scontent-12r1k11', 'y360-alert', 'y360-alert-ok']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;'])>
                    <span @class([$__VIEW_ID__ . '-scontent-12r1k111'])>{{ trans('y360.blog.filter_tag') }} <strong @class([$__VIEW_ID__ . '-scontent-12r1k1111'])>#@startMarker('output', 'scontent-12r1k1111o1'){{ $activeTag }}@endMarker('output', 'scontent-12r1k1111o1')</strong></span>
                    <a @class([$__VIEW_ID__ . '-scontent-12r1k112']) @attr(['href' => '/u/'.($author['username']).'/blog'])>{{ trans('y360.blog.clear_filter') }}</a>
                </div>
@endif
@endMarker('reactive', 'scontent-12r1')

                @startMarker('reactive', 'scontent-12r2', ['stateKey' => ['posts'], 'type' => 'if'])
                @if(count($posts) === 0)
<p @class([$__VIEW_ID__ . '-scontent-12r2k11'])>{{ trans('y360.profile.no_posts') }}</p>
@endif
@endMarker('reactive', 'scontent-12r2')

                @startMarker('reactive', 'scontent-12l3', ['stateKey' => ['posts'], 'type' => 'foreach'])
                @foreach($posts as $post)
<article @class([$__VIEW_ID__ . "-scontent-12l31-{$post['id']}", 'y360-post-card'])>
                    <h2 @class([$__VIEW_ID__ . "-scontent-12l311-{$post['id']}"]) @attr(['style' => 'margin:0 0 4px;font-size:17px;'])><a @class([$__VIEW_ID__ . "-scontent-12l3111-{$post['id']}"]) @attr(['href' => $post['url']])>@startMarker('output', "scontent-12l3111o1-{$post['id']}"){{ $post['title'] }}@endMarker('output', "scontent-12l3111o1-{$post['id']}")</a></h2>
                    <div @class([$__VIEW_ID__ . "-scontent-12l312-{$post['id']}", 'y360-post-meta'])>
                        <span @class([$__VIEW_ID__ . "-scontent-12l3121-{$post['id']}"])>@startMarker('output', "scontent-12l3121o1-{$post['id']}"){{ $post['published_label'] }}@endMarker('output', "scontent-12l3121o1-{$post['id']}")</span>
                        <span @class([$__VIEW_ID__ . "-scontent-12l3122-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-12l3122o1-{$post['id']}"){{ $post['visibility_label'] }}@endMarker('output', "scontent-12l3122o1-{$post['id']}")</span>
                        @startMarker('reactive', "scontent-12l312r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($post['mood'] !== '')
<span @class([$__VIEW_ID__ . "-scontent-12l312r1k11-{$post['id']}", 'y360-badge'])>@startMarker('output', "scontent-12l312r1k11o1-{$post['id']}"){{ $post['mood'] }}@endMarker('output', "scontent-12l312r1k11o1-{$post['id']}")</span>
@endif
@endMarker('reactive', "scontent-12l312r1-{$post['id']}")
                        <span @class([$__VIEW_ID__ . "-scontent-12l3123-{$post['id']}"])>@startMarker('output', "scontent-12l3123o1-{$post['id']}"){{ $post['view_count'] }}@endMarker('output', "scontent-12l3123o1-{$post['id']}") @startMarker('output', "scontent-12l3123o2-{$post['id']}"){{ trans('y360.blog.views') }}@endMarker('output', "scontent-12l3123o2-{$post['id']}")</span>
                    </div>
                    <p @class([$__VIEW_ID__ . "-scontent-12l313-{$post['id']}"]) @attr(['style' => 'margin:0 0 8px;'])>@startMarker('output', "scontent-12l313o1-{$post['id']}"){{ $post['excerpt'] }}@endMarker('output', "scontent-12l313o1-{$post['id']}")</p>
                    @startMarker('reactive', "scontent-12l31r1-{$post['id']}", ['stateKey' => [], 'type' => 'if'])
                    @if(count($post['tags']) > 0)
<div @class([$__VIEW_ID__ . "-scontent-12l31r1k11-{$post['id']}"]) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;'])>
                        @foreach($post['tags'] as $tag)
<a @class([$__VIEW_ID__ . "-scontent-12l31r1k11l11-{$post['id']}-{$tag['slug']}", 'y360-badge']) @attr(['href' => '/u/'.($author['username']).'/blog?tag='.($tag['slug'])])>#@startMarker('output', "scontent-12l31r1k11l11o1-{$post['id']}-{$tag['slug']}"){{ $tag['name'] }}@endMarker('output', "scontent-12l31r1k11l11o1-{$post['id']}-{$tag['slug']}")</a>
@endforeach
                    </div>
@endif
@endMarker('reactive', "scontent-12l31r1-{$post['id']}")
                </article>
@endforeach
@endMarker('reactive', 'scontent-12l3')

                @startMarker('reactive', 'scontent-12r4', ['stateKey' => ['lastPage'], 'type' => 'if'])
                @if($lastPage > 1)
<div @class([$__VIEW_ID__ . '-scontent-12r4k11']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;margin-top:16px;'])>
                    @startMarker('reactive', 'scontent-12r4k11r1', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                    @if($prevUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-12r4k11r1k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $prevUrl])>‹ Trang trước</a>
@endif
@endMarker('reactive', 'scontent-12r4k11r1')
                    @startMarker('reactive', 'scontent-12r4k11r2', ['stateKey' => ['prevUrl'], 'type' => 'if'])
                    @if($prevUrl === '')
<span @class([$__VIEW_ID__ . '-scontent-12r4k11r2k11'])></span>
@endif
@endMarker('reactive', 'scontent-12r4k11r2')
                    <span @class([$__VIEW_ID__ . '-scontent-12r4k111'])>Trang @startMarker('output', 'scontent-12r4k111o1'){{ $currentPage }}@endMarker('output', 'scontent-12r4k111o1') / @startMarker('output', 'scontent-12r4k111o2'){{ $lastPage }}@endMarker('output', 'scontent-12r4k111o2')</span>
                    @startMarker('reactive', 'scontent-12r4k11r3', ['stateKey' => ['nextUrl'], 'type' => 'if'])
                    @if($nextUrl !== '')
<a @class([$__VIEW_ID__ . '-scontent-12r4k11r3k11', 'y360-btn', 'y360-btn-secondary']) @attr(['href' => $nextUrl])>Trang sau ›</a>
@endif
@endMarker('reactive', 'scontent-12r4k11r3')
                    @startMarker('reactive', 'scontent-12r4k11r4', ['stateKey' => ['nextUrl'], 'type' => 'if'])
                    @if($nextUrl === '')
<span @class([$__VIEW_ID__ . '-scontent-12r4k11r4k11'])></span>
@endif
@endMarker('reactive', 'scontent-12r4k11r4')
                </div>
@endif
@endMarker('reactive', 'scontent-12r4')
            </div>
        </section>
    @endblock
