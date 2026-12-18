const puppeteer = require('./node_modules/puppeteer-core');
const path = require('path');

const edgePath = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const artifactDir = 'C:\\Users\\Dani\\.gemini\\antigravity-ide\\brain\\0707fcd9-f6d1-40dc-a84e-c198ac32d870';

(async () => {
    const browser = await puppeteer.launch({
        executablePath: edgePath,
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox', '--window-size=1600,1000']
    });

    const page = await browser.newPage();
    await page.setViewport({ width: 1600, height: 900, deviceScaleFactor: 1.5 });

    console.log('Logging in via /dev-login...');
    await page.goto('http://127.0.0.1:8000/dev-login', { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 1000));

    // 1. Tiang FO - Top Section
    console.log('Navigating to Tiang FO page...');
    await page.goto('http://127.0.0.1:8000/admin/tiang-fo', { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 1000));
    await page.evaluate(() => window.scrollTo(0, 0));
    await new Promise(r => setTimeout(r, 300));
    await page.screenshot({ path: path.join(artifactDir, 'tiang_fo_top.png') });
    console.log('Saved tiang_fo_top.png');

    // 1b. Tiang FO - Bottom Section
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({ path: path.join(artifactDir, 'tiang_fo_bottom.png') });
    console.log('Saved tiang_fo_bottom.png');

    // 2. Fiber Optic - Top Section
    console.log('Navigating to Fiber Optic page...');
    await page.goto('http://127.0.0.1:8000/admin/fiber-optic', { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 1000));
    await page.evaluate(() => window.scrollTo(0, 0));
    await new Promise(r => setTimeout(r, 300));
    await page.screenshot({ path: path.join(artifactDir, 'fiber_optic_top.png') });
    console.log('Saved fiber_optic_top.png');

    // 2b. Fiber Optic - Bottom Section
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({ path: path.join(artifactDir, 'fiber_optic_bottom.png') });
    console.log('Saved fiber_optic_bottom.png');

    await browser.close();
})();
