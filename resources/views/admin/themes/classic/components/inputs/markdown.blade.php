@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@wrapper
@startMarker('component', 'c1')
@include($__base__ . 'components.inputs.textarea', ['field'=> $field, 'error'=> $error, 'locked'=> $locked, 'onChange'=> $onChange, 'onMedia'=> $onMedia, 'mediaAvailable'=> $mediaAvailable])
@endMarker('component', 'c1')
@endWrapper
