@props(['url'])
<tr>
<td class="header">
{{-- Ảnh trong thư phải là địa chỉ công khai (APP_URL); SVG bị nhiều hộp thư chặn nên dùng PNG. --}}
<a href="{{ $url }}" style="display: inline-block; text-decoration: none; color: #7b3a8c; font-size: 20px; font-weight: bold;">
<img src="{{ rtrim((string) config('app.url'), '/') }}/static/saola/brand/icon-192.png" width="48" height="48" alt="" style="vertical-align: middle; margin-right: 10px; border: 0;">{!! $slot !!}
</a>
</td>
</tr>
