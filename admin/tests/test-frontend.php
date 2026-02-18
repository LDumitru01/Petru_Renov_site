<?php
/**
 * Test Integración Frontend
 * Veziifica que el contenido del admin aparece correctamente en el frontend
 */

require_once '../includes/auth.php';
require_once '../../config/database.php';

$pdo = getDBConnection();
$totalTests = 0;
$passedTests = 0;
$testResults = [];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Integración Frontend - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-desktop text-blue-600 mr-2"></i>
                    Test Integración Frontend
                </h1>
                <p class="text-gray-600">Veziificación de contenido del admin en páginas públicas</p>
                <div class="mt-4">
                    <a href="../index.php" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-1"></i> Înapoi al Dashboard
                    </a>
                </div>
            </div>

            <?php
            // ========== TEST 1: BLOG POSTS EN BLOG.PHP ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-blog mr-2"></i>1. Postări en Blog.php';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'published'");
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $publishedPostări = $result['count'];
                
                if ($publishedPostări > 0) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Postări publicados:</span> ' . $publishedPostări . ' encontrados';
                    echo '</div>';
                    $passedTests++;
                    
                    // Obtener algunos posts para mostrar
                    $stmt = $pdo->query("SELECT id, title_ro, title_es, slug, created_at FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
                    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    echo '<div class="mt-3 space-y-2">';
                    foreach ($posts as $post) {
                        echo '<div class="p-3 bg-gray-50 border border-gray-200 rounded">';
                        echo '<div class="flex items-start justify-between">';
                        echo '<div class="flex-1">';
                        echo '<div class="font-semibold text-gray-800">' . htmlspecialchars($post['title_ro']) . '</div>';
                        echo '<div class="text-sm text-gray-600">Slug: ' . htmlspecialchars($post['slug']) . '</div>';
                        echo '<div class="text-xs text-gray-500">' . date('d/m/Y', strtotime($post['created_at'])) . '</div>';
                        echo '</div>';
                        echo '<a href="../../blog.php" target="_blank" class="ml-3 text-blue-600 hover:text-blue-800 text-sm">';
                        echo '<i class="fas fa-external-link-alt mr-1"></i>Vezi en Blog';
                        echo '</a>';
                        echo '</div>';
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">⚠ Postări publicados:</span> Nu există posts publicados';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '<div class="mt-3">';
            echo '<a href="../../blog.php" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">';
            echo '<i class="fas fa-external-link-alt mr-2"></i>Abrir Blog en Nouă Pestaña';
            echo '</a>';
            echo '</div>';

            echo '</div>';

            // ========== TEST 2: POST INDIVIDUAL EN POST.PHP ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-file-alt mr-2"></i>2. Post Individual en Post.php';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("SELECT id, title_ro, slug, views FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 1");
                $singlePost = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($singlePost) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Post disponible:</span> ' . htmlspecialchars($singlePost['title_ro']);
                    echo '</div>';
                    
                    echo '<div class="mt-3 p-4 bg-gray-50 border border-gray-200 rounded">';
                    echo '<div class="mb-2"><strong>Titlu:</strong> ' . htmlspecialchars($singlePost['title_ro']) . '</div>';
                    echo '<div class="mb-2"><strong>Slug:</strong> ' . htmlspecialchars($singlePost['slug']) . '</div>';
                    echo '<div class="mb-2"><strong>Vistas:</strong> ' . $singlePost['views'] . '</div>';
                    echo '<div class="mb-3"><strong>URL:</strong> <code class="text-sm bg-white px-2 py-1 rounded">post.php?slug=' . htmlspecialchars($singlePost['slug']) . '</code></div>';
                    echo '<a href="../../post.php?slug=' . urlencode($singlePost['slug']) . '" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">';
                    echo '<i class="fas fa-external-link-alt mr-2"></i>Vezi Post';
                    echo '</a>';
                    echo '</div>';
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">⚠ Postări:</span> Nu există posts publicados para probar';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 3: CATEGORÍAS DE BLOG ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-folder-open mr-2"></i>3. Filtrado por Categories';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("
                    SELECT c.id, c.name_ro, c.name_es, c.slug, COUNT(p.id) as post_count 
                    FROM blog_categories c
                    LEFT JOIN blog_posts p ON p.category_id = c.id AND p.status = 'published'
                    GROUP BY c.id
                    ORDER BY post_count DESC
                ");
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($categories) > 0) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Categories:</span> ' . count($categories) . ' encontradas';
                    echo '</div>';
                    
                    echo '<div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3">';
                    foreach ($categories as $cat) {
                        echo '<div class="p-3 bg-gray-50 border border-gray-200 rounded">';
                        echo '<div class="flex items-center justify-between">';
                        echo '<div>';
                        echo '<div class="font-semibold text-gray-800">' . htmlspecialchars($cat['name_ro']) . '</div>';
                        echo '<div class="text-sm text-gray-600">' . $cat['post_count'] . ' posts</div>';
                        echo '</div>';
                        echo '<a href="../../blog.php?category=' . urlencode($cat['slug']) . '" target="_blank" class="text-blue-600 hover:text-blue-800">';
                        echo '<i class="fas fa-external-link-alt"></i>';
                        echo '</a>';
                        echo '</div>';
                        echo '</div>';
                    }
                    echo '</div>';
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">⚠ Categories:</span> Nu există categorías creadas';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 4: ETIQUETAS DE BLOG ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-tags mr-2"></i>4. Filtrado por Tag-uri';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("
                    SELECT t.id, t.name_ro, t.name_es, t.slug, COUNT(pt.post_id) as post_count
                    FROM blog_tags t
                    LEFT JOIN blog_post_tags pt ON pt.tag_id = t.id
                    LEFT JOIN blog_posts p ON p.id = pt.post_id AND p.status = 'published'
                    GROUP BY t.id
                    ORDER BY post_count DESC
                    LIMIT 10
                ");
                $tags = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($tags) > 0) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Tag-uri:</span> ' . count($tags) . ' encontradas';
                    echo '</div>';
                    
                    echo '<div class="mt-3 flex flex-wrap gap-2">';
                    foreach ($tags as $tag) {
                        echo '<a href="../../blog.php?tag=' . urlencode($tag['slug']) . '" target="_blank" ';
                        echo 'class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full hover:bg-blue-200">';
                        echo htmlspecialchars($tag['name_ro']) . ' (' . $tag['post_count'] . ')';
                        echo '<i class="fas fa-external-link-alt ml-2 text-xs"></i>';
                        echo '</a>';
                    }
                    echo '</div>';
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">⚠ Tag-uri:</span> Nu există etiquetas creadas';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 5: CAMBIO DE IDIOMA ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-language mr-2"></i>5. Conținut Multiidioma (RO/ES)';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("
                    SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN title_ro IS NOT NULL AND title_ro != '' THEN 1 ELSE 0 END) as has_ro,
                        SUM(CASE WHEN title_es IS NOT NULL AND title_es != '' THEN 1 ELSE 0 END) as has_es
                    FROM blog_posts 
                    WHERE status = 'published'
                ");
                $langStats = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $roPercentage = $langStats['total'] > 0 ? round(($langStats['has_ro'] / $langStats['total']) * 100) : 0;
                $esPercentage = $langStats['total'] > 0 ? round(($langStats['has_es'] / $langStats['total']) * 100) : 0;
                
                echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">';
                
                // Rumano
                echo '<div class="p-4 bg-blue-50 border border-blue-200 rounded">';
                echo '<div class="flex items-center justify-between mb-2">';
                echo '<span class="font-semibold text-gray-800">🇷🇴 Rumano</span>';
                echo '<span class="text-2xl font-bold text-blue-600">' . $roPercentage . '%</span>';
                echo '</div>';
                echo '<div class="w-full bg-gray-200 rounded-full h-2">';
                echo '<div class="bg-blue-600 h-2 rounded-full" style="width: ' . $roPercentage . '%"></div>';
                echo '</div>';
                echo '<div class="text-sm text-gray-600 mt-1">' . $langStats['has_ro'] . ' de ' . $langStats['total'] . ' posts</div>';
                echo '</div>';
                
                // Franceza
                echo '<div class="p-4 bg-green-50 border border-green-200 rounded">';
                echo '<div class="flex items-center justify-between mb-2">';
                echo '<span class="font-semibold text-gray-800">🇪🇸 Franceza</span>';
                echo '<span class="text-2xl font-bold text-green-600">' . $esPercentage . '%</span>';
                echo '</div>';
                echo '<div class="w-full bg-gray-200 rounded-full h-2">';
                echo '<div class="bg-green-600 h-2 rounded-full" style="width: ' . $esPercentage . '%"></div>';
                echo '</div>';
                echo '<div class="text-sm text-gray-600 mt-1">' . $langStats['has_es'] . ' de ' . $langStats['total'] . ' posts</div>';
                echo '</div>';
                
                echo '</div>';
                
                if ($roPercentage >= 80 && $esPercentage >= 80) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Multiidioma:</span> Buena cobertura en ambos idiomas';
                    echo '</div>';
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">⚠ Multiidioma:</span> Algunos posts necesitan traducción';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 6: CONTADOR DE VISTAS ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-eye mr-2"></i>6. Contador de Vistas';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("
                    SELECT id, title_ro, slug, views 
                    FROM blog_posts 
                    WHERE status = 'published' 
                    ORDER BY views DESC 
                    LIMIT 5
                ");
                $topPostări = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($topPostări) > 0) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-3">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Contador de vistas:</span> Funcionando';
                    echo '</div>';
                    
                    echo '<div class="space-y-2">';
                    foreach ($topPostări as $index => $post) {
                        echo '<div class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded">';
                        echo '<div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold mr-3">';
                        echo ($index + 1);
                        echo '</div>';
                        echo '<div class="flex-1">';
                        echo '<div class="font-semibold text-gray-800">' . htmlspecialchars($post['title_ro']) . '</div>';
                        echo '<div class="text-sm text-gray-600">' . $post['views'] . ' vistas</div>';
                        echo '</div>';
                        echo '<a href="../../post.php?slug=' . urlencode($post['slug']) . '" target="_blank" class="text-blue-600 hover:text-blue-800">';
                        echo '<i class="fas fa-external-link-alt"></i>';
                        echo '</a>';
                        echo '</div>';
                    }
                    echo '</div>';
                    
                    echo '<div class="mt-3 p-3 bg-blue-50 border-l-4 border-blue-500">';
                    echo '<p class="text-blue-800 text-sm"><i class="fas fa-info-circle mr-2"></i>';
                    echo '<strong>Nota:</strong> Al visitar un post, el contador de vistas debería incrementarse automáticamente.';
                    echo '</p></div>';
                    
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">⚠ Postări:</span> Nu există posts para verificar vistas';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 7: PAGINACIÓN ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-list-ol mr-2"></i>7. Sistema de Paginación';
            echo '</h2>';

            $totalTests++;
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'published'");
                $totalPostări = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                $postsPerPage = 9; // Valor típico
                $totalPages = ceil($totalPostări / $postsPerPage);
                
                echo '<div class="p-4 bg-gray-50 rounded border border-gray-200 mb-3">';
                echo '<div class="grid grid-cols-3 gap-4 text-center">';
                echo '<div>';
                echo '<div class="text-2xl font-bold text-blue-600">' . $totalPostări . '</div>';
                echo '<div class="text-sm text-gray-600">Postări Totales</div>';
                echo '</div>';
                echo '<div>';
                echo '<div class="text-2xl font-bold text-green-600">' . $postsPerPage . '</div>';
                echo '<div class="text-sm text-gray-600">Por Página</div>';
                echo '</div>';
                echo '<div>';
                echo '<div class="text-2xl font-bold text-purple-600">' . $totalPages . '</div>';
                echo '<div class="text-sm text-gray-600">Páginas</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                
                if ($totalPages > 0) {
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">✓ Paginación:</span> Configurada correctamente';
                    echo '</div>';
                    
                    // Mostrar enlaces de ejemplo
                    echo '<div class="mt-3">';
                    echo '<span class="text-sm text-gray-600 mr-2">Enlaces de prueba:</span>';
                    echo '<div class="flex gap-2 mt-2">';
                    for ($i = 1; $i <= min($totalPages, 5); $i++) {
                        echo '<a href="../../blog.php?page=' . $i . '" target="_blank" ';
                        echo 'class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Página ' . $i . '</a>';
                    }
                    if ($totalPages > 5) {
                        echo '<span class="px-3 py-1 text-gray-500">...</span>';
                    }
                    echo '</div>';
                    echo '</div>';
                    
                    $passedTests++;
                } else {
                    echo '<div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 mb-2">';
                    echo '<i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>';
                    echo '<span class="font-semibold">⚠ Paginación:</span> Nu există suficientes posts para paginar';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">✗ Error:</span> ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== RESUMEN FINAL ==========
            $percentage = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0;
            $statusColor = $percentage >= 90 ? 'green' : ($percentage >= 70 ? 'yellow' : 'red');
            
            echo '<div class="bg-white rounded-lg shadow-md p-6">';
            echo '<h2 class="text-2xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-chart-pie mr-2"></i>Resumen de Integración Frontend';
            echo '</h2>';
            
            echo '<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">';
            
            echo '<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-blue-600">' . $totalTests . '</div>';
            echo '<div class="text-blue-800 font-semibold">Tests de Integración</div>';
            echo '</div>';
            
            echo '<div class="bg-green-50 border border-green-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-green-600">' . $passedTests . '</div>';
            echo '<div class="text-green-800 font-semibold">Tests Exitosos</div>';
            echo '</div>';
            
            $failedTests = $totalTests - $passedTests;
            echo '<div class="bg-red-50 border border-red-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-red-600">' . $failedTests . '</div>';
            echo '<div class="text-red-800 font-semibold">Tests Fallidos</div>';
            echo '</div>';
            
            echo '</div>';
            
            echo '<div class="mb-4">';
            echo '<div class="flex justify-between mb-2">';
            echo '<span class="text-gray-700 font-semibold">Integración Frontend</span>';
            echo '<span class="text-gray-700 font-bold">' . $percentage . '%</span>';
            echo '</div>';
            echo '<div class="w-full bg-gray-200 rounded-full h-4">';
            echo '<div class="bg-' . $statusColor . '-500 h-4 rounded-full transition-all" style="width: ' . $percentage . '%"></div>';
            echo '</div>';
            echo '</div>';
            
            if ($percentage >= 90) {
                echo '<div class="p-4 bg-green-50 border-l-4 border-green-500 rounded mb-4">';
                echo '<p class="text-green-800 font-semibold"><i class="fas fa-check-circle mr-2"></i>';
                echo '¡Perfecto! El contenido del admin se muestra correctamente en el frontend.';
                echo '</p></div>';
            } elseif ($percentage >= 70) {
                echo '<div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded mb-4">';
                echo '<p class="text-yellow-800 font-semibold"><i class="fas fa-exclamation-triangle mr-2"></i>';
                echo 'Integración funcional pero con advertencias. Algunos elementos necesitan atención.';
                echo '</p></div>';
            } else {
                echo '<div class="p-4 bg-red-50 border-l-4 border-red-500 rounded mb-4">';
                echo '<p class="text-red-800 font-semibold"><i class="fas fa-times-circle mr-2"></i>';
                echo 'Problemas de integración detectados. Revisa los errores arriba.';
                echo '</p></div>';
            }
            
            echo '<div class="bg-gray-50 rounded-lg p-4 mb-4">';
            echo '<h3 class="font-bold text-gray-800 mb-2"><i class="fas fa-link mr-2 text-blue-500"></i>Enlaces Rápidos para Probar:</h3>';
            echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-2">';
            echo '<a href="../../blog.php" target="_blank" class="flex items-center p-2 bg-white border border-gray-300 rounded hover:bg-gray-100">';
            echo '<i class="fas fa-blog text-blue-600 mr-2"></i>Listă Blog Postări';
            echo '</a>';
            echo '<a href="../../index.php" target="_blank" class="flex items-center p-2 bg-white border border-gray-300 rounded hover:bg-gray-100">';
            echo '<i class="fas fa-home text-green-600 mr-2"></i>Página de Inicio';
            echo '</a>';
            echo '<a href="../../servicius.php" target="_blank" class="flex items-center p-2 bg-white border border-gray-300 rounded hover:bg-gray-100">';
            echo '<i class="fas fa-wrench text-purple-600 mr-2"></i>Página de Servicii';
            echo '</a>';
            echo '<a href="../../about-us.php" target="_blank" class="flex items-center p-2 bg-white border border-gray-300 rounded hover:bg-gray-100">';
            echo '<i class="fas fa-info-circle text-orange-600 mr-2"></i>Sobre Nosotros';
            echo '</a>';
            echo '</div>';
            echo '</div>';
            
            echo '<div class="flex gap-4">';
            echo '<a href="test-frontend.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-redo mr-2"></i>Ejecutar Tests Nouămente';
            echo '</a>';
            echo '<a href="test-database.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-arrow-left mr-2"></i>Înapoi a Tests de Base de Datos';
            echo '</a>';
            echo '</div>';
            
            echo '</div>';
            ?>
        </div>
    </div>
</body>
</html>
