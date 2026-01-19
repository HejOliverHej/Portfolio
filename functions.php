<?php 

function displayMsg($type, $string){
    echo "<div class='alert alert-{$type}' role='alert'>
            <p>{$string}</p>
          </div>";
}

function RemoveCat($conn, $cat_id){
    $stmt = $conn->prepare("DELETE FROM categories WHERE cat_id = ?");
    $stmt->bind_param("i", $cat_id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

function RemoveProject($conn, $project_id){
    $stmt = $conn->prepare("DELETE FROM project WHERE project_id = ?");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

function AddCategory($conn, $name){
    $stmt = $conn->prepare("INSERT INTO categories(name) VALUES(?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

function AddProject($conn, $name, $info, $external_link, $thumbnail){
    $stmt = $conn->prepare("INSERT INTO project(name, info, external_link, thumbnail) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss", $name, $info, $external_link, $thumbnail);
    $stmt->execute();

    $project_id = $conn->insert_id;
    $stmt->close();

    return $project_id;
}

function addimage($conn, $project_id){
    if (!isset($_FILES["fileToUpload"]) || $_FILES["fileToUpload"]["error"] !== 0) {
        return null;
    }

    $target_dir = __DIR__ . "\public\assets\uploads/";
    $public_path = "/assets/Uploads/";

    $filename = time() . "_" . basename($_FILES["fileToUpload"]["name"]);
    $target_file = $target_dir . $filename;
    $db_path = $public_path . $filename;

    if (!getimagesize($_FILES["fileToUpload"]["tmp_name"])) {
        return null;
    }

    if ($_FILES["fileToUpload"]["size"] > 5000000) {
        return null;
    }

    $allowed = ["jpg", "jpeg", "png", "gif"];
    $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return null;
    }

    if (!move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        return null;
    }

    $stmt = $conn->prepare("INSERT INTO images (project_id, url) VALUES (?, ?)");
    $stmt->bind_param("is", $project_id, $db_path);
    $stmt->execute();
    $stmt->close();

    return $db_path;
}

?>