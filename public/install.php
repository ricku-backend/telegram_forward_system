<?php
/**
 * Laravel Application Installer - Production Ready
 * OneBot Telegram Forward System
 * With Debug, Auto-Permissions, Real-time Progress
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('max_execution_time', 300);
set_time_limit(300);

define('BASE_PATH', realpath(__DIR__ . '/..'));
define('LOCK_FILE', BASE_PATH . '/storage/installed');

// Check if already installed
if (file_exists(LOCK_FILE)) {
    header('Location: /login');
    exit('Application already installed. Delete storage/installed to reinstall.');
}

// Installation handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'install') {
        handleInstallation();
    }
    exit;
}

// Auto-detect domain
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$domain = $_SERVER['HTTP_HOST'];
$autoAppUrl = $protocol . $domain;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OneBot Installation</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 700px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 32px;
            text-align: center;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            text-align: center;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        .help-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover:not(:disabled) {
            transform: translateY(-2px);
        }
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .readonly {
            background: #f5f5f5;
            color: #666;
        }
        .step { display: none; }
        .step.active { display: block; }
        
        /* Progress Log */
        #progress-log {
            display: none;
            margin-top: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            max-height: 400px;
            overflow-y: auto;
        }
        .log-item {
            padding: 8px 12px;
            margin-bottom: 8px;
            border-radius: 4px;
            font-size: 13px;
            font-family: 'Courier New', monospace;
        }
        .log-info { background: #e3f2fd; color: #1976d2; }
        .log-success { background: #e8f5e9; color: #388e3c; }
        .log-error { background: #ffebee; color: #c62828; }
        .log-warning { background: #fff3e0; color: #f57c00; }
        
        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            vertical-align: middle;
            margin-right: 8px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .nav-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn-secondary {
            background: #6c757d !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🤖 OneBot Installation</h1>
        <p class="subtitle">Complete setup wizard with real-time progress tracking</p>

        <form id="install-form">
            <!-- Step 1: Database -->
            <div class="step active" data-step="1">
                <h3 style="margin-bottom: 20px;">Step 1: Database Configuration</h3>
                
                <div class="form-group">
                    <label>Database Host</label>
                    <input type="text" name="db_host" value="localhost" required>
                    <div class="help-text">Usually "localhost" for cPanel</div>
                </div>

                <div class="form-group">
                    <label>Database Name</label>
                    <input type="text" name="db_name" required placeholder="e.g., username_onebot">
                    <div class="help-text">⚠️ Must create this in cPanel first</div>
                </div>

                <div class="form-group">
                    <label>Database Username</label>
                    <input type="text" name="db_user" required>
                </div>

                <div class="form-group">
                    <label>Database Password</label>
                    <input type="password" name="db_password">
                    <div class="help-text">Leave empty if no password</div>
                </div>

                <div class="form-group">
                    <label>Database Port</label>
                    <input type="text" name="db_port" value="3306">
                </div>
            </div>

            <!-- Step 2: Application -->
            <div class="step" data-step="2">
                <h3 style="margin-bottom: 20px;">Step 2: Application Settings</h3>
                
                <div class="form-group">
                    <label>Application Name</label>
                    <input type="text" name="app_name" value="OneBot Forward System" required>
                </div>

                <div class="form-group">
                    <label>Application URL</label>
                    <input type="text" name="app_url" value="<?php echo $autoAppUrl; ?>" required class="readonly" readonly>
                    <div class="help-text">✓ Auto-detected from your domain</div>
                </div>

                <div class="form-group">
                    <label>Timezone</label>
                    <select name="timezone" required>
                        <option value="Asia/Phnom_Penh" selected>Asia/Phnom_Penh (Cambodia)</option>
                        <option value="Asia/Bangkok">Asia/Bangkok (Thailand)</option>
                        <option value="Asia/Singapore">Asia/Singapore</option>
                        <option value="Asia/Jakarta">Asia/Jakarta</option>
                        <option value="Asia/Manila">Asia/Manila</option>
                        <option value="UTC">UTC</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Environment</label>
                    <select name="app_env" required>
                        <option value="production" selected>Production</option>
                        <option value="staging">Staging</option>
                    </select>
                </div>
            </div>

            <!-- Step 3: Admin Account -->
            <div class="step" data-step="3">
                <h3 style="margin-bottom: 20px;">Step 3: Super Admin Account</h3>
                
                <div class="form-group">
                    <label>Admin Name</label>
                    <input type="text" name="admin_name" value="Super Admin" required>
                </div>

                <div class="form-group">
                    <label>Admin Email</label>
                    <input type="email" name="admin_email" value="admin@laormedia.com" required>
                    <div class="help-text">Use this to login</div>
                </div>

                <div class="form-group">
                    <label>Admin Password</label>
                    <input type="password" name="admin_password" required minlength="8">
                    <div class="help-text">Minimum 8 characters</div>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="admin_password_confirmation" required minlength="8">
                </div>

                <div class="form-group">
                    <label>Company Name</label>
                    <input type="text" name="company_name" value="Laor Media" required>
                </div>
            </div>

            <div class="nav-buttons">
                <button type="button" id="prev-btn" class="btn-secondary" style="display: none;">← Previous</button>
                <button type="button" id="next-btn">Next →</button>
                <button type="button" id="install-btn" style="display: none;">🚀 Start Installation</button>
            </div>
        </form>

        <!-- Progress Log -->
        <div id="progress-log"></div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3;

        function showStep(step) {
            document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
            document.querySelector(`.step[data-step="${step}"]`).classList.add('active');
            
            document.getElementById('prev-btn').style.display = step > 1 ? 'block' : 'none';
            document.getElementById('next-btn').style.display = step < totalSteps ? 'block' : 'none';
            document.getElementById('install-btn').style.display = step === totalSteps ? 'block' : 'none';
        }

        document.getElementById('next-btn').addEventListener('click', () => {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        });

        document.getElementById('prev-btn').addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });

        document.getElementById('install-btn').addEventListener('click', async () => {
            const form = document.getElementById('install-form');
            const formData = new FormData(form);
            
            // Validate passwords
            const password = formData.get('admin_password');
            const confirm = formData.get('admin_password_confirmation');
            
            if (password !== confirm) {
                alert('Passwords do not match!');
                return;
            }
            
            if (password.length < 8) {
                alert('Password must be at least 8 characters!');
                return;
            }

            // Disable button
            const installBtn = document.getElementById('install-btn');
            installBtn.disabled = true;
            installBtn.innerHTML = '<span class="spinner"></span> Installing...';
            
            // Show progress log
            const progressLog = document.getElementById('progress-log');
            progressLog.style.display = 'block';
            progressLog.innerHTML = '';
            
            // Hide form
            document.querySelectorAll('.step').forEach(s => s.style.display = 'none');
            document.querySelector('.nav-buttons').style.display = 'none';
            
            // Start installation
            formData.append('action', 'install');
            
            try {
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                
                while (true) {
                    const {value, done} = await reader.read();
                    if (done) break;
                    
                    const chunk = decoder.decode(value);
                    const lines = chunk.split('\n');
                    
                    lines.forEach(line => {
                        if (line.trim().startsWith('data: ')) {
                            try {
                                const data = JSON.parse(line.substring(6));
                                addLog(data.type, data.message);
                                
                                if (data.type === 'complete') {
                                    setTimeout(() => {
                                        window.location.href = '/login';
                                    }, 2000);
                                }
                            } catch (e) {}
                        }
                    });
                }
            } catch (error) {
                addLog('error', 'Installation failed: ' + error.message);
                installBtn.disabled = false;
                installBtn.innerHTML = '🚀 Start Installation';
            }
        });

        function addLog(type, message) {
            const progressLog = document.getElementById('progress-log');
            const logItem = document.createElement('div');
            logItem.className = `log-item log-${type}`;
            
            let icon = '•';
            if (type === 'success') icon = '✓';
            if (type === 'error') icon = '✗';
            if (type === 'warning') icon = '⚠';
            if (type === 'info') icon = '→';
            
            logItem.textContent = `${icon} ${message}`;
            progressLog.appendChild(logItem);
            progressLog.scrollTop = progressLog.scrollHeight;
        }
    </script>
</body>
</html>

<?php
function sendLog($type, $message) {
    echo "data: " . json_encode(['type' => $type, 'message' => $message]) . "\n\n";
    ob_flush();
    flush();
}

function handleInstallation() {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    
    ob_start();
    
    sendLog('info', 'Starting installation...');
    
    try {
        $basePath = BASE_PATH;
        
        // Step 1: Fix permissions
        sendLog('info', 'Setting proper file permissions...');
        @chmod($basePath . '/storage', 0775);
        @chmod($basePath . '/bootstrap/cache', 0775);
        recursiveChmod($basePath . '/storage', 0775, 0664);
        recursiveChmod($basePath . '/bootstrap/cache', 0775, 0664);
        sendLog('success', 'File permissions configured');
        
        // Step 2: Test database connection
        sendLog('info', 'Testing database connection...');
        $dsn = "mysql:host={$_POST['db_host']};port={$_POST['db_port']};dbname={$_POST['db_name']};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $_POST['db_user'], $_POST['db_password']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            sendLog('success', 'Database connected successfully');
        } catch (PDOException $e) {
            sendLog('error', 'Database connection failed: ' . $e->getMessage());
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
        
        // Step 3: Generate APP_KEY
        sendLog('info', 'Generating encryption key...');
        $appKey = 'base64:' . base64_encode(random_bytes(32));
        sendLog('success', 'Encryption key generated');
        
        // Step 4: Create .env file
        sendLog('info', 'Creating environment configuration...');
        $envContent = createEnvContent($_POST, $appKey);
        file_put_contents($basePath . '/.env', $envContent);
        @chmod($basePath . '/.env', 0644);
        sendLog('success', 'Environment file created');
        
        // Step 5: Create missing config files
        sendLog('info', 'Checking configuration files...');
        createMissingConfigs($basePath);
        sendLog('success', 'Configuration files verified');
        
        // Step 6: Clear cache
        sendLog('info', 'Clearing cache...');
        @unlink($basePath . '/bootstrap/cache/config.php');
        @unlink($basePath . '/bootstrap/cache/routes-v7.php');
        recursiveDelete($basePath . '/storage/framework/cache/data');
        recursiveDelete($basePath . '/storage/framework/views');
        sendLog('success', 'Cache cleared');
        
        // Step 7: Run migrations
        sendLog('info', 'Creating database tables...');
        $migrationsPath = $basePath . '/database/migrations';
        $migrations = glob($migrationsPath . '/*.php');
        
        if (empty($migrations)) {
            sendLog('error', 'No migration files found');
            throw new Exception('Migration files not found');
        }
        
        // Create migrations table
        $pdo->exec("CREATE TABLE IF NOT EXISTS migrations (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            migration VARCHAR(255) NOT NULL,
            batch INT NOT NULL
        )");
        
        // Run each migration
        foreach ($migrations as $migrationFile) {
            $migrationName = basename($migrationFile, '.php');
            
            // Check if already ran
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM migrations WHERE migration = ?");
            $stmt->execute([$migrationName]);
            if ($stmt->fetchColumn() > 0) {
                continue;
            }
            
            sendLog('info', "Running: $migrationName");
            
            require_once $migrationFile;
            $className = getMigrationClassName($migrationFile);
            
            if (class_exists($className)) {
                $migration = new $className;
                $migration->up();
                
                $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('$migrationName', 1)");
                sendLog('success', "Completed: $migrationName");
            }
        }
        
        sendLog('success', 'All database tables created');
        
        // Step 8: Create roles and permissions
        sendLog('info', 'Creating roles and permissions...');
        createRolesAndPermissions($pdo);
        sendLog('success', 'Roles and permissions created');
        
        // Step 9: Create company
        sendLog('info', 'Creating company...');
        $companySlug = strtolower(str_replace(' ', '-', $_POST['company_name']));
        $stmt = $pdo->prepare("INSERT INTO companies (name, slug, is_active, created_at, updated_at) 
                               VALUES (?, ?, 1, NOW(), NOW())");
        $stmt->execute([$_POST['company_name'], $companySlug]);
        $companyId = $pdo->lastInsertId();
        sendLog('success', 'Company created: ' . $_POST['company_name']);
        
        // Step 10: Create admin user
        sendLog('info', 'Creating super admin account...');
        $hashedPassword = password_hash($_POST['admin_password'], PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, company_id, email_verified_at, created_at, updated_at) 
                               VALUES (?, ?, ?, ?, NOW(), NOW(), NOW())");
        $stmt->execute([$_POST['admin_name'], $_POST['admin_email'], $hashedPassword, $companyId]);
        $userId = $pdo->lastInsertId();
        sendLog('success', 'Admin user created');
        
        // Step 11: Assign super admin role
        sendLog('info', 'Assigning admin role...');
        $stmt = $pdo->prepare("SELECT id FROM roles WHERE name = 'super_admin'");
        $stmt->execute();
        $roleId = $stmt->fetchColumn();
        
        if ($roleId) {
            $pdo->exec("INSERT INTO model_has_roles (role_id, model_type, model_id) 
                       VALUES ($roleId, 'App\\\\Models\\\\User', $userId)");
            sendLog('success', 'Super admin role assigned');
        }
        
        // Step 12: Cache configuration
        sendLog('info', 'Optimizing application...');
        sendLog('warning', 'Cache optimization skipped (run manually if needed)');
        
        // Step 13: Create lock file
        sendLog('info', 'Finalizing installation...');
        file_put_contents(LOCK_FILE, date('Y-m-d H:i:s'));
        @chmod(LOCK_FILE, 0644);
        sendLog('success', 'Installation completed successfully!');
        
        sendLog('complete', 'Redirecting to login page...');
        
    } catch (Exception $e) {
        sendLog('error', 'Installation failed: ' . $e->getMessage());
        @unlink(BASE_PATH . '/.env');
        @unlink(LOCK_FILE);
    }
}

function createEnvContent($post, $appKey) {
    return "APP_NAME=\"{$post['app_name']}\"
APP_ENV={$post['app_env']}
APP_KEY={$appKey}
APP_DEBUG=false
APP_URL={$post['app_url']}
APP_TIMEZONE={$post['timezone']}

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST={$post['db_host']}
DB_PORT={$post['db_port']}
DB_DATABASE={$post['db_name']}
DB_USERNAME={$post['db_user']}
DB_PASSWORD={$post['db_password']}

QUEUE_CONNECTION=database

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
CACHE_STORE=file

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525

VITE_APP_NAME=\"\${APP_NAME}\"
";
}

function createMissingConfigs($basePath) {
    // Create view.php if missing
    if (!file_exists($basePath . '/config/view.php')) {
        $viewConfig = "<?php\n\nreturn [\n    'paths' => [\n        resource_path('views'),\n    ],\n    'compiled' => env(\n        'VIEW_COMPILED_PATH',\n        realpath(storage_path('framework/views'))\n    ),\n];\n";
        file_put_contents($basePath . '/config/view.php', $viewConfig);
        @chmod($basePath . '/config/view.php', 0644);
    }
}

function createRolesAndPermissions($pdo) {
    // Create permissions
    $permissions = [
        'manage_companies',
        'manage_bots',
        'manage_groups',
        'manage_keywords',
        'view_audit_logs',
        'manage_users',
        'manage_scheduled_forwards',
    ];
    
    foreach ($permissions as $permission) {
        $pdo->exec("INSERT IGNORE INTO permissions (name, guard_name, created_at, updated_at) 
                   VALUES ('$permission', 'web', NOW(), NOW())");
    }
    
    // Create roles
    $pdo->exec("INSERT IGNORE INTO roles (name, guard_name, created_at, updated_at) 
               VALUES ('super_admin', 'web', NOW(), NOW())");
    $pdo->exec("INSERT IGNORE INTO roles (name, guard_name, created_at, updated_at) 
               VALUES ('company_admin', 'web', NOW(), NOW())");
    $pdo->exec("INSERT IGNORE INTO roles (name, guard_name, created_at, updated_at) 
               VALUES ('user', 'web', NOW(), NOW())");
    
    // Assign all permissions to super_admin
    $roleId = $pdo->query("SELECT id FROM roles WHERE name = 'super_admin'")->fetchColumn();
    $permissions = $pdo->query("SELECT id FROM permissions")->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($permissions as $permissionId) {
        $pdo->exec("INSERT IGNORE INTO role_has_permissions (permission_id, role_id) 
                   VALUES ($permissionId, $roleId)");
    }
}

function getMigrationClassName($file) {
    $content = file_get_contents($file);
    preg_match('/class\s+(\w+)/', $content, $matches);
    return $matches[1] ?? '';
}

function recursiveChmod($path, $dirMode, $fileMode) {
    if (is_dir($path)) {
        @chmod($path, $dirMode);
        $items = @scandir($path);
        if ($items) {
            foreach ($items as $item) {
                if ($item != '.' && $item != '..') {
                    recursiveChmod($path . '/' . $item, $dirMode, $fileMode);
                }
            }
        }
    } else {
        @chmod($path, $fileMode);
    }
}

function recursiveDelete($dir) {
    if (!is_dir($dir)) return;
    $items = @scandir($dir);
    if ($items) {
        foreach ($items as $item) {
            if ($item != '.' && $item != '..') {
                $path = $dir . '/' . $item;
                is_dir($path) ? recursiveDelete($path) : @unlink($path);
            }
        }
    }
}
?>
