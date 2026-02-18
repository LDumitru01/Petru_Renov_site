<?php
/**
 * Script de testare pentru inserarea serviciilor
 * Verifică conexiunea la baza de date și structura tabelului
 */

require_once __DIR__ . '/../../config/database.php';

echo "<h2>Test Inserare Serviciu</h2>";
echo "<pre>";

// 1. Test conexiune
echo "1. Testare conexiune la baza de date...\n";
try {
    $conn = get_pdo_connection();
    if ($conn) {
        echo "✓ Conexiune reușită\n\n";
    } else {
        echo "✗ Conexiune eșuată\n";
        exit;
    }
} catch (Exception $e) {
    echo "✗ Eroare conexiune: " . $e->getMessage() . "\n";
    exit;
}

// 2. Verifică structura tabelului
echo "2. Verificare structură tabel 'servicii'...\n";
try {
    $stmt = $conn->query("DESCRIBE servicii");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Coloane în tabel:\n";
    foreach ($columns as $col) {
        echo "  - {$col['Field']} ({$col['Type']}) " . 
             ($col['Null'] == 'NO' ? 'NOT NULL' : 'NULL') . 
             ($col['Default'] !== null ? " DEFAULT {$col['Default']}" : "") . "\n";
    }
    echo "\n";
} catch (PDOException $e) {
    echo "✗ Eroare la verificare structură: " . $e->getMessage() . "\n";
    exit;
}

// 3. Test inserare de probă
echo "3. Test inserare serviciu de probă...\n";
try {
    $test_data = [
        'titlu_es' => 'Test Service ' . time(),
        'slug' => 'test-service-' . time(),
        'descriere_scurta' => 'Aceasta este o descriere scurtă de test',
        'descriere_completa' => 'Aceasta este o descriere completă de test',
        'imagine' => '',
        'icon_svg' => '<path d="M10 10"></path>',
        'culoare_gradient_1' => '#1F1F1F',
        'culoare_gradient_2' => '#242424',
        'activ' => 1,
        'ordine' => 0,
        'is_principal' => 0
    ];
    
    $stmt = $conn->prepare("
        INSERT INTO servicii (titlu_es, slug, descriere_scurta, descriere_completa, imagine, icon_svg, 
                             culoare_gradient_1, culoare_gradient_2, activ, ordine, is_principal)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        $test_data['titlu_es'],
        $test_data['slug'],
        $test_data['descriere_scurta'],
        $test_data['descriere_completa'],
        $test_data['imagine'],
        $test_data['icon_svg'],
        $test_data['culoare_gradient_1'],
        $test_data['culoare_gradient_2'],
        $test_data['activ'],
        $test_data['ordine'],
        $test_data['is_principal']
    ]);
    
    if ($result) {
        $insert_id = $conn->lastInsertId();
        echo "✓ Inserare reușită! ID nou: {$insert_id}\n\n";
        
        // Ștergem înregistrarea de test
        $stmt = $conn->prepare("DELETE FROM servicii WHERE id = ?");
        $stmt->execute([$insert_id]);
        echo "✓ Înregistrare de test ștearsă\n";
    } else {
        echo "✗ Inserare eșuată\n";
    }
    
} catch (PDOException $e) {
    echo "✗ Eroare la inserare: " . $e->getMessage() . "\n";
    echo "Cod eroare: " . $e->getCode() . "\n";
}

// 4. Verifică permisiunile pe directorul de upload
echo "\n4. Verificare permisiuni director upload...\n";
$upload_dir = __DIR__ . '/../../assets/images/upload/services/';
echo "Director: $upload_dir\n";

if (file_exists($upload_dir)) {
    echo "✓ Directorul există\n";
    if (is_writable($upload_dir)) {
        echo "✓ Directorul este writable\n";
    } else {
        echo "✗ Directorul NU este writable - aceasta poate cauza probleme la upload!\n";
        echo "  Permisiuni actuale: " . substr(sprintf('%o', fileperms($upload_dir)), -4) . "\n";
    }
} else {
    echo "✗ Directorul NU există\n";
    echo "  Încercare de creare...\n";
    if (mkdir($upload_dir, 0777, true)) {
        echo "✓ Director creat cu succes\n";
    } else {
        echo "✗ Eroare la crearea directorului\n";
    }
}

// 5. Verifică setările PHP pentru upload
echo "\n5. Verificare setări PHP pentru upload...\n";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
echo "post_max_size: " . ini_get('post_max_size') . "\n";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "\n";
echo "file_uploads: " . (ini_get('file_uploads') ? 'Activat' : 'Dezactivat') . "\n";

echo "\n";
echo "=====================================\n";
echo "Test completat!\n";
echo "=====================================\n";
echo "</pre>";

echo "<p><a href='adauga.php'>← Înapoi la Adaugă Serviciu</a></p>";
?>
