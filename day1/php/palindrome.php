<?php
// Simple palindrome checker (ignores case, spaces, punctuation, supports UTF-8)

function mb_strrev(string $str): string {
    $chars = preg_split('//u', $str, -1, PREG_SPLIT_NO_EMPTY);
    return implode('', array_reverse($chars));
}

function is_palindrome(string $input): bool {
    // Normalize: lower-case and remove anything that's not a letter or number
    $s = mb_strtolower($input, 'UTF-8');
    $s = preg_replace('/[^\p{L}\p{N}]+/u', '', $s);
    if ($s === '') {
        return true; // treat empty/only-punctuation as palindrome
    }
    return $s === mb_strrev($s);
}

// Show simple form
$input = $_POST['text'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Palindrome Checker</title>
</head>
<body>
  <form method="post">
    <label for="text">Enter text:</label>
    <input id="text" name="text" value="<?php echo htmlspecialchars($input, ENT_QUOTES, 'UTF-8'); ?>" size="40">
    <button type="submit">Check</button>
  </form>

  <?php if ($input !== ''): ?>
    <p>
      Result:
      <strong><?php echo is_palindrome($input) ? 'Palindrome' : 'Not a palindrome'; ?></strong>
    </p>
  <?php endif; ?>
</body>
</html>