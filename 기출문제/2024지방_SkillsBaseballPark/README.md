# 2024 지방기능경기대회 웹디자인 및 개발 — skills baseball park

야구장 skills baseball park 의 사이트를 A·B·C 세 모듈로 만든 풀이다.
A 는 HTML + CSS 만, B 는 바닐라 JS, C 는 순수 PHP + PDO + MySQL 로 만들었다. 프레임워크와 라이브러리는 쓰지 않았다.
B 는 A 의 페이지를, C 는 A·B 의 페이지와 CSS 를 그대로 이어받았다.

## 실행 방법

### A_Module (HTML5 + CSS3, 자바스크립트 없음)

`A_Module/index.html` 을 크롬에서 더블클릭으로 연다. 서버가 필요 없다.
메뉴는 `index.html`, `sub01.html`(information), `sub02.html`(statistics), `sub03.html`(reservation), `sub04.html`(goods) 로 이어진다.
스타일가이드는 `styleguide.html` 이고, 같은 화면을 찍은 그림이 `styleguide.png` 다.

### B-Module (JS)

과제 지시대로 폴더의 **내용물**을 XAMPP 의 `htdocs` 바로 아래에 넣고 Apache 를 켠 뒤 `http://localhost/` 를 연다.
`data/*.json` 을 fetch 로 읽기 때문에 더블클릭(file://)으로는 차트와 상품이 나오지 않는다.
작업한 페이지는 `sub02.html`(방문자 차트)과 `sub04.html`(GOODS 판매량 · 수정제안)이다.

### C-Module (PHP + MySQL)

1. `C:\xampp\htdocs` 안에 원래 있던 파일을 다른 폴더로 옮긴다.
2. 이 폴더의 **내용물**을 `htdocs` 바로 아래에 넣는다. 주소가 `http://localhost/login` 처럼 맨 앞(`/`)에서 시작해야 한다.
3. XAMPP Control Panel 에서 **Apache** 와 **MySQL** 을 Start 한다.
4. 브라우저로 `http://localhost/setup.php` 를 **한 번** 연다. 데이터베이스 `ball2024`, 테이블 7개, 관리자(admin / 1234)·담당자(manager / 1234) 계정, goods.json 의 상품 10개가 만들어진다.
5. `http://localhost/` 에서 시작한다. 일반회원은 [회원가입]으로 만든다.

MySQL root 에 비밀번호를 걸어 두었다면 `inc/db.php` 와 `setup.php` 의 세 번째 인자 `''` 에 넣는다.
캡차 그림이 안 나오면 `C:\xampp\php\php.ini` 에서 `extension=gd` 앞의 `;` 를 지우고 Apache 를 다시 켠다.

연습할 때(XAMPP 없이)는 `php -S 127.0.0.1:8000 router.php` 로 띄운다. `router.php` 가 `.htaccess` 와 같은 주소 규칙을 흉내 낸다.

| 주소 | 파일 | 화면 |
|---|---|---|
| `/` | `index.php` | 메인 (A 모듈 index.html 과 같음) |
| `/information`, `/statistics` | `information.php`, `statistics.php` | A 의 sub01, B 의 방문자 차트 |
| `/reservation` | `reservation.php` | 예약현황 · 예약하기 · 예약 승인 · 휴일 지정 · 결제승인 |
| `/goods`, `/goods/3`, `/goods/3/buy` | `goods.php`, `goods_view.php`, `buy.php` | 목록 · 등록, 상세, 결제 |
| `/mypage` | `mypage.php` | 예약정보 · 관심goods · 장바구니 · 구매리스트 |
| `/login`, `/join`, `/logout` | `login.php`, `join.php`, `logout.php` | 로그인, 회원가입 모달, 로그아웃 |
| `/captcha`, `/idcheck` | `captcha.php`, `idcheck.php` | 캡차 그림, ID 중복확인(JSON) |

## 폴더 구조

```text
2024지방_SkillsBaseballPark/
├── A_Module/
│   ├── index.html         메인 (비주얼 · information · game schedule · ranking · gallery · goods)
│   ├── sub01.html         information 페이지 (소개 · 이용수칙 · 오시는 길)
│   ├── sub02~04.html      statistics · reservation · goods 페이지의 틀
│   ├── styleguide.html    스타일가이드 (styleguide.png 는 이 화면의 캡처)
│   ├── main.jpg, sub01.jpg  시안 (완성 페이지를 헤드리스 크롬으로 찍음)
│   ├── css/style.css      모든 페이지의 CSS 하나
│   └── images/            사진(줄인 사본), logo.png·logo.svg, 팀 심볼, 픽토그램, 약도, 아이콘, 화살표 커서
├── B-Module/              htdocs 에 넣는 내용
│   ├── index.html, sub01·03.html   A 그대로
│   ├── sub02.html         방문자 차트 (js/statistics.js)
│   ├── sub04.html         GOODS 판매량 · 수정제안 (js/goods.js)
│   ├── css/style.css      A 의 CSS + B 부분 (12~14번 블록)
│   ├── data/              visitors.json, goods.json (제공 파일 그대로)
│   ├── goods/             goods.json 의 상품 사진 01~10 (줄인 사본)
│   └── images/            A 와 같은 그림
└── C-Module/              htdocs 에 넣는 내용
    ├── .htaccess          주소 규칙 (위 표)
    ├── setup.php          DB · 테이블 · 기본 계정 · 기본 상품 만들기 (처음 한 번)
    ├── index.php, information.php, statistics.php   A·B 페이지를 header/footer 사이에 넣음
    ├── login.php, join.php, logout.php, captcha.php, idcheck.php
    ├── reservation.php    회원등급마다 다른 화면 (아래 표)
    ├── goods.php, goods_view.php, buy.php, mypage.php
    ├── inc/               db.php(세션 + DB 연결 + 공통 함수), header.php, footer.php (주소로 직접 열 수 없게 막음)
    ├── css/style.css      A + B + C 부분 (15~19번 블록)
    ├── js/site.js         사용료 자동 계산, ID 중복확인, 캡차 새로고침
    ├── js/statistics.js   B 그대로
    ├── data/, images/     B 의 json, 그림 (상품 사진은 images/goods/)
    ├── uploads/           담당자가 올린 상품 사진 (없으면 자동으로 만든다)
    └── router.php         연습용: php -S 로 띄울 때만 쓴다
```

실행 화면은 `캡처/` 에 모았다. A 32장, B 21장, C 33장과 API 응답 텍스트 1개다. `캡처/index.html` 은 갤러리이고 `캡처/README.md` 는 화면마다 들어가는 방법과 메시지를 적은 목록이다.

## 데이터베이스 (ball2024)

```text
users (회원)          id PK, password(해시), name, role(관리자/담당자/일반회원), last_login, created_at
 ├─< reservations (예약)  id, user_id, league, play_date, play_time(19, 9 ...), people, fee, status, created_at
 ├─< wishes (관심goods)   user_id + goods_id PK   같은 상품은 한 번만
 ├─< carts (장바구니)     id, user_id, goods_id, count   같은 상품을 다시 담으면 개수를 더한다
 └─< orders (구매리스트)  id, user_id, goods_id, price(단가), count, total(단가×개수), via(장바구니/바로구매), created_at
goods (상품)          id, name, price, description, image
holidays (휴일)       id, hdate, league, play_time   league 가 NULL 이면 그날 전체
```

외래키는 모두 `ON DELETE CASCADE` 다.

### 예약 상태 (reservations.status)

| status | 일반회원 mypage | 담당자 예약가능여부 | 관리자 결제상태 |
|---|---|---|---|
| 예약신청 | 예약신청 | 예약 가능 / 승인 불가 (먼저 들어온 예약이 있으면) | 목록에 없음 |
| 예약승인 | [결제] 버튼 | 승인완료 | 결제전 |
| 결제요청 | 결제승인전 | 승인완료 | 결제요청 → [결제승인] |
| 결제완료 | 결제완료 | 승인완료 | 결제완료 |
| 결제취소 | 결제취소 | 결제취소 | 목록에서 사라짐 |
| 승인불가 | 승인 불가 | 목록에서 사라짐 (담당자가 삭제) | 목록에 없음 |

## 요구사항 → 코드 위치 (채점기준표 번호)

### A 모듈

| 번호 | 요구사항 | 구현 |
|---|---|---|
| 1 | container 1320px, `<a>` 는 #, 헤더 메뉴는 실제 링크, 한글 주석 | `.container`, 헤더 `.nav` 만 sub01~04.html (information 버튼은 과제가 동작을 요구해서 sub01.html) |
| 2 | 스타일가이드 4요소 | `styleguide.html` 01 로고타입 · 02 컬러(HEX/RGB/CMYK) · 03 타이포 · 04 UI |
| 3 | 비주얼 4장, 2초마다 1→2→3→4 | `.slide` 하나에 8초 `@keyframes v-fade`, 시작을 0·2·4·6초로 (`--d`) |
| 4 | information 영역 | `#info` (information.txt 전부 + 사진 2장 + `sub01.html` 버튼) |
| 5 | 달력, 오늘, 게임 있음/없음, 4/20 모달, 금일 게임 현황 | `.cal` 의 `.game` `.no` `.today`, 모달은 `:target` (`#game0420` 로 열고 `#close` 로 닫음), `.live:hover` 애니메이션 |
| 6 | 리그 + 투수/타자 탭 | 라디오 5개 + `#lg-n:checked ~ #ps-p:checked ~ .n-p` 같은 선택자 6줄 |
| 7 | TOP5 아코디언 (하나만 열림) | 같은 name 의 라디오 6개 + `max-height` 전환 |
| 8 | gallery 슬라이드 규칙 | 라디오 15개 상태 (아래 설명), `@keyframes lock` 으로 0.6초 버튼 잠금 |
| 9 | goods 첫 사진 방향 효과, 화살표 커서 | `.pan` 의 투명한 삼각형 4개(`clip-path`) + `.z-left:hover ~ img` |
| 10 | information 페이지 | `sub01.html` 의 `#intro` `#rules` `#location` (약도는 `images/map.svg`) |

gallery 는 이렇게 만들었다. 사진 띠는 `빈칸 2 + 사진 1~6 + 사진 1~5` 이다. 라디오 `g0`(처음, 1~3) → `g1`(1~4) → `g2`(1~5) 다음부터는 맨 왼쪽 사진 번호로 `n1~n6`(다음으로 도착), `p1~p6`(이전으로 도착)을 둔다. 상태마다 출발 칸 `--f` 와 도착 칸 `--t` 를 정하고 `from { transform }` 만 있는 키프레임으로 미끄러진다. 같은 사진이 보이는 칸끼리는 순간 이동해도 티가 나지 않아서 끝없이 돈다. 이름만 다른 키프레임 `gal-a` `gal-b` 를 번갈아 써야 누를 때마다 애니메이션이 다시 시작한다.

### B 모듈

| 번호 | 요구사항 | 구현 |
|---|---|---|
| 1 | 세로로 보기 / 가로로 보기 → 막대 그래프와 표 | `statistics.js` 의 `view` 와 `render()` |
| 2 | 리그 + 요일 선택 → 시간대별 차트와 표, 표 애니메이션 | `getRows()`, `drawTable()` (행마다 `row-in` 애니메이션) |
| 3 | 축 0~500, 50 단위, 바뀔 때마다 애니메이션 | `drawChart()` 의 눈금 반복문, 막대 크기를 다음 프레임에 넣어 CSS transition 으로 자람 |
| 4, 5 | 판매량 내림차순, BEST 1~3 고정, 가격·판매량 정렬, 목록상자(중복 제거 + 거르기) | `goods.js` 의 `best`, `renderGoods()`, `new Set()` |
| 6~8 | 편집영역, 추가·글상자·이동 및 회전·원래대로·삭제·다운로드 | `goods.js` 2번 블록 (`draw()`, `reset()`, keydown 의 `e.ctrlKey && ArrowRight`, `a.download = fileName`) |

### C 모듈

| 번호 | 요구사항 | 구현 |
|---|---|---|
| 1 | 회원가입 모달, 값 검증, 중복확인, 캡차, 승인 대기 메시지 | `join.php` 의 정규식 3줄, `idcheck.php` + `site.js` fetch, `captcha.php`(GD) |
| 1 | 로그인(회원구분), 이전 로그인 일자 팝업, 헤더 메뉴 바뀜 | `login.php` 의 `role` 비교와 `last_login`, `inc/header.php` 의 `if (user())` |
| 1 | 로그인한 회원의 회원가입 접근 | `join.php` 맨 위 `msg('로그인한 회원은 접근할 수 없습니다.')` |
| 2 | 첫째 주 월요일 04시, 휴일, 최소인원, 사용료 자동 계산 | `is_first_monday_4()`, `is_holiday()`, `fee()` (db.php), 화면 계산은 `site.js` |
| 3 | 담당자: 예약가능여부, 승인, 삭제, 체크박스 한꺼번에 삭제 | `can_status()`, reservation.php 의 `approve` · `delete` (승인 불가만 지움) |
| 4 | 관리자: 날짜 / 리그+시간 휴일, 휴일 메시지, 결제승인 목록 | reservation.php 의 `holiday` 와 `$pays` |
| 5 | 결제전/결제요청, 결제승인, 결제 끝난 시간 막기, 자동 삭제, 날짜·시간 내림차순 | `pay_ok`, 예약할 때 `결제완료` 검사, `cancel_unpaid()`, `ORDER BY play_date DESC, play_time DESC` |
| 6 | 상세의 관심·장바구니·바로구매, 결제 페이지(단가×개수), 구매 | `goods_view.php`, `buy.php` |
| 7 | 담당자 goods 등록 + 목록 | `goods.php` 맨 위 (확장자 검사 + `uniqid()` 이름) |
| 8~10 | mypage 4영역, 승인상태, 관심goods 링크, 장바구니 구매, 구매리스트 가격 내림차순 | `mypage.php` |

### 공통 함수 (C-Module/inc/db.php)

| 함수 | 하는 일 |
|---|---|
| `e()`, `msg()`, `go()` | 출력 감싸기, 경고 후 이동, 그냥 이동 |
| `user()`, `is_role()`, `role_only()` | 로그인 회원, 등급 확인, 등급 검사 |
| `fee()`, `hour()`, `won()` | 사용료 계산, 09시, 12,500원 |
| `is_holiday()`, `is_first_monday_4()` | 예약할 수 없는 날짜·시간 |
| `can_status()` | 담당자 화면의 예약가능여부 |
| `cancel_unpaid()` | 결제 기한이 지난 예약을 결제취소로 (페이지를 열 때마다) |

## 과제지에 없어서 정한 것

- **오늘 날짜**: A 모듈을 하는 날을 2024년 4월 2일(화)로 정했다. 대회가 4월 초에 열렸고, 4월 20일 모달의 "아직 게임이 없습니다." 와도 맞는다. 다르면 `index.html` 의 `today` 클래스와 금일 게임 현황의 날짜 두 곳만 바꾼다.
- **비주얼 글자**: visual.txt 의 텍스트 4개를 슬라이드마다 메인 텍스트로 쓰고, 서브 텍스트는 그 뜻을 영어/한국어로 옮겨 직접 썼다.
- **달력**: 월요일과 목요일은 휴장, 4월 20일은 게임 없음으로 정했다. 금일 게임 현황의 이닝별 점수, 7회말, NEXT GAME 은 꾸미려고 넣은 값이다.
- **goods 효과**: 순수 CSS 로는 마우스가 움직이는 "방향"을 알 수 없다. 사진을 위·오른쪽·아래·왼쪽 삼각형 4칸으로 나누고, 마우스가 있는 쪽 영역을 확대해서 보여 준다. 커서는 그 방향을 가리키는 화살표 그림(`cur-*.png`)이다.
- **gallery**: 과제 규칙대로 움직인다. 다만 버튼이 `<label>` 이라 키보드(Tab)로는 누를 수 없고, 새로고침하면 처음 상태로 돌아간다.
- **모달 닫기**: `#close` 처럼 없는 id 로 가게 해서 닫는다. `href="#"` 로 하면 화면이 맨 위로 튄다.
- **푸터 주소**의 "서울특별서" 는 footer.txt 원문 그대로 두었다.
- **goods.json 오류**: `"idx": 01` 처럼 앞에 0 이 붙은 숫자는 JSON 문법 오류라 `JSON.parse`, `json_decode` 가 실패한다. 제공 파일은 그대로 두고 읽을 때 0 을 지운다 (`goods.js`, `setup.php`). 가격 `"3,500"` 은 쉼표를 지워 숫자로 바꾼다.
- **방문자 500 초과**: 주말리그 토요일 오후 2시는 670명이라 축(최대 500)을 넘는다. 막대는 끝까지만 그리고 값 옆에 "(500 초과)" 를 붙였다.
- **수정제안 편집기**: 편집영역은 사진 비율대로 최대 800×500 이다. 글상자는 흰 글자에 남색 테두리, 방향키 한 번에 5px 이동한다. 마우스로 끌 때는 편집영역 어디를 잡아도 글상자가 따라온다. png·jpg·webp 는 같은 형식으로, gif·bmp 처럼 캔버스가 못 만드는 형식은 png 내용으로 저장하되 파일 이름과 확장자는 올린 그대로 쓴다. 맥에서는 Ctrl+→ 를 운영체제가 먼저 가져가므로 윈도우에서 확인한다.
- **관리자 승인 대기**: 채점기준에는 "관리자 승인 대기 중입니다." 메시지만 있고, 관리자가 할 일은 "휴일 지정 및 결제승인" 두 가지로 적혀 있다. 그래서 회원 승인 화면은 만들지 않았고 가입한 회원은 바로 로그인할 수 있다. 로그인을 막으면 채점자가 일반회원 기능을 확인할 수 없다.
- **가입 값 검증**: ID 와 PW 는 영문과 숫자를 반드시 섞어 4~20자, 이름은 한글 2~10자다.
- **캡차**: 헷갈리는 0 O 1 I 를 뺀 영문 대문자와 숫자로 5글자, 영문과 숫자가 모두 들어가게 뽑는다. 소문자로 입력해도 맞는 것으로 본다. 글꼴 파일 없이 GD 기본 글꼴을 3배로 키워 그린다.
- **로그인 일자**: 처음 로그인하면 "첫 로그인입니다." 를 띄운다. 일자는 PHP 의 한국 시간(`Asia/Seoul`)으로 저장한다. XAMPP 의 PHP 기본 시간대가 유럽이라 `db.php` 에서 바꾼다.
- **예약 날짜**: 과제지대로 모든 날짜를 받는다. 매월 첫째 주 월요일 새벽 04시는 "매월 첫째 주 월요일 새벽 04시는 예약할 수 없습니다.", 관리자 휴일은 "해당 날짜는 휴일로 지정되었습니다." 를 띄운다. 결제완료된 리그·날짜·시간에는 새 예약을 받지 않는다.
- **결제 기한**: 담당자가 승인했지만(결제전) 회원이 [결제]를 누르지 않은 예약은 경기 하루 전 0시부터 결제취소가 된다. [결제]를 눌러 결제요청이 된 예약은 관리자 승인을 기다리므로 취소하지 않는다. 검사는 페이지를 열 때마다 한다.
- **담당자 삭제**: 예약을 지우지 않고 상태만 승인불가로 바꾼다. 그래야 회원 mypage 에 "승인 불가" 가 남는다. 체크박스는 모두 고를 수 있고, 서버가 승인 불가인 것만 지운다.
- **예약현황(비회원)**: 오늘 이후의 예약을 날짜·리그·시간·상태(신청 접수 / 결제 대기 / 예약 확정)로 보여 주고, 예약자 정보는 숨겼다. 휴일 안내도 함께 보인다.
- **goods**: 상세설명은 goods.json 에 없어서 setup.php 가 분류와 판매량으로 한두 줄 만든다. 개수는 1~10개, 목록의 관심·장바구니 버튼은 1개로 담는다. 관심 등록과 장바구니는 메시지를 띄우고 mypage 의 그 영역으로 이동한다. 구매리스트는 결제 금액(단가×개수) 내림차순이다.
- **B 의 goods 기능**: C 의 goods 페이지는 DB 상품 쇼핑몰로 바뀌므로 B 의 판매량·수정제안은 넣지 않았다. statistics 차트는 그대로 이어받았다.
- **psd 파일**: styleguide.psd, main.psd, sub01.psd 는 포토샵이 없어 만들 수 없다. 스타일가이드는 `styleguide.html` 로 만들어 `styleguide.png` 로 찍었고, 시안 `main.jpg` `sub01.jpg` 는 완성 페이지를 헤드리스 크롬(1920 폭)으로 찍었다. main.jpg 는 1번 슬라이드가 다 나타난 순간에 멈춰서 찍었다.
- **사진 크기**: 선수제공 사진이 장당 0.5~1.6MB 라서 PIL 로 가로 1600px 이하, JPEG 품질 80 으로 줄인 사본을 썼다. 상품 사진(B·C)은 가로 1000px 이하다. 파일 이름은 제공 번호 그대로다.

## 직접 만든 샘플 리소스 / 빈 스켈레톤

직접 만든 것
- 로고 `logo.svg` → `logo.png`, 어두운 바탕용 `logo-white.svg` → `logo-white.png` (헤드리스 크롬으로 투명 PNG 캡처)
- 팀 심볼 `team-web.svg`, `team-design.svg`, 야구장 픽토그램 `pictogram.svg`, 오시는 길 약도 `map.svg`
- 서브 비주얼 메뉴 아이콘 `ico-info/stat/resv/goods.svg`, C 의 회원 아이콘 `ico-user.svg`, 방향 화살표 커서 `cur-up/right/down/left.png` (PIL)
- 비주얼 서브 텍스트, 달력의 경기 일정, 금일 게임 현황의 이닝 점수, goods 상세설명 문장

빈 스켈레톤
- A 의 `sub02.html` `sub03.html` `sub04.html` 은 헤더 · 서브 비주얼 · 푸터와 "준비 중" 상자만 있다. 내용은 B(sub02, sub04)와 C(reservation, goods)에서 채운다.

## 확인한 방법

- **A**: 헤드리스 크롬 1920×1080 으로 6개 페이지를 모두 찍어 보았다. DevTools 프로토콜로 페이지를 조작하는 검사 30개가 모두 통과했다 (비주얼 순서 1→2→3→4→1, 4/20 모달 열기·닫기, 리그×탭 6가지, 아코디언 6가지, gallery 를 다음 8번·이전 2번 누를 때의 보이는 사진·버튼·잠금, 푸터 등). 마우스를 실제로 올려 goods 4방향 확대, 메뉴 하이라이트, gallery 번호·more 도 캡처로 확인했다. A 의 html 에는 `<script` 가 하나도 없고, 모든 html·css 에 한글 주석이 있으며, 태그 짝과 id 중복도 검사했다.
- **B**: `php -S` 로 띄우고 주입 검사 49개가 모두 통과했다. 차트 20개(막대 값과 높이·너비 비율, 눈금 0~500 의 11칸, 세로/가로 전환, 바뀔 때 0 에서 자라는지, 표의 행·열과 애니메이션), 판매량·편집기 29개(처음 판매량 순, BEST 고정, 정렬 4가지, 목록상자 중복 제거와 거르기, 캔버스에 테스트 사진 올리기, 글상자, 실제 마우스 끌기, 방향키, Ctrl+→ 회전, 원래대로 픽셀 비교, 다운로드 파일 이름 png·jpg, 삭제).
- **C**: 공용 MySQL(3307)의 사본 DB 로 채점기준 순서대로 만든 curl 검사 107개가 `php -S`(router.php)와 Apache 2.4 + mod_php(.htaccess, XAMPP 와 같은 방식) 양쪽에서 모두 통과했다. 쿠키 파일 7개(비회원, 관리자, 담당자, 일반회원 3명, 임시)로 등급마다 확인했다. 캡차는 테스트가 PHP 세션 파일을 읽어 맞혔고, 날짜 규칙(결제 기한, 지난 경기, 정렬)은 DB 의 경기 날짜를 바꿔 가며 확인했다. 브라우저 검사 11개(사용료 자동 계산, 리그별 시간 목록, 중복확인 fetch, 캡차 새로고침, 모달)도 통과했다. 모든 php 는 `php -l`, js 는 `node --check` 를 통과했다.
- **확인하지 못한 것**: 윈도우 XAMPP(MariaDB)에서 직접 돌려 보지는 못했다. 맥에는 맑은 고딕이 없어 캡처는 Apple SD Gothic Neo 로 나왔으므로, 윈도우에서는 글자 폭이 조금 다를 수 있다. psd 원본은 만들지 않았다.
