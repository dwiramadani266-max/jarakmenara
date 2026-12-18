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

    const pagesToCheck = [
        { name: 'Dashboard', url: 'http://127.0.0.1:8000/dev-preview-admin-dashboard', file: 'no_footer_dashboard.png' },
        { name: 'Kelola Lokasi', url: 'http://127.0.0.1:8000/dev-preview-admin-locations', file: 'no_footer_locations.png' },
        { name: 'Data Provider', url: 'http://127.0.0.1:8000/dev-preview-admin-fiber-optic', file: 'no_footer_fiber_optic.png' },
        { name: 'Data Tiang FO', url: 'http://127.0.0.1:8000/dev-preview-admin-tiang-fo', file: 'no_footer_tiang_fo.png' },
        { name: 'Map Fiber Optik', url: 'http://127.0.0.1:8000/dev-preview-admin-tiang-fo-map', file: 'no_footer_tiang_fo_map.png' },
        { name: 'Manajemen Akun', url: 'http://127.0.0.1:8000/dev-preview-admin-users', file: 'no_footer_users.png' },
    ];

    const artifactDir = 'C:\\Users\\Dani\\.gemini\\antigravity-ide\\brain\\d40e00f8-7fbf-4bf3-9770-b055ef013ed1';

    for (const p of pagesToCheck) {
        console.log(`Checking ${p.name}...`);
        await page.goto(p.url, { waitUntil: 'domcontentloaded' });
        await new Promise(r => setTimeout(r, 1000));

        // Check if footer exists
        const footerCount = await page.evaluate(() => document.querySelectorAll('footer.main-footer, footer').length);
        console.log(`  Footer count on ${p.name}: ${footerCount}`);

        // Scroll to bottom
        await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
        await new Promise(r => setTimeout(r, 500));

        await page.screenshot({ path: path.join(artifactDir, p.file), fullPage: false });
        console.log(`  Screenshot saved: ${p.file}`);
    }

    await browser.close();
})();
