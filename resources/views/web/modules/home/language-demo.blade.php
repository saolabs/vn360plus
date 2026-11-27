@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($dictionaryBase =  '')
@useState($draft, '')
@useState($notice, '')
@await
@extends($__layout__ . 'lab')
    @block('main')
        <h1 @class([$__VIEW_ID__ . '-Bmain1']) @attr(['id' => 'language-title'])>{{ __('language_demo.title') }}</h1>
        <p @class([$__VIEW_ID__ . '-Bmain2'])>{{ __('language_demo.description') }}</p>
        <div @class([$__VIEW_ID__ . '-Bmain3'])>
            <button @class([$__VIEW_ID__ . '-Bmain31']) @attr(['id' => 'language-en', 'type' => 'button'])>English</button>
            <button @class([$__VIEW_ID__ . '-Bmain32']) @attr(['id' => 'language-vi', 'type' => 'button'])>Tiếng Việt</button>
        </div>
        <p @class([$__VIEW_ID__ . '-Bmain4']) @attr(['id' => 'language-save'])>{{ __('save') }}</p>
        <p @class([$__VIEW_ID__ . '-Bmain5'])>{{ __('auth.keep_login') }}</p>
        <label @class([$__VIEW_ID__ . '-Bmain6']) @attr(['for' => 'language-draft'])>@startMarker('output', 'Bmain6o1'){{ __('language_demo.draft') }}@endMarker('output', 'Bmain6o1')</label>
        <input @class([$__VIEW_ID__ . '-Bmain7']) @attr(['id' => 'language-draft', 'type' => 'text']) @bind($draft)>
        <button @class([$__VIEW_ID__ . '-Bmain8']) @attr(['id' => 'language-clear', 'type' => 'button'])>{{ __('language_demo.clear') }}</button>
        @startMarker('reactive', 'Bmainr1', ['stateKey' => ['notice'], 'type' => 'if'])
        @if($notice !== '')
            <p @class([$__VIEW_ID__ . '-Bmainr1k11']) @attr(['role' => 'alert'])>@startMarker('output', 'Bmainr1k11o1'){{ text($notice) }}@endMarker('output', 'Bmainr1k11o1')</p>
        @endif
        @endMarker('reactive', 'Bmainr1')
    @endblock
