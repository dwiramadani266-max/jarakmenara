const puppeteer = require('./node_modules/puppeteer-core');
const path = require('path');

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const artifactDir = 'C:\\Users\\Dani\\.gemini\\antigravity-ide\\brain\\bfa33507-633c-436f-b8f0-43d705f930e9';

(async () => {
    try {
        const browser = await puppeteer.launch({
            executablePath: chromePath,
            headless: true,
            defaultViewport: { width: 1400, height: 900 },
            args: ['--no-sandbox', '--disable-setuid-sandbox']
        });

        const page = await browser.newPage();
        
        console.log('Navigating to test-map page...');
        await page.goto('http://127.0.0.1:8000/test-map', { waitUntil: 'networkidle2' });

        console.log('Waiting for dropdown options to populate from AJAX...');
        await page.waitForFunction(() => {
            const select = document.querySelector('#providerSelect');
            return select && select.options.length > 1;
        }, { timeout: 15000 });

        console.log('Selecting PT INTI BANGUN SEJAHTERA provider...');
        await page.evaluate(() => {
            $('#providerSelect').val('PT INTI BANGUN SEJAHTERA').trigger('change');
        });

        // Wait 5 seconds for map flyToBounds and rendering markers
        await new Promise(r => setTimeout(r, 5000));

        const screenshotPath = path.join(artifactDir, 'tiang_fo_map_pt_inti_bangun_sejahtera.png');
        await page.screenshot({ path: screenshotPath, fullPage: false });
        console.log('Screenshot saved successfully to:', screenshotPath);

        await browser.close();
    } catch (e) {
        console.error('Error during capture:', e);
        process.exit(1);
    }
})();
