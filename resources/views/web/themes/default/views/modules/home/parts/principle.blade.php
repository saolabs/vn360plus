@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@wrapper
<section @class([$__VIEW_ID__ . '-e1', 'principle-showcase'])>
        <div @class([$__VIEW_ID__ . '-e11', 'principle-content'])>
            <p @class([$__VIEW_ID__ . '-e111', 'kicker'])><span @class([$__VIEW_ID__ . '-e1111'])>{{ trans('site.home.principle.kicker_highlight') }}</span> {{ trans('site.home.principle.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-e112', 'principle-title'])>
                <span @class([$__VIEW_ID__ . '-e1121', 'line-1'])>{{ trans('site.home.principle.line1') }}</span>
                <span @class([$__VIEW_ID__ . '-e1122', 'line-2'])>{{ trans('site.home.principle.line2') }}</span>
            </h2>
            <div @class([$__VIEW_ID__ . '-e113', 'principle-desc'])>
                <p @class([$__VIEW_ID__ . '-e1131'])>{{ trans('site.home.principle.description') }}</p>
                <a @class([$__VIEW_ID__ . '-e1132', 'button']) @attr(['href' => site_url('about')])>{{ trans('site.home.principle.action') }} <span @class([$__VIEW_ID__ . '-e11321'])>→</span></a>
            </div>
        </div>
    </section>
@endWrapper
