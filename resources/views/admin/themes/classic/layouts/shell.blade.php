@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($navigation =  [], $currentPage =  '', $brand =  '', $branding =  [], $locales =  [], $dictionaryPattern =  '', $uiLocale =  '', $account =  [])
@useState($menuOpen, false)
@useState($sidebarCompact, false)
@useState($compactView, false)
@useState($mobileView, false)
@useState($flyoutKey, '')
@useState($flyoutTop, 0)
@useState($navItems, $navigation)
@useState($languageOpen, false)
@useState($accountOpen, false)
@useState($selectedLocale, $uiLocale)
@useState($languageBusy, false)
@pageStart
@wrapper
    <div @class([$__VIEW_ID__ . '-e1', 'saola-admin', 'is-sidebar-compact'=> $compactView, 'is-mobile-menu-open'=> $menuOpen])>
        <a @class([$__VIEW_ID__ . '-e11', 'sa-admin-skip']) @attr(['href' => '#admin-content'])>{{ text('admin.shell.skip') }}</a>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['menuOpen'], 'type' => 'if'])
        @if($menuOpen)
            <button @class([$__VIEW_ID__ . '-e1r1k11', 'sa-admin-sidebar-backdrop']) @attr(['type' => 'button', 'aria-label' => text('admin.shell.close_menu')])></button>
        @endif
        @endMarker('reactive', 'e1r1')
        <aside @class([$__VIEW_ID__ . '-e12', 'sa-admin-sidebar', 'is-open'=> $menuOpen]) @attr(['id' => 'sa-admin-navigation'])>
            <div @class([$__VIEW_ID__ . '-e121', 'sa-admin-brand', 'has-brand-text'=> $branding['showBrandText'] ?? true])>
                @startMarker('reactive', 'e121r1', ['stateKey' => ['branding'], 'type' => 'if'])
                @if(($branding['logoUrl'] ?? '') !== '')
                    <img @class([$__VIEW_ID__ . '-e121r1k11', 'sa-admin-brand-image', 'sa-admin-brand-full']) @attr(['src' => $branding['logoUrl'], 'alt' => $brand])>
                @else
                    <span @class([$__VIEW_ID__ . '-e121r1k21', 'sa-admin-mark', 'sa-admin-brand-full']) @attr(['aria-hidden' => 'true'])>@startMarker('output', 'e121r1k21o1'){{ $branding['initials'] ?? '' }}@endMarker('output', 'e121r1k21o1')</span>
                @endif
                @endMarker('reactive', 'e121r1')
                @startMarker('reactive', 'e121r2', ['stateKey' => ['branding'], 'type' => 'if'])
                @if($branding['showBrandText'] ?? true)
                    <span @class([$__VIEW_ID__ . '-e121r2k11', 'sa-admin-brand-label']) @attr(['title' => $brand])>@startMarker('output', 'e121r2k11o1'){{ $brand }}@endMarker('output', 'e121r2k11o1')</span>
                @endif
                @endMarker('reactive', 'e121r2')
                @startMarker('reactive', 'e121r3', ['stateKey' => ['branding'], 'type' => 'if'])
                @if(($branding['compactLogoUrl'] ?? '') !== '')
                    <img @class([$__VIEW_ID__ . '-e121r3k11', 'sa-admin-brand-image', 'sa-admin-brand-small']) @attr(['src' => $branding['compactLogoUrl'], 'alt' => $brand])>
                @else
                    <span @class([$__VIEW_ID__ . '-e121r3k21', 'sa-admin-mark', 'sa-admin-brand-small']) @attr(['aria-label' => $brand])>@startMarker('output', 'e121r3k21o1'){{ $branding['initials'] ?? '' }}@endMarker('output', 'e121r3k21o1')</span>
                @endif
                @endMarker('reactive', 'e121r3')
            </div>
            <nav @class([$__VIEW_ID__ . '-e122', 'sa-admin-nav-scroll']) @attr(['aria-label' => text('admin.shell.navigation')])>
                @startMarker('reactive', 'e122l1', ['stateKey' => ['navItems'], 'type' => 'foreach'])
                @foreach($navItems as $item)
                    @startMarker('reactive', "e122l1r1-{$item['key']}", ['stateKey' => [], 'type' => 'if'])
                    @if(count(($item['children'] ?? [])) > 0)
                        <div @class([$__VIEW_ID__ . "-e122l1r1k11-{$item['key']}", 'sa-admin-nav-group', 'is-flyout-open'=> $compactView && $flyoutKey === $item['key'], 'is-side-flyout'=> !$mobileView && !$compactView && !$item['active'] && $flyoutKey === $item['key']])>
                            <button @class([$__VIEW_ID__ . "-e122l1r1k111-{$item['key']}", 'sa-admin-nav-item sa-admin-nav-parent', 'is-active'=> $item['active']]) @attr(['type' => 'button', 'aria-label' => text($item['titleKey']), 'aria-expanded' => (($compactView || (!$mobileView && !$item['active'])) ? $flyoutKey === $item['key'] : $item['open'] || $flyoutKey === $item['key']) ? 'true' : 'false', 'aria-controls' => 'admin-submenu-'.($item['key'])])>
                                <svg @class([$__VIEW_ID__ . "-e122l1r1k1111-{$item['key']}", 'sa-admin-nav-icon']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.6', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . "-e122l1r1k11111-{$item['key']}"]) @attr(['d' => $item['iconPath'] ?? 'M3 7V5h6l2 2h10v13H3z'])></path></svg>
                                <span @class([$__VIEW_ID__ . "-e122l1r1k1112-{$item['key']}", 'sa-admin-nav-label'])>@startMarker('output', "e122l1r1k1112o1-{$item['key']}"){{ text($item['titleKey']) }}@endMarker('output', "e122l1r1k1112o1-{$item['key']}")</span><span @class([$__VIEW_ID__ . "-e122l1r1k1113-{$item['key']}", 'sa-admin-chevron']) @attr(['aria-hidden' => 'true'])></span>
                            </button>
                            @startMarker('reactive', "e122l1r1k11r1-{$item['key']}", ['stateKey' => ['compactView', 'flyoutKey', 'mobileView'], 'type' => 'if'])
                            @if(($compactView || (!$mobileView && !$item['active'])) ? $flyoutKey === $item['key'] : $item['open'] || $flyoutKey === $item['key'])
                            <ul @class([$__VIEW_ID__ . "-e122l1r1k11r1k11-{$item['key']}", 'sa-admin-submenu']) @attr(['id' => 'admin-submenu-'.($item['key']), 'style' => '--sa-admin-flyout-top: '.($flyoutTop).'px'])>
                                @startMarker('reactive', "e122l1r1k11r1k11r1-{$item['key']}", ['stateKey' => ['compactView'], 'type' => 'if'])
                                @if($compactView)
                                    <li @class([$__VIEW_ID__ . "-e122l1r1k11r1k11r1k11-{$item['key']}", 'sa-admin-flyout-title']) @attr(['aria-hidden' => 'true'])><span @class([$__VIEW_ID__ . "-e122l1r1k11r1k11r1k111-{$item['key']}"])>@startMarker('output', "e122l1r1k11r1k11r1k111o1-{$item['key']}"){{ text($item['titleKey']) }}@endMarker('output', "e122l1r1k11r1k11r1k111o1-{$item['key']}")</span><span @class([$__VIEW_ID__ . "-e122l1r1k11r1k11r1k112-{$item['key']}", 'sa-admin-chevron'])></span></li>
                                @endif
                                @endMarker('reactive', "e122l1r1k11r1k11r1-{$item['key']}")
                                @foreach($item['children'] as $child)
                                    <li @class([$__VIEW_ID__ . "-e122l1r1k11r1k11l21-{$item['key']}-{$child['key']}"])><a @class([$__VIEW_ID__ . "-e122l1r1k11r1k11l211-{$item['key']}-{$child['key']}", 'sa-admin-nav-child', 'is-active'=> $child['active']]) @attr(['href' => $child['url'], 'aria-current' => $child['active'] ? 'page' : 'false'])>@startMarker('output', "e122l1r1k11r1k11l211o1-{$item['key']}-{$child['key']}"){{ text($child['titleKey']) }}@endMarker('output', "e122l1r1k11r1k11l211o1-{$item['key']}-{$child['key']}")</a></li>
                                @endforeach
                            </ul>
                            @endif
                            @endMarker('reactive', "e122l1r1k11r1-{$item['key']}")
                        </div>
                    @else
                        <div @class([$__VIEW_ID__ . "-e122l1r1k21-{$item['key']}", 'sa-admin-nav-group', 'is-flyout-open'=> $compactView && $flyoutKey === $item['key']])>
                            <a @class([$__VIEW_ID__ . "-e122l1r1k211-{$item['key']}", 'sa-admin-nav-item', 'is-active'=> $item['active'] ?? false]) @attr(['href' => $item['url'], 'aria-label' => text($item['titleKey']), 'aria-current' => ($item['active'] ?? false) ? 'page' : 'false'])>
                                <svg @class([$__VIEW_ID__ . "-e122l1r1k2111-{$item['key']}", 'sa-admin-nav-icon']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.6', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . "-e122l1r1k21111-{$item['key']}"]) @attr(['d' => $item['iconPath'] ?? 'M3 7V5h6l2 2h10v13H3z'])></path></svg>
                                <span @class([$__VIEW_ID__ . "-e122l1r1k2112-{$item['key']}", 'sa-admin-nav-label'])>@startMarker('output', "e122l1r1k2112o1-{$item['key']}"){{ text($item['titleKey']) }}@endMarker('output', "e122l1r1k2112o1-{$item['key']}")</span>
                                @startMarker('reactive', "e122l1r1k211r1-{$item['key']}", ['stateKey' => ['compactView', 'flyoutKey'], 'type' => 'if'])
                                @if($compactView && $flyoutKey === $item['key'])
                                    <span @class([$__VIEW_ID__ . "-e122l1r1k211r1k11-{$item['key']}", 'sa-admin-flyout-label']) @attr(['style' => '--sa-admin-flyout-top: '.($flyoutTop).'px', 'aria-hidden' => 'true'])>@startMarker('output', "e122l1r1k211r1k11o1-{$item['key']}"){{ text($item['titleKey']) }}@endMarker('output', "e122l1r1k211r1k11o1-{$item['key']}")</span>
                                @endif
                                @endMarker('reactive', "e122l1r1k211r1-{$item['key']}")
                            </a>
                        </div>
                    @endif
                    @endMarker('reactive', "e122l1r1-{$item['key']}")
                @endforeach
                @endMarker('reactive', 'e122l1')
            </nav>
        </aside>
        <div @class([$__VIEW_ID__ . '-e13', 'sa-admin-main'])>
            <header @class([$__VIEW_ID__ . '-e131', 'sa-admin-topbar'])>
                <button @class([$__VIEW_ID__ . '-e1311', 'sa-admin-menu-toggle']) @attr(['id' => 'admin-menu-toggle', 'type' => 'button', 'aria-label' => $mobileView ? text('admin.shell.menu') : ($sidebarCompact ? text('admin.shell.expand_sidebar') : text('admin.shell.collapse_sidebar')), 'aria-controls' => 'sa-admin-navigation', 'aria-expanded' => ($mobileView ? $menuOpen : !$sidebarCompact) ? 'true' : 'false'])>
                    <svg @class([$__VIEW_ID__ . '-e13111', 'sa-admin-header-icon']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'stroke-linecap' => 'round', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e131111']) @attr(['d' => 'M4 6h16 M4 12h16 M4 18h16'])></path></svg>
                </button>
                @startMarker('blockoutlet', 'e131b1')
                @useBlock('heading')
                @endMarker('blockoutlet', 'e131b1')
                <div @class([$__VIEW_ID__ . '-e1312', 'sa-admin-header-actions'])>
                    <a @class([$__VIEW_ID__ . '-e13121', 'sa-admin-header-trigger', 'sa-admin-site-link', 'btn', 'btn-ghost-secondary', 'shadow-none']) @attr(['href' => '/', 'target' => '_blank', 'rel' => 'noopener', 'aria-label' => text('admin.shell.open_site')])>
                        <svg @class([$__VIEW_ID__ . '-e131211', 'sa-admin-header-icon']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.7', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e1312111']) @attr(['d' => 'M3 11.5 12 4l9 7.5'])></path><path @class([$__VIEW_ID__ . '-e1312112']) @attr(['d' => 'M5.5 10v9.5h13V10'])></path></svg>
                        <span @class([$__VIEW_ID__ . '-e131212', 'sa-admin-site-label'])>{{ text('admin.shell.open_site') }}</span>
                    </a>
                    <div @class([$__VIEW_ID__ . '-e13122', 'sa-admin-languages', 'sa-admin-header-dropdown']) @attr(['aria-label' => text('admin.shell.language')])>
                        <button @class([$__VIEW_ID__ . '-e131221', 'sa-admin-header-trigger']) @attr(['id' => 'admin-language-toggle', 'type' => 'button', 'aria-label' => text('admin.shell.language'), 'aria-expanded' => $languageOpen ? 'true' : 'false', 'aria-controls' => 'admin-language-menu']) @disabled($languageBusy)>
                            <svg @class([$__VIEW_ID__ . '-e1312211', 'sa-admin-header-icon']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.7', 'aria-hidden' => 'true'])><circle @class([$__VIEW_ID__ . '-e13122111']) @attr(['cx' => '12', 'cy' => '12', 'r' => '9'])></circle><ellipse @class([$__VIEW_ID__ . '-e13122112']) @attr(['cx' => '12', 'cy' => '12', 'rx' => '4', 'ry' => '9'])></ellipse><path @class([$__VIEW_ID__ . '-e13122113']) @attr(['d' => 'M3 12h18'])></path></svg>
                            <span @class([$__VIEW_ID__ . '-e1312212', 'sa-admin-language-code'])>@startMarker('output', 'e1312212o1'){{ $selectedLocale }}@endMarker('output', 'e1312212o1')</span><svg @class([$__VIEW_ID__ . '-e1312213', 'sa-admin-dropdown-chevron']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e13122131']) @attr(['d' => 'm6 9 6 6 6-6']) /></svg>
                        </button>
                        @startMarker('reactive', 'e13122r1', ['stateKey' => ['languageOpen'], 'type' => 'if'])
                        @if($languageOpen)
                            <div @class([$__VIEW_ID__ . '-e13122r1k11', 'sa-admin-header-popover']) @attr(['id' => 'admin-language-menu', 'aria-label' => text('admin.shell.language')])>
                                <p @class([$__VIEW_ID__ . '-e13122r1k111', 'sa-admin-popover-label'])>{{ text('admin.shell.language') }}</p>
                                @startMarker('reactive', 'e13122r1k11l1', ['stateKey' => ['locales'], 'type' => 'foreach'])
                                @foreach($locales as $language)
                                    <button @class([$__VIEW_ID__ . "-e13122r1k11l11-{$language['code']}", 'sa-admin-language-option', 'is-active'=> $language['code'] === $selectedLocale]) @attr(['type' => 'button', 'data-locale' => $language['code'], 'aria-pressed' => $language['code'] === $selectedLocale ? 'true' : 'false']) @disabled($languageBusy)>
                                        <span @class([$__VIEW_ID__ . "-e13122r1k11l111-{$language['code']}"]) @attr(['lang' => $language['code']])>@startMarker('output', "e13122r1k11l111o1-{$language['code']}"){{ $language['name'] ?? $language['code'] }}@endMarker('output', "e13122r1k11l111o1-{$language['code']}")</span><span @class([$__VIEW_ID__ . "-e13122r1k11l112-{$language['code']}", 'sa-admin-language-option-code'])>@startMarker('output', "e13122r1k11l112o1-{$language['code']}"){{ $language['code'] }}@endMarker('output', "e13122r1k11l112o1-{$language['code']}")</span>
                                    </button>
                                @endforeach
                                @endMarker('reactive', 'e13122r1k11l1')
                            </div>
                        @endif
                        @endMarker('reactive', 'e13122r1')
                    </div>
                    <div @class([$__VIEW_ID__ . '-e13123', 'sa-admin-account', 'sa-admin-header-dropdown'])>
                        <button @class([$__VIEW_ID__ . '-e131231', 'sa-admin-account-trigger']) @attr(['id' => 'admin-account-toggle', 'type' => 'button', 'aria-label' => text('admin.shell.account'), 'aria-expanded' => $accountOpen ? 'true' : 'false', 'aria-controls' => 'admin-account-menu'])>
                            @startMarker('reactive', 'e131231r1', ['stateKey' => ['account'], 'type' => 'if'])
                            @if(($account['avatar'] ?? '') !== '')
                                <img @class([$__VIEW_ID__ . '-e131231r1k11', 'sa-admin-avatar']) @attr(['src' => $account['avatar'], 'alt' => ''])>
                            @else
                                <span @class([$__VIEW_ID__ . '-e131231r1k21', 'sa-admin-avatar']) @attr(['aria-hidden' => 'true'])>@startMarker('output', 'e131231r1k21o1'){{ $account['initials'] ?? 'U' }}@endMarker('output', 'e131231r1k21o1')</span>
                            @endif
                            @endMarker('reactive', 'e131231r1')
                            <span @class([$__VIEW_ID__ . '-e1312311', 'sa-admin-account-caption'])>
                                <strong @class([$__VIEW_ID__ . '-e13123111'])>@startMarker('output', 'e13123111o1'){{ ($account['name'] ?? '') !== '' ? $account['name'] : text('admin.shell.account') }}@endMarker('output', 'e13123111o1')</strong>
                                @startMarker('reactive', 'e1312311r1', ['stateKey' => ['account'], 'type' => 'if'])
                                @if(($account['subtitle'] ?? '') !== '')
<small @class([$__VIEW_ID__ . '-e1312311r1k11'])>@startMarker('output', 'e1312311r1k11o1'){{ $account['subtitle'] }}@endMarker('output', 'e1312311r1k11o1')</small>
@endif
@endMarker('reactive', 'e1312311r1')
                            </span>
                            <svg @class([$__VIEW_ID__ . '-e1312312', 'sa-admin-dropdown-chevron']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e13123121']) @attr(['d' => 'm6 9 6 6 6-6']) /></svg>
                        </button>
                        @startMarker('reactive', 'e13123r1', ['stateKey' => ['accountOpen'], 'type' => 'if'])
                        @if($accountOpen)
                            <div @class([$__VIEW_ID__ . '-e13123r1k11', 'sa-admin-header-popover']) @attr(['id' => 'admin-account-menu', 'aria-label' => text('admin.shell.account')])>
                                <div @class([$__VIEW_ID__ . '-e13123r1k111', 'sa-admin-account-summary'])>
                                    <strong @class([$__VIEW_ID__ . '-e13123r1k1111'])>@startMarker('output', 'e13123r1k1111o1'){{ ($account['name'] ?? '') !== '' ? $account['name'] : text('admin.shell.account') }}@endMarker('output', 'e13123r1k1111o1')</strong>
                                    @startMarker('reactive', 'e13123r1k111r1', ['stateKey' => ['account'], 'type' => 'if'])
                                    @if(($account['email'] ?? '') !== '')
                                        <small @class([$__VIEW_ID__ . '-e13123r1k111r1k11'])>@startMarker('output', 'e13123r1k111r1k11o1'){{ $account['email'] }}@endMarker('output', 'e13123r1k111r1k11o1')</small>
                                    @endif
                                    @endMarker('reactive', 'e13123r1k111r1')
                                </div>
                                @startMarker('reactive', 'e13123r1k11l1', ['stateKey' => ['account'], 'type' => 'foreach'])
                                @foreach($account['links'] ?? [] as $link)
                                    <a @class([$__VIEW_ID__ . "-e13123r1k11l11-{$link['key']}", 'sa-admin-account-link']) @attr(['href' => $link['url']])>@startMarker('output', "e13123r1k11l11o1-{$link['key']}"){{ text($link['titleKey']) }}@endMarker('output', "e13123r1k11l11o1-{$link['key']}")</a>
                                @endforeach
                                @endMarker('reactive', 'e13123r1k11l1')
                                @startMarker('reactive', 'e13123r1k11r2', ['stateKey' => ['account'], 'type' => 'if'])
                                @if(($account['logoutUrl'] ?? '') !== '')
                                    <form @class([$__VIEW_ID__ . '-e13123r1k11r2k11']) @attr(['action' => $account['logoutUrl'], 'method' => 'post'])>
                                        <input @class([$__VIEW_ID__ . '-e13123r1k11r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $account['csrfToken']])>
                                        @startMarker('reactive', 'e13123r1k11r2k11r1', ['stateKey' => ['account'], 'type' => 'if'])
                                        @if($account['logoutMethod'] === 'DELETE')
                                            <input @class([$__VIEW_ID__ . '-e13123r1k11r2k11r1k11']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                        @endif
                                        @endMarker('reactive', 'e13123r1k11r2k11r1')
                                        <button @class([$__VIEW_ID__ . '-e13123r1k11r2k112', 'sa-admin-logout']) @attr(['type' => 'submit'])>{{ text('admin.shell.logout') }}</button>
                                    </form>
                                @endif
                                @endMarker('reactive', 'e13123r1k11r2')
                            </div>
                        @endif
                        @endMarker('reactive', 'e13123r1')
                    </div>
                </div>
            </header>
            <main @class([$__VIEW_ID__ . '-e132', 'sa-admin-content']) @attr(['id' => 'admin-content', 'tabindex' => '-1'])>
                @startMarker('blockoutlet', 'e132b1')
                @useBlock('content')
                @endMarker('blockoutlet', 'e132b1')
            </main>
        </div>
    </div>
@endWrapper
    @pageEnd
