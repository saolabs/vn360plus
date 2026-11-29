import { beforeEach, describe, expect, it } from 'vitest';
import { portalLayoutEditor } from '../../resources/saola/web/app/services/PortalLayoutEditor';

const mod = (key: string) => `<div><section class="y360-portal-module" data-module-key="${key}">
    <button data-mod-action="up"></button><button data-mod-action="down"></button><button data-mod-action="switch-col"></button>
</section></div>`;
const order = (zone: string) =>
    [...document.querySelectorAll<HTMLElement>(`[data-portal-zone="${zone}"] .y360-portal-module`)].map((m) => m.dataset.moduleKey);
const el = (key: string) => document.querySelector<HTMLElement>(`[data-module-key="${key}"]`)!;
const click = (key: string, action: string) => el(key).querySelector<HTMLButtonElement>(`[data-mod-action="${action}"]`)!.click();
const drag = (target: Element, type: string, y = 0) => {
    const ev = new Event(type, { bubbles: true, cancelable: true });
    Object.assign(ev, { clientY: y, dataTransfer: { setData() {} } });
    target.dispatchEvent(ev);
};

describe('PortalLayoutEditor', () => {
    let blogId = 0;

    beforeEach(() => {
        blogId += 1;
        document.body.innerHTML = `<div id="blog-canvas" data-blog-id="${blogId}">
            <div id="y360-layout-toolbar"><input type="radio" name="y360-preset" value="2col_wide_narrow"></div><button id="y360-portal-edit-toggle"></button>
            <div data-portal-zone="col_left">${mod('a')}${mod('b')}</div>
            <div data-portal-zone="col_main">${mod('c')}</div>
        </div>`;
        portalLayoutEditor.mount();
        if (!document.getElementById('blog-canvas')!.classList.contains('y360-edit-mode')) {
            document.getElementById('y360-portal-edit-toggle')!.click();
        }
    });

    it('moves modules up, down and across columns although each sits in a wrapper', () => {
        click('a', 'down');
        expect(order('col_left')).toEqual(['b', 'a']);
        click('a', 'up');
        expect(order('col_left')).toEqual(['a', 'b']);
        click('a', 'switch-col');
        expect(order('col_main')).toEqual(['c', 'a']);
    });

    it('applies the layout picked in the dialog', () => {
        document.querySelector<HTMLInputElement>('input[name="y360-preset"]')!.click();
        expect(document.getElementById('blog-canvas')!.dataset.layoutPreset).toBe('2col_wide_narrow');
    });

    it('drops a module in front of another one in a different column', () => {
        const zone = document.querySelector('[data-portal-zone="col_left"]')!;
        el('b').getBoundingClientRect = () => ({ top: 100, height: 40 }) as DOMRect;
        drag(el('c'), 'dragstart');
        drag(zone, 'dragover', 105);
        drag(zone, 'drop', 105);
        expect(order('col_left')).toEqual(['a', 'c', 'b']);
    });
});
