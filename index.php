<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LampTestApp9</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #1a1a2e; color: #eee; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .card { background: #16213e; padding: 32px; border-radius: 12px; max-width: 400px; width: 90%; }
        h1 { color: #0f9; margin: 0 0 16px; }
        p { margin: 8px 0; font-size: 14px; color: #aaa; }
        .val { color: #fff; font-family: monospace; }
    </style>
</head>
<body>
<div class="card">
    <h1>LampTestApp9</h1>
    <p>Auto Mode Test</p>
    <p>Host: <span class="val"><?= gethostname() ?></span></p>
    <p>PHP: <span class="val"><?= phpversion() ?></span></p>
    <p>Time: <span class="val"><?= date('H:i:s T') ?></span></p>
    <p>SHA: <span class="val"><?= getenv('GITHUB_SHA') ? substr(getenv('GITHUB_SHA'),0,7) : 'manual' ?></span></p>
</div>
</body>
</html>
