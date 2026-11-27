<?php $__helper->addStyle('.ucard.sf3a5649b { display: grid; grid-template-columns: 56px 1fr auto; gap: 12px; align-items: center; padding: 10px 12px; }
    .ucard__id.sf3a5649b { font: 700 13px/1 Courier, monospace; opacity: .55; }
    .ucard__main.sf3a5649b { display: grid; }
    .ucard__main small.sf3a5649b { opacity: .6; }
    .ucard__rev.sf3a5649b { font: 12px/1 Courier, monospace; opacity: .5; }
    .ucard--hl.sf3a5649b { outline: 2px solid var(--cobalt, #2b50ff); }'); ?>
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

<?php if(!array_key_exists('user', get_defined_vars())) $user = []; if(!array_key_exists('highlight', get_defined_vars())) $highlight = false; ?>
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'sf3a5649b', 'ucard', 'ucard--hl'=> $highlight])>
        <div @class([$__VIEW_ID__ . '-e11', 'sf3a5649b', 'ucard__id'])>#@startMarker('output', 'e11o1'){{ $user['id'] }}@endMarker('output', 'e11o1')</div>
        <div @class([$__VIEW_ID__ . '-e12', 'sf3a5649b', 'ucard__main'])>
            <strong @class([$__VIEW_ID__ . '-e121', 'sf3a5649b'])>@startMarker('output', 'e121o1'){{ $user['name'] }}@endMarker('output', 'e121o1')</strong>
            <small @class([$__VIEW_ID__ . '-e122', 'sf3a5649b'])>@startMarker('output', 'e122o1'){{ $user['email'] }}@endMarker('output', 'e122o1')</small>
        </div>
        <div @class([$__VIEW_ID__ . '-e13', 'sf3a5649b', 'ucard__rev'])>rev @startMarker('output', 'e13o1'){{ $user['rev'] }}@endMarker('output', 'e13o1')</div>
    </div>
@endWrapper
