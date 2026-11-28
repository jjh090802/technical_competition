<?php
require 'inc/db.php';

$action = $_POST['action'] ?? '';
$today = date('Y-m-d');

if ($action == 'reserve') {
    if (role() != '일반회원') go('예약은 로그인한 일반회원만 할 수 있습니다.', 'login');

    $league = $_POST['league'] ?? '';
    $date = $_POST['play_date'] ?? '';
    $time = (int) ($_POST['play_time'] ?? 0);
    $people = (int) ($_POST['people'] ?? 0);

    if (!array_key_exists($league, TIMES) || !in_array($time, TIMES[$league])) {
        go('리그와 시간을 다시 선택해주세요.', 'reservation');
    }
    if (!strtotime($date) || $date < $today) {
        go('오늘 이후의 날짜를 선택해주세요.', 'reservation');
    }
    if ($people < 20) {
        go('최소인원은 20명 이상입니다.', 'reservation');
    }
    if ($time == 4 && date('N', strtotime($date)) == 1 && date('j', strtotime($date)) <= 7) {
        go('매월 첫째 주 월요일 새벽 04시는 예약할 수 없습니다.', 'reservation');
    }
    if (is_holiday($date, $time)) {
        go('해당 날짜는 휴일로 지정되었습니다.', 'reservation');
    }
    $paid = q("SELECT COUNT(*) FROM reservations WHERE play_date = ? AND play_time = ? AND status = '결제완료'", [$date, $time])->fetchColumn();
    if ($paid > 0) {
        go('이미 결제가 완료된 시간입니다. 다른 날짜나 시간을 선택해주세요.', 'reservation');
    }

    q("INSERT INTO reservations (user_idx, league, play_date, play_time, people, fee) VALUES (?, ?, ?, ?, ?, ?)",
        [me()['idx'], $league, $date, $time, $people, fee($league, $people)]);
    go('예약을 신청했습니다. mypage 에서 승인상태를 확인하세요.', 'mypage#resv');
}

if (role() == '담당자' && isset($_POST['approve'])) {
    $r = q("SELECT * FROM reservations WHERE idx = ?", [$_POST['approve']])->fetch();
    if ($r && $r['status'] == '예약신청' && !blocked($r)) {
        q("UPDATE reservations SET status = '예약승인' WHERE idx = ?", [$r['idx']]);
        go('예약을 승인했습니다.', 'reservation');
    }
    go('승인할 수 없는 예약입니다.', 'reservation');
}

if (role() == '담당자' && isset($_POST['delete'])) {
    $ids = $_POST['ids'] ?? [];
    $ids[] = $_POST['delete'];

    $del = [];
    foreach (array_unique($ids) as $id) {
        $r = q("SELECT * FROM reservations WHERE idx = ?", [$id])->fetch();
        if ($r && $r['status'] == '예약신청' && blocked($r)) $del[] = $r['idx'];
    }
    foreach ($del as $id) {
        q("UPDATE reservations SET status = '승인불가' WHERE idx = ?", [$id]);
    }
    go('승인 불가 예약 ' . count($del) . '건을 삭제했습니다.', 'reservation');
}

if (role() == '관리자' && $action == 'holiday') {
    $slot = $_POST['slot'] ?? '';
    $league = null;
    $time = null;
    if ($slot != '') {
        [$league, $time] = explode('|', $slot);
    }
    q("INSERT INTO holidays (hdate, league, play_time) VALUES (?, ?, ?)", [$_POST['hdate'], $league, $time]);
    go('휴일을 지정했습니다.', 'reservation');
}
if (role() == '관리자' && $action == 'unholiday') {
    q("DELETE FROM holidays WHERE idx = ?", [$_POST['id']]);
    go('휴일을 해제했습니다.', 'reservation');
}
if (role() == '관리자' && $action == 'pay_ok') {
    $n = q("UPDATE reservations SET status = '결제완료' WHERE idx = ? AND status = '결제요청'", [$_POST['id']])->rowCount();
    go($n ? '결제를 승인했습니다.' : '결제요청 상태인 예약만 승인할 수 있습니다.', 'reservation');
}

$sql = "SELECT r.*, u.id AS user_id, u.name FROM reservations r JOIN users u ON r.user_idx = u.idx ";

if (role() == '담당자') {
    $list = q($sql . "WHERE r.status <> '승인불가' ORDER BY r.play_date, r.play_time, r.idx")->fetchAll();
} elseif (role() == '관리자') {
    $holidays = q("SELECT * FROM holidays ORDER BY hdate DESC")->fetchAll();
    $list = q($sql . "WHERE r.status IN ('예약승인', '결제요청', '결제완료') ORDER BY r.play_date DESC, r.play_time DESC")->fetchAll();
} else {
    $holidays = q("SELECT * FROM holidays WHERE hdate >= ? ORDER BY hdate", [$today])->fetchAll();
    $list = q($sql . "WHERE r.play_date >= ? AND r.status IN ('예약신청', '예약승인', '결제요청', '결제완료') ORDER BY r.play_date, r.play_time", [$today])->fetchAll();
}

head('reservation', 'reservation');
?>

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

<?php if (role() == '담당자'): ?>

<section class="sub-sec">
    <div class="container">
        <div class="sec-head">
            <span class="label">MANAGER</span>
            <h2 class="tit">예약 승인 관리</h2>
            <p>같은 날짜·시간에 먼저 신청한 예약이 있으면 승인 불가입니다. 승인 불가인 예약만 삭제할 수 있습니다.</p>
        </div>
        <form method="post" action="./reservation" class="panel">
            <table class="table list">
                <thead>
                    <tr><th>선택</th><th>예약자ID</th><th>예약자 이름</th><th>리그</th><th>날짜</th><th>시간</th><th>최소인원</th><th>사용료</th><th>예약가능여부</th><th>예약승인</th><th>삭제</th></tr>
                </thead>
                <tbody>
                <?php foreach ($list as $r):
                    $can_ok = false;
                    $can_del = false;
                    if ($r['status'] == '결제취소') {
                        $text = '결제취소'; $color = '';
                    } elseif ($r['status'] != '예약신청') {
                        $text = '승인완료'; $color = 'navy';
                    } elseif (blocked($r)) {
                        $text = '승인 불가'; $color = 'red'; $can_del = true;
                    } else {
                        $text = '예약 가능'; $color = 'green'; $can_ok = true;
                    }
                ?>
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="<?= $r['idx'] ?>"></td>
                        <td><?= e($r['user_id']) ?></td>
                        <td><?= e($r['name']) ?></td>
                        <td><?= $r['league'] ?></td>
                        <td><?= $r['play_date'] ?></td>
                        <td><?= hour($r['play_time']) ?></td>
                        <td><?= $r['people'] ?>명</td>
                        <td><?= won($r['fee']) ?></td>
                        <td><span class="chip <?= $color ?>"><?= $text ?></span></td>
                        <td><button class="btn sm navy" name="approve" value="<?= $r['idx'] ?>" <?= $can_ok ? '' : 'disabled' ?>>예약승인</button></td>
                        <td><button class="btn sm" name="delete" value="<?= $r['idx'] ?>" <?= $can_del ? '' : 'disabled' ?>>삭제</button></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$list): ?>
                    <tr><td colspan="11">신청된 예약이 없습니다.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
            <div class="panel-foot">
                <span>체크한 예약 중 <b>승인 불가</b>인 것만 삭제됩니다.</span>
                <button class="btn sm line" name="delete" value="0">선택 삭제</button>
            </div>
        </form>
    </div>
</section>

<?php elseif (role() == '관리자'): ?>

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
                    <?php foreach (TIMES as $league => $hours): ?>
                        <?php foreach ($hours as $t): ?>
                            <option value="<?= $league ?>|<?= $t ?>"><?= $league ?> <?= hour($t) ?></option>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </select>
                <button class="btn wide" type="submit">휴일 지정</button>
            </form>
            <div class="panel holiday-list">
                <h3 class="sub-tit">지정한 휴일</h3>
                <table class="table list">
                    <thead><tr><th>날짜</th><th>범위</th><th>해제</th></tr></thead>
                    <tbody>
                    <?php foreach ($holidays as $h): ?>
                        <tr>
                            <td><?= $h['hdate'] ?></td>
                            <td><?= $h['league'] ? $h['league'] . ' ' . hour($h['play_time']) : '하루 전체' ?></td>
                            <td>
                                <form method="post" action="./reservation">
                                    <input type="hidden" name="action" value="unholiday">
                                    <button class="btn sm line" name="id" value="<?= $h['idx'] ?>">해제</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$holidays): ?>
                        <tr><td colspan="3">지정한 휴일이 없습니다.</td></tr>
                    <?php endif; ?>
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
                <?php foreach ($list as $r):
                    if ($r['status'] == '예약승인') { $text = '결제전'; $color = ''; }
                    if ($r['status'] == '결제요청') { $text = '결제요청'; $color = 'gold'; }
                    if ($r['status'] == '결제완료') { $text = '결제완료'; $color = 'green'; }
                    $past = $r['play_date'] < $today;
                ?>
                    <tr class="<?= $past ? 'past' : '' ?>">
                        <td><?= e($r['user_id']) ?></td>
                        <td><?= e($r['name']) ?></td>
                        <td><?= $r['league'] ?></td>
                        <td><?= $r['play_date'] ?> <?= $past ? '<small>(지난 경기)</small>' : '' ?></td>
                        <td><?= hour($r['play_time']) ?></td>
                        <td><?= $r['people'] ?>명</td>
                        <td><?= won($r['fee']) ?></td>
                        <td><span class="chip <?= $color ?>"><?= $text ?></span></td>
                        <td>
                            <form method="post" action="./reservation">
                                <input type="hidden" name="action" value="pay_ok">
                                <button class="btn sm navy" name="id" value="<?= $r['idx'] ?>" <?= $r['status'] == '결제요청' ? '' : 'disabled' ?>>결제승인</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$list): ?>
                    <tr><td colspan="9">결제승인할 예약이 없습니다.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php else: ?>

<section class="sub-sec">
    <div class="container">
        <div class="sec-head">
            <span class="label">RESERVATION</span>
            <h2 class="tit">구장 예약</h2>
            <p>리그와 날짜, 시간, 인원을 고르면 사용료가 자동으로 계산됩니다.</p>
        </div>
        <div class="resv-wrap">
            <?php if (role() == '일반회원'): ?>
            <form class="panel resv-form" method="post" action="./reservation">
                <input type="hidden" name="action" value="reserve">
                <span class="form-label">리그</span>
                <div class="roles" id="leaguePick">
                    <?php foreach (LEAGUES as $league => $base): ?>
                        <label><input type="radio" name="league" value="<?= $league ?>" data-fee="<?= $base ?>" <?= $league == '나이트리그' ? 'checked' : '' ?>><span><?= $league ?></span></label>
                    <?php endforeach; ?>
                </div>
                <div class="two">
                    <div>
                        <label class="form-label" for="playDate">날짜</label>
                        <input class="ipt" type="date" id="playDate" name="play_date" min="<?= $today ?>" required>
                    </div>
                    <div>
                        <label class="form-label" for="playTime">시간</label>
                        <select class="ipt" id="playTime" name="play_time" required>
                            <?php foreach (TIMES as $league => $hours): ?>
                                <?php foreach ($hours as $i => $t): ?>
                                    <option value="<?= $t ?>" data-league="<?= $league ?>"><?= $i + 1 ?>경기 <?= hour($t) ?></option>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="two">
                    <div>
                        <label class="form-label" for="people">최소인원 (20명 이상)</label>
                        <input class="ipt" type="number" id="people" name="people" min="20" value="20" required>
                    </div>
                    <div>
                        <label class="form-label" for="fee">사용료</label>
                        <input class="ipt fee" type="text" id="fee" value="50,000원" readonly>
                    </div>
                </div>
                <button class="btn wide" type="submit">예약하기</button>
            </form>
            <?php else: ?>
            <div class="panel resv-form">
                <h3 class="sub-tit">예약은 로그인한 일반회원만 할 수 있습니다.</h3>
                <p>예약현황은 누구나 볼 수 있습니다. 예약을 하려면 일반회원으로 로그인하세요.</p>
                <br>
                <a href="./login" class="btn navy">로그인</a>
                <a href="./join" class="btn line">회원가입</a>
            </div>
            <?php endif; ?>

            <div class="panel time-guide">
                <h3 class="sub-tit">예약 가능시간</h3>
                <table class="table">
                    <thead><tr><th></th><th>나이트리그</th><th>주말리그</th><th>새벽리그</th></tr></thead>
                    <tbody>
                        <tr><th>1경기</th><td>19시</td><td>09시</td><td>04시</td></tr>
                        <tr><th>2경기</th><td>23시</td><td>13시</td><td>07시</td></tr>
                        <tr><th>3경기</th><td>-</td><td>15시</td><td>-</td></tr>
                        <tr><th>사용료</th><td>50,000원</td><td>100,000원</td><td>30,000원</td></tr>
                    </tbody>
                </table>
                <p class="help">20명이 넘으면 1명당 1,000원이 더해집니다. 매월 첫째 주 월요일 새벽 04시와 휴일은 예약할 수 없습니다.</p>
            </div>
        </div>
    </div>
</section>

<section class="sub-sec gray">
    <div class="container">
        <div class="sec-head">
            <span class="label">STATUS</span>
            <h2 class="tit">예약현황</h2>
            <p>오늘(<?= $today ?>) 이후의 예약과 휴일입니다.</p>
        </div>
        <div class="admin-row">
            <div class="panel">
                <table class="table list">
                    <thead><tr><th>날짜</th><th>리그</th><th>시간</th><th>상태</th></tr></thead>
                    <tbody>
                    <?php foreach ($list as $r):
                        $text = '결제 대기';
                        if ($r['status'] == '예약신청') $text = '신청 접수';
                        if ($r['status'] == '결제완료') $text = '예약 확정';
                    ?>
                        <tr><td><?= $r['play_date'] ?></td><td><?= $r['league'] ?></td><td><?= hour($r['play_time']) ?></td><td><?= $text ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$list): ?>
                        <tr><td colspan="4">예약이 없습니다.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="panel holiday-list">
                <h3 class="sub-tit">휴일 안내</h3>
                <ul class="holiday-ul">
                    <li>매월 첫째 주 월요일 새벽 04시</li>
                    <?php foreach ($holidays as $h): ?>
                        <li><?= $h['hdate'] ?> · <?= $h['league'] ? $h['league'] . ' ' . hour($h['play_time']) : '하루 전체' ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

<?php foot(); ?>
