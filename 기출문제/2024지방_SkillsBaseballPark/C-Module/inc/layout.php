<?php
function head($title = '', $menu = '') {
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title><?= $title ? "$title | " : '' ?>skills baseball park</title>
    <base href="<?= e(ROOT) ?>">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<header class="header" id="header">
    <div class="container">
        <h1 class="logo"><a href="./"><img src="./images/logo.png" alt="skills baseball park"></a></h1>
        <nav class="nav">
            <?php foreach (['information', 'statistics', 'reservation', 'goods'] as $m): ?>
                <a href="./<?= $m ?>" class="<?= $menu == $m ? 'on' : '' ?>"><?= $m ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="util">
            <?php if (me()): ?>
                <span class="who"><b><?= e(me()['name']) ?></b> 님 · <?= role() ?></span>
                <a href="./logout">로그아웃</a>
                <a href="./mypage" class="strong">마이페이지</a>
            <?php else: ?>
                <a href="./login">로그인</a>
                <a href="./join" class="strong">회원가입</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php
}

function foot() {
?>
<footer class="footer">
    <div class="container">
        <img src="./images/logo-white.png" alt="skills baseball park">
        <div class="f-info">
            <p><span>Call</span>142-3677 <span>Email</span>help@skillsbaseballpark.com</p>
            <p><span>Address</span>(12345) 서울특별서 중구 중북로 71</p>
            <p class="copy">Copyrightⓒ Skills baseball park. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="./js/site.js"></script>
</body>
</html>
<?php
}
