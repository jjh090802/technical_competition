<?php
require 'inc/db.php';
header('Content-Type: application/json; charset=utf-8');

$id = trim($_POST['id'] ?? '');

if (!preg_match('/^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9]{4,20}$/', $id)) {
    $result = ['ok' => false, 'message' => 'ID는 영문과 숫자를 섞어 4~20자로 입력해주세요.'];
} elseif (q("SELECT COUNT(*) FROM users WHERE id = ?", [$id])->fetchColumn() > 0) {
    $result = ['ok' => false, 'message' => '사용 중인 ID입니다.'];
} else {
    $result = ['ok' => true, 'message' => '사용 가능한 ID입니다.'];
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
