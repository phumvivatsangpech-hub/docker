cat > web/public/index.php << 'EOF'
<?php
?><!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>Docker PHP Test</title>
    <style>
        body { font-family: sans-serif; padding: 40px; background: #f5f5f5; }
        .card { background: white; padding: 24px; border-radius: 8px; max-width: 600px; }
        h1 { color: #333; }
        .ok { color: green; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🐳 Docker + PHP + Nginx</h1>
        <p class="ok">✅ PHP Version: <?php echo phpversion(); ?></p>
        <p class="ok">✅ Server: <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Nginx'; ?></p>
        <h2>PHP Info</h2>
        <?php phpinfo(); ?>
    </div>
</body>
</html>
EOF