
@exec($__ONE_COMPONENT_REGISTRY__ = ['mapcard' => $__module__ . 'home.parts.mapcard']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@wrapper
<section @class([$__VIEW_ID__ . '-e1', 'home-map']) @attr(['id' => 'features'])>
        <div @class([$__VIEW_ID__ . '-e11', 'section-head'])>
            <p @class([$__VIEW_ID__ . '-e111', 'kicker'])><span @class([$__VIEW_ID__ . '-e1111'])>{{ trans('site.home.features.kicker_highlight') }}</span> {{ trans('site.home.features.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-e112'])>{{ trans('site.home.features.title') }}<br @class([$__VIEW_ID__ . '-e1121'])>{{ trans('site.home.features.subtitle') }}</h2>
            <p @class([$__VIEW_ID__ . '-e113'])>{{ trans('site.home.features.description') }}</p>
        </div>
        <div @class([$__VIEW_ID__ . '-e12', 'map-grid'])>
            @startMarker('component', 'e12c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['mapcard'].'_0'))
<p @class([$__VIEW_ID__ . '-e12c11'])>{{ trans('site.home.features.item1.desc') }}</p>
@exec($__env->stopSection())
@exec($__mapcard__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['mapcard'].'_0'))
@include($__module__ . 'home.parts.mapcard', ['eyebrow' => trans('site.home.features.item1.eyebrow'), 'title' => trans('site.home.features.item1.title'), 'href' => site_url('docs/contexts'), 'link' => trans('site.home.features.item1.link'), '__ONE_CHILDREN_CONTENT__' => $__mapcard__0_content])
@endMarker('component', 'e12c1')
            @startMarker('component', 'e12c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['mapcard'].'_1'))
<p @class([$__VIEW_ID__ . '-e12c21'])>{{ trans('site.home.features.item2.desc') }}</p>
@exec($__env->stopSection())
@exec($__mapcard__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['mapcard'].'_1'))
@include($__module__ . 'home.parts.mapcard', ['eyebrow' => trans('site.home.features.item2.eyebrow'), 'title' => trans('site.home.features.item2.title'), 'href' => site_url('docs/contexts'), 'link' => trans('site.home.features.item2.link'), '__ONE_CHILDREN_CONTENT__' => $__mapcard__1_content])
@endMarker('component', 'e12c2')
            @startMarker('component', 'e12c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['mapcard'].'_2'))
<p @class([$__VIEW_ID__ . '-e12c31'])>{{ trans('site.home.features.item3.desc') }}</p>
@exec($__env->stopSection())
@exec($__mapcard__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['mapcard'].'_2'))
@include($__module__ . 'home.parts.mapcard', ['eyebrow' => trans('site.home.features.item3.eyebrow'), 'title' => trans('site.home.features.item3.title'), 'href' => site_url('docs/architecture'), 'link' => trans('site.home.features.item3.link'), '__ONE_CHILDREN_CONTENT__' => $__mapcard__2_content])
@endMarker('component', 'e12c3')
            @startMarker('component', 'e12c4')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['mapcard'].'_3'))
<p @class([$__VIEW_ID__ . '-e12c41'])>{{ trans('site.home.features.item4.desc') }}</p>
@exec($__env->stopSection())
@exec($__mapcard__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['mapcard'].'_3'))
@include($__module__ . 'home.parts.mapcard', ['eyebrow' => trans('site.home.features.item4.eyebrow'), 'title' => trans('site.home.features.item4.title'), 'href' => site_url('docs/compiler'), 'link' => trans('site.home.features.item4.link'), '__ONE_CHILDREN_CONTENT__' => $__mapcard__3_content])
@endMarker('component', 'e12c4')
            @startMarker('component', 'e12c5')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['mapcard'].'_4'))
<p @class([$__VIEW_ID__ . '-e12c51'])>{{ trans('site.home.features.item5.desc') }}</p>
@exec($__env->stopSection())
@exec($__mapcard__4_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['mapcard'].'_4'))
@include($__module__ . 'home.parts.mapcard', ['eyebrow' => trans('site.home.features.item5.eyebrow'), 'title' => trans('site.home.features.item5.title'), 'href' => site_url('docs/lifecycle'), 'link' => trans('site.home.features.item5.link'), '__ONE_CHILDREN_CONTENT__' => $__mapcard__4_content])
@endMarker('component', 'e12c5')
            @startMarker('component', 'e12c6')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['mapcard'].'_5'))
<p @class([$__VIEW_ID__ . '-e12c61'])>{{ trans('site.home.features.item6.desc') }}</p>
@exec($__env->stopSection())
@exec($__mapcard__5_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['mapcard'].'_5'))
@include($__module__ . 'home.parts.mapcard', ['eyebrow' => trans('site.home.features.item6.eyebrow'), 'title' => trans('site.home.features.item6.title'), 'href' => site_url('docs/directives'), 'link' => trans('site.home.features.item6.link'), '__ONE_CHILDREN_CONTENT__' => $__mapcard__5_content])
@endMarker('component', 'e12c6')
        </div>
    </section>
@endWrapper
