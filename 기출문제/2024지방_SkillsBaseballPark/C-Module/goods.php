<?php
require 'inc/db.php';

if (role() == '담당자' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = (int) ($_POST['price'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $file = $_FILES['image'] ?? null;

    if ($name == '' || $price < 1 || $desc == '') {
        go('상품명, 가격, 상세설명을 모두 입력해주세요.', 'goods');
    }
    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if (!$file || $file['error'] != 0 || !in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        go('사진 파일(jpg, png, gif, webp)을 올려주세요.', 'goods');
    }

    $path = 'uploads/' . uniqid() . '.' . $ext;
    move_uploaded_file($file['tmp_name'], $path);

    q("INSERT INTO goods (name, price, image, description) VALUES (?, ?, ?, ?)", [$name, $price, $path, $desc]);
    go('goods 를 등록했습니다.', 'goods');
}

$goods = q("SELECT * FROM goods ORDER BY idx DESC")->fetchAll();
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

<?php if (role() == '담당자'): ?>
<section class="sub-sec gray">
    <div class="container">
        <div class="sec-head">
            <span class="label">MANAGER</span>
            <h2 class="tit">goods 등록</h2>
            <p>등록한 상품은 아래 goods 목록에 바로 나타납니다.</p>
        </div>
        <form class="panel goods-form" method="post" action="./goods" enctype="multipart/form-data">
            <div>
                <label class="form-label" for="gImage">사진</label>
                <input class="ipt file" type="file" id="gImage" name="image" accept="image/*" required>
                <label class="form-label" for="gName">상품명</label>
                <input class="ipt" type="text" id="gName" name="name" required>
                <label class="form-label" for="gPrice">가격 (원)</label>
                <input class="ipt" type="number" id="gPrice" name="price" min="1" required>
            </div>
            <div>
                <label class="form-label" for="gDesc">goods 상세설명</label>
                <textarea class="ipt" id="gDesc" name="description" required></textarea>
                <button class="btn wide" type="submit">goods 등록</button>
            </div>
        </form>
    </div>
</section>
<?php endif; ?>

<section class="sub-sec">
    <div class="container">
        <div class="sec-head">
            <span class="label">GOODS SHOP</span>
            <h2 class="tit"><?= role() == '담당자' ? '등록된 goods 목록' : 'skills baseball park GOODS' ?></h2>
            <?php if (role() == '일반회원'): ?>
                <p>관심 goods 와 장바구니에 담아 보세요.</p>
            <?php else: ?>
                <p>관심 goods, 장바구니, 구매는 로그인한 일반회원만 이용할 수 있습니다.</p>
            <?php endif; ?>
        </div>
        <ul class="shop-list">
            <?php foreach ($goods as $g): ?>
            <li>
                <a href="./goods/<?= $g['idx'] ?>" class="pic"><img src="./<?= e($g['image']) ?>" alt="<?= e($g['name']) ?>"></a>
                <div class="txt">
                    <h3><a href="./goods/<?= $g['idx'] ?>"><?= e($g['name']) ?></a></h3>
                    <p class="price"><?= won($g['price']) ?></p>
                </div>
                <form class="shop-btns" method="post" action="./goods/<?= $g['idx'] ?>">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" <?= $off ?>>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" <?= $off ?>>장바구니</button>
                </form>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php foot(); ?>
