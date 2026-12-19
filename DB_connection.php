
<?php

$sName = "gateway01.ap-southeast-1.prod.aws.tidbcloud.com";
$uName = "2Fdc9LxP7aQcgZd.root";
$pass = getenv("nXCROoQHXlOa9GBN");
$db_name = "sms_db";
$port = 4000;

$caPath = __DIR__ . "/certs/tidb-ca.pem";

try {
    if (!$pass) {
        throw new RuntimeException("DB_PASSWORD is not configured.");
    }

    $conn = new PDO(
        "mysql:host=$sName;port=$port;dbname=$db_name;charset=utf8mb4",
        $uName,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_SSL_CA => $caPath
        ]
    );

} catch (Throwable $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}
