<?php
require 'inc/db.php';
head('statistics', 'statistics');
?>

<section class="sub-visual sv-stat">
    <div class="container">
        <div class="sv-icon"><img src="./images/ico-stat.svg" alt=""></div>
        <div>
            <h2>statistics</h2>
            <p>skills baseball park 방문자 통계</p>
        </div>
        <div class="path"><span>HOME</span><span><strong>STATISTICS</strong></span></div>
    </div>
</section>

<section class="sub-sec">
    <div class="container">
        <div class="sec-head">
            <span class="label">VISITORS</span>
            <h2 class="tit">방문자 통계</h2>
            <p>리그와 요일을 고르면 시간대별 방문자 수를 막대 차트와 표로 보여 줍니다.</p>
        </div>
        <div class="stat-box">
            <div class="filters">
                <div class="f-row">
                    <span class="f-tit">리그</span>
                    <div class="seg" id="leagues">
                        <button type="button" data-league="나이트리그" class="on">나이트리그</button>
                        <button type="button" data-league="주말리그">주말리그</button>
                        <button type="button" data-league="새벽리그">새벽리그</button>
                    </div>
                </div>
                <div class="f-row">
                    <span class="f-tit">요일</span>
                    <div class="seg" id="days">
                        <button type="button" data-day="월" class="on">월</button>
                        <button type="button" data-day="화">화</button>
                        <button type="button" data-day="수">수</button>
                        <button type="button" data-day="목">목</button>
                        <button type="button" data-day="금">금</button>
                        <button type="button" data-day="토">토</button>
                        <button type="button" data-day="일">일</button>
                    </div>
                </div>
                <div class="f-row views" id="views">
                    <button type="button" class="btn sm navy" data-view="v">세로로 보기</button>
                    <button type="button" class="btn sm line" data-view="h">가로로 보기</button>
                </div>
            </div>
            <h3 class="stat-tit" id="statTitle">나이트리그 · 월요일 시간대별 방문자 수</h3>
            <div class="stat-body">
                <div class="chart v" id="chart"></div>
                <table class="table visit-table" id="visitTable"></table>
            </div>
        </div>
    </div>
</section>

<script src="./js/statistics.js"></script>
<?php foot(); ?>
