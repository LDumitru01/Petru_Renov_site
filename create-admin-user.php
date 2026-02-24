<?php
/**
 * Script pentru crearea primului utilizator admin
 * Rulează o singură dată pentru a crea user-ul admin
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/paths.php';

echo "<h2>Creare Utilizator Admin pentru Petru Renov</h2>";

try {
    $conn = get_db_connection();
    
    if (!$conn) {
        die("❌ Eroare: Nu se poate conecta la baza de date!<br>");
    }
    
    echo "✓ Conectat la baza de date<br><br>";
    
    // Verifică dacă tabela users există
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    
    if ($result->num_rows == 0) {
        echo "📋 Tabela 'users' nu există. O creăm...<br>";
        
        $sql_create = "CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            role VARCHAR(20) DEFAULT 'admin',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql_create)) {
            echo "✓ Tabela 'users' creată cu succes!<br><br>";
        } else {
            die("❌ Eroare la crearea tabelei: " . $conn->error);
        }
    } else {
        echo "✓ Tabela 'users' deja există<br><br>";
    }
    
    // Verifică dacă există deja user admin
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $admin_username = 'admin';
    $stmt->bind_param("s", $admin_username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "⚠ User 'admin' deja există în baza de date!<br>";
        echo "Dacă vrei să resetezi parola, șterge user-ul manual din BD și rulează din nou scriptul.<br>";
    } else {
        // Creează noul user
        $username = 'admin';
        $password = 'admin123';
        $email = 'admin@petrurenov.be';
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash, email, role) VALUES (?, ?, ?, 'admin')");
        $stmt->bind_param("sss", $username, $password_hash, $email);
        
        if ($stmt->execute()) {
            echo "<div style='background: #d4edda; padding: 20px; border: 1px solid #c3e6cb; margin: 20px 0;'>";
            echo "<h3 style='color: #155724; margin: 0 0 10px 0;'>✅ Utilizator Admin Creat cu Succes!</h3>";
            echo "<p style='margin: 5px 0;'><strong>Username:</strong> admin</p>";
            echo "<p style='margin: 5px 0;'><strong>Password:</strong> admin123</p>";
            echo "<p style='margin: 5px 0;'><strong>Email:</strong> admin@petrurenov.be</p>";
            echo "</div>";
            
            echo "<p>🔗 <a href='" . htmlspecialchars(base_url('admin/login.php')) . "' style='color: #007bff; font-weight: bold;'>Mergi la Login Panel →</a></p>";
        } else {
            echo "❌ Eroare la crearea user-ului: " . $stmt->error . "<br>";
        }
        
        $stmt->close();
    }
    
    $conn->close();
    
} catch (Exception $e) {
    die("❌ Eroare: " . $e->getMessage());
}

echo "<br><hr><br>";
echo "<p><strong>⚠ IMPORTANT:</strong> După ce ai creat user-ul, șterge acest script pentru securitate!</p>";
echo "<p>Poți șterge fișierul: <code>create-admin-user.php</code></p>";
?>
