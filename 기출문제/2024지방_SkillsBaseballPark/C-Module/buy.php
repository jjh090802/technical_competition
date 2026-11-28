<?php
require 'inc/db.php';

if (role() != '일반회원') go('로그인한 일반회원만 구매할 수 있습니다.', 'login');

$g = q("SELECT * FROM goods WHERE idx = ?", [$_GET['id'] ?? 0])->fetch();
if (!$g) go('없는 상품입니다.', 'goods');

$count = (int) ($_POST['count'] ?? 1);
if ($count < 1 || $count > 10) $count = 1;
$total = $g['price'] * $count;

if (($_POST['action'] ?? '') == 'order') {
    q("INSERT INTO orders (user_idx, goods_idx, price, count, total, how, created_at) VALUES (?, ?, ?, ?, ?, '바로구매', ?)",
        [me()['idx'], $g['idx'], $g['price'], $count, $total, date('Y-m-d H:i:s')]);
    go('구매 완료', 'mypage#orders');
}

head('goods', 'goods');
?>

<section class="sub-visual sv-goods">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-goods.svg" alt=""></div>
        <div>
            <h2>goods</h2>
            <p>결제하기</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>GOODS</strong></span></div>
    </div>
</section>

<section class="sub-sec">
    <div class="container">
        <form class="pay-box" method="post" action="./goods/<?= $g['idx'] ?>/buy">
            <input type="hidden" name="action" value="order">
            <input type="hidden" name="count" value="<?= $count ?>">
            <img src="./<?= e($g['image']) ?>" alt="<?= e($g['name']) ?>">
            <div class="pay-info">
                <span class="label">PAYMENT</span>
                <h2 class="tit"><?= e($g['name']) ?></h2>
                <p class="pay-calc"><?= won($g['price']) ?> × <?= $count ?>개</p>
                <p class="pay-total">결제 금액 <strong><?= won($total) ?></strong></p>
                <button class="btn wide" type="submit">구매</button>
                <a href="./goods/<?= $g['idx'] ?>" class="back">← 상세로 돌아가기</a>
            </div>
        </form>
    </div>
</section>

<?php foot(); ?>
