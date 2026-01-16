<?php
declare(strict_types=1);

$host = "127.0.0.1";
$db   = "smart_wallet";
$user = "Abderrahmane";
$pass = "Abderrah;ane";
$port = "5432";

$dsn = "pgsql:host=$host;port=$port;dbname=$db";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    echo "✅ Connected to PostgreSQL!";
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}
$stmt = $pdo->query("SELECT version()");
$row = $stmt->fetch();
echo "<pre>"; print_r($row); echo "</pre>";
