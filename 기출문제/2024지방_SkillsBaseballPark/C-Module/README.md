# C 모듈 — 화면만 (PHP 기능 코드 없음)

C 모듈 풀이에서 **PHP 기능 코드를 모두 빼고 화면만** 남긴 폴더다.
파일 이름은 풀이와 같은 `.php` 지만, 안에는 PHP 코드가 한 줄도 없고 HTML 만 들어 있다.
회원가입 · 로그인, 예약하기, 예약 승인 · 삭제, 휴일 지정 · 결제승인, goods 등록, 관심goods · 장바구니 · 구매 같은 기능은 직접 만들어 보는 연습용이다.

## 이 화면은 어디서 왔나

풀이를 실행해서 나온 화면을 그대로 저장했다. 화면에 보이는 회원 · 예약 · 휴일 · 상품 · 관심goods · 장바구니 · 구매리스트는 모두 **예시 데이터**다
(`../캡처/README.md` 의 "C 시연 데이터" 를 끝까지 넣은 상태. 계정과 비밀번호도 거기 있다).

- 오늘 날짜는 캡처를 찍은 날인 2026-10-01 로 보고 그렸다. reservation 의 "오늘(2026-10-01) 이후의 예약과 휴일입니다." 와 관리자 화면의 "(지난 경기)" 가 이 날짜 기준이다.
- 링크와 폼 주소는 풀이 그대로다: `/reservation`, `/goods/2`, `/goods/2/buy`, `/mypage`, `/login`, `/join`, `/logout`
  (`logout.php` 는 없으니 누르면 404 가 난다. 만들어야 할 파일이다)
- 폼을 보내도 같은 화면이 다시 나올 뿐 저장되는 것은 없다. 그 처리가 직접 넣을 PHP 다.
- `/goods/1` ~ `/goods/12` 는 모두 같은 `goods_view.php`(티셔츠 상세)가, `/goods/번호/buy` 는 모두 같은 `buy.php`(티셔츠 2개 결제)가 열린다. 원래는 주소의 번호로 상품을 찾는다.
- 자동입력 방지 문자 그림은 `/images/captcha.png` 한 장으로 바꿨다 (원래는 `captcha.php` 가 그때그때 그린다).
  [새로고침] 버튼은 그대로 두었다. 누르면 `js/site.js` 가 `/captcha?시각` 을 불러서 그림이 깨진다.
- [중복확인] 버튼도 그대로다. 누르면 `js/site.js` 가 `/idcheck` 를 부르는데 파일이 없어 404 가 나고 메시지는 뜨지 않는다.
- `.htaccess` 는 풀이 그대로다. `/reservation` 을 `reservation.php` 로, `/goods/2` 를 `goods_view.php?id=2` 로, `/goods/2/buy` 를 `buy.php?id=2` 로 연결한다.
- 헤더는 `index.php` `information.php` `statistics.php` `login.php` `join.php` 가 비회원 메뉴(로그인 · 회원가입), 나머지는 로그인한 메뉴(이름 · 로그아웃 · 마이페이지)다.

## 파일

| 파일 | 화면 | 로그인 상태 | 주소 |
|---|---|---|---|
| `index.php` | 메인 (A 디자인) | 비회원 | `/` |
| `information.php` | information 페이지 (A 의 sub01) | 비회원 | `/information` |
| `statistics.php` | 방문자 차트 (B 화면, `js/statistics.js` 가 `data/visitors.json` 을 읽는다) | 비회원 | `/statistics` |
| `login.php` | 로그인 폼: 아이디, 비밀번호, 회원구분 | 비회원 | `/login` |
| `join.php` | 회원가입 모달: ID + 중복확인, 이름, PW, 자동입력 방지 | 비회원 | `/join` |
| `reservation.php` | 예약 폼 + 예약 가능시간 + 예약현황 · 휴일 안내 | 일반회원 김민수(minsu88) | `/reservation` |
| `goods.php` | goods 목록 (관심goods · 장바구니 버튼 켜짐) | 일반회원 김민수(minsu88) | `/goods` |
| `goods_view.php` | goods 상세: 티셔츠 (개수, 관심goods 등록 · 장바구니 · 바로구매, 상세설명) | 일반회원 김민수(minsu88) | `/goods/2` |
| `buy.php` | 결제 페이지: 티셔츠 23,000원 × 2개 = 46,000원, 구매 버튼 | 일반회원 김민수(minsu88) | `/goods/2/buy` |
| `mypage.php` | 예약정보(승인상태 6가지) · 관심goods · 장바구니 · 구매리스트 | 일반회원 김민수(minsu88) | `/mypage` |
| `reservation_manager.php` | **참고용.** 담당자의 예약 승인 관리 (예약가능여부, 예약승인, 삭제, 선택 삭제) | 담당자(manager) | `/reservation_manager.php` |
| `reservation_admin.php` | **참고용.** 관리자의 휴일 지정 · 지정한 휴일 + 결제승인 목록 | 관리자(admin) | `/reservation_admin.php` |
| `goods_manager.php` | **참고용.** 담당자의 goods 등록 영역 + 등록된 goods 목록 | 담당자(manager) | `/goods_manager.php` |
| `mypage_manager.php` | **참고용.** 담당자의 마이페이지 (바로가기 버튼만) | 담당자(manager) | `/mypage_manager.php` |

`_manager` `_admin` 이 붙은 4개는 풀이에 없는 파일이다. 풀이에서는 `reservation.php` `goods.php` `mypage.php` 하나가 로그인한 사람의 회원등급에 따라 다른 화면을 그린다.
그래서 이 4개는 `.htaccess` 의 `/이름` 규칙(영문 소문자만)에 맞지 않고, 파일 이름 그대로 연다.

따로 저장하지 않은 화면도 있다. 화면은 `../캡처/C/` 에 있다.
- 관리자의 마이페이지: `mypage_manager.php` 와 같은 틀에 제목이 "관리자 메뉴", 버튼은 [휴일 지정 · 결제승인] 하나다 (`23_mypage_관리자.png`).
- 비회원의 reservation: 예약 폼 자리에 "예약은 로그인한 일반회원만 할 수 있습니다." 와 [로그인] [회원가입] 버튼이 나온다 (`31`).
- 비회원의 goods 목록 · 상세: 버튼이 모두 꺼지고(`disabled`) 일반회원만 이용할 수 있다는 안내가 나온다 (`32`, `33`).

## 직접 만들 것

풀이에 있었지만 넣지 않은 파일

| 파일 | 하는 일 |
|---|---|
| `setup.php` | DB `ball2024`, 테이블 7개, 관리자 · 담당자 계정, `data/goods.json` 의 기본 상품 10개 만들기 |
| `inc/db.php` | 세션 시작, DB 연결, 공통 함수 (출력 감싸기, 경고 후 이동, 로그인 회원, 사용료, 휴일 검사, 예약가능여부, 결제 기한) |
| `inc/header.php`, `inc/footer.php` | 모든 페이지의 머리 · 꼬리. 지금은 페이지마다 HTML 로 들어가 있다 |
| `captcha.php` | 자동입력 방지 문자 그림 (`/captcha`) |
| `idcheck.php` | ID 중복확인 (`POST /idcheck`, JSON 응답) |
| `logout.php` | 로그아웃 후 메인으로 (`/logout`) |
| `router.php` | `php -S` 로 연습할 때 `.htaccess` 를 흉내 내는 파일. XAMPP 에서는 필요 없다 |

남겨 둔 화면 파일에 넣을 PHP

| 파일 | 넣을 기능 |
|---|---|
| `login.php` | 로그인 (회원구분 확인, 이전 로그인 일자 팝업), 로그인한 회원은 막기 |
| `join.php` | 가입 (값 검증, 중복 · 캡차 확인, "관리자 승인 대기 중입니다."), 로그인한 회원은 막기 |
| `reservation.php` | 예약하기, 담당자 예약승인 · 삭제, 관리자 휴일 지정 · 해제 · 결제승인, 회원등급별 화면 |
| `goods.php` | 목록을 DB 에서 읽기, 담당자 goods 등록 (사진 업로드) |
| `goods_view.php` | 주소의 번호로 상품 찾기, 관심goods 등록, 장바구니 담기 |
| `buy.php` | 개수 × 단가 계산, 구매 (구매리스트에 넣기) |
| `mypage.php` | 내 예약 · 관심goods · 장바구니 · 구매리스트 읽기, 예약 [결제], 장바구니 [구매], 관심goods [빼기] |
| 모든 페이지 | 헤더의 메뉴를 로그인 상태에 따라 바꾸기 |

## 폴더

| 폴더 | 내용 |
|---|---|
| `css/` | `style.css` (A + B + C 스타일) |
| `js/` | `site.js` (사용료 자동 계산, ID 중복확인, 캡차 새로고침), `statistics.js` (방문자 차트, B 와 같음) |
| `images/` | 로고, 사진, 아이콘, `goods/` 상품 사진 01~10, `captcha.png` |
| `data/` | `goods.json`, `visitors.json` (제공 파일 그대로) |
| `uploads/` | 담당자가 등록한 예시 상품(공인구 1다스, 알루미늄 배트)의 사진 2장. 프로젝트의 `images/04.jpg` `images/13.jpg` 사본이라 캡처의 사진과는 다르다. 원래는 PHP 가 올린 파일을 저장하는 곳 |

## 보는 법

경로가 `/css/style.css` 처럼 `/` 로 시작하므로 XAMPP 로 연다.

1. `C:\xampp\htdocs` 에 이 폴더의 **내용물**을 넣는다 (`.htaccess` 포함).
2. XAMPP 에서 Apache 를 켠다. (MySQL 은 아직 필요 없다)
3. `http://localhost/` 를 연다. 참고용 화면은 `http://localhost/reservation_manager.php` 처럼 파일 이름까지 넣는다.

풀이에 있던 `setup.php` `inc/` `captcha.php` `idcheck.php` `logout.php` `router.php` 는 넣지 않았다.
