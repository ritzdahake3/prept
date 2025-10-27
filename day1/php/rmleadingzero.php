<?php
// rmleadingzero.php
// Remove leading zeros from an input number string while preserving sign and fractional part.

function remove_leading_zeros(string $input): string {
    $s = trim($input);
    if ($s === '') return '';

    // capture sign
    $sign = '';
    if ($s[0] === '+' || $s[0] === '-') {
        $sign = $s[0];
        $s = substr($s, 1);
    }

    if ($s === '') return $sign;

    // if starts with dot, treat as "0.xxx"
    if ($s[0] === '.') {
        return $sign . '0' . $s;
    }

    // split integer and fractional parts (only first dot matters)
    $parts = explode('.', $s, 2);
    $int = $parts[0];
    $frac = $parts[1] ?? null;

    // remove leading zeros from integer part, keep single zero if all zeros
    $int = ltrim($int, '0');
    if ($int === '') $int = '0';

    $result = $sign . $int;
    if ($frac !== null) $result .= '.' . $frac;

    return $result;
}

// Web UI + usage
$input = $_REQUEST['num'] ?? '';
$result = $input === '' ? '' : remove_leading_zeros($input);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Remove Leading Zeros</title>
</head>
<body>
<form method="get">
    <label>
        Number:
        <input type="text" name="num" value="<?php echo htmlspecialchars($input, ENT_QUOTES); ?>">
    </label>
    <button type="submit">Remove Leading Zeros</button>
</form>

<?php if ($input !== ''): ?>
    <p>Input: <strong><?php echo htmlspecialchars($input, ENT_QUOTES); ?></strong></p>
    <p>Result: <strong><?php echo htmlspecialchars($result, ENT_QUOTES); ?></strong></p>
<?php endif; ?>
</body>
</html>