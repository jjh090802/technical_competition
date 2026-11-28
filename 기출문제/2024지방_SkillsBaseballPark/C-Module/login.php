<?php
require 'inc/db.php';

if (me()) go('이미 로그인되어 있습니다.', '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = trim($_POST['id'] ?? '');
    $pw = $_POST['password'] ?? '';
    $r = $_POST['role'] ?? '';

    $user = q("SELECT * FROM users WHERE id = ? AND role = ?", [$id, $r])->fetch();

    if (!$user || !password_verify($pw, $user['pw'])) {
        go('회원구분, 아이디 또는 비밀번호를 확인해주세요.', 'login');
    }

    $prev = $user['last_login'];
    q("UPDATE users SET last_login = ? WHERE idx = ?", [date('Y-m-d H:i:s'), $user['idx']]);

    $_SESSION['me'] = ['idx' => $user['idx'], 'id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']];

    if ($prev) go("이전 로그인 일자: $prev", '');
    go('첫 로그인입니다. (이전 로그인 기록이 없습니다)', '');
}

head('login');
?>

<section class="sub-visual sv-info">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-info.svg" alt=""></div>
        <div>
            <h2>login</h2>
            <p>아이디와 비밀번호, 회원구분을 선택해 로그인하세요</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>LOGIN</strong></span></div>
    </div>
</section>

<section class="sub-sec">
    <div class="container">
        <form class="auth" method="post" action="./login">
            <h2 class="tit">로그인</h2>
            <label class="form-label" for="id">아이디</label>
            <input class="ipt" type="text" id="id" name="id" required>
            <label class="form-label" for="password">비밀번호</label>
            <input class="ipt" type="password" id="password" name="password" required>
            <span class="form-label">회원구분</span>
            <div class="roles">
                <label><input type="radio" name="role" value="관리자"><span>관리자</span></label>
                <label><input type="radio" name="role" value="담당자"><span>담당자</span></label>
                <label><input type="radio" name="role" value="일반회원" checked><span>일반회원</span></label>
            </div>
            <button class="btn navy wide" type="submit">로그인</button>
            <p class="auth-foot">아직 회원이 아니신가요? <a href="./join">회원가입</a></p>
        </form>
    </div>
</section>

<?php foot(); ?>
