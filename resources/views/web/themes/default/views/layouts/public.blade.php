@addCssLink('/static/saola/demo-site.css')
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "base")
    @block('shell')
        <div @class([$__VIEW_ID__ . '-sshell-1', 'site-frame'])>
            <div @class([$__VIEW_ID__ . '-sshell-11', 'lang-banner']) @attr(['hidden' => true, 'id' => 'lang-banner'])>
                <div @class([$__VIEW_ID__ . '-sshell-111', 'site-shell', 'lang-banner-inner'])>
                    <span @class([$__VIEW_ID__ . '-sshell-1111']) @attr(['id' => 'lang-banner-text'])></span>
                    <button @class([$__VIEW_ID__ . '-sshell-1112']) @attr(['type' => 'button', 'id' => 'lang-banner-close', 'aria-label' => trans('site.layout.accessibility.close')])>×</button>
                </div>
            </div>
            <header @class([$__VIEW_ID__ . '-sshell-12', 'site-header'])>
                <div @class([$__VIEW_ID__ . '-sshell-121', 'site-shell'])>
                    <div @class([$__VIEW_ID__ . '-sshell-1211', 'site-header-row'])>
                        <a @class([$__VIEW_ID__ . '-sshell-12111', 'site-logo']) @attr(['href' => site_url(''), 'aria-label' => trans('site.layout.accessibility.home')])>
                            <span @class([$__VIEW_ID__ . '-sshell-121111', 'site-logo-mark']) @attr(['aria-hidden' => 'true'])><img @class([$__VIEW_ID__ . '-sshell-1211111']) @attr(['src' => '/static/saola/brand/saola-mark.svg', 'alt' => ''])></span>
                            <span @class([$__VIEW_ID__ . '-sshell-121112'])><span @class([$__VIEW_ID__ . '-sshell-1211121', 'logo-saola'])>Sao</span><span @class([$__VIEW_ID__ . '-sshell-1211122', 'logo-labs'])>la</span></span>
                        </a>

                        <div @class([$__VIEW_ID__ . '-sshell-12112', 'site-header-collapse'])>
                            <nav @class([$__VIEW_ID__ . '-sshell-121121', 'site-nav']) @attr(['aria-label' => trans('site.layout.accessibility.navigation')])>
                                <a @class([$__VIEW_ID__ . '-sshell-1211211']) @attr(['href' => site_url('about')])>{{ trans('site.navigation.about') }}</a>
                                <a @class([$__VIEW_ID__ . '-sshell-1211212']) @attr(['href' => site_url('contact')])>{{ trans('site.layout.footer.links.contact') }}</a>
                            </nav>
                            <div @class([$__VIEW_ID__ . '-sshell-121122', 'site-header-actions'])>
                                <a @class([$__VIEW_ID__ . '-sshell-1211221', 'site-header-cta']) @attr(['href' => site_url('')])>{{ trans('site.layout.accessibility.home') }} <span @class([$__VIEW_ID__ . '-sshell-12112211'])>↗</span></a>
                            </div>
                        </div>

                        <details @class([$__VIEW_ID__ . '-sshell-12113', 'site-mobile-menu'])>
                            <summary @class([$__VIEW_ID__ . '-sshell-121131']) @attr(['aria-label' => trans('site.layout.accessibility.open_menu')])>☰</summary>
                            <nav @class([$__VIEW_ID__ . '-sshell-121132']) @attr(['aria-label' => trans('site.layout.accessibility.mobile_nav')])>
                                <a @class([$__VIEW_ID__ . '-sshell-1211321']) @attr(['href' => site_url('about')])>{{ trans('site.navigation.about') }}</a>
                                <a @class([$__VIEW_ID__ . '-sshell-1211322']) @attr(['href' => site_url('contact')])>{{ trans('site.layout.footer.links.contact') }}</a>
                                <a @class([$__VIEW_ID__ . '-sshell-1211323', 'site-header-cta']) @attr(['href' => site_url('')])>{{ trans('site.layout.accessibility.home') }} →</a>
                            </nav>
                        </details>
                    </div>
                </div>
            </header>

            <main @class([$__VIEW_ID__ . '-sshell-13', 'site-main'])>
                @startMarker('blockoutlet', 'sshell-13b1')
                @useBlock('content')
                @endMarker('blockoutlet', 'sshell-13b1')
            </main>

            <footer @class([$__VIEW_ID__ . '-sshell-14', 'site-footer'])>
                <div @class([$__VIEW_ID__ . '-sshell-141', 'footer-intro'])>
                    <a @class([$__VIEW_ID__ . '-sshell-1411', 'site-logo', 'site-logo-footer']) @attr(['href' => site_url(''), 'aria-label' => trans('site.layout.accessibility.home')])>
                        <span @class([$__VIEW_ID__ . '-sshell-14111', 'site-logo-mark']) @attr(['aria-hidden' => 'true'])><img @class([$__VIEW_ID__ . '-sshell-141111']) @attr(['src' => '/static/saola/brand/saola-mark.svg', 'alt' => ''])></span>
                        <span @class([$__VIEW_ID__ . '-sshell-14112'])><span @class([$__VIEW_ID__ . '-sshell-141121', 'logo-saola'])>Sao</span><span @class([$__VIEW_ID__ . '-sshell-141122', 'logo-labs'])>la</span></span>
                    </a>
                    <p @class([$__VIEW_ID__ . '-sshell-1412'])>{{ trans('site.layout.footer.description') }}</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sshell-142', 'footer-map'])>
                    <div @class([$__VIEW_ID__ . '-sshell-1421'])>
                        <span @class([$__VIEW_ID__ . '-sshell-14211'])>{{ trans('site.layout.footer.sections.practice') }}</span>
                        <a @class([$__VIEW_ID__ . '-sshell-14212']) @attr(['href' => site_url('about')])>{{ trans('site.layout.footer.links.about') }}</a>
                        <a @class([$__VIEW_ID__ . '-sshell-14213']) @attr(['href' => site_url('contact')])>{{ trans('site.layout.footer.links.contact') }}</a>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sshell-1422'])>
                        <span @class([$__VIEW_ID__ . '-sshell-14221'])>{{ trans('site.layout.footer.sections.legal') }}</span>
                        <a @class([$__VIEW_ID__ . '-sshell-14222']) @attr(['href' => site_url('privacy')])>{{ trans('site.layout.footer.links.privacy') }}</a>
                        <a @class([$__VIEW_ID__ . '-sshell-14223']) @attr(['href' => site_url('terms')])>{{ trans('site.layout.footer.links.terms') }}</a>
                    </div>
                </div>
                <div @class([$__VIEW_ID__ . '-sshell-143', 'footer-bottom-row']) @attr(['style' => 'grid-column: 1 / -1;'])>
                    <small @class([$__VIEW_ID__ . '-sshell-1431', 'footer-copy'])>{{ trans('site.layout.footer.copyright') }}</small>
                    <div @class([$__VIEW_ID__ . '-sshell-1432', 'footer-languages'])>
                        <svg @class([$__VIEW_ID__ . '-sshell-14321', 'lang-icon']) @attr(['viewBox' => '0 0 24 24', 'width' => '15', 'height' => '15', 'stroke' => 'currentColor', 'stroke-width' => '2', 'fill' => 'none', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true'])><circle @class([$__VIEW_ID__ . '-sshell-143211']) @attr(['cx' => '12', 'cy' => '12', 'r' => '10'])></circle><line @class([$__VIEW_ID__ . '-sshell-143212']) @attr(['x1' => '2', 'y1' => '12', 'x2' => '22', 'y2' => '12'])></line><path @class([$__VIEW_ID__ . '-sshell-143213']) @attr(['d' => 'M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z'])></path></svg>
                        @foreach(site_languages() as $language)
<a @class([$__VIEW_ID__ . "-sshell-1432l11-{$language['locale']}"]) @attr(['href' => $language['url'], 'data-language-link' => 'true', 'lang' => $language['locale'], 'hreflang' => $language['locale'], 'aria-current' => $language['current'] ? 'page' : 'false'])>@startMarker('output', "sshell-1432l11o1-{$language['locale']}"){{ $language['label'] }}@endMarker('output', "sshell-1432l11o1-{$language['locale']}")</a>
@endforeach
                    </div>
                </div>
            </footer>
        </div>
    @endblock
