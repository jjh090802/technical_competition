// goods 페이지: GOODS 판매량(정렬·분류·BEST)과 GOODS 수정제안(캔버스 편집기)

// ===================== 1. GOODS 판매량 =====================
let goods = [];           // goods.json 의 상품 (price 는 숫자로 바꿔 둔다)
let best = [];            // 판매량 1~3위 상품의 idx (정렬·분류를 바꿔도 그대로)
let sortKey = 'sale';     // 정렬 기준: price 또는 sale
let sortDir = 'desc';     // asc 오름차순, desc 내림차순
let group = '전체';       // 목록상자에서 고른 분류

const saleList = document.querySelector('#saleList');
const groupSelect = document.querySelector('#group');

async function loadGoods() {
    const text = await (await fetch('data/goods.json')).text();
    // 제공된 파일의 "idx": 01 처럼 앞에 0 이 붙은 숫자는 JSON 문법 오류라서 0 을 지우고 읽는다
    const data = JSON.parse(text.replace(/"idx":\s*0+(\d)/g, '"idx": $1')).data;
    goods = data.map(g => ({ ...g, price: Number(g.price.replace(/,/g, '')) }));

    // BEST: 판매량 내림차순 1~3위
    best = [...goods].sort((a, b) => b.sale - a.sale).slice(0, 3).map(g => g.idx);

    // 목록상자: group 값의 중복을 지운다
    const groups = [...new Set(goods.map(g => g.group))];
    groupSelect.innerHTML = '<option value="전체">전체 분류</option>' + groups.map(g => `<option value="${g}">${g}</option>`).join('');
    renderGoods();
}

// 분류로 거르고 → 정렬하고 → 그린다
function renderGoods() {
    const list = goods
        .filter(g => group === '전체' || g.group === group)
        .sort((a, b) => sortDir === 'asc' ? a[sortKey] - b[sortKey] : b[sortKey] - a[sortKey]);

    saleList.innerHTML = list.map(g => {
        const rank = best.indexOf(g.idx) + 1;    // BEST 가 아니면 0
        return `
        <li>
            <div class="pic"><img src="${g.img}" alt="${g.title}">${rank ? `<span class="best">BEST ${rank}</span>` : ''}</div>
            <div class="txt">
                <span class="cat">${g.group}</span>
                <h3>${g.title}</h3>
                <p class="price">${g.price.toLocaleString()}원</p>
                <p class="sale">판매량 <b>${g.sale.toLocaleString()}</b>개</p>
            </div>
        </li>`;
    }).join('');
}

// 정렬 버튼 4개
document.querySelector('#sorts').addEventListener('click', e => {
    const b = e.target.closest('button');
    if (!b) return;
    sortKey = b.dataset.key;
    sortDir = b.dataset.dir;
    e.currentTarget.querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b));
    renderGoods();
});

// 목록상자
groupSelect.addEventListener('change', () => {
    group = groupSelect.value;
    renderGoods();
});

loadGoods();


// ===================== 2. GOODS 수정제안 (캔버스 편집기) =====================
const canvas = document.querySelector('#canvas');
const ctx = canvas.getContext('2d');
const fileInput = document.querySelector('#file');
const textRow = document.querySelector('#textRow');
const textValue = document.querySelector('#textValue');
const btnMove = document.querySelector('#btnMove');

let photo = null;          // 올린 사진 (Image)
let fileName = '';         // 올린 파일 이름 (다운로드할 때 그대로 쓴다)
let fileType = '';         // 올린 파일 종류 (image/png, image/jpeg ...)
let box = null;            // 글상자 { text, x, y, angle }
let moveMode = false;      // 글상자 이동 및 회전 모드
let drag = null;           // 마우스로 끄는 중이면 마지막 위치

// 편집영역 그리기: 사진 → 글상자 (guide 가 true 면 이동 모드 점선도)
function draw(guide = true) {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    document.querySelector('#empty').hidden = !!photo;
    if (!photo) return;
    ctx.drawImage(photo, 0, 0, canvas.width, canvas.height);
    if (!box || !box.text) return;

    ctx.save();
    ctx.translate(box.x, box.y);
    ctx.rotate(box.angle * Math.PI / 180);
    ctx.font = 'bold 40px "Malgun Gothic", "Apple SD Gothic Neo", sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.lineWidth = 6;
    ctx.strokeStyle = '#14284b';
    ctx.strokeText(box.text, 0, 0);
    ctx.fillStyle = '#fff';
    ctx.fillText(box.text, 0, 0);
    if (moveMode && guide) {
        const w = ctx.measureText(box.text).width + 30;
        ctx.setLineDash([8, 6]);
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#e63946';
        ctx.strokeRect(-w / 2, -32, w, 64);
    }
    ctx.restore();
}

// 원래대로: 사진만 있는 처음 상태로
function reset() {
    box = null;
    moveMode = false;
    btnMove.classList.remove('on');
    canvas.classList.remove('moving');
    textValue.value = '';
    textRow.hidden = true;
    draw();
}

// 추가: 파일 고르기 창을 연다
document.querySelector('#btnAdd').addEventListener('click', () => fileInput.click());

// 사진을 고르면 편집영역에 올린다 (사진 비율대로, 최대 800 x 500)
fileInput.addEventListener('change', () => {
    const file = fileInput.files[0];
    if (!file) return;
    if (!file.type.startsWith('image/')) return alert('이미지 파일만 올릴 수 있습니다.');
    fileName = file.name;
    fileType = file.type;
    const img = new Image();
    img.onload = () => {
        const scale = Math.min(800 / img.width, 500 / img.height);
        canvas.width = Math.round(img.width * scale);
        canvas.height = Math.round(img.height * scale);
        photo = img;
        reset();
    };
    img.src = URL.createObjectURL(file);
    fileInput.value = '';    // 같은 파일을 다시 골라도 change 가 일어나게
});

// 글상자: 입력칸을 보여 주고, 입력하는 대로 사진 위에 그린다
document.querySelector('#btnText').addEventListener('click', () => {
    if (!photo) return alert('먼저 추가 버튼으로 사진을 올려 주세요.');
    if (!box) box = { text: '', x: canvas.width / 2, y: canvas.height / 2, angle: 0 };
    textRow.hidden = false;
    textValue.focus();
});
textValue.addEventListener('input', () => {
    box.text = textValue.value;
    draw();
});

// 글상자 이동 및 회전 모드 켜기/끄기
btnMove.addEventListener('click', () => {
    if (!box || !box.text) return alert('먼저 글상자에 글자를 입력해 주세요.');
    moveMode = !moveMode;
    btnMove.classList.toggle('on', moveMode);
    canvas.classList.toggle('moving', moveMode);
    textValue.blur();       // 방향키가 입력칸이 아니라 글상자를 움직이게
    draw();
});

// 마우스 왼쪽 버튼으로 끌어서 이동
canvas.addEventListener('mousedown', e => {
    if (!moveMode || e.button !== 0) return;
    drag = { x: e.offsetX, y: e.offsetY };
});
canvas.addEventListener('mousemove', e => {
    if (!drag) return;
    box.x += e.offsetX - drag.x;
    box.y += e.offsetY - drag.y;
    drag = { x: e.offsetX, y: e.offsetY };
    draw();
});
window.addEventListener('mouseup', () => drag = null);

// 방향키로 이동, Ctrl + → 로 시계 방향 90도 회전
document.addEventListener('keydown', e => {
    if (!moveMode || !box) return;
    if (e.ctrlKey && e.key === 'ArrowRight') box.angle = (box.angle + 90) % 360;
    else if (e.key === 'ArrowLeft') box.x -= 5;
    else if (e.key === 'ArrowRight') box.x += 5;
    else if (e.key === 'ArrowUp') box.y -= 5;
    else if (e.key === 'ArrowDown') box.y += 5;
    else return;
    e.preventDefault();     // 화면이 스크롤되지 않게
    draw();
});

// 원래대로
document.querySelector('#btnReset').addEventListener('click', () => {
    if (!photo) return alert('먼저 추가 버튼으로 사진을 올려 주세요.');
    reset();
});

// 삭제: 올린 사진을 지운다
document.querySelector('#btnDelete').addEventListener('click', () => {
    if (!photo) return alert('삭제할 사진이 없습니다.');
    photo = null;
    canvas.width = 800;
    canvas.height = 500;
    reset();
});

// 다운로드: 편집영역 그대로, 올린 파일의 이름·확장자 그대로
document.querySelector('#btnDown').addEventListener('click', () => {
    if (!photo) return alert('다운로드할 사진이 없습니다.');
    draw(false);            // 이동 모드 점선은 빼고 저장
    const type = ['image/png', 'image/jpeg', 'image/webp'].includes(fileType) ? fileType : 'image/png';
    const a = document.createElement('a');
    a.href = canvas.toDataURL(type, 0.92);
    a.download = fileName;
    a.click();
    draw();
});

draw();
