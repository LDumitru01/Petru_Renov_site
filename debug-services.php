<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>DEBUG Services</h1>";

require_once 'includes/db-functions.php';

echo "<h2>1. Test conexiune BD:</h2>";
$conn = get_db_connection();
if ($conn) {
    echo "✓ Conexiune OK<br>";
    
    // Test tabela services
    $result = $conn->query("SELECT COUNT(*) as total FROM services");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "✓ Tabela 'services' există - Total: " . $row['total'] . " servicii<br>";
    }
    
    // Test tabela services_translations
    $result = $conn->query("SELECT COUNT(*) as total FROM services_translations WHERE lang='ro'");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "✓ Traduceri RO: " . $row['total'] . "<br>";
    }
    
    $conn->close();
} else {
    echo "❌ Eroare conexiune BD<br>";
}

echo "<h2>2. Test funcție getServicii():</h2>";
$servicii = getServicii(10, 'ro');

echo "Număr servicii returnate: " . count($servicii) . "<br><br>";

if (empty($servicii)) {
    echo "<strong style='color:red;'>ZERO servicii returnate!</strong><br>";
    echo "Posibile cauze:<br>";
    echo "- Nu există servicii cu is_active=1<br>";
    echo "- Nu există traduceri în română (lang='ro')<br>";
    echo "- Eroare în query<br>";
} else {
    echo "<pre>";
    print_r($servicii);
    echo "</pre>";
}
?>
