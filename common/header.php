<?php
// common/header.php

// 세션 시작 (로그인 정보 유지를 위해 모든 페이지 상단에서 호출)
session_start();

// 로그인 상태에 따라 다른 메뉴를 보여주기 위한 변수 설정
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>안동맛지도</title>
    <link rel="stylesheet" href="/AndongTaste/css/common.css">
    <link rel="stylesheet" href="/AndongTaste/css/main.css">
    <!-- 추가적인 페이지별 CSS는 각 페이지에서 불러올 수 있습니다. -->
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="/AndongTaste/index.php">안동맛지도</a>
            </div>
            <nav>
                <ul class="nav-menu">
                    <?php if ($is_logged_in): ?>
                        <li><a href="/AndongTaste/mypage/my_reviews.php">마이페이지</a></li>
                        <?php if ($is_admin): ?>
                            <li><a href="/AndongTaste/admin/index.php">관리자</a></li>
                        <?php endif; ?>
                        <li><a href="/AndongTaste/member/logout.php">로그아웃</a></li>
                    <?php else: ?>
                        <li><a href="/AndongTaste/member/login_form.php">로그인</a></li>
                        <li><a href="/AndongTaste/member/register_form.php">회원가입</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="main-container">
