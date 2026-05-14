<?php
include "includes/auth.php";
include "includes/db.php";

$id = $_GET['id'];

// fetch existing data
$result = $conn->query("SELECT * FROM categories WHERE id=$id");
$data = $result->fetch_assoc();

// update logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $parent_id = $_POST['parent_id'];

    $conn->query("UPDATE categories 
        SET name='$name', parent_id=" . ($parent_id ? $parent_id : "NULL") . " 
        WHERE id=$id");

    header("Location: categories.php");
}
?>

<h2>Edit Category</h2>

<form method="POST">

    <input type="text" name="name" value="<?= $data['name'] ?>" required>

    <select name="parent_id">
        <option value="">No Parent</option>

        <?php
        $cats = $conn->query("SELECT id, name FROM categories WHERE id != $id AND deleted_at IS NULL");
        while($c = $cats->fetch_assoc()):
        ?>
            <option value="<?= $c['id'] ?>" 
                <?= ($data['parent_id'] == $c['id']) ? 'selected' : '' ?>>
                <?= $c['name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button>Update</button>

</form>