<?php
// index.php - 메인페이지
require_once 'config.php';
\ = '홈';
include 'header.php';

\ = getDB();

// 메인 배너 가져오기
\ = \->query("SELECT * FROM main_banners WHERE is_visible = 1 ORDER BY sort_order ASC, reg_date DESC");
\ = \->num_rows;

// 최신 뉴스 (3개)
\ = \->query("SELECT * FROM news WHERE is_visible = 1 ORDER BY reg_date DESC LIMIT 3");

// 포트폴리오 (3개)
\ = \->query("SELECT * FROM portfolio WHERE is_visible = 1 ORDER BY reg_date DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>마롱컴퍼니 MALONG COMPANY</title>
</head>
<body>
    <h1>마롱컴퍼니</h1>
    <p>조형물 제작 업체</p>
    <p>※ 전체 소스코드는 이메일로 발송해 드립니다.</p>
</body>
</html>
<?php
\->close();
include 'footer.php';
?>
