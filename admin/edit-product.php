<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "cakeouflage");
// ✅ ID GET (TOP ला)
$id = $_GET['id'] ?? 0;
$id = (int)$id;
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $base_price = $_POST['base_price'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];

    // slug
    $base_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
$slug = $base_slug;

$i = 1;

while (true) {

    $check = $conn->query("
        SELECT id FROM products 
        WHERE slug = '$slug' 
        AND id != '$id'
    ");

    if ($check->num_rows == 0) {
        break;
    }

    $slug = $base_slug . "-" . $i;
    $i++;
}

    // 🔥 IMAGE CHECK (optional)
    if (!empty($_FILES['image']['name'])) {

        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        $new_name = time() . "_" . $image_name;

        $upload_path = "../client/assets/images/product/" . $new_name;

        move_uploaded_file($tmp_name, $upload_path);

        $db_image_path = "/client/assets/images/product/" . $new_name;

        // update with image
        $sql = "UPDATE products SET 
            name='$name',
            slug='$slug',
            starting_price='$base_price',
            collection_category_id='$category_id',
            short_description='$description',
            featured_image='$db_image_path'
            WHERE id=$id";

    } else {

        // update without image
        $sql = "UPDATE products SET 
            name='$name',
            slug='$slug',
           starting_price='$base_price',
            collection_category_id='$category_id',
            short_description='$description'
            WHERE id=$id";
    }

   if ($conn->query($sql) === TRUE) {

    // 🔥 AUTO UPDATE VARIANTS
    $weights = [1, 1.5, 2, 2.5, 3, 4];

    foreach ($weights as $weight) {

        $new_price = $base_price * $weight;

        $conn->query("
            UPDATE product_variants 
            SET price = '$new_price'
            WHERE product_id = '$id'
            AND weight_or_size = '$weight'
        ");
    }

    echo "<script>alert('Product Updated'); window.location='products.php';</script>";

} else {
    echo "Error: " . $conn->error;
}
}
// 🔥 Get product ID
$id = $_GET['id'] ?? 0;

// 🔥 Fetch product
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if (!$product) {
    die("Product not found");
}

// 🔥 Fetch categories
$categories = $conn->query("SELECT id, name FROM categories WHERE is_active = 1 AND deleted_at IS NULL ORDER BY name ASC");

$pageTitle = "Edit Product";
include "layout.php";
?>
<style>
    .product-form-card {
        background: #fff;
        border: 1px solid rgba(128, 0, 31, 0.12);
        border-radius: 20px;
        box-shadow: 0 14px 30px rgba(68, 16, 34, 0.09);
        max-width: 760px;
        padding: 24px;
    }

    .product-form-card h2 {
        margin: 0 0 16px;
        font-family: 'DM Serif Display', Georgia, serif;
        color: #80001F;
        font-weight: 400;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-size: 0.85rem;
        color: #5f4a53;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        padding: 11px 12px;
        border-radius: 12px;
        border: 1px solid rgba(128, 0, 31, 0.16);
        background: #fffafb;
        font: inherit;
        box-sizing: border-box;
        transition: border-color 180ms ease, box-shadow 180ms ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #80001F;
        box-shadow: 0 0 0 3px rgba(128, 0, 31, 0.14);
    }

    textarea.form-control {
        min-height: 96px;
        resize: vertical;
    }

    .btn {
        background: #80001F;
        color: #fff;
        padding: 11px 16px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        width: 100%;
        font-weight: 600;
        letter-spacing: 0.03em;
    }

    .btn:hover {
        background: #5f0017;
    }

    .current-image,
    .image-preview {
        width: min(100%, 260px);
        height: 180px;
        margin-top: 10px;
        border-radius: 14px;
        border: 1px solid rgba(128, 0, 31, 0.18);
        object-fit: cover;
        background: #f8d8de;
        box-shadow: 0 10px 22px rgba(96, 18, 45, 0.14);
        display: block;
    }

    .image-preview {
        display: none;
    }
</style>

<div class="product-form-card">
<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Product Name</label>
<input class="form-control" type="text" name="name" value="<?php echo $product['name']; ?>">
</div>

<div class="form-group">
<label>Base Price (per lb)</label>
<input class="form-control" type="number" step="0.01" name="base_price" value="<?php echo $product['starting_price']; ?>" required>
</div>

<div class="form-group">
<label>Category</label>
<select class="form-control" name="category_id">

<?php while($cat = $categories->fetch_assoc()): ?>
<option value="<?php echo $cat['id']; ?>"
<?php if($cat['id'] == $product['collection_category_id']) echo "selected"; ?>>
<?php echo $cat['name']; ?>
</option>
<?php endwhile; ?>

</select>
</div>

<div class="form-group">
<label>Current Image</label>
<img class="current-image" src="/Cakeouflage-E-commerce<?php echo $product['featured_image']; ?>" alt="Current image">
</div>

<div class="form-group">
<label>Change Image (optional)</label>
<input class="form-control" type="file" name="image" id="editProductImageInput" accept="image/*">
<img id="editProductImagePreview" class="image-preview" alt="New image preview">
</div>

<div class="form-group">
<label>Description</label>
<textarea class="form-control" name="description"><?php echo $product['short_description']; ?></textarea>
</div>

<button class="btn">Update Product</button>

</form>

</div>

</div>

<script>
    const editProductImageInput = document.getElementById('editProductImageInput');
    const editProductImagePreview = document.getElementById('editProductImagePreview');

    if (editProductImageInput && editProductImagePreview) {
        editProductImageInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) {
                editProductImagePreview.style.display = 'none';
                editProductImagePreview.removeAttribute('src');
                return;
            }

            const objectUrl = URL.createObjectURL(file);
            editProductImagePreview.src = objectUrl;
            editProductImagePreview.style.display = 'block';
        });
    }
</script>

</div>
</div>
</body>
</html>