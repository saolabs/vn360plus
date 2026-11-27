@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@useState($tagText, $field['tagText'] ?? '')
@wrapper
<input @class([$__VIEW_ID__ . '-e1', 'form-control']) @attr(['id' => 'resource-field-'.($field['key']), 'name' => $field['key'], 'type' => 'text', 'value' => $tagText, 'placeholder' => text($field['placeholderKey'] ?? ''), 'aria-invalid' => $error ? 'true' : 'false', 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key'])]) @disabled($locked || $field['readOnly']) @required($field['required'])>
        <small @class([$__VIEW_ID__ . '-e2'])>{{ text('admin.input.tags_hint') }}</small>
@endWrapper
