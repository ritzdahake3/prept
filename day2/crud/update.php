<?php
include 'dbconn.php';

// Handle update on POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['name'], $_POST['email'], $_POST['address'])) {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "UPDATE users SET name = ?, email = ?, address = ? WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    if ($stmt === false) {
        echo "Prepare failed: " . htmlspecialchars($conn->error);
        exit;
    }

    $stmt->bind_param('sssi', $name, $email, $address, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
}

// Show form with current values on GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "Invalid or missing ID.";
    exit;
}

$sql = "SELECT id, name, email, address FROM users WHERE id = ? LIMIT 1";
$stmt1 = $mysqli->prepare($sql);
if ($stmt1 === false) {
    echo "Prepare failed: " . htmlspecialchars($conn->error);
    exit;
}
$stmt1->bind_param('i', $id);
$stmt1->execute();
$result = $stmt1->get_result();
$row = $result->fetch_assoc();
$stmt1->close();

if (!$row) {
    echo "Record not found.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
</head>
<body>

<h1>Update User</h1>

<form method="post" action="">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
    <label>
        Name:<br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>">
    </label><br><br>
    <label>
        Email:<br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">
    </label><br><br>
    <label>
        Address:<br>
        <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>">
    </label><br><br>
    <button type="submit">Update</button>
</form>

</body>
</html>
