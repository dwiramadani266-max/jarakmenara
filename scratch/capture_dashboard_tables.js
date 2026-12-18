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
    await page.setViewport({ width: 1400, height: 1000, deviceScaleFactor: 2 });
    
    // Add temporary route inside script if needed or hit dashboard directly
    // Wait, let's temporarily add preview route back for 5 seconds inside script if needed or we added it to routes/web.php
    console.log('Navigating to dev preview dashboard...');
    await page.goto('http://127.0.0.1:8000/dev-preview-dashboard', { waitUntil: 'networkidle2' });
    
    await new Promise(r => setTimeout(r, 1000));

    // Target the table container cards
    const tableCards = await page.$$('.row.equal-height');
    // The second row.equal-height contains the tables
    const providerTablesRow = tableCards.length > 1 ? tableCards[1] : tableCards[0];
    
    if (providerTablesRow) {
        await providerTablesRow.scrollIntoView();
        await new Promise(r => setTimeout(r, 500));
        await providerTablesRow.screenshot({
            path: path.join(artifactDir, 'dashboard_tables_desktop.png')
        });
        console.log('Desktop tables screenshot saved.');
    }

    // Mobile View
    await page.setViewport({ width: 450, height: 900, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
    await new Promise(r => setTimeout(r, 500));
    const mobileRows = await page.$$('.row.equal-height');
    const mobileTablesRow = mobileRows.length > 1 ? mobileRows[1] : mobileRows[0];
    if (mobileTablesRow) {
        await mobileTablesRow.scrollIntoView();
        await new Promise(r => setTimeout(r, 500));
        await mobileTablesRow.screenshot({
            path: path.join(artifactDir, 'dashboard_tables_mobile.png')
        });
        console.log('Mobile tables screenshot saved.');
    }

    await browser.close();
})();
