@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($accepted, false)
@useState($expanded, 1)
@extends($__layout__ . "public")
    @section('html:lang', site_locale())
    @section('meta:title', trans('site.meta.terms.title'))
    @section('meta:description', trans('site.meta.terms.description'))
    @section('meta:keywords', trans('site.meta.terms.keywords'))
    @section('seo:path', 'terms')
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'legal-hero', 'legal-hero-compact'])>
            <p @class([$__VIEW_ID__ . '-scontent-11', 'eyebrow'])><span @class([$__VIEW_ID__ . '-scontent-111'])>01</span> {{ trans('site.terms.eyebrow') }}</p>
            <h1 @class([$__VIEW_ID__ . '-scontent-12'])>{{ trans('site.terms.title') }}</h1>
            <p @class([$__VIEW_ID__ . '-scontent-13'])>{{ trans('site.terms.lead') }}</p>
        </section>
        <section @class([$__VIEW_ID__ . '-scontent-2', 'terms-list'])>
            <article @class([$__VIEW_ID__ . '-scontent-21', 'open'=> $expanded === 1])>
                <button @class([$__VIEW_ID__ . '-scontent-211'])><span @class([$__VIEW_ID__ . '-scontent-2111'])>01</span><strong @class([$__VIEW_ID__ . '-scontent-2112'])>{{ trans('site.terms.item1_title') }}</strong><i @class([$__VIEW_ID__ . '-scontent-2113'])>+</i></button>
                @startMarker('reactive', 'scontent-21r1', ['stateKey' => ['expanded'], 'type' => 'if'])
                @if($expanded === 1)
<p @class([$__VIEW_ID__ . '-scontent-21r1k11'])>{{ trans('site.terms.item1_desc') }}</p>
@endif
@endMarker('reactive', 'scontent-21r1')
            </article>
            <article @class([$__VIEW_ID__ . '-scontent-22', 'open'=> $expanded === 2])>
                <button @class([$__VIEW_ID__ . '-scontent-221'])><span @class([$__VIEW_ID__ . '-scontent-2211'])>02</span><strong @class([$__VIEW_ID__ . '-scontent-2212'])>{{ trans('site.terms.item2_title') }}</strong><i @class([$__VIEW_ID__ . '-scontent-2213'])>+</i></button>
                @startMarker('reactive', 'scontent-22r1', ['stateKey' => ['expanded'], 'type' => 'if'])
                @if($expanded === 2)
<p @class([$__VIEW_ID__ . '-scontent-22r1k11'])>{{ trans('site.terms.item2_desc') }}</p>
@endif
@endMarker('reactive', 'scontent-22r1')
            </article>
            <article @class([$__VIEW_ID__ . '-scontent-23', 'open'=> $expanded === 3])>
                <button @class([$__VIEW_ID__ . '-scontent-231'])><span @class([$__VIEW_ID__ . '-scontent-2311'])>03</span><strong @class([$__VIEW_ID__ . '-scontent-2312'])>{{ trans('site.terms.item3_title') }}</strong><i @class([$__VIEW_ID__ . '-scontent-2313'])>+</i></button>
                @startMarker('reactive', 'scontent-23r1', ['stateKey' => ['expanded'], 'type' => 'if'])
                @if($expanded === 3)
<p @class([$__VIEW_ID__ . '-scontent-23r1k11'])>{{ trans('site.terms.item3_desc') }}</p>
@endif
@endMarker('reactive', 'scontent-23r1')
            </article>
        </section>
        <section @class([$__VIEW_ID__ . '-scontent-3', 'accept-panel'])><label @class([$__VIEW_ID__ . '-scontent-31'])><input @class([$__VIEW_ID__ . '-scontent-311']) @attr(['type' => 'checkbox']) @bind($accepted)><span @class([$__VIEW_ID__ . '-scontent-312'])></span><p @class([$__VIEW_ID__ . '-scontent-313'])><strong @class([$__VIEW_ID__ . '-scontent-3131'])>{{ trans('site.terms.accept_title') }}</strong><small @class([$__VIEW_ID__ . '-scontent-3132'])>{{ trans('site.terms.accept_sub') }}</small></p></label><button @class([$__VIEW_ID__ . '-scontent-32', 'button', 'button-primary']) @disabled(!$accepted)>{{ trans('site.terms.continue') }} <span @class([$__VIEW_ID__ . '-scontent-321'])>→</span></button></section>
    @endblock
