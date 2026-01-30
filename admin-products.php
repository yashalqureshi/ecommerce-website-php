<?php
session_start();
include 'db.php';        
include 'admin-header.php';


if(!isset($_SESSION['admin_user'])){
    header("Location: admin-login.php");
    exit;
}
$product_query = "SELECT * FROM products";
$result = $conn->query($product_query);
138469
?>

<div style="min-height:80vh; background:#f5f5f5; padding:40px;">
    <h2 style="color:#4843a3; text-align:center; margin-bottom:30px; font-weight:700;">All Products</h2>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 8px 25px rgba(0,0,0,0.1); border-radius:10px;">
            <thead style="background:#4843a3; color:#fff;">
                <tr>
                    <th style="padding:12px; text-align:center;">ID</th>
                    <th style="padding:12px; text-align:center;">Name</th>
                    <th style="padding:12px; text-align:center;">Brand</th>
                    <th style="padding:12px; text-align:center;">Price</th>
                    <th style="padding:12px; text-align:center;">Image</th>
                    <th style="padding:12px; text-align:center;">Description</th>
                    <th style="padding:12px; text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr style="text-align:center; border-bottom:1px solid #ddd;">
                            <td style="padding:10px;"><?= $row['id'] ?></td>
                            <td style="padding:10px;"><?= $row['name'] ?></td>
                            <td style="padding:10px;"><?= $row['brand'] ?></td>
                            <td style="padding:10px;"><?= number_format($row['price'], 2) ?></td>
                            <td style="padding:10px;">
                                <img src="images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>" style="width:60px; height:auto; border-radius:5px;">
                            </td>
                            <td style="padding:10px;"><?= substr($row['description'],0,50) ?>...</td>
                            <td style="padding:10px;">
                                <a href="admin-add-edit-product.php?id=<?= $row['id'] ?>" 
                                   style="padding:6px 12px; background:#4843a3; color:#fff; text-decoration:none; border-radius:5px; display:inline-block; margin-bottom:5px;"
                                   onmouseover="this.style.background='#000'" 
                                   onmouseout="this.style.background='#4843a3'">Edit</a>
                                <a href="admin-delete-product.php?id=<?= $row['id'] ?>" 
                                   style="padding:6px 12px; background:red; color:#fff; text-decoration:none; border-radius:5px; display:inline-block;"
                                   onmouseover="this.style.background='#000'" 
                                   onmouseout="this.style.background='red'"
                                   onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="padding:20px; text-align:center;">No products found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>







<?php include 'admin-footer.php'; ?>