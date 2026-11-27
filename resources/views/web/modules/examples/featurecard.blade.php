<?php $__helper->addStyle('/* Cùng bảng màu với khu docs/lab — biến lấy từ demo-site.css. */
    .feature-card.se47411f2 {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 18px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: #fff;
    }
    .feature-card header.se47411f2 { display: flex; align-items: baseline; gap: 8px; }
    .feature-card header span.se47411f2 {
        font-size: 11px; font-weight: 700; letter-spacing: .06em;
        color: var(--muted); font-variant-numeric: tabular-nums;
    }
    .feature-card h3.se47411f2 { margin: 0; font-size: 15px; font-weight: 700; }
    .feature-card > code.se47411f2 {
        align-self: flex-start;
        padding: 3px 8px; border-radius: 5px;
        background: var(--mist); color: var(--muted);
        font-size: 12px;
    }
    .feature-card__body.se47411f2 { display: flex; flex-direction: column; gap: 10px; font-size: 14px; }
    .feature-card__body p.se47411f2 { margin: 0; line-height: 1.6; }

    /* Tông chỉ còn là một vạch màu mảnh.se47411f2, không đổi cả khung. */
    .feature-card--pink.se47411f2 { border-top: 3px solid #d93a11; }
    .feature-card--cyan.se47411f2 { border-top: 3px solid #0e7c86; }
    .feature-card--yellow.se47411f2 { border-top: 3px solid #b8860b; }'); ?>
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($__ONE_CHILDREN_CONTENT__ = '')
<?php if(!array_key_exists('number', get_defined_vars())) $number = '01'; if(!array_key_exists('title', get_defined_vars())) $title = 'Feature'; if(!array_key_exists('source', get_defined_vars())) $source = ''; if(!array_key_exists('tone', get_defined_vars())) $tone = 'pink'; ?>
@wrapper
<article @class([$__VIEW_ID__ . '-e1', 'se47411f2', 'feature-card', 'feature-card--pink'=> $tone === 'pink', 'feature-card--cyan'=> $tone === 'cyan', 'feature-card--yellow'=> $tone === 'yellow'])>
        <header @class([$__VIEW_ID__ . '-e11', 'se47411f2'])>
            <span @class([$__VIEW_ID__ . '-e111', 'se47411f2'])>@startMarker('output', 'e111o1'){{ $number }}@endMarker('output', 'e111o1')</span>
            <h3 @class([$__VIEW_ID__ . '-e112', 'se47411f2'])>@startMarker('output', 'e112o1'){{ $title }}@endMarker('output', 'e112o1')</h3>
        </header>
        <code @class([$__VIEW_ID__ . '-e12', 'se47411f2'])>@startMarker('output', 'e12o1'){!! $source !!}@endMarker('output', 'e12o1')</code>
        <div @class([$__VIEW_ID__ . '-e13', 'se47411f2', 'feature-card__body'])>
            {!! $__ONE_CHILDREN_CONTENT__ !!}
        </div>
    </article>
@endWrapper
