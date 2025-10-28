<?php
include 'dbconn.php';
// fetch rows
$result = $mysqli->query("SELECT * FROM users ORDER BY id DESC");
if (!$result) {
    echo "Query error: " . htmlspecialchars($mysqli->error);
    exit;
}

$msg = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = 'Record deleted.';
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Users</title>
    <style>
        body{font-family: Arial, sans-serif; padding:20px;}
        table{border-collapse:collapse; width:100%;}
        th,td{border:1px solid #ddd; padding:8px; text-align:left;}
        th{background:#f4f4f4;}
        a.btn{display:inline-block;padding:6px 10px;margin-right:6px;background:#007bff;color:#fff;text-decoration:none;border-radius:3px;}
        a.btn.delete{background:#dc3545;}
    </style>
</head>
<body>

<h2>Users</h2>

<?php if ($msg): ?>
    <p style="color:green;"><?php echo htmlspecialchars($msg); ?></p>
<?php endif; ?>

<p><a class="btn" href="create.php">Create New</a></p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['address']); ?></td>
            <td>
                <a class="btn" href="update.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                <a class="btn delete" href="delete.php?delete_id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php
$result->free();
$mysqli->close();
?>

</body>
</html>