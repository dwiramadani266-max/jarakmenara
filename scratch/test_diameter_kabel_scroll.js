const puppeteer = require('puppeteer-core');
const path = require('path');

(async () => {
    const browser = await puppeteer.launch({
        executablePath: 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 900 });

    await page.goto('http://127.0.0.1:8000/dev-preview-fiber-optic', { waitUntil: 'domcontentloaded' });
    await page.waitForSelector('#fiberOpticTable', { timeout: 10000 });
    await new Promise(r => setTimeout(r, 1000));

    // Scroll table container further right
    await page.evaluate(() => {
        const tableContainer = document.querySelector('#fiberOpticTable').closest('.table-responsive');
        if (tableContainer) {
            tableContainer.scrollLeft = 1600;
        }
    });

    await new Promise(r => setTimeout(r, 800));
    const artifactDir = 'C:\\Users\\Dani\\.gemini\\antigravity-ide\\brain\\d40e00f8-7fbf-4bf3-9770-b055ef013ed1';
    await page.screenshot({ path: path.join(artifactDir, 'fiber_optic_diameter_kabel.png'), fullPage: false });
    console.log('Diameter Kabel scrolled screenshot saved.');

    await browser.close();
})();
