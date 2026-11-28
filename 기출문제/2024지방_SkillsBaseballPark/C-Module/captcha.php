<?php
require 'inc/db.php';

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

do {
    $code = '';
    for ($i = 0; $i < 5; $i++) {
        $code .= $chars[rand(0, strlen($chars) - 1)];
    }
} while (!preg_match('/[a-zA-Z]/', $code) || !preg_match('/[0-9]/', $code));

$_SESSION['captcha'] = $code;

header('Content-Type: image/svg+xml');
header('Cache-Control: no-store');
?>
<svg xmlns="http://www.w3.org/2000/svg" width="210" height="66">
    <rect width="210" height="66" fill="#eef1f6"/>
    <?php for ($i = 0; $i < 6; $i++): ?>
        <line x1="<?= rand(0, 210) ?>" y1="<?= rand(0, 66) ?>" x2="<?= rand(0, 210) ?>" y2="<?= rand(0, 66) ?>" stroke="#9aa5b8" stroke-width="2"/>
    <?php endfor; ?>
    <?php for ($i = 0; $i < 5; $i++): $x = 25 + $i * 38; $y = rand(42, 50); ?>
        <text x="<?= $x ?>" y="<?= $y ?>" font-size="34" font-family="Arial" font-weight="bold" fill="#1d2b4f"
              transform="rotate(<?= rand(-25, 25) ?> <?= $x ?> <?= $y ?>)"><?= $code[$i] ?></text>
    <?php endfor; ?>
</svg>
