<?php
// member/login.php

// db_connect.php를 가장 먼저 포함시켜 PDO 객체를 사용하고,
// header.php보다 먼저 세션을 시작하기 위함입니다.
require_once '../common/db_connect.php';

// 세션 시작
session_start();

// POST 요청이 아니면 로그인 폼으로 돌려보냄
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login_form.php');
    exit();
}

// 폼 데이터 가져오기
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// 아이디와 비밀번호가 비어있는지 확인
if (empty($username) || empty($password)) {
    header('Location: login_form.php?error=invalid');
    exit();
}

try {
    // 1. 사용자 정보 조회
    $stmt = $pdo->prepare("SELECT user_id, username, nickname, password, is_admin FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. 사용자가 존재하고 비밀번호가 일치하는지 확인
    if ($user && password_verify($password, $user['password'])) {
        // 3. 로그인 성공: 세션에 사용자 정보 저장
        session_regenerate_id(true); // 보안을 위해 세션 ID 갱신
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nickname'] = $user['nickname'];
        $_SESSION['is_admin'] = $user['is_admin'];

        // 4. 메인 페이지로 리디렉션
        header('Location: /AndongTaste/index.php');
        exit();
    } else {
        // 5. 로그인 실패: 아이디 또는 비밀번호가 틀림
        header('Location: login_form.php?error=invalid');
        exit();
    }

} catch (PDOException $e) {
    // 데이터베이스 오류 처리
    // error_log("Login error: " . $e->getMessage());
    die("로그인 중 오류가 발생했습니다. 잠시 후 다시 시도해주세요.");
}
?>
