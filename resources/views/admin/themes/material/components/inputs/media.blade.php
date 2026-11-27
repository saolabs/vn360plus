@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'sa-admin-media-field'])>
            @startMarker('reactive', 'e1r1', ['stateKey' => ['field'], 'type' => 'if'])
            @if($field['type'] === 'image' && ($field['previewUrl'] ?? '') !== '')
<img @class([$__VIEW_ID__ . '-e1r1k11', 'sa-admin-media-field-preview']) @attr(['src' => $field['previewUrl'], 'alt' => text($field['labelKey'])])>
@endif
@endMarker('reactive', 'e1r1')
            <input @class([$__VIEW_ID__ . '-e11', 'form-control']) @attr(['id' => 'resource-field-'.($field['key']), 'name' => $field['key'], 'type' => 'text', 'value' => $field['value'], 'placeholder' => text('admin.media.url'), 'aria-invalid' => $error ? 'true' : 'false', 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key'])]) @disabled($locked || $field['readOnly']) @required($field['required'])>
            <div @class([$__VIEW_ID__ . '-e12', 'sa-admin-media-field-actions'])><button @class([$__VIEW_ID__ . '-e121', 'btn', 'btn-light', 'btn-sm']) @attr(['type' => 'button']) @disabled($locked || $field['readOnly'] || !$mediaAvailable)>{{ text('admin.media.choose') }}</button><button @class([$__VIEW_ID__ . '-e122', 'btn', 'btn-light', 'btn-sm']) @attr(['type' => 'button']) @disabled($locked || $field['readOnly'] || !$field['value'])>{{ text('admin.media.remove') }}</button></div>
        </div>
@endWrapper
