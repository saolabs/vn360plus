@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($openFaq, 0)
@wrapper
<section @class([$__VIEW_ID__ . '-e1', 'faq-grid', 'home-section--fog']) @attr(['id' => 'faq'])>
        <div @class([$__VIEW_ID__ . '-e11', 'section-head'])>
            <p @class([$__VIEW_ID__ . '-e111', 'kicker'])><span @class([$__VIEW_ID__ . '-e1111'])>{{ trans('site.home.faq.kicker_highlight') }}</span> {{ trans('site.home.faq.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-e112'])>{{ trans('site.home.faq.title') }}</h2>
        </div>
        <div @class([$__VIEW_ID__ . '-e12', 'value-accordion'])>
            <article @class([$__VIEW_ID__ . '-e121', 'value-item', 'open'=> $openFaq === 0])>
                <button @class([$__VIEW_ID__ . '-e1211'])><span @class([$__VIEW_ID__ . '-e12111'])>01</span><strong @class([$__VIEW_ID__ . '-e12112'])>{{ trans('site.home.faq.q1') }}</strong><i @class([$__VIEW_ID__ . '-e12113'])>+</i></button>
                @startMarker('reactive', 'e121r1', ['stateKey' => ['openFaq'], 'type' => 'if'])
                @if($openFaq === 0)
<p @class([$__VIEW_ID__ . '-e121r1k11'])>{{ trans('site.home.faq.a1') }}</p>
@endif
@endMarker('reactive', 'e121r1')
            </article>
            <article @class([$__VIEW_ID__ . '-e122', 'value-item', 'open'=> $openFaq === 1])>
                <button @class([$__VIEW_ID__ . '-e1221'])><span @class([$__VIEW_ID__ . '-e12211'])>02</span><strong @class([$__VIEW_ID__ . '-e12212'])>{{ trans('site.home.faq.q2') }}</strong><i @class([$__VIEW_ID__ . '-e12213'])>+</i></button>
                @startMarker('reactive', 'e122r1', ['stateKey' => ['openFaq'], 'type' => 'if'])
                @if($openFaq === 1)
<p @class([$__VIEW_ID__ . '-e122r1k11'])>{{ trans('site.home.faq.a2') }}</p>
@endif
@endMarker('reactive', 'e122r1')
            </article>

            <article @class([$__VIEW_ID__ . '-e123', 'value-item', 'open'=> $openFaq === 2])>
                <button @class([$__VIEW_ID__ . '-e1231'])><span @class([$__VIEW_ID__ . '-e12311'])>03</span><strong @class([$__VIEW_ID__ . '-e12312'])>{{ trans('site.home.faq.q3') }}</strong><i @class([$__VIEW_ID__ . '-e12313'])>+</i></button>
                @startMarker('reactive', 'e123r1', ['stateKey' => ['openFaq'], 'type' => 'if'])
                @if($openFaq === 2)
<p @class([$__VIEW_ID__ . '-e123r1k11'])>{{ trans('site.home.faq.a3') }}</p>
@endif
@endMarker('reactive', 'e123r1')
            </article>
        </div>
    </section>
@endWrapper
