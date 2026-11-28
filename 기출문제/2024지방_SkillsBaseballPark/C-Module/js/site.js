// C 모듈 화면에서 쓰는 작은 기능들 (요소가 있는 페이지에서만 동작한다)

// ===== 1. 예약: 리그에 맞는 시간만 보이고, 사용료를 자동 계산 =====
const leaguePick = document.querySelector('#leaguePick');
if (leaguePick) {
    const timeSelect = document.querySelector('#playTime');
    const people = document.querySelector('#people');
    const fee = document.querySelector('#fee');

    // 사용료 = 리그 기본료 + 20명을 넘는 1명당 1,000원
    const calcFee = () => {
        const base = Number(leaguePick.querySelector('input:checked').dataset.fee);
        const extra = Math.max(0, Number(people.value) - 20) * 1000;
        fee.value = (base + extra).toLocaleString() + '원';
    };

    // 고른 리그의 경기 시간만 보이게
    const showTimes = () => {
        const league = leaguePick.querySelector('input:checked').value;
        const options = [...timeSelect.options];
        options.forEach(o => o.hidden = o.dataset.league !== league);
        timeSelect.value = options.find(o => !o.hidden).value;
    };

    leaguePick.addEventListener('change', () => { showTimes(); calcFee(); });
    people.addEventListener('input', calcFee);
    showTimes();
    calcFee();
}

// ===== 2. 회원가입: ID 중복확인 (fetch) =====
const idCheck = document.querySelector('#idCheck');
if (idCheck) {
    idCheck.addEventListener('click', async () => {
        const form = new FormData();
        form.append('id', document.querySelector('#joinId').value.trim());
        const res = await fetch('./idcheck', { method: 'POST', body: form });
        const data = await res.json();
        const help = document.querySelector('#idHelp');
        help.textContent = data.message;
        help.className = data.ok ? 'help ok' : 'help err';
        alert(data.message);
    });
}

// ===== 3. 회원가입: 캡차 새로고침 =====
const captchaNew = document.querySelector('#captchaNew');
if (captchaNew) {
    captchaNew.addEventListener('click', () => {
        document.querySelector('#captchaImg').src = './captcha?' + Date.now();   // 주소를 바꿔야 새 그림을 받는다
    });
}
