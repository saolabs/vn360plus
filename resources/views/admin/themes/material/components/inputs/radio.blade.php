@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'sa-admin-choice-list']) @attr(['id' => 'resource-field-'.($field['key']), 'tabindex' => '-1', 'role' => 'group', 'aria-labelledby' => 'resource-label-'.($field['key']), 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key']), 'aria-invalid' => $error ? 'true' : 'false'])>
            @startMarker('reactive', 'e1l1', ['stateKey' => ['field'], 'type' => 'foreach'])
            @foreach($field['options'] as $option)
                <label @class([$__VIEW_ID__ . "-e1l11-{$option['value']}", 'form-check', 'sa-admin-choice'])><input @class([$__VIEW_ID__ . "-e1l111-{$option['value']}", 'form-check-input']) @attr(['type' => $field['type'] === 'multiselect' ? 'checkbox' : 'radio', 'name' => $field['key'], 'value' => $option['value']]) @checked($option['selected'] ?? false) @disabled($locked || $field['readOnly'])><span @class([$__VIEW_ID__ . "-e1l112-{$option['value']}"])>@startMarker('output', "e1l112o1-{$option['value']}"){{ ($option['label'] ?? '') ? $option['label'] : text($option['labelKey']) }}@endMarker('output', "e1l112o1-{$option['value']}")</span></label>
            @endforeach
            @endMarker('reactive', 'e1l1')
        </div>
@endWrapper
