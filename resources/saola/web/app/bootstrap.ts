import { defineBundle, HeadService, SectionManager, ServiceProvider } from '@saolabs/client';

type Language = { prefix: string; label: string; og: string };
const DEFAULT_LOCALES: Record<string, Language> = {
    en: { prefix: '', label: 'English', og: 'en_US' },
    vi: { prefix: 'vn', label: 'Tiếng Việt', og: 'vi_VN' },
};
const DEFAULT_PAGES: string[] = ['', 'about', 'privacy', 'terms', 'contact'];

const locales = (): Record<string, Language> => {
    const configured = (window as any).APP_CONFIGS?.view?.systemData?.__site__?.locales;
    return (configured && Object.keys(configured).length > 0) ? configured : DEFAULT_LOCALES;
};
const sitePages = (): string[] => {
    const configured = (window as any).APP_CONFIGS?.view?.systemData?.__site__?.pages;
    return (configured && configured.length > 0) ? configured : DEFAULT_PAGES;
};
// The router renders before it commits history; helpers must use the destination.
let activePathname = location.pathname;
const resolvePath = (pathname = activePathname): [string, string] => {
    const map = locales();
    const path = pathname.replace(/^\/+|\/+$/g, '').replace(/\.html$/, '');
    for (const [locale, { prefix }] of Object.entries(map)) {
        if (prefix && (path === prefix || path.startsWith(prefix + '/'))) {
            return [locale, path.slice(prefix.length).replace(/^\//, '')];
        }
    }
    const fallback = Object.entries(map).find(([, language]) => language.prefix === '');
    return [fallback ? fallback[0] : 'en', path];
};
const siteUrl = (slug = '', locale = resolvePath()[0]): string => {
    const language = locales()[locale];
    if (!language) return '/' + slug;
    const match = slug.match(/^([^?#]*)(.*)$/);
    const path = match ? match[1] : slug;
    const tail = match ? match[2] : '';
    const page = path.replace(/^\/+|\/+$/g, '');
    const isHtml = page && (page.endsWith('.html') || sitePages().includes(page));
    const suffix = isHtml && !page.endsWith('.html') ? '.html' : '';
    return '/' + (language.prefix + '/' + page + suffix).replace(/^\/+|\/+$/g, '') + tail;
};

// Initialize the URL locale before the first hydration or standalone render.
class SiteLanguageProvider extends ServiceProvider {
    readonly name = 'site.language';
    readonly dependsOn = ['helper'];
    boot() {
        const catalog = (window as any).APP_CONFIGS?.i18n;
        if (catalog) {
            this.app.Helper.initTranslations({ ...catalog, locale: resolvePath()[0] });
        }
    }
}

export default defineBundle({
    name: 'web',
    providers: [SiteLanguageProvider],
    services: {},
    helpers: {
        site_url: siteUrl,
        site_locale: () => resolvePath()[0],
        site_slug: () => resolvePath()[1],
        site_languages: () => Object.entries(locales()).map(([locale, language]) => ({
            locale,
            label: language.label,
            url: siteUrl(resolvePath()[1], locale),
            current: locale === resolvePath()[0],
        })),
    },
    boot(app) {
        app.Router.beforeEach((_to, _from, path) => {
            activePathname = new URL(path, location.href).pathname;
            const locale = resolvePath()[0];
            if (locale !== app.Helper.getLocale()) {
                const catalog = (window as any).APP_CONFIGS?.i18n;
                if (catalog) {
                    app.Helper.initTranslations({ ...catalog, locale });
                    app.View.invalidateLocale();
                }
            }
            return true;
        });
        const origin = new URL(document.querySelector<HTMLLinkElement>('link[rel="canonical"]')?.href || location.href).origin;
        let trackedPath = location.pathname + location.search;
        const initializePage = () => {
            activePathname = location.pathname;
            const [locale, slug] = resolvePath();
            const controller = app.View.getCurrentView()?.__ctrl__;
            if (controller) {
                for (const section of controller.sections.values()) {
                    if (section.name.startsWith('meta:') || section.name === 'html:lang') SectionManager.add(section);
                }
                SectionManager.mountViewSections(controller.viewId);
                document.documentElement.lang = String(SectionManager.resolve('html:lang', resolvePath()[0]));
            }
            // The shared shell can survive navigation or resume from the page cache.
            for (const link of document.querySelectorAll<HTMLAnchorElement>('[data-language-link]')) {
                link.href = siteUrl(slug, link.lang);
                link.setAttribute('aria-current', link.lang === locale ? 'page' : 'false');
                link.onclick = () => {
                    link.closest('details')?.removeAttribute('open');
                };
            }
            for (const link of document.querySelectorAll<HTMLAnchorElement>('.site-nav a, .site-mobile-menu nav a, .site-header-cta, .site-logo, .footer-map a, .docs-nav a')) {
                const href = link.getAttribute('href');
                if (href && !href.startsWith('http') && !href.startsWith('#')) {
                    const target = resolvePath(new URL(link.href).pathname)[1];
                    link.href = siteUrl(target, locale);
                    const current = slug === target;
                    link.setAttribute('aria-current', current ? 'page' : 'false');
                }
            }
            const canonical = origin + siteUrl(slug, locale);
            HeadService.setLink('canonical', canonical);
            HeadService.setMetaProperty('og:url', canonical);
            const ogLocale = locales()[locale]?.og;
            if (ogLocale) {
                HeadService.setMetaProperty('og:locale', ogLocale);
            }
            for (const code of Object.keys(locales())) {
                HeadService.setLink('alternate', origin + siteUrl(slug, code), { attrs: { hreflang: code } });
            }
            const defaultEntry = Object.entries(locales()).find(([, language]) => language.prefix === '');
            const defaultLocale = defaultEntry ? defaultEntry[0] : 'en';
            HeadService.setLink('alternate', origin + siteUrl(slug, defaultLocale), { attrs: { hreflang: 'x-default' } });
            const pagePath = location.pathname + location.search;
            if (pagePath !== trackedPath) {
                (window as any).gtag?.('event', 'page_view', {
                    page_path: pagePath,
                    page_location: location.href,
                    page_title: document.title,
                });
                trackedPath = pagePath;
            }
            const banner = document.getElementById('lang-banner');
            if (banner) {
                const dismissed = typeof sessionStorage !== 'undefined' && sessionStorage.getItem('lang_redirected');
                if (dismissed) {
                    banner.hidden = true;
                } else {
                    const userLang = (navigator.language || (navigator as any).userLanguage || '').toLowerCase();
                    const isVN = userLang.includes('vi');
                    const isCurrentVN = locale === 'vi';
                    let toastMsg = '';
                    if (isVN && !isCurrentVN) {
                        const vnUrl = siteUrl(slug, 'vi') + location.hash;
                        toastMsg = `Bạn đang dùng trình duyệt Tiếng Việt? <a href="${vnUrl}" class="lang-inline-link">Chuyển sang phiên bản Tiếng Việt</a> để có trải nghiệm tốt nhất.`;
                    } else if (!isVN && isCurrentVN) {
                        const enUrl = siteUrl(slug, 'en') + location.hash;
                        toastMsg = `You seem to prefer English. <a href="${enUrl}" class="lang-inline-link">Switch to the English version</a>?`;
                    }
                    const bannerText = document.getElementById('lang-banner-text');
                    const bannerClose = document.getElementById('lang-banner-close');
                    if (toastMsg && bannerText) {
                        bannerText.innerHTML = toastMsg;
                        banner.hidden = false;
                        const inlineLink = bannerText.querySelector<HTMLAnchorElement>('.lang-inline-link');
                        if (inlineLink) {
                            inlineLink.onclick = () => {
                                sessionStorage.setItem('lang_redirected', 'true');
                                banner.hidden = true;
                            };
                        }
                        if (bannerClose) {
                            bannerClose.onclick = () => {
                                sessionStorage.setItem('lang_redirected', 'true');
                                banner.hidden = true;
                            };
                        }
                    } else {
                        banner.hidden = true;
                    }
                }
            }
        };
        if (typeof document !== 'undefined') {
            document.addEventListener('click', (e) => {
                const picker = document.querySelector('details.language-picker[open]');
                if (picker && !picker.contains(e.target as Node)) {
                    picker.removeAttribute('open');
                }
            });
        }
        app.Router.afterEach(initializePage);
        initializePage();
    },
});
