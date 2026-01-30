<?php
session_start();
include 'db.php';        
include 'admin-header.php';

// Fetch contact messages
$sql = "SELECT * FROM contact ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div style="min-height:80vh; background:#f5f5f5; padding:40px;">

    <h2 style="
        color:#4843a3;
        text-align:center;
        margin-bottom:30px;
        font-weight:700;
    ">
        Contact Messages
    </h2>

    <!-- Table Wrapper -->
    <div style="
        width:100%;
        overflow-x:auto;
        background:#fff;
        padding:30px;
        box-shadow:0 8px 25px rgba(0,0,0,0.1);
    ">

        <table style="
            width:100%;
            min-width:900px;
            border-collapse:collapse;
            text-align:center;
            font-size:15px;
        ">

            <thead>
                <tr style="background:#4843a3; color:#fff;">
                    <th style="padding:14px; width:80px;">ID</th>
                    <th style="padding:14px;">Name</th>
                    <th style="padding:14px;">Email</th>
                    <th style="padding:14px;">Phone</th>
                    <th style="padding:14px;">Message</th>
                    <th style="padding:14px; width:120px;">Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr style="border-bottom:1px solid #ddd;">

                        <td style="padding:12px;"><?= $row['id'] ?></td>
                        <td style="padding:12px;"><?= $row['name'] ?></td>
                        <td style="padding:12px;"><?= $row['email'] ?></td>
                        <td style="padding:12px;"><?= $row['phone'] ?></td>
                        <td style="padding:12px;"><?= $row['message'] ?></td>

                        <td style="padding:12px;">
                            <a href="admin-delete-contact.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Are you sure you want to delete this message?')"
                               style="
                                   display:inline-block;
                                   padding:8px 18px;
                                   background:#4843a3;
                                   color:#fff;
                                   text-decoration:none;
                                   font-size:14px;
                                   transition:0.3s;
                               "
                               onmouseover="this.style.background='#000'"
                               onmouseout="this.style.background='#4843a3'">
                               Delete
                            </a>
                        </td>

                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="padding:25px; font-weight:600; text-align:center;">
                        No messages
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>

    </div>

</div>

<?php include 'admin-footer.php'; ?>