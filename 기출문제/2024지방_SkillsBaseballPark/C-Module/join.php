<?php
require 'inc/db.php';

if (me()) go('로그인한 회원은 접근할 수 없습니다.', '');

$error = '';
$id = '';
$name = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = trim($_POST['id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $pw = $_POST['password'] ?? '';
    $captcha = trim($_POST['captcha'] ?? '');

    $answer = $_SESSION['captcha'] ?? '';
    unset($_SESSION['captcha']);

    $rule = '/^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9]{4,20}$/';

    if (!preg_match($rule, $id)) {
        $error = 'ID는 영문과 숫자를 섞어 4~20자로 입력해주세요.';
    } elseif (q("SELECT COUNT(*) FROM users WHERE id = ?", [$id])->fetchColumn() > 0) {
        $error = '사용 중인 ID입니다.';
    } elseif (!preg_match('/^[가-힣]{2,10}$/u', $name)) {
        $error = '이름은 한글로 2~10자 입력해주세요.';
    } elseif (!preg_match($rule, $pw)) {
        $error = 'PW는 영문과 숫자를 섞어 4~20자로 입력해주세요.';
    } elseif ($answer == '' || $captcha !== $answer) {
        $error = '자동입력 방지 문자가 일치하지 않습니다.';
    } else {
        q("INSERT INTO users (id, pw, name, role) VALUES (?, ?, ?, '일반회원')", [$id, password_hash($pw, PASSWORD_DEFAULT), $name]);
        go('관리자 승인 대기 중입니다.', 'login');
    }
}

head('join');
?>

<section class="sub-visual sv-info">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-user.svg" alt=""></div>
        <div>
            <h2>join</h2>
            <p>skills baseball park 회원이 되어 구장을 예약하세요</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>JOIN</strong></span></div>
    </div>
</section>

<div class="join-modal">
    <form class="join-box" method="post" action="./join">
        <a href="./" class="x" title="닫기">×</a>
        <h2 class="tit">회원가입</h2>

        <label class="form-label" for="joinId">ID</label>
        <div class="with-btn">
            <input class="ipt" type="text" id="joinId" name="id" value="<?= e($id) ?>" placeholder="영문 + 숫자 4~20자" required>
            <button class="btn sm navy" type="button" id="idCheck">중복확인</button>
        </div>
        <p class="help" id="idHelp">영문과 숫자를 섞어서 입력하세요.</p>

        <label class="form-label" for="joinName">이름</label>
        <input class="ipt" type="text" id="joinName" name="name" value="<?= e($name) ?>" placeholder="한글 2~10자" required>

        <label class="form-label" for="joinPw">PW</label>
        <input class="ipt" type="password" id="joinPw" name="password" placeholder="영문 + 숫자 4~20자" required>

        <label class="form-label" for="joinCaptcha">자동입력 방지</label>
        <div class="with-btn">
            <img src="./captcha?<?= time() ?>" alt="자동입력 방지 문자" class="captcha" id="captchaImg">
            <button class="btn sm line" type="button" id="captchaNew">새로고침</button>
        </div>
        <input class="ipt" type="text" id="joinCaptcha" name="captcha" placeholder="그림의 영문·숫자 5글자" maxlength="5" required>

        <?php if ($error): ?>
            <p class="help err"><?= e($error) ?></p>
            <script>alert(<?= json_encode($error) ?>);</script>
        <?php endif; ?>

        <button class="btn wide" type="submit">가입하기</button>
    </form>
</div>

<?php foot(); ?>
