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
    await page.waitForSelector('#fiberOpticTable', { timeout: 10000 });
    await new Promise(r => setTimeout(r, 1000));

    const artifactDir = 'C:\\Users\\Dani\\.gemini\\antigravity-ide\\brain\\d40e00f8-7fbf-4bf3-9770-b055ef013ed1';

    // 1. Initial screenshot
    await page.screenshot({ path: path.join(artifactDir, 'checkbox_fixed_initial.png'), fullPage: false });
    console.log('Checkbox initial screenshot saved.');

    // 2. Click selectAllCheckboxes
    console.log('Clicking select all checkbox...');
    await page.click('#selectAllCheckboxes');
    await new Promise(r => setTimeout(r, 500));

    // Check count of checked boxes
    const checkedCount = await page.evaluate(() => {
        return document.querySelectorAll('.fo-checkbox:checked').length;
    });
    console.log(`Checked boxes count: ${checkedCount}`);

    await page.screenshot({ path: path.join(artifactDir, 'checkbox_fixed_all_selected.png'), fullPage: false });
    console.log('Checkbox all selected screenshot saved.');

    // 3. Test sort on "Badan Usaha" column (th 3)
    console.log('Testing column sort on Badan Usaha...');
    await page.click('#fiberOpticTable th:nth-child(3)');
    await new Promise(r => setTimeout(r, 500));

    await page.screenshot({ path: path.join(artifactDir, 'checkbox_fixed_sorted.png'), fullPage: false });
    console.log('Sorted table screenshot saved.');

    await browser.close();
})();
