<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "<h3>1. PDO pgsql installed: " . (extension_loaded('pdo_pgsql') ? 'YES' : 'NO') . "</h3>";
echo "<h3>2. ENV vars:</h3>";
echo "PGHOST: " . (getenv('PGHOST') ?: 'MISSING') . "<br>";
echo "PGPORT: " . (getenv('PGPORT') ?: 'MISSING') . "<br>";
echo "PGDATABASE: " . (getenv('PGDATABASE') ?: 'MISSING') . "<br>";
echo "PGUSER: " . (getenv('PGUSER') ?: 'MISSING') . "<br>";
echo "PGPASSWORD set: " . (getenv('PGPASSWORD') ? 'YES' : 'NO') . "<br><br>";

try {
    require __DIR__ . '/config.php';
    $pdo = db();
    echo "<h3 style='color:green'>3. Database Connected SUCCESSFULLY!</h3>";
    $res = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    echo "Products count: " . $res;
} catch (Throwable $e) {
    echo "<h3 style='color:red'>3. DATABASE ERROR:</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}