<?php
// member/register.php

require_once '../common/db_connect.php';

// POST 요청인지 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register_form.php');
    exit();
}

// 폼 데이터 가져오기
$username = trim($_POST['username'] ?? '');
$nickname = trim($_POST['nickname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

// 1. 유효성 검사
if (empty($username) || empty($nickname) || empty($email) || empty($password)) {
    die("모든 필수 항목을 입력해주세요. <a href='register_form.php'>돌아가기</a>");
}

if ($password !== $password_confirm) {
    die("비밀번호가 일치하지 않습니다. <a href='register_form.php'>돌아가기</a>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("유효하지 않은 이메일 주소입니다. <a href='register_form.php'>돌아가기</a>");
}

try {
    // 2. 아이디, 닉네임, 이메일 중복 검사
    $stmt = $pdo->prepare("SELECT username FROM users WHERE username = ? OR nickname = ? OR email = ?");
    $stmt->execute([$username, $nickname, $email]);
    $existingUser = $stmt->fetch();

    if ($existingUser) {
        if ($existingUser['username'] === $username) {
            die("이미 사용 중인 아이디입니다. <a href='register_form.php'>돌아가기</a>");
        }
        if ($existingUser['nickname'] === $nickname) {
            die("이미 사용 중인 닉네임입니다. <a href='register_form.php'>돌아가기</a>");
        }
        if ($existingUser['email'] === $email) {
            die("이미 사용 중인 이메일입니다. <a href='register_form.php'>돌아가기</a>");
        }
    }

    // 3. 비밀번호 암호화
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 4. 데이터베이스에 사용자 정보 삽입
    $stmt = $pdo->prepare("
        INSERT INTO users (username, nickname, email, password) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$username, $nickname, $email, $hashed_password]);

    // 5. 성공 시 로그인 페이지로 리디렉션
    header('Location: login_form.php?status=success');
    exit();

} catch (PDOException $e) {
    // 데이터베이스 오류 처리
    // 실제 운영 환경에서는 에러 로그를 기록하는 것이 좋습니다.
    // error_log("Registration error: " . $e->getMessage());
    die("회원가입 중 오류가 발생했습니다. 잠시 후 다시 시도해주세요. <a href='register_form.php'>돌아가기</a>");
}
?>
