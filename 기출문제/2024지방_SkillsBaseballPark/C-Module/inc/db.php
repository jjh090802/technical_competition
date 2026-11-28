<?php
session_start();
date_default_timezone_set('Asia/Seoul');

$db = new PDO('mysql:host=localhost;dbname=ball2024;charset=utf8mb4', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

define('ROOT', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/');

const LEAGUES = ['나이트리그' => 50000, '주말리그' => 100000, '새벽리그' => 30000];
const TIMES = ['나이트리그' => [19, 23], '주말리그' => [9, 13, 15], '새벽리그' => [4, 7]];

function me() {
    return $_SESSION['me'] ?? null;
}

function role() {
    return $_SESSION['me']['role'] ?? '';
}

function q($sql, $params = []) {
    global $db;
    $st = $db->prepare($sql);
    $st->execute($params);
    return $st;
}

function e($str) {
    return htmlspecialchars($str ?? '');
}

function won($n) {
    return number_format($n) . '원';
}

function hour($t) {
    return sprintf('%02d시', $t);
}

function go($msg, $url) {
    echo '<meta charset="utf-8"><script>';
    if ($msg != '') echo 'alert(' . json_encode($msg) . ');';
    echo 'location.href = ' . json_encode(ROOT . $url) . ';</script>';
    exit;
}

function fee($league, $people) {
    return LEAGUES[$league] + max(0, $people - 20) * 1000;
}

function is_holiday($date, $time) {
    $n = q("SELECT COUNT(*) FROM holidays WHERE hdate = ? AND (play_time IS NULL OR play_time = ?)", [$date, $time])->fetchColumn();
    return $n > 0;
}

function blocked($r) {
    $n = q("SELECT COUNT(*) FROM reservations
            WHERE play_date = ? AND play_time = ? AND idx <> ?
            AND (status IN ('예약승인', '결제요청', '결제완료') OR (status = '예약신청' AND idx < ?))",
        [$r['play_date'], $r['play_time'], $r['idx'], $r['idx']])->fetchColumn();
    return $n > 0;
}

$tomorrow = date('Y-m-d', strtotime('+1 day'));
q("UPDATE reservations SET status = '결제취소' WHERE status IN ('예약승인', '결제요청') AND play_date <= ?", [$tomorrow]);

require __DIR__ . '/layout.php';
