<?php
// replacestring.php
// Replace the first whole-word occurrence of 'the' with 'that'
// Displays a form to take input (POST). Also accepts ?s=... via GET.

// Get input from POST if submitted, otherwise from GET or default
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sentence = isset($_POST['s']) ? $_POST['s'] : '';
} else {
    $sentence = isset($_GET['s']) ? $_GET['s'] : "the quick brown fox jumps over the lazy dog.";
}

// Perform replacement (case-sensitive). Use '/\bthe\b/i' for case-insensitive.
$result = preg_replace('/\bthe\b/', 'that', $sentence, 1);

// Escape for safe HTML output
function e($str) { return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Replace first "the" with "that"</title>
</head>
<body>
  <form method="post" action="">
    <label>
      Sentence:
      <input type="text" name="s" value="<?php echo e($sentence); ?>" size="80">
    </label>
    <button type="submit">Replace</button>
  </form>

  <p>Result: <strong><?php echo e($result); ?></strong></p>
</body>
</html>