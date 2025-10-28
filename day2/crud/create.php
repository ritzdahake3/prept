<?php
include('dbconn.php');
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $email === '' || $address === '') {
        $message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email address.';
    } else {
        
        $stmt = $mysqli->prepare("INSERT INTO users (name, email, address) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sss', $name, $email, $address);
            if ($stmt->execute()) {
                $message = 'User created successfully.';
                $name = $email = $address = '';
            } else {
                $message = 'Insert failed: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = 'Prepare failed: ' . $mysqli->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
</head>
<body>
<a href="index.php">Back to Users List</a>
<h1>Create User</h1>
<?php if ($message): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>
<form method="post" action="">
    <label>
        Name:<br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>">
    </label><br><br>
    <label>
        Email:<br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
    </label><br><br>
    <label>
        Address:<br>
        <input type="text" name="address" value="<?php echo htmlspecialchars($address ?? ''); ?>">
    </label><br><br>
    <button type="submit">Create</button>
</form>
    
</body>
</html>