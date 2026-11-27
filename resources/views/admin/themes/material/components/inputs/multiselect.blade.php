@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@useState($optionQuery, '')
@useState($optionRows, $field['options'] ?? [])
@wrapper
<select @class([$__VIEW_ID__ . '-e1', 'form-select']) @attr(['id' => 'resource-field-'.($field['key']), 'name' => $field['key'], 'multiple' => true, 'size' => '5', 'aria-invalid' => $error ? 'true' : 'false', 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key'])]) @disabled($locked || $field['readOnly']) @required($field['required'])>
            @startMarker('reactive', 'e1l1', ['stateKey' => ['field', 'optionQuery', 'optionRows'], 'type' => 'foreach'])
            @foreach(($optionQuery === '' ? $field['options'] : $optionRows) as $option)
                <option @class([$__VIEW_ID__ . "-e1l11-{$option['value']}"]) @attr(['value' => $option['value']]) @selected($option['selected'] ?? false)>@startMarker('output', "e1l11o1-{$option['value']}"){{ ($option['label'] ?? '') ? $option['label'] : text($option['labelKey']) }}@endMarker('output', "e1l11o1-{$option['value']}")</option>
            @endforeach
            @endMarker('reactive', 'e1l1')
        </select>
@endWrapper
