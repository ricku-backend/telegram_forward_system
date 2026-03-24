<?php
session_start();

define('INSTALL_PASSWORD', 'laormedia2025');
define('PROJECT_ROOT', dirname(__DIR__));

define('LOGIN_URL', 'https://onebot.laordigital.com/login');

define('DOCROOT_NOTE', '/home/cpanelusername/public_html/onebot/telegram-forward-system/public/');

function canRunCommands(): bool
{
    if (!function_exists('shell_exec')) {
        return false;
    }

    $disabled = ini_get('disable_functions');
    if (!is_string($disabled) || trim($disabled) === '') {
        return true;
    }

    $disabledFns = array_map('trim', explode(',', $disabled));
    return !in_array('shell_exec', $disabledFns, true);
}

function jsonResponse(array $payload): void
{
    header('Content-Type: application/json');
    echo json_encode($payload);
    exit;
}

function isAuthenticated(): bool
{
    return (bool) ($_SESSION['installer_auth'] ?? false);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $password = $_POST['password'] ?? '';
        if (hash_equals(INSTALL_PASSWORD, $password)) {
            $_SESSION['installer_auth'] = true;
            jsonResponse(['success' => true]);
        }
        jsonResponse(['success' => false, 'message' => 'Wrong password']);
    }

    if (!isAuthenticated()) {
        jsonResponse(['success' => false, 'message' => 'Unauthorized']);
    }

    if ($action === 'check_env') {
        $root = PROJECT_ROOT;
        jsonResponse([
            'php_version' => ['pass' => version_compare(PHP_VERSION, '8.1.0', '>='), 'value' => PHP_VERSION],
            'pdo' => ['pass' => extension_loaded('pdo')],
            'pdo_mysql' => ['pass' => extension_loaded('pdo_mysql')],
            'openssl' => ['pass' => extension_loaded('openssl')],
            'mbstring' => ['pass' => extension_loaded('mbstring')],
            'tokenizer' => ['pass' => extension_loaded('tokenizer')],
            'xml' => ['pass' => extension_loaded('xml')],
            'ctype' => ['pass' => extension_loaded('ctype')],
            'bcmath' => ['pass' => extension_loaded('bcmath')],
            'fileinfo' => ['pass' => extension_loaded('fileinfo')],
            'storage_writable' => ['pass' => is_writable($root . '/storage')],
            'cache_writable' => ['pass' => is_writable($root . '/bootstrap/cache')],
            'vendor_exists' => ['pass' => is_dir($root . '/vendor')],
            'env_exists' => ['pass' => file_exists($root . '/.env')],
            'shell_exec' => ['pass' => canRunCommands()],
            'env_example' => ['pass' => file_exists($root . '/.env.example')],
        ]);
    }

    if ($action === 'save_env') {
        $envExample = PROJECT_ROOT . '/.env.example';
        $envFile = PROJECT_ROOT . '/.env';

        if (!file_exists($envExample)) {
            jsonResponse(['success' => false, 'message' => '.env.example not found']);
        }

        $content = file_get_contents($envExample);
        if ($content === false) {
            jsonResponse(['success' => false, 'message' => 'Failed to read .env.example']);
        }

        $fields = [
            'APP_NAME', 'APP_URL', 'APP_ENV', 'APP_DEBUG',
            'DB_CONNECTION', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD',
        ];

        foreach ($fields as $key) {
            $postKey = strtolower($key);
            if (!array_key_exists($postKey, $_POST)) {
                continue;
            }

            $value = (string) $_POST[$postKey];
            if ($key === 'DB_CONNECTION' && $value === '') {
                $value = 'mysql';
            }
            if (strpos($value, ' ') !== false && $value !== '') {
                $value = '"' . str_replace('"', '\\"', $value) . '"';
            }

            $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, $key . '=' . $value, $content);
            } else {
                $content .= PHP_EOL . $key . '=' . $value;
            }
        }

        // Force MySQL for installer-based deployments to avoid default sqlite fallback.
        if (preg_match('/^DB_CONNECTION=.*$/m', $content)) {
            $content = preg_replace('/^DB_CONNECTION=.*$/m', 'DB_CONNECTION=mysql', $content);
        } else {
            $content .= PHP_EOL . 'DB_CONNECTION=mysql';
        }

        if (file_put_contents($envFile, $content) === false) {
            jsonResponse(['success' => false, 'message' => 'Failed to write .env - check folder permissions']);
        }

        jsonResponse(['success' => true, 'message' => '.env file saved successfully!']);
    }

    if ($action === 'test_db') {
        $host = $_POST['db_host'] ?? 'localhost';
        $port = $_POST['db_port'] ?? '3306';
        $db = $_POST['db_database'] ?? '';
        $user = $_POST['db_username'] ?? '';
        $pass = $_POST['db_password'] ?? '';

        try {
            new PDO(
                "mysql:host={$host};port={$port};dbname={$db};charset=utf8",
                $user,
                $pass,
                [PDO::ATTR_TIMEOUT => 5]
            );
            jsonResponse(['success' => true, 'message' => 'Database connection successful']);
        } catch (Exception $e) {
            jsonResponse(['success' => false, 'message' => 'DB error: ' . $e->getMessage()]);
        }
    }

    if ($action === 'run_command') {
        if (!canRunCommands()) {
            jsonResponse([
                'success' => false,
                'output' => 'shell_exec is disabled on this server. Run commands manually via cPanel Terminal.',
            ]);
        }

        $allowed = [
            'key:generate' => 'php artisan key:generate --force',
            'migrate' => 'php artisan config:clear && php artisan cache:clear && php artisan migrate --force',
            'storage:link' => 'php artisan storage:link',
            'config:cache' => 'php artisan config:cache',
            'route:cache' => 'php artisan route:cache',
            'view:cache' => 'php artisan view:cache',
            'optimize' => 'php artisan optimize',
            'permissions' => 'chmod -R 775 storage bootstrap/cache',
        ];

        $cmd = $_POST['command'] ?? '';
        if (!array_key_exists($cmd, $allowed)) {
            jsonResponse(['success' => false, 'output' => 'Invalid command']);
        }

        chdir(PROJECT_ROOT);
        $output = shell_exec($allowed[$cmd] . ' 2>&1');
        $normalized = strtolower((string) $output);
        $success = strpos($normalized, 'error') === false && strpos($normalized, 'failed') === false;

        jsonResponse([
            'success' => $success,
            'output' => (string) ($output ?? 'No output'),
            'command' => $allowed[$cmd],
        ]);
    }

    if ($action === 'create_admin') {
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if ($password !== $confirm) {
            jsonResponse(['success' => false, 'output' => 'Passwords do not match']);
        }

        if (!canRunCommands()) {
            jsonResponse([
                'success' => false,
                'output' => 'shell_exec is disabled. Create admin manually via cPanel Terminal: php artisan admin:create',
            ]);
        }

        chdir(PROJECT_ROOT);

        $name = escapeshellarg((string) ($_POST['name'] ?? ''));
        $email = escapeshellarg((string) ($_POST['email'] ?? ''));
        $safePassword = escapeshellarg((string) $password);

        $cmd = "php artisan admin:create --name={$name} --email={$email} --password={$safePassword} 2>&1";
        $output = shell_exec($cmd);
        $out = (string) ($output ?? 'No output');
        $lower = strtolower($out);

        $success = strpos($lower, 'super admin created successfully') !== false
            || strpos($lower, 'created successfully') !== false;

        if (strpos($lower, 'already exists') !== false) {
            jsonResponse(['success' => false, 'exists' => true, 'output' => $out]);
        }

        jsonResponse(['success' => $success, 'output' => $out]);
    }

    if ($action === 'delete_installer') {
        $deleted = @unlink(__FILE__);
        if ($deleted) {
            jsonResponse(['success' => true]);
        }

        jsonResponse(['success' => false, 'message' => 'Could not delete install.php. Delete it manually in cPanel File Manager.']);
    }

    jsonResponse(['success' => false, 'message' => 'Unknown action']);
}

$authed = isAuthenticated();
?>
<!--
IMPORTANT cPanel subdomain document root must point to:
/home/cpanelusername/public_html/onebot/telegram-forward-system/public/
If document root points elsewhere, app will not load after setup.
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONEBOT Installer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0f1e;
            --bg-2: #101935;
            --text: #e6f0ff;
            --muted: #9bb0d0;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.1);
            --cyan: #22d3ee;
            --blue: #3b82f6;
            --green: #16a34a;
            --red: #dc2626;
            --amber: #f59e0b;
            --gray: #64748b;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Outfit', sans-serif;
            color: var(--text);
            background:
                radial-gradient(1200px 700px at 20% -10%, rgba(34, 211, 238, 0.18), transparent 60%),
                radial-gradient(900px 500px at 100% 0%, rgba(59, 130, 246, 0.25), transparent 55%),
                linear-gradient(180deg, var(--bg), var(--bg-2));
            min-height: 100vh;
            padding: 24px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(14px);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 12px 32px rgba(2, 6, 23, 0.35);
        }

        .banner-warning {
            border-left: 5px solid #fb923c;
            background: rgba(251, 146, 60, 0.14);
        }

        .banner-info {
            border-left: 5px solid var(--cyan);
            background: rgba(34, 211, 238, 0.12);
        }

        h1, h2, h3 {
            margin: 0 0 12px;
            letter-spacing: 0.2px;
        }

        .muted { color: var(--muted); }

        .grid {
            display: grid;
            gap: 12px;
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        @media (max-width: 880px) {
            .grid-2 { grid-template-columns: 1fr; }
        }

        .row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #d2e5ff;
        }

        input, select {
            width: 100%;
            border-radius: 12px;
            border: 1px solid rgba(148, 163, 184, 0.4);
            background: rgba(15, 23, 42, 0.7);
            color: #f1f5f9;
            padding: 12px 14px;
            outline: none;
            font-family: inherit;
        }

        input:focus, select:focus {
            border-color: var(--cyan);
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.2);
        }

        .btn {
            border: none;
            border-radius: 12px;
            padding: 10px 14px;
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.18s ease, opacity 0.18s ease;
            font-family: inherit;
        }

        .btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .btn:hover:not(:disabled) { transform: translateY(-1px); }

        .btn-blue { background: linear-gradient(135deg, #2563eb, #06b6d4); }
        .btn-green { background: linear-gradient(135deg, #16a34a, #22c55e); }
        .btn-red { background: linear-gradient(135deg, #dc2626, #f97316); }
        .btn-gray { background: linear-gradient(135deg, #475569, #64748b); }

        .badge {
            font-size: 12px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pending { background: rgba(100, 116, 139, 0.28); color: #cbd5e1; }
        .running { background: rgba(59, 130, 246, 0.3); color: #bfdbfe; }
        .success { background: rgba(22, 163, 74, 0.28); color: #bbf7d0; }
        .failed { background: rgba(220, 38, 38, 0.28); color: #fecaca; }
        .warn { background: rgba(245, 158, 11, 0.2); color: #fde68a; }

        .check-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: rgba(15, 23, 42, 0.35);
            margin-bottom: 8px;
        }

        .command-card {
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 12px;
            padding: 14px;
            background: rgba(15, 23, 42, 0.38);
            margin-bottom: 10px;
        }

        .command-header {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            white-space: pre-wrap;
            word-break: break-word;
            background: rgba(2, 6, 23, 0.75);
            border: 1px solid rgba(30, 41, 59, 0.85);
            border-radius: 10px;
            padding: 12px;
            color: #dbeafe;
            font-size: 13px;
            margin-top: 10px;
            display: none;
            max-height: 220px;
            overflow: auto;
        }

        .alert {
            border-radius: 12px;
            padding: 12px 14px;
            margin-top: 10px;
            border: 1px solid transparent;
        }

        .alert-success { background: rgba(22, 163, 74, 0.18); border-color: rgba(34, 197, 94, 0.35); }
        .alert-danger { background: rgba(220, 38, 38, 0.16); border-color: rgba(239, 68, 68, 0.35); }
        .alert-warn { background: rgba(245, 158, 11, 0.16); border-color: rgba(251, 191, 36, 0.35); }
        .alert-info { background: rgba(14, 116, 144, 0.18); border-color: rgba(34, 211, 238, 0.32); }

        .progress-wrap {
            width: 100%;
            height: 12px;
            border-radius: 999px;
            background: rgba(51, 65, 85, 0.6);
            overflow: hidden;
            margin-top: 10px;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #3b82f6, #22d3ee);
            transition: width 0.35s ease;
        }

        .hidden { display: none !important; }

        .center-screen {
            min-height: calc(100vh - 48px);
            display: grid;
            place-items: center;
        }

        .pw-card {
            width: 100%;
            max-width: 420px;
        }

        .right { margin-left: auto; }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
<?php if (!$authed): ?>
    <div class="center-screen">
        <div class="card pw-card">
            <h2>Installer Password</h2>
            <p class="muted">Enter setup password to continue.</p>
            <form id="loginForm" class="grid">
                <div>
                    <label for="installer_password">Password</label>
                    <input id="installer_password" name="password" type="password" required>
                </div>
                <button class="btn btn-blue" type="submit">Unlock Installer</button>
            </form>
            <div id="loginResult" class="alert alert-danger hidden"></div>
        </div>
    </div>
<?php else: ?>
    <div class="container">
        <div class="card banner-info">
            <strong>Setup Guide</strong><br>
            Make sure your cPanel subdomain document root points to:<br>
            <span class="mono" style="display:block;"><?php echo htmlspecialchars(DOCROOT_NOTE, ENT_QUOTES, 'UTF-8'); ?></span>
            If it points to the wrong folder, the app will not load after setup.
        </div>

        <div class="card banner-warning">
            <strong>⚠️ SECURITY WARNING — Delete install.php immediately after setup is complete</strong>
        </div>

        <div class="card">
            <div class="row">
                <h2 style="margin:0;">1) Environment Check</h2>
                <button id="recheckBtn" class="btn btn-gray right">🔄 Re-check</button>
            </div>
            <div id="envChecks"></div>
            <div id="envAlerts"></div>
        </div>

        <div class="card">
            <h2>2) .env Setup</h2>
            <form id="envForm" class="grid grid-2">
                <div>
                    <label>APP_NAME</label>
                    <input name="app_name" value="ONEBOT" required>
                </div>
                <div>
                    <label>APP_URL</label>
                    <input name="app_url" value="https://onebot.laordigital.com" required>
                </div>
                <div>
                    <label>APP_ENV</label>
                    <select name="app_env">
                        <option value="production" selected>production</option>
                        <option value="local">local</option>
                    </select>
                </div>
                <div>
                    <label>APP_DEBUG</label>
                    <select name="app_debug">
                        <option value="false" selected>false</option>
                        <option value="true">true</option>
                    </select>
                </div>

                <div>
                    <label>DB_HOST</label>
                    <input name="db_host" value="localhost" required>
                </div>
                <div>
                    <label>DB_PORT</label>
                    <input name="db_port" value="3306" required>
                </div>
                <div>
                    <label>DB_DATABASE</label>
                    <input name="db_database" required>
                </div>
                <div>
                    <label>DB_USERNAME</label>
                    <input name="db_username" required>
                </div>
                <div>
                    <label>DB_PASSWORD</label>
                    <div class="row" style="flex-wrap: nowrap;">
                        <input id="dbPassword" name="db_password" type="password" required>
                        <button class="btn btn-gray" type="button" id="toggleDbPass">Show</button>
                    </div>
                </div>
            </form>
            <div class="row" style="margin-top:12px;">
                <button id="testDbBtn" class="btn btn-blue">Test Connection</button>
                <button id="saveEnvBtn" class="btn btn-green">💾 Save .env</button>
            </div>
            <div id="envFormResult"></div>
        </div>

        <div class="card">
            <div class="row">
                <h2 style="margin:0;">3) Artisan Commands</h2>
                <button id="runAllBtn" class="btn btn-blue right">🚀 Run All Commands</button>
            </div>
            <div class="progress-wrap"><div class="progress-bar" id="progressBar"></div></div>
            <div id="runAllResult"></div>
            <div id="commandsList" style="margin-top:12px;"></div>
        </div>

        <div class="card">
            <h2>4) 👤 Create Super Admin Account</h2>
            <p class="muted">Create your administrator account to access the admin panel.</p>
            <form id="adminForm" class="grid grid-2">
                <div>
                    <label>Name</label>
                    <input name="name" required>
                </div>
                <div>
                    <label>Email</label>
                    <input name="email" type="email" required>
                </div>
                <div>
                    <label>Password</label>
                    <div class="row" style="flex-wrap: nowrap;">
                        <input id="adminPass" name="password" type="password" required>
                        <button class="btn btn-gray" type="button" id="toggleAdminPass">Show</button>
                    </div>
                </div>
                <div>
                    <label>Confirm Password</label>
                    <input name="password_confirm" type="password" required>
                </div>
            </form>
            <div class="row" style="margin-top:12px;">
                <button id="createAdminBtn" class="btn btn-green">👤 Create Super Admin</button>
            </div>
            <div id="adminResult"></div>
        </div>

        <div class="card">
            <h2>5) Finish & Cleanup</h2>
            <div class="alert alert-success">
                ✅ Installation Complete! Your app is ready.
            </div>
            <div class="alert alert-danger">
                🚨 IMPORTANT: You must delete install.php now. This file can be used to run commands on your server by anyone who finds it.
            </div>
            <button id="deleteInstallerBtn" class="btn btn-red">🗑️ Delete install.php</button>
            <div id="deleteResult"></div>
        </div>
    </div>
<?php endif; ?>

<script>
(function () {
    const authed = <?php echo $authed ? 'true' : 'false'; ?>;

    async function post(action, data = {}) {
        const fd = new FormData();
        fd.append('action', action);
        Object.entries(data).forEach(([k, v]) => fd.append(k, v));

        const res = await fetch('', {
            method: 'POST',
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        return res.json();
    }

    function alertHtml(type, text) {
        return '<div class="alert alert-' + type + '">' + text + '</div>';
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    if (!authed) {
        const loginForm = document.getElementById('loginForm');
        const loginResult = document.getElementById('loginResult');
        loginForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            loginResult.classList.add('hidden');
            const password = document.getElementById('installer_password').value;
            const r = await post('login', { password });
            if (r.success) {
                location.reload();
                return;
            }
            loginResult.textContent = r.message || 'Login failed';
            loginResult.classList.remove('hidden');
        });
        return;
    }

    const checksMap = {
        php_version: 'PHP 8.1+ Version',
        pdo: 'PDO Extension',
        pdo_mysql: 'PDO MySQL Extension',
        openssl: 'OpenSSL Extension',
        mbstring: 'Mbstring Extension',
        tokenizer: 'Tokenizer Extension',
        xml: 'XML Extension',
        ctype: 'Ctype Extension',
        bcmath: 'BCMath Extension',
        fileinfo: 'Fileinfo Extension',
        storage_writable: 'storage/ Writable',
        cache_writable: 'bootstrap/cache Writable',
        vendor_exists: 'vendor/ Exists',
        env_exists: '.env Exists',
        shell_exec: 'shell_exec Available',
        env_example: '.env.example Exists'
    };

    const commands = [
        { key: 'key:generate', icon: '1', name: 'key:generate', desc: 'Generate application encryption key', status: 'pending' },
        { key: 'migrate', icon: '2', name: 'migrate', desc: 'Run all database migrations', status: 'pending' },
        { key: 'storage:link', icon: '3', name: 'storage:link', desc: 'Create public storage symlink', status: 'pending' },
        { key: 'config:cache', icon: '4', name: 'config:cache', desc: 'Cache all configuration files for speed', status: 'pending' },
        { key: 'route:cache', icon: '5', name: 'route:cache', desc: 'Cache route definitions for speed', status: 'pending' },
        { key: 'view:cache', icon: '6', name: 'view:cache', desc: 'Compile and cache all Blade views', status: 'pending' },
        { key: 'optimize', icon: '7', name: 'optimize', desc: 'Run full application optimization', status: 'pending' },
        { key: 'permissions', icon: '8', name: 'permissions', desc: 'Set correct permissions on storage and cache folders', status: 'pending' }
    ];

    const envChecksEl = document.getElementById('envChecks');
    const envAlertsEl = document.getElementById('envAlerts');
    const recheckBtn = document.getElementById('recheckBtn');

    async function loadChecks() {
        envChecksEl.innerHTML = '';
        envAlertsEl.innerHTML = '';

        const data = await post('check_env');

        Object.keys(checksMap).forEach((key) => {
            const item = data[key] || { pass: false };
            const pass = !!item.pass;
            const value = item.value ? ' (' + escapeHtml(item.value) + ')' : '';
            const badgeClass = pass ? 'success' : 'failed';
            const badgeText = pass ? 'PASS' : 'FAIL';

            envChecksEl.innerHTML +=
                '<div class="check-item">' +
                    '<div>' + escapeHtml(checksMap[key]) + value + '</div>' +
                    '<span class="badge ' + badgeClass + '">' + badgeText + '</span>' +
                '</div>';
        });

        if (!data.vendor_exists?.pass) {
            envAlertsEl.innerHTML += alertHtml('danger', 'vendor/ folder not found! This should not happen - re-upload the zip which includes vendor/.');
        }

        if (!data.shell_exec?.pass) {
            envAlertsEl.innerHTML += alertHtml('warn', 'shell_exec is disabled on this server. Artisan commands below will not work. Use cPanel Terminal instead.');
        }

        if (!data.env_exists?.pass) {
            envAlertsEl.innerHTML += alertHtml('info', 'No .env yet - fill the form below and save it.');
        }
    }

    recheckBtn.addEventListener('click', loadChecks);

    const envForm = document.getElementById('envForm');
    const envFormResult = document.getElementById('envFormResult');
    document.getElementById('toggleDbPass').addEventListener('click', function () {
        const el = document.getElementById('dbPassword');
        const show = el.type === 'password';
        el.type = show ? 'text' : 'password';
        this.textContent = show ? 'Hide' : 'Show';
    });

    document.getElementById('testDbBtn').addEventListener('click', async function () {
        const formData = Object.fromEntries(new FormData(envForm).entries());
        const r = await post('test_db', formData);
        envFormResult.innerHTML = alertHtml(r.success ? 'success' : 'danger', escapeHtml(r.message || 'No response'));
    });

    document.getElementById('saveEnvBtn').addEventListener('click', async function () {
        const formData = Object.fromEntries(new FormData(envForm).entries());
        const r = await post('save_env', formData);
        if (r.success) {
            envFormResult.innerHTML = alertHtml('success', '✅ .env saved! Now run the artisan commands below.');
            await loadChecks();
            return;
        }
        envFormResult.innerHTML = alertHtml('danger', escapeHtml(r.message || 'Save failed'));
    });

    const commandsList = document.getElementById('commandsList');
    const runAllBtn = document.getElementById('runAllBtn');
    const progressBar = document.getElementById('progressBar');
    const runAllResult = document.getElementById('runAllResult');
    let commandRunning = false;

    function statusBadge(status) {
        const map = {
            pending: { cls: 'pending', label: 'Pending' },
            running: { cls: 'running', label: 'Running' },
            success: { cls: 'success', label: 'Success' },
            failed: { cls: 'failed', label: 'Failed' }
        };
        const x = map[status] || map.pending;
        return '<span class="badge ' + x.cls + '">' + x.label + '</span>';
    }

    function renderCommands() {
        commandsList.innerHTML = commands.map((c, idx) => {
            const outputId = 'out_' + idx;
            const ts = c.completedAt ? '<span class="muted">Done at: ' + c.completedAt + '</span>' : '';
            const outHtml = c.output
                ? '<div id="' + outputId + '" class="mono" style="display:block;">' + escapeHtml(c.output) + '</div>'
                : '<div id="' + outputId + '" class="mono"></div>';

            return '' +
                '<div class="command-card">' +
                    '<div class="command-header">' +
                        '<div><strong>' + c.icon + '. ' + escapeHtml(c.name) + '</strong><br><span class="muted">' + escapeHtml(c.desc) + '</span></div>' +
                        '<div class="row">' +
                            statusBadge(c.status) +
                            '<button class="btn btn-blue run-one" data-key="' + escapeHtml(c.key) + '" ' + (commandRunning ? 'disabled' : '') + '>Run</button>' +
                        '</div>' +
                    '</div>' +
                    ts + outHtml +
                '</div>';
        }).join('');

        document.querySelectorAll('.run-one').forEach((btn) => {
            btn.addEventListener('click', async function () {
                if (commandRunning) {
                    return;
                }
                const key = this.dataset.key;
                await runCommandByKey(key);
            });
        });
    }

    function setProgress(done, total) {
        const percent = total === 0 ? 0 : Math.round((done / total) * 100);
        progressBar.style.width = percent + '%';
    }

    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    async function runCommandByKey(key) {
        const idx = commands.findIndex(c => c.key === key);
        if (idx === -1) {
            return;
        }

        commands[idx].status = 'running';
        commands[idx].output = '';
        renderCommands();

        const r = await post('run_command', { command: key });
        commands[idx].status = r.success ? 'success' : 'failed';
        commands[idx].output = r.output || 'No output';
        commands[idx].completedAt = new Date().toLocaleTimeString();
        renderCommands();

        return r.success;
    }

    runAllBtn.addEventListener('click', async function () {
        if (commandRunning) {
            return;
        }

        commandRunning = true;
        runAllBtn.disabled = true;
        runAllResult.innerHTML = '';

        commands.forEach((c) => {
            c.status = 'pending';
            c.output = '';
            c.completedAt = '';
        });
        setProgress(0, commands.length);
        renderCommands();

        let successCount = 0;

        for (let i = 0; i < commands.length; i++) {
            const ok = await runCommandByKey(commands[i].key);
            if (ok) {
                successCount++;
            }
            setProgress(i + 1, commands.length);
            await sleep(500);
        }

        if (successCount === commands.length) {
            runAllResult.innerHTML = alertHtml('success', '🎉 All commands completed successfully!');
        } else {
            runAllResult.innerHTML = alertHtml('warn', 'Some commands failed. Check output in each card.');
        }

        commandRunning = false;
        runAllBtn.disabled = false;
        renderCommands();
    });

    const adminForm = document.getElementById('adminForm');
    const adminResult = document.getElementById('adminResult');
    const createAdminBtn = document.getElementById('createAdminBtn');

    document.getElementById('toggleAdminPass').addEventListener('click', function () {
        const el = document.getElementById('adminPass');
        const show = el.type === 'password';
        el.type = show ? 'text' : 'password';
        this.textContent = show ? 'Hide' : 'Show';
    });

    createAdminBtn.addEventListener('click', async function () {
        const formData = Object.fromEntries(new FormData(adminForm).entries());
        if (formData.password !== formData.password_confirm) {
            adminResult.innerHTML = alertHtml('danger', 'Passwords do not match.');
            return;
        }

        createAdminBtn.disabled = true;
        createAdminBtn.innerHTML = '<span class="spinner"></span> Creating...';

        const r = await post('create_admin', formData);

        if (r.success) {
            adminResult.innerHTML = '' +
                alertHtml('success', '✅ Super Admin created!') +
                '<div class="row" style="margin-top:10px;"><a class="btn btn-blue" href="<?php echo htmlspecialchars(LOGIN_URL, ENT_QUOTES, 'UTF-8'); ?>" style="text-decoration:none;display:inline-block;">→ Go to Login</a></div>';
        } else if (r.exists) {
            adminResult.innerHTML = alertHtml('warn', '⚠️ Account with this email already exists');
        } else {
            adminResult.innerHTML = alertHtml('danger', escapeHtml(r.output || 'Failed to create admin'));
        }

        createAdminBtn.disabled = false;
        createAdminBtn.textContent = '👤 Create Super Admin';
    });

    const deleteInstallerBtn = document.getElementById('deleteInstallerBtn');
    const deleteResult = document.getElementById('deleteResult');

    deleteInstallerBtn.addEventListener('click', async function () {
        if (!confirm('Are you sure you want to delete install.php now?')) {
            return;
        }

        const r = await post('delete_installer');
        if (r.success) {
            deleteResult.innerHTML = alertHtml('success', '✅ install.php has been deleted. Redirecting to login...');
            setTimeout(function () {
                window.location.href = '<?php echo htmlspecialchars(LOGIN_URL, ENT_QUOTES, 'UTF-8'); ?>';
            }, 3000);
            return;
        }

        deleteResult.innerHTML = alertHtml('danger', escapeHtml(r.message || 'Failed to delete installer file'));
    });

    renderCommands();
    loadChecks();
})();
</script>
</body>
</html>
