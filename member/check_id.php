<?php
// member/check_id.php

require_once '../common/db_connect.php';

// 응답을 JSON 형태로 설정
header('Content-Type: application/json');

$response = ['available' => false];

// GET으로 전달된 username 값 확인
if (isset($_GET['username']) && !empty(trim($_GET['username']))) {
    $username = trim($_GET['username']);

    try {
        // 동일한 username을 가진 사용자가 있는지 확인
        $stmt = $pdo->prepare("SELECT username FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        // 조회된 결과가 없으면 사용 가능한 아이디
        if ($stmt->fetch() === false) {
            $response['available'] = true;
        }

    } catch (PDOException $e) {
        // 데이터베이스 오류 발생 시, 서버 로그에만 기록하고
        // 사용자에게는 '사용 불가'로 응답하는 것이 안전할 수 있습니다.
        // error_log("ID check error: " . $e->getMessage());
        $response['available'] = false;
    }
}

// JSON 형태로 결과 출력
echo json_encode($response);
?>
