const puppeteer = require('./node_modules/puppeteer-core');
const path = require('path');

const edgePath = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const artifactDir = 'C:\\Users\\Dani\\.gemini\\antigravity-ide\\brain\\d40e00f8-7fbf-4bf3-9770-b055ef013ed1';

(async () => {
    const browser = await puppeteer.launch({
        executablePath: edgePath,
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    await page.setViewport({ width: 1280, height: 900, deviceScaleFactor: 2 });
    
    console.log('Navigating to admin create page...');
    await page.goto('http://127.0.0.1:8000/dev-preview-admin-create', { waitUntil: 'networkidle2' });
    
    await new Promise(r => setTimeout(r, 500));

    // 1. Initial State Screenshot (Empty password)
    const cardSelector = '#rule-min';
    await page.waitForSelector(cardSelector);
    
    const cardContainer = await page.$('.bg-white.rounded-2xl');
    if (cardContainer) {
        await cardContainer.screenshot({
            path: path.join(artifactDir, 'admin_create_initial.png')
        });
        console.log('Initial state screenshot saved.');
    }

    // 2. Type partial password "Pass" (Upper & Lower met)
    const pwdInput = await page.$('#password');
    await pwdInput.type('Pass');
    await new Promise(r => setTimeout(r, 300));
    if (cardContainer) {
        await cardContainer.screenshot({
            path: path.join(artifactDir, 'admin_create_partial.png')
        });
        console.log('Partial password state screenshot saved.');
    }

    // 3. Type complete valid password "word123!" -> "Password123!" (All 5 met)
    await pwdInput.type('word123!');
    await new Promise(r => setTimeout(r, 300));
    if (cardContainer) {
        await cardContainer.screenshot({
            path: path.join(artifactDir, 'admin_create_all_met.png')
        });
        console.log('All rules met state screenshot saved.');
    }

    // 4. Backspace back to empty
    for (let i = 0; i < 12; i++) {
        await page.keyboard.press('Backspace');
    }
    await new Promise(r => setTimeout(r, 300));
    if (cardContainer) {
        await cardContainer.screenshot({
            path: path.join(artifactDir, 'admin_create_reverted.png')
        });
        console.log('Reverted state screenshot saved.');
    }

    await browser.close();
})();
