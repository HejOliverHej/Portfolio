<?php

    $conn = mysqli_connect($_POST["host"], $_POST["dbuser"], $_POST["dbpass"]);
    if(!$conn) {
        displayMsg("error", "Wrong passowrd for database");
        exit();
    } else {
        displayMsg("success", "Connected");
    }

    $env = [
        'DB_HOST' => $_POST["host"],
        'DB_PORT' => '3306',
        'DB_DATABASE' => $_POST["dbname"],
        'DB_USER' => $_POST["dbuser"],
        'DB_PASSWORD' => $_POST["dbpass"],
    ];

    $server = $env["DB_HOST"];
    $user =$env["DB_USER"];
    $pass =$env["DB_PASSWORD"];
    $dbname =$env["DB_DATABASE"];
    $adminusername = $_POST["adminuser"];
    $adminpassword = $_POST["adminpass"];
    $hashedadminPassword = password_hash($adminpassword, PASSWORD_DEFAULT);

    $conn = mysqli_connect($server, $user, $pass);
    if(!$conn){

        die("connection failer:" . mysqli_connect_error() );
    } else {
        $dbCheckSql = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'";
        $dbCheckResult = mysqli_query($conn, $dbCheckSql);

        if (mysqli_num_rows($dbCheckResult) === 0) {
  
            $createDbSql = "CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            if (mysqli_query($conn, $createDbSql)) {
               echo " Databasen '$dbname' skapades.<br>";
                   mysqli_select_db($conn, $dbname);

            } else {
                die(" Fel vid skapande av databas: " . mysqli_error($conn));
            }
            }   else {
            echo "Databasen '$dbname' finns redan.<br>";
            mysqli_select_db($conn, $dbname);
            }
        $content = "";
        foreach ($env as $key => $value) {
            $content .= "{$key}={$value}\n";
        }
        $file = __DIR__ . '/.env';
        if (file_put_contents($file, $content)) {
            echo ".env file created successfully at {$file}" ;
        } else {
                echo "Error creating .env file.";
        }
    }
    



    $projecttableSql = "CREATE TABLE IF NOT EXISTS project (
        project_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        info VARCHAR(500) NOT NULL,
        external_link VARCHAR(1000) NOT NULL,
        thumbnail VARCHAR(100) NOT NULL
    )";
    maketable($conn, $projecttableSql);

    $insertprojectSql = "INSERT INTO project (name, info, external_link, thumbnail) VALUES 
    ('agariogame', 'bert agario game ever', '', 'best ever')";
    maketable($conn,  $insertprojectSql);

    $userstableSql = "CREATE TABLE IF NOT EXISTS users (
        username VARCHAR(100) NOT NULL PRIMARY KEY,
        password VARCHAR(200) NOT NULL,
        role VARCHAR(100)
    )";
    maketable($conn, $userstableSql);

    $insertusersSql = "INSERT INTO users (username, password, role) VALUES 
    ('$adminusername', '$hashedadminPassword', 'admin')";
    maketable($conn,  $insertusersSql);

    $imagestableSql = "CREATE TABLE IF NOT EXISTS images (
        image_id INT AUTO_INCREMENT ,
        project_id INT,
        url VARCHAR(100),
        PRIMARY KEY(image_id, project_id)
    )";
    maketable($conn,  $imagestableSql);

    $categoriestableSql = "CREATE TABLE IF NOT EXISTS categories (
        cat_id INT AUTO_INCREMENT PRIMARY KEY ,
        name VARCHAR(100)
        
    )";
    maketable($conn, $categoriestableSql);

    $cat_relationstableSql = "CREATE TABLE IF NOT EXISTS cat_relations (
        cat_id INT,
        project_id INT,
        PRIMARY KEY(cat_id, project_id)
        
    )";
    maketable($conn, $cat_relationstableSql);

    $infotableSql = "CREATE TABLE IF NOT EXISTS info (
        _id INT AUTO_INCREMENT PRIMARY KEY,
        Namn VARCHAR(100),
        Telefon VARCHAR(50),
        Email VARCHAR(50),
        Discord VARCHAR(50),
        About VARCHAR(500),
        Image VARCHAR(100),
        Welcome VARCHAR(500)
         
        
    )";
    maketable($conn,  $infotableSql);

    $insertinfoSql = "INSERT INTO info (Namn, Telefon, Email, Discord, About, Image, Welcome) VALUES 
    ('Oliver', '040274507805', 'Oliver.bästaoliver.com', 'BOLIVERF', 'best ever', 'best image', 'WElcome to best portfolio')";
    maketable($conn,  $insertinfoSql);
   
    

    function maketable ($conn, $sql){
        if (mysqli_query($conn, $sql)) {
    echo " Tabell  skapades.<br>";
    } else {
    die(" Fel vid skapande av tabell: " . mysqli_error($conn));
    }
    
}
?>
