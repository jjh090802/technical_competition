<?php
$db = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE DATABASE IF NOT EXISTS ball2024 DEFAULT CHARSET utf8mb4");
$db->exec("USE ball2024");

$db->exec("CREATE TABLE IF NOT EXISTS users (
    idx INT AUTO_INCREMENT PRIMARY KEY,
    id VARCHAR(50) NOT NULL UNIQUE,
    pw VARCHAR(255) NOT NULL,
    name VARCHAR(50) NOT NULL,
    role VARCHAR(10) NOT NULL,
    last_login DATETIME NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS reservations (
    idx INT AUTO_INCREMENT PRIMARY KEY,
    user_idx INT NOT NULL,
    league VARCHAR(10) NOT NULL,
    play_date DATE NOT NULL,
    play_time INT NOT NULL,
    people INT NOT NULL,
    fee INT NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT '예약신청'
)");

$db->exec("CREATE TABLE IF NOT EXISTS holidays (
    idx INT AUTO_INCREMENT PRIMARY KEY,
    hdate DATE NOT NULL,
    league VARCHAR(10) NULL,
    play_time INT NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS goods (
    idx INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS wishes (
    idx INT AUTO_INCREMENT PRIMARY KEY,
    user_idx INT NOT NULL,
    goods_idx INT NOT NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS carts (
    idx INT AUTO_INCREMENT PRIMARY KEY,
    user_idx INT NOT NULL,
    goods_idx INT NOT NULL,
    count INT NOT NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS orders (
    idx INT AUTO_INCREMENT PRIMARY KEY,
    user_idx INT NOT NULL,
    goods_idx INT NOT NULL,
    price INT NOT NULL,
    count INT NOT NULL,
    total INT NOT NULL,
    how VARCHAR(10) NOT NULL,
    created_at DATETIME NOT NULL
)");

$add = $db->prepare("INSERT IGNORE INTO users (id, pw, name, role) VALUES (?, ?, ?, ?)");
$add->execute(['admin', password_hash('1234', PASSWORD_DEFAULT), '관리자', '관리자']);
$add->execute(['manager', password_hash('1234', PASSWORD_DEFAULT), '담당자', '담당자']);

if ($db->query("SELECT COUNT(*) FROM goods")->fetchColumn() == 0) {
    $text = file_get_contents('data/goods.json');
    $text = preg_replace('/"idx":\s*0*(\d+)/', '"idx": $1', $text);
    $list = json_decode($text, true)['data'];

    $add = $db->prepare("INSERT INTO goods (name, price, image, description) VALUES (?, ?, ?, ?)");
    foreach ($list as $g) {
        $price = (int) str_replace(',', '', $g['price']);
        $desc = "skills baseball park 공식 {$g['group']} 굿즈 '{$g['title']}' 입니다.\n"
              . "누적 판매량 " . number_format($g['sale']) . "개의 인기 상품입니다.";
        $add->execute([$g['title'], $price, 'images/' . $g['img'], $desc]);
    }
}

echo 'setup 완료: DB ball2024, 테이블 7개, 관리자·담당자 계정, 기본 상품';
