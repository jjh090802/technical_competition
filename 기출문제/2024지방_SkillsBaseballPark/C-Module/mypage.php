<?php
require 'inc/db.php';

if (!me()) go('로그인 후 이용할 수 있습니다.', 'login');

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? 0;

if (role() == '일반회원' && $action == 'pay') {
    $n = q("UPDATE reservations SET status = '결제요청' WHERE idx = ? AND user_idx = ? AND status = '예약승인'", [$id, me()['idx']])->rowCount();
    go($n ? '결제를 요청했습니다. 관리자가 승인하면 결제완료가 됩니다.' : '결제할 수 없는 예약입니다.', 'mypage#resv');
}

if (role() == '일반회원' && $action == 'unwish') {
    q("DELETE FROM wishes WHERE idx = ? AND user_idx = ?", [$id, me()['idx']]);
    go('관심 goods 에서 뺐습니다.', 'mypage#wish');
}

if (role() == '일반회원' && $action == 'buy_cart') {
    $c = q("SELECT c.*, g.price FROM carts c JOIN goods g ON c.goods_idx = g.idx WHERE c.idx = ? AND c.user_idx = ?", [$id, me()['idx']])->fetch();
    if ($c) {
        q("INSERT INTO orders (user_idx, goods_idx, price, count, total, how, created_at) VALUES (?, ?, ?, ?, ?, '장바구니', ?)",
            [me()['idx'], $c['goods_idx'], $c['price'], $c['count'], $c['price'] * $c['count'], date('Y-m-d H:i:s')]);
        q("DELETE FROM carts WHERE idx = ?", [$c['idx']]);
    }
    go('구매가 완료되었습니다.', 'mypage#orders');
}

if (role() == '일반회원') {
    $resv = q("SELECT * FROM reservations WHERE user_idx = ? ORDER BY play_date DESC, play_time DESC", [me()['idx']])->fetchAll();
    $wishes = q("SELECT w.idx, g.idx AS goods_idx, g.name, g.price, g.image FROM wishes w JOIN goods g ON w.goods_idx = g.idx WHERE w.user_idx = ? ORDER BY w.idx DESC", [me()['idx']])->fetchAll();
    $carts = q("SELECT c.idx, c.count, g.idx AS goods_idx, g.name, g.price, g.image FROM carts c JOIN goods g ON c.goods_idx = g.idx WHERE c.user_idx = ? ORDER BY c.idx DESC", [me()['idx']])->fetchAll();
    $orders = q("SELECT o.*, g.name, g.image FROM orders o JOIN goods g ON o.goods_idx = g.idx WHERE o.user_idx = ? ORDER BY o.total DESC", [me()['idx']])->fetchAll();
}

head('mypage');
?>

<section class="sub-visual sv-info">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-user.svg" alt=""></div>
        <div>
            <h2>mypage</h2>
            <p><?= e(me()['name']) ?> 님의 마이페이지</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>MYPAGE</strong></span></div>
    </div>
</section>

<?php if (role() != '일반회원'): ?>

<section class="sub-sec">
    <div class="container">
        <div class="panel staff">
            <h2 class="tit"><?= role() ?> 메뉴</h2>
            <p>예약과 goods 관리는 각 페이지에서 할 수 있습니다.</p>
            <?php if (role() == '담당자'): ?>
                <a href="./reservation" class="btn navy">예약 승인 관리</a>
                <a href="./goods" class="btn">goods 등록</a>
            <?php else: ?>
                <a href="./reservation" class="btn navy">휴일 지정 · 결제승인</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php else: ?>

<nav class="sub-tabs">
    <div class="container">
        <a href="./mypage#resv">예약정보</a>
        <a href="./mypage#wish">관심goods</a>
        <a href="./mypage#cart">장바구니</a>
        <a href="./mypage#orders">구매리스트</a>
    </div>
</nav>

<section class="sub-sec" id="resv">
    <div class="container">
        <h2 class="tit">예약정보</h2>
        <div class="panel">
            <table class="table list">
                <thead><tr><th>리그</th><th>날짜</th><th>시간</th><th>최소인원</th><th>사용료</th><th>승인상태</th></tr></thead>
                <tbody>
                <?php foreach ($resv as $r): ?>
                    <tr>
                        <td><?= $r['league'] ?></td>
                        <td><?= $r['play_date'] ?></td>
                        <td><?= hour($r['play_time']) ?></td>
                        <td><?= $r['people'] ?>명</td>
                        <td><?= won($r['fee']) ?></td>
                        <td>
                            <?php if ($r['status'] == '예약승인'): ?>
                                <form method="post" action="./mypage">
                                    <input type="hidden" name="action" value="pay">
                                    <button class="btn sm" name="id" value="<?= $r['idx'] ?>">결제</button>
                                </form>
                            <?php elseif ($r['status'] == '예약신청'): ?>
                                <span class="chip">예약신청</span>
                            <?php elseif ($r['status'] == '결제요청'): ?>
                                <span class="chip gold">결제승인전</span>
                            <?php elseif ($r['status'] == '결제완료'): ?>
                                <span class="chip green">결제완료</span>
                            <?php elseif ($r['status'] == '승인불가'): ?>
                                <span class="chip red">승인 불가</span>
                            <?php else: ?>
                                <span class="chip red">결제취소</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$resv): ?>
                    <tr><td colspan="6">예약한 내역이 없습니다.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="sub-sec gray" id="wish">
    <div class="container">
        <h2 class="tit">관심goods</h2>
        <ul class="my-goods">
            <?php foreach ($wishes as $w): ?>
            <li>
                <img src="./<?= e($w['image']) ?>" alt="<?= e($w['name']) ?>">
                <div class="txt">
                    <h3><a href="./goods/<?= $w['goods_idx'] ?>"><?= e($w['name']) ?></a></h3>
                    <p class="price"><?= won($w['price']) ?></p>
                </div>
                <form method="post" action="./mypage">
                    <input type="hidden" name="action" value="unwish">
                    <button class="btn sm line" name="id" value="<?= $w['idx'] ?>">빼기</button>
                </form>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php if (!$wishes): ?><p class="help">관심 goods 가 없습니다.</p><?php endif; ?>
    </div>
</section>

<section class="sub-sec" id="cart">
    <div class="container">
        <h2 class="tit">장바구니</h2>
        <ul class="my-goods">
            <?php foreach ($carts as $c): ?>
            <li>
                <img src="./<?= e($c['image']) ?>" alt="<?= e($c['name']) ?>">
                <div class="txt">
                    <h3><a href="./goods/<?= $c['goods_idx'] ?>"><?= e($c['name']) ?></a></h3>
                    <p class="price"><?= won($c['price']) ?> × <?= $c['count'] ?>개 = <b><?= won($c['price'] * $c['count']) ?></b></p>
                </div>
                <form method="post" action="./mypage">
                    <input type="hidden" name="action" value="buy_cart">
                    <button class="btn sm" name="id" value="<?= $c['idx'] ?>">구매</button>
                </form>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php if (!$carts): ?><p class="help">장바구니가 비어 있습니다.</p><?php endif; ?>
    </div>
</section>

<section class="sub-sec gray" id="orders">
    <div class="container">
        <h2 class="tit">구매리스트</h2>
        <div class="panel">
            <table class="table list">
                <thead><tr><th>사진</th><th>goods명</th><th>단가</th><th>개수</th><th>가격</th><th>구매 방법</th><th>구매일</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><img class="thumb" src="./<?= e($o['image']) ?>" alt="<?= e($o['name']) ?>"></td>
                        <td><a href="./goods/<?= $o['goods_idx'] ?>"><?= e($o['name']) ?></a></td>
                        <td><?= won($o['price']) ?></td>
                        <td><?= $o['count'] ?>개</td>
                        <td><strong><?= won($o['total']) ?></strong></td>
                        <td><?= $o['how'] ?></td>
                        <td><?= substr($o['created_at'], 0, 10) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$orders): ?>
                    <tr><td colspan="7">구매한 내역이 없습니다.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php endif; ?>

<?php foot(); ?>
