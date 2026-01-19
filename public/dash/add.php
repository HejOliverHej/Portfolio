<?php
 include("../templates/header.php"); 
 

?>

<main id="add">
    <?php 
       // printf("New record has ID %d.\n", $conn->insert_id);


   // echo $id;
    if(isset($_POST["add"])){



    $pID = "";
    $project_id = AddProject($conn, $_POST["name"], $_POST["info"], $_POST["external_link"], $_POST["thumbnail"]);

    if (!empty($_POST["categories"])) {
        foreach ($_POST["categories"] as $cat_id) {
            $stmt = $conn->prepare("INSERT INTO cat_relations (cat_id, project_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $cat_id, $project_id);
            $stmt->execute();
            $pID = $conn->insert_id;
            $stmt->close();
        }
    }
    addimage($conn, $pID);
    header("Location: /dash");
    exit();
}
?>

    <form method="post" action="add.php" enctype="multipart/form-data">
        <input type="text" name="name"  placeholder="name">
        <input type="text" name="info"  placeholder="info">
        <input type="text" name="external_link" placeholder="external link">
        <input type="text" name="thumbnail"  placeholder="thumbnail">


        <h3>Kategorier</h3>
    <?php
    $sql = "SELECT * FROM categories";
    $results = $conn->query($sql);
    if ($results->num_rows > 0) {
        while ($cat = $results->fetch_assoc()) {
            $id = "cat_" . $cat["cat_id"];
            echo '<input type="checkbox" id="' . $id . '" name="categories[]" value="' . $cat["cat_id"] . '">';
            echo '<label for="' . $id . '">' . ($cat["name"]) . '</label><br>';
        }
    } else {
        echo "<p>Inga kategorier finns ännu.</p>";
    }
    ?>
        <h2>Välj vliken bild du ska visa</h2>

        <input type="file" name="fileToUpload" id="fileToUpload">

        <input class="btn btn-primary" type="submit" name="add">

    </form>

    
</main>

<?php include("../templates/footer.php"); ?>
