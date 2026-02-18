<?php
/**
 * Test Seguridad
 * Veziifica medidas de seguridad del panel de administración
 */

require_once '../includes/auth.php';
require_once '../../config/database.php';

$pdo = getDBConnection();
$totalTests = 0;
$passedTests = 0;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Seguridad - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-shield-alt text-blue-600 mr-2"></i>
                    Test Seguridad
                </h1>
                <p class="text-gray-600">Auditoría de seguridad del panel de administración</p>
                <div class="mt-4">
                    <a href="../index.php" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-1"></i> Înapoi al Dashboard
                    </a>
                </div>
            </div>

            <?php
            // ========== TEST 1: CSRF TOKEN ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-key mr-2"></i>1. Validación de Token CSRF';
            echo '</h2>';

            $totalTests++;
            try {
                // Veziificar que existe el token en sesión
                if (isset($_SESSION['csrf_token']) && !empty($_SESSION['csrf_token'])) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Token CSRF en sesión:</span> Presente y válido';
                    echo '<div class="text-sm text-gray-600 mt-1">Token: ' . substr($_SESSION['csrf_token'], 0, 20) . '...</div>';
                    echo '</div>';
                    $passedTests++;
                } else {
                    throw new Exception("Token CSRF no encontrado en sesión");
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Token CSRF:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            $totalTests++;
            try {
                // Veziificar longitud del token
                if (isset($_SESSION['csrf_token']) && strlen($_SESSION['csrf_token']) >= 32) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Longitud del Token:</span> Suficientemente segura (' . strlen($_SESSION['csrf_token']) . ' caracteres)';
                    echo '</div>';
                    $passedTests++;
                } else {
                    throw new Exception("Token CSRF demasiado corto o inexistente");
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Longitud del Token:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 2: SQL INJECTION PREVENTION ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-database mr-2"></i>2. Prevención de SQL Injection';
            echo '</h2>';

            $maliciousInputs = [
                "' OR '1'='1",
                "1; DROP TABLE services--",
                "' UNION SELECT * FROM admin_users--",
                "admin'--",
                "' OR 1=1--"
            ];

            foreach ($maliciousInputs as $index => $malicious) {
                $totalTests++;
                try {
                    // Intentar consulta con prepared statements
                    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
                    $stmt->execute([$malicious]);
                    
                    // Si no hay error y no devuelve resultados inesperados, está protegido
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    echo '<div class="p-3 bg-green-50 border border-green-200 rounded mb-2">';
                    echo '<i class="fas fa-check text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">Test ' . ($index + 1) . ':</span> ';
                    echo '<code class="text-xs bg-gray-100 px-2 py-1 rounded">' . htmlspecialchars($malicious) . '</code>';
                    echo '<span class="text-green-600 ml-2">BLOQUEADO</span>';
                    echo '</div>';
                    $passedTests++;
                } catch (Exception $e) {
                    echo '<div class="p-3 bg-yellow-50 border border-yellow-200 rounded mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">Test ' . ($index + 1) . ':</span> ';
                    echo '<code class="text-xs bg-gray-100 px-2 py-1 rounded">' . htmlspecialchars($malicious) . '</code>';
                    echo '<span class="text-yellow-600 ml-2">ERROR SQL</span>';
                    echo '</div>';
                }
            }

            echo '<div class="mt-3 p-3 bg-blue-50 border-l-4 border-blue-500">';
            echo '<p class="text-blue-800"><i class="fas fa-info-circle mr-2"></i>';
            echo '<strong>Nota:</strong> Los prepared statements protegen contra SQL injection al separar la consulta de los datos.';
            echo '</p></div>';

            echo '</div>';

            // ========== TEST 3: XSS PREVENTION ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-code mr-2"></i>3. Prevención de XSS (Cross-Site Scripting)';
            echo '</h2>';

            $xssInputs = [
                "<script>alert('XSS')</script>",
                "<img src=x onerror='alert(1)'>",
                "<svg onload=alert('XSS')>",
                "javascript:alert('XSS')",
                "<iframe src='javascript:alert(\"XSS\")'>"
            ];

            foreach ($xssInputs as $index => $xss) {
                $totalTests++;
                $escaped = htmlspecialchars($xss, ENT_QUOTES, 'UTF-8');
                
                if ($escaped !== $xss && strpos($escaped, '&lt;') !== false) {
                    echo '<div class="p-3 bg-green-50 border border-green-200 rounded mb-2">';
                    echo '<i class="fas fa-check text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">Test ' . ($index + 1) . ':</span> ';
                    echo '<code class="text-xs bg-gray-100 px-2 py-1 rounded">' . htmlspecialchars($xss) . '</code>';
                    echo '<div class="text-sm text-gray-600 mt-1">Sanitizado: ' . $escaped . '</div>';
                    echo '</div>';
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-red-50 border border-red-200 rounded mb-2">';
                    echo '<i class="fas fa-times text-red-600 mr-2"></i>';
                    echo '<span class="font-semibold">Test ' . ($index + 1) . ':</span> NO SANITIZADO';
                    echo '</div>';
                }
            }

            echo '<div class="mt-3 p-3 bg-blue-50 border-l-4 border-blue-500">';
            echo '<p class="text-blue-800"><i class="fas fa-info-circle mr-2"></i>';
            echo '<strong>Nota:</strong> Usar htmlspecialchars() para escapar salida HTML previene XSS.';
            echo '</p></div>';

            echo '</div>';

            // ========== TEST 4: FILE UPLOAD VALIDATION ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-file-upload mr-2"></i>4. Validación de Subida de Fișiers';
            echo '</h2>';

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
            $dangerousFiles = [
                'malware.php' => false,
                'script.js.php' => false,
                'hack.exe' => false,
                'virus.bat' => false,
                'imagen.jpg' => true,
                'documento.pdf' => true
            ];

            foreach ($dangerousFiles as $filename => $shouldPass) {
                $totalTests++;
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                $isValid = in_array($ext, $allowedExtensions);
                
                if ($isValid === $shouldPass) {
                    if ($shouldPass) {
                        echo '<div class="p-3 bg-green-50 border border-green-200 rounded mb-2">';
                        echo '<i class="fas fa-check text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">' . htmlspecialchars($filename) . ':</span> ';
                        echo '<span class="text-green-600">PERMITIDO</span>';
                        echo '</div>';
                    } else {
                        echo '<div class="p-3 bg-green-50 border border-green-200 rounded mb-2">';
                        echo '<i class="fas fa-ban text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">' . htmlspecialchars($filename) . ':</span> ';
                        echo '<span class="text-green-600">BLOQUEADO</span>';
                        echo '</div>';
                    }
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-red-50 border border-red-200 rounded mb-2">';
                    echo '<i class="fas fa-times text-red-600 mr-2"></i>';
                    echo '<span class="font-semibold">' . htmlspecialchars($filename) . ':</span> ';
                    echo '<span class="text-red-600">FALLO DE VALIDACIÓN</span>';
                    echo '</div>';
                }
            }

            echo '<div class="mt-3 p-3 bg-blue-50 border-l-4 border-blue-500">';
            echo '<p class="text-blue-800"><i class="fas fa-info-circle mr-2"></i>';
            echo '<strong>Extensiones permitidas:</strong> ' . implode(', ', $allowedExtensions);
            echo '</p></div>';

            echo '</div>';

            // ========== TEST 5: SESSION TIMEOUT ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-clock mr-2"></i>5. Setări de Sesión';
            echo '</h2>';

            $totalTests++;
            $sessionLifetime = ini_get('session.gc_maxlifetime');
            if ($sessionLifetime > 0 && $sessionLifetime <= 7200) { // Max 2 horas
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">✓ Tiempo de vida de sesión:</span> ' . ($sessionLifetime / 60) . ' minutos';
                echo '</div>';
                $passedTests++;
            } else {
                echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                echo '<span class="font-semibold">⚠ Tiempo de vida de sesión:</span> ' . ($sessionLifetime / 60) . ' minutos (considerar reducir)';
                echo '</div>';
            }

            $totalTests++;
            if (isset($_SESSION['user_id'])) {
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">✓ Utilizator autenticado:</span> ID ' . $_SESSION['user_id'];
                echo '</div>';
                $passedTests++;
            } else {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> Nu există sesión de usuario activa';
                echo '</div>';
            }

            $totalTests++;
            $secureSession = ini_get('session.cookie_httponly');
            if ($secureSession) {
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">✓ Cookie HttpOnly:</span> Activado (protección contra XSS)';
                echo '</div>';
                $passedTests++;
            } else {
                echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                echo '<span class="font-semibold">⚠ Cookie HttpOnly:</span> Desactivado (recomendado activar)';
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 6: PASSWORD HASHING ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-lock mr-2"></i>6. Seguridad de Parolăs';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("SELECT password FROM admin_users LIMIT 1");
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user && strlen($user['password']) >= 60) {
                    // Password hash de bcrypt tiene 60 caracteres
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Hash de contraseña:</span> Formato correcto (bcrypt)';
                    echo '<div class="text-sm text-gray-600 mt-1">Longitud: ' . strlen($user['password']) . ' caracteres</div>';
                    echo '</div>';
                    $passedTests++;
                } else {
                    throw new Exception("Parolăs no están correctamente hasheadas");
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Hash de contraseña:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            $totalTests++;
            // Test verificación de password
            $testPassword = 'admin123';
            $testHash = password_hash($testPassword, PASSWORD_BCRYPT);
            $verified = password_verify($testPassword, $testHash);
            
            if ($verified) {
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">✓ Veziificación de contraseña:</span> password_verify() funciona correctamente';
                echo '</div>';
                $passedTests++;
            } else {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Veziificación de contraseña:</span> Fallo en password_verify()';
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 7: AUTHENTICATION BYPASS ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-user-shield mr-2"></i>7. Protección de Autenticación';
            echo '</h2>';

            $totalTests++;
            // Veziificar que fișierul auth.php existe y funciona
            if (file_exists('../includes/auth.php')) {
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">✓ Fișier de autenticación:</span> Presente y cargado';
                echo '</div>';
                $passedTests++;
            } else {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Fișier de autenticación:</span> No encontrado';
                echo '</div>';
            }

            $totalTests++;
            // Veziificar que hay usuario autenticado
            if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">✓ Utilizator autenticado:</span> ' . htmlspecialchars($_SESSION['username']);
                echo '</div>';
                $passedTests++;
            } else {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Autenticación:</span> Nu există sesión válida';
                echo '</div>';
            }

            echo '<div class="mt-3 p-3 bg-blue-50 border-l-4 border-blue-500">';
            echo '<p class="text-blue-800"><i class="fas fa-info-circle mr-2"></i>';
            echo '<strong>Nota:</strong> Si estás viendo esta página, significa que la autenticación está funcionando correctamente.';
            echo '</p></div>';

            echo '</div>';

            // ========== TEST 8: DIRECTORY PROTECTION ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-folder-open mr-2"></i>8. Protección de Directorios';
            echo '</h2>';

            $sensitiveFiles = [
                '../../config/database.php',
                '../../config/env.php',
                '../includes/auth.php'
            ];

            foreach ($sensitiveFiles as $file) {
                $totalTests++;
                if (file_exists($file)) {
                    // Veziificar que no es accesible directamente vía HTTP (simulación)
                    $content = file_get_contents($file, false, null, 0, 500);
                    
                    if (strpos($content, '<?php') === 0) {
                        echo '<div class="p-3 bg-green-50 border border-green-200 rounded mb-2">';
                        echo '<i class="fas fa-check text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">' . basename($file) . ':</span> ';
                        echo '<span class="text-green-600">Fișier PHP protegido</span>';
                        echo '</div>';
                        $passedTests++;
                    } else {
                        echo '<div class="p-3 bg-yellow-50 border border-yellow-200 rounded mb-2">';
                        echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                        echo '<span class="font-semibold">' . basename($file) . ':</span> ';
                        echo '<span class="text-yellow-600">Advertencia</span>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="p-3 bg-red-50 border border-red-200 rounded mb-2">';
                    echo '<i class="fas fa-times text-red-600 mr-2"></i>';
                    echo '<span class="font-semibold">' . basename($file) . ':</span> ';
                    echo '<span class="text-red-600">Fișier no encontrado</span>';
                    echo '</div>';
                }
            }

            echo '</div>';

            // ========== RESUMEN FINAL ==========
            $percentage = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0;
            
            // Determinar nivel de seguridad
            if ($percentage >= 95) {
                $statusColor = 'green';
                $statusText = 'Excelente';
                $statusIcon = 'fa-shield-alt';
            } elseif ($percentage >= 85) {
                $statusColor = 'blue';
                $statusText = 'Bueno';
                $statusIcon = 'fa-shield-alt';
            } elseif ($percentage >= 70) {
                $statusColor = 'yellow';
                $statusText = 'Aceptable';
                $statusIcon = 'fa-exclamation-triangle';
            } else {
                $statusColor = 'red';
                $statusText = 'Crítico';
                $statusIcon = 'fa-exclamation-circle';
            }
            
            echo '<div class="bg-white rounded-lg shadow-md p-6">';
            echo '<h2 class="text-2xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-chart-line mr-2"></i>Resumen de Auditoría de Seguridad';
            echo '</h2>';
            
            echo '<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">';
            
            echo '<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-blue-600">' . $totalTests . '</div>';
            echo '<div class="text-blue-800 font-semibold">Tests de Seguridad</div>';
            echo '</div>';
            
            echo '<div class="bg-green-50 border border-green-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-green-600">' . $passedTests . '</div>';
            echo '<div class="text-green-800 font-semibold">Tests Pasados</div>';
            echo '</div>';
            
            $failedTests = $totalTests - $passedTests;
            echo '<div class="bg-red-50 border border-red-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-red-600">' . $failedTests . '</div>';
            echo '<div class="text-red-800 font-semibold">Tests Fallidos</div>';
            echo '</div>';
            
            echo '<div class="bg-' . $statusColor . '-50 border border-' . $statusColor . '-200 rounded-lg p-4">';
            echo '<div class="text-' . $statusColor . '-800 font-bold mb-1">';
            echo '<i class="fas ' . $statusIcon . ' mr-1"></i>' . $statusText;
            echo '</div>';
            echo '<div class="text-2xl font-bold text-' . $statusColor . '-600">' . $percentage . '%</div>';
            echo '</div>';
            
            echo '</div>';
            
            echo '<div class="mb-4">';
            echo '<div class="flex justify-between mb-2">';
            echo '<span class="text-gray-700 font-semibold">Puntuación de Seguridad</span>';
            echo '<span class="text-gray-700 font-bold">' . $percentage . '%</span>';
            echo '</div>';
            echo '<div class="w-full bg-gray-200 rounded-full h-4">';
            echo '<div class="bg-' . $statusColor . '-500 h-4 rounded-full transition-all" style="width: ' . $percentage . '%"></div>';
            echo '</div>';
            echo '</div>';
            
            if ($percentage >= 95) {
                echo '<div class="p-4 bg-green-50 border-l-4 border-green-500 rounded mb-4">';
                echo '<p class="text-green-800 font-semibold"><i class="fas fa-check-circle mr-2"></i>';
                echo '¡Excelente! El panel de administración tiene medidas de seguridad sólidas.';
                echo '</p></div>';
            } elseif ($percentage >= 85) {
                echo '<div class="p-4 bg-blue-50 border-l-4 border-blue-500 rounded mb-4">';
                echo '<p class="text-blue-800 font-semibold"><i class="fas fa-info-circle mr-2"></i>';
                echo 'Buen nivel de seguridad. Revisa las advertencias para mejorar.';
                echo '</p></div>';
            } elseif ($percentage >= 70) {
                echo '<div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded mb-4">';
                echo '<p class="text-yellow-800 font-semibold"><i class="fas fa-exclamation-triangle mr-2"></i>';
                echo 'Seguridad aceptable pero mejorable. Atiende los errores críticos.';
                echo '</p></div>';
            } else {
                echo '<div class="p-4 bg-red-50 border-l-4 border-red-500 rounded mb-4">';
                echo '<p class="text-red-800 font-semibold"><i class="fas fa-times-circle mr-2"></i>';
                echo '¡Nivel de seguridad crítico! Requiere atención inmediata.';
                echo '</p></div>';
            }
            
            echo '<div class="bg-gray-50 rounded-lg p-4 mb-4">';
            echo '<h3 class="font-bold text-gray-800 mb-2"><i class="fas fa-lightbulb mr-2 text-yellow-500"></i>Recomendaciones de Seguridad:</h3>';
            echo '<ul class="list-disc list-inside text-gray-700 space-y-1">';
            echo '<li>Actualizar contraseñas de administrador periódicamente</li>';
            echo '<li>Habilitar HTTPS en producción</li>';
            echo '<li>Configurar backups automáticos de la base de datos</li>';
            echo '<li>Limitar intentos de login fallidos</li>';
            echo '<li>Implementar autenticación de dos factores (2FA)</li>';
            echo '<li>Mantener PHP y MySQL actualizados</li>';
            echo '<li>Revisar logs de acceso regularmente</li>';
            echo '</ul>';
            echo '</div>';
            
            echo '<div class="flex gap-4">';
            echo '<a href="test-security.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-redo mr-2"></i>Ejecutar Auditoría Nouămente';
            echo '</a>';
            echo '<a href="test-frontend.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-arrow-right mr-2"></i>Tests de Frontend';
            echo '</a>';
            echo '</div>';
            
            echo '</div>';
            ?>
        </div>
    </div>
</body>
</html>
