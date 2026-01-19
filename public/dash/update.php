<?php include("../templates/header.php"); ?>

<main>
<?php
if (!isset($_GET["id"])) {
    die("NO ID!!!");
}

$id = intval($_GET["id"]);

if (isset($_POST["update"])) {
    $stmt = $conn->prepare("UPDATE project SET name=?, info=?, external_link=?, thumbnail=? WHERE project_id=?");
    $stmt->bind_param("ssssi", $_POST["name"], $_POST["info"], $_POST["external_link"], $_POST["thumbnail"], $id);
    $stmt->execute();
    $stmt->close();

   

    $conn->query("DELETE FROM cat_relations WHERE project_id=$id");


    if (!empty($_POST["categories"])) {
        foreach ($_POST["categories"] as $cat_id) {
            $stmt = $conn->prepare("INSERT INTO cat_relations(cat_id, project_id) VALUES(?, ?)");
            $stmt->bind_param("ii", $cat_id, $id);
            $stmt->execute();
            $stmt->close();
        }
    }
     header("Location: /dash");
      exit();
} else {
    $stmt = $conn->prepare("SELECT * FROM project WHERE project_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $project = $result->fetch_assoc();
    $stmt->close();

    if (!$project) {
        die("NO PROJECT HUR ??!?!?!??!");
    }
    

    
    $currentCats = [];
    $res = $conn->query("SELECT cat_id FROM cat_relations WHERE project_id=$id");
    while ($row = $res->fetch_assoc()) {
        $currentCats[] = $row["cat_id"];
    }
    ?>

    <form method="post" action="update.php?id=<?php echo $id; ?>">
        <input type="text" name="name" value="<?php echo ($project["name"]); ?>" placeholder="name">
        <input type="text" name="info" value="<?php echo ($project["info"]); ?>" placeholder="info">
        <input type="text" name="external_link" value="<?php echo ($project["external_link"]); ?>" placeholder="external link">
        <input type="text" name="thumbnail" value="<?php echo ($project["thumbnail"]); ?>" placeholder="thumbnail">
                <h3>Kategorier</h3>
        <?php
        $sql = "SELECT * FROM categories";
        $results = $conn->query($sql);
        if ($results->num_rows > 0) {
            while ($cat = $results->fetch_assoc()) {
                $checkboxId = "cat_" . $cat["cat_id"];
                $checked = in_array($cat["cat_id"], $currentCats) ? "checked" : "";
                echo '<input type="checkbox" id="' . $checkboxId . '" name="categories[]" value="' . $cat["cat_id"] . '" ' . $checked . '>';
                echo '<label for="' . $checkboxId . '">' . ($cat["name"]) . '</label><br>';
            }
        } else {
            echo "<p>NO CAT GO MAKE NOW !!!!!</p>";
        }
        ?>
        <input class="btn btn-primary" type="submit" name="update" value="Uppdatera">
    </form>

<?php } ?>
</main>

<?php include("../templates/footer.php"); ?>
