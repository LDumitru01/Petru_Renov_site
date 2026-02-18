<?php
/**
 * Test Conexión y Estructura de Base de Datos
 * Veziifica la conexiune la baza de date, existență tablas y estructura
 */

require_once '../includes/auth.php';
require_once '../../config/database.php';

// Iniciar sesión HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Base de Datos - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-database text-blue-600 mr-2"></i>
                    Test Base de Datos
                </h1>
                <p class="text-gray-600">Veziificación de conexión, tablas y estructura de la base de datos</p>
                <div class="mt-4">
                    <a href="../index.php" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-1"></i> Înapoi al Dashboard
                    </a>
                </div>
            </div>

            <?php
            // Array para almacenar resultados
            $results = [];
            $totalTests = 0;
            $passedTests = 0;

            // Test 1: Conexión a la base de datos
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-plug mr-2"></i>1. Test Conexión</h2>';
            
            $totalTests++;
            try {
                $pdo = getDBConnection();
                if ($pdo) {
                    echo '<div class="flex items-start p-4 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 text-2xl mr-3"></i>';
                    echo '<div>';
                    echo '<p class="font-semibold text-green-800">✓ Conexión Exitosa</p>';
                    echo '<p class="text-green-700 text-sm">Conectado a la base de datos correctamente</p>';
                    echo '</div></div>';
                    $passedTests++;
                    $results['connection'] = true;
                } else {
                    throw new Exception("No se pudo establecer conexión");
                }
            } catch (Exception $e) {
                echo '<div class="flex items-start p-4 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 text-2xl mr-3"></i>';
                echo '<div>';
                echo '<p class="font-semibold text-red-800">✗ Error de Conexión</p>';
                echo '<p class="text-red-700 text-sm">' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '</div></div>';
                $results['connection'] = false;
            }
            echo '</div>';

            // Test 2: Veziificar existență tablas
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-table mr-2"></i>2. Veziificación de Tablas</h2>';
            
            $requiredTables = [
                'services' => 'Servicii',
                'testimonials' => 'Testimoniale',
                'blog_posts' => 'Publicaciones de Blog',
                'blog_categories' => 'Categories de Blog',
                'blog_tags' => 'Tag-uri de Blog',
                'blog_post_tags' => 'Relación Postări-Tags',
                'media_library' => 'Biblioteca Multimedia',
                'admin_users' => 'Utilizators Administratores',
                'contact_messages' => 'Mesaje Contact'
            ];

            foreach ($requiredTables as $table => $description) {
                $totalTests++;
                try {
                    $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
                    $exists = $stmt->rowCount() > 0;
                    
                    if ($exists) {
                        echo '<div class="flex items-center p-3 bg-green-50 border border-green-200 rounded mb-2">';
                        echo '<i class="fas fa-check text-green-600 mr-3"></i>';
                        echo '<div class="flex-1">';
                        echo '<span class="font-semibold text-gray-800">' . $table . '</span>';
                        echo '<span class="text-gray-600 ml-2">(' . $description . ')</span>';
                        echo '</div>';
                        echo '<span class="text-green-600 text-sm">EXISTE</span>';
                        echo '</div>';
                        $passedTests++;
                        $results['tables'][$table] = true;
                    } else {
                        throw new Exception("Tabla no encontrada");
                    }
                } catch (Exception $e) {
                    echo '<div class="flex items-center p-3 bg-red-50 border border-red-200 rounded mb-2">';
                    echo '<i class="fas fa-times text-red-600 mr-3"></i>';
                    echo '<div class="flex-1">';
                    echo '<span class="font-semibold text-gray-800">' . $table . '</span>';
                    echo '<span class="text-gray-600 ml-2">(' . $description . ')</span>';
                    echo '</div>';
                    echo '<span class="text-red-600 text-sm">NO EXISTE</span>';
                    echo '</div>';
                    $results['tables'][$table] = false;
                }
            }
            echo '</div>';

            // Test 3: Veziificar estructura de tabla services
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-columns mr-2"></i>3. Estructura de Tabla: services</h2>';
            
            $requiredColumns = [
                'id', 'title_ro', 'title_es', 'slug', 'description_ro', 'description_es',
                'short_description_ro', 'short_description_es', 'icon', 'image',
                'meta_title_ro', 'meta_title_es', 'meta_description_ro', 'meta_description_es',
                'is_active', 'display_order', 'created_at', 'updated_at'
            ];

            try {
                $stmt = $pdo->query("DESCRIBE services");
                $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                foreach ($requiredColumns as $column) {
                    $totalTests++;
                    if (in_array($column, $columns)) {
                        echo '<span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm mr-2 mb-2">';
                        echo '<i class="fas fa-check text-xs mr-1"></i>' . $column;
                        echo '</span>';
                        $passedTests++;
                    } else {
                        echo '<span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm mr-2 mb-2">';
                        echo '<i class="fas fa-times text-xs mr-1"></i>' . $column;
                        echo '</span>';
                    }
                }
            } catch (Exception $e) {
                echo '<div class="text-red-600">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            echo '</div>';

            // Test 4: Veziificar estructura de tabla blog_posts
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-columns mr-2"></i>4. Estructura de Tabla: blog_posts</h2>';
            
            $blogColumns = [
                'id', 'title_ro', 'title_es', 'slug', 'content_ro', 'content_es',
                'excerpt_ro', 'excerpt_es', 'featured_image', 'category_id', 'author_id',
                'status', 'views', 'is_featured', 'published_at', 'created_at', 'updated_at'
            ];

            try {
                $stmt = $pdo->query("DESCRIBE blog_posts");
                $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                foreach ($blogColumns as $column) {
                    $totalTests++;
                    if (in_array($column, $columns)) {
                        echo '<span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm mr-2 mb-2">';
                        echo '<i class="fas fa-check text-xs mr-1"></i>' . $column;
                        echo '</span>';
                        $passedTests++;
                    } else {
                        echo '<span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm mr-2 mb-2">';
                        echo '<i class="fas fa-times text-xs mr-1"></i>' . $column;
                        echo '</span>';
                    }
                }
            } catch (Exception $e) {
                echo '<div class="text-red-600">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            echo '</div>';

            // Test 5: Veziificar relaciones (Foreign Keys)
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-link mr-2"></i>5. Veziificación de Relaciones</h2>';
            
            $totalTests++;
            try {
                // Veziificar relación blog_posts -> blog_categories
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM information_schema.KEY_COLUMN_USAGE 
                    WHERE TABLE_NAME = 'blog_posts' 
                    AND COLUMN_NAME = 'category_id' 
                    AND REFERENCED_TABLE_NAME = 'blog_categories'
                ");
                $fkExists = $stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;
                
                if ($fkExists) {
                    echo '<div class="p-3 bg-green-50 border border-green-200 rounded mb-2">';
                    echo '<i class="fas fa-check text-green-600 mr-2"></i>';
                    echo '<span class="text-gray-800">blog_posts → blog_categories (category_id)</span>';
                    echo '</div>';
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border border-yellow-200 rounded mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="text-gray-800">FK no encontrada: blog_posts → blog_categories</span>';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border border-red-200 rounded mb-2">';
                echo '<i class="fas fa-times text-red-600 mr-2"></i>';
                echo '<span class="text-gray-800">Error verificando relaciones: ' . htmlspecialchars($e->getMessage()) . '</span>';
                echo '</div>';
            }

            $totalTests++;
            try {
                // Veziificar relación blog_post_tags -> blog_posts
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM information_schema.KEY_COLUMN_USAGE 
                    WHERE TABLE_NAME = 'blog_post_tags' 
                    AND COLUMN_NAME = 'post_id' 
                    AND REFERENCED_TABLE_NAME = 'blog_posts'
                ");
                $fkExists = $stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;
                
                if ($fkExists) {
                    echo '<div class="p-3 bg-green-50 border border-green-200 rounded mb-2">';
                    echo '<i class="fas fa-check text-green-600 mr-2"></i>';
                    echo '<span class="text-gray-800">blog_post_tags → blog_posts (post_id)</span>';
                    echo '</div>';
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border border-yellow-200 rounded mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="text-gray-800">FK no encontrada: blog_post_tags → blog_posts</span>';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border border-red-200 rounded mb-2">';
                echo '<i class="fas fa-times text-red-600 mr-2"></i>';
                echo '<span class="text-gray-800">Error: ' . htmlspecialchars($e->getMessage()) . '</span>';
                echo '</div>';
            }
            echo '</div>';

            // Resumen Final
            $percentage = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0;
            $statusColor = $percentage >= 90 ? 'green' : ($percentage >= 70 ? 'yellow' : 'red');
            
            echo '<div class="bg-white rounded-lg shadow-md p-6">';
            echo '<h2 class="text-2xl font-bold text-gray-800 mb-4"><i class="fas fa-chart-pie mr-2"></i>Resumen de Resultados</h2>';
            
            echo '<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">';
            
            // Total Tests
            echo '<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-blue-600">' . $totalTests . '</div>';
            echo '<div class="text-blue-800 font-semibold">Tests Totales</div>';
            echo '</div>';
            
            // Passed Tests
            echo '<div class="bg-green-50 border border-green-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-green-600">' . $passedTests . '</div>';
            echo '<div class="text-green-800 font-semibold">Tests Exitosos</div>';
            echo '</div>';
            
            // Failed Tests
            $failedTests = $totalTests - $passedTests;
            echo '<div class="bg-red-50 border border-red-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-red-600">' . $failedTests . '</div>';
            echo '<div class="text-red-800 font-semibold">Tests Fallidos</div>';
            echo '</div>';
            
            echo '</div>';
            
            // Progress Bar
            echo '<div class="mb-4">';
            echo '<div class="flex justify-between mb-2">';
            echo '<span class="text-gray-700 font-semibold">Porcentaje de Éxito</span>';
            echo '<span class="text-gray-700 font-bold">' . $percentage . '%</span>';
            echo '</div>';
            echo '<div class="w-full bg-gray-200 rounded-full h-4">';
            echo '<div class="bg-' . $statusColor . '-500 h-4 rounded-full transition-all duration-500" style="width: ' . $percentage . '%"></div>';
            echo '</div>';
            echo '</div>';
            
            // Status Message
            if ($percentage >= 90) {
                echo '<div class="p-4 bg-green-50 border-l-4 border-green-500 rounded">';
                echo '<p class="text-green-800 font-semibold"><i class="fas fa-thumbs-up mr-2"></i>¡Excelente! La base de datos está correctamente configurada.</p>';
                echo '</div>';
            } elseif ($percentage >= 70) {
                echo '<div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded">';
                echo '<p class="text-yellow-800 font-semibold"><i class="fas fa-exclamation-triangle mr-2"></i>Advertencia: Algunos tests fallaron. Revisa los errores arriba.</p>';
                echo '</div>';
            } else {
                echo '<div class="p-4 bg-red-50 border-l-4 border-red-500 rounded">';
                echo '<p class="text-red-800 font-semibold"><i class="fas fa-times-circle mr-2"></i>Error: La base de datos requiere atención. Ejecuta las migraciones.</p>';
                echo '</div>';
            }
            
            echo '<div class="mt-6 flex gap-4">';
            echo '<a href="test-database.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-redo mr-2"></i>Ejecutar Tests Nouămente';
            echo '</a>';
            echo '<a href="test-crud.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-arrow-right mr-2"></i>Tests CRUD';
            echo '</a>';
            echo '</div>';
            
            echo '</div>';
            ?>
        </div>
    </div>
</body>
</html>
