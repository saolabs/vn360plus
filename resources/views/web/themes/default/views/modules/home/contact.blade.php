<?php $__helper->addStyle('.contact-aside h1 em.s44ffe7d2 { color: var(--river); font-style: normal; }'); ?>
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($name, '')
@useState($email, '')
@useState($topic, 'Architecture review')
@useState($message, '')
@useState($messageLength, 0)
@useState($attempted, false)
@useState($sent, false)
@extends($__layout__ . "public")
    @section('html:lang', site_locale())
    @section('meta:title', trans('site.meta.contact.title'))
    @section('meta:description', trans('site.meta.contact.description'))
    @section('meta:keywords', trans('site.meta.contact.keywords'))
    @section('seo:path', 'contact')
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 's44ffe7d2', 'contact-grid'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 's44ffe7d2', 'contact-aside'])>
                <p @class([$__VIEW_ID__ . '-scontent-111', 's44ffe7d2', 'eyebrow'])><span @class([$__VIEW_ID__ . '-scontent-1111', 's44ffe7d2'])>01</span> Contact</p>
                <h1 @class([$__VIEW_ID__ . '-scontent-112', 's44ffe7d2'])>{{ trans('site.contact.title') }}</h1>
                <p @class([$__VIEW_ID__ . '-scontent-113', 's44ffe7d2'])>{{ trans('site.contact.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-scontent-114', 's44ffe7d2', 'contact-meta'])>
                    <span @class([$__VIEW_ID__ . '-scontent-1141', 's44ffe7d2'])>{{ trans('site.contact.response_window_label') }}</span>
                    <strong @class([$__VIEW_ID__ . '-scontent-1142', 's44ffe7d2'])>{{ trans('site.contact.response_window_value') }}</strong>
                    <span @class([$__VIEW_ID__ . '-scontent-1143', 's44ffe7d2'])>{{ trans('site.contact.based_in_label') }}</span>
                    <strong @class([$__VIEW_ID__ . '-scontent-1144', 's44ffe7d2'])>{{ trans('site.contact.based_in_value') }}</strong>
                </div>
            </div>
            <form @class([$__VIEW_ID__ . '-scontent-12', 's44ffe7d2', 'contact-form'])>
                @startMarker('reactive', 'scontent-12r1', ['stateKey' => ['sent'], 'type' => 'if'])
                @if($sent)
                    <div @class([$__VIEW_ID__ . '-scontent-12r1k11', 's44ffe7d2', 'contact-success'])>
                        <span @class([$__VIEW_ID__ . '-scontent-12r1k111', 's44ffe7d2'])>✓</span>
                        <h2 @class([$__VIEW_ID__ . '-scontent-12r1k112', 's44ffe7d2'])>{{ trans('site.contact.success_title') }}</h2>
                        <p @class([$__VIEW_ID__ . '-scontent-12r1k113', 's44ffe7d2'])>{{ trans('site.contact.success_desc') }}</p>
                        <button @class([$__VIEW_ID__ . '-scontent-12r1k114', 's44ffe7d2', 'text-link']) @attr(['type' => 'button'])>{{ trans('site.contact.write_another') }} →</button>
                    </div>
                @else
                    <div @class([$__VIEW_ID__ . '-scontent-12r1k21', 's44ffe7d2', 'field-row'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12r1k211', 's44ffe7d2'])>
                            <span @class([$__VIEW_ID__ . '-scontent-12r1k2111', 's44ffe7d2'])>{{ trans('site.contact.name_label') }}</span>
                            <input @class([$__VIEW_ID__ . '-scontent-12r1k2112', 's44ffe7d2']) @attr(['type' => 'text', 'placeholder' => trans('site.contact.name_placeholder')]) @bind($name)>
                        </label>
                        <label @class([$__VIEW_ID__ . '-scontent-12r1k212', 's44ffe7d2'])>
                            <span @class([$__VIEW_ID__ . '-scontent-12r1k2121', 's44ffe7d2'])>{{ trans('site.contact.email_label') }}</span>
                            <input @class([$__VIEW_ID__ . '-scontent-12r1k2122', 's44ffe7d2']) @attr(['type' => 'email', 'placeholder' => trans('site.contact.email_placeholder')]) @bind($email)>
                        </label>
                    </div>
                    @startMarker('reactive', 'scontent-12r1k2r1', ['stateKey' => ['attempted', 'email', 'name'], 'type' => 'if'])
                    @if($attempted && (!trim($name) || !trim($email)))
<p @class([$__VIEW_ID__ . '-scontent-12r1k2r1k11', 's44ffe7d2', 'form-error'])>{{ trans('site.contact.error_name_email') }}</p>
@endif
@endMarker('reactive', 'scontent-12r1k2r1')
                    <label @class([$__VIEW_ID__ . '-scontent-12r1k22', 's44ffe7d2'])>
                        <span @class([$__VIEW_ID__ . '-scontent-12r1k221', 's44ffe7d2'])>{{ trans('site.contact.topic_label') }}</span>
                        <select @class([$__VIEW_ID__ . '-scontent-12r1k222', 's44ffe7d2']) @bind($topic)>
                            <option @class([$__VIEW_ID__ . '-scontent-12r1k2221', 's44ffe7d2']) @attr(['value' => 'Architecture review'])>{{ trans('site.contact.topic_opt_arch') }}</option>
                            <option @class([$__VIEW_ID__ . '-scontent-12r1k2222', 's44ffe7d2']) @attr(['value' => 'Hydration migration'])>{{ trans('site.contact.topic_opt_hyd') }}</option>
                            <option @class([$__VIEW_ID__ . '-scontent-12r1k2223', 's44ffe7d2']) @attr(['value' => 'Compiler integration'])>{{ trans('site.contact.topic_opt_comp') }}</option>
                            <option @class([$__VIEW_ID__ . '-scontent-12r1k2224', 's44ffe7d2']) @attr(['value' => 'Performance audit'])>{{ trans('site.contact.topic_opt_perf') }}</option>
                        </select>
                    </label>
                    <label @class([$__VIEW_ID__ . '-scontent-12r1k23', 's44ffe7d2'])>
                        <span @class([$__VIEW_ID__ . '-scontent-12r1k231', 's44ffe7d2'])>{{ trans('site.contact.context_label') }}</span>
                        <textarea @class([$__VIEW_ID__ . '-scontent-12r1k232', 's44ffe7d2']) @attr(['maxlength' => '500', 'placeholder' => trans('site.contact.context_placeholder')]) @bind($message)>{{ $message }}</textarea>
                        <small @class([$__VIEW_ID__ . '-scontent-12r1k233', 's44ffe7d2'])>@startMarker('output', 'scontent-12r1k233o1'){{ $messageLength }}@endMarker('output', 'scontent-12r1k233o1') / 500</small>
                    </label>
                    @startMarker('reactive', 'scontent-12r1k2r2', ['stateKey' => ['attempted', 'messageLength'], 'type' => 'if'])
                    @if($attempted && $messageLength < 12)
<p @class([$__VIEW_ID__ . '-scontent-12r1k2r2k11', 's44ffe7d2', 'form-error'])>{{ trans('site.contact.error_context') }}</p>
@endif
@endMarker('reactive', 'scontent-12r1k2r2')
                    <button @class([$__VIEW_ID__ . '-scontent-12r1k24', 's44ffe7d2', 'button', 'button-primary']) @attr(['type' => 'submit'])>{{ trans('site.contact.submit') }} <span @class([$__VIEW_ID__ . '-scontent-12r1k241', 's44ffe7d2'])>→</span></button>
                @endif
                @endMarker('reactive', 'scontent-12r1')
            </form>
        </section>
    @endblock
