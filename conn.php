<?php
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $_ENV = parse_ini_file($envFile);
    $server = $_ENV["DB_HOST"];
    $user   = $_ENV["DB_USER"];
    $pass   = $_ENV["DB_PASSWORD"];
    $dbname = $_ENV["DB_DATABASE"];
    $conn   = mysqli_connect($server, $user, $pass, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
} else {
    $conn = null;
}

?>
