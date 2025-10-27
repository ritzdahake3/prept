<?php


function extract_name_from_email(string $email): ?string {
    $email = trim($email);
    if ($email === '') {
        return null;
    }

    if (strpos($email, '@') === false) {
        return null;
    }
    [$local] = explode('@', $email, 2);

    $local = explode('+', $local, 2)[0];
    $name = preg_replace('/[._\-]+/', ' ', $local);
    $name = preg_replace('/\d+/', '', $name);
    $name = preg_replace('/\s+/', ' ', trim($name));
    if ($name === '') {
        return null;
    }
    return ucwords(strtolower($name));
}

$inputEmail = $_REQUEST['email'] ?? null;

if ($inputEmail === null) {
    // Show simple HTML form
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html>
<html>
<head><meta charset="utf-8"><title>Extract Name from Email</title></head>
<body>
<form method="post">
  <label>Email: <input type="email" name="email" required></label>
  <button type="submit">Get Name</button>
</form>
</body>
</html>';
    exit;
}

// Process submitted email
header('Content-Type: text/html; charset=utf-8');

$cleanEmail = trim($inputEmail);
if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo '<p>'.$cleanEmail . ' is not a valid email address</p>';
    echo '<p><a href="' . htmlspecialchars($_SERVER['PHP_SELF']) . '">Go back</a></p>';
    exit;
}

$name = extract_name_from_email($cleanEmail);
if ($name === null) {
    http_response_code(400);
    echo '<p>Could not extract name from that email.</p>';
    echo '<p><a href="' . htmlspecialchars($_SERVER['PHP_SELF']) . '">Go back</a></p>';
    exit;
}

echo '<p>Extracted User Name: <strong>' . htmlspecialchars($name) . '</strong></p>';
echo '<p><a href="' . htmlspecialchars($_SERVER['PHP_SELF']) . '">Try another</a></p>';