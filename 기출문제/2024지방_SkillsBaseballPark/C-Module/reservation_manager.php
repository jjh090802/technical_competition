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
                            <span class="who"><b>담당자</b> 님 · 담당자</span>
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
            <span class="label">MANAGER</span>
            <h2 class="tit">예약 승인 관리</h2>
            <p>같은 리그·날짜·시간에 먼저 신청한 예약이 있으면 승인 불가입니다. 승인 불가인 예약만 삭제할 수 있습니다.</p>
        </div>
        <form method="post" action="./reservation" class="panel">
            <table class="table list">
                <thead>
                    <tr><th>선택</th><th>예약자ID</th><th>예약자 이름</th><th>리그</th><th>날짜</th><th>시간</th><th>최소인원</th><th>사용료</th><th>예약가능여부</th><th>예약승인</th><th>삭제</th></tr>
                </thead>
                <tbody>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="1"></td>
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>나이트리그</td>
                        <td>2026-10-16</td>
                        <td>19시</td>
                        <td>25명</td>
                        <td>55,000원</td>
                        <td><span class="chip navy">승인완료</span></td>
                        <td><button class="btn sm navy" name="approve" value="1" disabled>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="1" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="3"></td>
                        <td>seojun07</td>
                        <td>박서준</td>
                        <td>주말리그</td>
                        <td>2026-10-17</td>
                        <td>09시</td>
                        <td>30명</td>
                        <td>110,000원</td>
                        <td><span class="chip navy">승인완료</span></td>
                        <td><button class="btn sm navy" name="approve" value="3" disabled>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="3" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="5"></td>
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>주말리그</td>
                        <td>2026-10-24</td>
                        <td>13시</td>
                        <td>22명</td>
                        <td>102,000원</td>
                        <td><span class="chip navy">승인완료</span></td>
                        <td><button class="btn sm navy" name="approve" value="5" disabled>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="5" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="6"></td>
                        <td>yuna99</td>
                        <td>최유나</td>
                        <td>주말리그</td>
                        <td>2026-10-24</td>
                        <td>13시</td>
                        <td>26명</td>
                        <td>106,000원</td>
                        <td><span class="chip red">승인 불가</span></td>
                        <td><button class="btn sm navy" name="approve" value="6" disabled>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="6" >삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="7"></td>
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>주말리그</td>
                        <td>2026-10-31</td>
                        <td>15시</td>
                        <td>20명</td>
                        <td>100,000원</td>
                        <td><span class="chip navy">승인완료</span></td>
                        <td><button class="btn sm navy" name="approve" value="7" disabled>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="7" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="8"></td>
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>새벽리그</td>
                        <td>2026-10-21</td>
                        <td>07시</td>
                        <td>20명</td>
                        <td>30,000원</td>
                        <td><span class="chip green">예약 가능</span></td>
                        <td><button class="btn sm navy" name="approve" value="8" >예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="8" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="9"></td>
                        <td>minsu88</td>
                        <td>김민수</td>
                        <td>나이트리그</td>
                        <td>2026-10-02</td>
                        <td>23시</td>
                        <td>20명</td>
                        <td>50,000원</td>
                        <td><span class="chip ">결제취소</span></td>
                        <td><button class="btn sm navy" name="approve" value="9" disabled>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="9" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="10"></td>
                        <td>yuna99</td>
                        <td>최유나</td>
                        <td>나이트리그</td>
                        <td>2026-09-25</td>
                        <td>19시</td>
                        <td>28명</td>
                        <td>58,000원</td>
                        <td><span class="chip navy">승인완료</span></td>
                        <td><button class="btn sm navy" name="approve" value="10" disabled>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="10" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="11"></td>
                        <td>jieun24</td>
                        <td>이지은</td>
                        <td>새벽리그</td>
                        <td>2026-10-22</td>
                        <td>04시</td>
                        <td>20명</td>
                        <td>30,000원</td>
                        <td><span class="chip green">예약 가능</span></td>
                        <td><button class="btn sm navy" name="approve" value="11" >예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="11" disabled>삭제</button></td>
                    </tr>
                                    <tr>
                        <td><input type="checkbox" name="ids[]" value="12"></td>
                        <td>seojun07</td>
                        <td>박서준</td>
                        <td>나이트리그</td>
                        <td>2026-10-30</td>
                        <td>23시</td>
                        <td>21명</td>
                        <td>51,000원</td>
                        <td><span class="chip green">예약 가능</span></td>
                        <td><button class="btn sm navy" name="approve" value="12" >예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="12" disabled>삭제</button></td>
                    </tr>
                                                </tbody>
            </table>
            <div class="panel-foot">
                <span>체크한 예약 중 <b>승인 불가</b>인 것만 삭제됩니다.</span>
                <button class="btn sm line" name="delete" value="0">선택 삭제</button>
            </div>
        </form>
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
