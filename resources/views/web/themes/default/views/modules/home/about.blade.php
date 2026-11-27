@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($activeValue, 0)
@extends($__layout__ . "public")
    @section('html:lang', site_locale())
    @section('meta:title', trans('site.meta.about.title'))
    @section('meta:description', trans('site.meta.about.description'))
    @section('meta:keywords', trans('site.meta.about.keywords'))
    @section('seo:path', 'about')
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'page-intro', 'page-intro-split'])>
            <div @class([$__VIEW_ID__ . '-scontent-11'])><p @class([$__VIEW_ID__ . '-scontent-111', 'eyebrow'])><span @class([$__VIEW_ID__ . '-scontent-1111'])>{{ trans('site.about.eyebrow_tag') }}</span> {{ trans('site.about.eyebrow') }}</p><h1 @class([$__VIEW_ID__ . '-scontent-112'])>{{ trans('site.about.title') }}</h1></div>
            <p @class([$__VIEW_ID__ . '-scontent-12'])>{{ trans('site.about.lead') }}</p>
        </section>

        <section @class([$__VIEW_ID__ . '-scontent-2', 'manifesto-grid'])>
            <div @class([$__VIEW_ID__ . '-scontent-21', 'manifesto-number'])>{{ trans('site.about.principles_tag') }}</div>
            <div @class([$__VIEW_ID__ . '-scontent-22', 'value-accordion'])>
                <article @class([$__VIEW_ID__ . '-scontent-221', 'value-item', 'open'=> $activeValue === 0])>
                    <button @class([$__VIEW_ID__ . '-scontent-2211'])><span @class([$__VIEW_ID__ . '-scontent-22111'])>01</span><strong @class([$__VIEW_ID__ . '-scontent-22112'])>{{ trans('site.about.p1_title') }}</strong><i @class([$__VIEW_ID__ . '-scontent-22113'])>+</i></button>
                    @startMarker('reactive', 'scontent-221r1', ['stateKey' => ['activeValue'], 'type' => 'if'])
                    @if($activeValue === 0)
<p @class([$__VIEW_ID__ . '-scontent-221r1k11'])>{{ trans('site.about.p1_desc') }}</p>
@endif
@endMarker('reactive', 'scontent-221r1')
                </article>
                <article @class([$__VIEW_ID__ . '-scontent-222', 'value-item', 'open'=> $activeValue === 1])>
                    <button @class([$__VIEW_ID__ . '-scontent-2221'])><span @class([$__VIEW_ID__ . '-scontent-22211'])>02</span><strong @class([$__VIEW_ID__ . '-scontent-22212'])>{{ trans('site.about.p2_title') }}</strong><i @class([$__VIEW_ID__ . '-scontent-22213'])>+</i></button>
                    @startMarker('reactive', 'scontent-222r1', ['stateKey' => ['activeValue'], 'type' => 'if'])
                    @if($activeValue === 1)
<p @class([$__VIEW_ID__ . '-scontent-222r1k11'])>{{ trans('site.about.p2_desc') }}</p>
@endif
@endMarker('reactive', 'scontent-222r1')
                </article>
                <article @class([$__VIEW_ID__ . '-scontent-223', 'value-item', 'open'=> $activeValue === 2])>
                    <button @class([$__VIEW_ID__ . '-scontent-2231'])><span @class([$__VIEW_ID__ . '-scontent-22311'])>03</span><strong @class([$__VIEW_ID__ . '-scontent-22312'])>{{ trans('site.about.p3_title') }}</strong><i @class([$__VIEW_ID__ . '-scontent-22313'])>+</i></button>
                    @startMarker('reactive', 'scontent-223r1', ['stateKey' => ['activeValue'], 'type' => 'if'])
                    @if($activeValue === 2)
<p @class([$__VIEW_ID__ . '-scontent-223r1k11'])>{{ trans('site.about.p3_desc') }}</p>
@endif
@endMarker('reactive', 'scontent-223r1')
                </article>
                <article @class([$__VIEW_ID__ . '-scontent-224', 'value-item', 'open'=> $activeValue === 3])>
                    <button @class([$__VIEW_ID__ . '-scontent-2241'])><span @class([$__VIEW_ID__ . '-scontent-22411'])>04</span><strong @class([$__VIEW_ID__ . '-scontent-22412'])>{{ trans('site.about.p4_title') }}</strong><i @class([$__VIEW_ID__ . '-scontent-22413'])>+</i></button>
                    @startMarker('reactive', 'scontent-224r1', ['stateKey' => ['activeValue'], 'type' => 'if'])
                    @if($activeValue === 3)
<p @class([$__VIEW_ID__ . '-scontent-224r1k11'])>{{ trans('site.about.p4_desc') }}</p>
@endif
@endMarker('reactive', 'scontent-224r1')
                </article>
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-scontent-3', 'showcase-projects']) @attr(['id' => 'projects', 'aria-labelledby' => 'projects-title'])>
            <div @class([$__VIEW_ID__ . '-scontent-31', 'showcase-projects-head'])>
                <p @class([$__VIEW_ID__ . '-scontent-311', 'eyebrow'])><span @class([$__VIEW_ID__ . '-scontent-3111'])>{{ trans('site.about.projects.tag') }}</span> {{ trans('site.about.projects.eyebrow') }}</p>
                <h2 @class([$__VIEW_ID__ . '-scontent-312']) @attr(['id' => 'projects-title'])>{{ trans('site.about.projects.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-scontent-313'])>{{ trans('site.about.projects.lead') }}</p>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-32', 'showcase-projects-grid'])>
                <article @class([$__VIEW_ID__ . '-scontent-321', 'showcase-project-card'])>
                    <a @class([$__VIEW_ID__ . '-scontent-3211', 'showcase-project-thumb']) @attr(['data-nav' => 'false', 'href' => 'https://gehihi.vn/', 'target' => '_blank', 'rel' => 'noopener noreferrer'])>
                        <img @class([$__VIEW_ID__ . '-scontent-32111']) @attr(['src' => '/static/saola/showcase/gehihi.webp', 'width' => '960', 'height' => '540', 'loading' => 'lazy', 'alt' => trans('site.about.projects.gehihi.alt')])>
                    </a>
                    <div @class([$__VIEW_ID__ . '-scontent-3212', 'showcase-project-body'])>
                        <span @class([$__VIEW_ID__ . '-scontent-32121', 'showcase-project-domain'])>gehihi.vn</span>
                        <h3 @class([$__VIEW_ID__ . '-scontent-32122'])>{{ trans('site.about.projects.gehihi.title') }}</h3>
                        <p @class([$__VIEW_ID__ . '-scontent-32123'])>{{ trans('site.about.projects.gehihi.desc') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-32124', 'showcase-project-link']) @attr(['data-nav' => 'false', 'href' => 'https://gehihi.vn/', 'target' => '_blank', 'rel' => 'noopener noreferrer'])>{{ trans('site.about.projects.visit') }} <span @class([$__VIEW_ID__ . '-scontent-321241'])>↗</span></a>
                    </div>
                </article>
                <article @class([$__VIEW_ID__ . '-scontent-322', 'showcase-project-card'])>
                    <a @class([$__VIEW_ID__ . '-scontent-3221', 'showcase-project-thumb']) @attr(['data-nav' => 'false', 'href' => 'https://lamson.ai/', 'target' => '_blank', 'rel' => 'noopener noreferrer'])>
                        <img @class([$__VIEW_ID__ . '-scontent-32211']) @attr(['src' => '/static/saola/showcase/lamson.webp', 'width' => '960', 'height' => '540', 'loading' => 'lazy', 'alt' => trans('site.about.projects.lamson.alt')])>
                    </a>
                    <div @class([$__VIEW_ID__ . '-scontent-3222', 'showcase-project-body'])>
                        <span @class([$__VIEW_ID__ . '-scontent-32221', 'showcase-project-domain'])>lamson.ai</span>
                        <h3 @class([$__VIEW_ID__ . '-scontent-32222'])>{{ trans('site.about.projects.lamson.title') }}</h3>
                        <p @class([$__VIEW_ID__ . '-scontent-32223'])>{{ trans('site.about.projects.lamson.desc') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-32224', 'showcase-project-link']) @attr(['data-nav' => 'false', 'href' => 'https://lamson.ai/', 'target' => '_blank', 'rel' => 'noopener noreferrer'])>{{ trans('site.about.projects.visit') }} <span @class([$__VIEW_ID__ . '-scontent-322241'])>↗</span></a>
                    </div>
                </article>
                <article @class([$__VIEW_ID__ . '-scontent-323', 'showcase-project-card'])>
                    <a @class([$__VIEW_ID__ . '-scontent-3231', 'showcase-project-thumb']) @attr(['data-nav' => 'false', 'href' => 'https://neverseo.com/', 'target' => '_blank', 'rel' => 'noopener noreferrer'])>
                        <img @class([$__VIEW_ID__ . '-scontent-32311']) @attr(['src' => '/static/saola/showcase/neverseo.webp', 'width' => '960', 'height' => '540', 'loading' => 'lazy', 'alt' => trans('site.about.projects.neverseo.alt')])>
                    </a>
                    <div @class([$__VIEW_ID__ . '-scontent-3232', 'showcase-project-body'])>
                        <span @class([$__VIEW_ID__ . '-scontent-32321', 'showcase-project-domain'])>neverseo.com</span>
                        <h3 @class([$__VIEW_ID__ . '-scontent-32322'])>{{ trans('site.about.projects.neverseo.title') }}</h3>
                        <p @class([$__VIEW_ID__ . '-scontent-32323'])>{{ trans('site.about.projects.neverseo.desc') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-32324', 'showcase-project-link']) @attr(['data-nav' => 'false', 'href' => 'https://neverseo.com/', 'target' => '_blank', 'rel' => 'noopener noreferrer'])>{{ trans('site.about.projects.visit') }} <span @class([$__VIEW_ID__ . '-scontent-323241'])>↗</span></a>
                    </div>
                </article>
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-scontent-4', 'quote-panel'])><p @class([$__VIEW_ID__ . '-scontent-41'])>{{ trans('site.about.quote') }}</p><span @class([$__VIEW_ID__ . '-scontent-42'])>{{ trans('site.about.quote_caption') }}</span></section>
        <section @class([$__VIEW_ID__ . '-scontent-5', 'closing-cta'])><h2 @class([$__VIEW_ID__ . '-scontent-51'])>{{ trans('site.about.closing_title') }}</h2><a @class([$__VIEW_ID__ . '-scontent-52', 'button', 'button-primary']) @attr(['href' => site_url('contact')])>{{ trans('site.about.closing_action') }} <span @class([$__VIEW_ID__ . '-scontent-521'])>↗</span></a></section>
    @endblock
