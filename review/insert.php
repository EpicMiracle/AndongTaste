<?php
session_start();
require_once '../common/db_connect.php';

// 1. 로그인 상태 확인
if (!isset($_SESSION['user_id'])) {
    die("리뷰를 작성하려면 로그인이 필요합니다. <a href='/AndongTaste/member/login_form.php'>로그인하기</a>");
}

// 2. POST 요청 및 데이터 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit();
}

$restaurant_id = $_POST['restaurant_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$user_id = $_SESSION['user_id'];
$visit_date = !empty($_POST['visit_date']) ? $_POST['visit_date'] : null;
$image_path = !empty(trim($_POST['image_path'])) ? trim($_POST['image_path']) : null;


// 3. 유효성 검사
if (empty($restaurant_id) || empty($rating) || empty($title) || empty($content)) {
    die("음식점, 평점, 제목, 내용은 필수 항목입니다. <a href='form.php'>돌아가기</a>");
}

if ($rating < 1 || $rating > 5) {
    die("평점은 1에서 5 사이의 값이어야 합니다. <a href='form.php'>돌아가기</a>");
}

try {
    // 4. 데이터베이스에 리뷰 삽입
    $stmt = $pdo->prepare("
        INSERT INTO reviews (user_id, restaurant_id, title, content, rating, visit_date, image_path)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $restaurant_id, $title, $content, $rating, $visit_date, $image_path]);

    // 5. 방금 삽입된 리뷰의 ID를 가져와 상세 페이지로 리디렉션
    $new_review_id = $pdo->lastInsertId();
    header("Location: view.php?review_id=" . $new_review_id);
    exit();

} catch (PDOException $e) {
    // 데이터베이스 오류 처리
    // error_log("Review insertion error: " . $e->getMessage());
    die("리뷰 등록 중 오류가 발생했습니다. 잠시 후 다시 시도해주세요. <a href='form.php'>돌아가기</a>");
}
?>
