// Sinh bộ icon của vn360plus: `node scripts/brand.mjs`. Sửa hình ở đây, đừng sửa tay file sinh ra.
import { writeFileSync } from 'node:fs';
import { chromium } from 'playwright';

const root = new URL('../public/', import.meta.url);
const brand = new URL('static/saola/brand/', root);
const save = (name, data, base = brand) => writeFileSync(new URL(name, base), data);

const defs = '<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#b676c9"/><stop offset="1" stop-color="#7b3a8c"/></linearGradient></defs>';
// Vòng 360 hở góc trên phải, dấu cộng vàng nằm vào chỗ hở. Khung 64x64.
const symbol = '<g fill="none" stroke-width="8" stroke-linecap="round"><path d="M46.9 32.5A17 17 0 1 1 30 17" stroke="#fff"/><path d="M47 8v18M38 17h18" stroke="#ffc845" stroke-width="6.5"/></g>';
const mark = (radius, scale = 1) => `<rect width="64" height="64" rx="${radius}" fill="url(#g)"/><g transform="translate(32 32) scale(${scale}) translate(-32 -32)">${symbol}</g>`;
const svg = (w, h, body) => `<svg xmlns="http://www.w3.org/2000/svg" width="${w}" height="${h}" viewBox="0 0 ${w} ${h}" role="img" aria-label="VN 360plus">${defs}${body}</svg>\n`;

save('favicon.svg', svg(64, 64, mark(14)), root);

const browser = await chromium.launch({ channel: 'chrome' });
const png = async (source, w, h = w) => {
    // Trang mới cho mỗi ảnh: đổi cỡ một trang dùng lại làm Chrome chụp lẫn ô vẽ cũ.
    const page = await browser.newPage({ viewport: { width: w, height: h } });
    await page.setContent(`<style>body{margin:0}svg{display:block;width:${w}px;height:${h}px}</style>${source}`);
    const image = await page.screenshot({ omitBackground: true });
    await page.close();
    return image;
};
const icon = svg(64, 64, mark(14));
save('icon-192.png', await png(icon, 192));
save('icon-512.png', await png(icon, 512));
save('icon-maskable-512.png', await png(svg(64, 64, mark(0, .82)), 512));
save('apple-touch-icon.png', await png(svg(64, 64, mark(0, .9)), 180), root);

// favicon.ico = các PNG gói trong khung ICO.
const sizes = [16, 32, 48];
const images = [];
for (const s of sizes) images.push(await png(icon, s));
await browser.close();
const header = Buffer.alloc(6 + 16 * sizes.length);
header.writeUInt16LE(1, 2);
header.writeUInt16LE(sizes.length, 4);
let offset = header.length;
sizes.forEach((s, i) => {
    const at = 6 + 16 * i;
    header.writeUInt8(s, at);
    header.writeUInt8(s, at + 1);
    header.writeUInt16LE(1, at + 4);
    header.writeUInt16LE(32, at + 6);
    header.writeUInt32LE(images[i].length, at + 8);
    header.writeUInt32LE(offset, at + 12);
    offset += images[i].length;
});
save('favicon.ico', Buffer.concat([header, ...images]), root);
console.log('OK');
