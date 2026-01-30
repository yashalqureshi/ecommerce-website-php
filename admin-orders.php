<?php
session_start();
include 'db.php';        
include 'admin-header.php';

$sql = "SELECT * FROM orders ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div style="min-height:80vh; background:#f5f5f5; padding:40px;">

    <h2 style="color:#4843a3; text-align:center; margin-bottom:30px; font-weight:700;">
       All Orders 
    </h2>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 8px 25px rgba(0,0,0,0.1); border-radius:10px;">
            <thead style="background:#4843a3; color:#fff;">
                <tr>
                    <th style="padding:12px; text-align:center;">ID</th>
                    <th style="padding:12px; text-align:center;">User ID</th>
                    <th style="padding:12px; text-align:center;">Name</th>
                    <th style="padding:12px; text-align:center;">Email</th>
                    <th style="padding:12px; text-align:center;">Phone</th>
                    <th style="padding:12px; text-align:center;">City</th>
                    <th style="padding:12px; text-align:center;">Total (Rs)</th>
                    <th style="padding:12px; text-align:center;">Date</th>
                    <th style="padding:12px; text-align:center;">Status</th>
                    <th style="padding:12px; text-align:center;">Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr style="text-align:center; border-bottom:1px solid #ddd; height:50px;"> 
                        <td style="padding:10px;"><?= $row['id'] ?></td>
                        <td style="padding:10px;"><?= $row['user_id'] ?></td>
                        <td style="padding:10px;"><?= $row['name'] ?></td>
                        <td style="padding:10px;"><?= $row['email'] ?></td>
                        <td style="padding:10px;"><?= $row['phone'] ?></td>
                        <td style="padding:10px;"><?= $row['city'] ?></td>
                        <td style="padding:10px;">Rs <?= number_format($row['total_amount'], 2) ?></td>
                        <td style="padding:10px;"><?= date("d-m-Y", strtotime($row['order_date'])) ?></td>
                        <td style="padding:10px;">
                            <span style="
                                padding:4px 10px;
                                color:#fff;
                                background:<?= $row['status'] == 'Completed' ? 'green' : '#777' ?>;
                                border-radius:4px;
                                font-size:12px;">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td style="padding:10px; text-align:center;"> 
                            <a href="admin-view-order.php?id=<?= $row['id'] ?>"
                               style="
                               padding:6px 12px;           
                               background:#4843a3;
                               color:#fff;
                               text-decoration:none;
                               border-radius:5px;           
                               display:inline-block;
                               transition:0.3s;"
                               onmouseover="this.style.background='#000'"
                               onmouseout="this.style.background='#4843a3'">
                               View
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="padding:20px; font-weight:600; text-align:center;">
                        No orders found
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

<?php include 'admin-footer.php'; ?>
