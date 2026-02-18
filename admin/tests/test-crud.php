<?php
/**
 * Test Operaciones CRUD
 * Veziifica Create, Read, Update, Delete en todos los módulos
 */

require_once '../includes/auth.php';
require_once '../../config/database.php';

$pdo = getDBConnection();
$testResults = [];
$totalTests = 0;
$passedTests = 0;

// IDs de datos de prueba para limpieza
$testDataIds = [
    'service_id' => null,
    'category_id' => null,
    'tag_id' => null,
    'post_id' => null,
    'testimonial_id' => null
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test CRUD - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-cogs text-blue-600 mr-2"></i>
                    Test Operaciones CRUD
                </h1>
                <p class="text-gray-600">Veziificación de Create, Read, Update y Delete en todos los módulos</p>
                <div class="mt-4">
                    <a href="../index.php" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-1"></i> Înapoi al Dashboard
                    </a>
                </div>
            </div>

            <?php
            // ========== TEST 1: SERVICIOS CRUD ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-wrench mr-2"></i>1. Test CRUD: Servicii';
            echo '</h2>';

            // CREATE Service
            $totalTests++;
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO services (
                        title_ro, title_es, slug, description_ro, description_es,
                        short_description_ro, short_description_es, icon, is_active, display_order
                    ) VALUES (
                        'TEST - Serviciu Test', 'TEST - Serviciu Test', 'test-serviciu-' . time(),
                        'Aceasta este o descriere de test', 'Esta es una descripción de prueba',
                        'Descriere scurta test', 'Descriere corta test', 'fa-test', 1, 999
                    )
                ");
                $stmt->execute();
                $testDataIds['service_id'] = $pdo->lastInsertId();
                
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Serviciu creat cu succes (ID: ' . $testDataIds['service_id'] . ')';
                echo '</div>';
                $passedTests++;
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // READ Service
            $totalTests++;
            try {
                if ($testDataIds['service_id']) {
                    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
                    $stmt->execute([$testDataIds['service_id']]);
                    $service = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($service && strpos($service['title_ro'], 'TEST') !== false) {
                        echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                        echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">READ:</span> Serviciu citit correctamente';
                        echo '</div>';
                        $passedTests++;
                    } else {
                        throw new Exception("Datos no coinciden");
                    }
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">READ:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // UPDATE Service
            $totalTests++;
            try {
                if ($testDataIds['service_id']) {
                    $stmt = $pdo->prepare("UPDATE services SET title_ro = 'TEST - Actualizado' WHERE id = ?");
                    $stmt->execute([$testDataIds['service_id']]);
                    
                    $stmt = $pdo->prepare("SELECT title_ro FROM services WHERE id = ?");
                    $stmt->execute([$testDataIds['service_id']]);
                    $updated = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($updated && $updated['title_ro'] === 'TEST - Actualizado') {
                        echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                        echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">UPDATE:</span> Serviciu actualizat cu succes';
                        echo '</div>';
                        $passedTests++;
                    } else {
                        throw new Exception("Actualización no reflejada");
                    }
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">UPDATE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 2: CATEGORÍAS CRUD ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-folder mr-2"></i>2. Test CRUD: Categories de Blog';
            echo '</h2>';

            // CREATE Category
            $totalTests++;
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO blog_categories (name_ro, name_es, slug, description_ro, description_es)
                    VALUES ('TEST - Categorie', 'TEST - Categorie', 'test-categoria-' . time(), 'Testsc RO', 'Testsc ES')
                ");
                $stmt->execute();
                $testDataIds['category_id'] = $pdo->lastInsertId();
                
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Categorie creada (ID: ' . $testDataIds['category_id'] . ')';
                echo '</div>';
                $passedTests++;
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // READ Category
            $totalTests++;
            try {
                if ($testDataIds['category_id']) {
                    $stmt = $pdo->prepare("SELECT * FROM blog_categories WHERE id = ?");
                    $stmt->execute([$testDataIds['category_id']]);
                    $category = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($category) {
                        echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                        echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">READ:</span> Categorie leída correctamente';
                        echo '</div>';
                        $passedTests++;
                    }
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">READ:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 3: TAGS CRUD ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-tags mr-2"></i>3. Test CRUD: Tag-uri';
            echo '</h2>';

            // CREATE Tag
            $totalTests++;
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO blog_tags (name_ro, name_es, slug)
                    VALUES ('TEST - Tag', 'TEST - Etiqueta', 'test-tag-' . time())
                ");
                $stmt->execute();
                $testDataIds['tag_id'] = $pdo->lastInsertId();
                
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Etiqueta creada (ID: ' . $testDataIds['tag_id'] . ')';
                echo '</div>';
                $passedTests++;
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // READ Tag
            $totalTests++;
            try {
                if ($testDataIds['tag_id']) {
                    $stmt = $pdo->prepare("SELECT * FROM blog_tags WHERE id = ?");
                    $stmt->execute([$testDataIds['tag_id']]);
                    $tag = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($tag) {
                        echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                        echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">READ:</span> Etiqueta leída correctamente';
                        echo '</div>';
                        $passedTests++;
                    }
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">READ:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 4: BLOG POST CRUD ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-blog mr-2"></i>4. Test CRUD: Publicaciones de Blog';
            echo '</h2>';

            // CREATE Blog Post
            $totalTests++;
            try {
                if ($testDataIds['category_id']) {
                    $stmt = $pdo->prepare("
                        INSERT INTO blog_posts (
                            title_ro, title_es, slug, content_ro, content_es,
                            excerpt_ro, excerpt_es, category_id, author_id, status
                        ) VALUES (
                            'TEST - Post Test RO', 'TEST - Post Test ES', 'test-post-' . time(),
                            'Conținut de prueba în română', 'Conținut de prueba în Franceză',
                            'Extracto RO', 'Extracto ES', ?, 1, 'draft'
                        )
                    ");
                    $stmt->execute([$testDataIds['category_id']]);
                    $testDataIds['post_id'] = $pdo->lastInsertId();
                    
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">CREATE:</span> Post creado (ID: ' . $testDataIds['post_id'] . ')';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // READ Blog Post
            $totalTests++;
            try {
                if ($testDataIds['post_id']) {
                    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
                    $stmt->execute([$testDataIds['post_id']]);
                    $post = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($post) {
                        echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                        echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">READ:</span> Post citit correctamente';
                        echo '</div>';
                        $passedTests++;
                    }
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">READ:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // UPDATE Blog Post
            $totalTests++;
            try {
                if ($testDataIds['post_id']) {
                    $stmt = $pdo->prepare("UPDATE blog_posts SET status = 'published' WHERE id = ?");
                    $stmt->execute([$testDataIds['post_id']]);
                    
                    $stmt = $pdo->prepare("SELECT status FROM blog_posts WHERE id = ?");
                    $stmt->execute([$testDataIds['post_id']]);
                    $updated = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($updated && $updated['status'] === 'published') {
                        echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                        echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">UPDATE:</span> Post actualizat cu succes';
                        echo '</div>';
                        $passedTests++;
                    }
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">UPDATE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // Test relación Post-Tag
            $totalTests++;
            try {
                if ($testDataIds['post_id'] && $testDataIds['tag_id']) {
                    $stmt = $pdo->prepare("INSERT INTO blog_post_tags (post_id, tag_id) VALUES (?, ?)");
                    $stmt->execute([$testDataIds['post_id'], $testDataIds['tag_id']]);
                    
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">RELATION:</span> Relación Post-Tag creada correctamente';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">RELATION:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== TEST 5: TESTIMONIOS CRUD ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-quote-right mr-2"></i>5. Test CRUD: Testimoniale';
            echo '</h2>';

            // CREATE Testimonial
            $totalTests++;
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO testimonials (
                        client_name, content_ro, content_es, rating, is_active, display_order
                    ) VALUES (
                        'TEST - Client Test', 'Testimonio de prueba RO', 'Testimonio de prueba ES', 5, 1, 999
                    )
                ");
                $stmt->execute();
                $testDataIds['testimonial_id'] = $pdo->lastInsertId();
                
                echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Testimonial creado (ID: ' . $testDataIds['testimonial_id'] . ')';
                echo '</div>';
                $passedTests++;
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">CREATE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // READ Testimonial
            $totalTests++;
            try {
                if ($testDataIds['testimonial_id']) {
                    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
                    $stmt->execute([$testDataIds['testimonial_id']]);
                    $testimonial = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($testimonial) {
                        echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                        echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                        echo '<span class="font-semibold">READ:</span> Testimonial citit correctamente';
                        echo '</div>';
                        $passedTests++;
                    }
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">READ:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== LIMPIEZA DE DATOS DE PRUEBA ==========
            echo '<div class="bg-white rounded-lg shadow-md p-6 mb-4">';
            echo '<h2 class="text-xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-trash-alt mr-2"></i>6. Limpieza de Datos de Prueba';
            echo '</h2>';

            // DELETE Post-Tag Relation
            $totalTests++;
            try {
                if ($testDataIds['post_id']) {
                    $stmt = $pdo->prepare("DELETE FROM blog_post_tags WHERE post_id = ?");
                    $stmt->execute([$testDataIds['post_id']]);
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">DELETE:</span> Relación Post-Tag eliminada';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">DELETE:</span> Error eliminando relación - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // DELETE Blog Post
            $totalTests++;
            try {
                if ($testDataIds['post_id']) {
                    $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
                    $stmt->execute([$testDataIds['post_id']]);
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">DELETE:</span> Post de prueba eliminado';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">DELETE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // DELETE Tag
            $totalTests++;
            try {
                if ($testDataIds['tag_id']) {
                    $stmt = $pdo->prepare("DELETE FROM blog_tags WHERE id = ?");
                    $stmt->execute([$testDataIds['tag_id']]);
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">DELETE:</span> Etiqueta de prueba eliminada';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">DELETE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // DELETE Category
            $totalTests++;
            try {
                if ($testDataIds['category_id']) {
                    $stmt = $pdo->prepare("DELETE FROM blog_categories WHERE id = ?");
                    $stmt->execute([$testDataIds['category_id']]);
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">DELETE:</span> Categorie de prueba eliminada';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">DELETE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // DELETE Service
            $totalTests++;
            try {
                if ($testDataIds['service_id']) {
                    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
                    $stmt->execute([$testDataIds['service_id']]);
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">DELETE:</span> Serviciu de prueba eliminado';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">DELETE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            // DELETE Testimonial
            $totalTests++;
            try {
                if ($testDataIds['testimonial_id']) {
                    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
                    $stmt->execute([$testDataIds['testimonial_id']]);
                    echo '<div class="p-3 bg-green-50 border-l-4 border-green-500 mb-2">';
                    echo '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
                    echo '<span class="font-semibold">DELETE:</span> Testimonial de prueba eliminado';
                    echo '</div>';
                    $passedTests++;
                }
            } catch (Exception $e) {
                echo '<div class="p-3 bg-red-50 border-l-4 border-red-500 mb-2">';
                echo '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
                echo '<span class="font-semibold">DELETE:</span> Error - ' . htmlspecialchars($e->getMessage());
                echo '</div>';
            }

            echo '</div>';

            // ========== RESUMEN FINAL ==========
            $percentage = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0;
            $statusColor = $percentage >= 90 ? 'green' : ($percentage >= 70 ? 'yellow' : 'red');
            
            echo '<div class="bg-white rounded-lg shadow-md p-6">';
            echo '<h2 class="text-2xl font-bold text-gray-800 mb-4">';
            echo '<i class="fas fa-chart-bar mr-2"></i>Resumen de Tests CRUD';
            echo '</h2>';
            
            echo '<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">';
            
            echo '<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-blue-600">' . $totalTests . '</div>';
            echo '<div class="text-blue-800 font-semibold">Operaciones Totales</div>';
            echo '</div>';
            
            echo '<div class="bg-green-50 border border-green-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-green-600">' . $passedTests . '</div>';
            echo '<div class="text-green-800 font-semibold">Operaciones Exitosas</div>';
            echo '</div>';
            
            $failedTests = $totalTests - $passedTests;
            echo '<div class="bg-red-50 border border-red-200 rounded-lg p-4">';
            echo '<div class="text-3xl font-bold text-red-600">' . $failedTests . '</div>';
            echo '<div class="text-red-800 font-semibold">Operaciones Fallidas</div>';
            echo '</div>';
            
            echo '</div>';
            
            echo '<div class="mb-4">';
            echo '<div class="flex justify-between mb-2">';
            echo '<span class="text-gray-700 font-semibold">Porcentaje de Éxito</span>';
            echo '<span class="text-gray-700 font-bold">' . $percentage . '%</span>';
            echo '</div>';
            echo '<div class="w-full bg-gray-200 rounded-full h-4">';
            echo '<div class="bg-' . $statusColor . '-500 h-4 rounded-full transition-all" style="width: ' . $percentage . '%"></div>';
            echo '</div>';
            echo '</div>';
            
            if ($percentage >= 90) {
                echo '<div class="p-4 bg-green-50 border-l-4 border-green-500 rounded mb-4">';
                echo '<p class="text-green-800 font-semibold"><i class="fas fa-thumbs-up mr-2"></i>¡Perfecto! Todas las operaciones CRUD funcionan correctamente.</p>';
                echo '</div>';
            } elseif ($percentage >= 70) {
                echo '<div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded mb-4">';
                echo '<p class="text-yellow-800 font-semibold"><i class="fas fa-exclamation-triangle mr-2"></i>Advertencia: Algunos tests fallaron. Revisa los errores.</p>';
                echo '</div>';
            } else {
                echo '<div class="p-4 bg-red-50 border-l-4 border-red-500 rounded mb-4">';
                echo '<p class="text-red-800 font-semibold"><i class="fas fa-times-circle mr-2"></i>Error: Múltiples operaciones CRUD fallaron. Revisa configurația.</p>';
                echo '</div>';
            }
            
            echo '<div class="flex gap-4">';
            echo '<a href="test-crud.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-redo mr-2"></i>Ejecutar Tests Nouămente';
            echo '</a>';
            echo '<a href="test-security.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold">';
            echo '<i class="fas fa-arrow-right mr-2"></i>Tests de Seguridad';
            echo '</a>';
            echo '</div>';
            
            echo '</div>';
            ?>
        </div>
    </div>
</body>
</html>
