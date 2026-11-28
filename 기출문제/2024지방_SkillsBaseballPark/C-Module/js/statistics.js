// statistics 페이지: visitors.json 으로 시간대별 방문자 막대 차트와 표를 그린다

// ===== 1. 상태 =====
const MAX = 500;    // 축 최대값
const STEP = 50;    // 눈금 단위
let leagues = [];   // visitors.json 의 data 배열
let league = '나이트리그';
let day = '월';
let view = 'v';     // v: 세로 막대, h: 가로 막대

const chart = document.querySelector('#chart');
const table = document.querySelector('#visitTable');

// ===== 2. 데이터 불러오기 =====
async function load() {
    const res = await fetch('data/visitors.json');
    leagues = (await res.json()).data;
    render();
}

// 선택한 리그·요일의 [시간대, 방문자 수] 목록
function getRows() {
    const found = leagues.find(l => l.name === league);
    const visit = found.visitors.find(v => v.day === day);
    return Object.entries(visit.visitor);
}

// ===== 3. 막대 차트 (세로/가로 모두 눈금 11개 + 막대) =====
function drawChart(rows) {
    let ticks = '';
    for (let n = 0; n <= MAX; n += STEP) {
        ticks += `<span class="tick" style="--p:${n / MAX * 100}%"><b>${n}</b></span>`;
    }
    const bars = rows.map(([time, count]) => {
        const size = Math.min(count, MAX) / MAX * 100;     // 500 을 넘는 값은 끝까지만 그린다
        const over = count > MAX ? ' over' : '';
        return `<div class="bar${over}"><em>${time}</em><i data-size="${size}"><b>${count}명</b></i></div>`;
    }).join('');

    chart.className = 'chart ' + view;
    chart.innerHTML = `
        <div class="plot">${ticks}<div class="bars">${bars}</div></div>
        <span class="axis-x">${view === 'v' ? '시간대' : '방문자 수 (명)'}</span>
        <span class="axis-y">${view === 'v' ? '방문자 수 (명)' : '시간대'}</span>`;

    // 0 에서 시작해 실제 값까지 자라는 애니메이션 (그린 다음 프레임에 크기를 넣는다)
    requestAnimationFrame(() => requestAnimationFrame(() => {
        chart.querySelectorAll('.bar i').forEach(i => i.style.setProperty('--size', i.dataset.size + '%'));
    }));
}

// ===== 4. 표 (열: 방문자 수, 행: 시간대) =====
function drawTable(rows) {
    const total = rows.reduce((sum, [, count]) => sum + count, 0);
    table.innerHTML = `
        <thead><tr><th>시간대</th><th>방문자 수</th></tr></thead>
        <tbody>${rows.map(([time, count], i) => `<tr style="--i:${i}"><th>${time}</th><td>${count}명</td></tr>`).join('')}</tbody>
        <tfoot><tr style="--i:${rows.length}"><th>합계</th><td>${total}명</td></tr></tfoot>`;
}

// 화면 전체 다시 그리기
function render() {
    const rows = getRows();
    document.querySelector('#statTitle').textContent = `${league} · ${day}요일 시간대별 방문자 수`;
    drawChart(rows);
    drawTable(rows);
}

// ===== 5. 버튼 =====
// 버튼 묶음에서 누른 버튼만 on
function select(group, button) {
    group.querySelectorAll('button').forEach(b => b.classList.toggle('on', b === button));
}

document.querySelector('#leagues').addEventListener('click', e => {
    const b = e.target.closest('button');
    if (!b) return;
    league = b.dataset.league;
    select(e.currentTarget, b);
    render();
});

document.querySelector('#days').addEventListener('click', e => {
    const b = e.target.closest('button');
    if (!b) return;
    day = b.dataset.day;
    select(e.currentTarget, b);
    render();
});

// 세로로 보기 / 가로로 보기
document.querySelector('#views').addEventListener('click', e => {
    const b = e.target.closest('button');
    if (!b) return;
    view = b.dataset.view;
    e.currentTarget.querySelectorAll('button').forEach(x => {
        x.classList.toggle('navy', x === b);
        x.classList.toggle('line', x !== b);
    });
    render();
});

load();
