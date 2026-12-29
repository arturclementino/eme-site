/**
 * Deploy Script para o tema ativo fixo: eme-child-theme-old-6abacacb3cc53
 * Atualiza os arquivos diretamente no diretório do tema no Hostinger sem trocar de tema.
 */
const fs = require('fs');
const path = require('path');
const { spawnSync } = require('child_process');

const THEME_DIR_NAME = 'eme-child-theme-old-6abacacb3cc53';
const DOMAIN = 'escolaeme.com';

function getEnvConfig() {
    // .env é opcional: se TUS_* já estiverem no ambiente, não é necessário.
    const envPath = path.join(__dirname, '..', '.env');
    const config = {};
    if (!fs.existsSync(envPath)) return config;
    const envContent = fs.readFileSync(envPath, 'utf8');
    for (const line of envContent.split(/\r?\n/)) {
        const match = line.match(/^\s*([\w.-]+)\s*=\s*(.*)?\s*$/);
        if (match) {
            config[match[1]] = (match[2] || '').trim().replace(/^["']|["']$/g, '');
        }
    }
    return config;
}

// LISTA PERMITIDA: só estes arquivos/pastas do tema vão para o servidor.
// Qualquer outra coisa (scripts .ps1/.bat, .env, docs, .stubs, .claude...) NUNCA é enviada.
const ALLOWED_ROOT_FILE = /^(style\.css|screenshot\.(png|jpg)|[\w-]+\.php)$/;
const ALLOWED_DIRS = ['assets', 'shortcodes'];
const ALLOWED_EXT = new Set(['.php', '.css', '.js', '.png', '.jpg', '.jpeg', '.webp', '.svg', '.gif', '.ico', '.woff', '.woff2']);

function collectThemeFiles(baseDir) {
    const results = [];
    for (const entry of fs.readdirSync(baseDir, { withFileTypes: true })) {
        if (entry.isFile() && ALLOWED_ROOT_FILE.test(entry.name)) {
            results.push({ fullPath: path.join(baseDir, entry.name), relPath: entry.name });
        }
    }
    function walk(dir) {
        for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
            if (entry.name.startsWith('.')) continue;
            const fullPath = path.join(dir, entry.name);
            if (entry.isDirectory()) {
                walk(fullPath);
            } else if (entry.isFile() && ALLOWED_EXT.has(path.extname(entry.name).toLowerCase())) {
                results.push({ fullPath, relPath: path.relative(baseDir, fullPath).replace(/\\/g, '/') });
            }
        }
    }
    for (const d of ALLOWED_DIRS) {
        const full = path.join(baseDir, d);
        if (fs.existsSync(full)) walk(full);
    }
    return results;
}

// Um erro de sintaxe em PHP derruba o site inteiro: confere todos os .php antes de enviar.
// Sem PHP instalado na máquina, avisa e segue.
function lintPhp(files) {
    if (spawnSync('php', ['-v']).error) {
        console.warn('[Deploy] PHP não encontrado: verificação de sintaxe ignorada.');
        return;
    }
    const errors = [];
    for (const f of files.filter(f => f.relPath.endsWith('.php'))) {
        const res = spawnSync('php', ['-l', f.fullPath], { encoding: 'utf8' });
        if (res.status !== 0) errors.push(`${f.relPath}: ${(res.stdout + res.stderr).trim()}`);
    }
    if (errors.length) {
        throw new Error('Erro de sintaxe em PHP, nada foi enviado:\n' + errors.join('\n'));
    }
    console.log('[Deploy] Sintaxe PHP conferida.');
}

async function uploadFileTus(uploadBaseUrl, authKey, restAuthKey, remoteSubPath, localFilePath) {
    const fileBuffer = fs.readFileSync(localFilePath);
    const size = fileBuffer.length;
    const destUrl = `${uploadBaseUrl}/${remoteSubPath}?override=true`;

    // 1. POST create upload
    const postRes = await fetch(destUrl, {
        method: 'POST',
        headers: {
            'X-Auth': authKey,
            'X-Auth-Rest': restAuthKey,
            'Tus-Resumable': '1.0.0',
            'Upload-Length': size.toString(),
            'Upload-Offset': '0'
        }
    });

    if (postRes.status !== 201 && postRes.status !== 200) {
        throw new Error(`POST ${destUrl} failed with status ${postRes.status}: ${await postRes.text()}`);
    }

    // 2. PATCH upload content
    const patchRes = await fetch(destUrl, {
        method: 'PATCH',
        headers: {
            'X-Auth': authKey,
            'X-Auth-Rest': restAuthKey,
            'Tus-Resumable': '1.0.0',
            'Content-Type': 'application/offset+octet-stream',
            'Upload-Offset': '0'
        },
        body: fileBuffer
    });

    if (patchRes.status !== 204 && patchRes.status !== 200) {
        throw new Error(`PATCH ${destUrl} failed with status ${patchRes.status}: ${await patchRes.text()}`);
    }
}

async function main() {
    const dryRun = process.argv.includes('--dry-run');
    const baseDir = path.join(__dirname, '..');
    const files = collectThemeFiles(baseDir);

    console.log(`[Deploy] Tema fixo: ${THEME_DIR_NAME}${dryRun ? ' (DRY RUN — nada será enviado)' : ''}`);
    console.log(`[Deploy] ${files.length} arquivos do tema:`);
    lintPhp(files);
    if (dryRun) {
        for (const f of files) console.log(`  - ${f.relPath}`);
        return;
    }

    let url = process.env.TUS_URL;
    let auth_key = process.env.TUS_AUTH_KEY;
    let rest_auth_key = process.env.TUS_REST_AUTH_KEY;

    if (!url || !auth_key || !rest_auth_key) {
        const env = getEnvConfig();
        const apiKey = process.env.HOSTINGER_API_KEY || env.HOSTINGER_API_KEY;
        const ftpUser = process.env.HOSTINGER_FTP_USER || env.HOSTINGER_FTP_USER;
        if (!apiKey || !ftpUser) {
            throw new Error('Defina TUS_URL/TUS_AUTH_KEY/TUS_REST_AUTH_KEY ou HOSTINGER_API_KEY/HOSTINGER_FTP_USER (no ambiente ou no .env).');
        }
        const username = ftpUser.split('.')[0]; // ex.: u123456789
        console.log('[Deploy] Gerando credenciais TUS via Hostinger API...');
        const urlGenRes = await fetch(`https://api.hostinger.com/api/hosting/v1/accounts/${username}/websites/${DOMAIN}/files/upload-url`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${apiKey}`,
                'Content-Type': 'application/json'
            }
        });
        if (!urlGenRes.ok) {
            throw new Error(`Falha ao obter URL de upload: ${urlGenRes.status} ${await urlGenRes.text()}`);
        }
        const creds = await urlGenRes.json();
        url = creds.url;
        auth_key = creds.auth_key;
        rest_auth_key = creds.rest_auth_key;
    }
    console.log('[Deploy] Credenciais TUS configuradas.');

    for (const f of files) {
        const destPath = `wp-content/themes/${THEME_DIR_NAME}/${f.relPath}`;
        process.stdout.write(`  -> Upload: ${f.relPath}... `);
        await uploadFileTus(url, auth_key, rest_auth_key, destPath, f.fullPath);
        console.log('OK');
    }

    console.log('\n[Deploy] Arquivos sincronizados no tema ativo fixo. Agora limpe o LiteSpeed Cache e valide ao vivo.');
}

main().catch(err => {
    console.error('[Deploy ERROR]:', err);
    process.exit(1);
});
