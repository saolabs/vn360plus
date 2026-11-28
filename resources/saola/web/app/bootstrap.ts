import { defineBundle, SectionManager, ServiceProvider } from '@saolabs/client';
import { persistentAudioDock } from './services/PersistentAudioDock';
import { portalLayoutEditor } from './services/PortalLayoutEditor';
import { blockEditor } from './services/BlockEditor';
import { initThemeStudio, syncBlogThemeStylesheet } from './services/ThemeStudioPreview';

type Language = { prefix: string; label: string; og: string };
const DEFAULT_LOCALES: Record<string, Language> = {
    vi: { prefix: '', label: 'Tiếng Việt', og: 'vi_VN' },
};

const locales = (): Record<string, Language> => {
    const configured = (window as any).APP_CONFIGS?.view?.systemData?.__site__?.locales;
    return (configured && Object.keys(configured).length > 0) ? configured : DEFAULT_LOCALES;
};

let activePathname = location.pathname;

const resolvePath = (pathname = activePathname): [string, string] => {
    const map = locales();
    const path = pathname.replace(/^\/+|\/+$/g, '').replace(/\.html$/, '');
    const fallback = Object.entries(map).find(([, language]) => language.prefix === '');
    return [fallback ? fallback[0] : 'vi', path];
};

const siteUrl = (slug = '', locale = resolvePath()[0]): string => {
    const language = locales()[locale];
    if (!language) return '/' + slug.replace(/^\/+/, '');
    const match = slug.match(/^([^?#]*)(.*)$/);
    const path = match ? match[1] : slug;
    const tail = match ? match[2] : '';
    const page = path.replace(/^\/+|\/+$/g, '');
    return '/' + (language.prefix + '/' + page).replace(/^\/+|\/+$/g, '') + tail;
};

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
            return true;
        });

        const initializePage = () => {
            activePathname = location.pathname;
            const controller = app.View.getCurrentView()?.__ctrl__;
            if (controller) {
                for (const section of controller.sections.values()) {
                    if (section.name.startsWith('meta:') || section.name === 'html:lang') {
                        SectionManager.add(section);
                    }
                }
                SectionManager.mountViewSections(controller.viewId);
                document.documentElement.lang = String(SectionManager.resolve('html:lang', resolvePath()[0]));
            }

            syncBlogThemeStylesheet();
            persistentAudioDock.syncFromDom();
            portalLayoutEditor.mount();
            blockEditor.mount();
            initThemeStudio();
        };

        app.Router.afterEach(initializePage);
        initializePage();
    },
});
