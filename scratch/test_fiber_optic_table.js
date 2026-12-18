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

    console.log('Navigating to fiber-optic page...');
    await page.goto('http://127.0.0.1:8000/dev-preview-fiber-optic', { waitUntil: 'domcontentloaded' });

    // Wait for table
    await page.waitForSelector('#fiberOpticTable', { timeout: 10000 });
    await new Promise(r => setTimeout(r, 1000));

    // Screenshot initial table state
    const artifactDir = path.join(__dirname, '..');
    await page.screenshot({ path: path.join(artifactDir, 'fiber_optic_table_initial.png'), fullPage: false });
    console.log('Initial table state screenshot saved.');

    // Scroll table horizontally to view "Diameter Kabel"
    await page.evaluate(() => {
        const tableResponsive = document.querySelector('#fiberOpticTable').parentElement;
        tableResponsive.scrollLeft = 1400;
    });

    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({ path: path.join(artifactDir, 'fiber_optic_diameter_kabel.png'), fullPage: false });
    console.log('Diameter Kabel screenshot saved.');

    // Scroll back left
    await page.evaluate(() => {
        const tableResponsive = document.querySelector('#fiberOpticTable').parentElement;
        tableResponsive.scrollLeft = 0;
    });

    // Test clicking sort on "Badan Usaha" header
    console.log('Sorting by Badan Usaha...');
    await page.click('#fiberOpticTable th:nth-child(3)');
    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({ path: path.join(artifactDir, 'fiber_optic_sorted_badan_usaha.png'), fullPage: false });
    console.log('Badan Usaha sorted screenshot saved.');

    await browser.close();
})();
