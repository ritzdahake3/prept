<?php
// /d:/xampp/htdocs/prept/index.php
session_start();

// base path helper (works if placed in a subfolder like /prept)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($base === '\\' || $base === '/') $base = '';
$title = "PrepT — Home";
$year = date('Y');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        :root{--accent:#0b74de;--muted:#6b7280}
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;margin:0;color:#111;background:#f7fafc}
        header{background:#fff;border-bottom:1px solid #e6e9ef;padding:12px 24px;display:flex;align-items:center;justify-content:space-between}
        .brand{font-weight:700;color:var(--accent);letter-spacing:.2px}
        nav a{margin-left:16px;color:#374151;text-decoration:none;font-weight:600}
        .container{max-width:960px;margin:48px auto;padding:0 16px}
        .hero{background:#fff;padding:36px;border-radius:8px;box-shadow:0 6px 18px rgba(15,23,42,.06);display:flex;gap:24px;align-items:center}
        .hero h1{margin:0 0 8px;font-size:28px}
        .lead{color:var(--muted);margin:0 0 18px}
        .btn{display:inline-block;background:var(--accent);color:#fff;padding:10px 16px;border-radius:6px;text-decoration:none;font-weight:700}
        footer{margin:48px 0 24px;color:var(--muted);text-align:center;font-size:14px}
        @media(max-width:720px){.hero{flex-direction:column;align-items:flex-start}}
    </style>
</head>
<body>
    <header>
        <div class="brand"><a href="<?= $base ?: '/' ?>" style="color:inherit;text-decoration:none">PrepT</a></div>
        <nav>
            <a href="<?= $base ?: '/' ?>">Home</a>
            <a href="<?= $base ?>/about.php">About</a>
            <a href="<?= $base ?>/courses.php">Courses</a>
            <a href="<?= $base ?>/contact.php">Contact</a>
            <a href="<?= $base ?>/login.php">Log in</a>
        </nav>
    </header>

    <main class="container">
        <?php if (!empty($_SESSION['flash'])): ?>
            <div style="margin-bottom:16px;padding:12px;border-radius:6px;background:#e6fffa;color:#065f46">
                <?= htmlspecialchars($_SESSION['flash']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <section class="hero">
            <div style="flex:1">
                <h1>Welcome to PrepT</h1>
                <p class="lead">Practical, hands-on preparation resources for exams and certifications. Browse courses, practice questions, and track your progress.</p>
                <a class="btn" href="<?= $base ?>/day1/palindrome.php">Palindrome</a>
            </div>
            <div style="width:220px;text-align:center;color:var(--muted)">
                <svg width="120" height="120" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px">
                    <rect x="2" y="4" width="20" height="14" rx="2" stroke="#c7d2fe" stroke-width="1.5" fill="#eef2ff"></rect>
                    <path d="M7 10h10" stroke="#6366f1" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M7 13h6" stroke="#6366f1" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>
                <div style="font-size:13px">Start learning today</div>
            </div>
        </section>
    </main>

    <footer>
        &copy; <?= $year ?> PrepT — Built with PHP • <a href="<?= $base ?>/privacy.php">Privacy</a>
    </footer>
</body>
</html>