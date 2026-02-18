<?php
// Test BASE_PATH implementation
require_once 'config/paths.php';

echo "<h1>Testing BASE_PATH</h1>";
echo "<p>BASE_PATH: " . BASE_PATH . "</p>";
echo "<p>base_url(): " . base_url() . "</p>";
echo "<p>base_url('services.php'): " . base_url('services.php') . "</p>";
echo "<p>base_url('services/kitchen-renovation.php'): " . base_url('services/kitchen-renovation.php') . "</p>";
echo "<p>asset_url('images/kitchen.jpeg'): " . asset_url('images/kitchen.jpeg') . "</p>";

echo "<hr>";
echo "<h2>Test cu imagine:</h2>";
echo '<img src="' . asset_url('images/kitchen.jpeg') . '" alt="Test" style="max-width: 400px;">';
?>
