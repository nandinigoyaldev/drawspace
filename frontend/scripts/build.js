const fs = require('node:fs');
const path = require('node:path');

const source = path.resolve(__dirname, '..');
const output = path.join(source, 'dist');
const configuredApi = (process.env.DRAW_SPACE_API_URL || '').trim();

if (process.env.VERCEL === '1' && !configuredApi) {
  throw new Error('Set DRAW_SPACE_API_URL in Vercel Project Environment Variables before deploying.');
}

const apiUrl = configuredApi || 'http://localhost:8080';
let parsedApiUrl;
try {
  parsedApiUrl = new URL(apiUrl);
} catch {
  throw new Error('DRAW_SPACE_API_URL must be a valid absolute URL.');
}

if (!['http:', 'https:'].includes(parsedApiUrl.protocol)) {
  throw new Error('DRAW_SPACE_API_URL must use HTTP or HTTPS.');
}
if (process.env.VERCEL === '1' && parsedApiUrl.protocol !== 'https:') {
  throw new Error('Production DRAW_SPACE_API_URL must use HTTPS.');
}
if (parsedApiUrl.pathname !== '/' || parsedApiUrl.search || parsedApiUrl.hash) {
  throw new Error('DRAW_SPACE_API_URL must be the API origin only, without a path, query, or fragment.');
}

fs.rmSync(output, { recursive: true, force: true });
fs.mkdirSync(output, { recursive: true });
const excluded = new Set(['dist', 'node_modules', '.vercel', 'scripts', 'package.json']);
for (const entry of fs.readdirSync(source, { withFileTypes: true })) {
  if (excluded.has(entry.name)) {
    continue;
  }
  fs.cpSync(path.join(source, entry.name), path.join(output, entry.name), {
    recursive: true,
  });
}

const runtimeConfig = `window.DRAW_SPACE_API_URL = ${JSON.stringify(parsedApiUrl.origin)};\n`;
fs.writeFileSync(path.join(output, 'assets/js/runtime-config.js'), runtimeConfig);
console.log(`Built Draw Space frontend with API origin ${parsedApiUrl.origin}`);
