<?php
/**
 * Instalador Automático - Panou de Administrare Petru Renov
 * Este script verifica requisitos, configura la base de datos y crea el usuario admin
 * 
 * IMPORTANTE: Elimina este archivo después de la instalación exitosa
 */

// Evitar acceso directo si ya está instalado
$configFile = __DIR__ . '/../config/database.php';
$alreadyInstalled = false;

if (file_exists($configFile)) {
    require_once $configFile;
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT COUNT(*) FROM admin_users");
        if ($stmt->fetchColumn() > 0) {
            $alreadyInstalled = true;
        }
    } catch (Exception $e) {
        // La BD no está configurada aún
    }
}

$errors = [];
$warnings = [];
$success = [];
$currentStep = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// Procesar instalación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'test_db':
            $currentStep = 2;
            $dbHost = $_POST['db_host'] ?? 'localhost';
            $dbName = $_POST['db_name'] ?? '';
            $dbUser = $_POST['db_user'] ?? '';
            $dbPass = $_POST['db_pass'] ?? '';
            
            try {
                $dsn = "mysql:host=$dbHost;charset=utf8mb4";
                $pdo = new PDO($dsn, $dbUser, $dbPass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Intentar crear base de datos si no existe
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo->exec("USE `$dbName`");
                
                $success[] = "Conexión a base de datos exitosa";
                $success[] = "Base de datos '$dbName' lista";
                
                // Salvează credenciales en sesión temporal
                session_start();
                $_SESSION['install_db'] = compact('dbHost', 'dbName', 'dbUser', 'dbPass');
                
            } catch (PDOException $e) {
                $errors[] = "Error de conexión: " . $e->getMessage();
                $currentStep = 1;
            }
            break;
            
        case 'run_migrations':
            $currentStep = 3;
            session_start();
            if (!isset($_SESSION['install_db'])) {
                $errors[] = "Sesión perdida. Reinicia la instalación.";
                $currentStep = 1;
                break;
            }
            
            $db = $_SESSION['install_db'];
            try {
                $dsn = "mysql:host={$db['dbHost']};dbname={$db['dbName']};charset=utf8mb4";
                $pdo = new PDO($dsn, $db['dbUser'], $db['dbPass']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Leer y ejecutar migraciones
                $migrationsFile = __DIR__ . '/database/migrations.sql';
                if (file_exists($migrationsFile)) {
                    $sql = file_get_contents($migrationsFile);
                    
                    // Dividir en statements individuales
                    $statements = array_filter(
                        array_map('trim', explode(';', $sql)),
                        function($stmt) {
                            return !empty($stmt) && strpos($stmt, '--') !== 0;
                        }
                    );
                    
                    foreach ($statements as $statement) {
                        if (!empty($statement)) {
                            $pdo->exec($statement);
                        }
                    }
                    
                    $success[] = "Migraciones ejecutadas exitosamente";
                    $success[] = "Todas las tablas fueron creadas";
                } else {
                    $errors[] = "Fișier de migraciones no encontrado";
                }
            } catch (PDOException $e) {
                $errors[] = "Error ejecutando migraciones: " . $e->getMessage();
                $currentStep = 2;
            }
            break;
            
        case 'create_admin':
            $currentStep = 4;
            session_start();
            if (!isset($_SESSION['install_db'])) {
                $errors[] = "Sesión perdida. Reinicia la instalación.";
                $currentStep = 1;
                break;
            }
            
            $username = $_POST['admin_username'] ?? '';
            $email = $_POST['admin_email'] ?? '';
            $password = $_POST['admin_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if (empty($username) || empty($email) || empty($password)) {
                $errors[] = "Todos los campos son obligatorios";
                $currentStep = 3;
                break;
            }
            
            if ($password !== $confirmPassword) {
                $errors[] = "Las contraseñas no coinciden";
                $currentStep = 3;
                break;
            }
            
            if (strlen($password) < 8) {
                $errors[] = "La contraseña debe tener al menos 8 caracteres";
                $currentStep = 3;
                break;
            }
            
            $db = $_SESSION['install_db'];
            try {
                $dsn = "mysql:host={$db['dbHost']};dbname={$db['dbName']};charset=utf8mb4";
                $pdo = new PDO($dsn, $db['dbUser'], $db['dbPass']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("
                    INSERT INTO admin_users (username, email, password, created_at, updated_at)
                    VALUES (?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([$username, $email, $hashedPassword]);
                
                $success[] = "Utilizator administrador creado exitosamente";
                
                // Crear archivo de configuración
                $configContent = "<?php\n";
                $configContent .= "// Setări de base de datos\n";
                $configContent .= "define('DB_HOST', '{$db['dbHost']}');\n";
                $configContent .= "define('DB_NAME', '{$db['dbName']}');\n";
                $configContent .= "define('DB_USER', '{$db['dbUser']}');\n";
                $configContent .= "define('DB_PASS', '{$db['dbPass']}');\n";
                $configContent .= "define('DB_CHARSET', 'utf8mb4');\n\n";
                $configContent .= "// Función de conexión PDO\n";
                $configContent .= "function getDBConnection() {\n";
                $configContent .= "    try {\n";
                $configContent .= "        \$dsn = \"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME . \";charset=\" . DB_CHARSET;\n";
                $configContent .= "        \$pdo = new PDO(\$dsn, DB_USER, DB_PASS);\n";
                $configContent .= "        \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);\n";
                $configContent .= "        \$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);\n";
                $configContent .= "        return \$pdo;\n";
                $configContent .= "    } catch (PDOException \$e) {\n";
                $configContent .= "        error_log(\"Database connection error: \" . \$e->getMessage());\n";
                $configContent .= "        die(\"Error de conexiune la baza de date. Por favor contacte al administrador.\");\n";
                $configContent .= "    }\n";
                $configContent .= "}\n";
                
                file_put_contents($configFile, $configContent);
                $success[] = "Fișier de configuración creado";
                
                // Limpiar sesión
                unset($_SESSION['install_db']);
                
            } catch (PDOException $e) {
                $errors[] = "Error creando usuario: " . $e->getMessage();
                $currentStep = 3;
            }
            break;
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador - Panou Administrativ Petru Renov</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-block p-4 bg-white rounded-full shadow-lg mb-4">
                    <i class="fas fa-tools text-4xl text-blue-600"></i>
                </div>
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Instalador del Panou Administrativ</h1>
                <p class="text-gray-600">Petru Renov - Sistema de Gestión de Conținuts</p>
            </div>

            <?php if ($alreadyInstalled): ?>
                <div class="bg-white rounded-lg shadow-xl p-8 text-center">
                    <i class="fas fa-check-circle text-6xl text-green-600 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">¡El Sistema Ya Está Instalado!</h2>
                    <p class="text-gray-600 mb-6">
                        El panel de administración ya ha sido configurado y está listo para usar.
                    </p>
                    <div class="flex gap-4 justify-center">
                        <a href="login.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Ir al Login
                        </a>
                        <a href="../index.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                            <i class="fas fa-home mr-2"></i>
                            Ir al Sitio Web
                        </a>
                    </div>
                    <div class="mt-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-left">
                        <p class="text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Importante:</strong> Por razones de seguridad, elimina fișierul
                            <code class="bg-yellow-100 px-2 py-1 rounded">install.php</code> del servidor.
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <!-- Progress Steps -->
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <?php
                        $steps = [
                            1 => ['icon' => 'fa-server', 'title' => 'Requisitos'],
                            2 => ['icon' => 'fa-database', 'title' => 'Base de Datos'],
                            3 => ['icon' => 'fa-cogs', 'title' => 'Migraciones'],
                            4 => ['icon' => 'fa-user-shield', 'title' => 'Admin'],
                        ];
                        
                        foreach ($steps as $num => $step):
                            $isActive = $num === $currentStep;
                            $isCompleted = $num < $currentStep;
                            $colorClass = $isCompleted ? 'bg-green-600' : ($isActive ? 'bg-blue-600' : 'bg-gray-300');
                        ?>
                            <div class="flex flex-col items-center flex-1">
                                <div class="w-12 h-12 <?php echo $colorClass; ?> rounded-full flex items-center justify-center text-white mb-2">
                                    <i class="fas <?php echo $step['icon']; ?>"></i>
                                </div>
                                <span class="text-sm <?php echo $isActive ? 'font-bold text-blue-600' : 'text-gray-600'; ?>">
                                    <?php echo $step['title']; ?>
                                </span>
                            </div>
                            <?php if ($num < count($steps)): ?>
                                <div class="flex-1 h-1 <?php echo $isCompleted ? 'bg-green-600' : 'bg-gray-300'; ?> mx-2 mt-6"></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-times-circle text-red-600 text-xl mr-3 mt-1"></i>
                            <div class="flex-1">
                                <h3 class="font-bold text-red-800 mb-2">Errores Encontrados:</h3>
                                <ul class="list-disc list-inside text-red-700">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($warnings)): ?>
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-600 text-xl mr-3 mt-1"></i>
                            <div class="flex-1">
                                <h3 class="font-bold text-yellow-800 mb-2">Advertencias:</h3>
                                <ul class="list-disc list-inside text-yellow-700">
                                    <?php foreach ($warnings as $warning): ?>
                                        <li><?php echo htmlspecialchars($warning); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-600 text-xl mr-3 mt-1"></i>
                            <div class="flex-1">
                                <h3 class="font-bold text-green-800 mb-2">Éxito:</h3>
                                <ul class="list-disc list-inside text-green-700">
                                    <?php foreach ($success as $msg): ?>
                                        <li><?php echo htmlspecialchars($msg); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Main Card -->
                <div class="bg-white rounded-lg shadow-xl p-8">
                    <?php if ($currentStep === 1): ?>
                        <!-- Step 1: Requirements Check -->
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">
                            <i class="fas fa-server text-blue-600 mr-2"></i>
                            Pas 1: Veziificación de Requisitos
                        </h2>
                        
                        <?php
                        $requirementsMet = true;
                        $phpVezision = phpversion();
                        $requiredPhp = '7.4.0';
                        $hasPhp = version_compare($phpVezision, $requiredPhp, '>=');
                        
                        $extensions = ['pdo', 'pdo_mysql', 'mbstring', 'gd', 'fileinfo'];
                        $missingExtensions = [];
                        foreach ($extensions as $ext) {
                            if (!extension_loaded($ext)) {
                                $missingExtensions[] = $ext;
                                $requirementsMet = false;
                            }
                        }
                        
                        $uploadDir = dirname(__DIR__) . '/assets/images/upload/';
                        $isWritable = is_writable($uploadDir);
                        ?>
                        
                        <div class="space-y-4 mb-6">
                            <!-- PHP Vezision -->
                            <div class="flex items-center p-4 <?php echo $hasPhp ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'; ?> rounded">
                                <i class="fas <?php echo $hasPhp ? 'fa-check-circle text-green-600' : 'fa-times-circle text-red-600'; ?> text-2xl mr-4"></i>
                                <div class="flex-1">
                                    <div class="font-semibold">Vezisión de PHP</div>
                                    <div class="text-sm text-gray-600">
                                        Actual: <?php echo $phpVezision; ?> | Necesar: <?php echo $requiredPhp; ?>+
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Extensions -->
                            <?php foreach ($extensions as $ext): 
                                $hasExt = extension_loaded($ext);
                            ?>
                                <div class="flex items-center p-4 <?php echo $hasExt ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'; ?> rounded">
                                    <i class="fas <?php echo $hasExt ? 'fa-check-circle text-green-600' : 'fa-times-circle text-red-600'; ?> text-2xl mr-4"></i>
                                    <div class="flex-1">
                                        <div class="font-semibold">Extensión PHP: <?php echo $ext; ?></div>
                                        <div class="text-sm text-gray-600">
                                            <?php echo $hasExt ? 'Instalada' : 'NO instalada (requerida)'; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <!-- Directory Permissions -->
                            <div class="flex items-center p-4 <?php echo $isWritable ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200'; ?> rounded">
                                <i class="fas <?php echo $isWritable ? 'fa-check-circle text-green-600' : 'fa-exclamation-triangle text-yellow-600'; ?> text-2xl mr-4"></i>
                                <div class="flex-1">
                                    <div class="font-semibold">Directorio de Uploads</div>
                                    <div class="text-sm text-gray-600">
                                        <?php echo $isWritable ? 'Escribible' : 'NO escribible (necesita permisos 775)'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!$hasPhp || !empty($missingExtensions)): ?>
                            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                                <p class="text-red-800">
                                    <i class="fas fa-times-circle mr-2"></i>
                                    <strong>No se puede continuar:</strong> Faltan requisitos necesarios.
                                    Contacta a tu proveedor de hosting o administrador del sistema.
                                </p>
                            </div>
                        <?php else: ?>
                            <div class="text-right">
                                <a href="?step=2" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                                    Continuar
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        <?php endif; ?>

                    <?php elseif ($currentStep === 2): ?>
                        <!-- Step 2: Database Configuration -->
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">
                            <i class="fas fa-database text-blue-600 mr-2"></i>
                            Pas 2: Setări de Base de Datos
                        </h2>
                        
                        <form method="POST" class="space-y-4">
                            <input type="hidden" name="action" value="test_db">
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Host de Base de Datos</label>
                                <input type="text" name="db_host" value="localhost" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-sm text-gray-500 mt-1">Generalmente es "localhost"</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nume de la Base de Datos</label>
                                <input type="text" name="db_name" value="petru_renov" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-sm text-gray-500 mt-1">Se creará si no existe</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Utilizator de Base de Datos</label>
                                <input type="text" name="db_user" value="root" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Parolă de Base de Datos</label>
                                <input type="password" name="db_pass" value=""
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-sm text-gray-500 mt-1">Dejar en blanco si no tiene contraseña (localhost)</p>
                            </div>
                            
                            <div class="flex gap-4">
                                <a href="?step=1" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Atrás
                                </a>
                                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                                    Probar Conexión y Continuar
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </form>

                    <?php elseif ($currentStep === 3): ?>
                        <!-- Step 3: Create Admin User -->
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">
                            <i class="fas fa-user-shield text-blue-600 mr-2"></i>
                            Pas 3: Crear Utilizator Administrator
                        </h2>
                        
                        <form method="POST" class="space-y-4">
                            <input type="hidden" name="action" value="create_admin">
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nume de Utilizator</label>
                                <input type="text" name="admin_username" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <input type="email" name="admin_email" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Parolă</label>
                                <input type="password" name="admin_password" required minlength="8"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-sm text-gray-500 mt-1">Mínimo 8 caracteres</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmar Parolă</label>
                                <input type="password" name="confirm_password" required minlength="8"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div class="flex gap-4">
                                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Completar Instalación
                                </button>
                            </div>
                        </form>

                    <?php elseif ($currentStep === 4): ?>
                        <!-- Step 4: Installation Complete -->
                        <div class="text-center">
                            <div class="inline-block p-6 bg-green-100 rounded-full mb-6">
                                <i class="fas fa-check-circle text-6xl text-green-600"></i>
                            </div>
                            
                            <h2 class="text-3xl font-bold text-gray-800 mb-4">¡Instalación Completada!</h2>
                            
                            <div class="bg-gray-50 rounded-lg p-6 mb-6 text-left">
                                <h3 class="font-bold text-gray-800 mb-3">Resumen de Instalación:</h3>
                                <ul class="space-y-2 text-gray-700">
                                    <li><i class="fas fa-check text-green-600 mr-2"></i> Base de datos configurada</li>
                                    <li><i class="fas fa-check text-green-600 mr-2"></i> Tablas creadas correctamente</li>
                                    <li><i class="fas fa-check text-green-600 mr-2"></i> Utilizator administrador creado</li>
                                    <li><i class="fas fa-check text-green-600 mr-2"></i> Fișier de configuración generado</li>
                                </ul>
                            </div>
                            
                            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-left">
                                <p class="text-red-800 font-bold mb-2">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    IMPORTANTE - Seguridad:
                                </p>
                                <ol class="list-decimal list-inside text-red-700 space-y-1">
                                    <li>Elimina fișierul <code class="bg-red-100 px-2 py-1 rounded">install.php</code> inmediatamente</li>
                                    <li>Cambia la contraseña del administrador después del primer login</li>
                                    <li>Configura SSL/HTTPS antes de usar en producción</li>
                                    <li>Revisa fișierul .htaccess para configuración de seguridad</li>
                                </ol>
                            </div>
                            
                            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 text-left">
                                <p class="text-blue-800 font-bold mb-2">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Próximos Pass:
                                </p>
                                <ol class="list-decimal list-inside text-blue-700 space-y-1">
                                    <li>Ejecuta los tests en <code class="bg-blue-100 px-2 py-1 rounded">/admin/tests/</code></li>
                                    <li>Revisa la Guía de Despliegue en <code class="bg-blue-100 px-2 py-1 rounded">admin/DEPLOYMENT_GUIDE.md</code></li>
                                    <li>Lee el Manual de Utilizator en <code class="bg-blue-100 px-2 py-1 rounded">admin/USUARIO_MANUAL.md</code></li>
                                </ol>
                            </div>
                            
                            <div class="flex gap-4 justify-center">
                                <a href="login.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold inline-flex items-center">
                                    <i class="fas fa-sign-in-alt mr-2"></i>
                                    Ir al Panou de Administrare
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Footer -->
            <div class="text-center text-gray-600 mt-8">
                <p>Panou de Administrare Petru Renov v1.0.0</p>
                <p class="text-sm">© 2026 - Todos los derechos reservados</p>
            </div>
        </div>
    </div>
</body>
</html>
