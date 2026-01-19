<?php include("../templates/header.php"); ?>
<main>

<?php

$id = intval($_GET["id"]);



$stmt = $conn->prepare("SELECT * FROM categories WHERE cat_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$categories = $result->fetch_assoc();
$stmt->close();

if (isset($_POST["update"])) {
    $stmt = $conn->prepare("UPDATE categories SET name=? WHERE cat_id=?");
    $stmt->bind_param("si", $_POST["name"], $_POST["id"]);
    $stmt->execute();
    $stmt->close();

    header("Location: /dash");
    exit();
}
?>

    <h3>Kategorier</h3>
<form method="post" action="categoriesupdate.php?id=<?php echo $id; ?>">
    <input type="text" name="name" value="<?php echo ($categories["name"]); ?>" placeholder="name">
    <input type="hidden" name="id" value="<?php echo $categories["cat_id"]; ?>">
    <input class="btn btn-primary" type="submit" name="update" value="Uppdatera">
</form>
                            
</main>
<?php include("../templates/footer.php"); ?>
