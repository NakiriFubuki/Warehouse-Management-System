import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';

const outDir = path.resolve('docs/screenshots');
fs.mkdirSync(outDir, { recursive: true });

const chromePath = process.env.CHROME_PATH;
const base = 'http://localhost/warehouse/warehouse/public';

const pages = [
  { file: '01-login.png', url: `${base}/login.php`, afterLogin: false },
  { file: '02-items.png', url: `${base}/index.php?page=items`, afterLogin: true },
  { file: '03-item-details.png', url: `${base}/index.php?page=view&id=1`, afterLogin: true },
  { file: '04-stock-movement.png', url: `${base}/index.php?page=movements&action=add&item_id=1`, afterLogin: true },
  { file: '05-reports.png', url: `${base}/index.php?page=reports`, afterLogin: true },
  { file: '06-dashboard.png', url: `${base}/index.php?page=dashboard`, afterLogin: true },
  { file: '07-manual.png', url: `${base}/index.php?page=manual`, afterLogin: true },
];

const browser = await puppeteer.launch({
  executablePath: chromePath,
  headless: 'new',
  defaultViewport: { width: 1440, height: 900, deviceScaleFactor: 1 },
  args: ['--hide-scrollbars', '--disable-gpu'],
});

const page = await browser.newPage();
await page.goto(`${base}/login.php`, { waitUntil: 'networkidle0', timeout: 30000 });
await page.screenshot({ path: path.join(outDir, '01-login.png'), fullPage: true });

await page.click('button[type="submit"]');
await page.waitForFunction(() => !location.href.includes('login.php'), { timeout: 15000 });
await page.waitForSelector('.content, table, h2', { timeout: 15000 });

for (const shot of pages.filter((p) => p.afterLogin)) {
  await page.goto(shot.url, { waitUntil: 'networkidle0', timeout: 30000 });
  await page.waitForSelector('h1, h2, .content', { timeout: 15000 });
  await new Promise((r) => setTimeout(r, 400));
  await page.screenshot({ path: path.join(outDir, shot.file), fullPage: true });
}

await browser.close();
console.log('Saved screenshots to', outDir);
