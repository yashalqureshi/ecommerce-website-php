<?php
session_start();
include 'db.php';
include 'admin-header.php';

if(!isset($_SESSION['admin_user'])){
    header("Location: admin-login.php");
    exit;
}

// Initialize variables
$edit_id = 0;
$name = $brand = $price = $description = "";
$error = "";

// Check if edit mode
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $edit_id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM products WHERE id = $edit_id");
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $brand = $row['brand'];
        $price = $row['price'];
        $description = $row['description'];
    } else {
        $error = "Product not found!";
    }
}

// Handle form submission
if(isset($_POST['save'])){
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);

    // Image upload
    $image_filename = ""; // ✅ only filename

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $target_dir = "images/"; // old images folder

        if(!is_dir($target_dir)){
            mkdir($target_dir, 0755, true);
        }

        // Only filename, but prepend timestamp to avoid conflicts
        $image_filename = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_filename;

        // Allowed image types
        $ext = strtolower(pathinfo($image_filename, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(!in_array($ext, $allowed)){
            $error = "Only JPG, JPEG, PNG, WEBP images are allowed!";
        } else {
            if(!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
                $error = "Failed to upload image!";
            }
        }
    }

    if($error == ""){
        if($edit_id > 0){
            // Update product
            $sql = "UPDATE products SET 
                        name='".$conn->real_escape_string($name)."',
                        brand='".$conn->real_escape_string($brand)."',
                        price='".$conn->real_escape_string($price)."',
                        description='".$conn->real_escape_string($description)."'";

            if($image_filename != ""){
                $sql .= ", image='".$conn->real_escape_string($image_filename)."'"; // ✅ only filename
            }

            $sql .= " WHERE id=$edit_id";
            $conn->query($sql);

        } else {
            // Insert new product
            $sql = "INSERT INTO products (name, brand, price, description, image)
                    VALUES (
                        '".$conn->real_escape_string($name)."',
                        '".$conn->real_escape_string($brand)."',
                        '".$conn->real_escape_string($price)."',
                        '".$conn->real_escape_string($description)."',
                        '".$conn->real_escape_string($image_filename)."'
                    )";
            $conn->query($sql);
        }

        header("Location: admin-products.php");
        exit;
    }
}
?>

<style>
input, textarea, select { color: black !important; }
input::placeholder, textarea::placeholder { color: #555 !important; }
</style>

<div style="min-height:80vh; background:#f5f5f5; padding:40px;">

    <h2 style="text-align:center; color:#4843a3; margin-bottom:30px;">
        <?= $edit_id > 0 ? 'Edit Product' : 'Add Product' ?>
    </h2>

    <?php if(!empty($error)): ?>
        <div style="color:red; text-align:center; margin-bottom:15px; font-weight:500;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data"
          style="max-width:500px; margin:auto; background:#fff;
          padding:30px; box-shadow:0 8px 25px rgba(0,0,0,0.1);">

        <input type="text" name="name"
               placeholder="Enter Product Name"
               value="<?= htmlspecialchars($name) ?>" required
               style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">

        <input type="text" name="brand"
               placeholder="Enter Brand"
               value="<?= htmlspecialchars($brand) ?>" required
               style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">

        <input type="number" name="price"
               placeholder="Enter Price"
               value="<?= htmlspecialchars($price) ?>" required
               style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">

        <textarea name="description" placeholder="Enter Description" required
                  style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;"><?= htmlspecialchars($description) ?></textarea>

        <input type="file" name="image" style="width:100%; margin-bottom:20px;">

        <button name="save"
            style="background:#4843a3; color:#fff; padding:12px;
            border:none; width:100%; font-size:16px; cursor:pointer;">
            <?= $edit_id > 0 ? 'Update Product' : 'Add Product' ?>
        </button>

    </form>
</div>

<?php include 'admin-footer.php'; ?>
