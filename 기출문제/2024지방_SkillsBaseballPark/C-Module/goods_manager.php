<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>goods | skills baseball park</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<header class="header" id="header">
    <div class="container">
        <h1 class="logo"><a href="./"><img src="./images/logo.png" alt="skills baseball park"></a></h1>
        <nav class="nav">
                            <a href="./information">information</a>
                            <a href="./statistics">statistics</a>
                            <a href="./reservation">reservation</a>
                            <a href="./goods" class="on">goods</a>
                    </nav>
        <div class="util">
                            <span class="who"><b>담당자</b> 님 · 담당자</span>
                <a href="./logout">로그아웃</a>
                <a href="./mypage" class="strong">마이페이지</a>
                    </div>
    </div>
</header>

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

<section class="sub-sec">
    <div class="container">
        <div class="sec-head">
            <span class="label">GOODS SHOP</span>
            <h2 class="tit">등록된 goods 목록</h2>
            <p>관심 goods, 장바구니, 구매는 로그인한 일반회원만 이용할 수 있습니다.</p>
        </div>
        <ul class="shop-list">
                        <li>
                <a href="./goods/12" class="pic"><img src="./uploads/6af7e700975e3.jpg" alt="알루미늄 배트"></a>
                <div class="txt">
                    <h3><a href="./goods/12">알루미늄 배트</a></h3>
                    <p class="price">89,000원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/12">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/11" class="pic"><img src="./uploads/6af7e700966ec.jpg" alt="공인구 1다스"></a>
                <div class="txt">
                    <h3><a href="./goods/11">공인구 1다스</a></h3>
                    <p class="price">36,000원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/11">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/10" class="pic"><img src="./images/goods/10.jpg" alt="체육복바지"></a>
                <div class="txt">
                    <h3><a href="./goods/10">체육복바지</a></h3>
                    <p class="price">10,000원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/10">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/9" class="pic"><img src="./images/goods/09.jpg" alt="세트"></a>
                <div class="txt">
                    <h3><a href="./goods/9">세트</a></h3>
                    <p class="price">115,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/9">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/8" class="pic"><img src="./images/goods/08.jpg" alt="모자"></a>
                <div class="txt">
                    <h3><a href="./goods/8">모자</a></h3>
                    <p class="price">7,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/8">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/7" class="pic"><img src="./images/goods/07.jpg" alt="베트"></a>
                <div class="txt">
                    <h3><a href="./goods/7">베트</a></h3>
                    <p class="price">32,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/7">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/6" class="pic"><img src="./images/goods/06.jpg" alt="헬멧"></a>
                <div class="txt">
                    <h3><a href="./goods/6">헬멧</a></h3>
                    <p class="price">143,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/6">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/5" class="pic"><img src="./images/goods/05.jpg" alt="글러브"></a>
                <div class="txt">
                    <h3><a href="./goods/5">글러브</a></h3>
                    <p class="price">7,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/5">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/4" class="pic"><img src="./images/goods/04.jpg" alt="응원풍선"></a>
                <div class="txt">
                    <h3><a href="./goods/4">응원풍선</a></h3>
                    <p class="price">12,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/4">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/3" class="pic"><img src="./images/goods/03.jpg" alt="키링"></a>
                <div class="txt">
                    <h3><a href="./goods/3">키링</a></h3>
                    <p class="price">13,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/3">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/2" class="pic"><img src="./images/goods/02.jpg" alt="티셔츠"></a>
                <div class="txt">
                    <h3><a href="./goods/2">티셔츠</a></h3>
                    <p class="price">23,000원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/2">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                        <li>
                <a href="./goods/1" class="pic"><img src="./images/goods/01.jpg" alt="바지"></a>
                <div class="txt">
                    <h3><a href="./goods/1">바지</a></h3>
                    <p class="price">3,500원</p>
                </div>
                <form class="shop-btns" method="post" action="./goods/1">
                    <input type="hidden" name="count" value="1">
                    <button class="btn sm line" name="action" value="wish" disabled>♡ 관심goods</button>
                    <button class="btn sm navy" name="action" value="cart" disabled>장바구니</button>
                </form>
            </li>
                    </ul>
    </div>
</section>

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
