@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@useState($optionQuery, '')
@useState($optionRows, $field['options'] ?? [])
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['field'], 'type' => 'if'])
@if(($field['template'] ?? '') === 'relation')
            <input @class([$__VIEW_ID__ . '-r1k11', 'form-control', 'sa-admin-option-search']) @attr(['type' => 'search', 'aria-label' => text('admin.input.search_options'), 'placeholder' => text('admin.input.search_options')]) @disabled($locked || $field['readOnly'])>
        @endif
        @endMarker('reactive', 'r1')
        <select @class([$__VIEW_ID__ . '-e1', 'form-select']) @attr(['id' => 'resource-field-'.($field['key']), 'name' => $field['key'], 'aria-invalid' => $error ? 'true' : 'false', 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key'])]) @disabled($locked || $field['readOnly']) @required($field['required'])>
            <option @class([$__VIEW_ID__ . '-e11']) @attr(['value' => '']) @selected($field['value'] === '' || $field['value'] === null)>{{ text('admin.input.choose_option') }}</option>
            @startMarker('reactive', 'e1l1', ['stateKey' => ['field', 'optionQuery', 'optionRows'], 'type' => 'foreach'])
            @foreach(($optionQuery === '' ? $field['options'] : $optionRows) as $option)
                <option @class([$__VIEW_ID__ . "-e1l11-{$option['value']}"]) @attr(['value' => $option['value']]) @selected($option['selected'] ?? false)>@startMarker('output', "e1l11o1-{$option['value']}"){{ ($option['label'] ?? '') ? $option['label'] : text($option['labelKey']) }}@endMarker('output', "e1l11o1-{$option['value']}")</option>
            @endforeach
            @endMarker('reactive', 'e1l1')
        </select>
@endWrapper
