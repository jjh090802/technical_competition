<?php
require 'inc/db.php';

$g = q("SELECT * FROM goods WHERE idx = ?", [$_GET['id'] ?? 0])->fetch();
if (!$g) go('없는 상품입니다.', 'goods');

$action = $_POST['action'] ?? '';
if ($action != '') {
    if (role() != '일반회원') go('로그인한 일반회원만 이용할 수 있습니다.', 'login');

    $count = (int) ($_POST['count'] ?? 1);
    if ($count < 1 || $count > 10) $count = 1;

    if ($action == 'wish') {
        $has = q("SELECT COUNT(*) FROM wishes WHERE user_idx = ? AND goods_idx = ?", [me()['idx'], $g['idx']])->fetchColumn();
        if ($has == 0) {
            q("INSERT INTO wishes (user_idx, goods_idx) VALUES (?, ?)", [me()['idx'], $g['idx']]);
        }
        go('관심 goods 에 등록했습니다.', 'mypage#wish');
    }
    if ($action == 'cart') {
        q("INSERT INTO carts (user_idx, goods_idx, count) VALUES (?, ?, ?)", [me()['idx'], $g['idx'], $count]);
        go('장바구니에 담았습니다.', 'mypage#cart');
    }
}

$off = role() == '일반회원' ? '' : 'disabled';

head('goods', 'goods');
?>

<section class="sub-visual sv-goods">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-goods.svg" alt=""></div>
        <div>
            <h2>goods</h2>
            <p>skills baseball park 공식 굿즈</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>GOODS</strong></span></div>
    </div>
</section>

<section class="sub-sec">
    <div class="container">
        <div class="detail">
            <div class="detail-pic"><img src="./<?= e($g['image']) ?>" alt="<?= e($g['name']) ?>"></div>
            <form class="detail-info" method="post" action="./goods/<?= $g['idx'] ?>">
                <span class="label">GOODS</span>
                <h2 class="tit"><?= e($g['name']) ?></h2>
                <p class="detail-price"><?= won($g['price']) ?></p>
                <label class="form-label" for="count">개수</label>
                <select class="ipt count" id="count" name="count">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?>개</option>
                    <?php endfor; ?>
                </select>
                <div class="detail-btns">
                    <button class="btn line" name="action" value="wish" <?= $off ?>>♡ 관심goods 등록</button>
                    <button class="btn navy" name="action" value="cart" <?= $off ?>>장바구니</button>
                    <button class="btn" formaction="./goods/<?= $g['idx'] ?>/buy" <?= $off ?>>바로구매</button>
                </div>
                <?php if ($off): ?>
                    <p class="help">관심goods, 장바구니, 바로구매는 로그인한 일반회원만 이용할 수 있습니다.</p>
                <?php endif; ?>
                <a href="./goods" class="back">← goods 목록으로</a>
            </form>
        </div>
        <div class="desc">
            <h3 class="sub-tit">goods 상세설명</h3>
            <p><?= nl2br(e($g['description'])) ?></p>
        </div>
    </div>
</section>

<?php foot(); ?>
