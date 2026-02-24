<?php
require_once 'includes/db-functions.php';

echo "<h2>Test Services from DB</h2>";

$servicii = getServicii(5);

echo "<h3>Număr servicii găsite: " . count($servicii) . "</h3>";

if(empty($servicii)) {
    echo "<p style='color:red;'>ZERO servicii în BD!</p>";
    echo "<p>Verifică că tabela 'services' are date și câmpul 'is_active' = 1</p>";
} else {
    echo "<pre>";
    foreach($servicii as $s) {
        print_r($s);
        echo "\n---\n";
    }
    echo "</pre>";
}
?>
