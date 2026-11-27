@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false, $inputKinds =  ['boolean', 'switch', 'matrix', 'radio', 'checkboxes', 'select', 'relation', 'multiselect', 'image', 'media', 'tags', 'textarea', 'markdown', 'richtext', 'json'])
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'sa-admin-input']) @attr(['data-input-template' => $field['template'] ?? $field['type']])>
        <label @class([$__VIEW_ID__ . '-e11']) @attr(['id' => 'resource-label-'.($field['key']), 'for' => 'resource-field-'.($field['key'])])>@startMarker('output', 'e11o1'){{ text($field['labelKey']) }}@endMarker('output', 'e11o1') 
@startMarker('reactive', 'e11r1', ['stateKey' => ['field'], 'type' => 'if'])
@if($field['required'] && !$field['readOnly'])
<span @class([$__VIEW_ID__ . '-e11r1k11', 'sa-admin-required']) @attr(['aria-hidden' => 'true'])>*</span>
@endif
@endMarker('reactive', 'e11r1')
</label>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['field'], 'type' => 'if'])
        @if(($field['view'] ?? '') !== '')
            @startMarker('component', 'e1r1k1c1')
            @include($field['view'], ['field'=> $field, 'error'=> $error, 'locked'=> $locked, 'onChange'=> $onChange, 'onMedia'=> $onMedia, 'mediaAvailable'=> $mediaAvailable])
            @endMarker('component', 'e1r1k1c1')
        @else
            @startMarker('component', 'e1r1k2c1')
            @include(in_array($field['template'], $inputKinds) ? $__base__ . 'components.inputs.' . $field['template'] : $__base__ . 'components.inputs.text', ['field'=> $field, 'error'=> $error, 'locked'=> $locked, 'onChange'=> $onChange, 'onMedia'=> $onMedia, 'mediaAvailable'=> $mediaAvailable])
            @endMarker('component', 'e1r1k2c1')
        @endif
        @endMarker('reactive', 'e1r1')
        <small @class([$__VIEW_ID__ . '-e12']) @attr(['id' => 'resource-help-'.($field['key'])])>@startMarker('output', 'e12o1'){{ ($field['helpKey'] ?? '') ? text($field['helpKey']) : '' }}@endMarker('output', 'e12o1')</small>
        <p @class([$__VIEW_ID__ . '-e13', 'sa-admin-field-error']) @attr(['id' => 'resource-error-'.($field['key'])])>@startMarker('output', 'e13o1'){{ $error }}@endMarker('output', 'e13o1')</p>
    </div>
@endWrapper
