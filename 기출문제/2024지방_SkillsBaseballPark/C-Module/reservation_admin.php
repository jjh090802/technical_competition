<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>reservation | skills baseball park</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<header class="header" id="header">
    <div class="container">
        <h1 class="logo"><a href="./"><img src="./images/logo.png" alt="skills baseball park"></a></h1>
        <nav class="nav">
                            <a href="./information">information</a>
                            <a href="./statistics">statistics</a>
                            <a href="./reservation" class="on">reservation</a>
                            <a href="./goods">goods</a>
                    </nav>
        <div class="util">
                            <span class="who"><b>관리자</b> 님 · 관리자</span>
                <a href="./logout">로그아웃</a>
                <a href="./mypage" class="strong">마이페이지</a>
                    </div>
    </div>
</header>

<section class="sub-visual sv-resv">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-resv.svg" alt=""></div>
        <div>
            <h2>reservation</h2>
            <p>구장 예약 신청과 예약 현황</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>RESERVATION</strong></span></div>
    </div>
</section>

<section class="sub-sec">
    <div class="container">
        <div class="sec-head">
            <span class="label">ADMIN</span>
            <h2 class="tit">휴일 지정</h2>
            <p>날짜만 고르면 그날 전체가, 경기 시간까지 고르면 그 시간만 예약이 막힙니다.</p>
        </div>
        <div class="admin-row">
            <form method="post" action="./reservation" class="panel holiday-form">
                <input type="hidden" name="action" value="holiday">
                <label class="form-label" for="hdate">날짜</label>
                <input class="ipt" type="date" id="hdate" name="hdate" required>
                <label class="form-label" for="slot">리그 · 경기 시간</label>
                <select class="ipt" id="slot" name="slot">
                    <option value="">하루 전체 (모든 리그, 모든 시간)</option>
                                            <option value="나이트리그|19">나이트리그 19시</option>
                                            <option value="나이트리그|23">나이트리그 23시</option>
                                            <option value="주말리그|9">주말리그 09시</option>
                                            <option value="주말리그|13">주말리그 13시</option>
                                            <option value="주말리그|15">주말리그 15시</option>
                                            <option value="새벽리그|4">새벽리그 04시</option>
                                            <option value="새벽리그|7">새벽리그 07시</option>
                                    </select>
                <button class="btn wide" type="submit">휴일 지정</button>
            </form>
            <div class="panel holiday-list">
                <h3 class="sub-tit">지정한 휴일</h3>
                <table class="table list">
                    <thead><tr><th>날짜</th><th>범위</th><th>해제</th></tr></thead>
                    <tbody>
                                            <tr>
                            <td>2026-10-28</td>
                            <td>주말리그 15시</td>
                            <td>
                                <form method="post" action="./reservation">
                                    <input type="hidden" name="action" value="unholiday">
                                    <button class="btn sm line" name="id" value="1">해제</button>
                                </form>
                            </td>
                        </tr>
                                            <tr>
                            <td>2026-10-09</td>
                            <td>하루 전체</td>
                            <td>
                                <form method="post" action="./reservation">
                                    <input type="hidden" name="action" value="unholiday">
                                    <button class="btn sm line" name="id" value="2">해제</button>
                                </form>
                            </td>
                        </tr>
                                                            </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="sub-sec gray">
    <div class="container">
        <div class="sec-head">
            <span class="label">PAYMENT</span>
            <h2 class="tit">결제승인 목록</h2>
            <p>경기 하루 전 0시까지 결제하지 않은 예약은 자동으로 취소됩니다.</p>
        </div>
        <div class="panel">
            <table class="table list">
                <thead>
                    <tr><th>예약자ID</th><th>예약자 이름</th><th>리그</th><th>날짜</th><th>시간</th><th>최소인원</th><th>사용료</th><th>결제상태</th><th>결제승인</th></tr>
                </thead>
                <tbody>
                                    <tr class="">
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>주말리그</td>
                        <td>2026-10-31</td>
                        <td>15시</td>
                        <td>20명</td>
                        <td>100,000원</td>
                        <td><span class="chip ">결제전</span></td>
                        <td>
                            <form method="post" action="./reservation">
                                <input type="hidden" name="action" value="pay_ok">
                                <button class="btn sm navy" name="id" value="7" disabled>결제승인</button>
                            </form>
                        </td>
                    </tr>
                                    <tr class="">
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>주말리그</td>
                        <td>2026-10-24</td>
                        <td>13시</td>
                        <td>22명</td>
                        <td>102,000원</td>
                        <td><span class="chip gold">결제요청</span></td>
                        <td>
                            <form method="post" action="./reservation">
                                <input type="hidden" name="action" value="pay_ok">
                                <button class="btn sm navy" name="id" value="5" >결제승인</button>
                            </form>
                        </td>
                    </tr>
                                    <tr class="">
                        <td>seojun07</td>
                        <td>박서준</td>
                        <td>주말리그</td>
                        <td>2026-10-17</td>
                        <td>09시</td>
                        <td>30명</td>
                        <td>110,000원</td>
                        <td><span class="chip green">결제완료</span></td>
                        <td>
                            <form method="post" action="./reservation">
                                <input type="hidden" name="action" value="pay_ok">
                                <button class="btn sm navy" name="id" value="3" disabled>결제승인</button>
                            </form>
                        </td>
                    </tr>
                                    <tr class="">
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>나이트리그</td>
                        <td>2026-10-16</td>
                        <td>19시</td>
                        <td>25명</td>
                        <td>55,000원</td>
                        <td><span class="chip green">결제완료</span></td>
                        <td>
                            <form method="post" action="./reservation">
                                <input type="hidden" name="action" value="pay_ok">
                                <button class="btn sm navy" name="id" value="1" disabled>결제승인</button>
                            </form>
                        </td>
                    </tr>
                                    <tr class="past">
                        <td>yuna99</td>
                        <td>최유나</td>
                        <td>나이트리그</td>
                        <td>2026-09-25 <small>(지난 경기)</small></td>
                        <td>19시</td>
                        <td>28명</td>
                        <td>58,000원</td>
                        <td><span class="chip green">결제완료</span></td>
                        <td>
                            <form method="post" action="./reservation">
                                <input type="hidden" name="action" value="pay_ok">
                                <button class="btn sm navy" name="id" value="10" disabled>결제승인</button>
                            </form>
                        </td>
                    </tr>
                                                </tbody>
            </table>
        </div>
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
