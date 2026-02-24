<?php
/**
 * Run Migration: Add Timestamps to Users Table
 * Petru Renov - Admin Panel
 */

require_once __DIR__ . '/../../config/database.php';

echo "<h1>🔧 Rulare Migrație: Add Timestamps to Users</h1>";
echo "<hr>";

// Get database connection
$conn = get_db_connection();

if (!$conn) {
    die("<p style='color: red;'>❌ Eroare: Nu se poate conecta la baza de date!</p>");
}

echo "<p>✅ Conectat la baza de date cu succes</p>";

// Check if columns already exist
$check_created_at = $conn->query("SHOW COLUMNS FROM users LIKE 'created_at'");
$check_last_login = $conn->query("SHOW COLUMNS FROM users LIKE 'last_login'");

$created_at_exists = $check_created_at && $check_created_at->num_rows > 0;
$last_login_exists = $check_last_login && $check_last_login->num_rows > 0;

echo "<h2>Status Coloane:</h2>";
echo "<ul>";
echo "<li>created_at: " . ($created_at_exists ? "✅ Există deja" : "❌ Nu există") . "</li>";
echo "<li>last_login: " . ($last_login_exists ? "✅ Există deja" : "❌ Nu există") . "</li>";
echo "</ul>";

$changes_made = false;

// Add created_at column if doesn't exist
if (!$created_at_exists) {
    echo "<p>📝 Adăugare coloană <code>created_at</code>...</p>";
    $sql = "ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER email";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✅ Coloana created_at a fost adăugată cu succes!</p>";
        $changes_made = true;
    } else {
        echo "<p style='color: red;'>❌ Eroare la adăugarea created_at: " . $conn->error . "</p>";
    }
}

// Add last_login column if doesn't exist
if (!$last_login_exists) {
    echo "<p>📝 Adăugare coloană <code>last_login</code>...</p>";
    $sql = "ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL AFTER created_at";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✅ Coloana last_login a fost adăugată cu succes!</p>";
        $changes_made = true;
    } else {
        echo "<p style='color: red;'>❌ Eroare la adăugarea last_login: " . $conn->error . "</p>";
    }
}

// Set created_at for existing users
if ($created_at_exists || $changes_made) {
    echo "<p>📝 Actualizare created_at pentru utilizatori existenți...</p>";
    $sql = "UPDATE users SET created_at = CURRENT_TIMESTAMP WHERE created_at IS NULL";
    if ($conn->query($sql)) {
        $affected = $conn->affected_rows;
        if ($affected > 0) {
            echo "<p style='color: green;'>✅ created_at actualizat pentru $affected utilizatori</p>";
        } else {
            echo "<p>ℹ️ Nu există utilizatori cu created_at NULL</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Eroare la actualizarea created_at: " . $conn->error . "</p>";
    }
}

// Show current users
echo "<hr>";
echo "<h2>👥 Utilizatori în baza de date:</h2>";

$result = $conn->query("SELECT id, username, email, created_at, last_login FROM users");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<thead>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th>ID</th>";
    echo "<th>Username</th>";
    echo "<th>Email</th>";
    echo "<th>Created At</th>";
    echo "<th>Last Login</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email'] ?? '-') . "</td>";
        echo "<td>" . ($row['created_at'] ? htmlspecialchars($row['created_at']) : '-') . "</td>";
        echo "<td>" . ($row['last_login'] ? htmlspecialchars($row['last_login']) : 'Niciodată') . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
} else {
    echo "<p>Nu există utilizatori în baza de date.</p>";
}

$conn->close();

echo "<hr>";
if ($changes_made) {
    echo "<h2 style='color: green;'>✅ Migrație Completată cu Succes!</h2>";
    echo "<p>Coloanele <code>created_at</code> și <code>last_login</code> au fost adăugate în tabelul <code>users</code>.</p>";
} else {
    echo "<h2 style='color: blue;'>ℹ️ Migrație Deja Aplicată</h2>";
    echo "<p>Toate coloanele există deja în tabelul <code>users</code>.</p>";
}

echo "<hr>";
echo "<p><a href='../setari/cont.php' style='padding: 10px 20px; background: #8B6A45; color: white; text-decoration: none; border-radius: 5px;'>← Înapoi la Setări Cont</a></p>";
?>
