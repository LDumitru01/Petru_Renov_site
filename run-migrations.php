<?php
/**
 * Script pentru rularea migrațiilor bazei de date
 * Aceasta creează toate tabelele necesare pentru blog și categorii
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/paths.php';

echo "<h2>Rulare Migrații Bază de Date - Petru Renov</h2>";
echo "<p>Se creează tabelele pentru blog, categorii, tags și media...</p><br>";

try {
    $conn = get_db_connection();
    
    if (!$conn) {
        die("❌ Eroare: Nu se poate conecta la baza de date!<br>");
    }
    
    echo "✓ Conectat la baza de date<br><br>";
    
    // Citește fișierul SQL
    $sql_file = __DIR__ . '/admin/database/migrations.sql';
    
    if (!file_exists($sql_file)) {
        die("❌ Eroare: Fișierul migrations.sql nu există!<br>");
    }
    
    $sql = file_get_contents($sql_file);
    
    if ($sql === false) {
        die("❌ Eroare: Nu se poate citi fișierul migrations.sql!<br>");
    }
    
    echo "✓ Fișier migrations.sql citit cu succes<br><br>";
    
    // Separă comenzile SQL (elimină comentariile și împarte după ;)
    $sql = preg_replace('/--.*$/m', '', $sql); // Elimină comentariile
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt);
        }
    );
    
    echo "📋 Execuție comenzi SQL...<br><br>";
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($statements as $statement) {
        if (empty(trim($statement))) {
            continue;
        }
        
        try {
            $conn->query($statement);
            $success_count++;
            
            // Detectează tipul de comandă
            if (stripos($statement, 'CREATE TABLE') !== false) {
                preg_match('/CREATE TABLE (\w+)/i', $statement, $matches);
                if (isset($matches[1])) {
                    echo " ✓ Tabel <strong>{$matches[1]}</strong> creat<br>";
                }
            } elseif (stripos($statement, 'INSERT INTO') !== false) {
                preg_match('/INSERT INTO (\w+)/i', $statement, $matches);
                if (isset($matches[1])) {
                    echo " ✓ Date inserate în <strong>{$matches[1]}</strong><br>";
                }
            } elseif (stripos($statement, 'DROP TABLE') !== false) {
                preg_match('/DROP TABLE IF EXISTS (\w+)/i', $statement, $matches);
                if (isset($matches[1])) {
                    echo " • Tabel <strong>{$matches[1]}</strong> șters (dacă exista)<br>";
                }
            }
        } catch (mysqli_sql_exception $e) {
            $error_count++;
            echo " ❌ Eroare: " . $e->getMessage() . "<br>";
        }
    }
    
    $conn->close();
    
    echo "<br><hr><br>";
    echo "<div style='background: #d4edda; padding: 20px; border: 1px solid #c3e6cb; margin: 20px 0;'>";
    echo "<h3 style='color: #155724; margin: 0 0 10px 0;'>✅ Migrații Executate cu Succes!</h3>";
    echo "<p style='margin: 5px 0;'><strong>Comenzi executate:</strong> $success_count</p>";
    if ($error_count > 0) {
        echo "<p style='margin: 5px 0; color: #721c24;'><strong>Erori:</strong> $error_count</p>";
    }
    echo "</div>";
    
    echo "<h3>Tabele Create:</h3>";
    echo "<ul>";
    echo "<li>✓ <strong>admin_users</strong> - Utilizatori admin</li>";
    echo "<li>✓ <strong>blog_categories</strong> - Categorii blog</li>";
    echo "<li>✓ <strong>blog_posts</strong> - Postări blog</li>";
    echo "<li>✓ <strong>blog_tags</strong> - Taguri blog</li>";
    echo "<li>✓ <strong>blog_post_tags</strong> - Relație postări-taguri</li>";
    echo "<li>✓ <strong>media_library</strong> - Bibliotecă media</li>";
    echo "</ul>";
    
    echo "<h3>Date Inițiale:</h3>";
    echo "<ul>";
    echo "<li>✓ Utilizator admin (username: admin, password: admin123)</li>";
    echo "<li>✓ 5 categorii exemple (Renovări, Gresie și Faianță, etc.)</li>";
    echo "<li>✓ 7 taguri exemple (DIY, Sfaturi, etc.)</li>";
    echo "</ul>";
    
    echo "<br><p>🔗 <a href='" . htmlspecialchars(base_url('admin/login.php')) . "' style='color: #007bff; font-weight: bold; font-size: 18px;'>Mergi la Panoul Admin →</a></p>";
    echo "<p>🔗 <a href='" . htmlspecialchars(base_url('admin/blog/categorii.php')) . "' style='color: #007bff; font-weight: bold;'>Vezi Categoriile →</a></p>";
    
} catch (Exception $e) {
    die("❌ Eroare: " . $e->getMessage());
}

echo "<br><hr><br>";
echo "<p><strong>⚠ IMPORTANT:</strong> Șterge acest script după utilizare pentru securitate!</p>";
?>
