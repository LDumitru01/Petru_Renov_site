<?php
/**
 * Script pentru resetarea parolei utilizatorului admin
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/paths.php';

echo "<h2>Resetare Parolă Admin - Petru Renov</h2>";

try {
    $conn = get_pdo_connection();
    
    if (!$conn) {
        die("❌ Eroare: Nu se poate conecta la baza de date!<br>");
    }
    
    echo "✓ Conectat la baza de date<br><br>";
    
    // Noua parolă
    $username = 'admin';
    $new_password = 'admin123';
    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Verifică dacă utilizatorul există
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo "❌ User 'admin' nu există în baza de date!<br>";
        echo "Rulează create-admin-user.php pentru a crea user-ul.<br>";
    } else {
        // Actualizează parola
        $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
        $stmt->execute([$new_password_hash, $username]);
        
        echo "<div style='background: #d4edda; padding: 20px; border: 1px solid #c3e6cb; margin: 20px 0;'>";
        echo "<h3 style='color: #155724; margin: 0 0 10px 0;'>✅ Parolă Resetată cu Succes!</h3>";
        echo "<p style='margin: 5px 0;'><strong>Username:</strong> admin</p>";
        echo "<p style='margin: 5px 0;'><strong>Noua Parolă:</strong> admin123</p>";
        echo "</div>";
        
        echo "<p>🔗 <a href='" . htmlspecialchars(base_url('admin/login.php')) . "' style='color: #007bff; font-weight: bold;'>Mergi la Login →</a></p>";
    }
    
} catch (Exception $e) {
    die("❌ Eroare: " . $e->getMessage());
}

echo "<br><hr><br>";
echo "<p><strong>⚠ IMPORTANT:</strong> Șterge acest script după utilizare pentru securitate!</p>";
?>
