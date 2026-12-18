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

    // 1. Desktop Screenshot
    const pageDesktop = await browser.newPage();
    await pageDesktop.setViewport({ width: 1280, height: 900, deviceScaleFactor: 2 });
    await pageDesktop.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle2' });
    
    // Scroll to footer element
    const footerElement = await pageDesktop.$('footer');
    if (footerElement) {
        await footerElement.scrollIntoView();
        // Wait briefly for images/fonts if any
        await new Promise(r => setTimeout(r, 500));
        await footerElement.screenshot({
            path: path.join(artifactDir, 'footer_desktop.png')
        });
        console.log('Desktop footer screenshot saved.');
    }

    // 2. Mobile Screenshot (375px width)
    const pageMobile = await browser.newPage();
    await pageMobile.setViewport({ width: 375, height: 812, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
    await pageMobile.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle2' });
    
    const footerMobile = await pageMobile.$('footer');
    if (footerMobile) {
        await footerMobile.scrollIntoView();
        await new Promise(r => setTimeout(r, 500));
        await footerMobile.screenshot({
            path: path.join(artifactDir, 'footer_mobile.png')
        });
        console.log('Mobile footer screenshot saved.');
    }

    await browser.close();
})();
