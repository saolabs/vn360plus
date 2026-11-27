@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@wrapper
<input @class([$__VIEW_ID__ . '-e1', 'form-control']) @attr(['id' => 'resource-field-'.($field['key']), 'name' => $field['key'], 'type' => ($field['template'] ?? '') === 'range' ? 'range' : ($field['type'] === 'integer' || $field['type'] === 'number' ? 'number' : ($field['type'] === 'datetime' ? 'datetime-local' : $field['type'])), 'value' => $field['value'], 'min' => $field['min'] ?? '', 'max' => $field['max'] ?? '', 'step' => $field['step'] ?? 'any', 'maxlength' => $field['maxLength'], 'placeholder' => ($field['placeholderKey'] ?? '') ? text($field['placeholderKey']) : '', 'autocomplete' => $field['writeOnly'] ? 'new-password' : 'off', 'aria-invalid' => $error ? 'true' : 'false', 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key'])]) @disabled($locked || $field['readOnly']) @required($field['required'])>
        @startMarker('reactive', 'r1', ['stateKey' => ['field'], 'type' => 'if'])
        @if(($field['template'] ?? '') === 'range')
<output @class([$__VIEW_ID__ . '-r1k11']) @attr(['for' => 'resource-field-'.($field['key'])])>@startMarker('output', 'r1k11o1'){{ $field['value'] }}@endMarker('output', 'r1k11o1')</output>
@endif
@endMarker('reactive', 'r1')
@endWrapper
