<?php include("../templates/header.php"); ?>

<main id="projects">

    <p>Add project:</p>
    <a href="/dash/add.php">Lägg till</a>

    <h1>Projects lista</h1>
    <?php
    $sql = "SELECT * from project";
    $results = $conn->query($sql);
    if($results->num_rows > 0){
        while($cur = $results->fetch_assoc()){ ?>
            <a href="update.php?id=<?php echo $cur["project_id"]; ?>">
                <?php echo ($cur["name"]); 
                $img_sql = "SELECT url FROM images WHERE project_id = " . $cur["project_id"] . " LIMIT 1";
                    $img_res = $conn->query($img_sql);
                    $img = $img_res->fetch_assoc();

                    if ($img && !empty($img["url"])) {
                        echo '<img src="' . $img["url"] . '" alt="">';

                    } else {
                        echo '<p>ingen bild</p>';
                    }
                echo '</a>' ?>
                <form method="post">
                    <input type="hidden" name="project_id" value="<?php echo $cur['project_id']; ?>">
                    <input class="btn btn-primary" type="submit" name="removeproject" value="Ta bort">
                </form>
            </a>
            <?php
        }
    }
    ?>

     <?php 
    if (isset($_POST["removeproject"])) {
    RemoveProject($conn, $_POST["project_id"]);
}

    ?>
    <h2>Kategorier</h2>
<?php

    $sql = "SELECT * from categories";
    $results = $conn->query($sql);
    if($results->num_rows > 0){
        while($cur = $results->fetch_assoc()){ ?>
            <a href="categoriesupdate.php?id=<?php echo $cur["cat_id"]; ?>">
            <?php echo ($cur["name"]); 
            echo '</a> <br>' ?> 
            <form method="post">
                    <input type="hidden" name="cat_id" value="<?php echo $cur['cat_id']; ?>">
            <input class="btn btn-primary" type="submit" name="removecat" value="Ta bort">
            </form>
    <?php
            ?>
            </a>
            <?php
        }
    }
    ?>
    <?php 
    if (isset($_POST["removecat"])) {
    RemoveCat($conn, $_POST['cat_id']);
}
    ?>

    <h2>Lägg till Kategorier</h2>
    <?php 
    if(isset($_POST["addcategories"])){

     AddCategory($conn, $_POST["name"]);
    }
    ?>

    <form method="post">
        <input type="text" name="name"  placeholder="categories" required>
        <input class="btn btn-primary" type="submit" name="addcategories">
    </form>

    
</main>

<?php include("../templates/footer.php"); ?>

