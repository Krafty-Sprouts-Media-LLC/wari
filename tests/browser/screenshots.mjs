// The pictures in screenshots/, for the README and Teme's directory: node tests/browser/screenshots.mjs, with the preview running.
// This repository is public, so no site's articles, people or pictures may be in them: every title, name and picture on
// the page is swapped for the made-up ones below before anything is photographed. Uses Teme's own Playwright, or the one
// in PLAYWRIGHT_ROOT.
import { mkdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = fileURLToPath(new URL('./', import.meta.url));
const root = process.env.PLAYWRIGHT_ROOT ?? resolve(join(here, '../../../../..'));
const { chromium } = createRequire(join(root, 'package.json'))('playwright');
const out = join(here, '../../screenshots');
const site = `http://127.0.0.1:${process.env.WARI_PORT ?? 8198}`;

const draw = (wall, floor, things) =>
    `data:image/svg+xml,${encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800" width="1200" height="800" preserveAspectRatio="xMidYMid slice"><rect width="1200" height="800" fill="${wall}"/><rect y="600" width="1200" height="200" fill="${floor}"/>${things}</svg>`)}`;
const pictures = [
    // An armchair, a lamp and a window
    draw('#d9dfcd', '#b98d63', '<rect x="150" y="110" width="300" height="330" fill="#f7f7f2"/><path d="M165 125h127v142H165zM308 125h127v142H308zM165 283h127v142H165zM308 283h127v142H308z" fill="#a9c6cf"/><path d="M560 400q0-60 60-60h240q60 0 60 60v220H560z" fill="#586b38"/><rect x="510" y="470" width="90" height="170" rx="40" fill="#6d8248"/><rect x="880" y="470" width="90" height="170" rx="40" fill="#6d8248"/><rect x="590" y="520" width="300" height="80" rx="24" fill="#7f9558"/><path d="M590 640v50M890 640v50" stroke="#5a3f28" stroke-width="18"/><path d="M1060 690V270" stroke="#3c3f36" stroke-width="12"/><path d="m985 270 40-130h70l40 130z" fill="#f0cf86"/><rect x="1005" y="684" width="110" height="14" rx="7" fill="#3c3f36"/>'),
    // Pots of plants on a shelf
    draw('#f1ece0', '#cdb491', '<rect x="100" y="470" width="1000" height="28" fill="#8a6442"/><path d="M220 470 200 340h160l-20 130z" fill="#c4704b"/><path d="M280 340q-90-60-80-180 80 50 80 180 0-130 80-190 20 130-80 190" fill="#5d7a3f"/><path d="m540 470-14-110h148l-14 110z" fill="#e9e4d6"/><path d="M600 360V130M600 300q-70-10-80-80 70 5 80 80m0-60q70-10 80-80-70 5-80 80m0-50q-50-10-60-70 55 10 60 70" stroke="#466234" stroke-width="10" fill="#7c9a58"/><path d="m860 470-20-130h180l-20 130z" fill="#6f8c92"/><circle cx="930" cy="270" r="92" fill="#486a3c"/><circle cx="880" cy="300" r="52" fill="#5d8150"/><circle cx="985" cy="296" r="56" fill="#5d8150"/>'),
    // A pan, a board and vegetables
    draw('#dfe6e4', '#a97a4f', '<rect x="620" y="520" width="440" height="70" rx="14" fill="#d3a771"/><circle cx="720" cy="470" r="56" fill="#c8432f"/><path d="M700 418q20-26 40 0z" fill="#4c7035"/><circle cx="830" cy="478" r="46" fill="#d8573c"/><path d="M890 510q70-120 150-120-10 90-110 124z" fill="#e58a2e"/><path d="M1036 392q20-46 54-40-8 40-54 40" fill="#4c7035"/><path d="M140 470h360q0 130-120 130H260q-120 0-120-130" fill="#33362f"/><rect x="490" y="470" width="110" height="24" rx="12" fill="#33362f"/><ellipse cx="320" cy="470" rx="180" ry="26" fill="#4b4f45"/><path d="M250 400q-30-50 0-90m70 90q-30-50 0-90m70 90q-30-50 0-90" stroke="#fff" stroke-width="12" fill="none" stroke-linecap="round" opacity=".7"/>'),
    // Paint and a brush
    draw('#eae4da', '#d8cfbf', '<path d="M0 0h700v360q-90 50-180 0t-180 0-180 0T0 360z" fill="#8fa8a2"/><path d="M700 480h280v210H700z" fill="#c9ccc4"/><ellipse cx="840" cy="480" rx="140" ry="34" fill="#8fa8a2"/><path d="M720 500v60q14 20 28 0v-50" fill="#8fa8a2"/><path d="M700 480q140-190 280 0" fill="none" stroke="#8b8f85" stroke-width="10"/><g transform="rotate(-28 400 560)"><rect x="250" y="530" width="210" height="60" rx="24" fill="#a56b3f"/><rect x="456" y="516" width="54" height="88" fill="#b9bcb2"/><path d="M510 516h110q30 44 0 88H510z" fill="#7c948f"/></g>'),
    // A bed under a window
    draw('#e9dfd8', '#b59a80', '<rect x="420" y="90" width="360" height="240" fill="#fff"/><path d="M436 106h156v208H436zM608 106h156v208H608z" fill="#bcd3da"/><rect x="230" y="360" width="740" height="210" rx="30" fill="#8a6442"/><rect x="230" y="500" width="740" height="180" fill="#f8f5ef"/><rect x="290" y="430" width="260" height="110" rx="34" fill="#fff"/><rect x="650" y="430" width="260" height="110" rx="34" fill="#fff"/><path d="M230 560h740v130H230z" fill="#a9b98c"/><path d="M1010 560h120v130h-120z" fill="#8a6442"/><path d="m1040 450 14-50h36l14 50z" fill="#f0cf86"/><path d="M1072 450v110" stroke="#3c3f36" stroke-width="8"/>'),
    // Tools on a bench
    draw('#ccd6d8', '#94683f', '<rect x="90" y="560" width="1020" height="56" fill="#b98350"/><g transform="rotate(-18 330 430)"><rect x="300" y="300" width="40" height="280" rx="14" fill="#a5532f"/><rect x="220" y="250" width="200" height="70" rx="10" fill="#4a4f52"/></g><path d="M520 560V360h40v200z" fill="#e0b23f"/><path d="M530 360h20V230h-20z" fill="#7f868a"/><path d="M700 545 1010 380l26 46-290 134z" fill="#8c9498"/><path d="M1000 360q90-40 100 40t-70 60q30-60-30-100" fill="#a5532f"/>'),
    // A table laid for tea
    draw('#f3e6da', '#c79b74', '<ellipse cx="600" cy="610" rx="480" ry="70" fill="#fff"/><path d="M330 420h260v90q0 90-90 90h-80q-90 0-90-90z" fill="#5c7f8a"/><path d="M590 440q80 0 80 60t-90 60" fill="none" stroke="#5c7f8a" stroke-width="22"/><ellipse cx="460" cy="420" rx="130" ry="22" fill="#7a4b2c"/><path d="M400 370q-24-40 0-76m60 76q-24-40 0-76m60 76q-24-40 0-76" stroke="#b9a08c" stroke-width="10" fill="none" stroke-linecap="round"/><ellipse cx="840" cy="590" rx="150" ry="28" fill="#dfe6e4"/><path d="M730 570q0-110 110-110t110 110z" fill="#d49a4e"/><path d="M790 490l20 60m30-80 6 80m50-66-16 66" stroke="#a86f2c" stroke-width="10" stroke-linecap="round"/>'),
    // A garden path to a door
    draw('#c8dde4', '#8da765', '<rect x="380" y="180" width="440" height="440" fill="#f4efe4"/><path d="M330 200 600 40l270 160z" fill="#a5532f"/><rect x="540" y="380" width="120" height="240" rx="6" fill="#586b38"/><circle cx="638" cy="505" r="8" fill="#f0cf86"/><path d="M430 270h90v90h-90zM680 270h90v90h-90z" fill="#8fb3bf"/><path d="M540 620h120l120 180H420z" fill="#d8cdb8"/><circle cx="250" cy="560" r="110" fill="#5d7a3f"/><circle cx="960" cy="570" r="100" fill="#6d8a4a"/><circle cx="220" cy="530" r="12" fill="#e58a9a"/><circle cx="290" cy="580" r="12" fill="#e58a9a"/><circle cx="940" cy="540" r="12" fill="#f7f0d0"/><circle cx="1000" cy="600" r="12" fill="#f7f0d0"/>'),
];
const titles = [
    'How to Arrange a Small Living Room Around One Good Chair', 'Seven Houseplants That Forgive a Missed Watering', 'One Pan, Five Suppers: A Week Without Much Washing Up', 'Choosing a Wall Colour You Will Still Like in Winter',
    'What to Put Under the Bed, and What to Keep Out', 'The Six Tools That Do Most Jobs at Home', 'A Simple Tea Table for Four', 'Planting Beside a Front Path', 'How to Clean a Wool Rug Without Ruining It', 'Bread for Beginners: The Loaf That Always Works',
    'Hanging Shelves on an Old Wall', 'What to Wear to a Garden Wedding', 'A Week of Packed Lunches', 'How to Sharpen a Kitchen Knife', 'Herbs That Grow on a Windowsill', 'Folding Fitted Sheets, Finally', 'How to Quiet a Squeaky Floor', 'Soup From What Is Left',
];
const sections = ['House & Home', 'Garden+Plants', 'Food+Drink', 'House & Home', 'House & Home', 'Machine+Tools', 'Food+Drink', 'Garden+Plants'];
const words = [
    'A room feels calm when one thing in it is clearly the best seat. Start there, and the rest of the furniture has something to answer to.',
    'Put the chair where the daylight falls in the late afternoon. Leave enough space to walk behind it, and turn it slightly towards the door so the room feels open when someone comes in.',
    'Stand back and look before you move anything else. If the lamp, the table and the window all lead your eye to the same place, you are nearly done.',
];

/** Runs in the page: every word and picture that came from a site is replaced. */
const dress = ({ pictures, titles, sections, words, topic }) => {
    const all = (query) => [...document.querySelectorAll(query)];
    let story = 0;
    const blocks = ['House & Home', 'Food+Drink', 'Most read', 'Garden+Plants', 'Machine+Tools'];
    all('[class*="teme-region-front-"] .block-head').forEach((head, n) => {
        const name = blocks[n % blocks.length];
        const title = head.querySelector('h2');
        title.textContent = title.dataset.name = name;
        const link = head.querySelector('a');
        if (link) link.textContent = `All ${name}`;
    });
    for (const time of all('main time')) time.textContent = 'December 24, 2026';
    for (const item of all('.feature, .pick, .card, .result, .row, .ranked li, .list li')) {
        const n = story++;
        const section = topic ?? sections[n % sections.length];
        for (const link of item.querySelectorAll('h2 a, h3 a, :scope > a')) link.textContent = titles[n % titles.length];
        const block = item.closest('.block:not(.latest)')?.querySelector('.block-head h2')?.dataset.name;
        for (const label of item.querySelectorAll('.kicker')) label.textContent = block ?? section;
        // In its own section a story doesn't name it again.
        if (topic) for (const label of item.querySelectorAll('.meta')) label.remove();
        for (const picture of item.querySelectorAll('img')) picture.replaceWith(Object.assign(new Image(), { src: pictures[n % pictures.length], alt: '' }));
        for (const name of item.querySelectorAll('.credit b')) name.textContent = 'The Home Desk';
        const heading = item.querySelector('.feature-words h2, .feature-words h3');
        for (const own of item.querySelectorAll('.deck, .snippet')) own.textContent = words[0];
        if (heading && !item.querySelector('.deck')) heading.insertAdjacentHTML('afterend', `<p class="deck">${words[0]}</p>`);
    }
    for (const brand of all('.brand')) { brand.textContent = 'Home & Garden'; brand.style.setProperty('--n', 13.8); }
    for (const line of all('.foot-end > p')) line.textContent = '© 2026 Home & Garden';
    for (const ad of all('.ad')) ad.remove();
    const article = document.querySelector('.story');
    if (article) {
        article.querySelector('.title').textContent = titles[0];
        all('.crumbs a').forEach((link, n) => { link.textContent = ['Home', 'House & Home'][n] ?? ''; });
        for (const old of article.querySelectorAll('.standfirst, .cover figcaption')) old.remove();
        article.querySelector('.title').insertAdjacentHTML('afterend', '<p class="standfirst">Pick the seat first. Everything else in the room gets easier.</p>');
        for (const name of article.querySelectorAll('.byline [rel="author"], .byline b')) name.textContent = 'The Home Desk';
        article.querySelector('.cover img').replaceWith(Object.assign(new Image(1200, 800), { src: pictures[0], alt: '' }));
        article.querySelector('.text').innerHTML = `<p>${words[0]}</p><p>${words[1]}</p><h2>Where the light falls</h2><p>${words[2]}</p><p>${words[1]}</p>`;
        for (const extra of article.querySelectorAll('.tags, .author, .comments')) extra.remove();
    }
    const head = document.querySelector('.page-head');
    const chosen = topic ?? (article ? 'House & Home' : null);
    if (chosen) {
        for (const link of all('.sections .here')) link.classList.remove('here');
        for (const under of all('.sections ul ul')) under.remove();
        for (const link of all('.sections a')) link.classList.toggle('here', link.textContent.trim() === chosen);
    }
    if (head && topic) {
        head.querySelector('.title').textContent = topic;
        head.querySelector('.about').textContent = 'Arranging, fixing, cleaning and decorating the place you live.';
        head.querySelector('.crumbs [aria-current]').textContent = topic;
        all('.topics small').forEach((count, n) => { count.textContent = [39, 34, 219, 20][n % 4]; });
    }
};

mkdirSync(out, { recursive: true });
let browser;
try {
    browser = await chromium.launch();
} catch {
    browser = await chromium.launch({ channel: 'chrome' });
}
const shots = [
    ['front', '/', 1440, 1000],
    ['article', '/cancer-remission/', 1440, 1000],
    ['section', '/category/health/?sample', 1440, 1000, 'House & Home'],
    ['phone', '/', 390, 844],
];
for (const [name, path, width, height, topic] of shots) {
    if (process.argv[2] && process.argv[2] !== name) continue;
    const page = await browser.newPage({ viewport: { width, height }, deviceScaleFactor: width < 500 ? 2 : 1, reducedMotion: 'reduce', locale: 'en-GB' });
    const answer = await page.goto(site + path, { waitUntil: 'load', timeout: 60000 });
    if (!(await answer.text()).includes('/themes/wari/')) throw new Error(`${path} wasn't drawn by Wari. Run it again.`);
    await page.evaluate(dress, { pictures, titles, sections, words, topic });
    await page.evaluate(() => document.fonts.ready);
    await page.waitForTimeout(400);
    await page.screenshot({ path: join(out, `${name}.png`) });
    console.log(`${name}.png`);
    await page.close();
}
await browser.close();
