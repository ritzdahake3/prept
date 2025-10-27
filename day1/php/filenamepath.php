<?php
// filenamepath.php
// Usage (CLI): php filenamepath.php "C:\path\to\file.txt"
// Usage (HTTP): open this script in a browser and submit the form

function normalize_path(string $p): string {
    return str_replace('\\', '/', $p);
}

function filename(string $path): string {
    return basename(normalize_path($path));
}

function filename_without_extension(string $path): string {
    return pathinfo(normalize_path($path), PATHINFO_FILENAME);
}

$input = '';
$input = $_POST['path'] ?? $_GET['path'] ?? '';

// Web output: show form and results
$escapedPath = htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Filename from Path</title>
</head>
<body>
  <form method="post">
    <label>
      Path:
      <input type="text" name="path" value="<?php echo $escapedPath; ?>" size="80" />
    </label>
    <button type="submit">Submit</button>
  </form>

  <?php if ($input !== ''): ?>
    <p>Filename: <?php echo htmlspecialchars(filename($input), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
    <p>Filename without extension: <?php echo htmlspecialchars(filename_without_extension($input), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
  <?php endif; ?>
</body>
</html>