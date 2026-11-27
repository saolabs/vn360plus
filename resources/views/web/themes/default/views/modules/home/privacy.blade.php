@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($activeSection, 'collection')
@extends($__layout__ . "public")
    @section('html:lang', site_locale())
    @section('meta:title', trans('site.meta.privacy.title'))
    @section('meta:description', trans('site.meta.privacy.description'))
    @section('meta:keywords', trans('site.meta.privacy.keywords'))
    @section('seo:path', 'privacy')
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'legal-hero'])>
            <p @class([$__VIEW_ID__ . '-scontent-11', 'eyebrow'])><span @class([$__VIEW_ID__ . '-scontent-111'])>01</span> {{ trans('site.privacy.eyebrow') }}</p>
            <h1 @class([$__VIEW_ID__ . '-scontent-12'])>{{ trans('site.privacy.title') }}</h1>
            <p @class([$__VIEW_ID__ . '-scontent-13'])>{{ trans('site.privacy.updated') }}</p>
        </section>
        <section @class([$__VIEW_ID__ . '-scontent-2', 'legal-layout'])>
            <aside @class([$__VIEW_ID__ . '-scontent-21'])>
                <button @class([$__VIEW_ID__ . '-scontent-211', 'active'=> $activeSection === 'collection'])>{{ trans('site.privacy.tab_collection') }}</button>
                <button @class([$__VIEW_ID__ . '-scontent-212', 'active'=> $activeSection === 'use'])>{{ trans('site.privacy.tab_use') }}</button>
                <button @class([$__VIEW_ID__ . '-scontent-213', 'active'=> $activeSection === 'control'])>{{ trans('site.privacy.tab_control') }}</button>
            </aside>
            <div @class([$__VIEW_ID__ . '-scontent-22', 'legal-copy'])>
                @startMarker('reactive', 'scontent-22r1', ['stateKey' => ['activeSection'], 'type' => 'if'])
                @if($activeSection === 'collection')
<article @class([$__VIEW_ID__ . '-scontent-22r1k11'])><span @class([$__VIEW_ID__ . '-scontent-22r1k111'])>01</span><h2 @class([$__VIEW_ID__ . '-scontent-22r1k112'])>{{ trans('site.privacy.collection_title') }}</h2><p @class([$__VIEW_ID__ . '-scontent-22r1k113'])>{{ trans('site.privacy.collection_p1') }}</p><p @class([$__VIEW_ID__ . '-scontent-22r1k114'])>{{ trans('site.privacy.collection_p2') }}</p></article>
                @elseif($activeSection === 'use')
<article @class([$__VIEW_ID__ . '-scontent-22r1k21'])><span @class([$__VIEW_ID__ . '-scontent-22r1k211'])>02</span><h2 @class([$__VIEW_ID__ . '-scontent-22r1k212'])>{{ trans('site.privacy.use_title') }}</h2><p @class([$__VIEW_ID__ . '-scontent-22r1k213'])>{{ trans('site.privacy.use_p1') }}</p><p @class([$__VIEW_ID__ . '-scontent-22r1k214'])>{{ trans('site.privacy.use_p2') }}</p></article>
                @else
<article @class([$__VIEW_ID__ . '-scontent-22r1k31'])><span @class([$__VIEW_ID__ . '-scontent-22r1k311'])>03</span><h2 @class([$__VIEW_ID__ . '-scontent-22r1k312'])>{{ trans('site.privacy.control_title') }}</h2><p @class([$__VIEW_ID__ . '-scontent-22r1k313'])>{{ trans('site.privacy.control_p1') }}</p><p @class([$__VIEW_ID__ . '-scontent-22r1k314'])>{{ trans('site.privacy.control_p2') }}</p></article>
@endif
@endMarker('reactive', 'scontent-22r1')
            </div>
        </section>
    @endblock
