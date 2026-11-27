declare global {
    function trans(key: string, replace?: Record<string, any>, locale?: string): string;
    function site_url(path?: string): string;
    function site_locale(): string;
    const App: any;
}

export {};

