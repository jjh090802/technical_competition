<?php
require 'inc/db.php';
head('information', 'information');
?>

<section class="sub-visual sv-info">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-info.svg" alt=""></div>
        <div>
            <h2>information</h2>
            <p>skills baseball park 를 소개합니다</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>INFORMATION</strong></span></div>
    </div>
</section>

<nav class="sub-tabs">
    <div class="container">
        <a href="#intro">skills baseball park 소개</a>
        <a href="#rules">이용수칙</a>
        <a href="#location">오시는 길</a>
    </div>
</nav>

<section class="sub-sec" id="intro">
    <div class="container">
        <div class="intro">
            <div class="intro-txt">
                <span class="label">ABOUT</span>
                <h2 class="tit">Skills baseball park 소개</h2>
                <p>Skills baseball park는 시민들의 복리증진을 위하여 설치되었으며, 시민들의 건강 및 복지향상과 시민들에게 편리한 시설물 이용을 위한 야구장입니다.</p>
                <ul class="point">
                    <li>야구를 사랑하며 즐기는 생활체육인들이 모이는 곳</li>
                    <li>다양한 즐거움과 감동을 선사하는 곳</li>
                </ul>
                <strong class="sign">Skills baseball park</strong>
            </div>
            <img src="./images/02.jpg" alt="하늘에서 본 야구장">
        </div>

        <ul class="facility">
            <li><em>FIELD</em><h4>구장</h4><p>야구장 1면</p></li>
            <li><em>TOWER POLE</em><h4>타워폴</h4><p>24본</p></li>
            <li><em>LIGHTING</em><h4>조명</h4><p>조명타워 6기, 조명등</p></li>
        </ul>

        <div class="fee">
            <div class="fee-time">
                <h4>전용사용료 · 이용시간</h4>
                <strong>4시간</strong>
                <p>한 번 예약하면 4시간 동안 구장을 전용으로 사용합니다.</p>
            </div>
            <table class="table">
                <caption>이용요금</caption>
                <thead>
                    <tr><th>구분</th><th>평일</th><th>주말 및 공휴일</th></tr>
                </thead>
                <tbody>
                    <tr><th>주간</th><td><strong>40,000원</strong></td><td><strong>60,000원</strong></td></tr>
                    <tr><th>야간</th><td><strong>70,000원</strong></td><td><strong>90,000원</strong></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="sub-sec gray" id="rules">
    <div class="container">
        <div class="sec-head">
            <span class="label">RULES</span>
            <h2 class="tit">Skills baseball park 이용수칙</h2>
            <p>모두가 즐거운 경기를 위해 꼭 지켜 주세요.</p>
        </div>
        <ul class="rules">
            <li><b>01</b><p>이용자는 경기장을 사용함에 있어 사용목적 외 사용과 공공질서를 무시한 행위 및 취사 행위, 장내가 문란한 행위를 하실 수 없습니다.</p></li>
            <li><b>02</b><p>경기장 사용 중 시설물 등을 훼손 또는 망실하였을 경우 변상해야 합니다.</p></li>
            <li><b>03</b><p>당일 경기 및 연습으로 시설 내에 발생한 모든 인적 또는 물적사고(안전사고)등에 대하여 형사 및 민사상 책임이 있습니다.</p></li>
            <li><b>04</b><p>행사가 끝난 후 경기장 주변을 청결히 하고 행사로 발생한 쓰레기 및 각종 오물을 처리하여 다음 경기장 사용에 지장이 없도록 하여야 합니다.</p></li>
        </ul>
    </div>
</section>

<section class="sub-sec" id="location">
    <div class="container">
        <div class="sec-head">
            <span class="label">LOCATION</span>
            <h2 class="tit">오시는 길</h2>
            <p>빨간 화살표의 진입로를 따라 들어오세요.</p>
        </div>
        <div class="location">
            <div>
                <div class="map"><img src="./images/map.svg" alt="skills baseball park 약도"></div>
                <div class="map-legend">
                    <span><i class="c-red"></i>진입로 · 휴일맞춤버스</span>
                    <span><i class="c-green"></i>공원</span>
                    <span><i class="c-blue"></i>강 · 호수</span>
                    <span><i class="c-navy"></i>skills baseball park</span>
                </div>
            </div>
            <ul class="way">
                <li><h4>주소</h4><p>(12345) 서울특별서 중구 중북로 71</p></li>
                <li><h4>연락처</h4><p>Call 142-3677<br>help@skillsbaseballpark.com</p></li>
                <li><h4>휴일맞춤버스</h4><p>하차장에서 내려 진입로를 따라 걸어오세요. 돌아가실 때는 하늘공원 옆 승차장을 이용합니다.</p></li>
                <li><h4>자가용</h4><p>북쪽 큰길, 회전 교차로, 남쪽 길의 진입로 네 곳으로 들어올 수 있습니다.</p></li>
            </ul>
        </div>
    </div>
</section>

<?php foot(); ?>
